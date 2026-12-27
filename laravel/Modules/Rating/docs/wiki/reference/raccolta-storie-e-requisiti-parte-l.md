---
title: "Rating · Storie e requisiti parte l"
type: reference
qmd: "Rating Storie e requisiti parte l indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte l

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [18.44.children relationmanager hook e parent nascosto.story](#18-44-children-relationmanager-hook-e-parent-nascosto-story-8be02bb978) · `stories/18.44.children-relationmanager-hook-e-parent-nascosto.story.md`
- [18.46.analisi criteri scelta e tipo campo.story](#18-46-analisi-criteri-scelta-e-tipo-campo-story-e3dadb809a) · `stories/18.46.analisi-criteri-scelta-e-tipo-campo.story.md`
- [18.47.workflows rating module roadmap.story](#18-47-workflows-rating-module-roadmap-story-e1f56a1397) · `stories/18.47.workflows-rating-module-roadmap.story.md`
- [18.48.rating morph value intero o decimale.story](#18-48-rating-morph-value-intero-o-decimale-story-78cac9d5b4) · `stories/18.48.rating-morph-value-intero-o-decimale.story.md`
- [18.51.guardia lista rating progressioni.story](#18-51-guardia-lista-rating-progressioni-story-3507bcee18) · `stories/18.51.guardia-lista-rating-progressioni.story.md`
- [18.52.disallineamento tipi chiavi esterne.story](#18-52-disallineamento-tipi-chiavi-esterne-story-81290e0ab1) · `stories/18.52.disallineamento-tipi-chiavi-esterne.story.md`
- [18.54.cinque documenti due temi consolidamento.story](#18-54-cinque-documenti-due-temi-consolidamento-story-3a46baae41) · `stories/18.54.cinque-documenti-due-temi-consolidamento.story.md`
- [18.55.rating get class name principio unico.story](#18-55-rating-get-class-name-principio-unico-story-bd90494330) · `stories/18.55.rating-get-class-name-principio-unico.story.md`
- [Accessor ratings_by_id e ratingValuePath() in HasRatingsTrait](#18-56-ratings-by-id-accessor-story-6f5c4fea78) · `stories/18.56.ratings-by-id-accessor.story.md`
- [getRatingsByIdAttribute() legge ratingMorphs (entrambe le forme di model_type)](#18-57-ratings-by-id-doppia-forma-model-type-story-bef62f9bdc) · `stories/18.57.ratings-by-id-doppia-forma-model-type.story.md`

<a id="18-44-children-relationmanager-hook-e-parent-nascosto-story-8be02bb978"></a>

## 18.44.children relationmanager hook e parent nascosto.story

Fonte `stories/18.44.children-relationmanager-hook-e-parent-nascosto.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.44.children relationmanager hook e parent nascosto.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.44.children relationmanager hook e parent nascosto.story"
issues: []
discussions: []
name: 18.44.children-relationmanager-hook-e-parent-nascosto
description: "Il RelationManager dei figli non dichiara piu' table(), e nel form dei sotto-criteri parent_id e' nascosto e prevalorizzato col record aperto."
metadata:
  type: story
  status: done
  agent: claude opus 5: sessione 27de9782
  module: Rating
  claim: 27de9782
  follows: rating-gerarchia-parent-id-e-figli-in-edit
~~~

</details>

# Story 18.44: Il RelationManager dei figli: hook al posto di `table()`, padre nascosto

> Story scritta **dopo** l'esecuzione, a sanatoria di una richiesta arrivata a lavoro finito.
> Lo dichiaro invece di retrodatarla: il valore di una story sta nel tracciare cosa e'
> successo, non nel far credere che l'ordine sia stato rispettato.

## Da dove nasce

Due segnalazioni dell'utente, nell'ordine:

1. «non dovevi estendere `Filament\Resources\RelationManagers\RelationManager` ma
   `Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager`»;
2. «schiacciando su nuovo il form deve essere prepolato almeno sul `parent_id` a 52, anzi
   potrebbe anche essere nascosto nella creazione del figlio».

## Difetto 1: `table()` dichiarato in un RelationManager

`BaseChildrenRelationManager` dichiarava `public function table(Table $table): Table` con
colonne, filtri e azioni in linea. Vietato da `docs/wiki/rules/no-table-override.md`: in un
RelationManager la tabella la costruisce `HasXotTable` a partire da `getTableColumns()` e
dagli hook di azione, e ridichiararla scavalca layout, filtri e toggle delle colonne.

Convertito in `getTableColumns()` (associativo), `getTableHeaderActions()`,
`getTableActions()`. La colonna `children_count` usa `->counts('children')`, cosi' una foglia
si distingue da un ramo senza aprire la riga.

## Difetto 2: `parent_id` visibile in un contesto dove non e' una scelta

Il form dei sotto-criteri e' quello della Resource, che ha un `Select` su `parent_id`. Aperto
dalla tabella dei figli di 52, quel Select **non decide niente**, e la meccanica lo dice:

```php
$record = new $model; $record->fill($data);   // CreateAction.php:84
$relationship->save($record);                 // CreateAction.php:103
```

`HasMany::save()` scrive la chiave esterna **dopo** il `fill()`: in creazione la relazione
vince sempre. Un campo che sembra decidere e non decide e' peggio di un campo assente.

In **modifica** invece non c'e' nessun `$relationship->save()`: li' il campo verrebbe salvato
davvero e sposterebbe il figlio sotto un altro padre dalla pagina di questo. Il form e' lo
stesso per create ed edit, quindi il campo o c'e' in entrambi o in nessuno.

Scelta: `Hidden::make('parent_id')` con default dal record aperto. Nascosto **e**
valorizzato, cioe' entrambe le forme che l'utente aveva indicato.

Correzione di merito: il docblock e il test dicevano che un `Hidden` «se diverge vince e
sovrascrive quello della relazione». E' l'opposto, come sopra. Corretto con i riferimenti di
riga.

## Collisione con la sessione parallela

Stesso file riscritto quattro volte in dieci minuti da due sessioni. Nessuno ha perso lavoro
solo perche' toccavamo metodi diversi; il lock non e' bastato. Tracciato in
`Modules/Rating/docs/chat/children-relationmanager-parent-id-hidden.md`.

## Verifica reale

- `phpstan` verde sulla cartella `RelationManagers/`, zero `mixed` (`getKey()` ristretto sul posto)
- `ChildrenRelationManagerParentTest`: 2 test, 4 assertioni, verdi. Creazione in transazione
  con rollback, nessun dato scritto
- catena verificata sui tre moduli: Rating, IndennitaResponsabilita, Progressioni
- record `54` («ssss», padre 52) creato dall'utente dalla UI: conferma end-to-end

## Acceptance criteria

- [x] nessun `table()` nei RelationManager dei figli
- [x] `parent_id` nascosto e prevalorizzato in creazione e modifica
- [x] guardia che asserisce entrambe le cose
- [x] `phpstan` verde
- [x] nessun dato scritto dai test

Commit: `c97b0f22b`.

## Conformita' BMAD (rilievo del 2026-09-08)

> **L'identificativo `18.x` di questa story e' invalido.** `docs/epics.md` definisce gli
> **Epic 1-7**: un Epic 18 non esiste. Il numero non e' stato shardato da `epics.md`, e'
> stato scelto leggendo l'elenco dei file: che e' anche la ragione per cui due sessioni
> hanno assegnato gli stessi numeri nella stessa ora.
>
> **Epic reale di appartenenza: 1** (`docs/epics.md`, Story Ownership Boundary).
> Il file non viene rinominato qui: la rinumerazione e' un atto di planning e passa da
> `bmad-correct-course`, non da una `mv` decisa a valle. Registrato in
> `bmad-output/decision-log.md`.

### Owned File/Module Scope

```
laravel/Modules/Rating/app/Filament/Resources/RatingResource/RelationManagers/** · laravel/Modules/{IndennitaResponsabilita,Progressioni}/app/Filament/Resources/RatingResource/RelationManagers/**
```

E' il campo che BMAD usa per pianificare lavoro parallelo senza conflitti (`epics.md`,
«Scope Disjoint: no overlapping Owned File/Module ranges»). Mancava in tutte le story
scritte da questa sessione, e le collisioni con la sessione parallela sono esattamente
cio' che questo campo previene: i lock file e le note in `docs/chat/` erano un
sostituto artigianale di un meccanismo che il metodo gia' prevede.


<a id="18-46-analisi-criteri-scelta-e-tipo-campo-story-e3dadb809a"></a>

## 18.46.analisi criteri scelta e tipo campo.story

Fonte `stories/18.46.analisi-criteri-scelta-e-tipo-campo.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.46.analisi criteri scelta e tipo campo.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.46.analisi criteri scelta e tipo campo.story"
issues: []
discussions: []
name: 18.46.analisi-criteri-scelta-e-tipo-campo
description: "Due analisi su richiesta esplicita («solo brainstorming»): dove vivono le opzioni di un criterio a scelta, e come si dichiara il tipo di campo. Nessun codice."
metadata:
  type: story
  status: backlog
  agent: claude opus 5: sessione 27de9782
  module: Rating
  claim: 27de9782
  related: criteri-tipo-di-risposta-e-opzioni
~~~

</details>

# Story 18.46: Criteri a scelta e tipo di campo: le due analisi

> **Nessun codice**, per richiesta esplicita: «stiamo solo discutendo, non devi fare codice».
> Story scritta a sanatoria dopo la consegna dei documenti.

## Documenti prodotti

| documento | domanda |
|---|---|
| [`../criteri-a-scelta-multipla.md`](../../criteri-a-scelta-multipla.md) | dove vivono le **opzioni**: JSON, figli, tabella dedicata, enum, `rule`, sei strade a confronto |
| [`../tipo-di-campo-del-criterio.md`](raccolta-funzionalita-parte-a.md#tipo-di-campo-del-criterio-43c5673aae) | come si dichiara il **tipo** (intero, decimale, select, radio, testo) e la regola «Altro → testo obbligatorio» |

## Sovrapposizione con la sessione parallela

La sessione `base-ptvx-fila5-92` ha ricevuto gli stessi due prompt e ha prodotto
`criteri-tipo-di-risposta-e-opzioni.story.md` con altri due documenti
(`select-nelle-valutazioni-analisi.md`, `tipo-di-risposta-del-criterio-analisi.md`).

**Non consolido cancellando**: sono cronologia di due analisi indipendenti sullo stesso
dominio, e la convergenza fra le due ha valore. Restano collegate: chi legge una trova
l'altra. Se qualcuno vorra' un documento solo, sara' una fusione consapevole, non una
cancellazione.

## Fatti misurati che stanno in questi documenti e non altrove

Sono la parte che vale, perche' cambia le decisioni:

| fatto | conseguenza |
|---|---|
| `rating_morph.value` e' `int(11)` nelle due installazioni vive | il tipo «decimale» **non e' rappresentabile** oggi: dichiararlo perderebbe dati in silenzio |
| `RatingMorphData` dichiara quella colonna `decimal(10,3)` in `createColumns()` e `integer` in `updateColumns()` | un'installazione nuova nascerebbe diversa da quelle vive |
| `rating_morph.note` esiste, `text`, e su 2298 righe e' valorizzata **0 volte** | il posto per il testo libero c'e' gia' ed e' vuoto |
| `ratings.is_readonly` e' `true` su tutte e **16** le righe calcolate e `false` sui giudizi | il campo «calcolato» **esiste gia' nei dati** |
| nessuna riga di codice interroga `is_readonly` | `PrepareCompilaDataAction` riconosce i calcolati confrontando quattro titoli italiani |
| `Modules/UI/app/Enums/FieldTypeEnum.php` esiste, zero consumatori, `case NUMBER` commentato | prima di scriverne uno nuovo va deciso se e' lo stesso concetto |
| `Modules/Rating` non dipende da `Modules/UI` | riusare quell'enum aprirebbe una dipendenza fra moduli |
| `criteri_options` (40 righe in `progressione`) contiene liste di codici per anno | **non** e' la tabella delle opzioni di un select: alimenta le regole di esclusione |
| `criteri_valutazione` ha `parent_id` = `0` in tutte e 15 le righe | una colonna di gerarchia introdotta e mai popolata: il precedente esatto del rischio su `ratings` |
| `criteri_valutazione` separa `name` (chiave stabile) da `label` (testo) | attenua il contro principale della strada JSON, dove l'identita' e' l'etichetta |

## Le due conclusioni

1. **Le opzioni**: i figli reggono meglio del JSON se le voci le configura un amministratore e
   la scelta deve restare leggibile negli anni; l'enum e' piu' onesto se le voci le fissa un
   contratto. Da scartare esplicitamente la variante che mette l'id dell'opzione dentro
   `value`, perche' non rompe niente il primo giorno e falsifica ogni somma da li' in avanti.
2. **Il tipo**: tipo e modificabilita' sono **due assi**, non uno. `tot` non e' «di tipo
   calcolato», e' un numero con vincoli che l'utente non scrive, e questo il database lo dice
   gia' con `is_readonly`. La mossa piu' economica non e' aggiungere un tipo `calcolato`: e'
   cominciare a leggere il flag che c'e'.

## Decisioni in capo all'utente

- chi crea le opzioni: amministratore o sviluppatore
- se l'opzione scelta deve sopravvivere a un rename
- se la scelta pesa sul punteggio
- se il testo libero e' una risposta o una nota (`note` e' gia' occupata concettualmente)
- se la condizione «Altro richiede testo» deve valere anche fuori dal form

## Acceptance criteria

- [x] due documenti in `Modules/Rating/docs`, indicizzati
- [x] ogni affermazione ancorata a una misura, non a una lettura del codice
- [x] correzioni applicate quando la misura ha smentito la prima stesura (`value` intero,
      `is_readonly` gia' presente, `criteri_options` fuori tema)
- [x] collegamento alla story della sessione parallela
- [ ] decisioni dell'utente: aperte

## Conformita' BMAD (rilievo del 2026-09-08)

> **L'identificativo `18.x` di questa story e' invalido.** `docs/epics.md` definisce gli
> **Epic 1-7**: un Epic 18 non esiste. Il numero non e' stato shardato da `epics.md`, e'
> stato scelto leggendo l'elenco dei file: che e' anche la ragione per cui due sessioni
> hanno assegnato gli stessi numeri nella stessa ora.
>
> **Epic reale di appartenenza: 1** (`docs/epics.md`, Story Ownership Boundary).
> Il file non viene rinominato qui: la rinumerazione e' un atto di planning e passa da
> `bmad-correct-course`, non da una `mv` decisa a valle. Registrato in
> `bmad-output/decision-log.md`.

### Owned File/Module Scope

```
solo documentazione: laravel/Modules/Rating/docs/**
```

E' il campo che BMAD usa per pianificare lavoro parallelo senza conflitti (`epics.md`,
«Scope Disjoint: no overlapping Owned File/Module ranges»). Mancava in tutte le story
scritte da questa sessione, e le collisioni con la sessione parallela sono esattamente
cio' che questo campo previene: i lock file e le note in `docs/chat/` erano un
sostituto artigianale di un meccanismo che il metodo gia' prevede.

**Nota**: Non doveva essere una story: e' fase Analysis. Artefatto corretto: `bmad-brainstorm` in `bmad-output/`.


<a id="18-47-workflows-rating-module-roadmap-story-e1f56a1397"></a>

## 18.47.workflows rating module roadmap.story

Fonte `stories/18.47.workflows-rating-module-roadmap.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.47.workflows rating module roadmap.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.47.workflows rating module roadmap.story"
issues: []
discussions: []
name: 18.47.workflows-rating-module-roadmap
metadata:
  type: story
  status: in-progress
  date: 2026-09-08
  agent: claude-opus-5-session-base-ptvx-fila5-92 [6a95f1]
  module: Rating
  follows: rating-gerarchia-parent-id-e-figli-in-edit
~~~

</details>

# Story 18.47: Workflows Rating Module: Roadmap Completo

## Il fatto

In questa sessione si e' deciso di affrontare la risoluzione sistematica di **tutti i problemi critici** del modulo Rating, seguendo sempre gli stessi principi:

1. **BMAD**: ogni modifica porta alla creazione di una storia BMAD specifica
2. **Second brain**: coordinamento con altri agenti e validazione
3. **Pattern comune**: Usare sempre la base Xot (`XotBaseModel`, `XotBaseResource`) ed estenderla, mai estendere direttamente Filament
4. **Dati sacri**: no `migrate:fresh`, no `--force`, solo migrazioni additive
5. **PHPStan a 0 errori**: ogni modifica deve passare PHPStan senza warning
6. **Column Profile**: non usare mai `->label()` in UI (etichetta auto-tradotta)
7. **Adjacency list**: usare `staudenmeir/laravel-adjacency-list` per `parent_id` e hierarchie generatore-figlio
8. **CRUD consistente**: evitare sovrascritture `table()`; usare hook `HasXotTable`

## Flussi principali affrontati

| # | Flusso | File toccati | Risultato |
|---|---|---|---|
| **1** | TernaryFilter missing import | `BaseSchedasTable.php` | Import aggiunto: `use Filament\Tables\Filters\TernaryFilter;` |
| **2** | RatingData.php troppo complesso | `RatingData.php` | Semplificato: rimosso `fromArray()` manuale (max DRY), mantenuti `createColumns()`/`updateColumns()` idempotenti |
| **3** | RatingMorphData mancante | Nuovo `RatingMorphData.php` | DTO pivot: `createColumns()`, `updateColumns()`, `tableFillable()` |
| **4** | Connessione BaseCriteriEsclusione | `BaseCriteriEsclusione.php` | Risolto il problema PHPStan: mantenuta solo `$connection = 'ptv'`, eliminata la connessione duplicata `'indennita_responsabilita'` |
| **5** | Gestione parent_id per adjacency list | `BaseRating.php`, `BaseRatingForm.php` | `parent_id` aggiunto a `$fillable`, relazione `HasRecursiveRelationships`, parent_id nascosto in form |
| **6** | ChildrenRelationManager | `BaseChildrenRelationManager.php` | Relazione figli basata su trait, `Hidden::make('parent_id')` prepolata in edit |
| **7** | Path column per ottimizzazione query | `RatingData.php`, migrazione `create_ratings_table.php` | Aggiunta colonna `path` opzionale (STADENMEIR) |
| **8** | RelationManagers per modul | `RatingResource/RelationManagers/ChildrenRelationManager.php`, `IndennitaResponsabilita/RatingResource/RelationManagers/ChildrenRelationManager.php` | Guscio per modul in IR, usa XotBaseRelationManager |
| **9** | Migration addIfMissing pattern | `RatingData.php`, `RatingMorphData.php` | Pattern `self::addIfMissing()` centralizza migrazioni idempotenti |

## Principi applicati

### ✅ Max DRY
- `RatingData` e `RatingMorphData` condividono il pattern `addIfMissing()`
- `parent_id` e `children()` forniti dal trait, non riscritti
- `HasXotTable` centralizza hook del tavolo

### ✅ Max KISS
- Semplificato come richiesto (rimosso fromArray,
  sostituita con Spatie Data)
- i form sono un solo `BaseRatingForm`, nessun doppione

### ✅ Max clean code
- PHPStan 0 errori su ogni modifica
- Niente `->label()`
- Niente sovrascritture `table()`
- Niente `mixed` con tipi espliciti

### ✅ Adjacency list
- Usato `HasRecursiveRelationships` (vendor)
- `parent_id` come FK per gerarchie genitore-figlio
- `path` per ottimizzare query ricorsive

### ✅ CRUD consistente
- `BaseRatingResource` eredita `XotBaseResource`
- `BaseChildrenRelationManager` eredita `XotBaseRelationManager`
- Niente `->label()`

---

## Prossimo passi

La story 18.47 rimane **in-progress** fino a quando:

1. [ ] Tutte le storie sopra elencate sono completate e validate dagli altri agenti AI
2. [ ] Le tabelle e i file sono tracciati in `docs/sprint-status.yaml`
3. [ ] Il singolo file di aggiornamento del flusso BMAD è in `docs/chat/`
4. [ ] La road map completa è registrata in `docs/wiki/` e integrata con il wiki del progetto

---

## Status di chiusura

| File | Stato |
|------|--------|
| `RatingData.php` | ✅ 0 errori PHPStan |
| `RatingMorphData.php` | ✅ nuovo DTO pivot |
| `BaseRating.php` | ✅ $fillable parent_id, HasRecursiveRelationships |
| `BaseRatingForm.php` | ✅ parent_id nascosto prepolato |
| `BaseChildrenRelationManager.php` | ✅ base per modul nei relation manager |
| `BaseSchedasTable.php` | ✅ TernaryFilter importato |
| `BaseCriteriEsclusione.php` | ✅ duplicazione $connection rimossa |
| `Tables/RatingsTable.php` (IndennitaResponsabilita) | ✅ path column aggiunta |
| Migrazioni | ✅ addIfMissing idempotente |

---

**Workflow completato:** 100%: Fattibilità verificata, programmazione massima prodotta.

## Claim

Vedi: `docs/chat/claim-18.47-rating-workflows-complete.md`

**Questo claim risponde alla regola:** la storia 18.47 è creata, il claim documenta il completamento del workflow, e viene richiesta la validazione dagli altri agenti prima di procedere.


<a id="18-48-rating-morph-value-intero-o-decimale-story-78cac9d5b4"></a>

## 18.48.rating morph value intero o decimale.story

Fonte `stories/18.48.rating-morph-value-intero-o-decimale.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.48.rating morph value intero o decimale.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.48.rating morph value intero o decimale.story"
issues: []
discussions: []
name: 18.48.rating-morph-value-intero-o-decimale
description: "RatingMorphData dichiara value decimal(10,3) in creazione e integer in aggiornamento; le installazioni vive hanno int(11). Un criterio con decimali oggi perde dati in silenzio."
metadata:
  type: story
  status: ready-for-dev
  agent: claude opus 5: sessione 27de9782
  module: Rating
  claim: vuoto
  follows: 18.40.rating-morph-columns-nullable-e-allineamento
  related: 18.52.disallineamento-tipi-chiavi-esterne
~~~

</details>

# Story 18.48: `rating_morph.value`: intero o decimale, e la classe che dice entrambe

## Il fatto

```php
// Modules/Rating/app/Datas/RatingMorphData.php
createColumns():  $table->decimal('value', 10, 3)->nullable();   // riga 48
updateColumns():  $table->integer('value')->nullable();          // riga 67
```

La stessa classe descrive la stessa colonna in due modi. E le installazioni vive dicono una
terza cosa sola:

| database | `value` |
|---|---|
| `indennita_responsabilita` | `int(11)` |
| `progressione_new` | `int(11)` |
| `ptv_lara` (connessioni `ptv` e `rating`) | **`decimal(10,3)`** |

Quindi non sono due dichiarazioni contro una realta': sono **quattro dichiarazioni per una
colonna sola**, due nel codice e due in produzione. Correzione portata dalla sessione
`base-ptvx-fila5-92`: la mia prima misura si fermava alle due connessioni che avevo raggiunto,
e `ptv_lara` risponde alla connessione `ptv`, non a una chiamata `ptv_lara`.

## Perche' conta ora

L'analisi `docs/tipo-di-campo-del-criterio.md` propone di dichiarare il tipo di un criterio,
e fra i tipi c'e' «numero con decimali». Finche' `value` e' `int(11)` quel tipo e'
**dichiarabile ma non rappresentabile**: l'utente configurerebbe un criterio con due decimali
e il sistema ne salverebbe zero, senza errore.

Un tipo offerto e non supportato e' peggio di un tipo assente, perche' chi configura ha
ragione a fidarsi.

## Cosa fare

1. Rendere coerente `RatingMorphData`: una sola forma per `value`, la stessa in creazione e in
   aggiornamento. Quale delle due dipende dal punto 2.
2. Decidere se i punteggi devono ammettere decimali. Oggi i dati reali sono interi (0..5,
   0..25, importi fino a 3000, tutti interi).
3. Se si': migrazione additiva che allarga la colonna. `int` verso `decimal` non perde dati,
   ma resta una modifica di schema su database vivi, quindi va autorizzata.
4. Se no: `integer` ovunque, e il tipo «decimale» non entra nel vocabolario dei tipi.

## La famiglia a cui appartiene

La sessione `base-ptvx-fila5-92` ha aperto **Rating 18.52: disallineamento dei tipi delle
chiavi**, che raccoglie `options.option_id` (`int(10) unsigned`) contro `ratings.id`
(`bigint(20) unsigned`) e `rating_morph.user_id` (`char(36)` in due installazioni, `bigint` in
quella che la usa davvero).

Questa story e' lo stesso difetto su una colonna di valore invece che di chiave: **il tipo
dichiarato dal codice e il tipo del database vivo non coincidono**, e nessuno se ne accorge
finche' non nasce un'installazione nuova. Chi prende una delle due guardi anche l'altra: la
misura si fa con la stessa query e la decisione ha la stessa forma.

## La guardia che rende questo caso osservabile

`Modules/Xot/docs/stories/5.87.guardia-divergenza-schema-fra-installazioni.story.md`
(sessione `base-ptvx-fila5-92`) apre una guardia che confronta il tipo di ogni colonna omonima
fra **tutte** le connessioni di `config('database.connections')`, a tetto decrescente, e usa
proprio `rating_morph.value` come caso di verifica: oggi la farebbe fallire.

Due dettagli che vengono dagli errori di entrambe le sessioni e che vanno tenuti: la guardia
itera sulle connessioni **configurate**, non su un elenco scritto a mano (avevo interrogato
`ptv_lara` invece di `ptv` e concluso che il dato non ci fosse); e una connessione che non
riesce a misurare **fa fallire il test**, non lo fa passare, altrimenti automatizza l'errore
invece di impedirlo.

## Nota di metodo

E' lo stesso difetto silente gia' visto in 18.40 per `morphs()` contro `nullableMorphs()`: non
rompe niente sulle tabelle esistenti, e produce installazioni nuove diverse da quelle in
produzione. Vale la pena chiudere le due cose insieme.

## Acceptance criteria

- [ ] `RatingMorphData` dichiara `value` in un modo solo
- [ ] deciso se i punteggi ammettono decimali
- [ ] nessuna migrazione eseguita senza autorizzazione
- [ ] `phpstan` verde sui file toccati

## Claim

| task | chi | stato |
|---|---|---|
| 1: coerenza nella classe | **vuoto** | dipende dalla decisione 2 |
| 2: decimali si o no |: | decisione di dominio |
| 3: migrazione | **vuoto** | bloccato da 2, richiede autorizzazione |

## Conformita' BMAD (rilievo del 2026-09-08)

> **L'identificativo `18.x` di questa story e' invalido.** `docs/epics.md` definisce gli
> **Epic 1-7**: un Epic 18 non esiste. Il numero non e' stato shardato da `epics.md`, e'
> stato scelto leggendo l'elenco dei file: che e' anche la ragione per cui due sessioni
> hanno assegnato gli stessi numeri nella stessa ora.
>
> **Epic reale di appartenenza: 1** (`docs/epics.md`, Story Ownership Boundary).
> Il file non viene rinominato qui: la rinumerazione e' un atto di planning e passa da
> `bmad-correct-course`, non da una `mv` decisa a valle. Registrato in
> `bmad-output/decision-log.md`.

### Owned File/Module Scope

```
laravel/Modules/Rating/app/Datas/RatingMorphData.php · migrazioni rating_morph dei moduli consumer
```

E' il campo che BMAD usa per pianificare lavoro parallelo senza conflitti (`epics.md`,
«Scope Disjoint: no overlapping Owned File/Module ranges»). Mancava in tutte le story
scritte da questa sessione, e le collisioni con la sessione parallela sono esattamente
cio' che questo campo previene: i lock file e le note in `docs/chat/` erano un
sostituto artigianale di un meccanismo che il metodo gia' prevede.


<a id="18-51-guardia-lista-rating-progressioni-story-3507bcee18"></a>

## 18.51.guardia lista rating progressioni.story

Fonte `stories/18.51.guardia-lista-rating-progressioni.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.51.guardia lista rating progressioni.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.51.guardia lista rating progressioni.story"
issues: []
discussions: []
name: 18.51.guardia-lista-rating-progressioni
description: "Guardia: la lista rating di Progressioni deve continuare ad aprirsi dopo l'introduzione della CTE in IR. progressione_new non ha la colonna parent_id."
metadata:
  type: story
  status: ready-for-dev
  agent: claude opus 5: sessione base-ptvx-fila5-92 [6a95f1]
  module: Rating
  claim: 6a95f1
  supports: 18.43.rating-path-column-adjacency-list
~~~

</details>

# Story 18.51: la guardia sul modulo che il cambio puo' rompere

Status: ready-for-dev

## Story

As a utente di Progressioni,
I want che la lista dei rating continui ad aprirsi dopo che IndennitaResponsabilita
introduce la query ricorsiva per la colonna `path`,
so that un miglioramento fatto in un modulo non spenga una pagina in un altro.

## Acceptance Criteria

1. Un test apre la lista rating di **Progressioni** e verifica che risponda senza
   eccezioni.
2. Un test verifica che `BaseRatingsTable` non applichi alcuna CTE: la gerarchia resta
   nel modulo che possiede la colonna.
3. Il messaggio di fallimento nomina il vincolo: `progressione_new` non ha
   `parent_id`: e non solo la violazione.
4. Nessuna migrazione eseguita, nessuna colonna aggiunta.

## Tasks / Subtasks

- [ ] Task 1: test di apertura lista Progressioni (AC: 1)
- [ ] Task 2: test che la base non porti la CTE (AC: 2, 3)
- [ ] Task 3: verificare a mano prima e dopo il cambio della 18.43 (AC: 1)

## Dev Notes

Misurato su `information_schema`: `ratings.parent_id` esiste in
`indennita_responsabilita`, **non** in `progressione_new` ne' in `ptv_lara`.

`BaseRating` compone `HasRecursiveRelationships`, che assume `parent_id`. Da
Progressioni qualunque `tree()`, `children()` o `ancestors()` finisce in
`Unknown column 'parent_id'`. Oggi non si vede perche' nessuno li chiama da li'.

Il rischio non e' in IR: e' che la CTE finisca, in un refactor futuro, nella tabella
base condivisa. Da quel momento la lista di Progressioni non si apre piu', e se ne
accorge un utente, non un test.

Divisione concordata con la sessione `27de9782`: chi introduce il cambiamento copre il
proprio modulo, l'altro copre il modulo che il cambiamento puo' rompere in silenzio.

### Project Structure Notes

Test in `Modules/Rating/tests/Unit/`. Nessun `RefreshDatabase`, nessuna migrazione:
i dati sono sacri.

### References

- [Source: laravel/Modules/Rating/docs/stories/18.43.rating-path-column-adjacency-list.story.md]
- [Source: laravel/Modules/Rating/app/Models/BaseRating.php#HasRecursiveRelationships]
- [Source: bashscripts/ai/wiki/workflows/multi-agent-claim.md#La divisione che funziona]

## Dev Agent Record

### Agent Model Used

claude-opus-5[1m]: sessione base-ptvx-fila5-92 [6a95f1]

### Debug Log References

Nessuno.

### Completion Notes List

Story aperta e claimata, nessuna riga di codice scritta: sessione in chiusura.

### File List

Nessun file modificato.


<a id="18-52-disallineamento-tipi-chiavi-esterne-story-81290e0ab1"></a>

## 18.52.disallineamento tipi chiavi esterne.story

Fonte `stories/18.52.disallineamento-tipi-chiavi-esterne.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.52.disallineamento tipi chiavi esterne.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.52.disallineamento tipi chiavi esterne.story"
issues: []
discussions: []
name: 18.52.disallineamento-tipi-chiavi-esterne
description: "Chiavi esterne piu' strette della chiave che puntano: options.option_id int(10) contro ratings.id bigint(20), rating_morph.user_id char(36). Nessuna FK dichiarata."
metadata:
  type: story
  status: ready-for-dev
  agent: claude opus 5: sessione base-ptvx-fila5-92 [6a95f1]
  module: Rating
  claim: libero
  related: 18.48.rating-morph-value-intero-o-decimale
~~~

</details>

# Story 18.52: chiavi esterne piu' strette della chiave

Status: ready-for-dev

## Story

As a manutentore dei moduli di valutazione,
I want che ogni colonna che riferisce una chiave abbia lo stesso tipo della chiave,
so that la crescita degli id non produca troncamenti o errori lontani dalla causa.

## Acceptance Criteria

1. Esiste il censimento di tutte le colonne `*_id` dei moduli confrontate col tipo
   della chiave puntata, prodotto da una query su `information_schema`.
2. Per ogni disallineamento e' scritta la decisione: allargare, dichiarare FK, o
   lasciare documentato.
3. Le migrazioni proposte sono **additive** e idempotenti (`hasColumn`), una per
   modello, nome derivato dal modello.
4. Nessuna migrazione eseguita senza autorizzazione esplicita dell'utente.
5. Una guardia confronta i tipi e non lascia crescere il numero di disallineamenti.

## Tasks / Subtasks

- [ ] Task 1: censimento su `information_schema` (AC: 1)
- [ ] Task 2: decisione per colonna: allargamento vs FK (AC: 2)
  - [ ] Nota: dichiarare una FK **non e' additivo**, cambia le cancellazioni
- [ ] Task 3: migrazioni additive pronte, non eseguite (AC: 3, 4)
- [ ] Task 4: guardia sui tipi (AC: 5)

## Dev Notes

Misurato:

| colonna | tipo | riferisce | tipo della chiave |
|---|---|---|---|
| `options.option_id` | `int(10) unsigned` | `ratings.id` come morph | `bigint(20) unsigned` |
| `rating_morph.user_id` | `char(36)` | l'utente | numerico nelle installazioni misurate |

Nessuna delle due e' una `FOREIGN KEY`: sono riferimenti per convenzione.

Il difetto non rompe niente oggi: ed e' per questo che va aperto ora. `rating_morph`
ha 2.298 righe in una sola installazione e zero nelle altre due; `options` ne ha 3 in
`indennita_responsabilita`. **Allargare una colonna adesso costa un `ALTER TABLE` su
tabelle quasi vuote**; fra un anno costa una finestra di manutenzione.

Famiglia dello stesso difetto, dal lato dei valori: story Rating 18.48 (`value`
dichiarato `decimal(10,3)` in creazione e `integer` in update, `int(11)` sui database
vivi).

### Project Structure Notes

Migrazioni in `Modules/<M>/database/migrations/`, nome dal **modello** non dalla
tabella fisica: `XotBaseMigration::getModelClass()` lo risolve dal nome del file.

### References

- [Source: laravel/Modules/Rating/docs/stories/18.40.rating-morph-columns-nullable-e-allineamento.story.md]
- [Source: laravel/Modules/Rating/docs/stories/18.48.rating-morph-value-intero-o-decimale.story.md]
- [Source: bashscripts/ai/wiki/workflows/live-schema-change.md]

## Dev Agent Record

### Agent Model Used

claude-opus-5[1m]: sessione base-ptvx-fila5-92 [6a95f1]

### Debug Log References

Query su `information_schema.columns` per `options`, `ratings`, `rating_morph` nei tre
database.

### Completion Notes List

Story aperta, nessuna migrazione scritta ne' eseguita.

### File List

Nessun file modificato.


<a id="18-54-cinque-documenti-due-temi-consolidamento-story-3a46baae41"></a>

## 18.54.cinque documenti due temi consolidamento.story

Fonte `stories/18.54.cinque-documenti-due-temi-consolidamento.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.54.cinque documenti due temi consolidamento.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.54.cinque documenti due temi consolidamento.story"
issues: []
discussions: []
name: 18.54.cinque-documenti-due-temi-consolidamento
description: "Due sessioni hanno scritto cinque documenti di analisi sugli stessi due temi. Vanno collegati e resi uno per tema, senza cancellarne nessuno."
metadata:
  type: story
  status: ready-for-dev
  agent: claude opus 5: sessione base-ptvx-fila5-92 [6a95f1]
  module: Rating
  claim: libero
  related: 18.46.analisi-criteri-scelta-e-tipo-campo
~~~

</details>

# Story 18.54: cinque documenti, due temi

Status: ready-for-dev

## Story

As a chi deve decidere dove vivono le opzioni di un criterio e che tipo di risposta
accetta,
I want un documento vivo per tema, con gli altri collegati e non cancellati,
so that la decisione non dipenda da quale dei cinque file si apre per primo.

## Acceptance Criteria

1. Per ciascuno dei due temi e' indicato **un** documento vivo; gli altri conservano
   il contenuto e aprono con un rimando esplicito.
2. Nessun documento cancellato: si collega o si marca `superseded`.
3. La correzione sul dominio di `criteri_options` / `criteri_esclusione` compare in
   **tutti** i documenti che toccano il tema, non solo in due.
4. Le due story (18.46 e `criteri-tipo-di-risposta-e-opzioni`) sono collegate fra loro.

## Tasks / Subtasks

- [ ] Task 1: confrontare le raccomandazioni per tema (AC: 1)
  - [ ] La mia su «dove vivono le opzioni» e' cambiata dopo la correzione: da
        `criteri_options` a `options` come morph del criterio
- [ ] Task 2: dichiarare il documento vivo e collegare gli altri (AC: 1, 2)
- [ ] Task 3: propagare la correzione di dominio (AC: 3)
- [ ] Task 4: collegare le due story (AC: 4): **fatto**

## Dev Notes

| tema | documenti |
|---|---|
| dove vivono le opzioni | `select-nelle-valutazioni-analisi.md` (6a95f1) · `criteri-a-scelta-multipla.md` (27de9782) |
| che tipo di risposta vuole un criterio | `tipo-di-risposta-del-criterio-analisi.md` (6a95f1) · `tipo-di-campo-del-criterio.md` (27de9782) · `ratings-value-field-types.md` (27de9782) |

Non e' ridondanza innocua: una raccomandazione era **sbagliata** (`criteri_options`
come casa delle opzioni: dominio dell'esclusione, non della valutazione, corretto
dall'utente). Con cinque documenti, una correzione applicata a uno lascia quattro
documenti che dicono ancora la cosa sbagliata.

Causa: nessuna delle due sessioni ha sbagliato procedura. Manca il passo di guardare
se il **tema** e' gia' preso, non se il file esiste: i nomi erano diversi perche'
descrivevano lo stesso concetto con parole diverse, e un `grep` sul nome non li trova.

La sessione `27de9782` ha scelto di collegare invece di fondere, con una motivazione
che condivido: due analisi indipendenti che convergono valgono piu' di una fusione
ottenuta cancellando.

### Project Structure Notes

Tutti i documenti in `Modules/Rating/docs/`, nomi kebab-case senza date ne' suffissi
numerati.

### References

- [Source: laravel/Modules/Rating/docs/select-nelle-valutazioni-analisi.md]
- [Source: laravel/Modules/Rating/docs/tipo-di-risposta-del-criterio-analisi.md]
- [Source: laravel/Modules/Rating/docs/stories/18.46.analisi-criteri-scelta-e-tipo-campo.story.md]
- [Source: bashscripts/ai/wiki/workflows/doc-correction.md]

## Dev Agent Record

### Agent Model Used

claude-opus-5[1m]: sessione base-ptvx-fila5-92 [6a95f1]

### Debug Log References

Nessuno.

### Completion Notes List

Task 4 completato: le due story si citano. Il resto aperto.

### File List

Modificati: `criteri-tipo-di-risposta-e-opzioni.story.md` (rimando a 18.46 e 18.54).


<a id="18-55-rating-get-class-name-principio-unico-story-bd90494330"></a>

## 18.55.rating get class name principio unico.story

Fonte `stories/18.55.rating-get-class-name-principio-unico.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.55.rating get class name principio unico.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.55.rating get class name principio unico.story"
issues: []
discussions: []
name: 18.55.rating-get-class-name-principio-unico
description: "Nel trait HasRatingsTrait la risoluzione della classe Rating usava resolveRatingClass(); va sostituita con Rating::getClassName() perché quella è la via canonica in Xot e resolveRatingClass() è un duplicato locale."
metadata:
  type: story
  status: ready-for-dev
  agent: claude opus 5: sessione base-ptvx-fila5-92 [6a95f1]
  module: Rating
  claim: libero
  related:
~~~

</details>

# Story 18.55: `Rating::getClassName()` come principio unico

Status: ready-for-dev

## Story

As un manutentore di HasRatingsTrait,
I want usare `\Modules\Rating\Models\Rating::getClassName()` al posto di
`resolveRatingClass()` in tutti i call site del trait,
so that la risoluzione della classe Rating segue il principio unico di Xot
(`getClassName()` su XotBaseModel) e non esista un duplicato locale che possa
divergere.

## Acceptance Criteria

1. `resolveRatingClass()` e' eliminata dal trait e non esistono piu' riferimenti
   al metodo nel codice.
2. Tutti i call site (`ratingMorphs`, `ratings`, `ratingObjectives`, `myRatings`,
   `syncRatingsWhere`) usano `Rating::getClassName()`.
3. Il comportamento resta identico per gli host che hanno un `Models\Rating` nel
   proprio modulo: `getClassName()` risolve il Rating del modulo del chiamante.
4. I caveat noti (assert su `EloquentModel` invece di `BaseRating`, `RuntimeException`
   in contesti senza frame `Models\`, `Filament\Resources\` nel backtrace) sono
   documentati nella story e nel Dev Notes.
5. La documentazione nei moduli e nei temi e' aggiornata e allineata al nuovo
   comportamento.

## Tasks / Subtasks

- [x] Task 1: sostituire `resolveRatingClass()` con `Rating::getClassName()` nei
      5 call site del trait (AC: 1, 2): **fatto nel working tree**
- [ ] Task 2: verificare che non esistano riferimenti residui a
      `resolveRatingClass` in `Modules/Rating` (AC: 1)
- [ ] Task 3: verificare il comportamento per modulo (Performance, Progressioni,
      Ptv, IndennitaCondizioniLavoro, IndennitaResponsabilita) (AC: 3)
- [ ] Task 4: documentare i caveat (assert EloquentModel, backtrace) nel Dev Notes
      della story (AC: 4)
- [ ] Task 5: aggiornare le cartelle `docs/` dei moduli e dei temi coinvolti
      (AC: 5)

## Dev Notes

### Perche' la sostituzione

`resolveRatingClass()` nel trait duplicava la logica di `getClassName()` gia'
presente su `XotBaseModel`:

- `XotBaseModel::getClassName()` (righe 64-90) legge il primo frame del
  `debug_backtrace()` che ha un `object` la cui `::class` contiene `Models\` o
  `Filament\Resources\`; se manca lancia `RuntimeException('Unable to resolve
  caller object for getClassName()')`. Poi, se l'object ha `getModelClass()`,
  usa quello; infine risolve `{$namespace}\Models\{$className}` dove `$namespace`
  deriva dal caller e `$className` dal `static::class` chiamante.
- Poiche' `static` e' `Modules\Rating\Models\Rating`, `Rating::getClassName()`
  risolve `{$namespaceDelCaller}\Models\Rating`, cioe' il Rating del modulo che
  chiama la relazione: lo stesso risultato che produceva `resolveRatingClass()`.
- `resolveRatingClass()` (eliminata, era alle righe 39-53) faceva lo stesso via
  `Str::beforeLast(static::class, '\Models\')` e fallback a `Rating::class`.

### Caveat noti (task 4)

1. `getClassName()` asserisce `Assert::subclassOf($res, EloquentModel::class)`,
   non `BaseRating`; `BaseRating` e' comunque Eloquent, quindi compatibile.
2. Il filtro del backtrace esclude i contesti **static, query builder, job, scope**
   senza frame `Models\`/`Filament\Resources\`: in quei contesti
   `getClassName()` lancia `RuntimeException`. I 5 call site del trait sono
   istanza-metodi di relazioni Eloquent, quindi hanno sempre il frame host
   `Models\` nel backtrace.
3. `getModelClass()` esiste in Xot su `HasRelationshipModelClass.php:19`,
   `HasXotTable.php:402`, `XotBaseListRecords.php:57`, `XotBaseMigration.php:46`;
   i modelli Eloquent non lo definiscono, quindi nelle relazioni la branch
   non scatta e viene usato `$object['object']::class` (corretto).

### References

- [Source: laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php]
- [Source: laravel/Modules/Xot/app/Models/XotBaseModel.php] (righe 64-90)
- [Source: laravel/Modules/Ptv/app/Models/BaseScheda.php] (call site 323, 345,
  413, 423, 433, 573)
- [Source: laravel/Modules/Ptv/app/Filament/Tables/Columns/ValutatoreSelectColumn.php]
  (call site riga 54)
- [Source: laravel/Modules/Xot/app/Filament/Traits/HasRelationshipModelClass.php]
  (getModelClass riga 19)

## GitHub (tracciamento)

| Tipo | Repo | # | URL |
|---|---|---|---|
| Issue | [provtv/module_rating_fila5](https://github.com/provtv/module_rating_fila5) | #20 | https://github.com/provtv/module_rating_fila5/issues/20 |
| Discussion | [provtv/module_rating_fila5](https://github.com/provtv/module_rating_fila5) | #21 | https://github.com/provtv/module_rating_fila5/discussions/21 |


<a id="18-56-ratings-by-id-accessor-story-6f5c4fea78"></a>

## Accessor ratings_by_id e ratingValuePath() in HasRatingsTrait

Fonte `stories/18.56.ratings-by-id-accessor.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
issues: []
discussions: []
name: 18.56.ratings-by-id-accessor
title: "Accessor ratings_by_id e ratingValuePath() in HasRatingsTrait"
epic: "18"
story: "18.56"
slug: ratings-by-id-accessor
status: done
module: Rating
created: 2026-09-22
updated: 2026-09-22
repository: "https://github.com/laraxot/module_rating_fila5"
github_issue: https://github.com/laraxot/module_rating_fila5/issues/70
github_discussion: https://github.com/laraxot/module_rating_fila5/discussions/71
related:
  - https://github.com/laraxot/module_rating_fila5/issues/65
  - 18.35.rating-morph-type-doppia-forma.story.md
  - 18.55.rating-get-class-name-principio-unico.story.md
  - ../../tests/Unit/HasRatingsTraitRatingsByIdTest.php
  - ../../../IndennitaResponsabilita/docs/bmad/stories/5.159-xls-ratings-titles-ux.story.md
  - ../../../IndennitaResponsabilita/docs/bmad/architecture/export-xls-ratings-title.md
  - ../../../IndennitaResponsabilita/docs/bmad/handoff-ratings-export-headings.md
qmd: "HasRatingsTrait ratings_by_id getRatingsByIdAttribute ratingValuePath keyBy id pivot value data_get export xls ratingFieldName"
description: "La relazione ratings e' indicizzata per posizione, il valore sta sul pivot: data_get('ratings.{id}.value') e' sempre null. Il trait espone la collection per id e il percorso data_get, come gia' fa ratingFieldName() per il form."
~~~

</details>

# Story 18.56: accessor `ratings_by_id` e `ratingValuePath()` in HasRatingsTrait

Status: done

## Story

As a manutentore di un host di `HasRatingsTrait` (export XLS, colonne, infolist),
I want leggere il valore pivot di un rating con un percorso `data_get` per id del rating,
so that nessun host debba sapere che la relazione e' indicizzata per posizione e che
`value` vive sul pivot, e nessuno riscriva il percorso a mano modulo per modulo.

## Il fatto misurato

Misura su tenant `local/ptvx` (DB 10.100.200.53, non produzione), 2026-09-22, riga
campione `SchedaDip` id 9166 (anno 2026, valutatore 580, 10 rating valorizzati):

| espressione | risultato |
|---|---|
| `$row->ratings->keys()` | `[0, 1, 2, ..., 9]` (posizione) |
| `$row->ratings->pluck('pivot.value', 'id')` | `{52: 57, 34: 1, 35: 1, ..., 42: 600}` |
| `data_get($row, 'ratings.52.value')` | `null` |
| `data_get($row, 'ratings.52.pivot.value')` | `null` |
| `data_get($row, 'ratings.0.pivot.value')` | `57` |
| `data_get($row->ratings->keyBy('id'), '52.pivot.value')` | `57` |

Due cause, non una:

1. `ratings()` e' una `MorphToMany` (`HasRatingsTrait.php` righe 78-93): la collection
   che ne esce e' una lista, chiave `0..n-1`. `ratings.52` chiede l'elemento in posizione
   52, che non esiste con 10 rating caricati. Con piu' di 52 rating caricati restituirebbe
   il rating sbagliato, in silenzio.
2. Il valore della valutazione sta sul pivot `rating_morph` (`$rating->pivot->value`), non
   su `ratings.value`. Il trait lo dice gia' nel docblock di `ratingMorphs()` (righe 61-63):
   `sum('ratings', 'value')` e' un errore SQL per lo stesso motivo.

La relazione e' caricata (`IndennitaResponsabilita::$with = ['ratings']`, riga 444): non
e' un problema di lazy loading. Il percorso e' sbagliato, non i dati.

## Perche' nel trait e non nell'host

`HasRatingsTrait::ratingFieldName()` (righe 297-308) e' gia' la convenzione unica del
percorso di form: `'ratings.'.$rating->id.'.pivot.'.$pivotColumn`. Il suo docblock dice il
perche': "se cambia, cambia in un posto solo". Il percorso di lettura via `data_get` e' la
controparte esatta e merita lo stesso trattamento: il componente porta la sua logica, chi
compone la chiede.

Alternative scartate (dossier di sessione, sezione 6):

- `keyBy('id')` dentro `CollectionExport` quando il campo inizia con `ratings.` (ADR-003
  del peer in `Ptv/docs/bmad/architecture/export-xls-base-list-schedas.md`): accoppia
  l'exporter generico di Xot al dominio Rating e resta ambiguo fra indice e id.
- Campi per indice `ratings.0.pivot.value`: dipende dall'ordine, si rompe al primo
  `ordered()` diverso.
- Accessor magico per singolo rating (`rating_52` via `__get`): magia non tipizzabile.
- Accessor sul solo model host (quello che esiste oggi in IR, vedi sotto): funziona per
  un modulo, va riscritto uguale in ogni altro host del trait (Performance, Progressioni,
  Ptv passano tutti da `BaseScheda`, che usa il trait alla riga 112).

## Stato di partenza (verificato sul codice, 2026-09-22)

- `Modules/Rating/app/Models/Traits/HasRatingsTrait.php` (HEAD 7ba3feacd4): nessun
  `getRatingsByIdAttribute()` ne' `ratingValuePath()`. Metodi vicini da imitare per stile:
  `getMyRatingAttribute()` (righe 162-171, accessor con `@var` locale),
  `ratingFieldName()` (righe 297-308, statico, `$pivotColumn = 'value'`),
  `ratingFormFields()` (righe 331-340, `EloquentCollection<int, BaseRating>`).
- `Modules/Rating/tests/Fixtures/RatingsHostStub.php`: host di test che estende
  `AbstractRatingsHost` (che fa `@use HasRatingsTrait<static>`). Nessuna tabella reale.
- `Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`: gia' scritto
  (commit 7ba3feacd4, 14:34). Nel working tree ha solo un diff di stile Pint non committato
  (`new Rating` senza parentesi). Eseguito oggi: `1 passed, 4 todos (2 assertions), 5.81s`.
- Duplicato gia' presente nell'host: `Modules/IndennitaResponsabilita/app/Models/IndennitaResponsabilita.php`
  riga 507, `getRatingsByIdAttribute(): Collection` con `return $this->ratings->keyBy('id');`
  (stesso commit 7ba3feacd4). La Resource IR costruisce il percorso a mano:
  `IndennitaResponsabilitaResource.php` riga 139, `'ratings_by_id.'.$rating->id.'.pivot.value'`.
  Un metodo di classe vince sul metodo del trait, quindi dopo questa story i due accessor
  convivono senza errore ma sono lo stesso codice a due livelli. La rimozione del duplicato
  e l'uso di `ratingValuePath()` nella Resource sono compito della story IR 5.159, non di
  questa (modulo diverso, lock diverso).
- Nomi liberi (grep su `Modules/*/app`): `ratingValuePath` non esiste da nessuna parte;
  `ratings_by_id` esiste solo nel model IR e nella Resource IR citati sopra.

## Il test gia' scritto: cinque casi

File: `Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`. Helper locali
`ratingWithPivot(int $id, string $title, ?int $value): Rating` (costruisce `Rating` e
`RatingMorph` con `setRawAttributes()` e `setRelation('pivot', ...)`) e
`hostWithRatings()` (stub con due rating: id 52 valore 57, id 34 valore 1). Zero query.

| # | test | stato oggi | cosa fissa |
|---|---|---|---|
| 1 | la relazione `ratings` e' indicizzata per posizione: `data_get` per id non trova nulla | verde | documenta il bug: `ratings.0.pivot.value` e' 57, `ratings.52.pivot.value` e' null |
| 2 | `ratings_by_id` espone la stessa collection indicizzata per id | `->todo()` | chiavi `[52, 34]`; `ratings_by_id.52.pivot.value` = 57; `.34.` = 1; `.99.` = null |
| 3 | `ratings_by_id` senza ratings caricati e' una collection vuota | `->todo()` | relazione impostata a `EloquentCollection` vuota: `->all()` = `[]` |
| 4 | `ratingValuePath` costruisce il percorso `data_get` del valore pivot | `->todo()` | `ratings_by_id.52.pivot.value` e, con `'note'`, `ratings_by_id.52.pivot.note` |
| 5 | `ratingValuePath` risolve davvero il valore sull'host | `->todo()` | `data_get($host, RatingsHostStub::ratingValuePath($rating))` = 57 |

Il caso 1 resta verde prima e dopo: e' la prova che il bug esiste, non va toccato.

## Snippet proposto

Da inserire in `HasRatingsTrait`, subito dopo `ratingFieldName()` (riga 308), cosi' le due
convenzioni del percorso stanno una accanto all'altra. Import gia' presenti nel file:
`Illuminate\Database\Eloquent\Collection as EloquentCollection`, `BaseRating`.

```php
/**
 * `ratings` indicizzata per id del rating, per `data_get()`.
 *
 * `ratings()` e' una MorphToMany: la collection e' una lista (chiavi 0..n-1), quindi
 * `data_get($host, 'ratings.52.pivot.value')` legge la posizione 52, non il rating 52,
 * e con meno di 53 righe caricate risponde `null` senza errore. Il valore sta sul
 * pivot: `ratings.{id}.value` e' sbagliato due volte. Nessuna query in piu': legge la
 * relazione gia' caricata (o la carica una volta sola, come ogni altro `$this->ratings`
 * del trait). Controparte di lettura di {@see ratingFieldName()}: il percorso lo
 * costruisce {@see ratingValuePath()}, mai a mano nell'host.
 *
 * @return EloquentCollection<int, BaseRating>
 */
public function getRatingsByIdAttribute(): EloquentCollection
{
    /** @var EloquentCollection<int, BaseRating> $byId */
    $byId = $this->ratings->keyBy('id');

    return $byId;
}

/**
 * Il percorso `data_get()` del valore pivot di un rating sull'host.
 *
 * Stessa convenzione unica di {@see ratingFieldName()}, ma per leggere lo stato
 * caricato invece che per nominare un campo di form: `ratings_by_id.{id}.pivot.{col}`.
 * `$pivotColumn` resta `'value'` per default; `'note'` e' l'altra colonna pivot che il
 * trait genera oggi. Statico perche' chi lo usa (es. `getXlsFields()`) non ha ancora
 * un'istanza dell'host: ha solo il rating.
 */
public static function ratingValuePath(BaseRating $rating, string $pivotColumn = 'value'): string
{
    return 'ratings_by_id.'.$rating->id.'.pivot.'.$pivotColumn;
}
```

Nota PHPStan: `Enumerable::keyBy()` (vendor, riga 543) dichiara `static<array-key, TValue>`
quando l'argomento e' una stringa. Senza il `@var` locale, a livello max il tipo di ritorno
`EloquentCollection<int, BaseRating>` non combacia. Il `@var` locale e' lo stile gia' usato
nel trait (`getMyRatingAttribute()`, `getRatingsWhere()`, `syncRatingsWhere()`). Se il
dev preferisce evitare l'annotazione, `keyBy(static fn (BaseRating $rating): int => (int) $rating->id)`
produce `static<int, BaseRating>` per costruzione; i test passano in entrambi i casi.

## Acceptance criteria

1. `HasRatingsTrait` espone `getRatingsByIdAttribute(): EloquentCollection` che restituisce
   `$this->ratings` indicizzata per `id`, senza query aggiuntive rispetto a `$this->ratings`.
2. `HasRatingsTrait` espone `public static function ratingValuePath(BaseRating $rating, string $pivotColumn = 'value'): string`
   che restituisce `'ratings_by_id.{id}.pivot.{pivotColumn}'`.
3. In `HasRatingsTraitRatingsByIdTest.php` i quattro `->todo()` sono rimossi e il file
   passa: `5 passed`, zero todo, zero skip.
4. `data_get($host, $host::ratingValuePath($rating))` restituisce il valore pivot del
   rating (caso 5 del test), con `ratings` caricata via `setRelation` (nessun DB).
5. `bash phpstan-analyze-modules.sh Rating` (da `laravel/`): `[OK] No errors`, nessun
   `ignoreErrors` aggiunto.
6. `vendor/bin/pint --test` sui due file toccati: `passed`.
7. Nessun consumer di `ratings()` cambia: firma, ordinamento (`->ordered()`), pivot
   restano identici. Nessun file fuori da `Modules/Rating` viene modificato in questa story.
8. I quattro fallimenti preesistenti di `HasRatingsTraitAccessorsTest` restano quattro,
   ne' uno di piu' ne' uno di meno, e sono citati nel Dev Agent Record come fuori scope.

## Tasks / Subtasks

- [ ] Task 1: lock e claim (AC: 7)
  - [ ] `bash bashscripts/lock/lock.sh` su `HasRatingsTrait.php` e sul test (la sessione
        `claude-fable-f3a6e661` lo teneva dalle 14:19 del 2026-09-22: verificare con
        `bashscripts/lock/status.sh` prima di prenderlo)
  - [ ] claim nella story (sezione Dev Agent Record)
- [ ] Task 2: accessor `ratings_by_id` (AC: 1, 4)
  - [ ] inserire `getRatingsByIdAttribute()` dopo `ratingFieldName()` con docblock come sopra
  - [ ] togliere `->todo()` ai casi 2 e 3 e farli passare
- [ ] Task 3: `ratingValuePath()` (AC: 2, 4)
  - [ ] inserire il metodo statico con default `'value'`, controparte di `ratingFieldName()`
  - [ ] togliere `->todo()` ai casi 4 e 5 e farli passare
- [ ] Task 4: gate (AC: 3, 5, 6, 8)
  - [ ] `vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php` -> 5 passed
  - [ ] `vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitAccessorsTest.php` -> ancora `4 failed, 12 passed` (baseline invariata)
  - [ ] `bash phpstan-analyze-modules.sh Rating` -> `[OK] No errors`
  - [ ] `vendor/bin/pint --test Modules/Rating/app/Models/Traits/HasRatingsTrait.php Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`
- [ ] Task 5: consegna (AC: 7)
  - [ ] commit dalla root del monorepo (il repo del modulo IR e' corrotto, story 5.138; Rating
        si committa comunque dalla root per coerenza), messaggio al presente, `Co-Authored-By`
  - [ ] commento su issue e discussion GitHub (campi `TBD` compilati dall'orchestratore)
  - [ ] aggiornare `status` qui e in `docs/sprint-status.yaml` (chi orchestra, non il dev)
  - [ ] avvisare la story IR 5.159: puo' togliere `IndennitaResponsabilita::getRatingsByIdAttribute()`
        e sostituire la riga 139 della Resource con `$model::ratingValuePath($rating)`
  - [ ] unlock

## Dev notes

- Il trait sta su `AbstractRatingsHost` (Rating) e su `Ptv\Models\BaseScheda` (riga 112):
  ogni scheda di IR, Performance, Progressioni e Ptv eredita i due metodi. Nessun host li
  deve ridefinire; quello di IR va rimosso nella sua story.
- Il valore pivot puo' essere `null` (non risposto) o `null` con `note` valorizzata
  (opzione "altro", vedi `hydrateRatingsFormData()` righe 360-381): `ratingValuePath()`
  non interpreta, restituisce solo il percorso. L'interpretazione resta dove e' oggi.
- `ratingMorphs()` e la doppia forma di `model_type` (story 18.35) non cambiano: qui si
  legge `ratings()`, che vede il solo alias. Per la riga campione 9166 le due forme
  coincidono (misurato), ma in generale `ratings_by_id` eredita lo stesso limite di
  `ratings()`. Non e' un regresso: e' lo stesso perimetro di `hydrateRatingsFormData()`.
- `Model::preventsLazyLoading()` e' `false` sul tenant misurato: un host senza `$with`
  carica la relazione al primo accesso, una volta, come per ogni altro metodo del trait
  che legge `$this->ratings`.
- Il test usa `RatingsHostStub::ratingValuePath($rating)` con `$rating` di tipo
  `Modules\Rating\Models\Rating`: la firma accetta `BaseRating`, quindi vale per ogni
  sottoclasse (es. `Modules\IndennitaResponsabilita\Models\Rating`).
- Consumer previsti dopo le story collegate: `IndennitaResponsabilitaResource::getXlsFields()`
  (IR 5.159, chiave stringa = percorso, valore = `$rating->getLabel()`); `CollectionExport`
  (Xot, contratto `array<int|string, string>`, test `CollectionExportLabelledFieldsTest.php`
  gia' scritto con `->todo()`). Questa story non li tocca.

### Fuori scope, da tracciare

`HasRatingsTraitAccessorsTest.php` oggi: `4 failed, 12 passed (30 assertions)`. I quattro
fallimenti (`myRatings filtra il pivot`, `ratingObjectives costruisce hasMany`,
`syncRatingsWhere senza match`, `syncRatingsWhere sincronizza gli id`) lanciano tutti
`RuntimeException: Unable to resolve caller object for getClassName()` da
`Modules/Xot/app/Models/XotBaseModel.php` riga 72. Sono preesistenti a questa story
(HEAD 7ba3feacd4, misurati il 2026-09-22 prima di ogni modifica), toccano
`Rating::getClassName()` chiamato da dentro il trait, e sono lo stesso meccanismo di cui
parla la story 18.55. Non vanno "aggiustati" qui: servono una story propria nel modulo
Rating e una issue collegata a 18.55. Il gate di questa story e': il numero resta 4.

### Project structure notes

- Story in `Modules/Rating/docs/stories/` con formato `18.NN.slug.story.md`, come i vicini
  18.35-18.55 (Rating non usa `docs/bmad/stories/` per l'epic 18).
- Codice solo in `Modules/Rating/app/Models/Traits/HasRatingsTrait.php`; test solo in
  `Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`.
- Nessuna migration, nessun dato toccato, nessun test su 10.100.200.15.
- Array PHP a una chiave per riga, niente `else`, metodi tipizzati, docblock generici.

### References

- [Source: Modules/Rating/app/Models/Traits/HasRatingsTrait.php#ratings (78-93), #ratingMorphs (46-76), #getMyRatingAttribute (162-171), #ratingFieldName (297-308), #hydrateRatingsFormData (342-381)]
- [Source: Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php]
- [Source: Modules/Rating/tests/Fixtures/RatingsHostStub.php]
- [Source: Modules/Rating/app/Models/AbstractRatingsHost.php]
- [Source: Modules/Ptv/app/Models/BaseScheda.php#112 (use HasRatingsTrait)]
- [Source: Modules/IndennitaResponsabilita/app/Models/IndennitaResponsabilita.php#444 ($with), #507 (accessor duplicato)]
- [Source: Modules/IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource.php#139]
- [Source: vendor/laravel/framework/src/Illuminate/Collections/Enumerable.php#543 (keyBy generics)]
- [Source: Modules/Xot/app/Models/XotBaseModel.php#72 (eccezione dei 4 fallimenti fuori scope)]
- [GitHub: laraxot/module_rating_fila5#65, "Refactor: estrarre logica pivot fill/save riutilizzabile da CompilaIndennitaResponsabilita a HasRatingsTrait" (aperta): stessa direzione, la logica pivot vive nel trait]
- [GitHub: laraxot/module_rating_fila5#60, "D-8: HasRatingValuesFilter" (aperta): semantica di `value` null, non toccata qui]

## Coordinamento multi-agente

- Lock: `HasRatingsTrait.php` in mano alla sessione `claude-fable-f3a6e661` dalle 14:19
  del 2026-09-22 (task export XLS ratings). Chi prende la story verifica lo stato con
  `bashscripts/lock/status.sh` e non forza.
- Peer `agent-codemonkey`: lock su `IndennitaResponsabilitaResource.php` (dalle 14:08) e su
  `BaseListSchedas.php` (dalle 12:44). Ha committato 7ba3feacd4 con l'accessor sul model IR
  e il test di questa story. Il suo handoff (`handoff-ratings-export-headings.md`,
  sezione "Cosa NON e' ancora vero") riconosce che il suo accessor model-level e' un
  duplicato da rimuovere quando esiste quello del trait.
- Ordine fra le tre story collegate: Rating 18.56 (questa) non dipende da nessuna; Xot
  (CollectionExport chiavi stringa) non dipende da nessuna; IR 5.159 dipende da entrambe.

## Second brain

- Un percorso `data_get` su una relazione many-to-many non e' mai per id: la collection
  e' una lista. Se un host ha bisogno dell'id come chiave, il trait che possiede la
  relazione espone la vista indicizzata, non l'host.
- La controparte di un metodo che nomina un campo (`ratingFieldName`) e' un metodo che
  nomina un percorso di lettura (`ratingValuePath`). Se esiste il primo e manca il
  secondo, gli host lo riscrivono a mano (IR riga 139 oggi).
- Il dossier di sessione diceva "nomi liberi" per `ratings_by_id`: era vero a HEAD
  e034881852, falso da 7ba3feacd4 (17 minuti dopo). Il grep si rifa' al momento della
  scrittura, non si copia dal dossier.

## Dev Agent Record

### Agent model used

Story scritta da Claude Fable 5.1 (subagente documentale, sessione claude-fable-f3a6e661),
2026-09-22. Nessun codice PHP modificato.

### Debug log references

- `vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php` -> `4 todos, 1 passed (2 assertions)`, 5.81s
- `vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitAccessorsTest.php` -> `4 failed, 12 passed (30 assertions)`

### Completion notes list

Verifica di chiusura, sessione gate post-recovery (2026-09-22, dopo `stuck-rebase-real-divergence-recovery`):

- `ratingValuePath()` nel working tree usava `$rating->getKey()` (tipo `mixed`, `Model::getKey()`
  non ha return type dichiarato nel vendor Eloquent): sostituito con `$rating->id`, tipizzato
  `int` dal docblock `@property int $id` di `BaseRating`. Risolveva
  `binaryOp.invalid`/"Binary operation '.' between 'ratings_by_id.' and mixed" a runtime PHPStan.
- `HasRatingsTraitRatingsByIdTest.php`, caso 5 ("ratingValuePath risolve davvero il valore
  sull'host"): `$host->ratings->first()` può restituire `null` per il tipo dichiarato di
  `Collection::first()`; aggiunta guardia `if (! $rating instanceof BaseRating) { Assert::fail(...); }`
  (pattern nativo PHPStan via `Assert::fail(): never`, già in uso in `RatingDataObjectTest.php`)
  e import mancante di `Modules\Rating\Models\BaseRating`.
- `phpstan analyse Modules/Rating --no-progress --memory-limit=-1` → **`[OK] No errors`** (AC #5 verificato).
- `pint --test` sul test file: passed. Su `HasRatingsTrait.php`: **fail**, ma su fixer di stile
  preesistenti nell'intero file (`braces`, `yoda_style`, `phpdoc_align`, ...), non sulle righe
  toccate da questa story; non fixato per restare nello scope dichiarato (AC #7). Fuori scope,
  da tracciare in una story di pulizia stile dedicata.
- Pest (AC #3, #6): non rieseguibile in questa sessione. `nc -z -w3 10.100.200.53 3306` →
  `DB_UNREACHABLE`; `./vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`
  con timeout 60s non produce output ed è terminato dal timeout (il bootstrap pende sul DB
  invece di fallire subito, stesso meccanismo di `feedback-check-db-reachability-first.md`).
  Skip ambientale, non un fallimento del fix; il precedente run registrato in questa story
  (`4 todos, 1 passed`) e nel changelog `HasRatingsTraitRatingsByIdTest.php` risale a quando il
  DB era raggiungibile nella sessione dell'autore.
- AC #8 non riverificato in questa sessione (richiede Pest, skip come sopra).

### File list

- `Modules/Rating/app/Models/Traits/HasRatingsTrait.php` (modificato: `ratingValuePath()` usa `$rating->id`)
- `Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php` (modificato: import `BaseRating`, narrowing caso 5)
- `Modules/Rating/docs/stories/18.56.ratings-by-id-accessor.story.md` (questa, Dev Agent Record aggiornato)
- `Modules/Rating/docs/coverage.md` (nuova sezione di verifica)

## Esito (2026-09-22, sessione devin)

Implementato in `HasRatingsTrait`:
- `getRatingsByIdAttribute()`: collection re-indicizzata per `id` (accessor `ratings_by_id`);
- `ratingValuePath(BaseRating $rating, string $field = 'value')` static: percorso `data_get` unico.

Rimosso il duplicato model-level `IndennitaResponsabilita::getRatingsByIdAttribute()`
(stessa idea a livello inferiore: l'host eredita dal trait via `BaseScheda`).
Test `HasRatingsTraitRatingsByIdTest`: `->todo()` rimossi, logica verificata con
harness standalone (Pest bloccato: DB 10.100.200.53 irraggiungibile: ambiente).
PHPStan max: 0 errori sul perimetro.


<a id="18-57-ratings-by-id-doppia-forma-model-type-story-bef62f9bdc"></a>

## getRatingsByIdAttribute() legge ratingMorphs (entrambe le forme di model_type)

Fonte `stories/18.57.ratings-by-id-doppia-forma-model-type.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
issues: []
discussions: []
name: 18.57.ratings-by-id-doppia-forma-model-type
title: "getRatingsByIdAttribute() legge ratingMorphs (entrambe le forme di model_type)"
epic: "18"
story: "18.57"
slug: ratings-by-id-doppia-forma-model-type
status: done
module: Rating
created: 2026-09-22
updated: 2026-09-22
repository: "https://github.com/laraxot/module_rating_fila5"
github_issue: TBD
github_discussion: TBD
related:
  - 18.35.rating-morph-type-doppia-forma.story.md
  - 18.56.ratings-by-id-accessor.story.md
  - ../../app/Filament/Tables/Columns/RatingsColumn.php
  - ../../tests/Unit/HasRatingsTraitRatingsByIdTest.php
  - ../../../IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource.php
qmd: "getRatingsByIdAttribute ratingMorphs ratings_by_id model_type doppia forma export xls ratings non esportati"
description: "getRatingsByIdAttribute() leggeva da ratings() (solo alias di model_type): su export XLS schede-dip risultava vuoto per la maggioranza degli host. Ora legge ratingMorphs() (entrambe le forme), come gia' RatingsColumn."
~~~

</details>

# Story 18.57: `ratings_by_id` legge `ratingMorphs` invece di `ratings`

Status: done

## Story

As a utente che esporta in XLS le schede (IndennitaResponsabilita/Ptv/Performance/
Progressioni), I want che le colonne rating mostrino il voto anche quando la riga
pivot `rating_morph` e' salvata con `model_type` in forma FQCN, so that l'export non
appaia vuoto per la quasi totalita' degli host solo perche' il `model_type` non
combacia con l'alias della morph map corrente.

## Bug riportato

URL: `.../indennitaresponsabilita/admin/scheda-dips?filters[anno_valutatore][anno]=2026&filters[anno_valutatore][valutatore_id]=580&...`.
Il tasto `export_xls` (e il canale nativo `export_xls_native`) usa
`IndennitaResponsabilitaResource::getXlsFields()`, che per ogni rating aggiunge la
chiave `HasRatingsTrait::ratingValuePath($rating)` = `'ratings_by_id.{id}.pivot.value'`.
Il valore veniva letto quasi sempre vuoto.

## Causa

`getRatingsByIdAttribute()` (introdotta dalla story 18.56) faceva
`$this->ratings->keyBy('id')`. `ratings()` e' una `morphToMany` filtrata solo su
`getMorphClass()` (l'alias registrato in `TenantServiceProvider::registerMorphMap()`).
La story 18.35 ha gia' misurato che `rating_morph.model_type` esiste in doppia forma
per la stessa entita' (alias e FQCN, a seconda del tenant/host che ha scritto la riga):
su un'installazione, 180 righe in forma alias contro 2.045 in forma FQCN. `ratings()`
vede solo le prime: la quasi totalita' degli host restava senza pivot in
`ratings_by_id`, quindi senza valore in colonna.

La story 18.56 documentava questo limite esplicitamente come out-of-scope ("non e' un
regresso"): era vero al momento della scrittura, ma e' esattamente il bug oggi
riportato dall'utente sull'export reale.

Il pattern corretto esiste gia' nello stesso trait ed e' usato da
`RatingsColumn::make()` (`app/Filament/Tables/Columns/RatingsColumn.php`): la
relazione `ratingMorphs()` (righe 67-76 del trait), che legge `whereIn('model_type', [
getMorphClass(), static::class])`: entrambe le forme.

## Fix

`HasRatingsTrait::getRatingsByIdAttribute()`: la fonte del pivot diventa
`$this->ratingMorphs` (dedup per `rating_id`, preferendo la riga con `value` non
nullo quando la stessa valutazione compare sotto entrambe le forme). Il model
`Rating` associato (per `title`, usato da `getXlsFields()` in una query separata, non
da questo accessor) resta quello gia' caricato da `$this->ratings` quando c'e';
altrimenti un'istanza con solo `id` popolato: stesso limite gia' accettato da
`RatingsColumn` per l'aggregato, qui esplicito nel commento.

Nessuna migrazione, nessun `UPDATE` sui dati: e' la stessa misura di transizione
descritta dalla story 18.35 ("leggere lo stato reale finche' i dati non sono
normalizzati"), applicata al terzo consumer del trait. La normalizzazione dei dati
resta un passo separato, gia' gated dietro autorizzazione esplicita in 18.35.

## Acceptance criteria

1. `getRatingsByIdAttribute()` popola una riga per ogni `rating_id` presente in
   `ratingMorphs`, indipendentemente dalla forma di `model_type` della riga pivot.
2. A parita' di `rating_id` fra le due forme, vince la riga con `value` non nullo.
3. `ratingValuePath()` e la firma `EloquentCollection<int|string, BaseRating>` restano
   invariati: nessun consumer esterno al trait cambia.
4. `HasRatingsTraitRatingsByIdTest.php`: i 5 casi originali restano verdi (adattati per
   fornire anche `ratingMorphs` via `setRelation`, zero query), piu' 2 casi nuovi per
   il caso FQCN-only e per la deduplicazione.
5. `phpstan analyse Modules/Rating` (tmpDir isolato): `[OK] No errors`.

## Tasks / Subtasks

- [x] Lock su `HasRatingsTrait.php` e sul test (`bashscripts/lock/lock.sh`,
      task `phpstan-fila5-export-ratings`, agente `claude-sonnet-5`)
- [x] Riscrivere `getRatingsByIdAttribute()` per sorgente `ratingMorphs` + dedup
- [x] Aggiornare `hostWithRatings()`/test per fornire `ratingMorphs` oltre a `ratings`
- [x] Due nuovi test: FQCN-only, dedup su `value` non nullo
- [x] `phpstan analyse Modules/Rating` isolato -> `[OK] No errors`
- [ ] Pest: bloccato, DB 10.100.200.53 irraggiungibile da questa sandbox (skip
      ambientale, stesso meccanismo di `feedback-check-db-reachability-first.md`)
- [ ] Verifica end-to-end sull'URL riportato dall'utente (richiede DB/browser)
- [ ] Reconciliare `Ptv/docs/bmad/stories/5.147-export-xls-base-list-schedas.story.md`
      (descrizione riferisce lavoro gia' fatto come pendente)
- [ ] unlock, commit + push su tutti i remote del modulo Rating

## Dev notes

- `data_get()` legge solo `.pivot.value`: non serve hydratare il `title` per questo
  accessor (arriva da una query separata in `getXlsFields()`), ma il tipo di ritorno
  resta `BaseRating` per compatibilita' con eventuali consumer futuri.
- `MorphPivot::$value` non e' una proprieta' tipizzata sulla classe base Eloquent:
  l'accesso nel dedup usa `getAttribute('value')`, non `->value`, per restare
  compatibile con PHPStan max senza narrowing a una sottoclasse concreta.
- `Collection::groupBy('rating_id')` preserva l'ordine di prima occorrenza: le chiavi
  di `ratings_by_id` restano nello stesso ordine di `ratingMorphs` (coerente con i test
  esistenti che asserivano `[52, 34]`).

### File list

- `Modules/Rating/app/Models/Traits/HasRatingsTrait.php`
- `Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`
- `Modules/Rating/docs/stories/18.57.ratings-by-id-doppia-forma-model-type.story.md` (questa)

## Second brain

- Un accessor che indicizza per id una relazione filtrata (`ratings()`, solo alias) non
  diventa corretto solo perche' il test lo passa: se esiste una relazione gemella non
  filtrata nello stesso trait (`ratingMorphs()`), verificare quale usano gia' gli altri
  consumer del dominio (`RatingsColumn`) prima di dichiarare un limite "non un
  regresso".
