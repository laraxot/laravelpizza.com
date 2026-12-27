---
status: "superseded by ADR-0003"
date: 2026-12-09
decision-makers:
  - architecture
module: Rating
qmd: "superseded ADR Rating 0003 getXlsFieldsGroupedByType deprecated getXlsFieldsForYear multi STI lista base Compila export"
related:
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ./0003-rating-host-export-includes-everything-compila-shows.md
superseded_by: 0003-rating-host-export-includes-everything-compila-shows.md
---

# getXlsFieldsGroupedByType — catalogo multi-tipo riusabile

## Context and Problem Statement

Liste scheda multi-STI (es. IR base) non hanno un `type` alias: filtrare i rating
per FQCN azzera le colonne export. Il pattern groupBy+prefisso era in IR Resource.
Come renderlo riusabile per ogni host con subclass `Rating`?

## Decision Drivers

* Catalogo Compila = `RatingData` (già SSoT path/label).
* `$ratingClass` obbligatorio (connection per modulo).
* Anno JSON int|string.
* Prefisso `tipo - label` per omonimi (`Totale Punti` dip vs polizia).

## Considered Options

* Lasciare groupBy in IR — rifiutato (non riusabile).
* Trait su Resource — rifiutato (logica catalogo = Rating).
* **`RatingData::getXlsFieldsGroupedByType(int $anno, string $ratingClass)`** — scelta.

## Decision Outcome

Chosen option: "`RatingData::getXlsFieldsGroupedByType(int $anno, string $ratingClass)`", because è lo stesso posto di
`getXlsFields` / `criteriaToXlsFields`.

### Consequences

* Good, because IR Resource thin; altri moduli STI possono chiamarlo.
* Bad, because liste tipizzate non devono usarlo (usano `getXlsFields` + type).
* Neutral, because anno dual int/string resta nel metodo.

### Confirmation

* Pest source/unit su `RatingData` + IR CompilaParity
* PHPStan `RatingData.php`

## More Information

* **Superato** da [0003-rating-host-export-includes-everything-compila-shows.md](0003-rating-host-export-includes-everything-compila-shows.md) (fino al 2026-12-09 questo ADR condivideva il numero 0003 con il successore; rinumerato 0005 perché ogni numero sia univoco). `RatingData::getXlsFieldsGroupedByType()` è `@deprecated` e delega a `getXlsFieldsForYear($anno, $ratingClass)`.
* Nota 2026-11-25: le label non hanno più il prefisso tipo (ADR 0003 host-export, story 0104).
* Contenuto originale ripristinato da git (`85b64b60b7`) e convertito in MADR 4.0.0 il 2026-12-09 (Xot ADR 0049): MADR conserva gli ADR superati con il loro contenuto invece di ridurli a stub.
