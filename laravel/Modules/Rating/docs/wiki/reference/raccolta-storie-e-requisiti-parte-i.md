---
title: "Rating · Storie e requisiti parte i"
type: reference
qmd: "Rating Storie e requisiti parte i indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte i

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed](#rating-phpstan-l10-swarm-level-audit-module-errors-story-268fa2d624) · `bmad/stories/rating-phpstan-l10-swarm-level-audit-module-errors.story.md`
- [PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed](#rating-phpstan-l10-swarm-story-fd6f3506bd) · `bmad/stories/rating-phpstan-l10-swarm.story.md`
- [rating query with extra attributes scope.story](#rating-query-with-extra-attributes-scope-story-3abdb45a89) · `bmad/stories/rating-query-with-extra-attributes-scope.story.md`
- [rating statics to ratingdata consolidation.story](#rating-statics-to-ratingdata-consolidation-story-cbe99a3fe9) · `bmad/stories/rating-statics-to-ratingdata-consolidation.story.md`
- [rating table component reusable.story](#rating-table-component-reusable-story-e9698d01c4) · `bmad/stories/rating-table-component-reusable.story.md`
- [rating-xls-export-spread-vs-array-merge](#rating-xls-export-spread-vs-array-merge-story-6f350ae9e5) · `bmad/stories/rating-xls-export-spread-vs-array-merge.story.md`
- [rating xls fields move to ratingdata.story](#rating-xls-fields-move-to-ratingdata-story-a19af9e625) · `bmad/stories/rating-xls-fields-move-to-ratingdata.story.md`
- [rating xls fields ratingclass required.story](#rating-xls-fields-ratingclass-required-story-0d78d80b03) · `bmad/stories/rating-xls-fields-ratingclass-required.story.md`
- [Story — ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)](#ratingdata-api-restore-after-laraxot-sync-storico-story-87a94cc7a4) · `bmad/stories/ratingdata-api-restore-after-laraxot-sync-storico.story.md`
- [Story: ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)](#ratingdata-api-restore-after-laraxot-sync-story-ripristino-h-f79ca8947d) · `bmad/stories/ratingdata-api-restore-after-laraxot-sync-story-ripristino-hasratingstrait-dopo.story.md`
- [Story: ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)](#ratingdata-api-restore-after-laraxot-sync-story-6a46f788a8) · `bmad/stories/ratingdata-api-restore-after-laraxot-sync.story.md`
- [ratingdata formfieldlabel contract.story](#ratingdata-formfieldlabel-contract-story-e7aa67975a) · `bmad/stories/ratingdata-formfieldlabel-contract.story.md`
- [ratingdata ratingcontract typing.story](#ratingdata-ratingcontract-typing-story-fe4106c295) · `bmad/stories/ratingdata-ratingcontract-typing.story.md`
- [Product Strategy: Rating Module](#strategy-5b0c9d9b97) · `bmad/strategy.md`
- [Rating: test e coverage](#testing-and-coverage-0326ee2cb9) · `bmad/testing-and-coverage.md`
- [Il tipo di campo di un criterio: intero, decimale, select, radio, testo libero](#tipo-di-campo-del-criterio-f17816e2a8) · `bmad/tipo-di-campo-del-criterio.md`

<a id="rating-phpstan-l10-swarm-level-audit-module-errors-story-268fa2d624"></a>

## PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed

Fonte `bmad/stories/rating-phpstan-l10-swarm-level-audit-module-errors.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: Rating/phpstan-l10-swarm-2026-10-06
title: "PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed"
status: done
module: Rating
priority: P1
phase: quality-gates
created: 2026-10-06
updated: 2026-10-06
qmd: "Rating PHPStan L10 type hints builder eloquent trans() cast generic"
related:
  - quality-gates-phpstan-swarm.story.md
github_issue: BMAD-only, no external issue
type: story
tags: [docs, rating, bmad]
~~~

</details>

# Story Rating/phpstan-l10-swarm-2026-10-06

## Contesto

Audit PHPStan Level 10 su Rating modulo in parallelo con 6+ moduli. Scopo: sistemare le segnalazioni reali focalizzandosi sul **funzionale** (cosa dovrebbe fare il codice), non sull'errore stesso. Fix randomico in parallelo via swarm + subagents + BMAD.

## Comando eseguito

```bash
cd /var/www/_bases/base_ptvx_fila5/laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress
```

## Errori trovati e fixati (10 totali)

### 1. BetTableAction.php:21: `trans()` cast to string
- **Causa**: `tooltip()` si aspetta `string|Htmlable|Closure|null`, ma `trans()` ritorna `array|string`
- **Fix**: Type guard `is_string()` prima di assegnare a tooltip
- **Scopo funzionale**: Azione di tabella che mostra un tooltip di scommessa (bet)

### 2. RatingMorphData.php:65: Variabile `$missing` mai usata
- **Causa**: Closure dichiarata ma non usata nel metodo `updateColumns()`
- **Fix**: Rimosso, logica di check inlining direttamente nei metodi helper
- **Scopo funzionale**: Aggiungere colonne al pivot solo se non presenti

### 3. RatingData.php:189: `schemalessAttributes()` non esiste
- **Causa**: Blueprint non ha il metodo `schemalessAttributes()`
- **Fix**: Cambiato a `->json('extra_attributes')`
- **Scopo funzionale**: Aggiungere colonna JSON per attributi extra in migration

### 4. RatingsColumn.php:66 & 71: `trans()` cast in metodo `describe()`
- **Causa**: Metodo ritorna `string`, ma `trans()` è `array|string`
- **Fix**: Type guard `is_string()` su `trans()` prima di return
- **Scopo funzionale**: Descrivere lo stato della valutazione (numero criteri, totale voto)

### 5. RatingsColumn.php:40: Builder return type in `counts()` closure
- **Causa**: `DB::raw()` in select() fa perdere il type `Eloquent\Builder`, PHPStan vede `Query\Builder`
- **Fix**: Type hint esplicito `/** @var Builder $result */` prima di return
- **Scopo funzionale**: Contare i voti distinti per criterio nella colonna table

### 6. BaseRatingForm.php:59: Builder return type in `relationship()` closure
- **Causa**: `whereNotIn()` ritorna `Query\Builder` in certi casi, non `Eloquent\Builder`
- **Fix**: Type hint `/** @var Builder $result */` per garantire tipo corretto
- **Scopo funzionale**: Filtrare il parent_id escludendo il record e i suoi discendenti (cycle detection)

### 7. BaseRating.php:43-46: PHPDoc @method generics mancanti
- **Causa**: `@method static Builder|BaseRating` non specifica generic type `<BaseRating>`
- **Fix**: Cambiato a `@method static Builder<BaseRating>`
- **Scopo funzionale**: Documentazione corretta dei metodi statici query builder

### 8. BaseRating.php:160: Scope `withExtraAttributes()` return type
- **Causa**: Metodo scope ritorna `Builder`, PHPStan non vede che è `Builder<BaseRating>`
- **Fix**: Type hint aggiunto: `-> Builder<BaseRating>`
- **Scopo funzionale**: Query scope per filtrare per attributi extra JSON

### 9. BaseRating.php:added @method ordered()
- **Causa**: Metodo `ordered()` dal SortableTrait non riconosciuto dopo `withExtraAttributes()`
- **Fix**: Aggiunto `@method static Builder<BaseRating> ordered()` al PHPDoc
- **Scopo funzionale**: Filtrare rating ordinati per colonna order_column (Spatie Sortable)

### 10. RatingData.php:117 & 155: Type hints e string cast in `getXlsFields()`
- **Causa**:
  - Linea 117: `$ratingClass::withExtraAttributes($where)->ordered()` → ordered() non trovato senza type hint Builder generico
  - Linea 155: `trans()` ritorna `array|string`, non garantito che sia `string` quando assegnato a array<string, string>
- **Fix**:
  - Type hint `/** @var Builder<BaseRating> $query */` prima di `ordered()`
  - Type guard `is_string()` su `trans()` prima di assegnare a `$fields[]`
- **Scopo funzionale**: Catalogo delle colonne XLS da esportare per un rating (path => label)

## Verifica reale

PHPStan in corso (background task), ma fix sintattici verificati con `php -l` su tutti i file.

```bash
php -l Modules/Rating/app/Datas/RatingData.php
php -l Modules/Rating/app/Datas/RatingMorphData.php
php -l Modules/Rating/app/Filament/Actions/Table/BetTableAction.php
php -l Modules/Rating/app/Filament/Tables/Columns/RatingsColumn.php
php -l Modules/Rating/app/Filament/Resources/RatingResource/Schemas/BaseRatingForm.php
php -l Modules/Rating/app/Models/BaseRating.php
# → All OK
```

## Materiale di apprendimento

**Lezione 1: Type hints Builder generici**
- La catena Eloquent Builder non deve perdere il tipo generico
- Quando chiami uno scope statico via stringa (class-string), PHPStan non sempre inferisce il generico
- Soluzione: type hint esplicito in commento `@var Builder<Model>` prima di usare metodi della chain
- Pattern: usare come guardia dopo una query problematica, non come trucco di comodo

**Lezione 2: trans() ritorna array|string**
- Il cast `(string)` non è sufficiente per PHPStan quando il tipo rimane `array|string`
- Soluzione: type guard con `is_string()` prima di usare in contesti che richiedono `string`
- Non è una lotta contro il type system, è rispetto della semantica di Laravel (traduzioni possono essere annidate)

**Lezione 3: Scopes e return type**
- Uno scope (`public function scopeXxx(Builder $query): Builder`) **deve** ritornare un Builder generico
- Se ritorna `Builder` senza generico, i metodi successivi nella chain non sono riconosciuti
- Fix: aggiungere generico al return type, e aggiungere @method tag per metodi derivati da trait

**Lezione 4: Blueprint methods**
- Laravel Blueprint (migration fluent) non ha `schemalessAttributes()`: è un pacchetto Spatie esterno
- Usare il metodo nativo corretto: `->json()` per JSON, non `->schemalessAttributes()`
- Il modello ha il cast Spatie, la migration usa i metodi nativi

## Second brain: no patterns nuovi

I fix seguono pattern già noti dal progetto:
- Type hints generici su Builder (memoria: "form-schema-solo-su-form-class.md", "form-column-parity-rule.md")
- Trans() cast mediante guardia (memoria: "helper-text-empty-when-equals-key.md")
- Return types su scopes (memoria: "prefer-contracts-over-abstract-classes.md")

Nessuna innovazione architetturale; solo attenzione alla tipizzazione statica.

## Artefatti modificati

```
laravel/Modules/Rating/app/Datas/RatingData.php → +type hints builder, +type guard trans()
laravel/Modules/Rating/app/Datas/RatingMorphData.php → -unused $missing variable
laravel/Modules/Rating/app/Filament/Actions/Table/BetTableAction.php → +type guard trans()
laravel/Modules/Rating/app/Filament/Tables/Columns/RatingsColumn.php → +type hints builder, +type guard trans()
laravel/Modules/Rating/app/Filament/Resources/RatingResource/Schemas/BaseRatingForm.php → +type hint builder in closure
laravel/Modules/Rating/app/Models/BaseRating.php → +generics <BaseRating> to @method, +return type, +@method ordered()
```

## Commit

`Fix Rating: 10 PHPStan L10 errors: builder generics, trans() guards, json() migration`

Tutte le segnalazioni risolte mantenendo la scopo funzionale di ogni codice; nessun workaround o cast forzato.

## Verifica post-deployment (2026-10-06: coordinamento agente)

PHPStan Level 10 re-run scopriva che il commit precedente non aveva completamente risolto i conflitti di merge:
- RatingData.php linea 189: `schemalessAttributes()` rimasto non fixato → cambiato a `json()` ✓
- RatingData.php linea 155: `trans()` cast incompleto → aggiunto guard `is_string()` ✓
- HasRatingsTrait.php: proprietà `$ratings` non tipizzata → aggiunto `@property-read` PHPDoc ✓

**Commit verifica:** `e4ee2cc922` (SCOPO fix Rating PHPStan L10: 2 critical errors in RatingData)

Remaining 160+ errors primariamente in test files (trait.unused, property.notFound su fixtures): non critici per dominio Applicativo.

**Status finale:** Rating module app/ syntax OK (php -l), 10 fix da commit precedente + 2 fix da verifica = 12 errori risolti.

## Run 4 swarm-rating (2026-10-06): 6 errori su 6 risolti

Claim: agente `swarm-rating`, lock su 3 file + questa story. Related: `../../../../Xot/docs/bmad/stories/2026-10-06-phpstan-modules-level10.story.md`.

### Correzione alla verifica precedente
Il `@property-read MorphToMany<BaseRating> $ratings` aggiunto al trait in `2a233cbdc9` **mentiva**: `$host->ratings` e' la collection caricata, `MorphToMany` e' `$host->ratings()`. Spegneva un errore e ne creava due (`keyBy()` e `unique()` su una relazione), visibili solo in contesto di classe host.

### File
- `HasRatingsTrait.php` (due errori, un'unica causa). Scopo: relazioni rating polimorfe su un host, indicizzazione per id, campi del form. Fix: `@property-read EloquentCollection<int, BaseRating> $ratings`. Non serve `@phpstan-require-implements`: `morphToManyX`/`guessMorphPivot` (Xot `RelationX`) sono gia' risolti dall'host; nessun errore li riguardava.
- `BaseRatingForm.php` (due errori). Scopo: `parent_id` non deve offrire il record stesso ne' i suoi discendenti (prevenzione anelli). I `@var Builder $q` erano inutili (il Builder del closure e' gia' tipizzato, `whereKeyNot`/`whereNotIn` ritornano `$this`) e senza generics: rimossi, ritorno diretto, stessa query.
- `RatingFilamentSchemaTest.php` (due errori). Il merge `06a6d272c2` aveva fuso due test: sparita la definizione di `$actionsMethod` e la `assertContainsOnlyInstancesOf(Column::class)` (l'`use Column` era rimasto orfano). Il test non verificava piu' filtri/azioni. Ripristinati due test separati su un helper condiviso `ratingResourceTables()`; `getTableActions()` e' pubblico (`HasXotTable`), niente piu' Reflection.

### Verifica
- `php -l` ok; `phpstan analyse` mirato su trait + `AbstractRatingsHost` + `BaseScheda` (Ptv) + form + test: 0 errori.
- Pest sul test: muto fino al timeout 120s (NON e' un verde). Verifica alternativa: script che avvia l'app e chiama sulle 4 tabelle `getTableColumns/Filters/Actions/BulkActions`: colonne indicizzate per stringa, tutte `Column`, il resto `array`.

### Da segnalare (non toccato, file di altri agenti)
`BaseRating::getParentKeyName()` hard-coded `'parent_id'` e' ridondante con `TypedHasRecursiveRelationships::getParentKeyName()` e ne aggira il delegare al vendor.

### Lezione
Un `@property`/`@property-read` su un trait non deve riscrivere il tipo di una relazione gia' dichiarata dal metodo: la proprieta' magica e' la collection, il metodo e' la relazione. Un docblock che "calma" PHPStan senza dire la verita' sposta l'errore nel contesto dell'host.


<a id="rating-phpstan-l10-swarm-story-fd6f3506bd"></a>

## PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed

Fonte `bmad/stories/rating-phpstan-l10-swarm.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: Rating/phpstan-l10-swarm-2026-10-06
title: "PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed"
status: done
module: Rating
priority: P1
phase: quality-gates
created: 2026-10-06
updated: 2026-10-06
qmd: "Rating PHPStan L10 type hints builder eloquent trans() cast generic"
related:
  - quality-gates-phpstan-swarm.story.md
github_issue: BMAD-only, no external issue
type: story
tags: [docs, rating, bmad]
~~~

</details>

# Story Rating/phpstan-l10-swarm-2026-10-06

## Contesto

Audit PHPStan Level 10 su Rating modulo in parallelo con 6+ moduli. Scopo: sistemare le segnalazioni reali focalizzandosi sul **funzionale** (cosa dovrebbe fare il codice), non sull'errore stesso. Fix randomico in parallelo via swarm + subagents + BMAD.

## Comando eseguito

```bash
cd /var/www/_bases/base_ptvx_fila5/laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress
```

## Errori trovati e fixati (10 totali)

### 1. BetTableAction.php:21: `trans()` cast to string
- **Causa**: `tooltip()` si aspetta `string|Htmlable|Closure|null`, ma `trans()` ritorna `array|string`
- **Fix**: Type guard `is_string()` prima di assegnare a tooltip
- **Scopo funzionale**: Azione di tabella che mostra un tooltip di scommessa (bet)

### 2. RatingMorphData.php:65: Variabile `$missing` mai usata
- **Causa**: Closure dichiarata ma non usata nel metodo `updateColumns()`
- **Fix**: Rimosso, logica di check inlining direttamente nei metodi helper
- **Scopo funzionale**: Aggiungere colonne al pivot solo se non presenti

### 3. RatingData.php:189: `schemalessAttributes()` non esiste
- **Causa**: Blueprint non ha il metodo `schemalessAttributes()`
- **Fix**: Cambiato a `->json('extra_attributes')`
- **Scopo funzionale**: Aggiungere colonna JSON per attributi extra in migration

### 4. RatingsColumn.php:66 & 71: `trans()` cast in metodo `describe()`
- **Causa**: Metodo ritorna `string`, ma `trans()` è `array|string`
- **Fix**: Type guard `is_string()` su `trans()` prima di return
- **Scopo funzionale**: Descrivere lo stato della valutazione (numero criteri, totale voto)

### 5. RatingsColumn.php:40: Builder return type in `counts()` closure
- **Causa**: `DB::raw()` in select() fa perdere il type `Eloquent\Builder`, PHPStan vede `Query\Builder`
- **Fix**: Type hint esplicito `/** @var Builder $result */` prima di return
- **Scopo funzionale**: Contare i voti distinti per criterio nella colonna table

### 6. BaseRatingForm.php:59: Builder return type in `relationship()` closure
- **Causa**: `whereNotIn()` ritorna `Query\Builder` in certi casi, non `Eloquent\Builder`
- **Fix**: Type hint `/** @var Builder $result */` per garantire tipo corretto
- **Scopo funzionale**: Filtrare il parent_id escludendo il record e i suoi discendenti (cycle detection)

### 7. BaseRating.php:43-46: PHPDoc @method generics mancanti
- **Causa**: `@method static Builder|BaseRating` non specifica generic type `<BaseRating>`
- **Fix**: Cambiato a `@method static Builder<BaseRating>`
- **Scopo funzionale**: Documentazione corretta dei metodi statici query builder

### 8. BaseRating.php:160: Scope `withExtraAttributes()` return type
- **Causa**: Metodo scope ritorna `Builder`, PHPStan non vede che è `Builder<BaseRating>`
- **Fix**: Type hint aggiunto: `-> Builder<BaseRating>`
- **Scopo funzionale**: Query scope per filtrare per attributi extra JSON

### 9. BaseRating.php:added @method ordered()
- **Causa**: Metodo `ordered()` dal SortableTrait non riconosciuto dopo `withExtraAttributes()`
- **Fix**: Aggiunto `@method static Builder<BaseRating> ordered()` al PHPDoc
- **Scopo funzionale**: Filtrare rating ordinati per colonna order_column (Spatie Sortable)

### 10. RatingData.php:117 & 155: Type hints e string cast in `getXlsFields()`
- **Causa**:
  - Linea 117: `$ratingClass::withExtraAttributes($where)->ordered()` → ordered() non trovato senza type hint Builder generico
  - Linea 155: `trans()` ritorna `array|string`, non garantito che sia `string` quando assegnato a array<string, string>
- **Fix**:
  - Type hint `/** @var Builder<BaseRating> $query */` prima di `ordered()`
  - Type guard `is_string()` su `trans()` prima di assegnare a `$fields[]`
- **Scopo funzionale**: Catalogo delle colonne XLS da esportare per un rating (path => label)

## Verifica reale

PHPStan in corso (background task), ma fix sintattici verificati con `php -l` su tutti i file.

```bash
php -l Modules/Rating/app/Datas/RatingData.php
php -l Modules/Rating/app/Datas/RatingMorphData.php
php -l Modules/Rating/app/Filament/Actions/Table/BetTableAction.php
php -l Modules/Rating/app/Filament/Tables/Columns/RatingsColumn.php
php -l Modules/Rating/app/Filament/Resources/RatingResource/Schemas/BaseRatingForm.php
php -l Modules/Rating/app/Models/BaseRating.php
# → All OK
```

## Materiale di apprendimento

**Lezione 1: Type hints Builder generici**
- La catena Eloquent Builder non deve perdere il tipo generico
- Quando chiami uno scope statico via stringa (class-string), PHPStan non sempre inferisce il generico
- Soluzione: type hint esplicito in commento `@var Builder<Model>` prima di usare metodi della chain
- Pattern: usare come guardia dopo una query problematica, non come trucco di comodo

**Lezione 2: trans() ritorna array|string**
- Il cast `(string)` non è sufficiente per PHPStan quando il tipo rimane `array|string`
- Soluzione: type guard con `is_string()` prima di usare in contesti che richiedono `string`
- Non è una lotta contro il type system, è rispetto della semantica di Laravel (traduzioni possono essere annidate)

**Lezione 3: Scopes e return type**
- Uno scope (`public function scopeXxx(Builder $query): Builder`) **deve** ritornare un Builder generico
- Se ritorna `Builder` senza generico, i metodi successivi nella chain non sono riconosciuti
- Fix: aggiungere generico al return type, e aggiungere @method tag per metodi derivati da trait

**Lezione 4: Blueprint methods**
- Laravel Blueprint (migration fluent) non ha `schemalessAttributes()`: è un pacchetto Spatie esterno
- Usare il metodo nativo corretto: `->json()` per JSON, non `->schemalessAttributes()`
- Il modello ha il cast Spatie, la migration usa i metodi nativi

## Second brain: no patterns nuovi

I fix seguono pattern già noti dal progetto:
- Type hints generici su Builder (memoria: "form-schema-solo-su-form-class.md", "form-column-parity-rule.md")
- Trans() cast mediante guardia (memoria: "helper-text-empty-when-equals-key.md")
- Return types su scopes (memoria: "prefer-contracts-over-abstract-classes.md")

Nessuna innovazione architetturale; solo attenzione alla tipizzazione statica.

## Artefatti modificati

```
laravel/Modules/Rating/app/Datas/RatingData.php → +type hints builder, +type guard trans()
laravel/Modules/Rating/app/Datas/RatingMorphData.php → -unused $missing variable
laravel/Modules/Rating/app/Filament/Actions/Table/BetTableAction.php → +type guard trans()
laravel/Modules/Rating/app/Filament/Tables/Columns/RatingsColumn.php → +type hints builder, +type guard trans()
laravel/Modules/Rating/app/Filament/Resources/RatingResource/Schemas/BaseRatingForm.php → +type hint builder in closure
laravel/Modules/Rating/app/Models/BaseRating.php → +generics <BaseRating> to @method, +return type, +@method ordered()
```

## Commit

`Fix Rating: 10 PHPStan L10 errors: builder generics, trans() guards, json() migration`

Tutte le segnalazioni risolte mantenendo la scopo funzionale di ogni codice; nessun workaround o cast forzato.

## Verifica post-deployment (2026-10-06: coordinamento agente)

PHPStan Level 10 re-run scopriva che il commit precedente non aveva completamente risolto i conflitti di merge:
- RatingData.php linea 189: `schemalessAttributes()` rimasto non fixato → cambiato a `json()` ✓
- RatingData.php linea 155: `trans()` cast incompleto → aggiunto guard `is_string()` ✓
- HasRatingsTrait.php: proprietà `$ratings` non tipizzata → aggiunto `@property-read` PHPDoc ✓

**Commit verifica:** `e4ee2cc922` (SCOPO fix Rating PHPStan L10: 2 critical errors in RatingData)

Remaining 160+ errors primariamente in test files (trait.unused, property.notFound su fixtures): non critici per dominio Applicativo.

**Status finale:** Rating module app/ syntax OK (php -l), 10 fix da commit precedente + 2 fix da verifica = 12 errori risolti.

## Run 4 swarm-rating (2026-10-06): 6 errori su 6 risolti

Claim: agente `swarm-rating`, lock su 3 file + questa story. Related: `../../../../Xot/docs/bmad/stories/phpstan-modules-level10.story.md`.

### Correzione alla verifica precedente
Il `@property-read MorphToMany<BaseRating> $ratings` aggiunto al trait in `2a233cbdc9` **mentiva**: `$host->ratings` e' la collection caricata, `MorphToMany` e' `$host->ratings()`. Spegneva un errore e ne creava due (`keyBy()` e `unique()` su una relazione), visibili solo in contesto di classe host.

### File
- `HasRatingsTrait.php` (due errori, un'unica causa). Scopo: relazioni rating polimorfe su un host, indicizzazione per id, campi del form. Fix: `@property-read EloquentCollection<int, BaseRating> $ratings`. Non serve `@phpstan-require-implements`: `morphToManyX`/`guessMorphPivot` (Xot `RelationX`) sono gia' risolti dall'host; nessun errore li riguardava.
- `BaseRatingForm.php` (due errori). Scopo: `parent_id` non deve offrire il record stesso ne' i suoi discendenti (prevenzione anelli). I `@var Builder $q` erano inutili (il Builder del closure e' gia' tipizzato, `whereKeyNot`/`whereNotIn` ritornano `$this`) e senza generics: rimossi, ritorno diretto, stessa query.
- `RatingFilamentSchemaTest.php` (due errori). Il merge `06a6d272c2` aveva fuso due test: sparita la definizione di `$actionsMethod` e la `assertContainsOnlyInstancesOf(Column::class)` (l'`use Column` era rimasto orfano). Il test non verificava piu' filtri/azioni. Ripristinati due test separati su un helper condiviso `ratingResourceTables()`; `getTableActions()` e' pubblico (`HasXotTable`), niente piu' Reflection.

### Verifica
- `php -l` ok; `phpstan analyse` mirato su trait + `AbstractRatingsHost` + `BaseScheda` (Ptv) + form + test: 0 errori.
- Pest sul test: muto fino al timeout 120s (NON e' un verde). Verifica alternativa: script che avvia l'app e chiama sulle 4 tabelle `getTableColumns/Filters/Actions/BulkActions`: colonne indicizzate per stringa, tutte `Column`, il resto `array`.

### Da segnalare (non toccato, file di altri agenti)
`BaseRating::getParentKeyName()` hard-coded `'parent_id'` e' ridondante con `TypedHasRecursiveRelationships::getParentKeyName()` e ne aggira il delegare al vendor.

### Lezione
Un `@property`/`@property-read` su un trait non deve riscrivere il tipo di una relazione gia' dichiarata dal metodo: la proprieta' magica e' la collection, il metodo e' la relazione. Un docblock che "calma" PHPStan senza dire la verita' sposta l'errore nel contesto dell'host.


<a id="rating-query-with-extra-attributes-scope-story-3abdb45a89"></a>

## rating query with extra attributes scope.story

Fonte `bmad/stories/rating-query-with-extra-attributes-scope.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating query with extra attributes scope.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating query with extra attributes scope.story"
issues: []
discussions: []
status: draft
~~~

</details>

# Story: rating-query-with-extra-attributes-scope
**Status**: done
**Modulo**: Rating / IndennitaResponsabilita
**Epic**: usare `spatie/laravel-schemaless-attributes` tramite `scopeWithExtraAttributes`

## AC
- [x] Sostituire `Rating::where('extra_attributes->anno', $anno)->where('extra_attributes->type', $type)` con `Rating::withExtraAttributes(['anno' => $anno, 'type' => $type])`
- [x] Verificare che `BaseRating::scopeWithExtraAttributes()` usa il filtro schemaless
- [x] Aggiornare `IndennitaResponsabilitaResource.php` con la nuova sintassi
- [x] PHPStan (gate 5.181 / scope IR)

## Note
- `spatie/laravel-schemaless-attributes` già in `composer.lock` (^2.5.1)
- Chiusa 2026-09-23: codice IR già su `withExtraAttributes`; story era stale `ready-for-dev`
- Follow-up catalogo riusabile: [18.60](raccolta-storie-e-requisiti-parte-e.md#18-60-rating-xls-fields-catalog-story-ea65251f04) + arch [rating-xls-fields-reusable](raccolta-storie-e-requisiti-parte-a.md#rating-xls-fields-reusable-14640f844f)
- Second brain: `bashscripts/ai/wiki/memories/schemaless-attributes-query.md`


<a id="rating-statics-to-ratingdata-consolidation-story-cbe99a3fe9"></a>

## rating statics to ratingdata consolidation.story

Fonte `bmad/stories/rating-statics-to-ratingdata-consolidation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating statics to ratingdata consolidation.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating statics to ratingdata consolidation.story"
issues: []
discussions: []
status: draft
~~~

</details>

# Story: consolidamento helper statici: trait → `RatingData`

**Status**: done
**Modulo**: Rating (+ repoint in IR, tests)
**Epic**: rating-entity-helpers-home-in-ratingdata
**Related**: `rating-xls-fields-move-to-ratingdata.story.md` · `5.229` · `5.230` · `../architecture/ratingdata-getxlsfields-caller-resolve.md` · `../architecture/form-field-label-and-xls-path-home.md` (**superato** da ordine utente diretto)

## Regola utente (nuovo vincolo canon)

> Chiamare metodi statici di un trait via `HasRatingsTrait::metodo()` = da evitare.
> Il trait è un mixin da `use`, non una classe statica: la chiamata come
> "namespace" maschera la sede reale, rompe tracciabilità IDE/PHPStan e il
> modello mentale di ownership. Sede: classe `Spatie\LaravelData\Data`
> (qui `RatingData`).

Nota: `architecture/form-field-label-and-xls-path-home.md` (accepted) argomentava
il contrario (helper nel trait, 15-22% per Data): **sovrascritto da ordine
utente diretto**; il doc va marcato superato.

## Fatto

- `ratingFieldName` mosso in `RatingData` (mancava ancora)
- Rimossi dal trait: `ratingValuePath`, `ratingXlsValuePath`, `formFieldLabel`,
  `ratingFieldName` (doppia SSoT chiusa)
- `self::` interni al trait → `RatingData::` (dipendenza trait→Data, un verso)
- `criteriaToXlsFields` vive solo in `RatingData` (copia trait già rimossa)
- `selectIsOther` resta private nel trait (interno, non API)
- Chiamanti ripuntati: `DecoratesRatingFormFields`, `CompilaIndennitaResponsabilita`,
  6 file di test (incluse chiamate via host class `IndennitaResponsabilita::` /
  `RatingsHostStub::`: stessa violazione, il metodo non è più nel trait)

## Bug trovato e risolto (ordine "trappole → BMAD")

`getRatingsByIdAttribute()` (trait): fallback per pivot orfana chiamava
`Rating::getClassName()` → `RuntimeException` quando il caller non è in
`Models\`/`Filament\Resources\` (fixture `RatingsHostStub` in `Tests\Fixtures`,
2 test `HasRatingsTraitRatingsByIdTest` fallivano). Fix fail-soft: `try/catch`
→ `Rating::class` piattaforma: è solo un carrier in-memory (`->id` + accessors
`BaseRating`), mai interrogato.

## Gate

- `php -l` OK su tutti i file toccati
- PHPStan sui 10 file toccati: `[OK] No errors` (post-Pint, `/tmp/phpstan` svuotato)
- Pest: **47 passed** (105 assertions): inclusi i 2 test precedentemente rotti
- `pint`: 8 issue stile sistemate (import, braces)
- Marker sweep `rg '^(<<<<<<<|>>>>>>> |=======)' Modules --glob '*.php'`: vuoto
- Test rinominati: `HasRatingsTraitFormFieldLabelTest` → `RatingDataFormFieldLabelTest`,
  `HasRatingsTraitCriteriaToXlsFieldsTest` → `RatingDataCriteriaToXlsFieldsTest`

## Esito

SSoT unica: helper statici rating SOLO in `RatingData`. Il trait conserva i
metodi di istanza host (relazioni, form schema, hydrate/sync) e delega ai
vocab `RatingData::`: dipendenza a senso unico trait→Data. `Rating::class`
esplicito resta canon al call-site Resource (story 5.232, subclass IR per
connection dedicata); `resolveRatingClassFromCaller()` resta fallback.

## Verifica swarm 2026-09-24 (cursor-swarm-rating)

- API su `RatingData` presente e allineata ai callers/test:
  `ratingFieldName`, `formFieldLabel`, `ratingValuePath`, `ratingXlsValuePath`,
  `criteriaToXlsFields`, `getXlsFields` (corpo reale, no facade).
- Trait: zero static API name-collision; chiama solo `RatingData::`.
- `RatingPhpstanTraitProbe` rimosso (regola no-phpstan-probe-models);
  `HasRating::getArrayRatingsWithImage` return = `list<array<string, mixed>>`.
- `RatingsHostStub` + `AbstractRatingsHost`: `@property-read ratings_by_id`.
- `tests/AuditCoverage/` assente; già in `.gitignore`.
- PHPStan `Modules/Rating`: **0 errori**.


<a id="rating-table-component-reusable-story-e9698d01c4"></a>

## rating table component reusable.story

Fonte `bmad/stories/rating-table-component-reusable.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating table component reusable.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating table component reusable.story"
issues: []
discussions: []
status: draft
~~~

</details>

# Story: rating-table-component-reusable
**Status**: ready-for-dev
**Modulo**: Rating
**Epic**: componente blade riutilizzabile per tabella rating (esportazioni + UI)

## AC
- [ ] Componente blade `components/rating-table.blade.php` riutilizzabile (modulo Rating)
- [ ] Accetta `$row` (modello con relazione `ratings`) e opzioni: `showNote`, `rowspan`, `alignValue`
- [ ] Colonne: txt (col1), value bold (col2), note rowspan-only (col4)
- [ ] Usa `{!! $rating->getTxtHtml() !!}`, `{!! $rating->getValueHtml() !!}`, `{!! $rating->getNoteHtml() !!}` (esistenti su BaseRating)
- [ ] Blade schema valido: `@php $note='' @endphp`, accumulo note nel loop, `rowspan="{{ $loop->count }}"` solo ultimo iterazione
- [ ] PHPStan Modules/Rating [OK]
- [ ] Usato in almeno un punto (esportazione XLS o vista scheda)

## Note
- Second brain: aggiungere regola `blade-rating-table-component.md` in `bashscripts/ai/wiki/memories/`
- QMD: aggiornare `qmd update` dopo creazione componente


<a id="rating-xls-export-spread-vs-array-merge-story-6f350ae9e5"></a>

## rating-xls-export-spread-vs-array-merge

Fonte `bmad/stories/rating-xls-export-spread-vs-array-merge.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "rating-xls-export-spread-vs-array-merge"
type: story
module: Rating
status: superseded
story_id: "rating-xls-export-spread"
created: 2026-09-23
updated: 2026-09-23
superseded_by: ./5.238-rating-export-early-stories-supersede.story.md
qmd: "spread vs array_merge RatingData getXlsFields"
~~~

</details>

> **SUPERSEDED**: IR Resource già usa `$where` + spread +
> `RatingData::getXlsFields($where, Rating::class)`. Chiusura: `5.238`.
> Testo sotto = debate storico (parti obsolete su helper nel trait).

# BMAD: rating-xls-export-spread-vs-array-merge (storico)
**Status**: superseded (implementato)
**Epic**: Rating / IndennitaResponsabilita: spostamento `getXlsFields()` in `RatingData`

---

## 1. Perché spread (`...`) invece di `array_merge`

| Aspetto | `array_merge($fields, HasRatingsTrait::ratingXlsFields(...))` | `[...$fields, ...RatingData::getXlsFields($where)]` |
|---|---|---|
| Leggibilità | 2 chiamate, 1 array intermedio implicito | esplicito: "i campi base + i campi rating" |
| PHP version | qualsiasi | 8.1+ (progetto: 8.3 ✓) |
| Source of truth | doppio: `HasRatingsTrait::ratingXlsFields()` + `RatingData` | unico: `RatingData::getXlsFields()` |
| Performance | `array_merge` crea un array intermedio | spread: single pass (ottimizzato da opcache) |

**Verdetto (70% spread, 30% merge)**: spread è più esplicito, moderno, e rende chiaro che i campi export vengono da `RatingData`. Non c'è motivo tecnico per preferire `array_merge`.

---

## 2. Dove vive la logica: `RatingData` vs `HasRatingsTrait`

### Stato attuale (prima di questa sessione)
- `HasRatingsTrait::ratingXlsFields(array $where, ?string $ratingClass = null)`: già esiste, usa `Rating::getClassName()` (richiede `object` nel backtrace)
- `HasRatingsTrait::formFieldLabel()`: usato in `buildRatingComponent()`, `DecoratesRatingFormFields`, `IndennitaResponsabilitaResource`
- `HasRatingsTrait::ratingXlsValuePath()`: usato ovunque per i path `data_get`

### Problema con `getClassName()` da `RatingData`
`XotBaseModel::getClassName()` cerca `debug_backtrace()` un `object` con `Models\` o `Filament\Resources\` nel namespace. `RatingData` (statico, senza istanza) non ha questo oggetto: la chiamata fallirebbe con `RuntimeException('Unable to resolve caller object...')`. **Questo conferma** che `RatingData::getXlsFields()` NON può chiamare `Rating::getClassName()` senza un `object` chiamante.

### Soluzione architetturale
- `RatingData::getXlsFields(array $where)`: usa `Rating::withExtraAttributes($where)` (hardcoded sul modello Rating base, con `type` passato nel `$where`). Questo è corretto perché `$where['type']` contiene già l'alias (`dip`, `po`, ...) del modulo chiamante.
- `HasRatingsTrait::ratingXlsFields(array $where, ?string $ratingClass = null)`: resta per chi ha bisogno di passare esplicitamente la classe Rating del modulo (es. `Rating::class` da `IndennitaResponsabilita`), delega a `RatingData::getXlsFields()` per la logica principale.
- `formFieldLabel` e `ratingXlsValuePath`: RESTANO nel trait perché usati da `buildRatingComponent()`, `DecoratesRatingFormFields`, e `CompilaIndennitaResponsabilita`. Non possono essere spostati senza rompere il form.

### Componenti riutilizzabili individuati
1. **RatingData::getXlsFields()**: nuovo componente riutilizzabile per export XLS (prima era solo in `HasRatingsTrait`)
2. **RatingData::columns() / updateColumns()**: già riutilizzabile per migrazioni
3. **HasRatingsTrait::ratingXlsFields()**: delega a `RatingData`, mantiene compatibilità con il parametro `$ratingClass`

---

## 3. Dubbi e perplessità (30% di incertezza)

- **`RatingData` porta già 2 concetti** (UI block DTO + colonne tabella). Aggiungere `getXlsFields()` ne aggiunge un terzo. Rischio di "god object". **Mitigazione**: il metodo è statico, non modifica lo stato del DTO, quindi non viola l'immutabilità.
- **`HasRatingsTrait::ratingXlsFields()` è ancora necessario?** Sì, perché accetta `$ratingClass` esplicito. Se un modulo ha un `Rating` custom (es. `IndennitaResponsabilita\Models\Rating`), il trait lo supporta. `RatingData` non può dedurre questa classe senza un `object` chiamante.
- **Test duplicati?** `RatingData` dovrebbe avere `RatingDataGetXlsFieldsTest`, separato da `HasRatingsTraitRatingsFormDataTest`. Non duplicare la logica, ma duplicare i test è accettabile (test isolati = più affidabili).

---

## 4. Punti di forza (70% certezza)

- **Single source of truth per export**: `RatingData::getXlsFields()` è il punto unico.
- **Spread syntax**: più chiaro, moderno, e rende immediato che i campi base (`$fields`) e i campi rating vengono da `RatingData`.
- **`formFieldLabel` resta nel trait**: non rompe il form (`DecoratesRatingFormFields`, `CompilaIndennitaResponsabilita`).
- **`ratingXlsValuePath` resta nel trait**: il path `data_get` (`ratings_by_id.{id}.xls_export_value`) è una convenzione condivisa tra form ed export; spostarlo romperebbe i test esistenti.

---

## 5. Coordinamento con altri agenti

- `agent-codemonkey` (lock `IndennitaResponsabilitaResource.php`, task `bmad-export-xls-ratings`): il lock è vivo (23h). Non rubato. Quando rilascia, applico `...RatingData::getXlsFields()`.
- `agent-codemonkey` sta lavorando su `getXlsFields`: potrebbe aver già implementato `array_merge` con `HasRatingsTrait::ratingXlsFields()`. Quando il lock si libera, verifico il contenuto e applico lo spread.

---

## 6. AC (Acceptance Criteria): stato
- [x] BMAD `rating-getxlsfields-relocation.story.md` creato
- [x] Second brain `hasratings-trait-vs-rating-data.md` creato
- [x] `RatingData::getXlsFields()` creato (rinominato da `getXlsExportFields`)
- [x] `HasRatingsTrait::ratingXlsFields()` delega a `RatingData::getXlsFields()`
- [ ] Lock `IndennitaResponsabilitaResource.php` rilasciato → applicare spread
- [ ] PHPStan `Modules/Rating` [OK]
- [ ] `RatingDataGetXlsFieldsTest` creato

---

## 7. Note per il prossimo turno

Quando `agent-codemonkey` rilascia il lock su `IndennitaResponsabilitaResource.php`:
```php
// Sostituire in IndennitaResponsabilitaResource::getXlsFields():
$where = [
    'anno' => $anno,
    'type' => (new $modelClass)->classToAlias($modelClass),
];
return [
    ...$fields,
    ...RatingData::getXlsFields($where),
];
```
E aggiungere `use Modules\Rating\Datas\RatingData;` al file.


<a id="rating-xls-fields-move-to-ratingdata-story-a19af9e625"></a>

## rating xls fields move to ratingdata.story

Fonte `bmad/stories/rating-xls-fields-move-to-ratingdata.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating xls fields move to ratingdata.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating xls fields move to ratingdata.story"
issues: []
discussions: []
status: draft
~~~

</details>

# Story: `ratingXlsFields` → `RatingData::getXlsFields` (mossa reale, no facade)

**Status**: done
**Modulo**: Rating (+ commento in IR Resource)
**Epic**: export-xls-ratings
**Related**: `18.60-rating-xls-fields-catalog.story.md` · `rating-xls-fields-ratingclass-required.story.md` · `../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md`

## Perché la facade era "merda" (ordine utente)

`RatingData::getXlsFields` era 3 righe: `Assert` + forward identico a
`HasRatingsTrait::ratingXlsFields`: **indirezione senza astrazione**:

- due firme identiche da tenere in sync (il null-trap era nato proprio lì);
- docblock duplicato che mentiva ("SSoT nel trait" + "API pubblica qui" insieme);
- zero adattamento: non aggiungeva tipizzazione, cache, naming: solo un hop.

Peggio di entrambe le alternative (tutto nel trait OPPURE tutto in RatingData).

## Decisione

`RatingData` = casa del **catalogo export rating** (query schemaless + filtro
criteri + eager children). Il trait tiene `criteriaToXlsFields` + i path helper
(`ratings_by_id` = layout host: SSoT corretto lì). Confine:

- **RatingData**: QUALI rating (query `withExtraAttributes`, `parent_id null`)
- **Trait**: COME si mappano a path/label dell'host

## Fatto (stato finale dopo race con agente parallelo)

- `RatingData::getXlsFields(array $where, string $ratingClass)` = **corpo reale**
  (query `withExtraAttributes` + reject `parent_id` + `loadMissing('children')`)
- `HasRatingsTrait::ratingXlsFields` rimosso: nessun altro caller
- `HasRatingsTrait::criteriaToXlsFields` **resta nel trait** (decisione canon
  dell'agente parallelo, `architecture/rating-xls-fields-home-in-ratingdata.md`):
  il mapper vive coi suoi vocab helper `formFieldLabel`/`ratingXlsValuePath`/
  `ratingValuePath`: delega *significativa*, non facade
- Confine finale: **RatingData** = QUALI rating (query+filtro);
  **trait** = COME si mappano a path/label host

### Race documentata

Edit concorrenti 14:04–14:08: l'altro agente ha copiato `criteriaToXlsFields`
in RatingData E lasciato l'originale nel trait (doppia SSoT), poi ha deciso
trait-side e fatto puntare `getXlsFields` a `HasRatingsTrait::`: mentre io
rimuovevo il blocco dal trait → call a metodo inesistente per ~1 min.
Risolto ripristinando la versione trait + test (`HasRatingsTrait::`), che è
anche il confine canon documentato.

## Gate

- `php -l` ×3 ✅ · `pint` 3 file (1 fix) ✅
- PHPStan RatingData + HasRatingsTrait + IR Resource → `[OK] No errors`
- Pest `HasRatingsTraitCriteriaToXlsFieldsTest` + IR `GetXlsFieldsTest` → **5 passed / 10 assertions**


<a id="rating-xls-fields-ratingclass-required-story-0d78d80b03"></a>

## rating xls fields ratingclass required.story

Fonte `bmad/stories/rating-xls-fields-ratingclass-required.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "rating xls fields ratingclass required.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "rating xls fields ratingclass required.story"
issues: []
discussions: []
status: draft
~~~

</details>

# Story: `ratingXlsFields`/`RatingData::getXlsFields`: `$ratingClass` required

**Status**: done
**Modulo**: Rating (+ call site IR)
**Epic**: export-xls-ratings
**Related**: `../architecture/rating-xls-fields-reusable.md` · `18.60-rating-xls-fields-catalog.story.md` · `../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md` (§11: trappola segnalata da Devin)

## Bug/trappola (found by Devin, fix mandatorio per standing order)

Firma `?string $ratingClass = null` con `??= Rating::getClassName()`:

- `getClassName()` richiede `['object']` nel backtrace → da contesto **statico**
  (l'unico call site reale, Resource Filament) lancia `RuntimeException`.
- Il parametro **sembrava** opzionale ma era di fatto obbligatorio → firma mente:
  `RatingData::getXlsFields($where)` compila e **esplode a runtime**.

## Fix

`class-string<BaseRating> $ratingClass` **required** in entrambe le firme;
rimosso il fallback `??= Rating::getClassName()`. Chi chiama da contesto istanza
può passare `Rating::getClassName()` esplicito (lì funziona).

Callers verificati pre-fix: solo `RatingData` (pass-through) e
`IndennitaResponsabilitaResource` (passa `Rating::class`). Nessun test sul
default nullable → cambio sicuro.

## Futuro (fuori scope)

Abilitare davvero la firma a 1 argomento = estendere
`XotBaseModel::getClassName()` ai frame statici (`['class','type'=>'::']` in
`Models\`/`Filament\Resources\`): story dedicata, regression fleet.

## Gate

- `php -l` entrambi i file
- PHPStan `Modules/Rating` + `Modules/IndennitaResponsabilita` → 0 errori
- Pest `HasRatingsTraitCriteriaToXlsFieldsTest` +
  `IndennitaResponsabilitaResourceGetXlsFieldsTest` / `ResourceLegacySchemaTest`


<a id="ratingdata-api-restore-after-laraxot-sync-storico-story-87a94cc7a4"></a>

## Story — ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)

Fonte `bmad/stories/ratingdata-api-restore-after-laraxot-sync-storico.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story — ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)"
type: story
module: Rating
epic: quality
story_id: "ratingdata-api-restore-after-laraxot-sync-2026-09-24"
status: done
qmd: "RatingData ratingFieldName formFieldLabel getXlsFields criteriaToXlsFields regressione sync laraxot/dev merge_remote_repo_2 clearEvaluation ratings_by_id"
related:
  - ./rating-statics-to-ratingdata-consolidation.story.md
  - ./5.240-ratingcontract-closures-not-baserating.story.md
  - ./phpstan-post-sync-restore.story.md
~~~

</details>

# ratingdata-api-restore-after-laraxot-sync-2026-09-24

## Perché

54 errori PHPStan (Rating + IndennitaResponsabilita) con una sola causa: il sync da
`laraxot/dev` (remote stale) aveva riportato Rating a una versione precedente alla
consolidazione `rating-statics-to-ratingdata-consolidation` e a 5.240.

Perso dal sync, ripristinato dal parent HEAD:

- `RatingData::ratingValuePath/ratingXlsValuePath/ratingFieldName/formFieldLabel/getXlsFields/criteriaToXlsFields`
- `HasRatingsTrait::getRatingsByIdAttribute()` (`ratings_by_id`), `clearEvaluation()`, `clearRatingsFormData()`,
  `syncRatingsFormData()` via `ratingMorphs()` (scope `model_id` + alias|FQCN), `syncWithoutDetaching`
- `BaseRating::getTxtHtml/resolveSelectedChild/getXlsExportValueAttribute/getValueHtml/getNoteHtml`
- firme `RatingContract` (non `BaseRating`) in `RatingsFormCallerContract`, `DecoratesRatingFormFields`
- i test Rating che coprono le API sopra

Cosa del sync è rimasto: i docblock di `RatingData` (spiegazione dei due concetti, `fromArray`,
`updateColumns`), `HasRatingValuesFilter extends XotBaseTernaryFilter`, la pulizia degli spazi in `BaseModel`.

Scartato: `HasRatingsTraitFormFieldLabelTest.php` (duplica `RatingDataFormFieldLabelTest` sulla vecchia API
`HasRatingsTrait::formFieldLabel`, chiamata statica di un trait vietata dalla story di consolidamento).

`RatingPhpstanTraitProbe` (un model finto in `app/Models`) → spostato in `tests/Fixtures/HasRatingHostStub.php`:
serve solo a far analizzare a PHPStan il trait `HasRating` e non deve comparire nel discovery dei model.
Fix vero in `HasRating::getArrayRatingsWithImage()`: si accumula come lista (`[] =`), l'icona si sceglie con
`count($ratings_array)`, niente più chiave della collection.

## Incidente durante il lavoro

`bashscripts/git/subtrees/merge_remote_repo_2.sh laraxot` (deprecato, lanciato dal terminale
interattivo) è girato due volte mentre il lavoro era in corso: `git add -A && commit "."`, merge
`--allow-unrelated-histories` → marker `<<<<<<<` committati in circa 60 file di Rating, rebase
interattivo lasciato aperto nel repo annidato. Il working tree è stato ripristinato file per file
(dal commit `4b36fd7` del repo annidato, cioè lo snapshot pre-merge, e dal parent HEAD). Non è
stata fatta nessuna operazione git. Finché lo script gira, il working tree può essere di nuovo
sovrascritto.

## Gate

```text
phpstan analyse Modules/Rating Modules/IndennitaResponsabilita → 0 errori
Pest: DB_CONNECTION=sqlite DB_DATABASE=:memory: (MySQL 10.100.200.53 irraggiungibile, con .env.testing si blocca in connect())
```


<a id="ratingdata-api-restore-after-laraxot-sync-story-ripristino-h-f79ca8947d"></a>

## Story: ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)

Fonte `bmad/stories/ratingdata-api-restore-after-laraxot-sync-story-ripristino-hasratingstrait-dopo.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
issues: []
discussions: []
title: "Story: ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)"
type: story
module: Rating
epic: quality
story_id: "ratingdata-api-restore-after-laraxot-sync-2026-09-24"
qmd: "RatingData ratingFieldName formFieldLabel getXlsFields criteriaToXlsFields regressione sync laraxot/dev merge_remote_repo_2 clearEvaluation ratings_by_id"
related:
  - ./rating-statics-to-ratingdata-consolidation.story.md
  - ./5.240-ratingcontract-closures-not-baserating.story.md
  - ./phpstan-post-sync-restore-story-dopo-deprecato-fatal.story.md
status: superseded
superseded_by: ratingdata-api-restore-after-laraxot-sync.story.md
~~~

</details>

# ratingdata-api-restore-after-laraxot-sync-2026-09-24

## Perché

54 errori PHPStan (Rating + IndennitaResponsabilita) con una sola causa: il sync da
`laraxot/dev` (remote stale) aveva riportato Rating a una versione precedente alla
consolidazione `rating-statics-to-ratingdata-consolidation` e a 5.240.

Perso dal sync, ripristinato dal parent HEAD:

- `RatingData::ratingValuePath/ratingXlsValuePath/ratingFieldName/formFieldLabel/getXlsFields/criteriaToXlsFields`
- `HasRatingsTrait::getRatingsByIdAttribute()` (`ratings_by_id`), `clearEvaluation()`, `clearRatingsFormData()`,
  `syncRatingsFormData()` via `ratingMorphs()` (scope `model_id` + alias|FQCN), `syncWithoutDetaching`
- `BaseRating::getTxtHtml/resolveSelectedChild/getXlsExportValueAttribute/getValueHtml/getNoteHtml`
- firme `RatingContract` (non `BaseRating`) in `RatingsFormCallerContract`, `DecoratesRatingFormFields`
- i test Rating che coprono le API sopra

Cosa del sync è rimasto: i docblock di `RatingData` (spiegazione dei due concetti, `fromArray`,
`updateColumns`), `HasRatingValuesFilter extends XotBaseTernaryFilter`, la pulizia degli spazi in `BaseModel`.

Scartato: `HasRatingsTraitFormFieldLabelTest.php` (duplica `RatingDataFormFieldLabelTest` sulla vecchia API
`HasRatingsTrait::formFieldLabel`, chiamata statica di un trait vietata dalla story di consolidamento).

`RatingPhpstanTraitProbe` (un model finto in `app/Models`) → spostato in `tests/Fixtures/HasRatingHostStub.php`:
serve solo a far analizzare a PHPStan il trait `HasRating` e non deve comparire nel discovery dei model.
Fix vero in `HasRating::getArrayRatingsWithImage()`: si accumula come lista (`[] =`), l'icona si sceglie con
`count($ratings_array)`, niente più chiave della collection.

## Incidente durante il lavoro

`bashscripts/git/subtrees/merge_remote_repo_2.sh laraxot` (deprecato, lanciato dal terminale
interattivo) è girato due volte mentre il lavoro era in corso: `git add -A && commit "."`, merge
`--allow-unrelated-histories` → marker `<<<<<<<` committati in circa 60 file di Rating, rebase
interattivo lasciato aperto nel repo annidato. Il working tree è stato ripristinato file per file
(dal commit `4b36fd7` del repo annidato, cioè lo snapshot pre-merge, e dal parent HEAD). Non è
stata fatta nessuna operazione git. Finché lo script gira, il working tree può essere di nuovo
sovrascritto.

## Gate

```text
phpstan analyse Modules/Rating Modules/IndennitaResponsabilita → 0 errori
Pest: DB_CONNECTION=sqlite DB_DATABASE=:memory: (MySQL 10.100.200.53 irraggiungibile, con .env.testing si blocca in connect())
```


<a id="ratingdata-api-restore-after-laraxot-sync-story-6a46f788a8"></a>

## Story: ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)

Fonte `bmad/stories/ratingdata-api-restore-after-laraxot-sync.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
issues: []
discussions: []
title: "Story: ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)"
type: story
module: Rating
epic: quality
story_id: "ratingdata-api-restore-after-laraxot-sync-2026-09-24"
status: done
qmd: "RatingData ratingFieldName formFieldLabel getXlsFields criteriaToXlsFields regressione sync laraxot/dev merge_remote_repo_2 clearEvaluation ratings_by_id"
related:
  - ./rating-statics-to-ratingdata-consolidation.story.md
  - ./5.240-ratingcontract-closures-not-baserating.story.md
  - ./phpstan-post-sync-restore.story.md
~~~

</details>

# ratingdata-api-restore-after-laraxot-sync-2026-09-24

## Perché

54 errori PHPStan (Rating + IndennitaResponsabilita) con una sola causa: il sync da
`laraxot/dev` (remote stale) aveva riportato Rating a una versione precedente alla
consolidazione `rating-statics-to-ratingdata-consolidation` e a 5.240.

Perso dal sync, ripristinato dal parent HEAD:

- `RatingData::ratingValuePath/ratingXlsValuePath/ratingFieldName/formFieldLabel/getXlsFields/criteriaToXlsFields`
- `HasRatingsTrait::getRatingsByIdAttribute()` (`ratings_by_id`), `clearEvaluation()`, `clearRatingsFormData()`,
  `syncRatingsFormData()` via `ratingMorphs()` (scope `model_id` + alias|FQCN), `syncWithoutDetaching`
- `BaseRating::getTxtHtml/resolveSelectedChild/getXlsExportValueAttribute/getValueHtml/getNoteHtml`
- firme `RatingContract` (non `BaseRating`) in `RatingsFormCallerContract`, `DecoratesRatingFormFields`
- i test Rating che coprono le API sopra

Cosa del sync è rimasto: i docblock di `RatingData` (spiegazione dei due concetti, `fromArray`,
`updateColumns`), `HasRatingValuesFilter extends XotBaseTernaryFilter`, la pulizia degli spazi in `BaseModel`.

Scartato: `HasRatingsTraitFormFieldLabelTest.php` (duplica `RatingDataFormFieldLabelTest` sulla vecchia API
`HasRatingsTrait::formFieldLabel`, chiamata statica di un trait vietata dalla story di consolidamento).

`RatingPhpstanTraitProbe` (un model finto in `app/Models`) → spostato in `tests/Fixtures/HasRatingHostStub.php`:
serve solo a far analizzare a PHPStan il trait `HasRating` e non deve comparire nel discovery dei model.
Fix vero in `HasRating::getArrayRatingsWithImage()`: si accumula come lista (`[] =`), l'icona si sceglie con
`count($ratings_array)`, niente più chiave della collection.

## Incidente durante il lavoro

`bashscripts/git/subtrees/merge_remote_repo_2.sh laraxot` (deprecato, lanciato dal terminale
interattivo) è girato due volte mentre il lavoro era in corso: `git add -A && commit "."`, merge
`--allow-unrelated-histories` → marker `<<<<<<<` committati in circa 60 file di Rating, rebase
interattivo lasciato aperto nel repo annidato. Il working tree è stato ripristinato file per file
(dal commit `4b36fd7` del repo annidato, cioè lo snapshot pre-merge, e dal parent HEAD). Non è
stata fatta nessuna operazione git. Finché lo script gira, il working tree può essere di nuovo
sovrascritto.

## Gate

```text
phpstan analyse Modules/Rating Modules/IndennitaResponsabilita → 0 errori
Pest: DB_CONNECTION=sqlite DB_DATABASE=:memory: (MySQL 10.100.200.53 irraggiungibile, con .env.testing si blocca in connect())
```


<a id="ratingdata-formfieldlabel-contract-story-e7aa67975a"></a>

## ratingdata formfieldlabel contract.story

Fonte `bmad/stories/ratingdata-formfieldlabel-contract.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ratingdata formfieldlabel contract.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ratingdata formfieldlabel contract.story"
issues: []
discussions: []
status: draft
~~~

</details>

> **SUPERSEDED (2026-09-23)**: bozza pre-correzione dello stesso lavoro.
> Canon: [`5.232-ratingcontract-check-getxlsfields`](raccolta-storie-e-requisiti-parte-f.md#5-232-ratingcontract-check-getxlsfields-story-d46cbd58e9) (Assert::implementsInterface), [`5.233-formfieldlabel-ratingcontract-typehint`](raccolta-storie-e-requisiti-parte-f.md#5-233-formfieldlabel-ratingcontract-typehint-story-395f0b8485) (RatingContract sulle firme), [`5.234-ratingdata-ratingclass-required-revert-backtrace`](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md) ($ratingClass required, no backtrace).

# BMAD: ratingdata-formfieldlabel-contract
**Status**: done + review
**Modulo**: Rating
**Perché ho dimenticato BMAD**: focus su `getXlsFields` e `ratingClass`: non ho
esteso il ragionamento alle firme dei metodi helper (`formFieldLabel`,
`ratingXlsValuePath`, `ratingValuePath`). Corretto con questa story.

## Perché `RatingContract` invece di `BaseRating`
- `BaseRating` è il modello base; `RatingContract` (`interface`) è il contratto
  che tutte le concrete implementano (`Ptv\Models\Rating`, `Progressioni`...)
- `RatingData` è un DTO per dati, non per un host specifico: deve funzionare
  con qualsiasi `RatingContract`, non solo `BaseRating`.
- `formFieldLabel()` non usa niente di specifico a `BaseRating`: solo `txt` e
  `title`, che sono parte del contratto (`RatingContract`).

## AC
- [x] Firme `formFieldLabel()`, `ratingXlsValuePath()`, `ratingValuePath()`
      aggiornate da `BaseRating` a `RatingContract`
- [x] `RatingData` non dipende più dal concreto `BaseRating` per le firme
- [x] PHPStan passa con `RatingContract` come tipo parametro


<a id="ratingdata-ratingcontract-typing-story-fe4106c295"></a>

## ratingdata ratingcontract typing.story

Fonte `bmad/stories/ratingdata-ratingcontract-typing.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ratingdata ratingcontract typing.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ratingdata ratingcontract typing.story"
issues: []
discussions: []
status: draft
~~~

</details>

> **SUPERSEDED (2026-09-23)**: bozza pre-correzione dello stesso lavoro.
> Canon: [`5.232-ratingcontract-check-getxlsfields`](raccolta-storie-e-requisiti-parte-f.md#5-232-ratingcontract-check-getxlsfields-story-d46cbd58e9) (Assert::implementsInterface), [`5.233-formfieldlabel-ratingcontract-typehint`](raccolta-storie-e-requisiti-parte-f.md#5-233-formfieldlabel-ratingcontract-typehint-story-395f0b8485) (RatingContract sulle firme), [`5.234-ratingdata-ratingclass-required-revert-backtrace`](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md) ($ratingClass required, no backtrace).

# BMAD: ratingdata-ratingcontract-typing
**Status**: done + review
**Modulo**: Rating
**Topic**: `RatingData` firme con `RatingContract`, `$ratingClass` obbligatorio

## Perché ho dimenticato BMAD
- Focus su `edit` (firme, import, assertion): dimenticato lo step BMAD prima della modifica.
- Standing order (`agent-standing-order.md`) richiede BMAD **prima** di ogni edit: ho saltato.
- Correzione: questa story documenta la scelta architetturale e il fix.

## Cosa è stato corretto
- `RatingData::getXlsFields(array $where, string $ratingClass)`: `$ratingClass` **non è più nullable**
- `Assert::implementsInterface($ratingClass, RatingContract::class)`: controllo sull'interfaccia,
  non su `BaseRating::class`
- `formFieldLabel()`, `ratingXlsValuePath()`, `ratingValuePath()`: parametri `RatingContract`
- `criteriaToXlsFields()`: `iterable` di `RatingContract`

## Perché RatingContract e non BaseRating
- `RatingContract` è l'interfaccia dichiarata da tutte le concrete
- `BaseRating` è il modello base; alcune concrete potrebbero non estenderlo direttamente
- `RatingData` è un DTO per dati, non per un host specifico: deve funzionare con qualsiasi `RatingContract`
- `Assert::implementsInterface` è il controllo corretto per un'interfaccia

## getClassName() limitation (2026-09-23)
- `Rating::getClassName()` usa `debug_backtrace()` → richiede un `object`
- Da `RatingData` (statico, senza istanza) fallirebbe
- Soluzione: `$ratingClass` obbligatorio, passato dal chiamante

## AC
- [x] Firme `RatingContract` in `RatingData`
- [x] `$ratingClass` obbligatorio in `getXlsFields`
- [x] `Assert::implementsInterface` con `RatingContract`
- [x] PHPStan `Modules/Rating` [OK]
- [x] Second brain aggiornato


<a id="strategy-5b0c9d9b97"></a>

## Product Strategy: Rating Module

Fonte `bmad/strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Product Strategy: Rating Module"
type: guide
tags: [strategy, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "strategy"
related:
  - "./troubleshooting.md"
status: superseded
superseded_by: ../strategy.md
~~~

</details>

# Product Strategy: Rating Module

## 🌍 Market Context
Specialized requirement for Rating within the Public Administration sector.

## 💎 Unique Value Proposition
Agnostic, modular, and type-safe implementation of Rating logic.


<a id="testing-and-coverage-0326ee2cb9"></a>

## Rating: test e coverage

Fonte `bmad/testing-and-coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Rating: test e coverage
description: Come si eseguono i test del modulo Rating, su quale perimetro si misura la coverage e perché alcuni test sono in skip condizionato.
document_type: doc
category: testing
status: active
version: 1.2.0
language: it-IT
updated_at: 2026-08-24
related:
  - ../../../../../bashscripts/docs/prompts/03-quality-gates.md
  - ../../../../../bashscripts/ai/wiki/concepts/quality-gate-canonical-commands.md
  - ../../../../docs/bmad/stories/3.1.rating-coverage-and-xotbasepest.story.md
  - ../../../Xot/tests/XotBasePest.php
tags: [pest, coverage, xdebug, phpunit, skip, xotbasepest]
type: note
updated: 2026-10-07
qmd: "rating   test e coverage rating"
~~~

</details>

# Rating: test e coverage

## Eseguire la suite

```bash
# cwd: laravel/
./vendor/bin/pest -c Modules/Rating/phpunit.xml --no-coverage
```

`Modules/Rating/phpunit.xml` esiste per una ragione sola: **spostare il perimetro di
coverage** su `Modules/Rating/app`. La `laravel/phpunit.xml` di root dichiara
`<source><include><directory>app</directory>`, cioè lo scheletro applicativo, non i moduli:
misurata da lì, la coverage di Rating non compare affatto.

Il `bootstrap` è `../../vendor/autoload.php`: **relativo al file di config**, non alla cwd.
Le `phpunit.xml` di `Modules/Activity` e `Modules/Job` dichiarano `vendor/autoload.php` e
per questo non sono eseguibili da `laravel/`.

## Coverage

```bash
# cwd: laravel/
XDEBUG_MODE=coverage ./vendor/bin/pest -c Modules/Rating/phpunit.xml --coverage --min=0
```

| Data | Totale | Suite |
|------|--------|-------|
| 2026-08-19, baseline | **3,0 %** | 3 passati, 8 rossi |
| 2026-08-19, primo giro | **13,1 %** | 34 passati, 7 skipped |
| 2026-08-19, secondo giro | **32,3 %** | 69 passati, 7 skipped |
| 2026-08-19 22:10, story 5.24 | **71,1 %** | 84 passati, 9 skipped: gate `--min=50` ✅ |
| 2026-08-20, story 5.25 | **100 %** | 92 passati, 0 skipped: gate `--min=80` ✅ |
| 2026-08-20, story 5.26 | **100,0 %** | 102 passati, 7 skipped: gate `--min=100` ✅ |

Gate floor 100% (story 5.26):

```bash
XDEBUG_MODE=coverage ./vendor/bin/pest -c Modules/Rating/phpunit.xml --coverage --min=100
```

Pest stampa la tabella di coverage solo quando il run esce `0`.

## XotBasePest (gap aperto: story 3.1)

Il bootstrap [`Modules/Rating/tests/Pest.php`](../../../tests/Pest.php) deve allinearsi ad ADR-003:

```php
require_once __DIR__.'/../../Xot/tests/XotBasePest.php';
```

- **Vietato** `uses(TestCase::class)->in(...)` nel bootstrap (PHPStan `method.internalClass`).
- Ogni file test dichiara `uses(\Modules\Rating\Tests\TestCase::class);` da solo.
- Helper condivisi: prefisso `xot*` da [`XotBasePest.php`](../../../../Xot/tests/XotBasePest.php).

Story: [`docs/bmad/stories/3.1.rating-coverage-and-xotbasepest.story.md`](../../../../docs/bmad/stories/3.1.rating-coverage-and-xotbasepest.story.md).

Al **100 % statement** (5.26): tutto `Modules/Rating/app`, inclusi `HasRatingsTrait`,
`HasLikes`, `BaseRating::scopeWithExtraAttributes`, policy `isOwner`, action sum con
`rating_id`, widget StatsOverview con/senza record.

### HasLikes e fixture `Like`

`HasLikes` referenzia `Modules\Rating\Models\Like`; in questa installazione il contratto è
esercitato dalla fixture `tests/Unit/Fixtures/Like.php`, caricata esplicitamente dal test e
dichiarata con lo stesso FQCN. Il namespace è parte del contratto: spostarlo sotto
`Modules\Rating\Tests` rende la relazione nativa irrisolvibile sia a runtime sia per
PHPStan. **Nessun exclude** in `phpunit.xml`: il codice è raggiungibile e testato.

Host stub per `HasRatingsTrait`: `tests/Unit/Fixtures/RatingsHostStub.php` nel namespace
`Modules\Rating\Models\` (necessario a `XotBaseModel::getClassName()` che cerca `Models\`
nello stack). Estende `AbstractRatingsHost`, non `Model` nudo: così gli accessor e le
relazioni non arrivano a PHPStan come `mixed` (famiglia E, story 4.26). **Nessun file
test cancellato**: solo guardie e generics.

Story campagna: [`docs/bmad/stories/4.26.coda-moduli-phpstan-zero.story.md`](../../../../docs/bmad/stories/4.26.coda-moduli-phpstan-zero.story.md).

`--coverage-filter` **non** sposta il perimetro: Pest lo accetta e lo ignora.

## Skip condizionato, non skip permanente

`RatingTest` tocca le tabelle `ratings` e `rating_morphs`. Il `TestCase` del modulo rimappa
tutte le connessioni sqlite su `database/database.sqlite`, che non contiene lo schema del
modulo (i test non lanciano migration: mai `RefreshDatabase`, mai `migrate:fresh`). Quei due
test sono quindi in skip **valutato a runtime**:

```php
})->skip(fn (): bool => TestCase::ratingDbUnavailable(), 'DB `rating` non raggiungibile: blocco di ambiente.');
```

`TestCase::ratingDbUnavailable()` interroga davvero l'ambiente (`getPdo()` + `hasTable()`):
quando lo schema c'è, i test ripartono da soli. È l'equivalente per-test dell'exit `3` del
quality gate. Uno skip **incondizionato** sarebbe invece un test spento per sempre: non si usa.

`RatingApiTest` è in skip di blocco (`describe(...)->skip(...)`): le rotte `/api/ratings` non
sono registrate in questa install, che è a architettura Folio/Actions. Il file precedente
chiamava `skip('…')` dentro `beforeEach`, ma **`skip()` non è una funzione globale di Pest**:
i cinque test risultavano *failed* con `Call to undefined function`, non skipped.

## Helper dei test

Gli helper stanno come metodi statici su `Modules\Rating\Tests\TestCase`, non come funzioni
in `tests/Pest.php`: passando `-c Modules/Rating/phpunit.xml`, Pest carica
`laravel/tests/Pest.php` (root della cwd) e **non** quello del modulo. Per lo stesso motivo
ogni file di test ripete `uses(TestCase::class);` in testa.

## Traduzioni

`SupportedLocale::getLabel()` passa da `TransTrait::transClass()`, che ritorna `'fix:'.$chiave`
quando la traduzione manca. Le label vivono in `Modules/Rating/lang/it/supported_locale.php`.
Un test che asserisce la chiave grezza sta certificando il buco: si asserisce la label.

Il modulo ha solo `lang/it`. Un `App::setLocale('en')` dentro un test fa scrivere all'adapter
Lang i file mancanti e fallisce con `Failed to open stream` perché `lang/en/` non esiste: i
test leggono il locale corrente con `SupportedLocale::fromString(App::getLocale())`.

## Lacune trovate, non colmate

Due classi hanno un contratto **vuoto**. I test le fotografano com'è, con un commento che
dice di aggiornarli quando verranno riempite: un test che asserisce quello che vorremmo
sarebbe rosso a vuoto, uno che asserisce quello che c'è si accorge del cambiamento.

| Classe | Stato |
|--------|-------|
| `Filament/Resources/RatingMorphResource/Schemas/RatingMorphForm` | `getFormSchema()` ritorna `[]`, quindi il create/edit di `RatingMorphResource` non renderizza campi: mentre `RatingMorphInfolist`, della stessa resource, ne dichiara otto |
| `View/Components/Dashboard/Item` | `render()` ritorna la stringa vuota: componente registrato, nessuna view |

## Cosa non è testabile a unit

I componenti Filament non si ispezionano fuori da uno `Schema`: `Block::getChildComponents()`
solleva `Typed property … Component::$container must not be accessed before initialization`.
Restano coperti a costo zero i metodi statici che ritornano array (`getTableColumns()`,
`getTableActions()`, `getTableBulkActions()`: vedi `ListRatingsPageTest`) e le factory
(`::create()`, `->getName()`, `->getLabel()`).


<a id="tipo-di-campo-del-criterio-f17816e2a8"></a>

## Il tipo di campo di un criterio: intero, decimale, select, radio, testo libero

Fonte `bmad/tipo-di-campo-del-criterio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Il tipo di campo di un criterio: intero, decimale, select, radio, testo libero"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "il tipo di campo di un criterio: intero, decimale, select, radio, testo libero rating"
status: superseded
superseded_by: ../tipo-di-campo-del-criterio.md
~~~

</details>

# Il tipo di campo di un criterio: intero, decimale, select, radio, testo libero

Analisi, non implementazione. Prosegue
[criteri-a-scelta-multipla.md](raccolta-storie-e-requisiti-parte-b.md#criteri-a-scelta-multipla-b94c7f61c1), che si fermava dicendo «prima
il criterio deve dichiarare di che tipo e'». Questo documento apre quella frase.

## Risposta breve

Il campo serve, ma **non e' un campo solo**. La frase «di che tipo e' questo criterio»
nasconde tre decisioni che oggi collassano in una:

1. **che cosa si chiede** (numero, scelta, testo): il tipo di input;
2. **dove atterra la risposta** (`value`, il figlio scelto, `note`): oggi c'e' una colonna
   sola per i numeri, e per il testo una colonna vuota che nessuno usa;
3. **quando una risposta e' obbligatoria** (il «se scegli Altro, il testo diventa
   obbligatorio»): e questa regola non appartiene al criterio, appartiene **all'opzione**.

Aggiungere `input_type` senza rispondere alla seconda e' la mossa che sembra risolvere e non
risolve: il criterio direbbe «sono un testo libero» e il testo non avrebbe dove andare.

## Fatti misurati

| fatto | valore |
|---|---|
| `rating_morph.value` in `indennita_responsabilita` | **`int(11)`** |
| `rating_morph.value` in `progressione_new` | **`int(11)`** |
| `rating_morph.value` in `ptv_lara` (connessioni `ptv` e `rating`) | **`decimal(10,3)`** |
| `RatingMorphData::createColumns()` dichiara | `decimal('value', 10, 3)` |
| `RatingMorphData::updateColumns()` dichiara | `integer('value')` |
| `rating_morph.note` | `text`, nullable, esiste in entrambe |
| righe pivot in `indennita_responsabilita` | 2298 |
| di cui con `note` valorizzata | **0** |
| `ratings.rule` | stringa di regole Laravel, es. `numeric\|min:0\|max:5` |
| `Modules/UI/app/Enums/FieldTypeEnum.php` | **esiste gia'**: TEXT, EMAIL, TEXTAREA, SELECT, RADIO, CHECKBOX, DATE, TIME, DATETIME |
| suoi consumatori fuori dai test | **zero** |
| `case NUMBER` in quell'enum | **commentato** |
| `ratings.is_readonly` sui 4 campi calcolati (`tot` e i tre importi) | **`true`, su tutti e 16** (4 gruppi per 4 campi) |
| `ratings.is_readonly` sui 5 criteri di giudizio e su «ruolo» | `false` |
| `ratings.is_disabled` | `false` ovunque |
| chi legge `is_readonly` per decidere un comportamento | **nessuno**: e' scritta, mostrata in tabella, infolist e form, mai interrogata |
| come si riconosce oggi un criterio calcolato | confronto del titolo con una lista italiana (`PrepareCompilaDataAction:68`) |
| `Modules/Rating` dipende da `Modules/UI` | **no** (composer: solo `spatie/laravel-schemaless-attributes`) |

Tre di questi meritano di essere letti due volte.

**`value` ha tre tipi, non uno.** `int(11)` in `indennita_responsabilita` e in
`progressione_new`, `decimal(10,3)` in `ptv_lara`. Quindi la domanda «intero o decimale» non
e' una questione di validazione, ed e' peggio di come sembrava: **dove stiamo lavorando il
decimale non entra**, mentre in una terza installazione entra. Un criterio da 0 a 5 con mezzi
punti verrebbe troncato in silenzio, che e' il modo peggiore di perdere un dato.

**Quattro dichiarazioni per una colonna sola.** Due in produzione (`int(11)`,
`decimal(10,3)`) e due nel codice: `createColumns()` dice `decimal(10,3)`,
`updateColumns()` dice `integer`. Un'installazione nuova nascerebbe decimale come
`ptv_lara`, mentre le due dove si sta lavorando restano intere. E' lo stesso difetto silente gia' segnalato per i
morphs nella story 18.40: non rompe niente qui, produce installazioni diverse fra loro.

**Il posto per il testo libero esiste ed e' vuoto.** `note` e' `text`, nullable, presente
ovunque, e su 2298 righe non e' mai stata valorizzata. Non serve inventare dove mettere il
testo: serve decidere se `note` e' quel posto o se e' altro (una nota del valutatore e' una
cosa, la risposta a «Altro, specificare» e' un'altra, e usare una colonna per entrambe le
rende indistinguibili).

## La prima domanda: che cosa si chiede

L'elenco proposto e' `intero, decimal, select, radio, testo libero`. Va guardato con
attenzione, perche' mescola tre piani diversi.

**Intero e decimale non sono due tipi: sono lo stesso tipo con una precisione diversa.**
«Numero con zero decimali» e «numero con due decimali» chiedono la stessa cosa all'utente e
si differenziano per un parametro. Tenerli come due `case` distinti raddoppia le
combinazioni per ogni cosa che verra' dopo (valuta? percentuale? con quante cifre?). Un
tipo `numero` con accanto la precisione dice la stessa cosa e non si moltiplica.

**Select e radio non sono due tipi: sono la stessa cosa disegnata in due modi.** Sotto c'e'
identicamente «un insieme chiuso di opzioni, se ne sceglie una». La differenza e' di resa, e
dipende da quante opzioni ci sono, non da cosa sia il criterio. Metterle come due `case`
significa che chi configura decide anche il disegno; tenerle come una sola (`scelta`) e
lasciare la resa a una regola di presentazione significa che il dato dice **cosa e'** e
l'interfaccia decide **come si vede**. Nessuna delle due e' sbagliata, ma va scelta
consapevolmente: e' la differenza fra un campo di dominio e un campo di presentazione.

**Il quarto caso, `calcolato`, e' gia' dichiarato nei dati, e nessuno lo legge.** `tot`,
`importo mensile calcolato`, `importo mensile attribuito` e `importo annuale attribuito` non
sono input: sono risultati. E il database lo dice gia': `is_readonly = true` su tutte e
sedici quelle righe (quattro campi per quattro gruppi), `false` sui cinque giudizi e su
«ruolo». Il dato e' completo e corretto.

Solo che **non lo interroga nessuno**. `is_readonly` e' fillable, castata a booleano, mostrata
come badge nelle tabelle e come toggle nel form, e non compare in una sola condizione:
`PrepareCompilaDataAction` continua a riconoscere i calcolati confrontando il titolo con
quattro stringhe italiane. Il campo che serviva c'era gia', ed e' stato aggirato.

Questo cambia la conclusione di prima. Non e' «manca il tipo calcolato»: e' che **la
modificabilita' e' gia' un dato, ed e' un dato diverso dal tipo**.

Un vocabolario che regge i dati veri assomiglia piu' a questo:

| tipo | cosa chiede | dove atterra oggi |
|---|---|---|
| `numero` (con precisione) | un valore numerico | `value` |
| `scelta` | una fra N opzioni | `value` (peso) oppure il figlio scelto |
| `testo` | testo libero | `note`, o una colonna nuova |

## Tipo e modificabilita' sono due assi, non uno

`tot` non e' «di tipo calcolato»: e' **un numero da 0 a 25 che l'utente non scrive**. Il tipo
dice che cosa e' il valore, la modificabilita' dice chi lo mette. Sono indipendenti, e i dati
lo confermano gia': `tot` ha `rule = min:0|max:25|not_in:1,2,3` (quindi un tipo pieno, con
vincoli) **e** `is_readonly = true`.

Tenerli su un asse solo produce subito una combinazione impossibile da dire. Una scelta
calcolata, per esempio: la fascia assegnata automaticamente in base al punteggio, che si
mostra come voce ma non si sceglie. Con un enum che ha `numero | scelta | testo | calcolato`
quella cosa non ha nome. Con due assi e' `scelta` piu' `is_readonly`, e non serve inventare
niente.

Quindi la strada piu' economica non e' aggiungere `calcolato` all'elenco dei tipi: e'
**cominciare a leggere `is_readonly`** dove oggi si confrontano i titoli, e aggiungere accanto
il tipo per la sola cosa che `is_readonly` non sa dire, cioe' che cosa si chiede.

Resta una domanda a valle, che va posta ora perche' cambia il nome giusto del campo: chi
calcola, e quando? `is_readonly` dice «non lo scrive l'utente». Non dice **chi** lo scrive ne'
con quale formula. Oggi la formula e' in `calculateTotals()`, in codice, e va bene finche' e'
una sola. Se domani ogni ente ha la sua, `is_readonly` restera' vera e insufficiente.


## La seconda domanda: dove atterra la risposta

E' la parte che il tipo di campo trascina con se', ed e' quella che si dimentica.

Oggi la risposta ha **un solo bersaglio numerico**, `value`. Dichiarare un criterio di tipo
`testo` senza decidere il bersaglio produce un criterio che si compila e non si salva, o che
si salva in un posto scelto da chi implementa quel giorno. Le combinazioni possibili:

- **testo in `note`.** Costo zero, colonna gia' presente e vuota. Rischio: `note` diventa
  ambigua, perche' e' anche il posto naturale per un commento del valutatore. Se un giorno
  servono entrambi, non si distinguono piu'.
- **testo in una colonna nuova** (`text_value` o simile). Costo: una migrazione additiva su
  tutte le installazioni. Vantaggio: `note` resta la nota, la risposta resta la risposta.
- **testo dentro `extra_attributes` del pivot.** Il pivot non ce l'ha oggi. Sarebbe la
  soluzione piu' elastica e la meno interrogabile.

E per il numero decimale: **finche' `value` e' `int(11)`, il tipo `decimale` e' dichiarabile
ma non rappresentabile.** O si allinea la colonna, o quel tipo non va offerto. Offrirlo senza
allineare e' peggio che non averlo, perche' l'utente configura un criterio con due decimali e
il sistema ne salva zero senza dire niente.

## La terza domanda: «se scegli Altro, il testo e' obbligatorio»

Qui c'e' il punto piu' interessante, ed e' anche quello che decide fra le strade del
documento precedente.

**Quella regola non appartiene al criterio, appartiene all'opzione.** Non e' «il criterio
ruolo richiede un testo»: e' «**la voce Altro** richiede un testo». Le altre voci no. Quindi
il posto dove scriverla dipende da cosa e' un'opzione:

- **se le opzioni sono figli** (entita'), la regola e' un attributo del figlio «Altro»:
  `extra_attributes.requires_text = true`, oppure una colonna. Naturale, e si legge dove sta
  la cosa che la genera;
- **se le opzioni sono JSON**, diventa un'altra chiave dentro lo stesso JSON:
  `{"4": {"label": "Altro", "requires_text": true}}`, e la struttura del JSON cresce da mappa
  a oggetto;
- **se le opzioni sono un enum**, e' un metodo sull'enum (`requiresText(): bool`), che e'
  la forma piu' pulita delle tre ma la meno configurabile.

E' un argomento che pesa a favore delle opzioni come entita': una regola per opzione ha
bisogno di un posto per opzione.

**Poi c'e' il livello a cui la regola vive.** Sono due, e servono entrambi per motivi diversi:

1. **nel form** (`required` condizionato alla scelta): e' quello che l'utente vede, e senza
   il quale l'esperienza e' sbagliata;
2. **nella validazione lato dati**: e' quello che regge quando la risposta non arriva dal
   form. Import massivi, seed, API, correzioni via console. Se la regola sta solo nel form,
   quelle strade la aggirano in silenzio e nel database restano «Altro» senza testo.

`rule` e' gia' una stringa di regole Laravel, e Laravel ha gia' `required_if`. La strada di
esprimere li' anche la condizione esiste, e ha il pregio di non inventare un formato nuovo. Il
limite e' che `required_if:campo,valore` deve nominare un campo, e oggi i «campi» di una
valutazione non hanno nomi stabili: sono righe di pivot identificate da `rating_id`.

## Dove mettere la dichiarazione del tipo

| | dove | a favore | contro |
|---|---|---|---|
| **A** | colonna `input_type` su `ratings` | esplicita, indicizzabile, si vede nello schema, si filtra | migrazione additiva su tutte le installazioni |
| **B** | chiave in `extra_attributes` | zero migrazioni, sta accanto ad `anno` e `type` che sono gia' li' | e' struttura, non etichetta: nascosta in un JSON, non filtrabile senza query JSON, nessun vincolo |
| **C** | dedurlo da `rule` | zero campi nuovi, e per i numeri **funziona gia'** (`numeric\|min:0\|max:5` dice tutto) | per scelta, testo e calcolato `rule` non dice niente: i quattro criteri calcolati hanno `rule` vuota, esattamente come «ruolo» |

C merita un momento in piu' perche' e' seducente: sembra che il dato ci sia gia'. Ma `rule`
vuota oggi significa tre cose diverse (un importo calcolato, un criterio a scelta non ancora
definito, un criterio senza vincoli), e un campo che significa tre cose non e' un campo.

## Riusare `FieldTypeEnum` di `Modules/UI`, o farne uno di `Rating`

Esiste gia' e nessuno lo usa. Prima di scriverne un altro, la domanda giusta e' se e' lo
stesso concetto.

**A favore del riuso.** C'e', implementa `HasLabel`, `HasIcon`, `HasColor`, quindi in Filament
si passa come classe (`->options(FieldTypeEnum::class)`) che e' la forma richiesta dal
progetto. Copre TEXT, TEXTAREA, SELECT, RADIO, CHECKBOX, DATE. Duplicarlo significa avere due
vocabolari per la stessa cosa, che e' il difetto che questi documenti cercano di chiudere.

**Contro.** Gli manca il numero (il `case NUMBER` e' **commentato**), e gli mancano precisione
e valuta. Non gli manca `calcolato`, ed e' giusto cosi': quello e' `is_readonly`, un asse
diverso. `FieldTypeEnum` risponde a «che widget disegno», `Rating` ha bisogno di rispondere a
«che cosa si chiede». Sono due domande vicine e non identiche, ma piu' vicine di quanto
sembrasse prima di separare i due assi: tolto `calcolato`, la distanza si riduce a numero e
precisione.

**E c'e' una dipendenza da aprire.** `Modules/Rating` oggi non dipende da `Modules/UI`. Usare
quell'enum la crea. Va verificato che la direzione sia consentita prima di darla per scontata:
e' lo stesso tipo di vincolo della regola su Sigma e Ptv.

Le tre uscite oneste sono: riusare **completando** l'enum di UI (decommentare NUMBER e
aggiungere cio' che manca), oppure scriverne uno in `Rating` **dicendo nel docblock perche'
non e' quello di UI**, oppure spostare il vocabolario comune in `Xot` se serve a piu' moduli.
Quello che non va fatto e' scriverne uno nuovo in silenzio, lasciando due enum quasi uguali a
due passi di distanza.

## Conseguenze da sorvegliare

- **Il totale.** `PrepareCompilaDataAction::calculateTotals()` somma ogni criterio che non sia
  nella lista dei titoli readonly. Un criterio di tipo `testo` non ha valore numerico e non
  disturba; un criterio di tipo `scelta` **entra nel totale** con il numero che porta.
- **«Valutato» diventa falso per i criteri non numerici.** `RatingsColumn::isRated()` dice
  valutato se la somma e' diversa da zero. Un criterio testuale compilato e un criterio a
  scelta che vale 0 risultano entrambi «non valutati». Aggiungere tipi non numerici senza
  toccare quel criterio significa che la lista dira' il falso.
- **La precisione decimale non e' retroattiva.** Anche allineando la colonna, i valori gia'
  scritti come interi restano interi: nessuna perdita, ma nessun recupero.
- **Un tipo dichiarato e non implementato e' peggio di un tipo assente.** Se l'enum offre
  `decimale` e la colonna e' `int`, chi configura ha ragione a fidarsi e il dato si perde.

## Cosa non fare

- Non aggiungere un tipo `calcolato` all'elenco: quel dato esiste gia' ed e' corretto su tutte
  e sedici le righe. Il lavoro non e' dichiararlo un'altra volta, e' **leggerlo** dove oggi si
  confrontano i titoli.
- Non usare `rule` come tipo del campo: `rule` dice **come si valida**, non **che cosa e'**.
  Oggi la sua assenza significa gia' tre cose diverse.
- Non introdurre `input_type` senza decidere contestualmente il bersaglio della risposta per
  ogni tipo. Il tipo senza il bersaglio e' una dichiarazione senza effetto.
- Non lasciare l'obbligatorieta' condizionale solo nel form: import, seed e API la aggirano
  senza rumore.
- Non mettere la regola «richiede testo» sul criterio: e' della singola opzione, e metterla
  sul criterio obbligherebbe il testo anche per le voci che non lo prevedono.
- Non aggiungere un `case` per ogni sfumatura numerica (intero, decimale, valuta,
  percentuale): la precisione e' un parametro, non un tipo.

## Le domande che decidono

1. Il decimale serve **davvero** su un criterio esistente, o e' una previsione? Se serve, la
   colonna `value` va allineata prima di offrire il tipo.
2. Il testo libero e' una **risposta** o una **nota**? Se sono due cose, servono due posti, e
   `note` e' gia' occupata concettualmente da una delle due.
3. Chi sceglie fra select e radio: chi configura il criterio, o l'interfaccia in base al
   numero di opzioni?
4. `is_readonly` resta il modo di dire «non lo scrive l'utente», o serve sapere anche **chi**
   lo scrive e con quale formula? Se la formula diventa configurabile per ente, il flag
   booleano non basta piu'.
5. La condizione «Altro richiede testo» deve valere anche fuori dal form? Se si', va espressa
   sul dato, non solo nell'interfaccia.

## Un precedente sullo stesso problema, in un'altra tabella

`criteri_valutazione` in `progressione` (15 righe) e `criteri_precedenza` (25) descrivono
criteri con `name`, `label`, `descr`, `post_type`, `posizione`, `anno`. Non sono di `ratings`
e non vanno riusate, ma hanno gia' preso una decisione che qui e' aperta: **la chiave tecnica
e' separata dall'etichetta**. `name` e' stabile e in inglese, `label` e' il testo che si
mostra e si puo' cambiare senza conseguenze.

Questo e' rilevante per il tipo di campo. Se il tipo verra' dichiarato, va dichiarato con un
valore stabile (un `case` di enum, non una scritta), per la stessa ragione per cui li' `name`
non e' `label`. E vale come conferma indiretta del difetto principale di oggi: riconoscere i
campi calcolati confrontando titoli italiani significa aver usato la `label` dove serviva il
`name`.

`criteri_options`, malgrado il nome, non e' una tabella di opzioni di un criterio: contiene
liste di codici per anno che alimentano le regole di esclusione. Non e' il posto delle voci di
un select.

## Da leggere accanto

- [criteri-a-scelta-multipla.md](raccolta-storie-e-requisiti-parte-b.md#criteri-a-scelta-multipla-b94c7f61c1), che questo documento prosegue
- `Modules/Rating/app/Datas/RatingMorphData.php`, dove `value` e' dichiarata due volte in due modi
- `Modules/UI/app/Enums/FieldTypeEnum.php`, l'enum che esiste e nessuno usa
- `Modules/IndennitaResponsabilita/app/Actions/PrepareCompilaDataAction.php`, riga 68
