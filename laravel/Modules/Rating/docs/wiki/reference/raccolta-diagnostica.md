---
title: "Rating · Diagnostica"
type: reference
qmd: "Rating Diagnostica indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Diagnostica

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Troubleshooting – Rating](#troubleshooting-04b06f404c) · `TROUBLESHOOTING.md`
- [SupportedLocale label mancante + hardcoded table name errato in test](#bugfix-supported-locale-translation-and-morph-table-name-a35de83e98) · `bugfix-supported-locale-translation-and-morph-table-name.md`
- [codex error fix](#codex-error-fix-f27ee691d0) · `codex-error-fix.md`
- [Conflict Resolution: Module Rating](#conflict-resolution-a4141ba3a2) · `conflict-resolution.md`
- [troubleshooting](#troubleshooting-4fdfa57f3f) · `troubleshooting.md`
- [Conflict Resolution: Module Rating](#conflict-resolution-17efb0242a) · `wiki/conflict-resolution.md`
- [Topic troubleshooting](#troubleshooting-1a06a440fe) · `wiki/topics/troubleshooting.md`

<a id="troubleshooting-04b06f404c"></a>

## Troubleshooting – Rating

Fonte `TROUBLESHOOTING.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Troubleshooting – Rating"
type: guide
tags: [troubleshooting, debugging, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating troubleshooting"
related:
  - "./PATTERNS.md"
  - "./architecture.md"
  - "./wiki/troubleshooting/"
status: draft
~~~

</details>

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors

#### Error Pattern: "Invalid rating value: expected numeric, got string"

**Cause:**
- Rating value not cast to numeric in model
- Form submission with non-numeric string
- Migration missing column type definition

**Solution:**

```php
// Step 1: Verify model casts
class Rating extends BaseRating
{
    protected $casts = [
        'value' => 'float',  // Ensure numeric cast
        'title' => 'string',
    ];
}

// Step 2: Validate form input
$validated = $request->validate([
    'value' => 'required|numeric|min:0|max:5',
]);

// Step 3: Check migration
Schema::create('ratings', function (Blueprint $table) {
    $table->id();
    $table->decimal('value', 8, 2);  // Not string!
    $table->timestamps();
});

// Step 4: Test calculation
$rating = Rating::create(['value' => 3.5]);
$sum = $rating->value + 1;  // Should work without error
```

**Prevention:**
- Always use `numeric|min:X|max:Y` in validation rules
- Define RuleEnum for standard validation patterns
- Add PHPStan property types: `@property float $value`

**Reference:**
- [BEST_PRACTICES.md](raccolta-funzionalita.md#best-practices-9232664899): DRY rule definitions
- [architecture.md](raccolta-architettura.md#architecture-4e03c430fc): Rating model casts

---

#### Error Pattern: "Sum/Average returns NULL instead of 0"

**Cause:**
- No ratings exist for model
- Aggregation query returns NULL instead of 0
- Laravel sum() returns NULL on empty result

**Solution:**

```php
// Bad: Doesn't handle NULL
$total = $model->ratings()->sum('value');
if ($total) { /* ... */ }  // NULL is falsy, causes bugs

// Good: Use coalesce or null coalescing
$total = $model->ratings()->sum('value') ?? 0;
$total = DB::raw('COALESCE(SUM(value), 0)')->aggregate();

// Or in computed property
#[Attribute]
public function totalScore(): float
{
    return $this->ratings()->sum('value') ?? 0.0;
}

// Test it
$model = Model::create([/* ... */]);
assert($model->totalScore === 0.0); // Not NULL
assert($model->ratings->isEmpty()); // No ratings yet
```

**Prevention:**
- Always use `?? 0` after aggregations
- Add explicit null checks in tests
- Define computed properties with explicit return types

**Reference:**
- [PATTERNS.md: Score Aggregation](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel docs: Aggregates

---

### 2. Sync Issues

#### Error Pattern: "Ratable relationship broken: orphaned ratings"

**Cause:**
- Parent model deleted without cascade delete
- Morph type changed after ratings created
- Migration rolled back without cleaning ratings

**Solution:**

```php
// Step 1: Define cascade delete in migration
Schema::create('ratings', function (Blueprint $table) {
    $table->foreignIdFor(Model::class)
        ->constrained()
        ->onDelete('cascade');  // Automatic cleanup
});

// Step 2: Check existing orphans
$orphaned = Rating::where('ratable_type', 'Modules\\IndennitaResponsabilita\\Models\\Scheda')
    ->whereDoesntHave('ratable')
    ->get();

// Step 3: Clean orphaned records
Rating::where('ratable_type', 'Modules\\IndennitaResponsabilita\\Models\\Scheda')
    ->whereDoesntHave('ratable')
    ->delete();

// Step 4: Verify relationship
$rating = Rating::with('ratable')->first();
assert($rating->ratable !== null);
```

**Prevention:**
- Use `onDelete('cascade')` on foreign keys
- Test model deletion with ratings present
- Run orphan cleanup in scheduled task

**Reference:**
- Laravel Migrations: Foreign Keys
- [PATTERNS.md: Polymorphic Rating](raccolta-architettura.md#patterns-33b2d9ba43)

---

#### Error Pattern: "Ratings not appearing in model after bulk operation"

**Cause:**
- Bulk query doesn't trigger model mutators
- Relationship caching stale after update
- Query select() excludes rating relationships

**Solution:**

```php
// Bad: Bulk update bypasses relationships
Model::where('status', 'pending')
    ->update(['status' => 'active']); // Ratings cache not cleared

// Good: Load relationships before bulk operation
$models = Model::where('status', 'pending')
    ->with('ratings')
    ->get();

foreach ($models as $model) {
    $model->update(['status' => 'active']);
    // Relationships refreshed per model
}

// Or explicitly clear cache
Cache::forget("model.{$id}.ratings");
Model::findOrFail($id)->load('ratings');

// Verify with fresh query
$model = Model::findOrFail($id);
$ratings = $model->fresh('ratings')->ratings;
```

**Prevention:**
- Use `with('ratings')` on bulk queries
- Clear cache after bulk updates
- Test bulk operations with ratings present

**Reference:**
- Laravel Eager Loading
- [PATTERNS.md: Score Aggregation](raccolta-architettura.md#patterns-33b2d9ba43)

---

### 3. Audit Trail Failures

#### Error Pattern: "Audit log missing: no record of who rated"

**Cause:**
- Auth not available during rating creation (queue, CLI)
- user_id not set explicitly
- Audit column nullable but not captured

**Solution:**

```php
// Step 1: Ensure user context
class RatingController
{
    public function store(Request $request)
    {
        $rating = Rating::create([
            'user_id' => auth()->id(),  // Explicit
            'rated_at' => now(),         // Timestamp
            'value' => $request->value,
            // ...
        ]);
    }
}

// Step 2: For queue jobs, pass user_id
class RecalculateScoresJob implements ShouldQueue
{
    public function __construct(
        private int $modelId,
        private int $userId,  // Passed from controller
    ) {}

    public function handle()
    {
        Rating::create([
            'user_id' => $this->userId,  // Use passed value
        ]);
    }
}

// Step 3: For CLI commands, require user_id argument
$this->command->argument('user_id');

// Step 4: Verify audit data
$rating = Rating::latest()->first();
assert($rating->user_id !== null);
assert($rating->rated_at !== null);
```

**Prevention:**
- Pass user_id explicitly to jobs/commands
- Use timestamps in migrations (created_at auto)
- Test rating creation from CLI

**Reference:**
- [PATTERNS.md: Audit Trail](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel Queue documentation

---

#### Error Pattern: "Schema-less audit JSON grows unbounded: performance degrades"

**Cause:**
- Audit log appends without truncation
- Large JSON payloads in database
- No retention policy

**Solution:**

```php
// Step 1: Limit audit log size
public function recordAudit(string $action, array $data): void
{
    $audit_log = $this->extra_attributes->get('audit_log', []);

    // Keep only last 50 entries
    $audit_log[] = [
        'action' => $action,
        'user_id' => auth()->id(),
        'timestamp' => now()->toIso8601String(),
        'data' => $data,
    ];

    $this->extra_attributes->put(
        'audit_log',
        array_slice($audit_log, -50)  // Last 50 only
    );

    $this->save();
}

// Step 2: Archive old audits to separate table
class ArchiveOldAuditLogsJob implements ShouldQueue
{
    public function handle()
    {
        Rating::whereRaw(
            "JSON_LENGTH(extra_attributes->'$.audit_log') > 50"
        )->each(function ($rating) {
            // Move old entries to AuditLog table
            $audit_log = $rating->extra_attributes['audit_log'];

            AuditLog::insert(array_map(fn($entry) => [
                'rating_id' => $rating->id,
                'data' => json_encode($entry),
                'created_at' => now(),
            ], array_slice($audit_log, 0, -50)));

            // Keep only recent
            $rating->extra_attributes['audit_log'] =
                array_slice($audit_log, -50);
            $rating->save();
        });
    }
}

// Step 3: Schedule the cleanup
$schedule->daily(new ArchiveOldAuditLogsJob());
```

**Prevention:**
- Set max size for schemaless columns
- Archive old audits regularly
- Monitor JSON column size

**Reference:**
- [PATTERNS.md: Audit Trail](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel Scheduled Tasks

---

### 4. Permission Errors

#### Error Pattern: "Unauthorized: 403 Forbidden when creating rating"

**Cause:**
- User policy denies create action
- User lacks required role
- Policy file missing for Rating model

**Solution:**

```php
// Step 1: Check policy exists and is registered
// app/Providers/AuthServiceProvider.php
protected $policies = [
    Rating::class => RatingPolicy::class,
];

// Step 2: Verify policy method
class RatingPolicy
{
    public function create(User $user): bool
    {
        return $user->can('create_ratings');  // Check permission
    }
}

// Step 3: Assign role/permission
$user->givePermissionTo('create_ratings');
// Or via role
$user->assignRole('rating_manager');

// Step 4: Test authorization
$user = User::factory()->create();
$this->actingAs($user);
$this->post('/ratings', ['value' => 3])
    ->assertForbidden();  // Should fail initially

$user->givePermissionTo('create_ratings');
$this->post('/ratings', ['value' => 3])
    ->assertCreated();   // Should pass
```

**Prevention:**
- Define RatingPolicy in module
- Test authorization in feature tests
- Document required permissions in README

**Reference:**
- Laravel Authorization
- [architecture.md](raccolta-architettura.md#architecture-4e03c430fc): Policy setup

---

### 5. Duplicate Ratings

#### Error Pattern: "Multiple ratings for same model+rating_id: data integrity violated"

**Cause:**
- No unique constraint on (ratable_id, ratable_type, rating_id, user_id)
- Race condition: concurrent requests create duplicates
- Soft deletes causing duplicate inserts

**Solution:**

```php
// Step 1: Add unique constraint in migration
Schema::create('ratings', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('ratable_id');
    $table->string('ratable_type');
    $table->unsignedBigInteger('rating_id');
    $table->unsignedBigInteger('user_id');
    $table->timestamps();

    // Prevent duplicates
    $table->unique(['ratable_id', 'ratable_type', 'rating_id', 'user_id']);
});

// Step 2: Clean existing duplicates
$duplicates = Rating::selectRaw(
    'ratable_id, ratable_type, rating_id, user_id, count(*) as cnt'
)
    ->groupBy('ratable_id', 'ratable_type', 'rating_id', 'user_id')
    ->having('cnt', '>', 1)
    ->get();

foreach ($duplicates as $dup) {
    Rating::where('ratable_id', $dup->ratable_id)
        ->where('ratable_type', $dup->ratable_type)
        ->where('rating_id', $dup->rating_id)
        ->where('user_id', $dup->user_id)
        ->orderByDesc('id')
        ->skip(1)
        ->delete();
}

// Step 3: Use updateOrCreate to prevent race conditions
Rating::updateOrCreate(
    ['ratable_id' => 1, 'ratable_type' => 'Model', 'rating_id' => 5],
    ['value' => 4, 'user_id' => auth()->id()]
);

// Step 4: Test concurrency
Artisan::call('db:wipe');
$model = Model::create([/* ... */]);

// Simulate concurrent requests
$promises = [];
for ($i = 0; $i < 10; $i++) {
    $promises[] = async(fn () =>
        Rating::create(['ratable_id' => $model->id, 'value' => 3])
    );
}

$results = await($promises);

// Only 1 should exist
assert(Rating::count() === 1);
```

**Prevention:**
- Add unique constraint at database level
- Use `updateOrCreate()` instead of `create()`
- Test concurrent operations

**Reference:**
- [PATTERNS.md: Audit Trail](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel Database Transactions

---

### 6. Category Conflicts

#### Error Pattern: "Invalid rating category: does not match enum"

**Cause:**
- Category string doesn't match RatingCategoryEnum cases
- Enum changed but old data not migrated
- Direct SQL insert bypassing Eloquent casting

**Solution:**

```php
// Step 1: Verify enum definition
enum RatingCategoryEnum: string
{
    case Technical = 'technical';
    case Behavioral = 'behavioral';
    case Financial = 'financial';
    case Hierarchical = 'hierarchical';
}

// Step 2: Use enum in model
class Rating extends BaseRating
{
    protected $casts = [
        'category' => RatingCategoryEnum::class,
    ];
}

// Step 3: Validate category on create
$validated = $request->validate([
    'category' => 'required|in:'.implode(',', array_map(
        fn($case) => $case->value,
        RatingCategoryEnum::cases()
    )),
]);

// Step 4: Migrate existing data
$mapping = [
    'tech' => 'technical',
    'behav' => 'behavioral',
    'fin' => 'financial',
];

foreach ($mapping as $old, $new) {
    Rating::where('category', $old)
        ->update(['category' => $new]);
}

// Step 5: Test enum validation
$this->post('/ratings', ['category' => 'invalid'])
    ->assertValidationError('category');

$this->post('/ratings', ['category' => 'technical'])
    ->assertCreated();
```

**Prevention:**
- Use enums for fixed sets of values
- Validate before save
- Test category filtering

**Reference:**
- [PATTERNS.md: Category Management](raccolta-architettura.md#patterns-33b2d9ba43)
- PHP Enums documentation

---

## Quick Reference

| Error | Check First | Common Fix |
|-------|------------|-----------|
| "Invalid rating value" | Model casts | Use `numeric` cast and validation |
| "NULL aggregation" | SQL result | Use `?? 0` null coalescing |
| "Orphaned ratings" | Foreign key | Add `onDelete('cascade')` |
| "Stale relationship" | Cache | Clear with `Cache::forget()` |
| "Missing audit" | Auth context | Pass user_id to jobs/CLI |
| "JSON too large" | Schemaless | Archive audit log entries |
| "403 Forbidden" | Policy | Check RatingPolicy and permissions |
| "Duplicate rating" | Constraint | Use `updateOrCreate()` |
| "Invalid category" | Enum | Use RatingCategoryEnum validation |

---

## Need Help?

- **Architecture issues** → [architecture.md](raccolta-architettura.md#architecture-4e03c430fc)
- **Design patterns** → [PATTERNS.md](raccolta-architettura.md#patterns-33b2d9ba43)
- **Code style** → [BEST_PRACTICES.md](raccolta-funzionalita.md#best-practices-9232664899)
- **Wiki concepts** → [wiki/](..)
- **PHPStan errors** → Prefix with `phpstan` in QMD: `qmd search "phpstan rating"`

**Last resort:** Check [INDEX_GENERATED.md](raccolta-funzionalita.md#index-generated-77eb5e079a) for all 151 documentation files.


<a id="bugfix-supported-locale-translation-and-morph-table-name-a35de83e98"></a>

## SupportedLocale label mancante + hardcoded table name errato in test

Fonte `bugfix-supported-locale-translation-and-morph-table-name.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "bugfix supported locale translation and morph table name"
issues: []
discussions: []
title: "SupportedLocale label mancante + hardcoded table name errato in test"
type: bugfix
module: Rating
tags: [phpstan, pest, translation, trait, enum, table-name]
created: 2026-07-27
updated: 2026-07-27
related:
  - ../../Xot/docs/testing/pest-globally-blocked-sqlite-connection-collision.md
  - ../../../../docs/chat/phpstan-modules-zero.md
status: draft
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


<a id="codex-error-fix-f27ee691d0"></a>

## codex error fix

Fonte `codex-error-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "codex error fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "codex error fix"
issues: []
discussions: []
module: theme
topic: codex-error-fix
canonical: ../../../Themes/docs/shared-components/codex-error-fix.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md


<a id="conflict-resolution-a4141ba3a2"></a>

## Conflict Resolution: Module Rating

Fonte `conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Conflict Resolution: Module Rating"
type: guide
tags: [conflict, resolution, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict resolution"
related:
  - "./contracts-naming.md"
status: draft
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
- [Root conflict resolution report](../../../../../../docs/conflict-resolution-report.md)


<a id="troubleshooting-4fdfa57f3f"></a>

## troubleshooting

Fonte `troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "troubleshooting"
issues: []
discussions: []
module: theme
topic: troubleshooting
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules

---

<!-- Merged from TROUBLESHOOTING.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Troubleshooting – Rating"
type: guide
tags: [troubleshooting, debugging, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating troubleshooting"
related:
  - "./PATTERNS.md"
  - "./architecture.md"
  - "./wiki/troubleshooting/"
---

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors

#### Error Pattern: "Invalid rating value: expected numeric, got string"

**Cause:**
- Rating value not cast to numeric in model
- Form submission with non-numeric string
- Migration missing column type definition

**Solution:**

```php
// Step 1: Verify model casts
class Rating extends BaseRating
{
    protected $casts = [
        'value' => 'float',  // Ensure numeric cast
        'title' => 'string',
    ];
}

// Step 2: Validate form input
$validated = $request->validate([
    'value' => 'required|numeric|min:0|max:5',
]);

// Step 3: Check migration
Schema::create('ratings', function (Blueprint $table) {
    $table->id();
    $table->decimal('value', 8, 2);  // Not string!
    $table->timestamps();
});

// Step 4: Test calculation
$rating = Rating::create(['value' => 3.5]);
$sum = $rating->value + 1;  // Should work without error
```

**Prevention:**
- Always use `numeric|min:X|max:Y` in validation rules
- Define RuleEnum for standard validation patterns
- Add PHPStan property types: `@property float $value`

**Reference:**
- [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f): DRY rule definitions
- [architecture.md](raccolta-architettura.md#architecture-4e03c430fc): Rating model casts

---

#### Error Pattern: "Sum/Average returns NULL instead of 0"

**Cause:**
- No ratings exist for model
- Aggregation query returns NULL instead of 0
- Laravel sum() returns NULL on empty result

**Solution:**

```php
// Bad: Doesn't handle NULL
$total = $model->ratings()->sum('value');
if ($total) { /* ... */ }  // NULL is falsy, causes bugs

// Good: Use coalesce or null coalescing
$total = $model->ratings()->sum('value') ?? 0;
$total = DB::raw('COALESCE(SUM(value), 0)')->aggregate();

// Or in computed property
#[Attribute]
public function totalScore(): float
{
    return $this->ratings()->sum('value') ?? 0.0;
}

// Test it
$model = Model::create([/* ... */]);
assert($model->totalScore === 0.0); // Not NULL
assert($model->ratings->isEmpty()); // No ratings yet
```

**Prevention:**
- Always use `?? 0` after aggregations
- Add explicit null checks in tests
- Define computed properties with explicit return types

**Reference:**
- [PATTERNS.md: Score Aggregation](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel docs: Aggregates

---

### 2. Sync Issues

#### Error Pattern: "Ratable relationship broken: orphaned ratings"

**Cause:**
- Parent model deleted without cascade delete
- Morph type changed after ratings created
- Migration rolled back without cleaning ratings

**Solution:**

```php
// Step 1: Define cascade delete in migration
Schema::create('ratings', function (Blueprint $table) {
    $table->foreignIdFor(Model::class)
        ->constrained()
        ->onDelete('cascade');  // Automatic cleanup
});

// Step 2: Check existing orphans
$orphaned = Rating::where('ratable_type', 'Modules\\IndennitaResponsabilita\\Models\\Scheda')
    ->whereDoesntHave('ratable')
    ->get();

// Step 3: Clean orphaned records
Rating::where('ratable_type', 'Modules\\IndennitaResponsabilita\\Models\\Scheda')
    ->whereDoesntHave('ratable')
    ->delete();

// Step 4: Verify relationship
$rating = Rating::with('ratable')->first();
assert($rating->ratable !== null);
```

**Prevention:**
- Use `onDelete('cascade')` on foreign keys
- Test model deletion with ratings present
- Run orphan cleanup in scheduled task

**Reference:**
- Laravel Migrations: Foreign Keys
- [PATTERNS.md: Polymorphic Rating](raccolta-architettura.md#patterns-33b2d9ba43)

---

#### Error Pattern: "Ratings not appearing in model after bulk operation"

**Cause:**
- Bulk query doesn't trigger model mutators
- Relationship caching stale after update
- Query select() excludes rating relationships

**Solution:**

```php
// Bad: Bulk update bypasses relationships
Model::where('status', 'pending')
    ->update(['status' => 'active']); // Ratings cache not cleared

// Good: Load relationships before bulk operation
$models = Model::where('status', 'pending')
    ->with('ratings')
    ->get();

foreach ($models as $model) {
    $model->update(['status' => 'active']);
    // Relationships refreshed per model
}

// Or explicitly clear cache
Cache::forget("model.{$id}.ratings");
Model::findOrFail($id)->load('ratings');

// Verify with fresh query
$model = Model::findOrFail($id);
$ratings = $model->fresh('ratings')->ratings;
```

**Prevention:**
- Use `with('ratings')` on bulk queries
- Clear cache after bulk updates
- Test bulk operations with ratings present

**Reference:**
- Laravel Eager Loading
- [PATTERNS.md: Score Aggregation](raccolta-architettura.md#patterns-33b2d9ba43)

---

### 3. Audit Trail Failures

#### Error Pattern: "Audit log missing: no record of who rated"

**Cause:**
- Auth not available during rating creation (queue, CLI)
- user_id not set explicitly
- Audit column nullable but not captured

**Solution:**

```php
// Step 1: Ensure user context
class RatingController
{
    public function store(Request $request)
    {
        $rating = Rating::create([
            'user_id' => auth()->id(),  // Explicit
            'rated_at' => now(),         // Timestamp
            'value' => $request->value,
            // ...
        ]);
    }
}

// Step 2: For queue jobs, pass user_id
class RecalculateScoresJob implements ShouldQueue
{
    public function __construct(
        private int $modelId,
        private int $userId,  // Passed from controller
    ) {}

    public function handle()
    {
        Rating::create([
            'user_id' => $this->userId,  // Use passed value
        ]);
    }
}

// Step 3: For CLI commands, require user_id argument
$this->command->argument('user_id');

// Step 4: Verify audit data
$rating = Rating::latest()->first();
assert($rating->user_id !== null);
assert($rating->rated_at !== null);
```

**Prevention:**
- Pass user_id explicitly to jobs/commands
- Use timestamps in migrations (created_at auto)
- Test rating creation from CLI

**Reference:**
- [PATTERNS.md: Audit Trail](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel Queue documentation

---

#### Error Pattern: "Schema-less audit JSON grows unbounded: performance degrades"

**Cause:**
- Audit log appends without truncation
- Large JSON payloads in database
- No retention policy

**Solution:**

```php
// Step 1: Limit audit log size
public function recordAudit(string $action, array $data): void
{
    $audit_log = $this->extra_attributes->get('audit_log', []);

    // Keep only last 50 entries
    $audit_log[] = [
        'action' => $action,
        'user_id' => auth()->id(),
        'timestamp' => now()->toIso8601String(),
        'data' => $data,
    ];

    $this->extra_attributes->put(
        'audit_log',
        array_slice($audit_log, -50)  // Last 50 only
    );

    $this->save();
}

// Step 2: Archive old audits to separate table
class ArchiveOldAuditLogsJob implements ShouldQueue
{
    public function handle()
    {
        Rating::whereRaw(
            "JSON_LENGTH(extra_attributes->'$.audit_log') > 50"
        )->each(function ($rating) {
            // Move old entries to AuditLog table
            $audit_log = $rating->extra_attributes['audit_log'];

            AuditLog::insert(array_map(fn($entry) => [
                'rating_id' => $rating->id,
                'data' => json_encode($entry),
                'created_at' => now(),
            ], array_slice($audit_log, 0, -50)));

            // Keep only recent
            $rating->extra_attributes['audit_log'] =
                array_slice($audit_log, -50);
            $rating->save();
        });
    }
}

// Step 3: Schedule the cleanup
$schedule->daily(new ArchiveOldAuditLogsJob());
```

**Prevention:**
- Set max size for schemaless columns
- Archive old audits regularly
- Monitor JSON column size

**Reference:**
- [PATTERNS.md: Audit Trail](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel Scheduled Tasks

---

### 4. Permission Errors

#### Error Pattern: "Unauthorized: 403 Forbidden when creating rating"

**Cause:**
- User policy denies create action
- User lacks required role
- Policy file missing for Rating model

**Solution:**

```php
// Step 1: Check policy exists and is registered
// app/Providers/AuthServiceProvider.php
protected $policies = [
    Rating::class => RatingPolicy::class,
];

// Step 2: Verify policy method
class RatingPolicy
{
    public function create(User $user): bool
    {
        return $user->can('create_ratings');  // Check permission
    }
}

// Step 3: Assign role/permission
$user->givePermissionTo('create_ratings');
// Or via role
$user->assignRole('rating_manager');

// Step 4: Test authorization
$user = User::factory()->create();
$this->actingAs($user);
$this->post('/ratings', ['value' => 3])
    ->assertForbidden();  // Should fail initially

$user->givePermissionTo('create_ratings');
$this->post('/ratings', ['value' => 3])
    ->assertCreated();   // Should pass
```

**Prevention:**
- Define RatingPolicy in module
- Test authorization in feature tests
- Document required permissions in README

**Reference:**
- Laravel Authorization
- [architecture.md](raccolta-architettura.md#architecture-4e03c430fc): Policy setup

---

### 5. Duplicate Ratings

#### Error Pattern: "Multiple ratings for same model+rating_id: data integrity violated"

**Cause:**
- No unique constraint on (ratable_id, ratable_type, rating_id, user_id)
- Race condition: concurrent requests create duplicates
- Soft deletes causing duplicate inserts

**Solution:**

```php
// Step 1: Add unique constraint in migration
Schema::create('ratings', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('ratable_id');
    $table->string('ratable_type');
    $table->unsignedBigInteger('rating_id');
    $table->unsignedBigInteger('user_id');
    $table->timestamps();

    // Prevent duplicates
    $table->unique(['ratable_id', 'ratable_type', 'rating_id', 'user_id']);
});

// Step 2: Clean existing duplicates
$duplicates = Rating::selectRaw(
    'ratable_id, ratable_type, rating_id, user_id, count(*) as cnt'
)
    ->groupBy('ratable_id', 'ratable_type', 'rating_id', 'user_id')
    ->having('cnt', '>', 1)
    ->get();

foreach ($duplicates as $dup) {
    Rating::where('ratable_id', $dup->ratable_id)
        ->where('ratable_type', $dup->ratable_type)
        ->where('rating_id', $dup->rating_id)
        ->where('user_id', $dup->user_id)
        ->orderByDesc('id')
        ->skip(1)
        ->delete();
}

// Step 3: Use updateOrCreate to prevent race conditions
Rating::updateOrCreate(
    ['ratable_id' => 1, 'ratable_type' => 'Model', 'rating_id' => 5],
    ['value' => 4, 'user_id' => auth()->id()]
);

// Step 4: Test concurrency
Artisan::call('db:wipe');
$model = Model::create([/* ... */]);

// Simulate concurrent requests
$promises = [];
for ($i = 0; $i < 10; $i++) {
    $promises[] = async(fn () =>
        Rating::create(['ratable_id' => $model->id, 'value' => 3])
    );
}

$results = await($promises);

// Only 1 should exist
assert(Rating::count() === 1);
```

**Prevention:**
- Add unique constraint at database level
- Use `updateOrCreate()` instead of `create()`
- Test concurrent operations

**Reference:**
- [PATTERNS.md: Audit Trail](raccolta-architettura.md#patterns-33b2d9ba43)
- Laravel Database Transactions

---

### 6. Category Conflicts

#### Error Pattern: "Invalid rating category: does not match enum"

**Cause:**
- Category string doesn't match RatingCategoryEnum cases
- Enum changed but old data not migrated
- Direct SQL insert bypassing Eloquent casting

**Solution:**

```php
// Step 1: Verify enum definition
enum RatingCategoryEnum: string
{
    case Technical = 'technical';
    case Behavioral = 'behavioral';
    case Financial = 'financial';
    case Hierarchical = 'hierarchical';
}

// Step 2: Use enum in model
class Rating extends BaseRating
{
    protected $casts = [
        'category' => RatingCategoryEnum::class,
    ];
}

// Step 3: Validate category on create
$validated = $request->validate([
    'category' => 'required|in:'.implode(',', array_map(
        fn($case) => $case->value,
        RatingCategoryEnum::cases()
    )),
]);

// Step 4: Migrate existing data
$mapping = [
    'tech' => 'technical',
    'behav' => 'behavioral',
    'fin' => 'financial',
];

foreach ($mapping as $old, $new) {
    Rating::where('category', $old)
        ->update(['category' => $new]);
}

// Step 5: Test enum validation
$this->post('/ratings', ['category' => 'invalid'])
    ->assertValidationError('category');

$this->post('/ratings', ['category' => 'technical'])
    ->assertCreated();
```

**Prevention:**
- Use enums for fixed sets of values
- Validate before save
- Test category filtering

**Reference:**
- [PATTERNS.md: Category Management](raccolta-architettura.md#patterns-33b2d9ba43)
- PHP Enums documentation

---

## Quick Reference

| Error | Check First | Common Fix |
|-------|------------|-----------|
| "Invalid rating value" | Model casts | Use `numeric` cast and validation |
| "NULL aggregation" | SQL result | Use `?? 0` null coalescing |
| "Orphaned ratings" | Foreign key | Add `onDelete('cascade')` |
| "Stale relationship" | Cache | Clear with `Cache::forget()` |
| "Missing audit" | Auth context | Pass user_id to jobs/CLI |
| "JSON too large" | Schemaless | Archive audit log entries |
| "403 Forbidden" | Policy | Check RatingPolicy and permissions |
| "Duplicate rating" | Constraint | Use `updateOrCreate()` |
| "Invalid category" | Enum | Use RatingCategoryEnum validation |

---

## Need Help?

- **Architecture issues** → [architecture.md](raccolta-architettura.md#architecture-4e03c430fc)
- **Design patterns** → [PATTERNS.md](raccolta-architettura.md#patterns-33b2d9ba43)
- **Code style** → [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f)
- **Wiki concepts** → [wiki/](..)
- **PHPStan errors** → Prefix with `phpstan` in QMD: `qmd search "phpstan rating"`

**Last resort:** Check [INDEX_GENERATED.md](raccolta-funzionalita.md#index-generated-77eb5e079a) for all 151 documentation files.


<a id="conflict-resolution-17efb0242a"></a>

## Conflict Resolution: Module Rating

Fonte `wiki/conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Conflict Resolution: Module Rating"
type: alias
status: superseded
canonical: "bmad/conflict-resolution.md"
qmd: "conflict-resolution alias superseded"
~~~

</details>

# Conflict Resolution: Module Rating

Documento identico al canonico: [conflict-resolution.md](raccolta-storie-e-requisiti-parte-a.md#conflict-resolution-22462f9d38).

Canonico: `laravel/Modules/Rating/docs/bmad/conflict-resolution.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="troubleshooting-1a06a440fe"></a>

## Topic troubleshooting

Fonte `wiki/topics/troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic troubleshooting"
type: digest
status: active
qmd: "digest ceiling 100 troubleshooting"
~~~

</details>

# Topic troubleshooting

Sintesi automatica di 3 documenti (chiave `troubleshooting`).

## Troubleshooting – Rating

_Fonte: `bmad/TROUBLESHOOTING.md`_

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors

#### Error Pattern: "Invalid rating value: expected numeric, got string"

**Cause:**
- Rating value not cast to numeric in model
- Form submission with non-numeric string
- Migration missing column type definition

**Solution:**

```php
// Step 1: Verify model casts
class Rating extends BaseRating
{
    protected $casts = [
        'value' => 'float',  // Ensure numeric cast
        'title' => 'string',
    ];
}

## Troubleshooting – Rating

_Fonte: `bmad/troubleshooting.md`_

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules

---

<!-- Merged from TROUBLESHOOTING.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Troubleshooting – Rating"
type: guide
tags: [troubleshooting, debugging, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating troubleshooting"
related:
  - "./PATTERNS.md"
  - "./architecture.md"
  - "./wiki/troubleshooting/"
---

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors

## Troubleshooting – Rating

_Fonte: `troubleshooting.md`_

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules

---

<!-- Merged from TROUBLESHOOTING.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Troubleshooting – Rating"
type: guide
tags: [troubleshooting, debugging, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating troubleshooting"
related:
  - "./PATTERNS.md"
  - "./architecture.md"
  - "./wiki/troubleshooting/"
---

# Troubleshooting – Rating

**Last updated:** 2026-07-28

---

## Error Categories

### 1. Calculation Errors

```
