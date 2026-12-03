<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\App;

use App\Providers\HttpsServiceProvider;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Modules\Meetup\Tests\TestCase as MeetupTestCase;
use Modules\Tenant\Actions\GetTenantNameAction;

uses(MeetupTestCase::class);

/*
 * Cose che si vedono solo in produzione (issue #606, docs/deploy/runbook.md).
 */

afterEach(function (): void {
    TrustProxies::at([]);
    URL::forceScheme(null);
});

test('the production domain, with or without www, loads the laravelpizza tenant configuration', function (string $url): void {
    // Senza config/com/laravelpizza (symlink a local/laravelpizza) il dominio vero ricadeva sul tenant "localhost":
    // un'altra configurazione, nessuna pagina CMS. In locale non si vedeva perche' APP_URL era laravelpizza.local.
    config(['app.url' => $url]);

    expect(app(GetTenantNameAction::class)->execute())->toBe('local/laravelpizza');
})->with(['https://laravelpizza.com', 'https://www.laravelpizza.com']);

test('with an https APP_URL every generated URL is https, even behind a proxy that talks http', function (): void {
    config(['app.url' => 'https://laravelpizza.com']);

    (new HttpsServiceProvider(app()))->boot();

    expect(url('/it/events'))->toStartWith('https://')
        ->and(asset('favicon.svg'))->toStartWith('https://');
});

test('proxies are trusted only when TRUSTED_PROXIES lists them', function (): void {
    $forwardedRequest = static function (): Request {
        $request = Request::create('http://laravelpizza.com/it', 'GET', server: ['REMOTE_ADDR' => '10.0.0.5']);
        $request->headers->set('X-Forwarded-For', '203.0.113.9');

        return $request;
    };
    $clientIp = static function (Request $request): ?string {
        app(TrustProxies::class)->handle($request, static fn () => response(''));

        return $request->getClientIp();
    };

    // Nessun proxy configurato: X-Forwarded-For viene ignorato, l'IP e' quello della connessione
    config(['app.trusted_proxies' => null]);
    (new HttpsServiceProvider(app()))->boot();
    expect($clientIp($forwardedRequest()))->toBe('10.0.0.5');

    // Proxy elencato: l'IP reale del visitatore arriva dall'header
    config(['app.trusted_proxies' => '10.0.0.5, 10.0.0.6']);
    (new HttpsServiceProvider(app()))->boot();
    expect($clientIp($forwardedRequest()))->toBe('203.0.113.9');
});

test('public pages never show raw translation keys', function (string $path): void {
    // Il modulo Gdpr condiviso aveva tolto le chiavi gdpr::register.benefits.*: la pagina di registrazione mostrava
    // "gdpr::register.benefits.community.title" ai visitatori. Si controlla il testo visibile, non gli attributi
    // (Filament usa wire:partial="schema-component::form.email").
    $html = (string) $this->get($path)->assertOk()->getContent();
    $text = strip_tags((string) preg_replace('#<(script|style)\b.*?</\1>#s', '', $html));

    expect($text)->not->toMatch('/\b[a-z_]+::[a-z_]+\.[a-z_.]+\b/');
})->with(['/it', '/en', '/it/events', '/it/auth/login', '/it/auth/register', '/en/auth/register', '/it/contact', '/it/about']);
