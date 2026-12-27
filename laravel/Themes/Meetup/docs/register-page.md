---
title: "Pagina di registrazione"
type: guide
status: active
theme: Meetup
updated: 2026-12-27
qmd: "registrazione corta email password casella unica privacy termini requisiti password validazione in linea register page registrazione signup clickbait gdpr consensi widget layout animazioni wcag seo traduzioni gdpr::register particles"
---

# Pagina di registrazione

La registrazione e' la pagina a piu' alta conversione del sito: deve essere accattivante ma accessibile, tradotta e conforme al GDPR. Questa pagina riassume com'e' fatta davvero, chi possiede cosa e cosa e' stato deciso o scartato. Le altre pagine di auth stanno in [authentication-ui-ux](authentication-ui-ux.md).

## Chi possiede cosa

| Livello | File | Responsabilita' |
|---|---|---|
| Tema | `Themes/Meetup/resources/views/pages/auth/register.blade.php` (Folio, `name('register')`, `middleware(['guest'])`) | cornice: titolo, vantaggi, link al login, scheda del form |
| Modulo Gdpr | `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget` (Livewire, estende `XotBaseWidget`) | campi (secondo il tenant), validazione anche in linea, rate limit, consensi, creazione utente, requisiti password |
| Modulo Gdpr | `Modules/Gdpr/lang/<locale>/register.php` (`gdpr::register.*`) | testi del form |
| Modulo User | `CreateUserAction`, `LogRegistrationAction`, `PasswordData`, `GetPostLoginUrlAction` | creazione utente, log, regole password, pagina d'arrivo |
| Tema | `Themes/Meetup/resources/views/filament/widgets/auth/register.blade.php` | markup del form sul design system del sito (la vista di riserva del modulo resta per gli altri temi) |
| Tenant | `config/local/laravelpizza/gdpr.php`, `auth.php` (`post_register_path`) | quali campi chiedere, dove arrivare dopo |

La pagina del tema non contiene logica: e' una scelta dell'[ADR](adr/auth-forms-are-module-widgets.md) ed e' verificata da `PagesAndAuthFormsContractTest`. Proprieta' dei testi del widget: `Modules/Gdpr/docs/register-widget-copy-ownership.md`; campi per tenant: `Modules/Gdpr/docs/registration-short-form.md`.

## Il form di LaravelPizza (registrazione corta, #619)

Solo cio' che serve per creare l'account e restare conformi:

1. **Email** (`autocomplete="email"`, `autocapitalize="none"`, `spellcheck="false"`), unica.
2. **Password** (`autocomplete="new-password"`) con "Mostra password" (Alpine, senza richiesta al server, `aria-pressed`)
   e, sotto, i **requisiti** della politica del tenant (`PasswordData`: 12 caratteri, maiuscola e minuscola, numero,
   simbolo, non compromessa) collegati al campo con `aria-describedby="password-rules"`; ogni requisito si spunta
   mentre si scrive (stesse espressioni Unicode delle regole Laravel) e ha lo stato anche per i lettori di schermo.
   Niente "Conferma password": la vede chi la scrive, e la verifica email e il recupero password coprono gli errori.
3. **Una casella obbligatoria** "Ho letto l'informativa privacy e accetto le condizioni d'uso", non spuntata, con i link
   localizzati (nuova scheda) a `/privacy` e `/terms`. Si salvano due prove distinte (privacy e termini).
4. **Marketing**: casella separata, facoltativa, non spuntata.
5. **Un solo pulsante primario** "Crea l'account" e, sotto, "Nome, foto e biografia li aggiungi dopo, dal tuo profilo."

Nome e cognome si chiedono dopo: la registrazione porta a `/{lingua}/profile/edit` (`auth.post_register_path`), salvo
che si arrivi da una pagina protetta (URL intended, es. `/events/my`). Il nome mostrato intanto e' la parte dell'email
prima della @, come per l'iscrizione dalla pagina di un evento.

Errori: in linea all'uscita dall'email (solo la forma) e al cambio delle caselle; all'invio tutti, sotto ogni campo con
`role="alert"`, `aria-invalid` e `aria-describedby`; nomi dei campi uguali alle etichette (`validationAttributes()`).
Anti-abuso: 10 invii per IP in 600 secondi. Il widget e' visibile solo agli ospiti; dopo l'invio parte l'email di
verifica (`verification.notice`).

Verificato a 1440 e 390 px, chiaro e scuro (nessuno scorrimento orizzontale), e con una registrazione vera nel browser
fino al profilo, consensi in tabella e mail di verifica nel log.
Test: `Modules/Meetup/tests/Feature/RegistrationAndAccountTest.php`, `Modules/Meetup/tests/Feature/Auth/AuthTest.php`.

## Decisioni e lezioni

- **La pagina non e' una copia 1:1 di laravelpizza.com/register**: l'originale ha tre campi e nessun consenso; la nostra ha email, password e la casella obbligatoria di informativa e condizioni (piu' il marketing facoltativo). Non togliere la casella obbligatoria per accorciare ancora. Lezione generale: prima di allineare una pagina all'originale, guardarla davvero (vedi [visual-parity](visual-parity.md)) e non aggiungere o togliere elementi a memoria.
- Tono "clickbait" (titolo, sottotitolo, benefici, CTA orientata all'azione) ma sempre veritiero: niente numeri inventati (utenti, urgenza finta). I testi vivono in chiavi di traduzione; vedi social-share-and-marketing.
- Contrasto, focus visibile, bersagli 44x44 px, errori associati ai campi: criteri in [accessibility](accessibility.md); consensi e informative: gdpr-compliance.
- Idee valutate e **non implementate** (non assumerle presenti): registrazione con social login in primo piano (esiste `SocialLoginWidget` nel modulo User ma la pagina non lo usa), wizard multi-step con progress, signup a zero campi (link magico), etichette flottanti. Sono candidate per [roadmap](roadmap.md), da fare dentro il widget (logica nel modulo), non nella Blade.

## Vedi anche

- [authentication-ui-ux](authentication-ui-ux.md) — login, password, verifica, logout
- gdpr-compliance, [accessibility](accessibility.md), [seo-structured-data](seo-structured-data.md)
- [localization-standard](localization-standard.md)
