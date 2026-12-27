# Story 7.13: Registrazione corta, indirizzi dell'area personale e Passport senza password grant

Status: review

## Story

As a visitatore che vuole prenotare il posto a un meetup di LaravelPizza,
I want creare l'account con solo email, password e la casella obbligatoria di informativa e condizioni, e ritrovare "i miei eventi" e "il mio profilo" anche dai vecchi indirizzi,
so that mi registro in pochi secondi da telefono, completo nome e foto dopo, e nessun link mi porta a un 404.

Issue: laraxot/laravelpizza.com#619 (seguito di #617 e #608). Audit: [`docs/audit/ui-ux-front-office.md`](../audit/ui-ux-front-office.md) (B7), [`docs/audit/sicurezza.md`](../audit/sicurezza.md) (voce 9).

## Acceptance Criteria

1. La registrazione chiede solo cio' che serve per creare l'account e restare conformi: email, password, una casella obbligatoria (informativa privacy + condizioni d'uso, non spuntata) e il marketing separato, facoltativo e non spuntato; si salvano due prove distinte (privacy, termini) piu' il rifiuto o l'accettazione del marketing.
2. I campi facoltativi del profilo (nome, cognome, foto, bio) si chiedono dopo: la registrazione porta a `/{lingua}/profile/edit`, salvo che si arrivi da una pagina protetta (URL intended).
3. Il modulo condiviso Gdpr resta agnostico: il modulo completo e' il default, il sito sceglie i campi nella config del tenant (o nella SettingPage).
4. Autocomplete corretti (`email`, `new-password`), errori in linea all'uscita dal campo, requisiti della password visibili e spuntati mentre si scrive, un solo pulsante primario; funziona a 390 px, chiaro e scuro; la verifica dell'email continua a partire.
5. `/my-events` e `/profile` (con e senza lingua) portano a `/events/my` e `/profile/edit` con il meccanismo esistente (alias Seo), mai con rotte in `web.php`; l'ospite va al login e torna alla pagina chiesta. Link vecchi corretti.
6. Password grant di Passport: verificato se usato; se no, spento e documentato.
7. Test Pest nei test dei moduli; Pint, PHPStan, PHPMD sui file toccati, suite `Project` verde.

## Tasks / Subtasks

- [x] AC1-AC3: `GdprConfigData::registration_*` (+ SettingPage, traduzioni it/en), `RegisterFormData`, `RegisterWidget` (regole per tenant, `updated()`, una casella che vale per privacy e termini, nomi ignorati se non chiesti), `config/local/laravelpizza/gdpr.php`
- [x] AC2: `GetPostLoginUrlAction::forRegistration()` + `auth.post_register_path` (`/profile/edit`)
- [x] AC4: vista del tema `filament/widgets/auth/register.blade.php`; vista di riserva del modulo con le stesse opzioni (corretti anche `togglePassword` inesistente e URL non localizzati); traduzioni `gdpr::register.password_rules.*`, `consents.single_*`, `form.profile_later` in 6 lingue; tema ricompilato
- [x] AC5: alias in `config/local/laravelpizza/seo.php`; link in `blocks/navigation/v1` e `User::ui.app.auth-button`
- [x] AC6: `config/local/laravelpizza/user.php` `passport_enable_password_grant => false`; `Modules/User/docs/passport-password-grant.md`; `Modules/Meetup/docs/api-endpoints.md` corretto
- [x] AC7: test, controlli, prova nel browser (registrazione vera fino al profilo)
- [ ] Il modulo profilo (Meetup, `ProfileEditForm`) chiede nome e cognome obbligatori: un invito "completa il profilo" sopra il form sarebbe piu' chiaro (modulo Meetup, altro agente)
- [ ] Default del modulo User `passport_enable_password_grant = true`: valutare `false` per tutti i progetti (Passport 13 e OAuth 2.1 lo tengono spento)

## Dev Agent Record

### Scelte

- **Perche' anche il nome dopo**: l'iscrizione dalla pagina di un evento (story 7-6) crea gia' l'account con sola email e password; il nome mostrato e' la parte dell'email prima della @ (`CreateUserAction`). La registrazione ora fa lo stesso, e porta al profilo per completarlo.
- **Niente conferma password**: c'e' "Mostra password"; la verifica email e il recupero password coprono gli errori di battitura.
- **Una casella per informativa e condizioni**: nessuna delle due e' un consenso ex art. 6.1.a (presa visione artt. 13-14; contratto art. 6.1.b), quindi possono stare insieme; il marketing, che e' un consenso, resta separato e non spuntato (art. 7.4, considerando 32).
- **Validazione in linea dell'email solo nella forma**: "indirizzo gia' registrato" solo all'invio, limitato per IP, per non offrire un controllo gratuito di chi ha un account.
- **Redirect con gli alias Seo** (`RedirectToCanonicalPath`, 301): e' il meccanismo gia' usato per `/login`; `/profile/{id}` non e' toccato (corrispondenza esatta).
- **Passport**: nessun chiamante del grant password (solo test `client_credentials`), MCP con token personali; spento per tenant, default del modulo invariato per gli altri progetti.

### File principali

Gdpr: `Datas/GdprConfigData`, `Datas/RegisterFormData`, `Filament/Widgets/Auth/RegisterWidget`, `Filament/Pages/SettingPage`, `Actions/Registration/HandleSuccessfulRegistrationAction`, vista di riserva, `lang/*/register.php`, `lang/{it,en}/setting.php`. User: `Actions/Auth/GetPostLoginUrlAction`, `ui/app/auth-button`. Tema: `filament/widgets/auth/register.blade.php`, `blocks/navigation/v1.blade.php`. Tenant: `config/local/laravelpizza/{gdpr,user,seo,auth}.php`.

### Test

`Modules/Meetup/tests/Feature/RegistrationAndAccountTest.php` (30 test: campi, autocomplete, requisiti, consensi, mail di verifica, profilo, intended, validazione in linea, alias in 3 lingue, ospite al login con intended, profilo pubblico intatto, link del tema, grant password 400), `Modules/Gdpr/tests/Feature/RegisterShortFormTest.php`, `Modules/User/tests/Feature/Auth/PostRegisterUrlTest.php`; aggiornati `Meetup/tests/Feature/{Auth/AuthTest,AuthTest,FrontOfficeAuditFixesTest}.php` e i test Gdpr del modulo completo (config fissata con `tests/Support/FakeTenantGdprConfig.php`).

### Docs

`Modules/Gdpr/docs/registration-short-form.md`, `Modules/Gdpr/docs/register-widget-copy-ownership.md`, `Modules/User/docs/passport-password-grant.md`, `Modules/User/docs/contracts/get-post-login-url-action.md`, `Themes/Meetup/docs/register-page.md`, `Themes/Meetup/docs/dashboard-and-profile.md`.
