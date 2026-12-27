---
title: "Registrazione corta: quali campi chiede il RegisterWidget"
type: note
tags: [registrazione, gdpr, consensi, ux, project-agnostic]
created: 2026-12-27
updated: 2026-12-27
qmd: "registrazione corta campi RegisterWidget GdprConfigData registration_ask_name registration_confirm_password registration_single_consent validazione in linea requisiti password"
related:
  - "register-widget-copy-ownership.md"
---

# Registrazione corta

Il `RegisterWidget` crea l'account e salva la prova dei consensi. Di default chiede, come sempre: nome, cognome, email,
password e conferma, privacy, termini, marketing facoltativo. Ogni sito puo' accorciarlo dalla SettingPage del modulo
(o in `config/{tenant}/gdpr.php`), senza toccare il codice condiviso.

## Le tre impostazioni (`GdprConfigData`)

| Chiave | Default | Spenta / accesa |
|---|---|---|
| `registration_ask_name` | `true` | `false`: niente nome e cognome. Il nome mostrato e' la parte dell'email prima della @ (`CreateUserAction`), come per l'iscrizione dalla pagina di un evento; si completa nel profilo. Valori mandati a mano dal browser si ignorano. |
| `registration_confirm_password` | `true` | `false`: una sola casella password con "Mostra password". Chi sbaglia a digitare lo vede prima di inviare; verifica email e recupero password coprono il resto. |
| `registration_single_consent` | `false` | `true`: una casella obbligatoria "Ho letto l'informativa privacy e accetto le condizioni d'uso" con il link a entrambi i documenti. La stessa spunta vale per `terms_accepted`; `SaveGdprConsentsAction` salva comunque **due** prove distinte (`privacy_policy`, `terms_conditions`) con IP, user agent e versione del documento. |

## Cosa resta obbligatorio in ogni caso

- **Email e password** (politica `Password::defaults()` da `PasswordData` del modulo User).
- **Informativa privacy e condizioni d'uso**: casella non pre-spuntata, regola `accepted`, prova salvata (GDPR art. 7
  par. 1; l'informativa e' una presa visione, artt. 13-14; le condizioni sono la base contrattuale, art. 6.1.b). Unirle
  in una casella e' ammesso perche' nessuna delle due e' un consenso ex art. 6.1.a: sono entrambe condizioni del servizio.
- **Marketing**: casella separata, **facoltativa e non spuntata** (consenso libero e specifico, art. 7 par. 4 e
  considerando 32: niente caselle pre-spuntate). Si salva anche il rifiuto (`accepted_at = null`).
- **Verifica dell'email**: `email_verified_at` sempre `null` alla registrazione; `HandleSuccessfulRegistrationAction`
  manda il link firmato.

## Comportamento del modulo

- **Validazione in linea** (`RegisterWidget::updated()`): uscendo da un campo (`wire:model.blur`) si valida solo quel
  campo. L'email si controlla solo nella forma: "indirizzo gia' registrato" arriva all'invio, che e' limitato per IP
  (10 tentativi in 10 minuti), cosi' uscire dal campo non diventa un modo gratuito per sapere chi ha un account.
  La password non si valida in linea: la regola `uncompromised` interroga un servizio esterno.
- **Requisiti della password** (`getViewData()['passwordRules']`): testi tradotti (`gdpr::register.password_rules.*`)
  costruiti dalla stessa `PasswordData` che valida; chiave = controllo che la vista puo' fare nel browser
  (`min`, `mixed`, `letters`, `numbers`, `symbols`), `uncompromised` solo all'invio.
- **Dati per la vista** (`RegisterFormData::current()`, anche per le regole del widget): `askName`, `confirmPassword`, `singleConsent`, `passwordRules`, `passwordMin`. Una vista che non
  li legge resta valida: vede il modulo completo.
- **Dopo l'invio**: si torna alla pagina che aveva chiesto l'accesso (URL intended); altrimenti
  `GetPostLoginUrlAction::forRegistration()`, cioe' `auth.post_register_path` del tenant (es. il profilo
  da completare) o, se manca, la pagina d'arrivo del login.

## Test

- `Modules/Gdpr/tests/Feature/RegisterShortFormTest.php`: default completo, modulo corto, campi mandati a mano ignorati,
  messaggio della casella unica, validazione in linea senza rivelare account, dati per la vista, vista di riserva in 6 lingue.
- I test del modulo che presuppongono il modulo completo fissano la config con `tests/Support/FakeTenantGdprConfig.php`,
  cosi' non dipendono dalle scelte del sito che li esegue.
