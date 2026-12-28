---
title: "ADR — L'export di una lista di schede valutate contiene tutto quello che mostra /compila"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-11-25
module: Rating
tags: [adr, rating, export, xls, readonly, riuso]
related:
  - ./0002-rating-morph-options-and-votes-same-pivot.md
  - ./0004-xls-one-sheet-per-worker-type.md
  - ../../../Xot/docs/adr/0076-export-filter-state-merge-parity.md
qmd: "export xls rating host valutazioni totale importi readonly compila guardia riutilizzabile EveryRatingHostExportsItsRatingsTest RatingData catalogo"
repository: https://github.com/provtv/base_ptv_fila5_mono
---

# ADR: l'export contiene tutto quello che mostra /compila

## Contesto

Una scheda valutata (modello con `HasRatingsTrait`) mostra in `/compila` le valutazioni e
alcuni rating **in sola lettura** (`is_readonly=1`: totale punti, importi). Il salvataggio
li calcola e li scrive in `rating_morph.value`, come le valutazioni. L'utente usa l'Excel
della lista per controllare e pagare: se mancano, l'export e' inutile.

Il 2026-11-25 la lista base di IndennitaResponsabilita esportava solo l'anagrafica: il
catalogo rating era filtrato per `type = classToAlias(getModel())`, che sul modello base
STI e' il FQCN. Nessun errore, colonne sparite. Ogni modulo che scriveva da se' il proprio
filtro poteva rifare lo stesso errore.

## Decisione

1. **Catalogo unico.** Le colonne rating di un export arrivano solo da `RatingData`
   (`getXlsFields()` / `criteriaToXlsFields()`, path `ratings_by_id.{id}.xls_export_value`),
   mai da una lista scritta nella Resource. I rating in sola lettura **non** si escludono.
2. **Lista base STI.** Se il modello non ha un `type` proprio, il catalogo prende tutti i
   tipi dell'anno. **Mai** prefissare le intestazioni con `dip -` / `polizia -`: il tipo
   lavoratore e' una **colonna di riga** (`type` in `getXlsFields` host). Prefissare era
   un errore di modello (dominio colonna vs dominio riga). Path distinti per `rating.id`.
   Mai filtrare per un alias che puo' essere il FQCN.

   **Una porta sola, riutilizzabile:** `RatingData::getXlsFieldsForYear($anno, $ratingClass, ?$type)`.
   Nucleo puro: `criteriaToXlsFieldsByType` (= label Compila senza prefisso).
   La Resource passa anno e type — tre righe.
3. **Il `type` della lista filtrata vince sull'alias.** Precedenza:
   filtro lista (`type.type`) -> alias STI -> tutti i type. Su lista filtrata per tipo
   gli altri cataloghi non vengono generati.
4. **Guardia automatica, non per modulo.**
   `Modules/Rating/tests/Unit/Exports/EveryRatingHostExportsItsRatingsTest.php` scopre
   ogni Resource con `getXlsFields()` il cui modello usa `HasRatingsTrait` e verifica che
   l'export contenga ogni rating dell'anno (del suo tipo), totali compresi. Un modulo nuovo
   con schede valutate e' coperto senza scrivere test.

## Conseguenze

- Buono: un solo posto da correggere; il caso "lista senza valutazioni" non puo' tornare
  muto in nessun modulo.
- Buono: un modulo nuovo con schede valutate scrive una riga
  (`...RatingData::getXlsFieldsForYear($anno, Rating::class, $type)`), non un blocco di
  query e `groupBy`; e non puo' sbagliare il filtro perche' non lo scrive.
- Da sapere: su lista mista possono esistere due colonne con la stessa label Compila
  (es. due `Totale Punti` per id rating diversi). Non e' un prefisso: la riga ha `type`.
  Unificare in una sola colonna per titolo e' follow-up (`ratings_by_title`, story IR 0061).
- Da sapere: un type di scheda senza catalogo rating per quell'anno non produce colonne —
  non e' un bug dell'export ma un catalogo da popolare. Al 2026-11-25, anno 2026:
  `dip` e `polizia` hanno il catalogo, `po` (24 schede) e `regionale` (22) no.
- Le celle numeriche restano numeriche (verificato: tipo `n` in PhpSpreadsheet).
- La percentuale part-time esportata e' l'accessor `perc_p_time_year`, non la colonna
  `ptime` (NULL su tutte le schede): e' il moltiplicatore dell'importo mensile attribuito,
  e senza di essa l'utente non puo' verificare il calcolo.

## Conferma

- Guardia sopra; eseguita in tinker sul DB reale 2026-11-25: 6 liste IR, mancanti 0.
- `RatingData::criteriaToXlsFieldsByType()` e' coperto senza DB da
  `Modules/Rating/tests/Unit/RatingDataCriteriaToXlsFieldsByTypeTest.php`
  (un type / multi type -> intestazioni Compila senza prefisso; path distinti per id).
- Misura 2026-11-25: lista base = anagrafica + `type` + rating; label senza `dip -`/`polizia -`.
- Pest non eseguibile su 10.100.200.15 (produzione).

## Correzione prefisso tipo (2026-11-25)

**Fonte errore:** si era scelto `tipo - label` per distinguere omonimi su lista mista.
**Perche' era sbagliato:** il type e' attributo della **riga** (colonna `type`), non
del nome colonna. L'utente legge "Importo annuale attribuito" e guarda `type=dip|polizia`.
**Fix:** `criteriaToXlsFieldsByType` senza prefisso; host IR espone `type` in getXlsFields.

## Vedi anche

Lista mista STI: design target **un foglio per type** — [0004](./0004-xls-one-sheet-per-worker-type.md).
