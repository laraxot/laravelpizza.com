---
title: "Seo: mappa dei file della documentazione"
type: index
status: active
module: Seo
tags: [seo, indice]
qmd: "seo indice documentazione mappa pagine adr contracts stories"
---

# Seo: mappa dei file della documentazione

Una riga per file. Il modulo presenta se stesso in [README.md](./README.md); l'indice per funzione e' [index.md](./index.md).

## Pagine di riferimento

- [README.md](./README.md): cosa fa il modulo, tabella delle funzioni, comandi di qualita'.
- [architecture.md](./architecture.md): confini del modulo, livelli di `app/`, regole di costruzione, redirect canonico.
- [metatag.md](./metatag.md): facade `Metatag`, adapter, stato per richiesta, `MetatagData` e `MetatagDataContract`.
- [services-to-adapters-conversion.md](./services-to-adapters-conversion.md): da `MetatagService` alla facade con adapter.
- [social-share.md](./social-share.md): link di condivisione, componente Blade, widget, traduzioni.
- [promotion.md](./promotion.md): post per i canali ufficiali e outreach, bozze scritte dall'AI e approvate a mano.
- [configuration.md](./configuration.md): `SeoConfigData`, alias di pagina, chiave IndexNow, rotte, comandi artisan.
- [testing-and-quality.md](./testing-and-quality.md): gate, mappa dei test, cause radice chiuse per PHPStan livello max.
- [roadmap.md](./roadmap.md): cosa esiste oggi e cosa e' solo pianificato (JSON-LD di dettaglio, analytics).
- [references.md](./references.md): pacchetti e letture esterne consultati.
- [qmd-setup.md](./qmd-setup.md): ricerca locale nei docs con QMD.

## Decisioni (`adr/`)

- [adr/README.md](./adr/README.md): indice delle decisioni del modulo.
- [adr/0001-robots-disallow-subset-of-head-noindex.md](./adr/0001-robots-disallow-subset-of-head-noindex.md): `Disallow` di `robots.txt` sottoinsieme del `noindex` del `<head>`.
- [adr/0002-search-engine-presence.md](./adr/0002-search-engine-presence.md): presenza nei motori, IndexNow, nessun file "per l'AI", sameAs.
- [adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md](./adr/0003-sitemap-built-in-seo-fed-by-tagged-sources.md): la sitemap la costruisce solo Seo, alimentata da sorgenti col tag `seo.sitemap.paths`.
- [adr/0004-search-for-agents-endpoint.md](./adr/0004-search-for-agents-endpoint.md): ricerca per gli agenti AI su `/.well-known/search`.

## Contratti (`contracts/`)

- [contracts/README.md](./contracts/README.md): cosa promettono le Action che parlano con l'esterno.
- [contracts/build-sitemap-action.md](./contracts/build-sitemap-action.md): `sitemap.xml`.
- [contracts/build-robots-txt-action.md](./contracts/build-robots-txt-action.md): `robots.txt`.
- [contracts/submit-index-now-action.md](./contracts/submit-index-now-action.md): invio delle URL a IndexNow.
- [contracts/serve-index-now-key-action.md](./contracts/serve-index-now-key-action.md): file pubblico della chiave `/{chiave}.txt`.
- [contracts/search-site-for-agents-action.md](./contracts/search-site-for-agents-action.md): ricerca per gli agenti.

## Story (`stories/`)

Numerate per modulo (`NNNN-titolo.story.md`, Xot ADR 0040); elenco completo nella cartella [stories/](./stories/).

- [stories/0003-phpstan-cleanup-seo.story.md](./stories/0003-phpstan-cleanup-seo.story.md) e le [note di sviluppo](./stories/0003-phpstan-cleanup-seo-dev.md): pulizia PHPStan.
- [stories/0005-services-to-actions-seo.story.md](./stories/0005-services-to-actions-seo.story.md): conversione di `MetatagService` in Adapter e Action.
- [stories/0006-fo-audit-seo-path-aliases-fixcity.story.md](./stories/0006-fo-audit-seo-path-aliases-fixcity.story.md): audit del front office e alias di pagina.
- [stories/0007-audit-qualita.story.md](./stories/0007-audit-qualita.story.md): audit di qualita' del modulo.
- [stories/0004-docs-organization-pilot.story.md](./stories/0004-docs-organization-pilot.story.md): pilota di riorganizzazione dei docs.
