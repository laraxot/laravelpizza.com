---
title: "Sicurezza dell'account nel front office Meetup"
type: reference
module: Meetup
status: active
updated: 2026-12-26
qmd: "meetup account security assistant token mcp verified email password change revoke signup deleted account enumeration"
---

# Sicurezza dell'account (front office)

Correzioni dell'audit di sicurezza (issue #608). Le regole generiche (revoca dopo il reset, `AuthenticateSession`, limiti
sugli invii) sono nel modulo User: `Modules/User/docs/auth-security.md`.

## Token degli assistenti AI solo con email verificata

Scenario: qualcuno registra l'email di un altro, crea un token MCP valido 6 mesi e lo usa anche dopo che il titolare ha
ripreso l'account con "password dimenticata".

- `Actions\Profile\CreateOwnAssistantTokenAction` rifiuta un utente con email non verificata
  (`DomainException(CreateOwnAssistantTokenAction::EMAIL_NOT_VERIFIED)`).
- `Http\Livewire\AssistantTokens` mostra l'avviso `meetup::assistant_tokens.create.unverified` con il link alla verifica.
- `/api/mcp` richiede `auth:api` + `verified` (`routes/api.php`): un token ottenuto per altre vie (es. `api/user/login`)
  da un account non verificato non usa l'MCP.

## Cambio password dal profilo

`Actions\Profile\ChangeOwnPasswordAction`: nuova password, poi `RevokeUserAccessAction` (token Passport, refresh token,
"ricordami"), poi `logoutOtherDevices()` per rigenerare il cookie "ricordami" del dispositivo corrente. Le altre sessioni
cadono per `AuthenticateSession` (gruppo `web`). `Http\Livewire\ProfileEditForm::changePassword()` valida con
`Password::defaults()`, la stessa regola della registrazione e del reset (prima `Password::min(8)`).

## Iscrizione rapida all'evento (email + password)

`Actions\Event\SignUpAndJoinEventAction`:

- account cancellato dal titolare (`deleted_at`): stesso errore `email_taken` della password sbagliata, anche con la
  password giusta; niente iscrizione, niente mail di conferma, niente nuovo account;
- enumerazione: che un'email abbia già un account lo rivela anche la registrazione (regola `unique`) e lo deve rivelare
  ogni flusso che crea account; qui non si aggiunge altro (un solo messaggio) e `EventRegistration` limita i tentativi
  a 5 al minuto per IP.

## Upload di immagini

La copertina dell'evento (`EventForm`) usa `Modules\UI\Filament\Components\SafeImageUpload` (solo JPEG, PNG, WebP, max
5 MB): vedi `Modules/UI/docs/media-upload.md`.

## Test

- `tests/Feature/Security/AccountSecurityTest.php`
- `tests/Unit/Filament/SafeImageUploadTest.php`
- `tests/Feature/ProfileAssistantTokensTest.php`
