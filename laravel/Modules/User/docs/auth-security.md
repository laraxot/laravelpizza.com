---
title: "Sicurezza dell'accesso: revoca dopo il reset, sessioni, limiti sulle email"
type: reference
module: User
status: active
updated: 2026-12-26
qmd: "user auth security password reset revoke passport token remember AuthenticateSession logoutOtherDevices throttle verify email AuthThrottleScope"
---

# Sicurezza dell'accesso

Regole generiche del modulo User (valgono per ogni progetto che lo usa). Nascono dall'audit di sicurezza di laravelpizza
(issue #608): un account registrato con l'email di un altro, prima che il titolare lo reclami, non deve lasciare accessi
attivi dopo il reset della password.

## Reset della password: si revoca tutto

`Listeners\RevokeAccessOnPasswordResetListener` ascolta `Illuminate\Auth\Events\PasswordReset` (registrato in
`Providers\EventServiceProvider`) e chiama `Actions\Auth\RevokeUserAccessAction`:

- token Passport dell'utente revocati (personali, compresi quelli degli assistenti MCP, e password grant);
- refresh token revocati;
- token "ricordami" ruotato (il cookie degli altri dispositivi non vale più).

Una sola regola per tutti i flussi che emettono l'evento: pagina del tema (`password/[token]`), `Cms\Http\Volt\Password\TokenComponent`,
widget Filament (`ResetPasswordWidget`, `PasswordResetConfirmWidget`), `Http\Livewire\Auth\Passwords\Reset`.
Chi cambia la password da un flusso che non emette `PasswordReset` (es. "Cambia password" del profilo) chiama
`RevokeUserAccessAction` direttamente.

## Sessioni web: AuthenticateSession nel gruppo `web`

`Laravel` chiude le altre sessioni solo se `Illuminate\Session\Middleware\AuthenticateSession` è nella pipeline: salva
l'hash della password in sessione e, quando non corrisponde più, fa il logout. Il progetto lo aggiunge al gruppo `web`
(`bootstrap/app.php`, `$middleware->web(append: [...])`), così vale per le pagine Folio e per `/livewire/update`, con
qualsiasi driver di sessione (file, database, redis). Senza, `logoutOtherDevices()` non aveva effetto nel front office.
I pannelli Filament lo hanno già nei loro middleware.

## Limiti sugli invii che mandano email

`Actions\Auth\ConsumeAuthSubmissionSlotAction` + `Enums\AuthThrottleScope`: ogni invio conta (valido o no), una finestra per
IP (`MAX_PER_IP` = 10) e una per email (`maxPerEmail()`), `DECAY_SECONDS` = 600, con `RateLimiter::increment()` (non `hit()`).
Scope: `Register`, `ForgotPassword`, `VerifyEmail` (nuovo invio del link di verifica, 3 per email). Il messaggio è
`user::throttle.auth_form.retry.message` (`:seconds`), tradotto in it, en, de, es, fr, ru.

Va chiamata dentro il metodo Livewire: il middleware `throttle` di una pagina Folio vale solo per il GET, non per le
chiamate a `/livewire/update`.

## Politica password unica

`UserServiceProvider::registerPasswordRules()` imposta `Password::defaults()` da `Datas\PasswordData` (config `password.php`
del tenant). Registrazione, reset e cambio password usano `Password::defaults()`: nessuna copia della regola.

## API di registrazione senza assegnazione di massa

`Http\Controllers\Api\RegisterController` (oggi senza rotta) passava `$request->all()` a `create()`: con il `$fillable` di
`BaseUser` un client poteva impostare `type`, `is_active`, `email_verified_at`. Ora al modello arrivano solo `name`, `email` e
la password hashata, presi dai dati validati.

## RevokeUserAccessAction accetta UserContract

La firma è `execute(Modules\Xot\Contracts\UserContract $user)`: i confini del modulo controllano il contratto, non
`BaseUser` (guardia `tests/Unit/Contracts/UserContractBoundaryTest.php`).

## Nomi di dominio ammessi

Con l'intestazione `Host` falsa il sito costruiva canonical, redirect e link delle email (reset della password) sul dominio
dell'attaccante. `bootstrap/app.php` attiva `$middleware->trustHosts()`: fuori da `local` e dai test rispondono solo il
dominio di `APP_URL` e i suoi sottodomini, gli altri ricevono 400 (#626). Conseguenze: `APP_URL` deve essere giusto prima
del rilascio, e i controlli di salute vanno fatti con il nome del sito, non con l'IP.

## Test

- `Modules/Meetup/tests/Feature/Security/AccountSecurityTest.php` (reset e cambio password revocano token e sessioni,
  limiti su verifica e password dimenticata, politica password, token solo con email verificata).
- `Modules/User/tests/Unit/Actions/Auth/ConsumeAuthSubmissionSlotActionTest.php`.
