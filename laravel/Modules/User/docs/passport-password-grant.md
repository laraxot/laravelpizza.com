---
title: "Passport: password grant acceso o spento per tenant"
type: decision
tags: [passport, oauth, sicurezza, tenant]
created: 2026-12-27
updated: 2026-12-27
qmd: "passport password grant enablePasswordGrant passport_enable_password_grant UserConfigData oauth token unsupported_grant_type mcp personal access token"
---

# Password grant di Passport

## Come funziona

`PassportServiceProvider::configurePasswordGrant()` chiama `Passport::enablePasswordGrant()` solo se
`UserConfigData::make()->passport_enable_password_grant` e' `true`. Il valore sta in `config/{tenant}/user.php` e si
cambia dalla SettingPage del modulo (solo super-admin). Il default del modulo resta `true` per non cambiare gli altri
progetti che condividono il modulo; Passport 13, da solo, lo terrebbe spento.

Con il grant spento `POST /oauth/token` con `grant_type=password` risponde **400 `unsupported_grant_type`**; gli altri
grant (client credentials, authorization code, refresh token, token personali) non cambiano.

## Perche' spegnerlo dove non serve

- Il client riceve username e password dell'utente: e' il flusso che OAuth 2.0 Security BCP (RFC 9700, par. 2.4)
  dice di non usare, e OAuth 2.1 lo toglie. Laravel lo documenta come "non piu' raccomandato".
- E' una seconda porta per provare password, fuori dal limite di tentativi del login del sito.

## LaravelPizza (#619): spento

Verifica fatta il 27/12/2026 sul codice e sulla documentazione del progetto:

- nessun codice chiama `/oauth/token` con `grant_type=password` (solo i test `ClientCredentials*` del modulo usano il
  grant `client_credentials`);
- nessun client "password" viene creato (`CreatePasswordClientAction` non ha chiamanti fuori dai test);
- il server MCP (`/api/mcp`, middleware `auth:api`) usa i **token personali** che l'utente crea e revoca nel profilo
  (`CreateOwnAssistantTokenAction`, `/profile/assistants`), non username e password;
- l'unico riferimento era la riga "Login: POST /oauth/token" di `Modules/Meetup/docs/api-endpoints.md`, corretta.

Quindi `config/local/laravelpizza/user.php` ha `passport_enable_password_grant => false`.
Test: `Modules/Meetup/tests/Feature/RegistrationAndAccountTest.php` ("the passport password grant is off on laravelpizza")
e, per il meccanismo, `Modules/User/tests/Unit/Datas/UserConfigDataTest.php`.

## Riaccenderlo

Solo per un client di prima parte che non puo' usare authorization code + PKCE: interruttore nella SettingPage di User,
oppure `passport_enable_password_grant => true` nel file del tenant, poi creare il client con
`php artisan passport:client --password`.
