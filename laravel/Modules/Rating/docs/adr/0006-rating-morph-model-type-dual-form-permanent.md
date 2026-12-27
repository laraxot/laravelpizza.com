---
title: "ADR — model_type doppio (alias + FQCN) in rating_morph: permanente, mai normalizzare"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-11-25
decision-makers:
  - Rating
  - IndennitaResponsabilita
module: Rating
tags: [adr, rating, pivot, rating_morph, morph-map, multi-tenant]
related:
  - ../../../IndennitaResponsabilita/docs/stories/0060-rating-morph-type-fqcn-alias.story.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ./0002-rating-morph-options-and-votes-same-pivot.md
qmd: "rating_morph model_type alias FQCN doppia forma morph map tenant ratingMorphTypes ratings_by_id non normalizzare"
---

# ADR: `model_type` doppio in `rating_morph` è permanente

## Contesto

Più tenant condividono lo stesso DB ma non la stessa morph map
(`config/local/ptvx/morph_map.php` mappa `indennita_responsabilita`, altri tenant no).
Le righe di `rating_morph` di uno stesso host esistono quindi in due forme:
alias (`indennita_responsabilita`) e FQCN del **padre** STI.
Story Rating 0085 ha reso la lettura indipendente dalla forma:
`ratingMorphTypes()` = alias + FQCN, `ratingMorphs()` filtra su entrambi,
`ratings_by_id` sceglie la pivot migliore (`preferredRatingPivot()`).

Il 2026-11-25 (IR 0060) un agente ha misurato con `$model->ratings` (morphToMany, **solo
la forma corrente**), ha concluso "2520 valutazioni invisibili" e ha proposto una migrazione
FQCN → alias. Falso: compila/export/PDF leggono via `ratings_by_id` e vedevano già tutto;
la migrazione avrebbe reso invisibili i dati ai tenant senza alias.

## Driver della decisione

- Dati sacri: nessuna scrittura massiva su `rating_morph` condivisa.
- Multi-tenant sullo stesso DB con morph map diverse.
- Riuso: la regola deve valere per ogni host valutabile, non solo IR.

## Alternative scartate

- **UPDATE FQCN → alias** (`NormalizeRatingMorphTypeAction`, IR 0060): rompe i tenant senza alias.
- **Togliere l'alias dalla morph map**: rompe le righe già scritte in forma alias.
- **Leggere da `ratings()`**: vede solo la forma corrente, falsi "dati spariti".

## Decisione

1. **Mai normalizzare `model_type`** di tabelle morph condivise fra tenant (no UPDATE
   alias↔FQCN, no Action di "riallineamento"): entrambe le forme sono dato valido.
2. **Leggere sempre via** `ratingMorphs()` / `ratings_by_id` / `ratingMorphTypes()`;
   `ratings()` serve solo come catalogo campi del form, non come fonte dei valori.
3. **Diagnosi "dati spariti"**: misurare con `data_get($model, 'ratings_by_id.{id}.xls_export_value')`
   o `ratingMorphs`, mai con `ratings`/`$r->pivot`; fare la misura con la morph map del tenant
   dell'URL segnalato.
4. Vale per ogni nuova relazione morph riutilizzabile: chi aggiunge un alias alla morph map
   espone sul trait un `*MorphTypes()` alias+FQCN, non migra i dati.

## Conseguenze

- Buono: nessuna scrittura su dati sacri, compatibilità fra tenant, regola riusabile per altri host (Performance, Progressioni…).
- Cattivo: `ratings()` resta "parziale" per natura; chi lo usa per i valori sbaglia — mitigato da questa ADR e dalla memoria agente.
- Neutro: le righe alias vuote create da `syncRatingsWhere()` restano innocue (0085).

## Conferma

- Smoke read-only 2026-11-25: scheda 9206 `ratings_by_id` → tot 4, importo annuale 480; scheda 9405 → tot 15, annuale 1800, senza alcuna migrazione.
