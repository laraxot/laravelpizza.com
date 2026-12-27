# Story 7.10: Redesign UI/UX del front office ("Forno e pomodoro")

Status: review

## Story

As a visitatore del sito di LaravelPizza (da telefono o da computer, di giorno o di sera),
I want vedere subito il prossimo meetup con data, città e posti liberi e prenotare il posto in un gesto, su un sito leggibile in tema chiaro e scuro,
so that decido in pochi secondi se andarci, senza passare da slogan, decorazioni o pagine tutte uguali.

Issue: laraxot/laravelpizza.com#617. Audit e prima/dopo: [`docs/audit/ui-ux-front-office.md`](../audit/ui-ux-front-office.md). Design system: [`laravel/Themes/Meetup/docs/design-system.md`](../../laravel/Themes/Meetup/docs/design-system.md).

## Acceptance Criteria

1. La prima schermata della home mostra il prossimo evento pubblicato reale (titolo, giorno, data, ora, sede e città, posti liberi su totale, "Gratis") con la CTA "Prenota il posto" / "Save your seat" verso l'iscrizione nel dettaglio (`#iscrizione`); senza eventi futuri mostra uno stato vuoto curato (ultimo incontro, eventi passati, proponi un talk) e nessun evento inventato. Lo slogan generico non c'è più.
2. Nel dettaglio evento su mobile c'è una barra fissa in basso con posti e "Prenota il posto", nascosta quando il riquadro dell'iscrizione è visibile; l'hero è basso; posti e organizzatore compaiono una volta sola; il programma mostra relatori e host reali.
3. Niente particelle, emoji, blob, onde o gradienti decorativi; un solo momento animato (conferma dell'iscrizione) che con reduce-motion diventa un cambio istantaneo, senza togliere i feedback.
4. Il tema segue la preferenza di sistema, si cambia da un interruttore nell'header (desktop e menu mobile) e ogni sezione è coerente nei due temi.
5. Un evento senza immagine ha una copertina generata dai dati reali (città, ora, giorno, mese) con il segno del marchio, al posto dell'icona calendario.
6. Home, chi siamo e contatti hanno layout diversi (scaletta della serata e numeri dal database; colonna di lettura e valori in lista; email grandi e modulo).
7. Testi dell'audit sostituiti in it/en, testi nuovi in it, en, de, es, fr, ru; nessuna chiave di traduzione grezza nelle pagine pubbliche.
8. Registrazione con un solo titolo, larghezza leggibile, campi affiancati, consensi chiari; privacy e termini restano obbligatori.
9. Un solo design system: token semantici per i due temi, un raggio per controlli e card, uno stile di pulsante, Bricolage Grotesque self-hosted per i titoli e Inter per il testo; niente hex duplicati.
10. Banner cookie nei colori del sito e compatto su mobile; compressione delle risorse verificata.
11. Contrasto AA misurato dei testi principali nei due temi; test Pest dei comportamenti nuovi; suite `Project` verde; Pint, PHPStan sui file PHP toccati e controllo delle convenzioni docs verdi.

## Tasks / Subtasks

- [x] Dati: `Event::toBlockArray()` con parti della data localizzate (mese al genitivo per il russo), posti liberi, flag gratis/esaurito/ultimi posti, sede; `Event::spotsLeft()`, `hasFewSpotsLeft()`; `GetNextPublicEventAction` (memoizzata per richiesta), `GetCommunityStatsAction` (AC 1, 6)
- [x] Design system in `custom.css`: token chiaro/scuro, palette di base unica, alias caldi di slate/gray/red per le viste dei moduli, utility `btn-*`, `card`, `badge`, `field*`, `slice-cut`, focus unico, banner cookie, motion (AC 3, 9, 10)
- [x] Font: `@fontsource-variable/bricolage-grotesque` (preload del file latino), Inter invariato (AC 9)
- [x] Layout: tema da sistema + interruttore, `theme-color`; header e footer rifatti (44px, Contatti, "Prenota il posto" verso l'evento aperto); `app.js` con menu, tema, barra di iscrizione (AC 2, 4)
- [x] Blocchi: `hero.next-event`, `home.evening`, `home.community`, `cta.next-event`, `hero.page`, `x-event-cover`; `events.list`, `events.detail`, `about.*`, `contact.main`, `legal.article`, errori, auth e profilo sui token; `hero.main`, `features.grid`, `cta.banner` ridisegnati per gli altri tenant (AC 1, 2, 5, 6)
- [x] JSON CMS di home, chi siamo e contatti con chiavi di traduzione (tutte le lingue) (AC 6, 7)
- [x] Testi: `lang/*/site.php` in sei lingue, sostituzioni dell'audit in `home`, `auth`, `event`, `navigation`, `event_registration` (AC 7)
- [x] Registrazione e accesso: una card, un titolo, vantaggi veri, campi affiancati, nota contraddittoria tolta (AC 8)
- [x] Eliminati `ui/particles`, `ui/services-grid`, `ui/service-card`, `contact/info`, `header.blade.php.old1` e le pagine docs superate (particelle, palette, animazioni)
- [x] Test: `FrontOfficeDesignSystemTest` (24 casi) e aggiornamento dei test dell'header, del dettaglio, della registrazione e della SEO (AC 11)
- [x] Screenshot dopo a 1440/390 in chiaro e scuro, contrasti misurati, audit con prima/dopo in `docs/audit/` (AC 11)
- [ ] Foto vere degli incontri (proprietario, con consenso) per chi siamo, eventi passati e copertine
- [ ] Decisioni del proprietario: Livewire sulle pagine statiche (Volt)
- [x] Campi del `RegisterWidget` e redirect di `/my-events` e `/profile`: story 7-13 (#619)
- [ ] Back office con gli stessi colori e font (lavoro separato)

## Dev Agent Record

### Agent Model Used

Claude Opus 5.5 (Claude Code), worktree `ui-fo-ui` da `origin/dev`.

### Scelte

- **Token che cambiano con `.dark`** invece di varianti `dark:` in ogni vista: una utility (`bg-surface`, `text-muted`) vale per entrambi i temi, ed è impossibile dimenticare una sezione.
- **Alias caldi di `slate`/`gray`/`red`** verso `stone` e il pomodoro: le viste dei moduli che non sono del tema (menu utente, pagine Gdpr) restano coerenti senza toccarle. Le viste nuove usano solo i token semantici.
- **Componenti con `@utility`**: Tailwind 4 non permette `@apply` di classi in `@layer components`.
- **`once()` in un metodo statico** per la query del prossimo evento: header, hero e fascia finale la chiedono nella stessa richiesta, con istanze diverse dell'Action.
- **Copertine generate** invece di immagini di stock: sono informazione vera e non serve nessun file.
- **Registrazione**: restano nome, cognome, conferma password e due consensi separati, perché sono regole e record di consenso del `RegisterWidget` del modulo Gdpr, condiviso con altri progetti.
- **Icone tema**: `<x-filament::icon icon="heroicon-o-moon|sun">` e non `<x-heroicon-o-moon>`: con il componente Blade diretto, dopo il rendering dell'header il `view:cache` lanciato da `Volt::test` falliva compilando una vista del modulo User (`phosphor-storefront-duotone`). Causa non approfondita.

### Verifiche

- Suite `Project`: 581 test verdi (`DB_DATABASE=lp_foui_data_test DB_DATABASE_USER=lp_foui_user_test vendor/bin/pest --testsuite=Project`).
- PHPStan sui file PHP toccati: nessun errore. Pint: verde.
- Contrasto nel DOM (11 pagine × 2 temi): 0 testi sotto AA, minimo 5,19:1 (prima 4,62:1).
- 15 pagine × 2 larghezze × 2 temi (it, en, de, ru): nessun overflow, nessuna chiave grezza, tema iniziale dal sistema.
- `python3 .github/scripts/check-docs-conventions.py`: verde.

### File List

- `laravel/Modules/Meetup/app/Models/Event.php`, `app/Actions/Event/GetNextPublicEventAction.php`, `app/Actions/Event/GetCommunityStatsAction.php`, `docs/event-presentation-data.md`
- `laravel/Modules/Meetup/resources/views/livewire/{event-registration,contact-form,profile-edit-form}.blade.php`, `lang/{it,en}/event_registration.php`
- `laravel/Modules/Meetup/tests/Feature/FrontOfficeDesignSystemTest.php` (nuovo) e test aggiornati: `AuthTest`, `EventDetailPageTest`, `FrontOfficeAuditFixesTest`, `HeaderLocalizationTest`, `HeaderNavigationTest`, `SeoTechnicalTest`
- `laravel/Themes/Meetup/resources/css/{custom,site,app}.css`, `resources/js/app.js`, `package.json`, `public/` (build)
- `laravel/Themes/Meetup/resources/views/`: layout `main`, header e footer, `event-cover`, blocchi `hero/*`, `home/*`, `cta/*`, `events/*`, `about/*`, `contact/main`, `legal/article`, `features/grid`, `profile/*`, `errors/page`, `ui/{auth-card,auth-field,language-switcher}`, pagine e widget di auth
- `laravel/Themes/Meetup/lang/*/site.php` (nuovi) e `lang/{it,en}/{home,auth,event,navigation}.php`
- `laravel/config/local/laravelpizza/database/content/pages/{home,about,contact}.json`
- `laravel/Themes/Meetup/docs/design-system.md`, `docs/audit/ui-ux-front-office.md`, `docs/audit/img/fo-dopo-*.jpg`
