# SEO del tema Meetup

Come il tema produce pagine che Google capisce e mostra bene. Report completo, numeri Lighthouse e strategia fuori dal codice: [`docs/seo/`](../../../../docs/seo-marketing/seo-overview.md) nella radice del progetto. Issue: laraxot/laravelpizza.com#584.

## Regola di base: il contenuto sta nell'HTML del server

Google esegue JavaScript, ma in un secondo passaggio, in differita e non sempre. Tutto ciò che deve essere indicizzato (titoli, testi, **link alle pagine evento**) va scritto da Blade, non da Alpine.

- `components/blocks/events/list.blade.php`: le card degli eventi sono un `@foreach` Blade. Alpine serve solo al filtro "tutti / in arrivo / passati" con `x-show` sulle card e un contatore per lo stato vuoto. Prima le card venivano da un `<template x-for>` alimentato da un JSON: nell'HTML non c'era nessun link agli eventi.
- Le chiavi di ogni card sono normalizzate nel `@php` del blocco, perché i dati possono arrivare anche dal JSON del CMS con chiavi mancanti.
- Test: `Modules/Meetup/tests/Feature/SeoTechnicalTest.php` ("the events list is rendered by the server").

## Titoli in ordine

Un solo `h1` per pagina, poi `h2`, poi `h3`, senza salti (axe `heading-order`).

- Le card degli eventi sono `h2` se il titolo del blocco è `h1` (pagina Eventi), `h3` se è `h2` (home, `heading_level: "h2"` nel JSON).
- Le colonne del footer sono `h2` (prima `h4` subito dopo un `h2`).
- Le feature della home sono una lista vera (`ul`/`li`): `role="listitem"` su `<article>` non è ammesso.

## Head: titolo, descrizione, hreflang, dati strutturati

Il `<head>` è del modulo Cms (`<x-cms::head>`, `Modules/Cms/app/View/Components/Head.php`); il layout `components/layouts/main.blade.php` passa titolo, descrizione e foglio di stile.

- Titolo `Pagina — Laravel Pizza Meetups`; la home ha il titolo del JSON (`home.json`: "Meetup Laravel gratuiti in Italia").
- `hreflang` solo per le lingue in cui la pagina è scritta (oggi it ed en), coerente con la sitemap; le altre lingue sono `noindex`.
- JSON-LD: Organization e WebSite in home, BreadcrumbList, e sulle pagine evento un `Event` completo (`Event::toSchemaOrg()` del modulo Meetup) collegato alla pagina con `@id`.
- Le viste che aggiungono roba al `<head>` usano `@push('head')`. Lo stack `meta` non viene mai stampato.

## Prestazioni (fanno parte del ranking)

- Visitatori anonimi: `resources/css/site.css` (Tailwind + `custom.css`, senza Filament). Chi è autenticato o sta nelle pagine `auth` riceve `app.css` con Filament e `@filamentScripts`. La scelta è `$needsFilament` nel layout.
- Bandiere del selettore lingua: `<img loading="lazy">` verso `public/images/flags/*.svg` (copie ottimizzate con svgo dal set del modulo UI). Inline, la sola bandiera spagnola pesava 50 KB per ogni copia del selettore (desktop e mobile) e portava `/it/events` a 180 KB di HTML; ora sono 80 KB. Lingua nuova: copiare la bandiera con `npx svgo -p 1 -i Modules/UI/resources/svg/flags/<codice>.svg -o Themes/Meetup/public/images/flags/<codice>.svg` (per `en` il file è `gb.svg`).
- Immagini delle card con `width`/`height` (niente spostamenti del layout) e `loading="lazy"` dalla quarta in poi.
- Compressione e cache degli asset: `public_html/.htaccess`, spiegati in [`docs/seo/performance.md`](../../../../docs/seo-marketing/performance.md).

## Immagine social

`public/images/social-share.jpg`, 1200×630, generata da `scripts/social-share-image.mjs`. È anche l'immagine di riserva del JSON-LD degli eventi senza copertina.

## Controllo

```bash
# dal progetto, con il sito in locale
npx lighthouse http://laravelpizza.local/it/events --preset=desktop --view
vendor/bin/pest Modules/Meetup/tests/Feature/SeoTechnicalTest.php
```

Obiettivo: SEO 100, accessibilità 100, prestazioni ≥ 90 su mobile. In locale "Best practices" resta a 79 solo per HTTPS.
