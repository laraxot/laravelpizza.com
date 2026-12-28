---
status: "accepted"
date: 2026-12-09
decision-makers:
  - Rating
module: Rating
title: "ADR — Il form di un rating unisce extra_attributes a quelli salvati, non li sostituisce"
type: decision
qmd: "ADR Rating 0007 extra_attributes SchemalessAttributes form sovrascrive cancella peso kind source_field converted_in BaseEditRating mutateFormDataBeforeSave rating 3 compila1 peso sparito"
related:
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
---

# Il form di un rating unisce `extra_attributes`, non li sostituisce

## Context and Problem Statement

Il form dei rating mostra solo alcune chiavi di `extra_attributes` (`anno`, `type`). Al salvataggio Filament
assegna l'array del form e il cast `SchemalessAttributes` sostituisce tutto il JSON. Il 2026-12-09, cambiando il
testo del rating 3, `extra_attributes` e' passato da `{anno, type, key, kind, peso, source_field, converted_in, …}` a
`{type, anno}`: in compila1 la riga ha perso peso e punteggio.

## Decision Drivers

* Modificare un campo non deve cancellarne altri.
* Le chiavi di configurazione (peso, kind, conversione) non devono per forza stare nel form.

## Considered Options

* Mettere tutte le chiavi nel form.
* Unire in `BaseEditRating::mutateFormDataBeforeSave()` le chiavi del form a quelle salvate.

## Decision Outcome

Chosen option: "Unire in BaseEditRating::mutateFormDataBeforeSave() le chiavi del form a quelle salvate", because vale per ogni modulo che estende la pagina base e non obbliga a esporre chiavi tecniche.

`array_replace(salvate, form)`: il form vince sulle chiavi che mostra, le altre restano. Rating 3 ripristinato
(chiavi perse rimesse, testo nuovo mantenuto).

### Consequences

* Good, because il bug non si ripete in nessun modulo (Progressioni, ICL, …).
* Bad, because per togliere una chiave bisogna farlo esplicitamente (non basta toglierla dal form).

### Confirmation

`Rating/tests/Unit/Filament/EditRatingKeepsExtraAttributesTest.php`.
