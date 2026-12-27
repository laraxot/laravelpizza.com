<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Modules\AI\Contracts\HostResolverContract;
use Modules\AI\Contracts\HttpTransportContract;
use Modules\AI\Datas\PublicPageData;
use Modules\AI\Exceptions\UnsafeUrlException;
use RuntimeException;
use Safe\Exceptions\UrlException;
use Spatie\QueueableAction\QueueableAction;

use function Safe\inet_ntop;
use function Safe\inet_pton;
use function Safe\parse_url;
use function Safe\preg_match;

/**
 * Fetches ONE public HTML page with an SSRF-safe, fail-closed policy:
 * every hop is re-validated, re-resolved and pinned to a public IP before connecting.
 */
final class FetchPublicPageAction
{
    use QueueableAction;

    private const int MAX_URL_LENGTH = 2048;

    private const array REDIRECT_STATUSES = [301, 302, 303, 307, 308];

    private const array HTML_TYPES = ['text/html', 'application/xhtml+xml'];

    private const array BLOCKED_SUFFIXES = ['localhost', 'local', 'localdomain', 'internal', 'lan', 'home.arpa'];

    private const array BLOCKED_IPV4 = [
        '0.0.0.0/8', '10.0.0.0/8', '100.64.0.0/10', '127.0.0.0/8', '169.254.0.0/16', '172.16.0.0/12',
        '192.0.0.0/24', '192.0.2.0/24', '192.88.99.0/24', '192.168.0.0/16', '198.18.0.0/15',
        '198.51.100.0/24', '203.0.113.0/24', '224.0.0.0/4', '240.0.0.0/4',
    ];

    private const array BLOCKED_IPV6 = [
        '::/128', '::1/128', '::/96', '100::/64', '2001::/32', '2001:10::/28', '2001:20::/28', '2001:db8::/32',
        '64:ff9b:1::/48', 'fc00::/7', 'fe80::/10', 'fec0::/10', 'ff00::/8',
    ];

    /** Prefixes that embed an IPv4 address in the last 32 bits (mapped, NAT64) or bits 16-48 (6to4). */
    private const array EMBEDDED_IPV4 = ['::ffff:0:0/96' => 12, '64:ff9b::/96' => 12, '2002::/16' => 2];

    public function __construct(
        private readonly HostResolverContract $resolver,
        private readonly HttpTransportContract $transport,
    ) {}

    public function execute(string $url): PublicPageData
    {
        if (config('ai.prospecting.site_fetch_enabled', false) !== true) {
            throw new UnsafeUrlException('Recupero pagine disattivato: abilitare ai.prospecting.site_fetch_enabled per consentirlo.');
        }

        $maxRedirects = $this->intConfig('max_redirects', 3, 0, 10);
        $maxBytes = $this->intConfig('max_bytes', 524_288, 1, 20_971_520);
        $timeout = $this->intConfig('site_timeout', 8, 1, 60);
        $userAgent = config('ai.prospecting.user_agent', 'LaraxotProspecting/1.0');
        $userAgent = is_string($userAgent) && $userAgent !== '' ? $userAgent : 'LaraxotProspectBot/1.0 (+one public page per site)';

        $current = $url;
        $seconds = 0.0;
        $hop = 0;
        while (true) {
            $target = $this->validateUrl($current);
            $ip = $this->resolvePublicIp($target['host']);
            $response = $this->transport->get($target['url'], $target['host'], $target['port'], $ip, $maxBytes, $timeout, $userAgent);
            $seconds += $response['seconds'];
            $status = $response['status'];

            if (in_array($status, self::REDIRECT_STATUSES, true)) {
                if ($hop >= $maxRedirects) {
                    throw new UnsafeUrlException('Troppi reindirizzamenti: superato il limite consentito.');
                }
                $location = trim($response['headers']['location'] ?? '');
                if ($location === '') {
                    throw new RuntimeException('Reindirizzamento senza destinazione (header Location mancante).');
                }
                $current = $this->resolveLocation($target, $location);
                $hop++;

                continue;
            }

            if ($status < 200 || $status > 299) {
                throw new RuntimeException('Recupero pagina non riuscito: risposta HTTP '.$status.'.');
            }

            $contentType = strtolower(trim(explode(';', $response['headers']['content-type'] ?? '')[0]));
            if (! in_array($contentType, self::HTML_TYPES, true)) {
                throw new UnsafeUrlException('Tipo di contenuto non ammesso: e\' accettata solo una pagina HTML.');
            }

            $bytes = strlen($response['body']);
            if ($bytes > $maxBytes) {
                throw new RuntimeException('Pagina troppo grande: superato il limite di byte consentito.');
            }

            return new PublicPageData($url, $target['url'], $status, $contentType, $response['body'], $seconds, $bytes);
        }
    }

    /**
     * @return array{url: string, scheme: string, host: string, port: int, path: string}
     */
    private function validateUrl(string $url): array
    {
        if ($url === '' || strlen($url) > self::MAX_URL_LENGTH || preg_match('/[\x00-\x20\x7f\\\\]/', $url) === 1) {
            throw new UnsafeUrlException('URL non valido o troppo lungo.');
        }

        try {
            $parts = parse_url($url);
        } catch (UrlException) {
            throw new UnsafeUrlException('URL non valido.');
        }
        $text = static fn (string $key): ?string => is_array($parts) && is_string($parts[$key] ?? null) ? $parts[$key] : null;
        $rawScheme = $text('scheme');
        $rawHost = $text('host');
        if ($rawScheme === null || $rawHost === null) {
            throw new UnsafeUrlException('URL non valido.');
        }

        $scheme = strtolower($rawScheme);
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new UnsafeUrlException('Schema non ammesso: sono consentiti solo http e https.');
        }
        if ($text('user') !== null || $text('pass') !== null) {
            throw new UnsafeUrlException('Credenziali nell\'URL non ammesse.');
        }

        $port = is_array($parts) && is_int($parts['port'] ?? null) ? $parts['port'] : null;
        if ($port !== null && $port !== 80 && $port !== 443) {
            throw new UnsafeUrlException('Porta non ammessa: sono consentite solo 80 e 443.');
        }
        $port ??= $scheme === 'https' ? 443 : 80;

        $host = $this->normalizeHost($rawHost);
        $defaultPort = $scheme === 'https' ? 443 : 80;
        $path = $text('path') ?? '';
        $path = $path === '' ? '/' : $path;
        $query = $text('query') !== null ? '?'.$text('query') : '';

        return [
            'url' => $scheme.'://'.$host.($port === $defaultPort ? '' : ':'.$port).$path.$query,
            'scheme' => $scheme,
            'host' => $host,
            'port' => $port,
            'path' => $path,
        ];
    }

    private function normalizeHost(string $host): string
    {
        $host = rtrim(strtolower($host), '.');
        if ($host === '' || str_contains($host, '[') || str_contains($host, ':')) {
            throw new UnsafeUrlException('Host non ammesso: indirizzi IP non consentiti.');
        }

        if (preg_match('/[^\x21-\x7e]/', $host) === 1) {
            $ascii = function_exists('idn_to_ascii')
                ? idn_to_ascii($host, IDNA_NONTRANSITIONAL_TO_ASCII, INTL_IDNA_VARIANT_UTS46)
                : false;
            if ($ascii === false) {
                throw new UnsafeUrlException('Host internazionalizzato non valido.');
            }
            $host = rtrim(strtolower($ascii), '.');
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            throw new UnsafeUrlException('Host non ammesso: indirizzi IP non consentiti.');
        }
        if (strlen($host) > 253 || preg_match('/^[a-z0-9-]+(\.[a-z0-9-]+)+$/', $host) !== 1) {
            throw new UnsafeUrlException('Host non valido: serve un nome di dominio pubblico.');
        }

        $labels = explode('.', $host);
        foreach ($labels as $label) {
            if (strlen($label) > 63 || str_starts_with($label, '-') || str_ends_with($label, '-')) {
                throw new UnsafeUrlException('Host non valido: etichetta di dominio non conforme.');
            }
        }

        // WHATWG parsers treat a host whose last label is numeric/hex as IPv4 (127.1, 0x7f.1, 1.2.3.0x4).
        if (preg_match('/^(0x[0-9a-f]*|[0-9]+)$/', $labels[array_key_last($labels)]) === 1) {
            throw new UnsafeUrlException('Host non ammesso: indirizzi IP non consentiti.');
        }

        foreach (self::BLOCKED_SUFFIXES as $suffix) {
            if ($host === $suffix || str_ends_with($host, '.'.$suffix)) {
                throw new UnsafeUrlException('Host non ammesso: dominio locale o interno.');
            }
        }

        return $host;
    }

    private function resolvePublicIp(string $host): string
    {
        $ips = $this->resolver->resolve($host);
        if ($ips === []) {
            throw new UnsafeUrlException('Host non risolvibile: nessun indirizzo trovato.');
        }

        $canonical = [];
        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
                throw new UnsafeUrlException('Host non ammesso: risolve verso un indirizzo non valido.');
            }
            $packed = inet_pton($ip);
            if (! $this->isPublic($packed)) {
                throw new UnsafeUrlException('Host non ammesso: risolve verso un indirizzo non pubblico.');
            }
            $canonical[] = inet_ntop($packed);
        }

        return $canonical[0];
    }

    private function isPublic(string $packed): bool
    {
        $text = inet_ntop($packed);
        if (filter_var($text, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return false;
        }

        if (strlen($packed) === 4) {
            return ! $this->inAnyCidr($packed, self::BLOCKED_IPV4);
        }

        foreach (self::EMBEDDED_IPV4 as $cidr => $offset) {
            if ($this->inCidr($packed, $cidr)) {
                return $this->isPublic(substr($packed, $offset, 4));
            }
        }

        return ! $this->inAnyCidr($packed, self::BLOCKED_IPV6);
    }

    /**
     * @param  list<string>  $cidrs
     */
    private function inAnyCidr(string $packed, array $cidrs): bool
    {
        foreach ($cidrs as $cidr) {
            if ($this->inCidr($packed, $cidr)) {
                return true;
            }
        }

        return false;
    }

    private function inCidr(string $packed, string $cidr): bool
    {
        [$network, $bits] = explode('/', $cidr, 2);
        $net = inet_pton($network);
        if (strlen($net) !== strlen($packed)) {
            return false;
        }

        $bits = (int) $bits;
        $bytes = intdiv($bits, 8);
        if (strncmp($packed, $net, $bytes) !== 0) {
            return false;
        }
        $rest = $bits % 8;
        if ($rest === 0) {
            return true;
        }
        $mask = (0xFF << (8 - $rest)) & 0xFF;

        return (ord($packed[$bytes]) & $mask) === (ord($net[$bytes]) & $mask);
    }

    /**
     * @param  array{url: string, scheme: string, host: string, port: int, path: string}  $base
     */
    private function resolveLocation(array $base, string $location): string
    {
        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $location) === 1) {
            return $location;
        }
        if (str_starts_with($location, '//')) {
            return $base['scheme'].':'.$location;
        }

        $defaultPort = $base['scheme'] === 'https' ? 443 : 80;
        $origin = $base['scheme'].'://'.$base['host'].($base['port'] === $defaultPort ? '' : ':'.$base['port']);
        if (str_starts_with($location, '/')) {
            return $origin.$location;
        }
        if (str_starts_with($location, '?')) {
            return $origin.$base['path'].$location;
        }

        $directory = substr($base['path'], 0, (int) strrpos($base['path'], '/') + 1);

        return $origin.($directory === '' ? '/' : $directory).$location;
    }

    private function intConfig(string $key, int $default, int $min, int $max): int
    {
        $value = config('ai.prospecting.'.$key, $default);
        $value = is_int($value) || (is_string($value) && ctype_digit($value)) ? (int) $value : $default;

        return max($min, min($max, $value));
    }
}
