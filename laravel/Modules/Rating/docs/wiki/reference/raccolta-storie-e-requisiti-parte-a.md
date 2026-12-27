---
title: "Rating · Storie e requisiti parte a"
type: reference
qmd: "Rating Storie e requisiti parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Spec implementazione: Select+Textarea value/note (HasRatingsTrait)](#rating-select-altro-implementation-spec-5700e893c2) · `bmad/architecture/rating-select-altro-implementation-spec.md`
- [Architecture: Select + Textarea (value/note) con altro](#rating-select-altro-note-bbde84c7e6) · `bmad/architecture/rating-select-altro-note.md`
- [rating table component](#rating-table-component-a0e8abc869) · `bmad/architecture/rating-table-component.md`
- [Dove mettere le colonne XLS dei rating (catalogo)](#rating-xls-fields-reusable-14640f844f) · `bmad/architecture/rating-xls-fields-reusable.md`
- [RatingData::getXlsFields($where): resolve subclass dal backtrace statico](#ratingdata-getxlsfields-caller-resolve-4325530d17) · `bmad/architecture/ratingdata-getxlsfields-caller-resolve.md`
- [Architectural Rules & Guidelines](#architecture-rules-1e5177acb6) · `bmad/architecture-rules.md`
- [Rating: Architettura BMAD](#architecture-93fb08bfac) · `bmad/architecture.md`
- [Bad Practices – Rating](#bad-practices-cccda5db8e) · `bmad/bad-practices.md`
- [Bad Practices – Rating](#bad-practices-fe448e5217) · `bmad/bad_practices.md`
- [Best practices: Rating](#best-practices-94fb702775) · `bmad/best-practices.md`
- [Best Practices – Rating](#best-practices-99b1343453) · `bmad/best_practices.md`
- [Asset binari](#binary-assets-794e2fab21) · `bmad/binary-assets.md`
- [Rating: BMAD dossier](#bmad-dossier-155dd63c2b) · `bmad/bmad-dossier.md`
- [BMAD Planning: Rating](#bmad-planning-355dbd317e) · `bmad/bmad-planning.md`
- [Rating: brainstorming BMAD](#module-opportunities-7f8b1a9f86) · `bmad/brainstorming/module-opportunities.md`
- [rating data export methods](#rating-data-export-methods-c8ef44945e) · `bmad/brainstorming/rating-data-export-methods.md`
- [rating export fields reusable](#rating-export-fields-reusable-e0c995901c) · `bmad/brainstorming/rating-export-fields-reusable.md`
- [Brainstorming: Select + Textarea sempre; note required su altro](#rating-select-altro-note-obbligatoria-8ce4cc423c) · `bmad/brainstorming/rating-select-altro-note-obbligatoria.md`
- [rating table component](#rating-table-component-75cb1b2250) · `bmad/brainstorming/rating-table-component.md`
- [Brainstorm: home di ratingXlsFields vs RatingData](#rating-xls-fields-home-51f308949b) · `bmad/brainstorming/rating-xls-fields-home.md`
- [Rating: Brainstorming BMAD (indice e decisioni)](#brainstorming-7630b6d385) · `bmad/brainstorming.md`
- [SupportedLocale label mancante + hardcoded table name errato in test](#bugfix-supported-locale-translation-and-morph-table-name-83ee9fc3bf) · `bmad/bugfix-supported-locale-translation-and-morph-table-name.md`
- [Case Sensitivity Rules - Rating Module](#case-sensitivity-rules-f98cec760b) · `bmad/case-sensitivity-rules.md`
- [changelog](#changelog-a1b5d53936) · `bmad/changelog.md`
- [Code Quality Analysis - Rating Module](#code-quality-analysis-10164f8fcd) · `bmad/code-quality-analysis.md`
- [Code Quality Improvement Report: Rating](#code-quality-improvement-report-036ff6e1a1) · `bmad/code-quality-improvement-report.md`
- [Code quality: modulo Rating](#code-quality-report-fbaf6b29bf) · `bmad/code-quality-report.md`
- [Code redundancy audit: Rating](#code-redundancy-audit-72df0b3978) · `bmad/code-redundancy-audit.md`
- [codex error fix](#codex-error-fix-c8bce0ce87) · `bmad/codex-error-fix.md`
- [BMAD completion pack: Rating](#completion-dc474e88b9) · `bmad/completion.md`
- [Rating: mai Filament\*, sempre XotBase*](#xotbase-never-extend-filament-f5131ef2d0) · `bmad/concepts/xotbase-never-extend-filament.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-a123c350e9) · `bmad/confidence-guidelines.md`
- [Massimizzare il livello di confidenza](#confidence-guidelines-4497dee6f0) · `bmad/confidence_guidelines.md`
- [Rating Module Configuration](#configuration-5de88dbddc) · `bmad/configuration.md`
- [Conflict Resolution: Module Rating](#conflict-resolution-22462f9d38) · `bmad/conflict-resolution.md`

<a id="rating-select-altro-implementation-spec-5700e893c2"></a>

## Spec implementazione: Select+Textarea value/note (HasRatingsTrait)

Fonte `bmad/architecture/rating-select-altro-implementation-spec.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Spec implementazione: Select+Textarea value/note (HasRatingsTrait)"
type: architecture
module: Rating
status: ready-for-dev
phase: documentation-only
updated: 2026-09-16
qmd: "implementation spec HasRatingsTrait selectIsOther OTHER_OPTION_KEY empty note"
related:
  - rating-select-altro-note.md
  - ../stories/5.99-select-altro-note-obbligatoria.story.md
  - ../stories/5.141-has-rating-values-filter-note.story.md
  - ../../stories/rating-altro-option-conditional-textarea-design.story.md
~~~

</details>

# Spec implementazione: codice che si vuole scrivere

> **Docs-only.** Canon: option «altro» = `''`; placeholder = `null`; `selectIsOther === ''` only.
> **Non** `ALTRO_KEY='altro'` (superseded). SSoT: [rating-select-altro-note.md](raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-note-bbde84c7e6).

## GitHub

| | URL |
|--|-----|
| Design | https://github.com/laraxot/module_rating_fila5/issues/57 |
| Impl | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Discussion | https://github.com/laraxot/module_rating_fila5/discussions/59 |
| D-8 | https://github.com/laraxot/module_rating_fila5/issues/60 |
| IR | https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36 |

## As-is

`buildRatingComponent` (~343–373): con figli → solo `Select` (id figli). Nessuna Textarea, nessuna option «altro».

IR Compila: fill solo `pivot.value`; save `is_numeric ? value : 0` (altro/blank → **0**).

## To-be: helpers

```php
private const string OTHER_OPTION_KEY = '';

/** Solo option '' = altro. null = non scelto. Mai blank(). */
private static function selectIsOther(Get $get, string $selectField): bool
{
    return $get($selectField) === self::OTHER_OPTION_KEY;
}

public static function ratingFieldName(BaseRating $rating, string $pivotColumn = 'value'): string
{
    return 'ratings.'.$rating->id.'.pivot.'.$pivotColumn;
}
```

## To-be: `buildRatingComponent` (ramo figli)

```php
$options[self::OTHER_OPTION_KEY] = trans('rating::fields.altro');

$select = Select::make($field)
    ->options($options)
    ->live()
    ->nullable()
    ->placeholder(trans('rating::fields.scegli')) // stato null
    ->rules((string) ($rating->rule->value ?? ''))
    ->afterStateUpdated($afterStateUpdated);

$note = Textarea::make(self::ratingFieldName($rating, 'note'))
    ->rows(3)
    ->required(static fn (Get $get): bool => self::selectIsOther($get, $field));

// UI: Fieldset: https://filamentphp.com/docs/5.x/schemas/layouts#fieldset-component
// Host: decorateRatingField → label($label). Trait non setta label (D-1).
return Fieldset::make()
    ->columnSpan(2)
    ->schema([$select, $note]);
```

Coda `rules|nullable|live` sul **Select**, non sul Fieldset. Senza figli / readonly invariati.

## To-be: IR fill/save

```php
// fill: remap UI: null+note → ''
foreach ($record->ratings as $ratingRow) {
    $id = (string) $ratingRow->id;
    $value = $ratingRow->pivot->value;
    $note = $ratingRow->pivot->note;
    if ($value === null && filled($note)) {
        $value = ''; // OTHER_OPTION_KEY
    }
    $data['ratings'][$id]['pivot']['value'] = $value;
    $data['ratings'][$id]['pivot']['note'] = $note;
}

// save: ''/null → null; mai cast a 0
foreach ($ratingsData as $id => $rating) {
    $pivot = (array) ($rating['pivot'] ?? []);
    $value = $pivot['value'] ?? null;
    $pivot['value'] = ($value === '' || $value === null)
        ? null
        : (is_numeric($value) ? $value : null);
    $record->ratings()->updateExistingPivot($id, $pivot);
}
```

Preferenza KISS: remap in host fill **oppure** helper Rating `normalizePivotValueForForm` se nascano altri host.

## Pest (prima del trait)

1. adds empty-key altro option when children
2. returns Group with Select + Textarea
3. does not require note when child id selected
4. does not require note when select is null (placeholder): **regressione blank()**
5. requires note when select is `''`
6. TextInput path unchanged without children
7. ratingFieldName accepts `note`
8. IR smoke: fill remap; save note; save `''`→null not 0

## Checklist file

| File | Azione |
|------|--------|
| `HasRatingsTrait.php` | Group + helpers |
| `lang/*/…` | `fields.altro` (+ scegli se serve) |
| Pest unit | lista sopra |
| `CompilaIndennitaResponsabilita.php` | fill/save |
| `HasRatingValuesFilter.php` | dopo #58 → story 5.141 / #60 |

## Rischi

| ID | Mitigazione |
|----|-------------|
| D-8 filtro | [#60](https://github.com/laraxot/module_rating_fila5/issues/60) + [5.141](raccolta-storie-e-requisiti-parte-e.md#5-141-has-rating-values-filter-note-story-62bec287b0) |
| Blank vs altro | `selectIsOther` + Pest #4 |
| IR cast 0 | story 5.140 / IR#36 |


<a id="rating-select-altro-note-bbde84c7e6"></a>

## Architecture: Select + Textarea (value/note) con altro

Fonte `bmad/architecture/rating-select-altro-note.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Architecture: Select + Textarea (value/note) con altro"
type: architecture
module: Rating
status: decided
updated: 2026-09-16
qmd: "architecture HasRatingsTrait select textarea value note altro empty selectIsOther null"
related:
  - ../brainstorming/rating-select-altro-note-obbligatoria.md
  - ../epics/rating-select-altro.md
  - ../stories/5.99-select-altro-note-obbligatoria.story.md
  - rating-select-altro-implementation-spec.md
  - ../../stories/rating-altro-option-conditional-textarea-design.story.md
  - ../stories/5.141-has-rating-values-filter-note.story.md
~~~

</details>

# Architecture: Select + Textarea su rating con figli

## Contratto di business (canon utente)

Fonte primaria verificabile: [`../../prompts/01.md`](raccolta-strumenti.md#01-02b0eb4941) -
*«chiave "" o null»*; raffinato: **option `'other'` ≠ placeholder `null`**.

Quando un criterio (`rating`) **ha figli**:

1. Schema: **sempre** `Select` + `Textarea` (`Fieldset`, `columnSpan(2)`).
2. Select → `rating_morph.value`.
3. Textarea → `rating_morph.note`.
4. Textarea **required** solo se Select = option «altro» (`=== 'other'` via `selectIsOther`).
5. «altro» **non è un figlio**; lo aggiunge il trait.
6. Chiave option = **`'other'`** (`OTHER_OPTION_KEY`, stringa non vuota: NON `''`). Placeholder Select →
   stato **`null`**. Label option =
   `trans('rating::fields.altro')` (non `->label()` sul componente).

> **Anti-drift:** agenti paralleli hanno rivendicato «utente ha confermato `ALTRO_KEY='altro'`».
> Quella rivendicazione è **circolare** (si citano a vicenda) e **contraddetta** dal prompt
> scritto + commenti GH #57/#58 più recenti (`selectIsOther`, null ≠ altro).
> `ALTRO_KEY='altro'` + dehydrate stringa = **D-7 superseded** (resta).
> Anche la sentinella `''` è **superseded** (2026-09-16): `blank('')` è true
> (select.js `OptionStateCast` → `null`) quindi `selectIsOther('')` non scatta mai a runtime;
> fix: sentinella non-blank `'other'` (`OTHER_OPTION_KEY`).

## Perché `'other'` (non `''`) + placeholder `null`

| | Option `'other'` + placeholder null | Sentinella `''` (vecchia) |
|--|--------------------------------------|---------------------------|
| Persistenza `value` | `'other'` → `null` in DB + nota obbligatoria; placeholder null → `null` | `blank('')` true → `''` arriva a server come `null` via Livewire (`OptionStateCast`), senza sentinella testuale |
| «Non scelto» vs «altro» | Distinti: `null` vs `'other'` + `selectIsOther === 'other'` only | Collassati: `''` → `null`, `selectIsOther` non scatta MAI |
| Collisione figli | Chiavi reali = id interi → nessuna collisione con `'other'` | Id interi → nessuna collisione, ma permane il bug runtime |
| Rischio `blank()` | Assente: `'other'` è non-blank, resta distinguibile | Fatale: `blank('')` true |

**Decisione:** `required` note = `Get(select) === 'other'`: **mai** `blank()`.

## UI

```text
rating con children
  → Fieldset(columnSpan(2), markAsRequired)   // setUp: columns(2)
       Select(options = figli + 'other' => trans('rating::fields.altro'),
              placeholder → null, ->required(), no ->nullable(), ->live(),
              ->rules([Rule::in(keys stringati)]),  // MAI RuleEnum numeric
              ->afterStateUpdated(...))
       Textarea(note) sempre visibile
         ->required(fn(Get $get) => selectIsOther($get($select)))  // Component!
```

Senza figli: `TextInput` numerico (+ RuleEnum). Readonly: `TextEntry`.

> **5.152:** RuleEnum `numeric|…` sul Select con figli faceva fallire `'other'` prima
> della note required. Test deboli (`instanceof Closure`) non lo catturavano.
>
> **5.156:** `$get($field, isAbsolute: true)` toglieva `data.` del form Compila → note
> mai required. Fix: `$get($select)` sul Component Select.

## Nomi campo

```php
ratingFieldName($rating)           // …pivot.value
ratingFieldName($rating, 'note')   // …pivot.note
```

## Persistenza

| Select | `value` (DB) | `note` |
|--------|--------------|--------|
| id figlio | id | opzionale |
| «altro» (`'other'`) | `null` | **obbligatoria** |
| non scelto (`null`) | `null` | non required |

Hydrate: `value===null` + `note` filled → Select state **`'other'`**.
Sync: `''`/`null`/non-numerico → pivot `value` = `null`, mai `0`.

## Consumer IR / D-8

- IR fill/save: story [5.140](../../../IndennitaResponsabilita/docs/bmad/stories/5.140-compila-altro-note-smoke.story.md) · IR#36
- Filtro «valutata»: [#60](https://github.com/laraxot/module_rating_fila5/issues/60) · story [5.141](raccolta-storie-e-requisiti-parte-e.md#5-141-has-rating-values-filter-note-story-62bec287b0)

## Spec codice

[rating-select-altro-implementation-spec.md](raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-implementation-spec-5700e893c2)


<a id="rating-table-component-a0e8abc869"></a>

## rating table component

Fonte `bmad/architecture/rating-table-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating table component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating table component"
issues: []
discussions: []
status: draft
~~~

</details>

# Componente Blade riutilizzabile per tabella rating

## Scopo
Fornire un componente Blade `<x-rating-table>` riutilizzabile nel modulo Rating per visualizzare le righe di rating associate a un modello host (tramite relazione `ratings`), con supporto per:
- Visualizzazione del testo formattato (`getTxtHtml()`)
- Valore in grassetto (`getValueHtml()`)
- Nota aggregata con `rowspan` sull'ultima riga (`getNoteHtml()`)

## Architettura
Il componente risiede in `resources/views/components/rating-table.blade.php` e segue le convenzioni Laravel Blade components.

### Input (props)
| Prop | Tipo | Default | Descrizione |
|------|------|---------|-------------|
| `$row` | `Illuminate\Database\Eloquent\Model` (deve avere relazione `ratings`) | **obbligatorio** | Istanza del modello host (es. `Scheda`, `IndennitaResponsabilita`) |
| `$showNote` | `boolean` | `true` | Mostra la quarta colonna con la nota aggregata |
| `$rowspan` | `boolean` | `true` | Abilita il `rowspan` sulla nota per l'ultima iterazione |
| `$alignValue` | `string` (`'left'\|'center'\|'right'`) | `'right'` | Allineamento orizzontale della colonna valore |

### Template Blade
```blade
{{-- Componente blade riutilizzabile per tabella rating. --}}
{{-- Usage: <x-rating-table :row="$row" /> --}}
{{-- Opzioni: --}}
{{--   $showNote  => true,  --}}
{{--   $rowspan    => true, --}}
{{--   $alignValue => 'right' --}}

@php
    $showNote = $showNote ?? true;
    $rowspan  = $rowspan ?? true;
    $alignValue = $alignValue ?? 'right';
    $note = '';
@endphp

<table class="rating-table">
    <colgroup>
        <col style="width: 55%">
        <col style="width: 15%">
        <col style="width: 15%">
        @if($showNote)
            <col style="width: 15%">
        @endif
    </colgroup>
    @foreach($row->ratings as $rating)
        <tr>
            <td>{!! $rating->getTxtHtml() !!}</td>
            <td align="{{ $alignValue }}">
                <b>{!! $rating->getValueHtml() !!}</b>
            </td>
            @php
                $note .= $rating->getNoteHtml() ?? '';
            @endphp
            @if($showNote && $loop->last)
                <td align="{{ $alignValue }}" rowspan="{{ $loop->count }}" style="vertical-align: middle; text-align: center;">
                    <span>{!! $note !!}</span>
                </td>
            @endif
        </tr>
    @endforeach
</table>
```

### Assunzioni
- Il modello passato come `$row` deve avere una relazione pubblica `ratings()` che restituisce un `Illuminate\Database\Eloquent\Relations\MorphToMany` o `BelongsToMany` verso `Modules\Rating\Models\BaseRating`.
- I metodi `getTxtHtml()`, `getValueHtml()`, `getNoteHtml()` esistono su `BaseRating` (o sulle sue sottoclassi STI) e restituiscono stringhe sicure per output HTML grezzo (`{!! !!}`).

### Dipendenze
- Nessuna dipendenza esterna oltre a Laravel Blade e al modello Rating.
- Il componente non esegue query aggiuntive; si aspetta che la collezione `$row->ratings` sia già caricata (eager loaded) per evitare N+1.

### Testing
- Unit test sul componente Blade non sono richiesti in quanto presenta minima logica di presentazione; la correttezza è verificata tramite:
  - Test sui metodi `BaseRating::getTxtHtml()`, `getValueHtml()`, `getNoteHtml()` (esistenti nel modulo Rating).
  - Integrazione tramite test Pest sulle viste che usano il componente (es. esportazioni XLS, viste scheda).

### Sicurezza
- L'output usa `{!! !!}` poiché i metodi del modello restituiscono già stringhe HTML-safe (per `getTxtHtml()`) o valori escapati (per `getValueHtml()` quando necessario).
- `getNoteHtml()` restituisce una stringa che può contenere HTML semplice (es. `<br>`); è responsabilità del chiamante assicurarsi che il contenuto sia safe. Nel contesto attuale del modulo Rating, la nota è testo semplice o markup minimale già validato.

## Note di implementazione
- Il componente è stato introdotto per evitare duplicazione di Blade logic nelle viste di esportazione e nelle schede dettaglio.
- È progettato per essere usato sia in contesti di esportazione (XLSX tramite Blade) sia in viste HTML standard.
- La classe CSS `rating-table` è lasciata vuota intenzionalmente; lo stile può essere aggiunto globale tramite `app.css` o tramite variabili CSS se necessario.


<a id="rating-xls-fields-reusable-14640f844f"></a>

## Dove mettere le colonne XLS dei rating (catalogo)

Fonte `bmad/architecture/rating-xls-fields-reusable.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Dove mettere le colonne XLS dei rating (catalogo)"
type: architecture
module: Rating
status: superseded
created: 2026-09-23
updated: 2026-09-23
qmd: "getXlsFields ratingXlsFields withExtraAttributes RatingData HasRatingsTrait getClassName reusable export"
related:
  - ./rating-entity-helpers-home-in-ratingdata.md
  - ./ratingdata-getxlsfields-caller-resolve.md
  - ../stories/5.237-ratingdata-export-ssot-architecture-reconcile.story.md
  - ../stories/18.60-rating-xls-fields-catalog.story.md
  - ../stories/18.58-xls-export-value-selected-child.story.md
  - ../stories/5.149-compila-vs-trait-reusable-boundary.story.md
  - ../stories/rating-query-with-extra-attributes-scope.story.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.182-delegate-rating-xls-fields.story.md
  - ../../../app/Datas/RatingData.php
  - ../../../app/Models/Traits/HasRatingsTrait.php
~~~

</details>

> **Superseded (2026-09-23)**: le opzioni qui scelte (catalogo in
> `HasRatingsTrait`, «non RatingData») sono state ribaltate dal refactor:
> il catalogo e le helper (label/path/fieldName) vivono in `RatingData`
> (`getXlsFields(array $where, string $ratingClass)` con `$ratingClass`
> required). Canon unica: `rating-entity-helpers-home-in-ratingdata.md`
> (reconcile 5.237, revert 5.234). Questo file resta come storico del debate.

# Architettura: catalogo colonne XLS dai rating

## Perché (business)

L’export Excel delle schede IR deve aggiungere **una colonna per criterio**
(e `note` se ha figli). Oggi la logica vive in
`IndennitaResponsabilitaResource::getXlsFields()`: utile, ma **non è dominio
Filament Resource**: è “dato il filtro schemaless, mappa i rating a path→label”.
Lo stesso pezzo servirà a ogni modulo che esporta voti (IR oggi; altri STI
domani). Tenere il pezzo nel Resource = copia/incolla e drift (già successo con
path `pivot.value` vs `xls_export_value`).

## Stato osservato (2026-09-23)

| Fatto | Evidenza |
|-------|----------|
| Schemaless **già usato** in IR Resource | `Rating::withExtraAttributes(['anno'=>…,'type'=>…])` riga ~141 |
| Scope canonico | `BaseRating::scopeWithExtraAttributes` (Spatie package in lock) |
| Path/label riusabili già nel trait | `ratingXlsValuePath`, `formFieldLabel`, `ratingValuePath` |
| `syncRatingsWhere` già fa `Rating::getClassName()` + `withExtraAttributes` | `HasRatingsTrait` ~274–280 |
| `RatingData` è **già dual-purpose** (blocco UI + colonne migration) | docblock in `RatingData.php` |
| Story schemaless `ready-for-dev` **stale** | `rating-query-with-extra-attributes-scope.story.md`: AC già soddisfatti in codice |

## Perché non me ne ero accorto prima (autopsia)

1. **Pressione sul sintomo export** (colonne vuote / id pivot) → fix path in Resource,
   non estrazione catalogo.
2. **`getXlsFields` è contratto Resource** (XotBaseExporter) → bias “tutto resta nel Resource”.
3. **Confinamento 5.149** già diceva “generale vs particolare”, ma il catalogo XLS
   non era ancora nominato come pezzo piattaforma.
4. Schemaless: preferenza utente già in memoria/story, ma implementazione e story
   non erano allineate (story ancora open con codice già migrate).

## Opzioni (scoring)

Scala: **idoneità %** = quanto il posto rispetta DRY + KISS + religione Laraxot
(Action/trait, confini modulo, no debito nel DTO già sovraccarico).

### A: `HasRatingsTrait::ratingXlsFields(array $where, ?class-string $ratingClass = null): array`

| | |
|--|--|
| **Idoneità** | **62%** |
| **Punti di forza** | Stesso posto di `formFieldLabel` / `ratingXlsValuePath` / `syncRatingsWhere`; statico, chiamabile dal Resource; parallelismo mentale con sync; Pest già sul trait |
| **Punti deboli** | Trait pensato per *host* (scheda), qui è catalogo *Rating*; rischio di trait “god object” |
| **Dubbi** | `getClassName()` da call statico Resource **non** vede IR Rating → serve `$ratingClass` esplicito o default `Rating::getClassName()` |
| **Perplessità** | Nome `getXlsFields` sul trait **collide** col contratto Resource → meglio `ratingXlsFields` / `appendRatingXlsFields` |

### B: `RatingData::xlsFields(array $where, …)`

| | |
|--|--|
| **Idoneità** | **28%** |
| **Punti di forza** | Preferenza utente; già conosce `extra_attributes` in `updateColumns`; Data layer “puro” |
| **Punti deboli** | File già **due concetti** (blocco UI + migration) dichiarati nel docblock; terzo concetto = peggioramento debito esplicito; non è Spatie Data semantics (niente instance) |
| **Dubbi** | Rinominare/split `RatingBlockData` vs `RatingData` prima? Fuori scope export |
| **Perplessità** | Mettere query Eloquent in un Data object viola il “DTO sottile” |

### C: Spatie Queueable Action `BuildRatingXlsFieldsAction`

| | |
|--|--|
| **Idoneità** | **48%** |
| **Punti di forza** | Religione Actions-over-Services; testabile in isolamento; non ingrossa trait |
| **Punti deboli** | Un file in più per ~20 righe; i path helper restano sul trait → due hop |
| **Dubbi** | Overkill KISS se il solo consumer è IR oggi |
| **Perplessità** | Action vs static trait: quando c’è il 2° consumer Performance-style, Action scala meglio |

### D: Lasciare tutto nel Resource IR

| | |
|--|--|
| **Idoneità** | **12%** |
| **Punti di forza** | Zero move; già funziona |
| **Punti deboli** | Anti-DRY; ogni nuovo modulo copia; non usa `getClassName()` |
| **Dubbi** |: |
| **Perplessità** | Contradice 5.149 / 18.58 |

### E: `BaseRating::catalogXlsFields(array $where)` static sul modello

| | |
|--|--|
| **Idoneità** | **40%** |
| **Punti di forza** | Vive col modello interrogato; subclass IR Rating naturale |
| **Punti deboli** | Modello più grasso; meno allineato agli helper path già sul trait |

## Decisione proposta (raccomandazione)

**A con naming non collidente + parametro classe opzionale**, confidenza **~70%**:

```php
/**
 * @param  array<string, mixed>  $where  es. ['anno' => 2026, 'type' => 'dip']
 * @param  class-string<\Modules\Rating\Models\BaseRating>|null  $ratingClass
 * @return array<string, string>  path data_get => label
 */
public static function ratingXlsFields(array $where, ?string $ratingClass = null): array
```

Resource IR resta owner di:

- colonne **host** (matr, cognome, …)
- risoluzione `anno` / `type` dai `tableFilters`
- merge: `array_merge($base, HasRatingsTrait::ratingXlsFields($where, Rating::class))`

Query **solo** via `withExtraAttributes($where)` (mai `extra_attributes->` raw).

### Follow-up opzionale (se nasce 2° consumer non-IR)

Promuovere A → Action (opzione C) senza cambiare il contratto pubblico del trait
(wrapper thin).

## Cosa NON fare

- Non chiamare il metodo trait `getXlsFields` (shadow del contratto Resource/Xot).
- Non gonfiare `RatingData` finché non esiste lo split Block vs Entity (debito già documentato).
- Non hardcodare `Modules\IndennitaResponsabilita\Models\Rating` dentro Rating core
  senza parametro/getClassName.

## Gate

- Pest: unit sul nuovo static (mock/collection o SQLite no-DB se possibile)
- PHPStan Modules/Rating + IR
- Export IR invariante: stessi path/label di oggi


<a id="ratingdata-getxlsfields-caller-resolve-4325530d17"></a>

## RatingData::getXlsFields($where): resolve subclass dal backtrace statico

Fonte `bmad/architecture/ratingdata-getxlsfields-caller-resolve.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "RatingData::getXlsFields($where): resolve subclass dal backtrace statico"
type: architecture
module: Rating
status: superseded
created: 2026-09-23
updated: 2026-09-23
qmd: "RatingData getXlsFields resolveRatingClassFromCaller backtrace Filament Resources connection"
related:
  - ../stories/5.230-ratingdata-resolve-caller-static.story.md
  - ./form-field-label-and-xls-path-home.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md
  - ../../../../IndennitaResponsabilita/docs/prompts/04.md
~~~

</details>

> **Superseded (2026-09-23)**: vedi
> [`5.232`](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md).
> `$ratingClass` torna required, `resolveRatingClassFromCaller()` rimosso:
> il backtrace non porta il frame originale nella call chain asincrona
> (`XotBaseExporter::resolveColumns()` dopo deserializzazione job).

# Perché `...RatingData::getXlsFields($where)` senza FQCN

## Preferenza utente

```php
$where = ['anno' => $anno, 'type' => $type];
return [...$fields, ...RatingData::getXlsFields($where)];
```

## Perché non bastava `type` nel `$where` su Rating piattaforma

`Modules\IndennitaResponsabilita\Models\Rating` ha
`protected $connection = 'indennita_responsabilita'`. Il Rating del modulo Rating
usa il DB default. Stesso `type=dip` sulla connection sbagliata = export vuoto/errato.

## Perché `Rating::getClassName()` non bastava

Cerca solo frame con **`object`**. `Resource::getXlsFields` è statico → exception.
Debate: [explore getClassName](b9bef0aa-1779-42d6-a10b-848d114c1699).

## Soluzione

`RatingData::resolveRatingClassFromCaller()` legge anche `['class']` nei frame
sotto `Modules\*\Filament\` o `Models\`, costruisce `{ns}\Models\Rating`.

Override esplicito resta: `getXlsFields($where, $ratingClass)`.

## API Resource (allineata al prompt)

Solo `$where` + spread. Nessun `array_merge`, nessun `HasRatingsTrait` nel Resource.


<a id="architecture-rules-1e5177acb6"></a>

## Architectural Rules & Guidelines

Fonte `bmad/architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architectural Rules & Guidelines"
type: rule
tags: [architecture, rules, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "architecture rules"
related:
  - "./architecture.md"
status: superseded
superseded_by: ../architecture-rules.md
~~~

</details>

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


<a id="architecture-93fb08bfac"></a>

## Rating: Architettura BMAD

Fonte `bmad/architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
title: "Rating: Architettura BMAD"
type: architecture
scope: Rating
epic: 5.124-bmad-user-module-perfection-study
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: done
related:
  - stories/continuazione-domani.md
~~~

</details>

# Rating: Architettura

## Scopo
Valutazione rating e feedback.

## Componenti
- `Rating/Filament/`: interfacce Filament 5 (se applicabile)
- `Rating/Actions/`: azioni (Spatie Queueable se richiesto)
- `Rating/Models/`: estende XotBase (se applicabile)

## Qualità
- PHPStan: OK (0 errori)
- Conflicts: 0
- Lock: 0 attivi

## Milestones Domani
1. Verificare conformità con XotBase
2. Aggiornare `docs/bmad/stories/continuazione-domani.md` se chiuso
3. Indicare stato concluso in `docs/sprint-status.yaml`


<a id="bad-practices-cccda5db8e"></a>

## Bad Practices – Rating

Fonte `bmad/bad-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Bad Practices – Rating"
type: guide
tags: [bad, practices, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "BAD PRACTICES"
related:
  - "./BEST_PRACTICES.md"
status: superseded
superseded_by: ../bad-practices.md
~~~

</details>

# Bad Practices – Rating

## ❌ Calcolare la media in query N+1
Usa `withAvg()` Eloquent per aggregazioni efficienti.

## ❌ Usare float per star_rating
Genera problemi di UI e formattazione; usa interi 1-5.

## ❌ Consentire rating duplicati senza validazione
Implementa `unique:ratings,user_id,rateable_id`.


<a id="bad-practices-fe448e5217"></a>

## Bad Practices – Rating

Fonte `bmad/bad_practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Bad Practices – Rating"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "bad practices   rating rating"
status: superseded
superseded_by: ../bad-practices.md
~~~

</details>

# Bad Practices – Rating

## ❌ Calcolare la media in query N+1
Usa `withAvg()` Eloquent per aggregazioni efficienti.

## ❌ Usare float per star_rating
Genera problemi di UI e formattazione; usa interi 1-5.

## ❌ Consentire rating duplicati senza validazione
Implementa `unique:ratings,user_id,rateable_id`.


<a id="best-practices-94fb702775"></a>

## Best practices: Rating

Fonte `bmad/best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best practices: Rating"
type: guide
tags: [best-practices, rating]
created: 2026-07-14
updated: 2026-09-02
qmd: "best practices rating"
related:
  - "./false-friends.md"
status: superseded
superseded_by: ../best-practices.md
~~~

</details>

# Best practices: Rating

## Nota 2026-09-02

Questo file e `BEST_PRACTICES.md` (gemello con collisione di case, cancellato)
contenevano contenuti opposti e inconciliabili: uno rimandava a un canonical
`Themes/docs/shared-components/.gitkeep-Modules` che è un file placeholder
vuoto, l'altro descriveva classi (`RatingService`, `RatingStar`,
`AverageRating`) che **non esistono** in questo modulo (verificato con
`grep -rln "class RatingService\|class RatingStar\|class AverageRating" app`
- zero risultati). Nessuno dei due era utilizzabile: il primo puntava al
nulla, il secondo era inventato.

## Modelli reali del dominio (verificato)

`app/Models/`: `Rating`, `BaseRating`, `RatingMorph`, `BaseRatingMorph`,
`Like`, `AbstractRatingsHost`. Azioni sotto `app/Actions/HasRating/`.

Una guida best-practices accurata richiede di documentare questi, non le
classi immaginarie di prima: non scritta qui per non ripetere lo stesso
errore (contenuto plausibile ma non verificato riga per riga sul codice).


<a id="best-practices-99b1343453"></a>

## Best Practices – Rating

Fonte `bmad/best_practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practices – Rating"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "best practices   rating rating"
status: superseded
superseded_by: ../best_practices.md
~~~

</details>

# Best Practices – Rating

## Principi DRY/KISS
- **DRY**: Centralizza logica di scoring in `RatingService`. Usa attributi calcolati per azioni utente.
- **KISS**: Usa `star_rating` come integer 1-5, non float o stringhe.
- **Clean Code**: Segui il pattern `Builder` per recensioni complesse.

## Componenti
- Usa `RatingStar` per visualizzare icone vuote/piene.
- Usa `AverageRating` come campo calcolato (non memorizzato).

## Test
- Implementa test unitari per `RatingService::calculate()`.
- Copri casi limite come rating inversi.

## Documentazione
- Aggiorna `docs/index.md` con nuovi endpoint.
- Collega a moduli correlati come `Review` e `Auth`.


<a id="binary-assets-794e2fab21"></a>

## Asset binari

Fonte `bmad/binary-assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Asset binari"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "asset binari rating"
status: superseded
superseded_by: ../binary-assets.md
~~~

</details>

# Asset binari

Gli asset binari sono file normali del repository.

Regole:
- non aggiungere filtri o backend di storage esterno in `.gitattributes`;
- non committare file pointer al posto del contenuto reale;
- se un asset manca, recuperare il binario originale e committarlo direttamente;
- prima del push verificare che immagini, font, archivi e PDF siano contenuti reali.


<a id="bmad-dossier-155dd63c2b"></a>

## Rating: BMAD dossier

Fonte `bmad/bmad-dossier.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: BMAD dossier"
type: bmad-dossier
module: Rating
updated: 2026-10-07
tags: [bmad, rating, feedback]
qmd: "Rating module product brief PRD architecture UX security epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
status: draft
~~~

</details>

# Rating: BMAD dossier
## Product brief / PRD
Collect trustworthy polymorphic feedback after an eligible civic outcome.
## Architecture / UX / security
Rating supplies reusable contracts/aggregates; Fixcity decides eligibility and owner policy.
## Epics and stories
Eligibility; idempotent submission; aggregation/moderation.
## Gaps / release
Abuse limits, duplicate policy, privacy and resolved-ticket browser proof need closure.


<a id="bmad-planning-355dbd317e"></a>

## BMAD Planning: Rating

Fonte `bmad/bmad-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD Planning: Rating"
type: bmad-planning
status: active
module: Rating
track: quick-flow
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, planning, second-brain, filament-blueprint, rating]
qmd: "bmad planning rating scopo onde filament"
related:
  - ./bmad/bmad-dossier.md
  - ./bmad/brainstorming.md
  - ./bmad-brainstorming.md
  - ./bmad/filament-blueprint.md
~~~

</details>

# Obiettivo

Raccogliere feedback polimorfico affidabile dopo un esito civico eleggibile.

## Perché questo owner

- **Utenti:** cittadino post-chiusura, analyst PA
- **Track BMAD:** `quick-flow`
- **Religione:** Actions + Folio/Volt/Filament `XotBase*`; mai Controllers; docs solo in questo `docs/` (mai `bmad-output/`).

## Scope

### In
- contratti rating morph
- aggregate
- resource BO

### Out
- decidere eleggibilita (owner Fixcity)
- rating su pending

## Onde di delivery

| Wave | Deliverable | Owner |
|---|---|---|
| 1 | Contratto eleggibilita host | Rating + Fixcity |
| 2 | UI FO post-resolved | Rating + Sixteen |
| 3 | Aggregate/report BO | Rating |

## Filament blueprint

Resource/widget di competenza:

- RatingResource
- RatingMorphResource

Dettaglio contratto: [filament-blueprint.md](./bmad/filament-blueprint.md).

## Second brain

- Costituzione sintetica: questo file + brainstorming gemello.
- Decisioni durature -> `docs/bmad/decision-log.md` (o dossier topic se gia esiste).
- QMD: indicizzare titoli/qmd; ownership resta nel modulo/tema.

## Definition of Done (planning)

- [ ] Scope in/out condiviso e non contraddetto dal codice owner
- [ ] Onde senza dipendenze circolari cross-owner
- [ ] Blueprint Filament aggiornato (o esplicitamente N/A)
- [ ] Link bidirezionali ai dossier/topic gia esistenti
- [ ] Nessun artefatto in `bmad-output/`


<a id="module-opportunities-7f8b1a9f86"></a>

## Rating: brainstorming BMAD

Fonte `bmad/brainstorming/module-opportunities.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: brainstorming BMAD"
type: brainstorming
status: active
module: Rating
created: 2026-09-28
updated: 2026-09-28
qmd: "Rating brainstorming rischi opportunità domande aperte"
tags: [docs, rating, bmad]
~~~

</details>

# Rating: brainstorming

## Punto di partenza

Valutazioni e criteri di rating. L'inventario corrente misura 71 file applicativi e 39 file di test.

## Domande ad alto valore

- Quale problema utente risolve il modulo e quale comportamento è vincolante?
- Quali dati sono autorevoli e quali sono proiezioni o cache?
- Quali ruoli possono leggere, creare, modificare o approvare?
- Quale errore deve essere osservabile senza esporre dati sensibili?
- Quale parte è riusabile e quale è specifica del dominio PTVX?

## Ipotesi da validare

- Le Action sono il punto di orchestrazione del caso d'uso.
- Le Resource Filament sono adattatori, non il luogo della regola di business.
- I test esistenti sono evidenza parziale e vanno confrontati con i flussi esposti.

## Rischi

- Duplicazione tra moduli o tra Form/Table.
- Contratti impliciti nei modelli Eloquent.
- Drift tra documentazione, codice e story status.
- WIP concorrente e marker di merge che falsano i gate.

## Output atteso

Le risposte devono diventare story BMAD con acceptance criteria misurabili, riferimenti a file reali e gate di verifica.


<a id="rating-data-export-methods-c8ef44945e"></a>

## rating data export methods

Fonte `bmad/brainstorming/rating-data-export-methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating data export methods"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating data export methods"
issues: []
discussions: []
status: draft
~~~

</details>

# Brainstorming: spostamento formFieldLabel e ratingXlsValuePath in RatingData

## Contesto
Due metodi statici di `HasRatingsTrait` (`formFieldLabel` e `ratingXlsValuePath`) sono utilizzati in diversi punti (RatingData, CompilaIndennitaResponsabilita, DecoratesRatingFormFields, test). Sono utility su rating, non su relazioni. L'utente suggerisce di spostarli in `RatingData.php`.

## Analisi pro/contro (con percentuali)

### Pro spostamento (85%)
- **Coerenza semantica** (90%): i metodi operano su rating, non su relazioni. `RatingData` è il DTO di rating, quindi ha senso che contenga utility su rating.
- **Riduzione coupling** (80%): il trait `HasRatingsTrait` sarebbe meno pesante e più focalizzato sulle relazioni.
- **Centralizzazione** (75%): tutte le utility rating vivono in `RatingData` (insieme a `fromArray`, `updateColumns`, etc.).
- **Manutenibilità** (70%): un solo posto per modificare la logica di label/path.
- **Allineamento con richiesta utente** (100%): l'utente ha esplicitamente chiesto lo spostamento.

### Contro spostamento (15%)
- **Allagamento responsabilità DTO** (60%): `RatingData` è un DTO UI; aggiungere utility export potrebbe mescolare preoccupazioni. Tuttavia, già contiene `updateColumns` (schema), quindi è parzialmente giustificato.
- **Impatto refactor** (40%): bisogna aggiornare callers e test, ma è un cambio meccanico.
- **Perdita di coerenza con trait** (30%): se altri metodi del trait dipendono da questi, potrebbero rompersi. Ma i metodi sono statici e indipendenti.

### Dubbi (risolti)
- **Dubito che RatingData sia il posto giusto?** No, perché l'utente lo chiede esplicitamente e perché i metodi sono generici su rating (non legati a una relazione specifica).
- **Dubito che la rottura dei callers sia significativa?** No, è un cambio di namespace solo; il pattern è simile (static::method()).
- **Dubito che il test debba essere aggiornato?** Sì, il test deve chiamare `RatingData::formFieldLabel` invece del trait.

## Punti di forza
- **Forza (95%)**: elimina la duplicazione di utility tra trait e DTO (RatingData già chiama il trait).
- **Forza (85%)**: migliora la leggibilità: gli sviluppatori cercano utility rating in RatingData, non in un trait.
- **Forza (75%)**: facilita il testing: si può testare il metodo senza istanziare il trait.

## Punti deboli
- **Debolezza (30%)**: RatingData diventa più "grasso", ma è accettabile per il dominio rating.
- **Debolezza (20%)**: se in futuro altri moduli volessero usare questi metodi, dovranno importare RatingData (non grave).

## Decisione
Spostare entrambi i metodi in `RatingData.php` come metodi statici pubblici. Aggiornare tutti i callers e i test. Mantenere il trait `HasRatingsTrait` senza questi due metodi (o con alias di compatibilità? Meglio non avere alias per evitare confusione e duplicazione).

## Prossimi passi
- Creare architecture doc per il nuovo design.
- Creare story BMAD per il task.
- Implementare con lock, verifica PHPStan/Pest, aggiornare second brain.


<a id="rating-export-fields-reusable-e0c995901c"></a>

## rating export fields reusable

Fonte `bmad/brainstorming/rating-export-fields-reusable.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating export fields reusable"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating export fields reusable"
issues: []
discussions: []
status: draft
~~~

</details>

# Brainstorming: metodo riutilizzabile per getXlsFields dei rating

## Contesto
Il blocco `getXlsFields` in `IndennitaResponsabilitaResource.php` contiene logica per:
1. Recuperare anno e type dai dati
2. Risolvere il modello host tramite `static::getModel()` e `classToAlias()`
3. Query rating con `extra_attributes->anno` e `extra_attributes->type`
4. Filtrare solo criteri (parent_id null)
5. Eager load `children`
6. Per ogni rating:
   - Calcolare label tramite `HasRatingsTrait::formFieldLabel()`
   - Aggiungere colonna valore (`ratingXlsValuePath`)
   - Se il rating ha figli, aggiungere colonna nota (`ratingValuePath(..., 'note')`)
Questa logica è potenzialmente riutilizzabile da altri resource host (es. Ptv, Performance, Progressioni) che hanno bisogno di esportare rating collegati tramite `extra_attributes`.

## Domande chiave e analisi (con percentuali di fiducia)

### 1. Dove posizionare il metodo riutilizzabile?
- **Opzione A: HasRatingsTrait.php** (80%)
  - Pro: già contiene helper per rating (`ratingXlsValuePath`, `ratingValuePath`, `formFieldLabel`); logica strettamente legata al dominio rating
  - Contro: il trait è usato sui modelli host (es. IndennitaResponsabilita), non sui rating stessi; un metodo che restituisce array di campi per export potrebbe non appartenere al trait (violazione SRP leggera)
- **Opzione B: RatingData.php** (60% - preferita dall'utente)
  - Pro: già esiste come DTO per rating; potrebbe contenere metodi di utilità legati alla struttura dei rating
  - Contro: è principalmente un DTO per proprietà UI (title, description, ecc.); metodi di export non appartengono chiaramente a un DTO (coesione bassa)
- **Opzione C: Nuova classe servizio** (es. `RatingExportService`) (90%)
  - Pro: massima coesione, SRP rispettato, facile da testare e mockare
  - Contro: richiede creazione nuova file e iniezione di dipendenze (leggero sovraccarico)
- **Opzione D: Metodo statico su BaseRating o Rating** (70%)
  - Pro: vicino al dominio rating, già contiene metodi simili (`getXlsExportValueAttribute`)
  - Contro: BaseRating è astratto, potrebbe diventare troppo pesante con logica host-specifica

### 2. Quali parametri prendere?
- **Anno e type** (obbligatori): per filtrare i rating via `extra_attributes`
- **Modello host** (opzionale, dedotto da `static::getModel()` nel contesto del resource): per risolvere l'alias tipo
- **Array di where extra_attributes** (più generico): permette di passare qualsiasi filtro su extra_attributes (es. anno, type, altri campi custom)

### 3. Dubbi e punti deboli
- **Dubbio (30%)**: Se spostiamo la logica in un posto centrale, dobbiamo assicurarci che tutti i resource host chiamino il metodo nello stesso modo (rischio di inconsistenza se qualcuno continua a duplicare).
- **Dubbio (20%)**: Il metodo potrebbe diventare troppo generico e perdere ottimizzazioni specifiche del caso d'uso (es. join specifici, selezione di colonne).
- **Punto debole (10%)**: Se mettiamo il metodo in `RatingData.php` (DTO), futuri sviluppatori potrebbero confonderlo con le proprietà UI e aggiungere logica non pertinente.
- **Punto debole (15%)**: Se mettiamo il metodo in `HasRatingsTrait.php`, il trait potrebbe accumulare responsabilità non strettamente legate alle relazioni rating (violazione SRP).

### 4. Punti di forza
- **Forza (85%)**: Eliminare duplicazione di codice tra resource host (IR, Ptv, Performance, ecc.): attualmente la stessa logica appare in più luoghi.
- **Forza (75%)**: Centralizzare la logica di risoluzione dei rating tramite `extra_attributes` (anno, type, ecc.) rende più facile cambiare la struttura in futuro.
- **Forza (65%)**: Riusare helper esistenti del trait (`ratingXlsValuePath`, `ratingValuePath`, `formFieldLabel`) garantisce coerenza.
- **Forza (50%)**: Se fatto bene, apre la strada a un servizio di export rating riutilizzabile anche in altri contesti (es. API, PDF).

### 5. Motivazioni per l'implementazione
- **Motivazione principale (90%)**: DRY principle: evitare copia-incolla di logica complessa che è soggetta a errori e inconsistente.
- **Motivazione secondaria (80%)**: Migliorare la manutenibilità: se cambia il modo di filtrare i rating (es. aggiungere un nuovo campo in extra_attributes), si modifica in un solo posto.
- **Motivazione terziaria (70%)**: Facilitare il testing: la logica può essere unit-testata in isolamento senza bisogno di creare un resource host fittizio.

### 6. Decisione preliminare
Basandomi sull'analisi:
- Evitare `RatingData.php` (coesione bassa con DTO UI)
- Preferire una nuova classe servizio (`RatingExportService`) per massima coesione e testabilità
- Tuttavia, per rispettare la preferenza esplicita dell'utente ("forse posto migliore non in HasRatingsTrait ma laravel/Modules/Rating/app/Datas/RatingData.php"), procederò con `RatingData.php` **solo se** l'utente conferma che è accettabile aggiungere logica di business a un DTO.
- In attesa di conferma, procedo con l'opzione che sembra migliore dal punto di vista della progettazione: **nuova classe servizio**.
- Dato che l'utente ha insistito su `RatingData.php`, creerò comunque la documentazione per entrambe le opzioni e seguirò la sua preferenza nella fase di implementazione.

## Prossimi passi
1. Creare documentazione architecture e story per entrambi gli approcci (servizio e DTO)
2. Implementare in base alla decisione finale (preferenza utente: RatingData.php)
3. Testare il refactoring in almeno un resource host (IndennitaResponsabilita)
4. Verificare PHPStan e Pest
5. Aggiornare second brain con le lezioni apprese


<a id="rating-select-altro-note-obbligatoria-8ce4cc423c"></a>

## Brainstorming: Select + Textarea sempre; note required su altro

Fonte `bmad/brainstorming/rating-select-altro-note-obbligatoria.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Brainstorming: Select + Textarea sempre; note required su altro"
type: brainstorming
module: Rating
status: decided
updated: 2026-09-16
qmd: "brainstorming selectIsOther empty key vs ALTRO_KEY string"
related:
  - ../architecture/rating-select-altro-note.md
  - ../architecture/rating-select-altro-implementation-spec.md
  - ../epics/rating-select-altro.md
  - ../stories/5.99-select-altro-note-obbligatoria.story.md
~~~

</details>

# Brainstorming: chiave option e UI

## Domanda

Come aggiungere «altro» al Select dei rating con figli, con nota obbligatoria?

## Opzioni

### A: Textarea solo se «altro» (`visible`)

**Respinta** dall’utente: vuole **sempre** Select + Textarea.

### B: Chiave stringa `'altro'` + dehydrate

Pro: esplicita. Contro: colonna `value` numerica; mapping form↔DB.
Adottata in bozze 2026-09-15 e **ri-proposta da agenti paralleli** come «conferma utente» -
**non supportata** dal prompt scritto in `docs/prompts/01.md`.

### C: Option `''` + placeholder `null` + `selectIsOther` ✅

Pro: allinea DB (`value` null); distinzione non-scelto vs altro senza sentinella testuale.
Contro mitigato: disciplina `=== ''` (mai `blank()`) + Pest.

## Decisione

**C raffinato.** Documentata in architecture + implementation-spec + design.

Agenti che riscrivono verso B devono citare un **nuovo** prompt utente verificabile, non
commenti interni circolari.

## Host pivot

Pass-through `value`+`note` in IR (story 5.140). Preferenza: whitelist esplicita o
`$rating['pivot']` intero se lo stato nasce solo dai field del trait.

## D-8

`HasRatingValuesFilter` + note: issue #60 / story 5.141: non in 5.99.


<a id="rating-table-component-75cb1b2250"></a>

## rating table component

Fonte `bmad/brainstorming/rating-table-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating table component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating table component"
issues: []
discussions: []
status: draft
~~~

</details>

# Brainstorming: componente Blade riutilizzabile per tabella rating

## Contesto
Il blocco Blade per la visualizzazione delle righe di `ratings` (testo, valore, nota con rowspan) è duplicato in più punti (viste schede, esportazioni XLS, viste PDF). Si vuole estrarlo in un componente Blade riutilizzabile.

## Domande chiave
1. **Quale nome per il componente?** `rating-table` (coerente con il naming esistente del modulo Rating, usa `x-rating-table`).
2. **Quali props?** `row`, `showNote`, `rowspan`, `alignValue`. Le props sono sufficienti per coprire tutti i casi d'uso attuali?
3. **Dove collocarlo?** `resources/views/components/rating-table.blade.php` (standard Laravel Blade component, nessun namespace custom richiesto).
4. **Dipendenze?** Solo il modello `BaseRating` (metodi `getTxtHtml`, `getValueHtml`, `getNoteHtml`). Nessuna dipendenza esterna.
5. **Come gestire la nota aggregata?** Accumulo nel loop con `@php $note .= ...` e `rowspan` sull'ultimo iterazione, esattamente come nel blocco originale.
6. **Test?** PHPStan verifica i tipi delle props (`$row` come oggetto con relazione `ratings`). Nessun test unitario dedicato richiesto (componente puramente presentazionale), ma l'integrazione deve essere verificata tramite test Pest nei punti d'uso.
7. **Sicurezza?** Uso di `{!! !!}` per `getTxtHtml()` e `getValueHtml()` perché i metodi restituiscono già HTML-safe. `getNoteHtml()` restituisce testo semplice nel contesto attuale.

## Decisione
- Procedere con il componente Blade `rating-table`.
- Non introdurre un componente Filament (non è richiesto per l'uso nelle viste Blade generiche).
- Non creare una classe PHP separata; il componente Blade è sufficiente per il livello di astrazione richiesto.

## Riferimenti
- Story BMAD: `rating-table-component-reusable.story.md`
- Architecture spec: `rating-table-component.md`
- Codice esistente: `BaseRating.php` (metodi `getTxtHtml`, `getValueHtml`, `getNoteHtml`)


<a id="rating-xls-fields-home-51f308949b"></a>

## Brainstorm: home di ratingXlsFields vs RatingData

Fonte `bmad/brainstorming/rating-xls-fields-home.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Brainstorm: home di ratingXlsFields vs RatingData"
type: brainstorming
module: Rating
status: closed
created: 2026-09-23
updated: 2026-09-23
qmd: "brainstorm getXlsFields RatingData trait schemaless percentuali"
related:
  - ../architecture/rating-xls-fields-reusable.md
  - ../stories/18.60-rating-xls-fields-catalog.story.md
~~~

</details>

# Brainstorm: dove vive il pezzo riusabile

## Domanda

Spostare il blocco “foreach rating → path/label (+ note se children)” fuori da
`IndennitaResponsabilitaResource::getXlsFields`. Dove?

## Voti interni (peso decisione)

| Casa | Peso | Motivo in una riga |
|------|------|--------------------|
| HasRatingsTrait | 62% | già path/label/sync + schemaless |
| Action Spatie | 48% | religione Action; forse dopo |
| BaseRating static | 40% | modello giusto, grasso |
| RatingData | 28% | preferenza utente ma DTO già bifronte |
| Solo Resource | 12% | status quo anti-DRY |

## Obiezione utente su RatingData

Valida come *istinto* (“roba dati rating”). Debole come *file attuale*:
`RatingData` = blocco UI + `updateColumns` migration. Terzo ruolo senza split
= debito. Canon: o split Block/Entity, o non usare quel file per query export.

## Schemaless

Non è più una decisione aperta: `withExtraAttributes` è il verbo. Eventuale
allineamento di `getRatingsWhere` (ancora `extra_attributes->{$key}` raw) è
igiene separata.


<a id="brainstorming-7630b6d385"></a>

## Rating: Brainstorming BMAD (indice e decisioni)

Fonte `bmad/brainstorming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: Brainstorming BMAD (indice e decisioni)"
type: note
module: Rating
tags:
  - bmad
  - rating
  - brainstorming
  - decisioni
created: 2026-09-28
updated: 2026-09-28
qmd: "rating brainstorming decisioni aperte scartate select altro export"
related:
  - architecture.md
  - architecture/rating-select-altro-note.md
  - brainstorming/rating-select-altro-note-obbligatoria.md
  - epics/rating-export-ssot.md
status: draft
~~~

</details>

# Rating: Brainstorming

> **SUMMARY**: Decisioni prese, questioni aperte e opzioni scartate del modulo `Rating`,
> ancorate a file e simboli reali. Il brainstorming di dettaglio per area e' negli shard.

## Shard

| Shard | Path |
|-------|------|
| Nota obbligatoria «altro» | [brainstorming/rating-select-altro-note-obbligatoria.md](raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-note-obbligatoria-8ce4cc423c) |
| Metodi export | [brainstorming/rating-data-export-methods.md](raccolta-storie-e-requisiti-parte-a.md#rating-data-export-methods-c8ef44945e) |
| Campi export riusabili | [brainstorming/rating-export-fields-reusable.md](raccolta-storie-e-requisiti-parte-a.md#rating-export-fields-reusable-e0c995901c) |
| Componente tabella | [brainstorming/rating-table-component.md](raccolta-storie-e-requisiti-parte-a.md#rating-table-component-75cb1b2250) |
| Home campi XLS | [brainstorming/rating-xls-fields-home.md](raccolta-storie-e-requisiti-parte-a.md#rating-xls-fields-home-51f308949b) |
| Opportunita di modulo | [brainstorming/module-opportunities.md](raccolta-storie-e-requisiti-parte-a.md#module-opportunities-7f8b1a9f86) |

## Decisioni prese (verificate nel codice)

| Decisione | Dove e verificata |
|----------|-------------------|
| Il contratto del criterio vive in `app/Models/Contracts/` e non in `app/Contracts/` | `app/Models/Contracts/RatingContract.php`: porta `@phpstan-require-extends Model` |
| Chi consuma un criterio dipende dal contratto, non dalla concreta | `RatingContract.php` docblock: `Rating` e' consumato da piu' moduli con concrete diverse e connessioni diverse |
| L'albero fa parte del contratto | `RatingContract extends HasRecursiveRelationshipsContract` |
| L'etichetta leggibile e' metodo del contratto | `RatingContract::getLabel()` |
| L'export ha una sola sorgente statica | `app/Datas/RatingData.php` con `ratingValuePath()`, `ratingXlsValuePath()`, `ratingFieldName()`, `formFieldLabel()`, `getXlsFields()`, `criteriaToXlsFields()` |
| La chiave dell'opzione «altro» e' la stringa `'other'` | `app/Models/Traits/HasRatingsTrait.php`, costante `private const string OTHER_OPTION_KEY = 'other'` |
| Il fill/save del pivot generico sta nel trait, non nel form host | `HasRatingsTrait::hydrateRatingsFormData()` e `syncRatingsFormData()` |
| La decorazione di default del campo e' centralizzata | `app/Filament/Concerns/DecoratesRatingFormFields::applyDefaultRatingFieldDecoration()` |
| Il blocco form estende la base Xot | `app/Filament/Forms/Components/RatingsSection.php`: `class RatingsSection extends XotBaseSection` |
| Il calcolo "gia valutato" non e' duplicato | docblock di `RatingsSection.php` (riga 18): evita doppio calcolo con `RatingsColumn::isRated()` |

## Questioni aperte

| Questione | Evidenza |
|-----------|----------|
| Il modulo non dichiara rotte: dove finisce l'API dei rating? | `routes/web.php` e `routes/api.php` contengono solo `declare(strict_types=1);` |
| Esistono 8 migrazioni attive sulla stessa tabella `ratings` / `rating_morph` | `database/migrations/` con duplicati in `_archive_redundant/` e `_bak/` |
| `config/config.php` non espone nulla oltre a navigazione | `config/config.php`: solo `name`, `icon`, `navigation_sort` |
| `RatingPhpstanTraitProbe.php` vive fra i modelli | `app/Models/RatingPhpstanTraitProbe.php` |
| Restano file non canonici nella stessa directory | `app/Models/BaseModel.php.backup-20251015-092511`, `app/Models/Traits/RatingTrait.php.old` |
| `app/Http/Livewire/` contiene solo `_components.json` | nessun componente Livewire del modulo |
| La directory `app/Filament/Resources/HasRatingResource/` non contiene alcuna classe Resource | contiene solo `RelationManagers/RatingsRelationManager.php` e `Widgets/StatsOverview.php` |

## Opzioni scartate

| Opzione | Motivo dello scarto (dal codice/storia) |
|---------|---------------------------------------------|
| Sentinella `''` per l'opzione «altro» | collassa a `null` e `selectIsOther()` non scatta piu': canone `'other'` + placeholder `null` (vedi [architecture/rating-select-altro-note.md](raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-note-bbde84c7e6)) |
| Validazione `RuleEnum` numerica sulla select con figli | `'other'` fallirebbe prima che la nota venga marcata obbligatoria: usata `Rule::in(chiavi options)` |
| Logica export dentro i modelli | accentrata in `app/Datas/RatingData.php` come SSoT |
| Fill/save del pivot duplicato nel form host | pass-through generico in `HasRatingsTrait` |


<a id="bugfix-supported-locale-translation-and-morph-table-name-83ee9fc3bf"></a>

## SupportedLocale label mancante + hardcoded table name errato in test

Fonte `bmad/bugfix-supported-locale-translation-and-morph-table-name.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "SupportedLocale label mancante + hardcoded table name errato in test"
type: bugfix
module: Rating
tags: [phpstan, pest, translation, trait, enum, table-name]
created: 2026-07-27
updated: 2026-07-27
related:
  - ../../Xot/docs/testing/pest-globally-blocked-sqlite-connection-collision.md
  - ../../../../../docs/chat/phpstan-modules-zero.md
qmd: "rating   3 fix in questa sessione rating"
status: superseded
superseded_by: ../bugfix-supported-locale-translation-and-morph-table-name.md
~~~

</details>

# Rating: 3 fix in questa sessione

## 1. `HasRating`: trait.unused (PHPStan)

`Modules/Rating/app/Models/Traits/HasRating.php` è un trait libreria pensato
per essere composto in modelli di **altri** moduli (`use HasRating;`), ma
nessun modello nello scope analizzato lo consuma attualmente. Pattern vietato:
creare un modello/probe finto solo per "usarlo" (vedi
`Modules/Xot/docs/wiki/concepts/phpstan-trait-probes.md`: questa esatta
combinazione, "Probe Rating legacy", è già citata come incidente storico da
non ripetere).

Fix: `/** @phpstan-ignore trait.unused */` sopra `trait HasRating`.

## 2. `SupportedLocale::getLabel()`: traduzione mancante

`Modules/Rating/app/Enums/SupportedLocale.php` usa `EnumTrait` →
`TransTrait::transClass()`, che ritorna deliberatamente `'fix:'.$key` quando
la traduzione non esiste (marcatore di sviluppo intenzionale: vedi
implementazione in `Modules/Xot/app/Filament/Traits/TransTrait.php`, non un
bug). Il test asseriva la vecchia chiave grezza
(`'rating::supported_locale.values.it.label'`), non il comportamento corretto
atteso (una label vera).

Fix:
- Creato `Modules/Rating/lang/it/supported_locale.php` con `values.it.label`
  = "Italiano", `values.en.label` = "Inglese" (stessa struttura minimale già
  usata da `Modules/Rating/lang/it/enums.php` per altri enum del modulo).
- Aggiornato `Modules/Rating/tests/Unit/RatingTest.php` per asserire il valore
  tradotto reale (`'Italiano'`), non la chiave grezza.

Nota: solo `it/` esiste in questo modulo (nessun `en/`), coerente con il resto
del progetto (italiano primario).

## 3. Test con nome tabella hardcoded errato (`rating_morphs` vs `rating_morph`)

`RatingTest.php` (`can create rating morph`) faceva:
```php
DB::connection('rating')->table('rating_morphs')  // ❌ plurale, non esiste
```
Il modello `RatingMorph::getTable()` ritorna `'rating_morph'` (singolare) -
verificato via tinker (`(new RatingMorph())->getTable()`), la tabella
singolare esiste davvero sulla connessione `rating`. La stringa `'rating_morphs'`
nel test era una stringa letterale scollegata dal modello reale, mai
aggiornata quando il nome tabella è stato deciso/cambiato.

Per l'istruzione "se il test cerca qualcosa che non esiste, correggi il test,
non creare la cosa mancante": **non** creata una tabella `rating_morphs` fake.
Fix: il test ora usa `(new RatingMorph())->getTable()` invece di una stringa
hardcoded, cosi' non puo' più andare fuori sincrono col modello.

## Verifica

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Rating --memory-limit=-1   # 0 errori
bash tools/phpmd.sh Modules/Rating/tests/Unit/RatingTest.php text cleancode,codesize,design   # pulito
bash tools/phpmd.sh Modules/Rating/lang/it/supported_locale.php text cleancode,codesize,design  # pulito
./vendor/bin/pest Modules/Rating/tests/Unit/RatingTest.php   # 3 passed
```

PHPInsights segnala solo debito architetturale preesistente su `HasRating.php`
(uso di trait vietato dalla policy generale, complessità, Yoda comparisons,
riga lunga con SVG inline): non introdotto da questi fix, non toccato
(refactor strutturale separato, fuori scope).

## Collegamenti

Il primo tentativo di eseguire Pest per verificare questi fix ha rivelato un
blocco **globale** di Pest per l'intero progetto (non specifico a Rating) -
vedi `Modules/Xot/docs/testing/pest-globally-blocked-sqlite-connection-collision.md`.


<a id="case-sensitivity-rules-f98cec760b"></a>

## Case Sensitivity Rules - Rating Module

Fonte `bmad/case-sensitivity-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Case Sensitivity Rules - Rating Module"
type: rule
tags: [case, sensitivity, rules, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "case sensitivity rules"
related:
  - "./changelog.md"
status: superseded
superseded_by: ../case-sensitivity-rules.md
~~~

</details>

# Case Sensitivity Rules - Rating Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../Xot/docs/case-sensitivity-rules.md)

## File/Directory Rimossi da Rating Module

I seguenti file/directory sono stati eliminati perché violavano le regole:

```
✗ Removed: database/Seeders/ (entire directory)
✓ Kept:    database/seeders/
```

## Convenzioni

### Directory Structure
- **Formato**: lowercase
- **Esempio**: `database/seeders/`
- ❌ **Errato**: `database/Seeders/`, `Database/Seeders/`

### Motivazione

Laravel usa la convenzione `database/seeders/` (lowercase) per:
1. Compatibilità con filesystem Unix/Linux
2. Standard della community Laravel
3. Compatibilità con Artisan commands (`php artisan make:seeder`)
4. Coerenza con altre directory Laravel (migrations, factories)

## Update Log

- **2025-11-04**: Removed `database/Seeders/` uppercase directory


<a id="changelog-a1b5d53936"></a>

## changelog

Fonte `bmad/changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: CHANGELOG
canonical: ../../../Themes/docs/shared-components/CHANGELOG.md
title: "changelog"
type: note
status: stub
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "changelog rating"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/CHANGELOG.md


<a id="code-quality-analysis-10164f8fcd"></a>

## Code Quality Analysis - Rating Module

Fonte `bmad/code-quality-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Analysis - Rating Module"
type: concept
tags: [code, quality, analysis, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "code quality analysis"
related:
  - "./code-redundancy-audit.md"
status: superseded
superseded_by: ../code-quality-analysis.md
~~~

</details>

# Code Quality Analysis - Rating Module

**Data Analisi**: 2025-01-22
**PHPStan Level**: 10
**Status**: ✅ PASSING

## 📊 Risultati Analisi

### PHPStan Level 10
- **Errori**: 0
- **Status**: ✅ Perfetto
- **Ultimo Fix**: Risolti errori di type narrowing in `GetSumByModelRatingIdAction.php`

### PHPMD
- **Configurazione**: `phpmd.ruleset.xml` presente nel modulo
- **Status**: Da eseguire

### PHPInsights
- **Configurazione**: Non presente
- **Raccomandazione**: Creare `phpinsights.php` per analisi completa

## 🔍 Dettagli Fix Implementati

### 1. GetSumByModelRatingIdAction.php
**Problema**: Redundant `Assert::float()` call
**Soluzione**: Rimosso controllo ridondante, aggiunto `is_numeric` check

```php
// Prima
Assert::float($sum);
return (float) $sum;

// Dopo
if (!is_numeric($sum)) {
    return 0.0;
}
return (float) $sum;
```

## 📈 Metriche Qualità

- **Type Coverage**: 100%
- **Strict Types**: ✅ `declare(strict_types=1)` in tutti i file
- **PHPDoc Completeness**: ✅ Tutti i metodi documentati
- **Return Types**: ✅ Tutti i metodi hanno return type esplicito

## 🎯 Prossimi Passi

1. ✅ PHPStan Level 10 - Completato
2. ⏳ Eseguire PHPMD e documentare violazioni
3. ⏳ Creare configurazione PHPInsights
4. ⏳ Analisi complessiva code smells

## 📚 Documentazione Correlata

- [PHPStan Fixes](./phpstan-fixes.md)
- [Data Models](raccolta-storie-e-requisiti-parte-b.md#data-models-2077bd1589)
- [Roadmap](raccolta-storie-e-requisiti-parte-e.md#roadmap-9a47d10534)

*Ultimo aggiornamento: 2025-01-22*


<a id="code-quality-improvement-report-036ff6e1a1"></a>

## Code Quality Improvement Report: Rating

Fonte `bmad/code-quality-improvement-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code Quality Improvement Report: Rating"
type: report
tags: [code-quality, phpstan, pest, maintainability]
module: "Rating"
created: 2026-07-17
updated: 2026-07-17
qmd: "code quality baseline PHPStan Pest strict types Laraxot Rating"
story: STORY-001
issues:
  - "https://github.com/laraxot/<repo progetto>/issues/46"
discussions:
  - "https://github.com/laraxot/<repo progetto>/discussions/47"
  - "https://github.com/laraxot/base_workorder_fila5/issues/46"
discussions:
  - "https://github.com/laraxot/base_workorder_fila5/discussions/47"
related:
  - "../../../../docs/stories/STORY-001-code-quality-moduli-temi.md"
status: superseded
superseded_by: ../code-quality-improvement-report.md
~~~

</details>

# Code Quality Improvement Report: Rating

> Baseline statica riproducibile per orientare il miglioramento. I conteggi sono segnali, non sostituiscono PHPStan, Pest o la review del flusso reale.

## Baseline

| Indicatore | Valore |
|---|---:|
| File PHP applicativi/database/route | 69 |
| File di test PHP | 4 |
| Rapporto test/file PHP | 5% |
| Candidati senza strict types | 69 |
| Marker TODO/FIXME/HACK/XXX | 0 |
| Estensioni Filament potenzialmente dirette | 0 |
| Controller da classificare FO/BO | 0 |
| Classi in app/Services o app/Support | 0 |
| Priorità iniziale | **alta** |

Rilevazione del 17 luglio 2026 sul working tree locale; esclusi vendor e dipendenze esterne.

## Rischi e priorità

1. **Type safety:** verificare i candidati e introdurre strict types nei file toccati, con tipi concreti e senza nuovi mixed.
2. **Regressioni:** il rapporto file/test non misura copertura. Proteggere prima autorizzazioni, scritture DB, business rule e bug noti.
3. **Laraxot:** confrontare ogni estensione Filament segnalata con XotBase/LangBase. Classificare i controller: vietati nel front office.
4. **Debito:** ogni marker residuo deve avere owner, motivazione e criterio di rimozione.
5. **Boundary:** non aggiungere business logic in Service/Support; riusare Actions con QueueableAction.

## Piano

### P0: baseline affidabile

- Eseguire PHPStan L10 e Pest sul solo componente, senza modificare phpstan.neon per occultare errori.
- Classificare gli esiti come errore reale, dipendenza, test fragile o falso positivo documentato.
- Conservare comando ed esito ripetibile per ogni correzione.

### P1: rischio di regressione

- Aggiungere il test minimo che fallisce per ogni flusso critico scoperto.
- Correggere la causa nel punto condiviso dopo aver verificato tutti i caller.
- Sostituire estensioni Filament dirette con la base Laraxot omologa.

### P2: manutenibilità

- Eliminare codice morto, duplicati e wrapper senza valore prima di nuove astrazioni.
- Riportare business logic dispersa nelle Actions owner già esistenti.
- Separare metodi solo lungo responsabilità osservabili.

### P3: continuità

- Gate CI scoped: PHPStan L10, Pest, formattazione e audit architetturali già presenti.
- Aggiornare il report solo con metriche ripetibili e tracciamento pertinente.

## Modifiche effettive da fare



- [ ] PHPStan L10 scoped senza errori non giustificati.
- [ ] Pest scoped verde sui flussi critici.
- [ ] Nessuna nuova estensione Filament diretta o controller FO.
- [ ] Nessuna nuova business logic in Services/Support.
- [ ] File PHP modificati con strict types e tipi concreti.
- [ ] Debito residuo con owner e criterio di rimozione.

## Criteri di uscita

## Verifica

Dalla cartella laravel/:

    ./vendor/bin/phpstan analyse Modules/Rating --memory-limit=-1
    ./vendor/bin/pest Modules/Rating/tests

Limite deliberato: niente coverage, mutation score o metriche di complessità finché PHPStan, Pest e review mirata bastano a decidere.


<a id="code-quality-report-fbaf6b29bf"></a>

## Code quality: modulo Rating

Fonte `bmad/code-quality-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code quality: modulo Rating"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "code quality   modulo rating rating"
status: superseded
superseded_by: ../code-quality-report.md
~~~

</details>

# Code quality: modulo Rating

Report locale (2026-07-17). Metodo: `phpstan analyse` livello max, `phpmd` (ruleset codesize+unusedcode), grep mirati (TODO/FIXME/@deprecated, dd()/dump(), facade in app/Actions, extends Filament diretto), rapporto file test/app.

## Numeri

- File in `app/`: 57
- File di test: 4: rapporto test/app: 7%
- File con TODO/FIXME/@deprecated: 0
- PHPStan: 0 errori (livello max, sweep repo-wide 2026-07-16/17)
- Violazioni PHPMD (codesize+unusedcode): 16
- File in `app/Actions/` che importano Facade Laravel direttamente (violazione pattern QueueableAction, vedi skill `queueable-action-trait`): 0

### Complessità / dimensione classi da rivedere

- Modules/Rating/app/Datas/RatingData.php:34                                                        CyclomaticComplexity      The method fromArray() has a Cyclomatic Complexity of 11. The configured cyclomatic complexity threshold is 10.

## Stato architetturale

- Nessuna violazione `extends \Filament\...` diretto rilevata (regola XotBase rispettata).

## Azioni consigliate

- **Priorità alta**: copertura test sotto il 20%, aggiungere test Pest Feature/Unit sui path critici.
- Rifattorizzare i metodi/classi elencati sopra (complessità ciclomatica/NPath oltre soglia).

## Confronto con gli altri moduli (rapporto test/app)

| Modulo | app | test | % | facade-in-Actions |
|---|---|---|---|---|
| Activity | - | - | 127% | 5 |
| AI | - | - | 42% | 2 |
| Blog | - | - | 0% | 2 |
| Cms | - | - | 102% | 1 |
| Comment | - | - | 26% | 2 |
| Employee | - | - | 26% | 1 |
| Gdpr | - | - | 52% | 4 |
| Geo | - | - | 41% | 34 |
| Job | - | - | 21% | 3 |
| Lang | - | - | 30% | 3 |
| Media | - | - | 11% | 10 |
| Notify | - | - | 61% | 21 |
| Rating | - | - | 7% | 0 |
| Seo | - | - | 100% | 0 |
| TechPlanner | - | - | 2% | 0 |
| Tenant | - | - | 75% | 6 |
| UI | - | - | 34% | 4 |
| User | - | - | 23% | 4 |
| Xot | - | - | 28% | 57 |



## Come migliorare: modifiche effettive da fare

### 2. Ridurre la complessità ciclomatica

Metodi/classi oltre soglia (10 per metodo, 50 per classe) in questo modulo:

- Modules/Rating/app/Datas/RatingData.php:34                                                        CyclomaticComplexity      The method fromArray() has a Cyclomatic Complexity of 11. The configured cyclomatic complexity threshold is 10.

Tecnica di refactoring consigliata: **estrarre ogni ramo condizionale in un metodo privato dedicato**, o sostituire lunghe catene if/elseif con una `match()` che delega a metodi/Action più piccoli. Esempio:

```php
// PRIMA: un metodo con 15+ rami
public function resolveType(string $type): string
{
    if ($type === "a") { /* ... */ }
    elseif ($type === "b") { /* ... */ }
    // ... altri 10+ rami
}

// DOPO: dispatch table, ogni ramo è un metodo testabile singolarmente
public function resolveType(string $type): string
{
    return match ($type) {
        "a" => $this->resolveA(),
        "b" => $this->resolveB(),
        default => throw new \InvalidArgumentException("Unknown type: {$type}"),
    };
}
```

Ogni `resolveX()` estratto scende sotto soglia 10 e diventa testabile in isolamento con un test Pest dedicato.

### 3. Alzare la copertura test (attualmente 7%)

Struttura minima di un test Pest per un'Action di questo modulo (adattare namespace/nome):

```php
<?php

declare(strict_types=1);

use Modules\Rating\Actions\ExampleAction;

it('esegue la logica attesa con input valido', function () {
    $result = app(ExampleAction::class)->execute($validInput);

    expect($result)->not->toBeNull();
});

it('gestisce input non valido senza eccezioni non gestite', function () {
    app(ExampleAction::class)->execute($invalidInput);
})->throws(\InvalidArgumentException::class);
```

Priorità di stesura: prima le Action richiamate da Filament Resource/Livewire (più esposte a input utente), poi i Model con business logic negli accessor/scope, infine helper puri.


<a id="code-redundancy-audit-72df0b3978"></a>

## Code redundancy audit: Rating

Fonte `bmad/code-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Code redundancy audit: Rating"
type: source
tags: [code-audit, redundancy, dry, second-brain, module]
created: "2026-05-26"
updated: "2026-05-26"
owner: "Rating"
issue: "https://github.com/provtv/<nome repository>/issues/150"
qmd: "code redundancy audit   rating rating"
status: superseded
superseded_by: ../code-redundancy-audit.md
~~~

</details>

# Code redundancy audit: Rating

## Scopo

Ridurre rumore, duplicazione e ambiguita' nel codice di questo module, senza perdere conoscenza storica.

## Metriche

| Voce | Valore |
|---|---:|
| File PHP analizzati | 73 |
| Rischio ridondanza | medium |
| Basename duplicati locali | 5 |
| Hash normalizzati duplicati cross-owner | 1 |
| Class/trait/interface name ripetuti nel monorepo | 12 |
| File grandi >=350 righe | 0 |
| File PHP con marker Git | 0 |

## Evidenze

### Basename duplicati locali
- `RatingData.php` x2
- `Rating.php` x2
- `StatsOverview.php` x2
- `RatingsRelationManager.php` x2
- `favorite2.blade.php` x2

### File grandi
- Nessuno sopra soglia.

### Nomi classe ripetuti
- `RouteServiceProvider`
- `EventServiceProvider`
- `extends`
- `BaseModel`
- `Dashboard`
- `AdminPanelProvider`
- `BaseMorphPivot`
- `RatingMorph`
- `Rating`
- `RatingResource`
- `RatingMorphResource`
- `CreateRating`

## Consigli

- Unificare codice uguale in classi base Xot, trait o action riusabili.
- Prima di estrarre astrazioni, verificare se la duplicazione rappresenta differenze di dominio reali.
- Spostare decisioni stabili nel wiki owner; lasciare nei docs solo puntatori DRY.

## Dubbi e perplessita

- Alcuni duplicati possono essere intenzionali per isolamento modulare.
- I file grandi non sono automaticamente sbagliati: sono priorita' di review, non condanne.
- Evitare refactor globali senza test o issue dedicata.

## Zen, politica, religione, filosofia

- Zen: togliere il superfluo prima di inventare architettura.
- Politica: ogni modulo deve custodire il proprio confine; la base comune non deve diventare dominio nascosto.
- Religione: DRY e KISS sono dogmi utili solo se servono lo scopo.
- Filosofia: il codice e' memoria operativa; la documentazione spiega perche' esiste.

## Second Brain 2026: note operative

- Markdown locale + Git restano la base piu' portabile: gli agenti leggono/scrivono file senza database esterni.
- AGENTS.md/SKILL.md devono restare manifest leggeri, con YAML/front matter e routing on-demand.
- I descrittori architetturali navigabili riducono i passi di localizzazione: ogni owner dovrebbe avere mappa scopo -> file chiave.
- AI utile = recupero mirato, non pre-caricamento: report atomici, QMD, issue e log.

## Prossimo passo

Aprire issue mirata per i primi 3 file grandi o per il duplicato cross-owner piu' evidente, poi validare con PHPStan/PHPMD/PHPInsights se si modifica codice.


<a id="codex-error-fix-c8bce0ce87"></a>

## codex error fix

Fonte `bmad/codex-error-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: codex-error-fix
canonical: ../../../Themes/docs/shared-components/codex-error-fix.md
title: "codex error fix"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "codex error fix rating"
status: superseded
superseded_by: ../codex-error-fix.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md


<a id="completion-dc474e88b9"></a>

## BMAD completion pack: Rating

Fonte `bmad/completion.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "BMAD completion pack: Rating"
type: note
status: draft
updated: 2026-10-26
tags: [docs, rating, bmad]
qmd: "bmad completion pack   rating rating"
~~~

</details>

# BMAD completion pack: Rating

This is the owner-local BMAD entry point. Cross-owner contracts are in plans/fixcity-completion-architecture.md; the backlog is in docs/completion-backlog.md.

## Architecture

Boundary: eligibility, anti-abuse and aggregation.
- Inputs, outputs, authorization, persistence owner, failure behavior and localization must be recorded before implementation.
- Reuse XotBase, Queueable Actions, Folio/Volt, Filament schemas and shared theme components where applicable.
- No new Controller, Service, Bootstrap component, duplicate migration or mixed shortcut without an explicit decision.
- Shared files are serialized; owned files are declared in the story before parallel work.

## Brainstorming

- 5 Whys: identify why the current behavior exists before changing it.
- SCAMPER: reuse, simplify and remove duplicated paths before adding abstractions.
- Reverse brainstorm: list privacy, accessibility, migration, localization and provider failure modes.
- Top question: what user or operator promise does this owner protect?

## Stories

- Primary story map: plans/fixcity-completion-epics.md.
- Owner backlog: ../completion-backlog.md.
- New stories must use plans/stories, include Acceptance Criteria, Testing and Owned File/Module Scope.
- Mark work verified only with live evidence; historical status documents are context, not proof.

## Definition of done

- Intended behavior and caller map are documented.
- Focused test/static/UI evidence is recorded, with blockers explicit.
- Localization, security/privacy and accessibility impact are checked.
- Second Brain/Hindsight receives durable corrections and Graphify is updated after code changes.


<a id="xotbase-never-extend-filament-f5131ef2d0"></a>

## Rating: mai Filament\*, sempre XotBase*

Fonte `bmad/concepts/xotbase-never-extend-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: mai Filament\*, sempre XotBase*"
type: concept
module: Rating
tags: [rating, filament, xotbase, architecture]
created: 2026-07-16
updated: 2026-07-16
qmd: "Rating filament never extend Filament class XotBase mirror path"
related:
  - ../../../../../../docs/wiki/rules/xotbase-critical-rules.md
  - ../../../../../../docs/wiki/rules/xot-base-filament-widgets.md
  - ../../../../../../docs/wiki/memories/xotbase-never-extend-filament.md
status: draft
~~~

</details>

# Mai `Filament\*`: sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Rating` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


<a id="confidence-guidelines-a123c350e9"></a>

## Massimizzare il livello di confidenza

Fonte `bmad/confidence-guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massimizzare il livello di confidenza"
type: rule
tags: [confidence, guidelines, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "confidence guidelines"
related:
  - "./configuration.md"
status: superseded
superseded_by: ../confidence-guidelines.md
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="confidence-guidelines-4497dee6f0"></a>

## Massimizzare il livello di confidenza

Fonte `bmad/confidence_guidelines.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massimizzare il livello di confidenza"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "massimizzare il livello di confidenza rating"
status: superseded
superseded_by: ../confidence-guidelines.md
~~~

</details>

# Massimizzare il livello di confidenza

1. **Test automatizzati**: copertura >90%, includi test unitari, integrazione, e fine‑to‑end.
2. **CI/CD**: esegui tutti i test su ogni commit, blocca merge se falliscono.
3. **Analisi statica**: PHPStan, Psalm e Laravel Pint al livello massimo.
4. **Revisione del codice**: code‑review obbligatoria con checklist di qualità.
5. **Monitoraggio in produzione**: New Relic / Sentry per errori e performance.
6. **Documentazione**: mantieni aggiornati doc e changelog.
7. **Rollback rapido**: feature flags e versioni per tornare indietro.


<a id="configuration-5de88dbddc"></a>

## Rating Module Configuration

Fonte `bmad/configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module Configuration"
type: guide
tags: [configuration, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "configuration"
related:
  - "./conflict-resolution.md"
status: superseded
superseded_by: ../configuration.md
~~~

</details>

# Rating Module Configuration

## `composer.json` Dependencies

The `composer.json` file for the Rating module (`laravel/Modules/Rating/composer.json`) defines its core dependencies and development tools.

### `require` Section

This section lists the essential packages required for the module to function correctly. Adherence to semantic versioning is crucial, typically using caret (`^`) or tilde (`~`) operators to allow for patch and minor updates while preventing breaking changes.

```json
"require": {
    "spatie/laravel-schemaless-attributes": "^3.0",
    "laravel/framework": "^12.0",
    "filament/filament": "^5.0"
}
```

*   `spatie/laravel-schemaless-attributes`: Essential for handling flexible, schemaless data structures within the module's Eloquent models.
*   `laravel/framework`: Specifies compatibility with Laravel 13.x.
*   `filament/filament`: Indicates integration with Filament Admin Panel version 5.x.

### `require-dev` Section

This section includes packages necessary for development, testing, and code quality analysis. These dependencies are not required for the module's runtime operation.

```json
"require-dev": {
    "pestphp/pest": "^2.0",
    "pestphp/pest-plugin-laravel": "^2.0"
}
```

*   `pestphp/pest`: The testing framework used for unit and feature tests.
*   `pestphp/pest-plugin-laravel`: Provides Laravel-specific testing utilities for Pest.

### `repositories` Section

This section is vital for local development within a monorepo structure. It instructs Composer to look for specific packages (other local modules) at a given file path instead of fetching them from Packagist. This facilitates seamless development and testing of interconnected modules.

```json
"repositories": [
    {
        "type": "path",
        "url": "../Xot"
    },
    {
        "type": "path",
        "url": "../Tenant"
    },
    {
        "type": "path",
        "url": "../UI"
    }
]
```

*   `../Xot`: References the core `Xot` module, which provides foundational classes and utilities for Laraxot.
*   `../Tenant`: References the `Tenant` module, likely for multi-tenancy features.
*   `../UI`: References the `UI` module, containing shared UI components.

### Scripts and Configuration

The `scripts` section defines Composer scripts for common development tasks, including:
*   `post-autoload-dump1`: Publishes cookie consent vendor assets.
*   `analyse`: Runs PHPStan for static analysis.
*   `test`: Executes Pest tests without coverage.
*   `test-coverage`: Executes Pest tests with HTML coverage reporting.
*   `format`: Formats code using PHP-CS-Fixer.

The `config` section ensures consistent package sorting and allows necessary Composer plugins. `minimum-stability` is set to `dev` and `prefer-stable` to `true` to allow for development dependencies while preferring stable releases.


<a id="conflict-resolution-22462f9d38"></a>

## Conflict Resolution: Module Rating

Fonte `bmad/conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Conflict Resolution: Module Rating"
type: guide
tags: [conflict, resolution, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict resolution"
related:
  - "./contracts-naming.md"
status: superseded
superseded_by: ../conflict-resolution.md
~~~

</details>

# Conflict Resolution: Module Rating

## Summary
- **Files resolved**: 1
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## Config Files
- composer.json

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)
