<?php

declare(strict_types=1);

namespace Modules\AI\Tests\Unit\Prospecting;

use Modules\AI\Actions\Prospecting\FetchPublicPageAction;
use Modules\AI\Contracts\HostResolverContract;
use Modules\AI\Contracts\HttpTransportContract;
use Modules\AI\Exceptions\UnsafeUrlException;
use Modules\AI\Tests\TestCase;
use RuntimeException;

uses(TestCase::class);

/**
 * @param  array<string, list<string>>  $map
 * @return HostResolverContract&object{calls: list<string>}
 */
function ssrfFakeResolver(array $map): HostResolverContract
{
    return new class($map) implements HostResolverContract
    {
        /** @var list<string> */
        public array $calls = [];

        /** @param array<string, list<string>> $map */
        public function __construct(private readonly array $map) {}

        public function resolve(string $host): array
        {
            $this->calls[] = $host;

            return $this->map[$host] ?? [];
        }
    };
}

/**
 * @param  list<array{status: int, headers: array<string, string>, body: string, seconds: float}>  $responses
 * @return HttpTransportContract&object{calls: list<array{url: string, host: string, port: int, ip: string}>}
 */
function ssrfFakeTransport(array $responses): HttpTransportContract
{
    return new class($responses) implements HttpTransportContract
    {
        /** @var list<array{url: string, host: string, port: int, ip: string}> */
        public array $calls = [];

        /** @param list<array{status: int, headers: array<string, string>, body: string, seconds: float}> $responses */
        public function __construct(private array $responses) {}

        public function get(string $url, string $host, int $port, string $ip, int $maxBytes, int $timeout, string $userAgent): array
        {
            $this->calls[] = ['url' => $url, 'host' => $host, 'port' => $port, 'ip' => $ip];
            $response = array_shift($this->responses);
            if ($response === null) {
                throw new RuntimeException('Fake transport: nessuna risposta prevista.');
            }

            return $response;
        }
    };
}

/**
 * @param  array<string, string>  $headers
 * @return array{status: int, headers: array<string, string>, body: string, seconds: float}
 */
function ssrfResponse(int $status, array $headers = ['content-type' => 'text/html; charset=utf-8'], string $body = '<html><body>Ciao</body></html>'): array
{
    return ['status' => $status, 'headers' => $headers, 'body' => $body, 'seconds' => 0.1];
}

beforeEach(function (): void {
    config(['ai.prospecting.site_fetch_enabled' => true, 'ai.prospecting.max_redirects' => 3]);
});

test('is disabled by default and never touches the network', function (): void {
    config(['ai.prospecting.site_fetch_enabled' => false]);
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([ssrfResponse(200)]);

    expect(fn () => (new FetchPublicPageAction($resolver, $transport))->execute('https://example.com/'))
        ->toThrow(UnsafeUrlException::class, 'Recupero pagine disattivato');
    expect($resolver->calls)->toBe([])
        ->and($transport->calls)->toBe([]);
})->group('AI-PROSPECTING-SSRF');

test('rejects unsafe url syntax before resolving or connecting', function (string $url): void {
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([ssrfResponse(200)]);

    expect(fn () => (new FetchPublicPageAction($resolver, $transport))->execute($url))
        ->toThrow(UnsafeUrlException::class);
    expect($resolver->calls)->toBe([])
        ->and($transport->calls)->toBe([]);
})->with([
    'ipv4 loopback' => 'http://127.0.0.1/',
    'short ipv4' => 'http://127.1/',
    'decimal ipv4' => 'http://2130706433/',
    'hex ipv4' => 'http://0x7f.1/',
    'ipv6 loopback' => 'http://[::1]/',
    'localhost' => 'http://localhost/',
    'sub localhost' => 'http://app.localhost/',
    'mdns local' => 'http://intranet.local/',
    'internal' => 'http://metadata.google.internal/',
    'ftp scheme' => 'ftp://example.com/',
    'userinfo' => 'http://user:pw@example.com/',
    'custom port' => 'http://example.com:8080/',
    'single label' => 'http://intranet/',
    'backslash trick' => 'http://example.com\\@127.0.0.1/',
    'too long' => 'https://example.com/'.str_repeat('a', 2050),
])->group('AI-PROSPECTING-SSRF');

/** @param list<string> $ips */
test('rejects hosts that resolve to non public addresses', function (array $ips): void {
    $resolver = ssrfFakeResolver(['shop.example.com' => array_values(array_filter($ips, is_string(...)))]);
    $transport = ssrfFakeTransport([ssrfResponse(200)]);

    expect(fn () => (new FetchPublicPageAction($resolver, $transport))->execute('https://shop.example.com/'))
        ->toThrow(UnsafeUrlException::class);
    expect($resolver->calls)->toBe(['shop.example.com'])
        ->and($transport->calls)->toBe([]);
})->with([
    'rfc1918' => [['10.0.0.5']],
    'cloud metadata' => [['169.254.169.254']],
    'cgnat' => [['100.64.1.1']],
    'ipv4 mapped loopback' => [['::ffff:127.0.0.1']],
    'nat64 private' => [['64:ff9b::a00:1']],
    'unique local ipv6' => [['fd00::1']],
    'link local ipv6' => [['fe80::1']],
    'mixed public and private' => [['93.184.216.34', '10.0.0.1']],
    'no records' => [[]],
    'garbage record' => [['not-an-ip']],
])->group('AI-PROSPECTING-SSRF');

test('fetches a public html page pinned to the validated ip', function (): void {
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([ssrfResponse(200)]);

    $page = (new FetchPublicPageAction($resolver, $transport))->execute('https://Example.com./menu?x=1#top');

    expect($page->requestedUrl)->toBe('https://Example.com./menu?x=1#top')
        ->and($page->finalUrl)->toBe('https://example.com/menu?x=1')
        ->and($page->status)->toBe(200)
        ->and($page->contentType)->toBe('text/html')
        ->and($page->html)->toContain('Ciao')
        ->and($page->bytes)->toBe(strlen('<html><body>Ciao</body></html>'))
        ->and($transport->calls)->toBe([
            ['url' => 'https://example.com/menu?x=1', 'host' => 'example.com', 'port' => 443, 'ip' => '93.184.216.34'],
        ]);
})->group('AI-PROSPECTING-SSRF');

test('rejects a redirect to an ip literal before the second request', function (): void {
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34'], '169.254.169.254' => ['169.254.169.254']]);
    $transport = ssrfFakeTransport([
        ssrfResponse(301, ['location' => 'http://169.254.169.254/latest']),
        ssrfResponse(200),
    ]);

    expect(fn () => (new FetchPublicPageAction($resolver, $transport))->execute('http://example.com/'))
        ->toThrow(UnsafeUrlException::class);
    expect($transport->calls)->toHaveCount(1)
        ->and($resolver->calls)->toBe(['example.com']);
})->group('AI-PROSPECTING-SSRF');

test('rejects a redirect to a host that resolves privately', function (): void {
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34'], 'evil.example.net' => ['127.0.0.1']]);
    $transport = ssrfFakeTransport([
        ssrfResponse(302, ['location' => 'https://evil.example.net/']),
        ssrfResponse(200),
    ]);

    expect(fn () => (new FetchPublicPageAction($resolver, $transport))->execute('http://example.com/'))
        ->toThrow(UnsafeUrlException::class);
    expect($transport->calls)->toHaveCount(1);
})->group('AI-PROSPECTING-SSRF');

test('rejects redirect chains longer than the configured maximum', function (): void {
    config(['ai.prospecting.max_redirects' => 2]);
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([
        ssrfResponse(302, ['location' => '/a']),
        ssrfResponse(302, ['location' => '/b']),
        ssrfResponse(302, ['location' => '/c']),
        ssrfResponse(200),
    ]);

    expect(fn () => (new FetchPublicPageAction($resolver, $transport))->execute('https://example.com/'))
        ->toThrow(UnsafeUrlException::class, 'Troppi reindirizzamenti');
    expect($transport->calls)->toHaveCount(3);
})->group('AI-PROSPECTING-SSRF');

test('follows a relative redirect re-resolving the host', function (): void {
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([
        ssrfResponse(301, ['location' => '/about']),
        ssrfResponse(200),
    ]);

    $page = (new FetchPublicPageAction($resolver, $transport))->execute('https://example.com/home/index');

    expect($page->finalUrl)->toBe('https://example.com/about')
        ->and($resolver->calls)->toBe(['example.com', 'example.com'])
        ->and(array_column($transport->calls, 'url'))->toBe(['https://example.com/home/index', 'https://example.com/about'])
        ->and(array_column($transport->calls, 'ip'))->toBe(['93.184.216.34', '93.184.216.34']);
})->group('AI-PROSPECTING-SSRF');

test('throws a runtime exception on non 2xx final status without leaking the body', function (): void {
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([ssrfResponse(503, ['content-type' => 'text/html'], 'SECRET-BODY')]);

    try {
        (new FetchPublicPageAction($resolver, $transport))->execute('https://example.com/');
        $this->fail('Expected RuntimeException');
    } catch (RuntimeException $e) {
        expect($e)->not->toBeInstanceOf(UnsafeUrlException::class)
            ->and($e->getMessage())->toContain('503')
            ->and($e->getMessage())->not->toContain('SECRET-BODY');
    }
})->group('AI-PROSPECTING-SSRF');

test('rejects non html content types', function (): void {
    $resolver = ssrfFakeResolver(['example.com' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([ssrfResponse(200, ['content-type' => 'application/pdf'], '%PDF-1.7')]);

    expect(fn () => (new FetchPublicPageAction($resolver, $transport))->execute('https://example.com/file'))
        ->toThrow(UnsafeUrlException::class, 'Tipo di contenuto non ammesso');
})->group('AI-PROSPECTING-SSRF');

test('converts idn hosts to ascii before resolving', function (): void {
    $resolver = ssrfFakeResolver(['xn--caff-8oa.example' => ['93.184.216.34']]);
    $transport = ssrfFakeTransport([ssrfResponse(200)]);

    $page = (new FetchPublicPageAction($resolver, $transport))->execute('https://caffè.example/');

    expect($page->finalUrl)->toBe('https://xn--caff-8oa.example/')
        ->and($transport->calls[0]['host'])->toBe('xn--caff-8oa.example');
})->skip(! function_exists('idn_to_ascii'), 'ext-intl non disponibile')->group('AI-PROSPECTING-SSRF');
