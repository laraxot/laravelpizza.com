---
title: "Rating Module Wiki Index"
type: index
module: Rating
tags: [rating, wiki, index]
created: 2026-04-15
updated: 2026-09-24
qmd: "rating module wiki index second brain harness"
issues:
  - "https://github.com/laraxot/platform/issues/272"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
related:
  - ../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-map.md
  - ../../../../../docs/wiki/bmad/architecture.md
  - ../../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-module-discipline.md
status: draft
---

# Rating Module LLM Wiki

## AI / second brain

- [hackernoon-ai-coding-tips-map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-map.md)
- [bmad/architecture](../../../../../docs/wiki/bmad/architecture.md)
- [frontmatter + GitHub](../../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md)
- ai-harness-module-discipline _(riferimento non presente nel repository, verificato 2026-10-14)_
- [second-brain-local-discipline](reference/raccolta-conoscenza.md#second-brain-local-discipline-3dfc91984d) → canon Xot


Indice operativo del wiki Rating.

## Struttura canonica (sacred)

- [concepts/](./concepts/): Pattern architetturali e metodologie rating.
- [entities/](./entities/): Modelli e componenti chiave.
- sources/ _(riferimento non presente nel repository, verificato 2026-10-14)_: Dati di ricerca e link esterni.
- [comparisons/](./comparisons/): Implementazioni alternative.
- [decisions/](./decisions/): ADL (Architectural Decision Log).
- [troubleshooting/](./troubleshooting/): Problemi noti e soluzioni.
- _archive/ _(riferimento non presente nel repository, verificato 2026-10-14)_: Documentazione legacy.
- [_templates/](./_templates/): Template standard.

## Regole collegate

- [forbidden-folders-rule](../../../../../docs/wiki/concepts/forbidden-folders.md): Vincoli strutturali strict.
- [llm-wiki-standard](../../../../../docs/project/karpathy-llm-wiki-adoption.md): Mapping repository e ciclo di vita conoscenza.

## On-Demand Entry Points

- [rules/INDEX](reference/raccolta-conoscenza.md#index-fb08723a83) (case-duplicate anche `./rules/INDEX.md`): regole locali e root per Rating/XotBase/Filament.
- [skills/INDEX](reference/raccolta-conoscenza.md#index-2816e1273d) (case-duplicate anche `./skills/INDEX.md`): skill locali e condivise da caricare on-demand.

## Scopo Rating Module

Gestione valutazioni, recensioni, rating polimorfici e moderazione.

## Compiled Pages

| Pagina | Tipo | Argomento | Data |
|--------|------|-----------|------|
| [.gitkeep](./concepts/.gitkeep) | Concept | - | 2026-04-21 |
| [filament-resource-zen-pattern](reference/raccolta-interfaccia.md#filament-resource-zen-pattern-93c7bd6d7c) | Concept | Resource Filament senza override `form()`/`table()` | 2026-05-06 |
| [xotbase-table-columns-enforcement](reference/raccolta-conoscenza.md#xotbase-table-columns-enforcement-4342b35c33) | Concept | 4 Table files: RatingMorph and Rating populated | 2026-05-07 |

## Best Practices

- Usare Actions per rating logic (vedi [actions-over-services-governance](https://github.com/laraxot/platform/blob/main/.opencode/skills/actions-over-services-governance/SKILL.md))
- Implementare `casts()` method non `$casts` property (vedi model-casts-phpstan _(riferimento non presente nel repository, verificato 2026-10-14)_)
- Usare Eloquent polymorphic relations per rating (vedi eloquent-best-practices _(riferimento non presente nel repository, verificato 2026-10-14)_)

## Bad Practices

- NON creare Service classes - usare Actions (vedi [actions-over-services-governance](https://github.com/laraxot/platform/blob/main/.opencode/skills/actions-over-services-governance/SKILL.md))
- NON usare `dehydrated(false)` nei trait - blocca salvataggio (vedi Geo CoordinatePicker fix)
- NON hardcodare rating scale - usare Enums (vedi laravel-enums _(riferimento non presente nel repository, verificato 2026-10-14)_)

## False Friends

- `dehydrated(false)` sembra mantenere il campo nei dati ma blocca il salvataggio (vedi [coordinate-picker-filament5-save-pattern](../../../Geo/docs/wiki/concepts/coordinate-picker-filament5-save-pattern.md))
- `live()` in Filament non rende il campo sempre live - serve `$applyStateBindingModifiers()` (vedi [coordinate-picker-state-binding-rule](../../../Geo/docs/wiki/concepts/coordinate-picker-state-binding-rule.md))

## Troubleshooting

| Pagina | Tipo | Argomento |
|--------|------|-----------|
| [.gitkeep](./concepts/.gitkeep) | Concept | Template iniziale |

Aggiornato: 2026-05-12

## Raccolte tematiche

- [Architettura](reference/raccolta-architettura.md) · 16 fonti
- [Conoscenza](reference/raccolta-conoscenza.md) · 73 fonti
- [Diagnostica](reference/raccolta-diagnostica.md) · 7 fonti
- [Funzionalita](reference/raccolta-funzionalita.md) · 50 fonti
- [Funzionalita parte a](reference/raccolta-funzionalita-parte-a.md) · 49 fonti
- [Interfaccia](reference/raccolta-interfaccia.md) · 8 fonti
- [Sicurezza](reference/raccolta-sicurezza.md) · 1 fonti
- [Storie e requisiti](reference/raccolta-storie-e-requisiti.md) · 30 fonti
- [Storie e requisiti parte a](reference/raccolta-storie-e-requisiti-parte-a.md) · 35 fonti
- [Storie e requisiti parte b](reference/raccolta-storie-e-requisiti-parte-b.md) · 15 fonti
- [Storie e requisiti parte c](reference/raccolta-storie-e-requisiti-parte-c.md) · 28 fonti
- [Storie e requisiti parte d](reference/raccolta-storie-e-requisiti-parte-d.md) · 30 fonti
- [Storie e requisiti parte e](reference/raccolta-storie-e-requisiti-parte-e.md) · 23 fonti
- [Storie e requisiti parte f](reference/raccolta-storie-e-requisiti-parte-f.md) · 28 fonti
- [Storie e requisiti parte g](reference/raccolta-storie-e-requisiti-parte-g.md) · 21 fonti
- [Storie e requisiti parte h](reference/raccolta-storie-e-requisiti-parte-h.md) · 23 fonti
- [Storie e requisiti parte i](reference/raccolta-storie-e-requisiti-parte-i.md) · 16 fonti
- [Storie e requisiti parte j](reference/raccolta-storie-e-requisiti-parte-j.md) · 43 fonti
- [Storie e requisiti parte k](reference/raccolta-storie-e-requisiti-parte-k.md) · 11 fonti
- [Storie e requisiti parte l](reference/raccolta-storie-e-requisiti-parte-l.md) · 10 fonti
- [Storie e requisiti parte m](reference/raccolta-storie-e-requisiti-parte-m.md) · 34 fonti
- [Strumenti](reference/raccolta-strumenti.md) · 22 fonti
- [Verifiche](reference/raccolta-verifiche.md) · 29 fonti
