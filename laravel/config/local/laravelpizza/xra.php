<?php

declare(strict_types=1);

return [
    'adm_home' => '01',
    'enable_ads' => '1',
    'main_module' => 'Meetup',
    'primary_lang' => 'it',
    'pub_theme' => 'Meetup',
    // Pagina dopo login e registrazione: l'area personale di LaravelPizza è "I miei eventi".
    'post_login_path' => '/events/my',
    // Casella che riceve i messaggi del modulo Contatti (vuota = MAIL_FROM_ADDRESS).
    'contact_email' => env('CONTACT_EMAIL'),
    // Niente Gravatar: la cookie policy promette zero richieste a terzi; gli avatar senza foto mostrano le iniziali.
    'gravatar' => false,
    'search_action' => 'it/videos',
    'show_trans_key' => false,
    'disable_admin_dynamic_route' => true,
    'disable_frontend_dynamic_route' => false,
    'register_adm_theme' => false,
    'register_pub_theme' => true,
    // Back office (Modules/Xot/docs/panels-per-tenant.md). Pannelli di moduli che LaravelPizza non usa: il modulo resta
    // installato (codice condiviso), ma niente pannello vuoto nell'hub.
    'disabled_panels' => ['ai::admin', 'rating::admin', 'seo::admin', 'tenant::admin', 'ui::admin'],
    // Pagine di prova e integrazioni di altri progetti tolte dai pannelli che restano.
    'hidden_panel_components' => [
        'geo::admin' => ['*Map*', '*MapTable*', 'LatLng*', 'GeoMapWidget', 'LocationWidget'],
        'notify::admin' => ['Test', 'TestSmtpPage', 'Send*', 'SlackNotification*'],
        'media::admin' => ['Test', 'AwsTest', 'S3Test'],
        // Il cluster "Profilo" di Gdpr ripete Consensi e Profili privacy già nel menu (stessi modelli): una voce sola.
        'gdpr::admin' => ['Modules\\Gdpr\\Filament\\Clusters\\Profile*'],
        'xot::admin' => ['Test', 'TestWidget'],
        'user::admin' => [
            'Oauth*', 'Client*', 'PersonalAccessToken*', 'Passport*', 'Socialite*', 'SocialProvider*', 'SsoProvider*',
            'Team*', 'Tenant*', 'Feature*', 'PasswordReset*',
        ],
    ],
    // Ordine dell'hub /admin: prima l'area organizzatori, poi utenti e contenuti.
    'admin_hub' => ['meetup::admin', 'user::admin', 'cms::admin', 'notify::admin', 'activity::admin'],
    // Cambio pagina senza ricaricare in tutti i pannelli dei moduli.
    'panels_spa' => true,
];
