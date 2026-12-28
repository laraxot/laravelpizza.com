<?php

// use Illuminate\Foundation\Application;
use App\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\Middleware\AuthenticateSession;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath;
use Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Le pagine Folio sono registrate una volta per lingua con lo stesso nome: route('login') punterebbe
        // all'ultima lingua registrata (es. /ru/auth/login). Gli ospiti vanno al login nella lingua corrente.
        $middleware->redirectGuestsTo(static fn (): string => LaravelLocalization::localizeUrl('/auth/login'));

        // La sessione ricorda l'hash della password: quando cambia (reset, "cambia password") le sessioni aperte altrove
        // cadono alla richiesta successiva, con qualsiasi driver di sessione. Vale anche per /livewire/update (gruppo web).
        // Docs: Modules/User/docs/auth-security.md
        $middleware->web(append: [AuthenticateSession::class]);

        // Solo il dominio di APP_URL (e i sottodomini): con un Host inventato i link assoluti, compreso quello del
        // reset password, punterebbero a un altro sito. Laravel non lo applica in locale e nei test.
        // Docs: Modules/User/docs/auth-security.md
        $middleware->trustHosts();

        // Laravel Localization middleware aliases for Laravel 11+
        // These are used in FolioVoltServiceProvider for route localization
        $middleware->alias([
            'localize' => LaravelLocalizationRoutes::class,
            'localizationRedirect' => LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => LocaleSessionRedirect::class,
            'localeCookieRedirect' => LocaleCookieRedirect::class,
            'localeViewPath' => LaravelLocalizationViewPath::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
