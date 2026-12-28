<?php

declare(strict_types=1);

/*
 * Impostazioni di Gdpr per LaravelPizza (Modules\Gdpr\Datas\GdprConfigData, SettingPage del modulo).
 * Registrazione corta (#619): solo email, password e una casella per informativa privacy e condizioni d'uso, come
 * l'iscrizione dalla pagina di un evento. Nome, foto e bio si aggiungono dopo, in /profile/edit (dove porta la
 * registrazione: auth.post_register_path). Il marketing resta facoltativo e non spuntato.
 * Perche' e cosa resta obbligatorio: Modules/Gdpr/docs/registration-short-form.md
 * Barra dei cookie spenta (#626): il sito usa solo cookie tecnici e per questi il Garante non chiede il banner (FAQ 12,
 * provv. 10.6.2021 n. 231): basta la pagina /cookie-policy, linkata nel footer. La barra spostava la pagina al
 * caricamento (CLS 0,13 su telefono). Se si dichiara un cookie non tecnico la barra del consenso torna da sola.
 * Le chiavi non elencate (cookie) tengono i default del modulo.
 */
return [
    'info_banner' => false,
    'registration_ask_name' => false,
    'registration_confirm_password' => false,
    'registration_single_consent' => true,
];
