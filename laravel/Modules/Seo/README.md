# Seo — SEO automatico per Laraxot

Modulo SEO per Laraxot: sitemap e robots.txt dinamici, canonical, metatag, Open Graph e IndexNow automatici. Laravel 13, Filament 5.

## Perché esiste
Ogni sito Laraxot deve farsi trovare: sitemap, robots, canonical e anteprime social corrette senza lavoro manuale pagina per pagina.

## Cosa fa (verificato sul codice)
- Sitemap e robots.txt dinamici
- Canonical, metatag e Open Graph
- IndexNow per segnalare i contenuti ai motori
- Pannello Filament (AdminPanelProvider), richiede Xot e Cms

## Confini
I contenuti restano in Cms/Blog: Seo li rende trovabili, non li crea. Documenti e media in Media.

## Stack e stato
Branch `dev`. Dettagli e difetti noti in `docs/manuals/` e nel registro di bonifica. Ciò che non è verificato è marcato da verificare, mai promesso.

## Documentazione
Manuali per tipo di utente in [`docs/manuals/`](docs/manuals/).

## Sviluppo e contribuire
Lavora sul branch `dev`, modifiche piccole e verificate, descrizioni coerenti col codice reale.

## Licenza
MIT (file LICENSE presente in root, dove verificato; altrimenti da verificare).
