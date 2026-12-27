---
title: "Audit UI/UX del front office e redesign Forno e pomodoro"
type: audit
issue: 617
story: ../stories/7-10-ui-ux-front-office.md
created: 2026-12-26
updated: 2026-12-26
---

# Audit UI/UX del front office e redesign "Forno e pomodoro"

Audit del sito pubblico (tema `Themes/Meetup` + pagine CMS) fatto il 26/12/2026 con screenshot reali (Playwright, 1440px e 390px, tema chiaro e scuro), misure nel DOM e lettura del codice. Criteri: tre skill di design di terzi (ui-ux-pro-max, taste-skill con taste-copywriting, impeccable). Nella stessa giornata il redesign ha corretto quasi tutto ([story 7-10](../stories/7-10-ui-ux-front-office.md)). Il sistema visivo nuovo è descritto in [`laravel/Themes/Meetup/docs/design-system.md`](../../laravel/Themes/Meetup/docs/design-system.md).

## 1. Sintesi

**Prima.** Il sito funzionava e reggeva sull'accessibilità di base (contrasti AA, skip link, label vere, nessun overflow, CLS 0), ma sembrava un template scuro generico e convertiva meno di quanto potesse:

- la home non mostrava il prossimo meetup: slogan e "Registrati ora" verso la creazione dell'account;
- su mobile l'iscrizione all'evento stava al 55% della pagina, senza una CTA fissa;
- particelle disegnate sopra il testo, emoji 🍕 che fluttuavano, blob, onde, griglie di card icona+titolo+testo uguali su home, chi siamo e contatti;
- nessuna immagine: un'icona calendario al posto di ogni copertina;
- tema chiaro irraggiungibile (nessun interruttore, `prefers-color-scheme` ignorato) e con sezioni scure fisse;
- copy generico o falso ("di tutto il mondo" per meetup italiani, "Community in Crescita", "57 posti" ripetuto tre volte nel dettaglio).

**Dopo.** Prima schermata con il prossimo evento vero e "Prenota il posto"; barra di iscrizione fissa su mobile; decorazioni tolte; tema chiaro e scuro coerenti che seguono il sistema, con interruttore nell'header; copertine generate dai dati reali; pagine con layout diversi; testi concreti in sei lingue; registrazione più corta; un solo design system con token, raggi, pulsanti e font dei titoli self-hosted.

## 2. Punteggio (rubrica audit di impeccable, 0-4 per dimensione)

| # | Dimensione | Prima | Dopo | Perché |
|---|---|---:|---:|---|
| 1 | Accessibilità | 3 | 4 | contrasto minimo misurato da 4,62:1 a 5,19:1 in 26 pagine/tema; tap target dell'header, del menu e del footer a 44px; un solo stile di focus (2px `--color-focus`, 6,7-7,25:1); il reduce-motion non azzera più il feedback |
| 2 | Prestazioni | 2 | 3 | niente `requestAnimationFrame` a pieno schermo; font dei titoli precaricato; `site.css` 140 KB → 21 KB con gzip (compressione in produzione da `.htaccess`). Resta Livewire su tutte le pagine (vedi §5) |
| 3 | Theming | 2 | 4 | token semantici unici per i due temi, scala neutra calda unica (niente slate e gray mescolati), tema chiaro raggiungibile e coerente in ogni sezione |
| 4 | Responsive | 3 | 4 | CTA di iscrizione fissa su mobile e riquadro subito dopo "Quando/Dove"; banner cookie da 230px a 118px |
| 5 | Integrità dell'implementazione | 1 | 3 | via particelle, emoji, blob, onde, gradienti, card intercambiabili e componenti morti; un segno di marchio (il taglio a fetta). Manca ancora la foto vera degli incontri |
| **Totale** | | **11/20** | **18/20** | da "accettabile, serve lavoro" a "buono" |

## 3. Problemi e stato

Formato: problema → stato (file principali).

### Critici

| ID | Problema | Stato |
|---|---|---|
| C1 | La home non mostra il prossimo meetup; la CTA porta all'account | **Corretto.** `blocks/hero/next-event` con data, sede, città, posti liberi e "Prenota il posto" verso `#iscrizione`; stato vuoto con l'ultimo incontro, "Eventi passati" e "Proponi un talk" (`GetNextPublicEventAction`) |
| C2 | Su mobile l'iscrizione è sepolta a metà pagina | **Corretto.** Hero basso, riquadro `#iscrizione` subito dopo "Quando/Dove", barra fissa in basso nascosta quando il riquadro è visibile (`initStickyEventCta`) |
| C3 | Particelle, emoji e blob, anche sopra il testo | **Corretto.** `components/ui/particles.blade.php` eliminato con le sue inclusioni, blob ed emoji della registrazione e le classi CSS relative |

### Alti

| ID | Problema | Stato |
|---|---|---|
| A1 | Tema chiaro irraggiungibile e incoerente | **Corretto.** Default dal sistema, interruttore nell'header (desktop e menu mobile, `aria-pressed`), ogni sezione su token; tolte le `@media (prefers-color-scheme)` in conflitto con `.dark` |
| A2 | Icone calendario al posto delle copertine | **Corretto** per gli eventi (`x-event-cover`: città, ora, giorno, mese, taglio a fetta). **Aperto**: foto vere per "Chi siamo" e per gli eventi passati (le deve fornire il proprietario, con il consenso delle persone) |
| A3 | Pagine fatte con lo stesso stampino | **Corretto.** Home: scaletta "Com'è una serata", numeri dal database, invito a proporre un talk, fascia finale con l'evento vero. Chi siamo: colonna di lettura e valori in lista. Contatti: email grandi + modulo. Testate interne solo titolo e riga |
| A4 | Copy vago, ripetitivo o falso | **Corretto.** Tabella del §4 applicata in it/en; testi nuovi in `lang/{it,en,de,es,fr,ru}/site.php`; posti detti una volta sola; organizzatore una volta sola; sede e indirizzo dal modello `Venue`; relatori e host reali nel "Programma" |
| A5 | Registrazione: troppi campi, titolo doppio, consenso contraddittorio | **Corretto in parte.** Titolo unico "Crea l'account", due colonne (vantaggi veri a sinistra, modulo `max-w-md`), nomi e password affiancati, "Mostra password", nota "Registrandoti accetti…" tolta, consensi come caselle semplici. **Restano** nome, cognome e conferma password e le due caselle separate privacy/termini: sono regole del `RegisterWidget` del modulo Gdpr (condiviso con altri progetti) e record di consenso distinti |
| A6 | Le card evento non danno i dati per decidere | **Corretto.** Data con giorno della settimana, città e orario, posti liberi, "Gratis", "Dettagli"; badge solo per In corso, Esaurito, Ultimi posti |

### Medi

| ID | Problema | Stato |
|---|---|---|
| M1 | Banner cookie fuori marchio e alto su mobile | **Corretto** lo stile (fondo `ink`, pulsante pomodoro, titolo solo per i lettori di schermo, 13px su mobile). Il testo resta quello del modulo Gdpr |
| M2 | Menu mobile e header | **Corretto.** Pulsante 44×44, icona che passa a "chiudi", focus sul primo link, chiusura al click; voci Eventi, Chi siamo, Contatti; un solo stile di pulsante; "Prenota il posto" nell'header quando c'è un evento aperto |
| M3 | Token incoerenti | **Corretto.** Un solo `@theme` con palette di base e token semantici; tolte la scala di spacing duplicata, le classi `.btn-*`/`.event-card` morte e gli hex della v3; `theme-color` caldo |
| M4 | Motion sparso, reduce-motion che azzera il feedback | **Corretto.** Niente `translate` in hover né input che si spostano; un solo momento (`lp-stamp` alla conferma dell'iscrizione e del modulo contatti); reduce-motion per componente |
| M5 | Focus incoerente | **Corretto.** Una regola `:focus-visible` con `--color-focus`; tolti i `focus:ring-*` dalle viste rifatte |
| M6 | Login: card dentro card e doppio titolo | **Corretto.** Una card `max-w-md`, H1 "Accedi" e una riga. Il messaggio d'errore delle credenziali è del modulo User: non toccato |
| M7 | Prestazioni delle risorse | **Verificato.** Compressione in produzione: `public_html/.htaccess` (`mod_brotli`/`mod_deflate`). Livewire: vedi §5 |
| M8 | Affordance false e ritocchi del dettaglio | **Corretto** (niente hover su elementi non cliccabili, data e orario nella stessa cella). Il pulsante "copia link" è del modulo Seo: non toccato |

### Bassi

| ID | Problema | Stato |
|---|---|---|
| B1 | Codice morto | **In parte.** Eliminati `ui/particles`, `ui/services-grid`, `ui/service-card`, `contact/info`, `sections/header.blade.php.old1`. Resta `blocks/navigation/v1` (citato da `sections/header.json`, non renderizzato) |
| B2 | `theme-color` blu | **Corretto** (`#16120f`) |
| B3 | Titoli senza tracking e bilanciamento | **Corretto** (tracking negativo, `text-wrap: balance` su h1-h3) |
| B4 | Debugbar visibile | Solo locale; in produzione `APP_DEBUG=false` (runbook) |
| B5 | Input file nativo nel profilo | **Aperto** (vista Livewire del profilo, fuori dalle pagine dell'audit principale) |
| B6 | Checkbox del consenso 16px | **Corretto** (20px). `autocomplete="current-password"` resta: il modulo accetta anche chi ha già un account |
| B7 | `/it/my-events` e `/it/profile` in 404 | **Corretto** (#619, story 7-13): alias Seo 301 verso `/events/my` e `/profile/edit` (stesso meccanismo di `/login`), ospite al login con URL intended; link vecchi corretti |
| B8 | Link del footer bassi su mobile | **Corretto** (44px su mobile) |

## 4. Testi sostituiti

| Dove | Prima | Dopo (it) | Dopo (en) |
|---|---|---|---|
| H1 home | "Sviluppatori Laravel. Pizza. Comunità." | "Meetup Laravel gratuiti, con la pizza." | "Free Laravel meetups, with pizza." |
| riga sotto | "Unisciti alla nostra community di sviluppatori Laravel" | "Talk tecnici su Laravel, Filament e Livewire, domande e una serata insieme." | "Technical talks on Laravel, Filament and Livewire, Q&A and an evening together." |
| CTA primaria | "Registrati ora" | "Prenota il posto" | "Save your seat" |
| sezione caratteristiche | "Perché scegliere i nostri Meetups?" + "unici e coinvolgenti" | "Com'è una serata Laravel Pizza" (senza sottotitolo) | "What a Laravel Pizza night looks like" |
| community | "Community in Crescita" / "di tutto il mondo" | "Chi inizia e chi lo usa da anni" | "Beginners and veterans" |
| città | "Punti di Incontro Multipli" | "In più città" | "In several cities" |
| CTA finale | "Pronto per iniziare?" / "la tua avventura Laravel" | "Prenota il posto al prossimo meetup" / "È gratis. Ti mandiamo la conferma via email e puoi liberare il posto quando vuoi." | "Save your seat at the next meetup" / "It's free…" |
| campo | "Modalita evento" | "Modalità" | "Format" |
| login | "Bentornato su Laravel Pizza Meetups!" | "Ti diamo il bentornato" (pagina: "Accedi") | "Welcome back" (page: "Log in") |
| menu | "Chi Siamo" | "Chi siamo" | "About" |
| iscrizione | "Iscriviti all'evento" | "Prenota il posto" | "Save your seat" |

## 5. Cosa resta e perché

- **Foto vere** degli incontri (chi siamo, eventi passati, copertine): le fornisce il proprietario con il consenso delle persone ritratte. I blocchi `about.story` ed `event-cover` le mostrano appena c'è un'immagine.
- **Livewire su ogni pagina**: ogni pagina Folio è un componente Volt (regola Folio + Volt del progetto), quindi `livewire.js` serve anche agli anonimi. In produzione è minificato e compresso. Toglierlo dalle pagine statiche vorrebbe dire rinunciare a Volt lì: decisione del proprietario.
- **Registrazione con meno campi** (nome e cognome facoltativi, niente conferma password, un consenso solo): richiede di cambiare il `RegisterWidget` del modulo Gdpr, condiviso con altri progetti, e il modo in cui si registrano i consensi.
- **Testo del banner cookie** e **messaggio di credenziali errate**: stanno nei moduli Gdpr e User.
- ~~Redirect di `/my-events` e `/profile` (B7)~~ fatto in story 7-13; **input file del profilo** (B5), **`navigation/v1`** (B1).
- **Back office**: stessi colori e font nel pannello Filament (lavoro separato sul back office).

## 6. Prima/dopo

Screenshot "prima" nell'audit originale (`fo/*.png`, non versionati). "Dopo", con i dati demo (`reset-demo.sh`):

![Home, desktop, tema chiaro: prossimo incontro nella prima schermata, card con copertine generate, scaletta della serata, numeri dal database, fascia finale](img/fo-dopo-home-desktop-chiaro.jpg)

![Mobile: home in tema scuro, dettaglio evento con la barra "Prenota il posto", banner cookie compatto](img/fo-dopo-mobile-home-dettaglio-cookie.jpg)

![Dettaglio evento, desktop, tema scuro: hero basso con copertina, Quando/Dove, riquadro di iscrizione, programma con relatori reali](img/fo-dopo-dettaglio-desktop-scuro.jpg)

![Elenco eventi, desktop, tema chiaro: filtri e card con data, città, orario, posti e "Gratis"](img/fo-dopo-eventi-desktop-chiaro.jpg)

![Chi siamo (chiaro), contatti (scuro) e registrazione (chiaro): tre layout diversi](img/fo-dopo-chi-siamo-contatti-registrazione.jpg)

**Misure dopo il redesign** (26/12/2026, server locale):

- contrasto: 0 testi sotto AA in 11 pagine × 2 temi; minimo misurato 5,19:1 (testo secondario sul footer chiaro);
- nessun overflow orizzontale e nessuna chiave di traduzione grezza in 15 pagine × 2 larghezze × 2 temi (it, en, de, ru);
- tema iniziale dal sistema verificato con `colorScheme` del browser;
- suite `Project` 581 test verdi, di cui 24 nuovi in `Modules/Meetup/tests/Feature/FrontOfficeDesignSystemTest.php`.

## 7. Livello di conoscenza e confidenza

| Area | Conoscenza | Confidenza | Criterio |
|---|---:|---:|---|
| Home, eventi, dettaglio, chi siamo, contatti | 90% | 90% | screenshot dopo a 1440/390, chiaro/scuro, test di comportamento |
| Registrazione, login, password dimenticata | 85% | 85% | screenshot e test; il messaggio d'errore delle credenziali non è stato rifatto |
| Contrasti | 85% | 85% | misura automatica nel DOM (esclusi testi su immagini) e calcolo dei token |
| Pagine da loggati (profilo, i miei eventi) | 60% | 70% | ristilizzate tramite token e alias delle scale; non fotografate da loggati |
| **Complessivo** | **~85%** | **~85%** | |
