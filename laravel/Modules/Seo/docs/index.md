---
title: "Seo module: indice documentazione"
type: index
status: active
canonical: true
updated: 2026-12-23
tags: [seo, docs, index, canonical]
qmd: "seo module docs index master catalogo canonico superseded duplicati stub stale pilot docs-organization"
related:
  - ./stories/0004-docs-organization-pilot.story.md
  - ./stories/0002-docs-index-audit.story.md
issues: []
discussions: []
---

# Indice del modulo Seo

La [presentazione](README.md) riassume le funzioni del modulo. Per modificare il comportamento pubblico, partire dai [contratti](contracts/README.md) e dalle [decisioni architetturali](adr/README.md).

## Comportamento pubblico

| Funzione | Riferimenti |
|---|---|
| Sitemap e lingue disponibili | [Copertura e fonti](wiki/concepts/sitemap-coverage-contract.md) · [Contratto](contracts/build-sitemap-action.md) |
| Indicizzazione | [Robots](contracts/build-robots-txt-action.md) · [Presenza sui motori](adr/0002-search-engine-presence.md) |
| IndexNow | [Chiave di verifica](contracts/serve-index-now-key-action.md) · [Invio URL](contracts/submit-index-now-action.md) |
| Ricerca per agenti | [Endpoint e metadati](adr/0004-search-for-agents-endpoint.md) · [Test di comportamento](contracts/search-site-for-agents-action.md) |
| Metadati | [Facade e stato](services-to-adapters-conversion.md) · [Componente Head](ecc/head-component.md) |
| Condivisione | [Social share](social-share.md) · [Promozione](promotion.md) |

## Sviluppo e manutenzione

- [Configurazione](configuration.md), [manuali](manuals/README.md) e [piano di sviluppo](roadmap.md).
- [Piano BMAD](bmad/README.md), [Filament Blueprint](bmad/filament-blueprint.md) e [storie](stories/).
- [Verifiche di architettura](../tests/Unit/Architecture/), [test funzionali](../tests/Feature/) e [test unitari](../tests/Unit/).
- [Registro della wiki](wiki/log.md), [ricerca QMD](qmd-setup.md) e [verifica della sitemap](wiki/concepts/sitemap-verification-summary.md).

## Materiale storico

Il [precedente indice](00-index.md) e il [documento storico sul modulo](philosophy-religion.md) citano anche strutture superate. La [storia di revisione](stories/0007-audit-qualita.story.md) documenta la migrazione della facade.
