<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Module Identity
    |--------------------------------------------------------------------------
    |
    | Basic information about the Meetup module.
    |
    */
    'name' => 'Meetup',
    'description' => 'Modulo per la gestione eventi e meetup',
    'icon' => 'heroicon-o-calendar-days',
    // Ordine fra i pannelli di modulo, nell'hub di /admin e nel menu del pannello principale (GetModulesNavigationItems,
    // default 1): l'area organizzatori e' il lavoro di tutti i giorni, quindi viene prima.
    // Vedi Modules/Meetup/docs/back-office-panels.md
    'navigation_sort' => 0,

    /*
    |--------------------------------------------------------------------------
    | Navigation Configuration
    |--------------------------------------------------------------------------
    |
    | Controls how the module appears in the admin navigation menu.
    |
    */
    'navigation' => [
        'enabled' => true,
        'sort' => 40,
    ],

    /*
    |--------------------------------------------------------------------------
    | Routes Configuration
    |--------------------------------------------------------------------------
    |
    | Controls module route registration and middleware.
    |
    */
    'routes' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Service Providers
    |--------------------------------------------------------------------------
    |
    | Service providers registered by this module.
    | These are automatically loaded by Laravel Modules.
    |
    */
    'providers' => [
        'Modules\\Meetup\\Providers\\MeetupServiceProvider',
        'Modules\\Meetup\\Providers\\EventServiceProvider',
        'Modules\\Meetup\\Providers\\Filament\\AdminPanelProvider',
    ],
];
