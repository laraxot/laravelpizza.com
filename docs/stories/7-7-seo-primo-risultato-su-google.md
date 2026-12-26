# Story 7.7: SEO tecnico per arrivare primi su Google

Status: review

## Story

As a Organizzatore di LaravelPizza,
I want che il sito compaia per primo cercando "laravel pizza" e tra i primi per "meetup laravel" in Italia,
so that nuove persone trovano i meetup senza passare da altri siti.

Issue: laraxot/laravelpizza.com#584. Report: `docs/seo-marketing/seo-overview.md`.

## Acceptance Criteria

1. Ogni pagina ha titolo e descrizione propri; `hreflang` solo per le lingue scritte, coerente con la sitemap.
2. Le pagine evento pubblicano un JSON-LD `Event` valido per Google (indirizzo, `offers`, organizzatore, immagine, `@id`).
3. La sitemap contiene le pagine evento pubblicate e non le bozze; robots.txt dinamico con `Sitemap:`.
4. Link e titoli degli eventi sono nell'HTML del server (leggibili senza JavaScript).
5. Lighthouse: SEO 100 e accessibilità 100 su home, eventi, dettaglio; prestazioni ≥ 90 su mobile.
6. Compressione e cache degli asset documentate per Apache e nginx.

## Tasks / Subtasks

- [x] `<x-cms::head>`: titolo/descrizione per pagina, hreflang, Organization/WebSite, briciole
- [x] `Event::toSchemaOrg()` completo; `ListEventSitemapPathsAction` taggata `SitemapPathsContract::TAG`
- [x] robots.txt statico rimosso; immagine social 1200×630 (`scripts/social-share-image.mjs`)
- [x] `site.css` senza Filament per i visitatori; brotli/gzip e cache in `public_html/.htaccess`
- [x] Lista eventi generata dal server (prima `<template x-for>`: zero link agli eventi nell'HTML)
- [x] Bandiere del selettore lingua come immagini lazy: `/it/events` da 180 a 80 KB di HTML
- [x] Ordine dei titoli (footer, card) e lista vera nelle feature: accessibilità 100
- [x] Test `SeoTechnicalTest` (9), docs `docs/seo-marketing/` e `Themes/Meetup/docs/seo.md`
- [ ] Fuori dal codice, per chi gestisce dominio e community: deploy al posto della pagina Hostinger, Search Console, laravel.com/community, dev.events, meetup.com, Luma (`docs/seo-marketing/seo-overview.md` §4)

## Dev Agent Record

Lighthouse prima → dopo (mobile): `/it` 57 → 98, `/it/events` 56 → 97, dettaglio evento 61 → 94; LCP da 6–10 s a 2 s.
"Best practices" 79 solo per HTTPS assente in locale.
