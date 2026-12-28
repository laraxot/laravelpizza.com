---
title: "Export XLS: il type e' una colonna, non un prefisso delle intestazioni"
type: story
status: review
date: 2026-11-25
module: Rating
qmd: "xls export type colonna non prefisso intestazioni dip polizia colonne fuse stessa etichetta path alternativi CollectionExport"
repository: https://github.com/provtv/base_ptv_fila5_mono
related:
  - ../adr/0003-rating-host-export-includes-everything-compila-shows.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ../../../Ptv/docs/adr/0007-getxlsfields-is-the-scheda-export-contract.md
---

# Export XLS: il type e' una colonna

## Claim (coordinamento)

claude, 15:21. Path lock: `Rating/app/Datas/RatingData.php`,
`Rating/tests/Unit/RatingDataCriteriaToXlsFieldsByTypeTest.php`,
`Xot/app/Exports/CollectionExport.php`,
`IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource.php`.
Visto il task lock `Rating/xls-no-type-prefix-labels.lock` (agent-1566908, 15:19, nessuna
story ne' modifica): stesso lavoro, non toccare questi path finche' la story e' aperta.
`Xot/app/Exports/XotBaseExporter.php` e' bloccato da `git-collisions`: non toccato.

## Richiesta utente

"polizia - Importo annuale attribuito" e "dip - Livello di autonomia ..." sono sbagliate:
bastava mettere il type e si capiva che tipo di dipendente fosse.

## Il senso

Una riga dell'Excel e' una persona (una scheda). Il tipo di dipendente e' un suo
**attributo**: va in una colonna `type`, come matricola e cognome. Un'intestazione dice
**che cosa** contiene la colonna, non **a chi** si riferisce: "polizia - Totale Punti"
mescola le due cose. Corollario: un dato con lo stesso significato (Totale Punti, i tre
Importi) e' **una** colonna, anche se per i dip vive nel rating 39 e per la polizia nel
48. Criteri con significato diverso restano colonne diverse, senza prefisso.

## Fonte del mio errore

Ho ragionato dal lato tecnico (un `rating.id` = un path = una colonna) e ho risolto la
collisione di intestazioni decorando l'intestazione, invece di partire da chi legge il
foglio (tabella di persone: attributo di riga = colonna; intestazione = significato). Non
ho controllato se `type` fosse gia' esportato. E ho avallato nell'ADR Rating 0003 il
prefisso scritto da un'altra sessione invece di metterlo in discussione.

## Divisione del lavoro con la story 0104 (altra sessione)

- 0104 (altra sessione): prefisso tolto in `RatingData`, colonna `type` in IR, ADR 0003.
  Lascia 4 intestazioni duplicate sulla lista mista (Totale Punti, 3 Importi), misurate.
- 0105 (questa): `Xot CollectionExport::valueAt()` + `ALTERNATIVE_PATH_SEPARATOR` (`|`):
  una chiave puo' elencare path alternativi, la cella prende il primo valorizzato. Poi,
  quando 0104 e' committata, `RatingData` fonde le etichette uguali di type diversi in una
  sola chiave `path39|path48`.

## Valutazione: un foglio per tipo (proposta utente, 15:28)

Il catalogo rating e' indicizzato da **(anno, type)**: e' la partizione naturale dei dati.

| | A. Un foglio, colonna `type`, colonne comuni fuse | B. Un foglio per type |
|---|---|---|
| Colonne | 12 base + 6 criteri dip + 5 polizia + 4 totali: sparse (una riga dip ha 5 celle polizia vuote) | solo il catalogo del suo type, nell'ordine di /compila |
| Intestazioni | uguali a /compila, ma servono path alternativi per fondere | uguali a /compila, nessun trucco |
| Totale su tutti | una colonna da sommare | una somma per foglio |
| Tipi senza catalogo (po 24, regionale 22 nel 2026) | righe con colonne rating vuote | foglio con sola anagrafica, si vede subito che manca il catalogo |
| Riuso | logica di fusione in RatingData + Xot | lista base = unione degli export delle liste figlie (SchedaDip, SchedaPolizia...): stesso `getXlsFields()` con filtro `type`, gia' supportato |

Raccomandazione: **B**. Corrisponde al modello dei dati, rende inutile la fusione di
colonne e i path alternativi, e lo stesso meccanismo vale per ogni lista STI (Performance,
Progressioni). Punto da decidere: dove vive lo split, che sarebbe generico in
`Xot ExportXlsAction` (oggi lockata dalla sessione `git-collisions`) e cambia la forma
dell'export di tutte le liste STI.

Stato: in attesa di decisione utente; `CollectionExport::valueAt()` (commit `16488b832f`)
resta inutilizzato se si sceglie B.

## Decisione utente e implementazione (15:28-15:45)

Scelto **un foglio per type**. Implementato in Xot, generico per ogni lista STI:

- `Xot\Actions\Export\ExportXlsSheetsByCollection`: `sheetsByColumn($rows, 'type', $fieldsFor)`
  raggruppa per valore grezzo della colonna, titolo foglio = etichetta enum
  (`Dipendente`, `Polizia locale`); meno di due valori o righe senza type -> `[]`, foglio unico.
- `Xot\Exports\SheetsExport` (`WithMultipleSheets`) e `TitledCollectionExport`
  (`WithTitle`, max 31 caratteri, caratteri vietati tolti).
- `Xot ExportXlsAction`: `getXlsFields()` per foglio con filtro `type.type`; nessun
  cambiamento alle Resource. Lock `git-collisions` rilevato: story di quella sessione gia'
  in review, file fermo dalle 15:11.
- `CollectionExport::valueAt()` (path alternativi) **rimosso**: con un foglio per type non
  serve fondere colonne.
- Test: `Xot/tests/Unit/Actions/Export/ExportXlsSheetsByCollectionTest.php`.
- ADR: `Xot/docs/adr/0077-xls-multi-sheet-by-column.md` (scritto dall'agente Cursor,
  allineato al codice). Prefisso tolto e colonna `type`: story 0104 (altra sessione).

## Verifica

- Reale, sola lettura: 9405 (dip) + una polizia -> fogli `dip`/`polizia`, intestazioni
  come /compila, nessun prefisso; dip: valutazioni 3/4/3/4/1, Totale 15, 150/150/1800.
  Lista con un type solo -> foglio unico. Type `po` 2026: foglio senza colonne rating
  (catalogo assente, ora visibile).
- PHPStan: modulo Xot (Exports, Actions/Export, ExportXlsAction) 0 errori. Pint ok.
- Pest: non eseguito, host 10.100.200.15 (produzione).
- Aperto: canale nativo `export_xlsx` (`XotBaseExporter`) ancora a foglio unico (nascosto
  nelle liste schede).
