<?php

declare(strict_types=1);
use Modules\User\Models\User;

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option controls the default authentication "guard" and password
    | reset options for your application. You may change these defaults
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Next, you may define every authentication guard for your application.
    | Of course, a great default configuration has been defined for you
    | here which uses session storage and the Eloquent user provider.
    |
    | All authentication drivers have a user provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your user's data.
    |
    | Supported: "session", "token"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'api' => [
            'driver' => 'passport',
            'provider' => 'users',
            'hash' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | All authentication drivers have a user provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your user's data.
    |
    | If you have multiple user tables or models you may configure multiple
    | sources which represent each model / table. These sources may then
    | be assigned to any extra authentication guards you have defined.
    |
    | Supported: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => User::class,
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | You may specify multiple password reset configurations if you have more
    | than one user table or model in the application and you want to have
    | separate password reset settings based on the specific user types.
    |
    | The expire time is the number of minutes that the reset token should be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            // Tabella del modulo User (2014_10_12_100002_create_password_resets_table), sul database utenti.
            // Prima puntava alla connessione 'liveuser_general', che non esiste: "password dimenticata" andava in errore.
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
            'connection' => 'user',
        ],
    ],

    // Pagina d'arrivo dopo accesso e registrazione (Modules\User\Actions\Auth\GetPostLoginUrlAction legge
    // auth.post_login_path; senza, il modulo usa /area-personale, che qui non esiste: 404 dopo ogni accesso).
    // Tenere uguale a xra.post_login_path, usato da reset password e verifica email.
    'post_login_path' => '/events/my',

    // Dopo la registrazione (GetPostLoginUrlAction::forRegistration): il modulo corto chiede solo email e password,
    // il nome si completa nel profilo. Chi si registrava da una pagina protetta torna comunque li' (redirectIntended).
    'post_register_path' => '/profile/edit',
];
