---
title: Correzioni del front office dall'audit UX/accessibilità
issue: 608
---

# Correzioni del front office (audit UX, accessibilità, i18n)

Cosa è stato cambiato nel tema Meetup e perché. Ogni punto dice dove guardare.

## Header (`components/sections/header/v1.blade.php`)

- Voci: Home, Eventi, **Chi siamo** (`/about`), selettore lingua. Il marchio arriva da `navigation.site_title`.
- **Menu mobile da collegati**: stesse voci del menu desktop (`Modules/User/.../user-dropdown.blade.php`):
  I miei eventi, Profilo (`/profile/{id}`), Modifica profilo, Esci. Tolti "Dashboard" (404) ed "Eventi vicini"
  (la geolocalizzazione non esiste: era un redirect a `/events`). Etichette da `user::common.nav.*`.
- Avatar mobile: foto del profilo o iniziali locali, niente richieste a Gravatar.
- Pulsante del menu: `aria-expanded` corretto (vero a menu aperto), Esc chiude e riporta il focus sul pulsante.
  Lo gestisce `resources/js/app.js`; tolto l'`x-data` inutile.
- Pulsante "Registrati": gradiente `red-600 → red-700` (bianco su red-600 = 4,8:1). Il vecchio
  `red-500 → orange-500` scendeva a 2,8:1.

## Footer (`components/sections/footer/v1.blade.php`)

- Nessun `href="#"`. Tolti "Codice di condotta", "Blog", Facebook e Twitter: non esistono pagine né profili.
- Colonna Community: Eventi, Eventi passati, Chi siamo, Contatti, Registrati (o Modifica profilo da collegati).
- Riga legale su ogni pagina: Privacy, Termini di servizio, Cookie policy (GDPR art. 13).
- GitHub punta al repository pubblico del progetto, con avviso "apre in una nuova scheda" per lo screen reader.
- Header e footer restano nella Blade con testi da traduzioni: `content/sections/header.json` e `footer.json`
  non sono letti dalle viste (nessuna sezione del tema usa `$blocks`). Renderle CMS-driven è un lavoro a parte.

## JavaScript (`resources/js/app.js`)

Restano solo il menu mobile e il caricamento della chat dell'assistente. Tolti i residui di un e-commerce:
carrello `PizzaCart`, validazione di tutti i form con messaggi fissi in italiano, popup per qualunque errore JS,
smooth scroll che con `href="#"` lanciava un errore, `particles.js` (cercava un canvas inesistente) e la
registrazione del service worker `public/sw.js` (metteva in cache file inesistenti). Il nuovo script
de-registra il vecchio service worker dove era installato. La validazione la fanno Livewire e Filament,
lo scorrimento morbido il CSS (`scroll-smooth`).

## Blocchi

- **Hero** (`blocks/hero/main.blade.php`): il titolo va su due righe solo se ha due frasi; "Chi siamo" e
  "Contatti" non finiscono più con un "." rosso. Da collegati non si ripete due volte "Vedi eventi".
  Lo slogan è un `<p>`, non un `<h2>`. Icone da file (`meetup-pizza`, `meetup-wave-top`, `meetup-wave-bottom`).
- **Dettaglio evento** (`blocks/events/detail.blade.php`): stato a tre valori da `Event::timingStatus()`
  (vedi `Modules/Meetup/docs/event-timing-status.md`); "Data da definire" invece della data di oggi;
  niente avatar con lettere inventate, solo il numero reale con `trans_choice` ("1 persona si è iscritta");
  colonna laterale `lg:sticky lg:top-24` sotto l'header fisso; titoli dei riquadri laterali `h2`;
  `alt=""` sulla copertina (il titolo è già nell'h1).
- **Elenco eventi** (`blocks/events/list.blade.php`): badge "In corso"; "I miei eventi" vuoto ha un messaggio
  proprio e il pulsante "Scopri i prossimi meetup".
- **Banner CTA**: testo bianco su rosso (4,8:1) invece di `red-100` (3,9:1).
- **Chi siamo** (`blocks/about/story`, `values`): palette scura come il resto del sito; il segnaposto
  decorativo si vede solo da desktop.
- **Particelle** (`ui/particles.blade.php`): nessuna animazione con `prefers-reduced-motion: reduce`.

## Registrazione (`filament/widgets/auth/register.blade.php`)

Il pulsante "Mostra password" cambia davvero il tipo dei due campi e mostra una sola icona
(`aria-pressed`, `aria-controls`). Errori con `aria-invalid`/`aria-describedby`. Icone heroicons al posto
degli SVG inline; tolte le finte spunte sovrapposte alle checkbox.

## Viste eliminate (nessun riferimento)

`components/navigation`, `components/footer`, `components/layouts/navigation`, `components/ui/{header,theme-toggle,
accordion,tab,notifiche,toggle,hero,cookiebar,language}`, `components/blocks/services/*`,
`components/blocks/forms/login-card`. Verificato con grep su nomi vista, `x-…`, `pub_theme::…`, JSON del CMS e
risoluzione delle viste a runtime. Restano `layouts/guest` (usata da `Modules/Cms/.../GuestLayout`) e
`blocks/navigation/v1` (citata da `sections/header.json`).

## Lingua

`config/laravellocalization.php`: "Русский" con la Р cirillica (prima iniziava con una P latina).

## Test

`Modules/Meetup/tests/Feature/FrontOfficeAuditFixesTest.php`, `Modules/Meetup/tests/Unit/Models/EventTimingStatusTest.php`.
