<?php

declare(strict_types=1);

/*
 * Impostazioni di Gdpr per LaravelPizza (Modules\Gdpr\Datas\GdprConfigData, SettingPage del modulo).
 * Registrazione corta (#619): solo email, password e una casella per informativa privacy e condizioni d'uso, come
 * l'iscrizione dalla pagina di un evento. Nome, foto e bio si aggiungono dopo, in /profile/edit (dove porta la
 * registrazione: auth.post_register_path). Il marketing resta facoltativo e non spuntato.
 * Perche' e cosa resta obbligatorio: Modules/Gdpr/docs/registration-short-form.md
 * Le chiavi non elencate (cookie) tengono i default del modulo.
 */
return [
    'registration_ask_name' => false,
    'registration_confirm_password' => false,
    'registration_single_consent' => true,
];
