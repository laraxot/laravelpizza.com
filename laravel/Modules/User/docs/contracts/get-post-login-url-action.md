---
title: "GetPostLoginUrlAction — contratto"
type: contract
owner: User
status: accepted
updated: 2026-12-27
action: "Modules\\User\\Actions\\Auth\\GetPostLoginUrlAction"
qmd: "GetPostLoginUrlAction pagina dopo login area-personale post_login_path post_register_path forRegistration locale localizeURL tenant"
---

# GetPostLoginUrlAction

Restituisce la pagina d'arrivo dopo login e registrazione quando nessuna pagina l'ha richiesta: l'area personale localizzata. Codice: `app/Actions/Auth/GetPostLoginUrlAction.php:21-39`.

## Input

- Nessuno. `forRegistration()` e' la variante usata dopo una registrazione (`HandleSuccessfulRegistrationAction` del modulo Gdpr).
- Legge la lingua corrente e la config.

## Output

- `string`: URL localizzato con `LaravelLocalization::localizeURL` (riga 37).

## Invarianti

| ID | Regola | Prova nel codice | Test |
|---|---|---|---|
| `POST-LOGIN-INV-1` | Se la lingua corrente non è tra quelle supportate si usa `app.locale` (default `it`). | righe 28-31 | `tests/Feature/Auth/AuthFlowRedirectsTest.php` e `tests/Unit/Filament/Widgets/Auth/LoginWidgetLocalizationTest.php` (riferimento alla classe) |
| `POST-LOGIN-INV-2` | Il percorso è letto da `auth.post_login_path`, con default `/area-personale`. | righe 35-37 | come sopra |
| `POST-LOGIN-INV-3` | `forRegistration()`: vale `auth.post_register_path` se è una stringa non vuota (LaravelPizza: `/profile/edit`, il profilo da completare dopo la registrazione corta); altrimenti la pagina del login. | `forRegistration()` | `tests/Feature/Auth/PostRegisterUrlTest.php` |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non verifica che la pagina di arrivo esista né che l'utente sia autenticato.
- Incoerenza da correggere: il docblock (riga 18) cita la chiave `xra.post_login_path`, mentre il codice legge `auth.post_login_path` (riga 35). Il contratto segue il codice.
