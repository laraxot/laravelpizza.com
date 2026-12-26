---
title: "Meetup Theme Wiki Index"
type: index
tags: [meetup, theme, wiki, index]
created: 2026-04-15
updated: 2026-06-05
qmd: "meetup theme wiki index second brain harness"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/272"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md
  - ../../../../docs/wiki/bmad/architecture.md
  - ../../../../docs/wiki/rules/wiki-markdown-frontmatter-mandatory.md
  - ../../docs/wiki/concepts/ai-harness-theme-discipline.md
---

# Meetup Theme LLM Wiki

## AI / second brain

- hackernoon-ai-coding-tips-fixcity-map
- bmad/architecture
- ai-harness-theme-discipline
- second-brain-operating-model
- [second-brain-local-discipline](./concepts/second-brain-local-discipline.md) — stub tema
- [llm-wiki prompt](../../../../bashscripts/tools/prompts/llm-wiki.txt)


Indice operativo del wiki Meetup.

## Struttura canonica (sacra)

- [concepts/](./concepts/): Pattern architetturali e metodologie tema.
- entities/: Componenti e layout chiave.
- sources/: Dati di ricerca e link esterni.
- comparisons/: Implementazioni alternative.
- decisions/: Decisioni design tema.
- troubleshooting/: Problemi noti e soluzioni.
- _archive/: Documentazione legacy.
- [_templates/](./_templates/): Template standard.

## Regole collegate

- forbidden-folders-rule: Vincoli strutturali strict.
- llm-wiki-standard: Mapping repository e ciclo di vita conoscenza.
- theme-css-only-parity-rule: CSS solo in tema, non inline.

## Scopo Meetup Theme

Tema per eventi e meetup con layout dedicati, calendario e integrazione mappe.

## Compiled Pages

| Pagina | Tipo | Argomento | Data |
|--------|------|-----------|------|
| .gitkeep | Concept | - | 2026-04-21 |

## Best Practices

- Usare componenti Blade riutilizzabili (vedi blade-component-extraction-governance)
- Estendere XotBase classes per Folio pages (vedi xotbase-check)
- Usare Vite per build tema (vedi theme-vite-build)

## Bad Practices

- NON creare Service classes - usare Actions (vedi [actions-over-services-governance](https://github.com/laraxot/base_fixcity_fila5/blob/main/.opencode/skills/actions-over-services-governance/SKILL.md))
- NON usare `dehydrated(false)` nei trait - blocca salvataggio (vedi Geo CoordinatePicker fix)
- NON hardcodare stili eventi - usare config tema

## False Friends

- `dehydrated(false)` sembra mantenere il campo nei dati ma blocca il salvataggio (vedi coordinate-picker-filament5-save-pattern)
- `live()` in Filament non rende il campo sempre live - serve `$applyStateBindingModifiers()` (vedi coordinate-picker-state-binding-rule)

## Troubleshooting

| Pagina | Tipo | Argomento |
|--------|------|-----------|
| .gitkeep | Concept | Template iniziale |

Aggiornato: 2026-04-28
