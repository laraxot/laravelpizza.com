---
tags: [documentation]
created: 2026-09-26
qmd: "index"
issues: []
discussions: []
title: "Rating Module: Documentation Index"
type: guide
module: Rating
updated: 2026-10-23
status: active
---

# Rating Module: Index

Indice operativo: `00-INDEX.md` e `00-index.md` (copie superate) sono stati rimossi. Questo file e' l'hub del lavoro BMAD sul Select "altro" (2026-09-22). Contenuto reale del codice e limiti: [README.md](./README.md).

## Lavoro attivo (BMAD)

→ **[bmad/README.md](wiki/reference/raccolta-storie-e-requisiti.md#readme-5ed3023f34)**: Select «altro» + note (`''` / placeholder `null` / `selectIsOther`).

| Pack | Link |
|------|------|
| Architecture | [bmad/architecture/rating-select-altro-note.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-note-bbde84c7e6) |
| Spec codice | [bmad/architecture/rating-select-altro-implementation-spec.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-implementation-spec-5700e893c2) |
| Story 5.99 | [bmad/stories/5.99-select-altro-note-obbligatoria.story.md](wiki/reference/raccolta-storie-e-requisiti-parte-g.md#5-99-select-altro-note-obbligatoria-story-c52a5ff237) |
| Story 5.141 D-8 | [bmad/stories/5.141-has-rating-values-filter-note.story.md](wiki/reference/raccolta-storie-e-requisiti-parte-e.md#5-141-has-rating-values-filter-note-story-62bec287b0) |
| Design | [stories/rating-altro-option-conditional-textarea-design.story.md](wiki/reference/raccolta-storie-e-requisiti-parte-m.md#rating-altro-option-conditional-textarea-design-story-edd6eadc06) |

## Altri hub

- [README.md](README.md)
- [architecture.md](wiki/reference/raccolta-architettura.md#architecture-4e03c430fc)
- [criteri-a-scelta-multipla.md](criteri-a-scelta-multipla.md)
- [wiki/](wiki/)

## Debito docs

**2026-09-22: risolto.** I 38 file sotto `docs/` con marker di merge non risolti
(`<<<<<<<`/`=======`/`>>>>>>>`, incluso `architecture.md`) sono stati fusi e ripuliti
(verifica: `grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/` → nessun risultato).
Duplicati case-sensitive noti (es. `INDEX.md`/`index.md`, `BEST_PRACTICES.md`/`best_practices.md`)
non sono stati deduplicati in questo passaggio: sono fuori scope, tracciati in
`root-files-hygiene.md`.

Ancora aperto (fuori scope per questo cleanup, non toccare qui):
- root `README.md` del modulo aveva marker di merge non risolti (righe 3-19, 122-133). Verifica del 2026-10-14:
  `grep -nE '^<<<<<<<|^=======$|^>>>>>>>' laravel/Modules/Rating/README.md` non trova nulla, il punto e' chiuso.
- regressione pulizia root (`ARCHITECTURE.md`/`CHANGELOG.md`/`LICENSE.md` duplicati in
  root): vedi `root-files-hygiene.md`.
- possibile corruzione repo Git (commit mancante, vedi `git fsck`): da investigare
  prima di qualsiasi rewrite di history su questo modulo.
