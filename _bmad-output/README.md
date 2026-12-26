---
title: "_bmad-output: artefatti di pianificazione BMAD"
type: index
document_type: index
---

# `_bmad-output`: artefatti di pianificazione BMAD

Qui restano solo gli artefatti che BMAD genera e che **non sono story**:

| Cartella | Contenuto |
|---|---|
| [`planning-artifacts/briefs/brief-laravelpizza/`](planning-artifacts/briefs/brief-laravelpizza/brief.md) | product brief |
| [`planning-artifacts/prds/prd-laravelpizza/`](planning-artifacts/prds/prd-laravelpizza/prd.md) | PRD (requisiti FR-1…FR-21) e revisioni |
| [`planning-artifacts/architecture/architecture-laravelpizza/`](planning-artifacts/architecture/architecture-laravelpizza/architecture-spine.md) | architettura (decisioni AD-n) e revisioni |
| [`planning-artifacts/ux-designs/ux-laravelpizza/`](planning-artifacts/ux-designs/ux-laravelpizza/design.md) | design ed esperienza utente |
| [`planning-artifacts/epics.md`](planning-artifacts/epics.md) | epiche e story pianificate |

## Dove sono le story

Le story e `sprint-status.yaml` **non stanno più qui**: il registro ufficiale è [`docs/stories/`](../docs/stories/README.md) (issue #608). `implementation_artifacts` nella configurazione BMAD (`_bmad/config.toml`, `_bmad/bmm/config.yaml`, `_bmad/gds/config.yaml`) punta già lì, quindi i workflow BMAD scrivono le story nuove in `docs/stories/`.

Le cartelle non hanno più la data nel nome (era `…-laravelpizza.com-2026-07-07`): la data di creazione è nel frontmatter dei documenti.
