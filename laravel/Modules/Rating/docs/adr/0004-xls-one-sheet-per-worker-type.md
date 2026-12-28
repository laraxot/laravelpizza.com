---
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
  - product
module: Rating
title: "Export XLS lista mista — un foglio per type (anno×type = catalogo)"
type: decision
qmd: "ADR Rating 0004 export xls un foglio per tipo dipendente dip polizia WithMultipleSheets catalogo anno type"
related:
  - ./0003-rating-host-export-includes-everything-compila-shows.md
  - ./0005-xls-fields-grouped-by-type.md
  - ../../../Xot/docs/adr/0044-getxlsfields-mixed-contract.md
  - ../../../Xot/docs/adr/0077-xls-multi-sheet-by-column.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ../stories/0105-xls-one-sheet-per-worker-type.story.md
  - ../../../../../docs/wiki/memories/xls-one-sheet-per-worker-type.md
---

# Export XLS: un foglio per type quando la lista mescola tipi

## Context and Problem Statement

I rating di una scheda dipendono da **`anno` × `type`** (extra_attributes del
catalogo). Sulla lista base STI (dip + polizia + …) un solo foglio con tutte le
colonne rating produce: celle sparse, label omonime ripetute, o (peggio) prefissi
`tipo - label` che confondono riga e colonna. Esiste una scelta migliore?

## Decision Drivers

- Allineamento al dominio: catalogo rating = anno + type (come Compila).
- Leggibilità Excel per chi paga / controlla (colonne dense, un significato per header).
- Riuso: stesso contratto `getXlsFields` per foglio; niente logica one-off IR.
- Parità canali export_xls / export_xlsx.
- Costo implementativo vs valore (Maatwebsite `WithMultipleSheets`).

## Considered Options

### A — Un foglio, colonna `type`, tutte le colonne rating (stato 2026-11-25 post-fix prefisso)

- Pro: un file, un click; type in riga.
- Contro: N set di colonne (una per catalogo type); celle vuote; header omonimi
  (`Totale Punti` × N path); Excel poco usabile per pivot/somme.

### B — Un foglio **per** `type` (dip, polizia, …) nello stesso workbook

- Pro: ogni foglio = stesso shape di Compila/lista tipizzata; catalogo
  `getXlsFieldsForYear($anno, $class, $type)`; zero prefissi; zero sparsi;
  nomi foglio = type. Rispetta anno×type.
- Contro: serve export multi-sheet in Xot (`WithMultipleSheets` + split righe
  per `type`); export_xlsx Filament job da allineare.

### C — Solo liste già tipizzate (SchedaDipResource, filtro `type`)

- Pro: gia' pulito oggi (un type → un catalogo).
- Contro: la lista «Tutte» resta il caso utente reale; non risolve l'URL misto.

### D — Colonne unificate per titolo (`ratings_by_title`) su un foglio

- Pro: un `Totale Punti` per tutte le righe.
- Contro: criteri diversi tra dip e polizia non collassano; risoluzione per
  titolo e' piu' fragile del split per type; non riflette cataloghi diversi.

## Decision Outcome

Scelta: **B — un foglio per type** come design **target** per export di liste
che mescolano tipi (STI parent / filtro type assente), perché il catalogo e'
funzione di anno×type e il foglio deve riflettere quel boundario.

Finche' B non e' implementato:

1. Liste tipizzate / filtro `type` attivo → un foglio (opzione C), label Compila
   senza prefisso (ADR 0003).
2. Lista mista → stopgap A (colonna `type`, path per id, no prefisso); **non**
   reintrodurre `tipo - label`.

Implementazione riusabile (owner Xot + Rating):

- `ExportXlsByCollection` (o nuovo `ExportXlsBySheetsAction`) riceve
  `iterable<string, array{rows, fields}>` oppure deriva i type dalle righe e
  chiama `getXlsFieldsForYear($anno, $ratingClass, $type)` per foglio.
- Resource resta thin: non costruisce fogli a mano; espone ancora
  `getXlsFields($filters)` per il caso mono-type.
- Nome foglio = `type` (dip, polizia, …); foglio vuoto se catalogo assente.

### Consequences

- Buono, perché Excel rispecchia Compila per tipo; somme/filtri per foglio sensati.
- Cattivo, perché finche' B non c'e', la lista «Tutte» resta subottimale (A).
- Neutro, perché le Resource figlio non cambiano.

### Confirmation

- Implementato su `export_xls` (Xot 0045 / story 0105 review):
  `ExportXlsSheetsByCollection::sheetsByColumn` + wiring `ExportXlsAction`.
- Pest: `ExportXlsSheetsByCollectionTest` (skip host `10.100.200.15`).
- Gap residuo: canale nativo `export_xlsx` / `XotBaseExporter`.

## Relazione con la correzione prefisso

Il prefisso `dip -` era un tentativo di salvare A. Era sbagliato (type = riga).
B e' la risposta strutturale allo stesso dolore: separare i cataloghi nello
spazio dei fogli, non nel testo delle intestazioni.
