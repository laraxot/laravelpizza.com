<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\ServiceProvider;

/**
 * HTTPS e proxy in produzione: tutto si ricava da `APP_URL` e `TRUSTED_PROXIES`, senza codice per ambiente.
 *
 * Trovato con la prova di rilascio da zero (issue #606): dietro un proxy che termina HTTPS e parla http con PHP,
 * Laravel generava link e asset `http://` in pagine `https`. `asset_url` (config/app.php) copre gli asset calcolati
 * prima del boot dai pannelli Filament dei moduli; questo provider copre link, redirect e form.
 *
 * @see docs/deploy/runbook.md
 */
final class HttpsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->forceHttpsWhenAppUrlIsHttps();
        $this->trustConfiguredProxies();
    }

    /**
     * Con `APP_URL=https://...` ogni URL generato (link, redirect, form, asset) usa https.
     *
     * @see docs/deploy/runbook.md
     */
    private function forceHttpsWhenAppUrlIsHttps(): void
    {
        $appUrl = config('app.url');

        if (\is_string($appUrl) && str_starts_with($appUrl, 'https://')) {
            $this->app->make(UrlGenerator::class)->forceScheme('https');
        }
    }

    /**
     * Solo i proxy in `TRUSTED_PROXIES` possono indicare con X-Forwarded-* l'IP del visitatore e lo schema.
     *
     * Vuoto = nessuno: fidarsi di tutti permetterebbe di falsificare l'IP e aggirare il limite ai tentativi di
     * accesso. Letto dalla config e non da env(): dopo `php artisan optimize` il file .env non viene letto.
     *
     * @see docs/deploy/runbook.md
     */
    private function trustConfiguredProxies(): void
    {
        $configured = config('app.trusted_proxies');

        if (! \is_string($configured) || trim($configured) === '') {
            return;
        }

        $proxies = trim($configured);

        $list = array_values(array_filter(array_map(trim(...), explode(',', $proxies))));

        TrustProxies::at($proxies === '*' ? '*' : $list);
    }
}
