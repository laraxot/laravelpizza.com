---
title: "Rating · Architettura"
type: reference
qmd: "Rating Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Rating Module: Migrations](#migrations-cb9d5b8565) · `MIGRATIONS.md`
- [On-Demand Pattern: Module Rating](#on-demand-pattern-f9bad3ffd7) · `ON-DEMAND-PATTERN.md`
- [Architectural Patterns – Rating](#patterns-33b2d9ba43) · `PATTERNS.md`
- [Architectural Rules & Guidelines](#architecture-rules-0166b43811) · `architecture-rules.md`
- [Rating Architecture](#architecture-4e03c430fc) · `architecture.md`
- [Contracts Naming & Placement](#contracts-naming-8570a3aea6) · `contracts-naming.md`
- [data models](#data-models-597474d653) · `data-models.md`
- [migration patterns](#migration-patterns-737c68f22d) · `migration-patterns.md`
- [Rating Module: Migrations](#migrations-e1c370534d) · `migrations.md`
- [On-Demand Pattern: Module Rating](#on-demand-pattern-1df90351a0) · `on-demand-pattern.md`
- [Rating System - Architecture Analysis & Fixes](#rating-architecture-42d7b4ef7a) · `rating-architecture.md`
- [Architectural Rules & Guidelines](#architecture-rules-4d0dbdfda3) · `wiki/architecture-rules.md`
- [Contracts Naming & Placement](#contracts-naming-8b4dac877e) · `wiki/contracts-naming.md`
- [data models](#data-models-bb02dbc437) · `wiki/data-models.md`
- [RatingTable gemelle e doppia migration ratings](#duplicate-ratings-table-migrations-01157375af) · `wiki/redundancy/duplicate-ratings-table-migrations.md`
- [Helper rating: tipizzare RatingContract, non BaseRating](#rating-contract-over-baserating-02e6e1d25c) · `wiki/rules/rating-contract-over-baserating.md`

<a id="migrations-cb9d5b8565"></a>

## Rating Module: Migrations

Fonte `MIGRATIONS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module: Migrations"
type: guide
tags: [migrations, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "MIGRATIONS"
related:
  - "./ON-DEMAND-PATTERN.md"
status: superseded
superseded_by: migrations.md
~~~

</details>

# Rating Module: Migrations

## Overview

All migrations in this module follow the XotBaseMigration pattern with model-driven connection and table resolution.

## Pattern

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = MyModel::class;

    public function up(): void
    {
        // Create or modify table
        $this->tableCreate(function (Blueprint $table) { ... });
        $this->tableUpdate(function (Blueprint $table) { ... });
    }
};
```

Key rules:
- Migrations extend `XotBaseMigration` (never `Migration`)
- Table name and connection derive from Model, never hard-coded
- Use `tableCreate()` for initial schema
- Use `tableUpdate()` for columns, modifications, and audit timestamps
- Use `$this->hasColumn()` for existence checks
- Call `$this->updateTimestamps($table, $softDeletes)` for audit columns

## Migrations

### 2023_01_01_000005: `create_rating_morph_table.php`
**Model:** `Rating` (pivot model)
**Table:** `rating_morph`
**Connection:** default (or custom from model)

Initial schema for `rating_morph` pivot table. Creates:
- Morph relationship columns (`model_type`, `model_id`)
- Foreign key to `ratings` table
- User relationship
- Value and note fields
- Winner flag and reward tracking

Audit columns added via `updateTimestamps()` with soft deletes.

### 2026_07_15_120003: `create_rating_morph_table.php`
**Model:** `RatingMorph`
**Table:** `rating_morph`
**Connection:** default (or custom from model)

**Consolidation note:** This migration consolidates two previous migrations:
- Old 2026_03_27_000001 `add_percentage_to_rating_morph_table.php` ❌
- Old 2026_03_27_000002 `add_percentage_to_rating_morph_table_on_rating_connection.php` ❌

Both were non-conforming (used `add_` prefix) and duplicated the same operation on the same table. Consolidated into single idempotent `tableCreate()` / `tableUpdate()` flow.

Adds:
- `percentage` column (decimal(10,3), nullable): calculated percentage for rating

The migration is idempotent: if table exists, it uses `tableUpdate()` to add columns only if missing.

## Model-Migration Parity

| Model | Migration | Table | Connection |
|-------|-----------|-------|------------|
| `Rating` | 2023_01_01_000005 | `ratings` | default |
| `RatingMorph` | 2026_07_15_120003 | `rating_morph` | default |

## History & Corrections

**Date:** 2026-07-15
**Scope:** Naming standard enforcement + migration consolidation
**Changes:**
- Removed non-conforming `add_percentage_to_rating_morph_table.php` (prefix violation)
- Removed non-conforming `add_percentage_to_rating_morph_table_on_rating_connection.php` (prefix + hardcoded connection violations)
- Created single consolidated `2026_07_15_120003_create_rating_morph_table.php`
- Added full documentation in this file

**Rationale:**
- Per migration naming standard: use `create_<table>_table.php` prefix, never `add_`
- Per XotBaseMigration pattern: connection derives from Model, never hard-coded
- Two separate migrations modifying the same table are operationally redundant
- Consolidated migration is idempotent via `hasColumn()` guards

## Testing

Run migrations:
```bash
php artisan migrate
```

Verify table structure:
```bash
php artisan tinker
>>> DB::table('rating_morph')->getColumns()
```

Verify audit columns:
```bash
>>> DB::table('rating_morph')->getColumns()
// Should show: created_at, updated_at, created_by, updated_by, deleted_at, deleted_by
```

## References

- XotBaseMigration: `Modules/Xot/app/Database/Migrations/XotBaseMigration.php`
- Pattern: `docs/wiki/patterns/migration-xot-base-pattern.md`
- Standard: `bashscripts/ai/.agents/rules/migration-naming-standard.md`


<a id="on-demand-pattern-f9bad3ffd7"></a>

## On-Demand Pattern: Module Rating

Fonte `ON-DEMAND-PATTERN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: superseded
superseded_by: on-demand-pattern.md
~~~

</details>

# On-Demand Pattern: Module **Rating**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Rating/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/index.md      # Indice rules modulo-specifiche (esiste anche INDEX.md, case-duplicate)
    ├── skills/index.md     # Indice skills modulo-specifiche (esiste anche INDEX.md, case-duplicate)
    ├── commands/index.md   # Indici commands (esiste anche INDEX.md, case-duplicate)
    └── memories/index.md   # Indice memories (esiste anche INDEX.md, case-duplicate)
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c rating` |
| Wiki locale | `Read ./laravel/Modules/Rating/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Rating/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="patterns-33b2d9ba43"></a>

## Architectural Patterns – Rating

Fonte `PATTERNS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Architectural Patterns – Rating"
type: guide
tags: [patterns, architecture, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating patterns"
related:
  - "./best-practices.md"
  - "./architecture.md"
  - "./troubleshooting.md"
status: draft
~~~

</details>

# Architectural Patterns – Rating

**Last updated:** 2026-07-28

---

## 🏗️ Core Patterns

### 1. Polymorphic Rating Pattern

**Purpose:** Share rating logic across multiple models (IndennitaResponsabilita, Performance, Progressioni).

**Implementation:**

```php
// Base trait: centralized in Rating module
namespace Modules\Rating\Models\Traits;

trait HasRatingsTrait
{
    /**
     * Get rating model class for this module.
     */
    protected function getRatingClass(): string
    {
        return Str::of(static::class)
            ->before('\Models\\')
            ->append('\Models\Rating')
            ->toString();
    }

    /**
     * Get ratings for this model.
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function ratings(): MorphMany
    {
        return $this->morphMany($this->getRatingClass(), 'ratable');
    }
}

// Ptv centralizes shared scheda rating relations
namespace Modules\Ptv\Models;

abstract class BaseScheda extends BaseModel
{
    /** @use HasRatingsTrait<static> */
    use \Modules\Rating\Models\Traits\HasRatingsTrait;
}
```

**PHPStan (level 10):** il trait è `@template TModel of Model`. Ogni host diretto **deve**
dichiarare `@use HasRatingsTrait<static>` altrimenti `missingType.generics`; i figli che ereditano
da quell'host non devono ripetere il trait. Relazioni morph: sempre `morphToManyX()` (RelationX),
mai `morphToMany()` diretto. Sync per `extra_attributes` usa `Rating::getClassName()::withExtraAttributes()`
(modello Rating del modulo caller).

**Ownership relazioni:** `ratings()`, `myRatings()` e `ratingObjectives()` sono relazioni Eloquent
e devono restare su model o trait del model. Non spostarle in `Services` e non creare Actions
generiche come proxy della relazione: Laravel risolve eager loading, `whereHas`, accesso property e
return type partendo dal metodo relation sul model. Le Spatie Queueable Actions sono corrette per
use case operativi che usano le relation, non per definirle.

**Checklist:**
- [ ] Module defines own `Rating` model extending `BaseRating`
- [ ] Module uses `HasRatingsTrait` on the direct rating-aware host with `@use HasRatingsTrait<static>`
- [ ] Rating rules defined in `RuleEnum` or config
- [ ] Validation rules applied via `getRatingsRules()`
- [ ] Tests cover polymorphic relationships
- [ ] Nessun `*Service` o Action generica sostituisce le relation del trait

---

### 2. Audit Trail Pattern

**Purpose:** Track who rated what, when, and what changed.

**Implementation:**

```php
// Rating model with audit columns
namespace Modules\Rating\Models;

class BaseRating extends Model
{
    protected $fillable = [
        'ratable_id',
        'ratable_type',
        'title',
        'value',
        'rule',
        'is_readonly',
        'user_id',           // Who rated
        'rated_at',          // When
        'extra_attributes',  // Schemaless audit data
    ];

    protected $casts = [
        'extra_attributes' => SchemalessAttributes::class,
        'rated_at' => 'datetime',
    ];

    // Track changes via schemaless JSON
    public function recordAudit(string $action, array $data): void
    {
        $this->extra_attributes['audit_log'][] = [
            'action' => $action,
            'user_id' => auth()->id(),
            'timestamp' => now()->toIso8601String(),
            'data' => $data,
        ];
        $this->save();
    }
}

// Usage
$rating = Rating::find(1);
$rating->recordAudit('updated', ['old_value' => 3, 'new_value' => 4]);
```

**Checklist:**
- [ ] Audit columns present: `user_id`, `rated_at`, `extra_attributes`
- [ ] Schemaless JSON stores historical changes
- [ ] Audit queries implemented in actions
- [ ] Events fire on create/update for logging
- [ ] Tests verify audit trail integrity

---

### 3. Score Aggregation Pattern

**Purpose:** Calculate real-time statistics (avg, sum, count) from distributed ratings.

**Implementation:**

```php
// Action for aggregation
namespace Modules\Rating\Actions\HasRating;

class GetSumByModelRatingIdAction
{
    public function execute(Model $model, int $rating_id): float
    {
        return $model->ratings()
            ->where('rating_id', $rating_id)
            ->sum('value');
    }
}

class GetAverageByModelRatingIdAction
{
    public function execute(Model $model, int $rating_id): float
    {
        return $model->ratings()
            ->where('rating_id', $rating_id)
            ->average('value');
    }
}

// Usage in service
$sum = (new GetSumByModelRatingIdAction())->execute($scheda, 5);
$avg = (new GetAverageByModelRatingIdAction())->execute($scheda, 5);

// Via computed property (Eloquent 8.3+)
class Scheda extends Model
{
    #[Attribute]
    public function totalScore(): float
    {
        return $this->ratings()->sum('value');
    }
}
```

**Checklist:**
- [ ] Actions for sum, avg, count per rating ID
- [ ] Computed properties for quick access
- [ ] Caching via `remember()` for high-traffic models
- [ ] Background jobs for heavy aggregations
- [ ] Tests verify calculation accuracy

---

### 4. Category Management Pattern

**Purpose:** Organize ratings into logical groups (e.g., technical, behavioral, financial).

**Implementation:**

```php
// Enum for rating categories
namespace Modules\Rating\Enums;

enum RatingCategoryEnum: string
{
    case Technical = 'technical';
    case Behavioral = 'behavioral';
    case Financial = 'financial';
    case Hierarchical = 'hierarchical';
}

// Rating model with category
class Rating extends BaseRating
{
    protected $casts = [
        'category' => RatingCategoryEnum::class,
    ];

    public function scopeByCategory(Builder $query, RatingCategoryEnum $category): Builder
    {
        return $query->where('category', $category->value);
    }

    public function scopeTechnical(Builder $query): Builder
    {
        return $query->byCategory(RatingCategoryEnum::Technical);
    }
}

// Usage
$technical = $model->ratings()->technical()->get();
$financial = $model->ratings()->byCategory(RatingCategoryEnum::Financial)->get();
```

**Checklist:**
- [ ] Category enum defined and used
- [ ] Database migration adds `category` column
- [ ] Scopes for common categories
- [ ] UI groups ratings by category
- [ ] Tests verify filtering by category

---

### 5. Hierarchical Ratings Pattern

**Purpose:** Support nested rating levels (e.g., parent task ratings → subtask ratings).

**Implementation:**

```php
// Parent-child relationships
class Rating extends BaseRating
{
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Rating::class, 'parent_rating_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Rating::class, 'parent_rating_id');
    }

    public function scopeRoot(Builder $query): Builder
    {
        return $query->whereNull('parent_rating_id');
    }
}

// Recursive aggregation
public function calculateHierarchicalScore(): float
{
    $score = $this->value ?? 0;

    foreach ($this->children as $child) {
        $score += $child->calculateHierarchicalScore();
    }

    return $score;
}
```

**Checklist:**
- [ ] Parent-child foreign key setup
- [ ] Recursive calculation methods
- [ ] Closure table or path enumeration for deep queries
- [ ] Tests for nested structures
- [ ] UI supports collapsible hierarchy

---

## ⚠️ Anti-Patterns

### Anti-Pattern #1: Denormalized Ratings

**❌ Bad:**
```php
// Storing all ratings in single JSON column
class Scheda extends Model
{
    public function ratings(): array
    {
        return json_decode($this->all_ratings_json, true);
    }
}
// Problem: Can't query, filter, or aggregate efficiently
```

**✅ Good:**
```php
// Proper normalization
class Scheda extends Model
{
    public function ratings(): MorphMany
    {
        return $this->morphMany(Rating::class, 'ratable');
    }
}
```

---

### Anti-Pattern #2: Synchronous Aggregation on Every Request

**❌ Bad:**
```php
// Recalculating sum on every page load
public function getTotalScore()
{
    return $this->ratings()->sum('value'); // N+1 query
}
```

**✅ Good:**
```php
// Cache or queue
public function getTotalScore(): float
{
    return Cache::remember(
        "scheda.{$this->id}.total_score",
        now()->addHours(1),
        fn () => $this->ratings()->sum('value')
    );
}

// Or background job
dispatch(new RecalculateScoresJob($this->id));
```

---

### Anti-Pattern #3: Missing Validation Rules

**❌ Bad:**
```php
// No rule validation
$rating = Rating::create([
    'value' => $request->value, // Could be -100 or "string"
]);
```

**✅ Good:**
```php
// Define rules
class Rating extends BaseRating
{
    protected $rules = [
        'value' => 'numeric|min:0|max:5',
        'title' => 'required|string|max:255',
    ];
}

// Validate on create/update
$validated = $request->validate($rating->rules());
```

---

## 📋 Implementation Checklist

### Before Adding New Rating Type

- [ ] Database migration created (table, columns, indexes)
- [ ] Model created or trait applied
- [ ] Validation rules defined in enum or config
- [ ] Filament resource created (Resource, List, Form)
- [ ] Permission policy defined (RatingPolicy)
- [ ] Tests written (create, update, delete, aggregate, validation)
- [ ] Documentation added to docs/index.md
- [ ] PHPStan L10 passes
- [ ] Links updated in README.md

### Before Modifying Rating Logic

- [ ] Audit trail recorded (user_id, rated_at)
- [ ] Cache invalidated (if applicable)
- [ ] Tests updated
- [ ] Database transaction wraps multi-step operations
- [ ] Events dispatched for external listeners
- [ ] Related models notified (parent, children, dependents)

---

## Related Resources

- [Best Practices](raccolta-conoscenza.md#best-practices-85c42c903f): DRY, KISS, clean code
- [Architecture](raccolta-architettura.md#architecture-4e03c430fc): Detailed system design
- [Troubleshooting](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f): Common issues & solutions
- [Wiki Concepts](../concepts): Schemaless attributes, polymorphism


<a id="architecture-rules-0166b43811"></a>

## Architectural Rules & Guidelines

Fonte `architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Architectural Rules & Guidelines"
type: rule
tags: [architecture, rules, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "architecture rules"
related:
  - "./architecture.md"
status: draft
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


<a id="architecture-4e03c430fc"></a>

## Rating Architecture

Fonte `architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Architecture"
type: concept
tags: [architecture, rating]
created: 2026-07-14
updated: 2026-09-22
qmd: "architecture"
related:
  - "./best-practices.md"
~~~

</details>

# Rating Architecture

Lightweight reference to architecture. See consolidated documentation:

- [README](../../README.md) — Overview and module description
- [FAQ](raccolta-funzionalita.md#faq-08c93eef77) — Quick answers (implementation, database, Filament, testing, performance, security, troubleshooting, upgrade)
- [Index](../../index.md) — Navigation to wiki analysis

## Core Design

**Polymorphic ratings system** for any Eloquent model.

- One rating per user per entity (unique constraint)
- 1-5 score scale, optional comments
- HasRatingsTrait for model integration
- QueueableAction pattern for business logic
- Event-driven cache invalidation
- Multi-language translation support

## Key Tables

```
ratings (rateable_type, rateable_id, user_id, score, comment, timestamps)
rating_categories (id, name, description, timestamps)
```

**Indexes:** (rateable_type, rateable_id), (user_id), (score), (created_at)

## Consumer Pattern

Any module uses Rating via trait:

```php
use Modules\Rating\Models\Traits\HasRatingsTrait;

class Product extends Model {
    use HasRatingsTrait;
}

// Available methods
$product->ratings;          // Relations
$product->averageRating();  // Average score
$product->ratedBy($user);   // Check user rated
```

**Circular dependency rule:** Rating never imports from consumers (User, Product, Service, Employee). Reverse dependency only (consumer → Rating via trait, Actions, Events).

## Quality Gates

- **PHPStan Level 10** compliance
- **PHPMD** cleancode, codesize, design rules
- **PHP Insights** best practices
- **Pest tests** with 80%+ coverage
- **Migrations** use XotBaseMigration for tenant-awareness

---

## 🏗️ System Design

### Core Components Architecture

#### 1. **Rating Model** - Central Data Entity
```php
<?php

declare(strict_types=1);

namespace Modules\Rating\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\SchemalessAttributes\Casts\SchemalessAttributes;

/**
 * Rating valutazione utilizzato in tutti i moduli.
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $rule
 * @property bool $is_readonly
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property array $extra_attributes
 */
class Rating extends Model
{
    protected $connection = 'rating'; // Connessione dedicata

    protected $table = 'ratings';

    protected $fillable = [
        'title',
        'description',
        'rule',
        'is_readonly',
        'extra_attributes',
    ];

    protected $casts = [
        'is_readonly' => 'boolean',
        'extra_attributes' => SchemalessAttributes::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'is_readonly' => 'boolean',
            'extra_attributes' => SchemalessAttributes::class,
        ]);
    }
}
```

#### 2. **HasRatingsTrait** - Shared Business Logic
```php
<?php

declare(strict_types=1);

namespace Modules\Rating\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

/**
 * Trait per aggiungere funzionalità di rating a qualsiasi modello.
 */
trait HasRatingsTrait
{
    /**
     * Get the rating model class.
     *
     * @return string
     */
    protected function getRatingClass(): string
    {
        $rating_class = Str::of(static::class)
            ->before('\Models\\')
            ->append('\Models\Rating')
            ->toString();

        return $rating_class;
    }

    /**
     * Sync ratings for this record with given criteria.
     *
     * @param array<string, mixed> $criteria
     * @return Collection
     */
    public function syncRatingsWhere(array $criteria): Collection
    {
        $rating_class = $this->getRatingClass();

        // Get existing ratings for this record type
        $ratings = $this->ratings()
            ->wherePivot('extra_attributes', $criteria)
            ->get();

        // Sync ratings for this specific record
        return $this->ratings()
            ->wherePivot('extra_attributes', array_merge($criteria, [
                'ratable_id' => $this->getKey(),
                'ratable_type' => static::class,
            ]))
            ->get();
    }

    /**
     * Get ratings filtered by criteria from database directly.
     *
     * @param array<string, mixed> $criteria
     * @return Collection
     */
    public function getRatingsWhere(array $criteria): Collection
    {
        $rating_class = $this->getRatingClass();

        return $rating_class::whereHas('ratable', function (Builder $query): void {
            $query->where('ratable_id', $this->getKey())
                   ->where('ratable_type', static::class);
        })->wherePivot('extra_attributes', $criteria)->get();
    }

    /**
     * Get validation rules from ratings.
     *
     * @param string $prefix
     * @param string $suffix
     * @return array<string, string>
     */
    public function getRatingsRules(string $prefix = '', string $suffix = ''): array
    {
        $ratings = $this->getRatingsWhere(['anno' => $this->anno ?? now()->year]);

        $rules = [];
        foreach ($ratings as $rating) {
            if ($rating->rule) {
                $rules[$prefix . $rating->id . $suffix] = $rating->rule;
            }
        }

        return $rules;
    }

    /**
     * Get validation attributes for forms.
     *
     * @param string $prefix
     * @param string $suffix
     * @return array<string, string>
     */
    public function getRatingsValidationAttributes(string $prefix = '', string $suffix = ''): array
    {
        $ratings = $this->getRatingsWhere(['anno' => $this->anno ?? now()->year]);

        $attributes = [];
        foreach ($ratings as $rating) {
            $attributes[$prefix . $rating->id . $suffix . '.label'] = $rating->title;
        }

        return $attributes;
    }
}
```

#### 3. **HasRatingsTrait Form Schema Pattern** - Presentation Logic

##### Purpose
Estrarre la generazione dello schema del form dei rating nel trait `HasRatingsTrait` per riutilizzo DRY tra i moduli che lo compongono.

##### Implementation

```php
// In HasRatingsTrait
public function getRatingsFormSchema(?object $caller = null): array
{
    $ratings = $this->ratings;
    $schema = [];
    $readonlyFields = $ratings->where('is_readonly', true);

    foreach ($ratings as $rating) {
        $fieldname = 'ratings.' . $rating->id . '.pivot.value';
        $label = strip_tags((string) ($rating->txt ?? $rating->title));
        $readOnly = (bool) ($rating->is_readonly ?? false);

        if (! $readOnly) {
            $item = TextInput::make($fieldname)
                ->label($label)
                ->numeric()
                ->nullable()
                ->columns(2)
                ->inlineLabel()
                ->live(onBlur: true)
                ->rules((string) ($rating->rule?->value ?? ''));

            if ($caller && method_exists($caller, 'recalculateReadonlyFields')) {
                $item->afterStateUpdated(function (Set $set, Get $get) use ($caller, $readonlyFields): void {
                    $caller->recalculateReadonlyFields($set, $get, $readonlyFields);
                });
            }
        } else {
            $item = TextEntry::make($fieldname)
                ->label($label)
                ->inlineLabel()
                ->default(Arr::get($this->data ?? [], $fieldname, 0));

            // Formattazione specifica del modulo (es. Importo -> money)
            if (Str::contains($label, 'Importo') && method_exists($item, 'money')) {
                $item->money('EUR'); // Configurabile via $caller
            }
        }
        $schema[] = $item;
    }

    return $schema;
}
```

> Nota: la firma corrente in `app/Models/Traits/HasRatingsTrait.php` tipizza `$caller` come `?RatingsFormCallerContract` (non `?object`) e accetta anche `?EloquentCollection $ratings`; lo snippet sopra è illustrativo del pattern, non un copia-incolla letterale del sorgente attuale — verificare il file per la firma esatta prima di riusarlo.

##### Usage in Module Pages

```php
// In module page (es. CompilaIndennitaResponsabilita)
protected function getFormSchema(): array
{
    return array_merge(
        [
            DatePicker::make('dal'),
            DatePicker::make('al'),
            Textarea::make('note')->columnSpanFull(),
        ],
        $this->getRatingsFormSchema($this) // Passa $this come $caller
    );
}

// I metodi di calcolo specifici del modulo restano nel page
public function getTot(Get $get): int { /* ... */ }
public function getImportoMensileCalcolato(Get $get): float { /* ... */ }
```

##### Why This Pattern
- **DRY**: Elimina il loop duplicato `foreach ($this->ratings as $rating)`
- **KISS**: Il page implementa solo i calcoli specifici (`getTot`, `getImporto*`)
- **SOLID**: Il trait gestisce la logica di presentazione, il page la business logic
- **Safe**: `$caller` è opzionale; il trait funziona anche senza
- **Extensible**: I moduli possono iniettare comportamenti tramite `$caller` senza modificare il trait

##### Related Stories
- 5.90: resolveRatingClass() vs getClassName()
- 5.91: getRatingsFormSchema con parametro $caller

### 4. **RuleEnum** - Validation Rules Standardization
```php
<?php

declare(strict_types=1);

namespace Modules\Rating\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Regole di validazione predefinite per campi rating.
 */
enum RuleEnum: string implements HasLabel
{
    // Campi numerici 0-5 punti (autonomia, responsabilità)
    case ZeroFive = 'numeric|min:0|max:5';

    // Campi numerici 0-25 punti (totali)
    case NullableNumericMin0Max25 = 'nullable|numeric|min:0|max:25';

    // Campi percentuali 0-100
    case ZeroOneHundred = 'numeric|min:0|max:100';

    // Campi decimali valute (0-999.99)
    case NullableDecimalMin0Max99999 = 'nullable|decimal|min:0|max:999.99';

    // Campi booleani
    case NullableBoolean = 'nullable|boolean';

    // Campi testo
    case NullableStringMax255 = 'nullable|string|max:255';

    // Campi data
    case NullableDate = 'nullable|date';

    // Regola problematica
    case ZeroOrMin4Max25 = 'min:0|max:25|not_in:1,2,3'; // ⚠️ EVITARE

    public function getLabel(): string
    {
        return match($this) {
            static::ZeroFive => 'Punteggio da 0 a 5 punti',
            static::NullableNumericMin0Max25 => 'Valore da 0 a 25 punti',
            static::ZeroOneHundred => 'Percentuale da 0 a 100',
            static::NullableDecimalMin0Max99999 => 'Importo da 0 a 999.99',
            static::NullableBoolean => 'Campo booleano',
            static::NullableStringMax255 => 'Testo fino a 255 caratteri',
            static::NullableDate => 'Data opzionale',
            static::ZeroOrMin4Max25 => 'Totale punti (no 1,2,3)', // ⚠️ Legacy
            default => 'Regola di validazione',
        };
    }
}
```

---

## 🔄 Integration Patterns

### Cross-Module Communication Architecture

#### Publisher-Subscriber Pattern
```php
// Rating module pubblica eventi che altri moduli possono ascoltare
RatingCreated::dispatch($rating);
RatingUpdated::dispatch($rating, $oldValue, $newValue);

// In altri moduli
#[Subscribe(RatingCreated::class)]
public function handleRatingCreated(RatingCreated $event): void
{
    // Processare nuovo rating
    if ($event->rating->title === 'Performance Review') {
        // Logica specifica per performance
        $this->createPerformanceMetrics($event->rating);
    }
}
```

#### Service Locator Pattern
```php
// Centralizzazione dei servizi rating
interface RatingServiceInterface
{
    public function calculateRatingScore(Model $model, array $criteria): float;
    public function validateRatingData(array $data): array;
}

// Implementazione specifica modulo
class IndennitaRatingService implements RatingServiceInterface
{
    public function calculateRatingScore(Model $model, array $criteria): float
    {
        // Logica specifica indennità responsabilità
        $baseScore = $model->getRatingScore($criteria);

        // Applica coefficienti modulo
        return $baseScore * ($model->coefficente_calcolo ?? 1.0);
    }
}
```

---

## 🗄️ Database Optimization

### Schema Design Principles

1. **Connection Separation**: Ogni modulo usa la sua connessione dedicata
2. **Index Strategy**: Indici composti per performance ottimale
3. **Schemaless Attributes**: Dati dinamici gestiti con Spatie package

### Migration Pattern
```php
return new class extends XotBaseMigration
{
    protected ?string $model_class = Rating::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('rule', 255)->nullable();
            $table->boolean('is_readonly')->default(false);
            $table->schemalessAttributes('extra_attributes');

            // Indici per performance
            $table->index(['anno', 'title']);
            $table->index(['is_readonly']);

            $this->updateUser($table);
            $this->updateTimestamps($table);
        });
    }
}
```

---

## 🧪 Testing Architecture

### Unit Testing Strategy
```php
// Test dei trait methods
test('hasratings trait sync methods work correctly', function () {
    $model = TestModel::factory()->create(['anno' => 2024]);

    $ratings = $model->syncRatingsWhere(['anno' => 2024]);
    expect($ratings)->toHaveCount(3);

    $rules = $model->getRatingsRules();
    expect($rules)->toBeArray();
});

// Test validazione regole
test('ruleenum provides correct validation rules', function () {
    expect(RuleEnum::ZeroFive->value)->toBe('numeric|min:0|max:5');
    expect(RuleEnum::NullableNumericMin0Max25->value)->toBe('nullable|numeric|min:0|max:25');
});

// Test architettura modulare
test('cross-module rating integration', function () {
    $indennitaModel = IndennitaResponsabilita::factory()->create();
    $performanceModel = Performance::factory()->create();

    // Entrambi possono usare lo stesso trait con configurazioni diverse
    expect($indennitaModel->syncRatingsWhere(['anno' => 2024]))->toHaveCount(5);
    expect($performanceModel->syncRatingsWhere(['anno' => 2024]))->toHaveCount(7);
});
```

---

## 🚀 Performance Patterns

### Query Optimization
```php
// ✅ EVITARE N+1 QUERIES
$ratings = $model->ratings()->with('pivot')->get();

// ✅ INDICI COMPOSTI
$table->index(['anno', 'title', 'is_readonly']);

// ✅ WHERE CONDIZIONI OTTIMIZZATE
Rating::where('extra_attributes->anno', $anno)
    ->where('extra_attributes->type', 'performance')
    ->where('extra_attributes->is_active', true)
    ->get();

// ✅ LIMITARE RISULTATI
$ratings = Rating::wherePivot('extra_attributes->anno', $anno)
    ->limit(50)
    ->get();
```

---

## 📋 Quality Assurance

### Code Quality Standards
- **PHPStan Level 10**: Obbligatorio per tutto il codice
- **Laravel Pint**: Code formatting automatico
- **Pest Testing**: 100% coverage per nuove funzionalità
- **Type Safety**: Strict typing in tutti i metodi
- **Migrations**: XotBaseMigration per tenant-awareness (vedi Core Design)

### Documentation Standards
- **PHPDoc Completo**: Ogni metodo e classe documentata
- **Esempi Pratici**: Code examples per ogni pattern
- **Cross-Reference**: Link interni tra documentazione

---

## 🔗 External Dependencies

### Required Packages
```json
{
    "require": {
        "spatie/laravel-schemaless-attributes": "^3.0",
        "laravel/framework": "^12.0",
        "filament/filament": "^5.0"
    }
}
```

### Optional Integrations
```json
{
    "suggest": {
        "spatie/laravel-activitylog": "Per audit trail",
        "laravel/horizon": "Per performance monitoring"
    }
}
```

---

## 📖 Documentation Navigation

1. **[Quick Start](#quick-start)** - Setup rapido
2. **[Architecture](#architecture)** - Design del sistema
3. **[Integration](#integration-patterns)** - Comunicazione moduli
4. **[Database](#database-optimization)** - Schema e query
5. **[Testing](#testing-architecture)** - Strategie di test
6. **[Performance](#performance-patterns)** - Ottimizzazioni
7. **[API Reference](#api-reference)** - Dettagli metodi

Vedi anche: [FAQ](raccolta-funzionalita.md#faq-08c93eef77) per guida per-argomento e [Rating Module Analysis](../../docs/wiki/analysis/modules/rating/) per l'analisi wiki correlata.

---

## Note storiche (assorbite da un vecchio `ARCHITECTURE.md` di root)

Contenuto di un precedente `ARCHITECTURE.md` di root, assorbito qui durante la risoluzione di un conflitto di merge non risolto (2026-09-22). Non verificato riga per riga contro il codice attuale: trattarlo come promemoria storico, non come fonte di verità (per quella vedi le sezioni sopra, che riflettono il codice in `app/Models/Traits/HasRatingsTrait.php`).

- **Rating Model**: Core rating entity
- **Review System**: User-submitted reviews with moderation
- **Aggregation**: Rating calculations and statistics
- **Display Components**: Star display widgets
- Rating aggregation (average, count)
- User-specific ratings (prevent duplicate)
- Rateable trait for other models
- Filament admin interface for moderation
- Statistics dashboard widget

---

**Autore**: PTVX Development Team
**Versione**: 2.0.0
**Ultimo aggiornamento**: 2026-09-22 (merge conflict risolto; contenuto invariato nella sostanza, solo unificato)


<a id="contracts-naming-8570a3aea6"></a>

## Contracts Naming & Placement

Fonte `contracts-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "contracts naming"
issues: []
discussions: []
title: "Contracts Naming & Placement"
type: concept
created: 2026-07-12
updated: 2026-07-12
tags: [contract, naming, architecture, laraxot, rating]
related:
  - ../../../../docs/wiki/rules/module-contracts-naming-placement.md
status: draft
~~~

</details>

# Contracts Naming & Placement in Rating

> A contract is an **agreement**, not a PHP keyword. We name it `*Contract` and place it under `app/Contracts/`.

## Rule

- ✅ `app/Contracts/ExampleContract.php`
- ❌ `app/Interfaces/ExampleInterface.php`

## Why

- `Contract` describes the domain concept (a pact between components).
- `interface` describes a PHP implementation detail.
- One folder (`app/Contracts/`) keeps the module language consistent and reduces cognitive noise.
- Aligned with Laravel `Illuminate\Contracts\*` convention.

## Verification

```bash
bash bashscripts/tools/check-module-contracts-naming.sh
```

See the project rule for full rationale: `docs/wiki/rules/module-contracts-naming-placement.md`.


<a id="data-models-597474d653"></a>

## data models

Fonte `data-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "data models"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "data models"
issues: []
discussions: []
module: theme
topic: data-models
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="migration-patterns-737c68f22d"></a>

## migration patterns

Fonte `migration-patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migration patterns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migration patterns"
issues: []
discussions: []
module: theme
topic: migration-patterns
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="migrations-e1c370534d"></a>

## Rating Module: Migrations

Fonte `migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module: Migrations"
type: guide
tags: [migrations, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "MIGRATIONS"
related:
  - "./ON-DEMAND-PATTERN.md"
status: draft
~~~

</details>

# Rating Module: Migrations

## Overview

All migrations in this module follow the XotBaseMigration pattern with model-driven connection and table resolution.

## Pattern

```php
return new class extends XotBaseMigration {
    protected ?string $model_class = MyModel::class;

    public function up(): void
    {
        // Create or modify table
        $this->tableCreate(function (Blueprint $table) { ... });
        $this->tableUpdate(function (Blueprint $table) { ... });
    }
};
```

Key rules:
- Migrations extend `XotBaseMigration` (never `Migration`)
- Table name and connection derive from Model, never hard-coded
- Use `tableCreate()` for initial schema
- Use `tableUpdate()` for columns, modifications, and audit timestamps
- Use `$this->hasColumn()` for existence checks
- Call `$this->updateTimestamps($table, $softDeletes)` for audit columns

## Migrations

### 2023_01_01_000005: `create_rating_morph_table.php`
**Model:** `Rating` (pivot model)
**Table:** `rating_morph`
**Connection:** default (or custom from model)

Initial schema for `rating_morph` pivot table. Creates:
- Morph relationship columns (`model_type`, `model_id`)
- Foreign key to `ratings` table
- User relationship
- Value and note fields
- Winner flag and reward tracking

Audit columns added via `updateTimestamps()` with soft deletes.

### 2026_07_15_120003: `create_rating_morph_table.php`
**Model:** `RatingMorph`
**Table:** `rating_morph`
**Connection:** default (or custom from model)

**Consolidation note:** This migration consolidates two previous migrations:
- Old 2026_03_27_000001 `add_percentage_to_rating_morph_table.php` ❌
- Old 2026_03_27_000002 `add_percentage_to_rating_morph_table_on_rating_connection.php` ❌

Both were non-conforming (used `add_` prefix) and duplicated the same operation on the same table. Consolidated into single idempotent `tableCreate()` / `tableUpdate()` flow.

Adds:
- `percentage` column (decimal(10,3), nullable): calculated percentage for rating

The migration is idempotent: if table exists, it uses `tableUpdate()` to add columns only if missing.

## Model-Migration Parity

| Model | Migration | Table | Connection |
|-------|-----------|-------|------------|
| `Rating` | 2023_01_01_000005 | `ratings` | default |
| `RatingMorph` | 2026_07_15_120003 | `rating_morph` | default |

## History & Corrections

**Date:** 2026-07-15
**Scope:** Naming standard enforcement + migration consolidation
**Changes:**
- Removed non-conforming `add_percentage_to_rating_morph_table.php` (prefix violation)
- Removed non-conforming `add_percentage_to_rating_morph_table_on_rating_connection.php` (prefix + hardcoded connection violations)
- Created single consolidated `2026_07_15_120003_create_rating_morph_table.php`
- Added full documentation in this file

**Rationale:**
- Per migration naming standard: use `create_<table>_table.php` prefix, never `add_`
- Per XotBaseMigration pattern: connection derives from Model, never hard-coded
- Two separate migrations modifying the same table are operationally redundant
- Consolidated migration is idempotent via `hasColumn()` guards

## Testing

Run migrations:
```bash
php artisan migrate
```

Verify table structure:
```bash
php artisan tinker
>>> DB::table('rating_morph')->getColumns()
```

Verify audit columns:
```bash
>>> DB::table('rating_morph')->getColumns()
// Should show: created_at, updated_at, created_by, updated_by, deleted_at, deleted_by
```

## References

- XotBaseMigration: `Modules/Xot/app/Database/Migrations/XotBaseMigration.php`
- Pattern: `docs/wiki/patterns/migration-xot-base-pattern.md`
- Standard: `bashscripts/ai/.agents/rules/migration-naming-standard.md`


<a id="on-demand-pattern-1df90351a0"></a>

## On-Demand Pattern: Module Rating

Fonte `on-demand-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "on demand pattern"
issues: []
discussions: []
title: "On-Demand Pattern: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# On-Demand Pattern: Module **Rating**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Rating/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/index.md      # Indice rules modulo-specifiche (esiste anche INDEX.md, case-duplicate)
    ├── skills/index.md     # Indice skills modulo-specifiche (esiste anche INDEX.md, case-duplicate)
    ├── commands/index.md   # Indici commands (esiste anche INDEX.md, case-duplicate)
    └── memories/index.md   # Indice memories (esiste anche INDEX.md, case-duplicate)
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c rating` |
| Wiki locale | `Read ./laravel/Modules/Rating/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Rating/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="rating-architecture-42d7b4ef7a"></a>

## Rating System - Architecture Analysis & Fixes

Fonte `rating-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating System - Architecture Analysis & Fixes"
type: concept
tags: [rating, architecture]
created: 2026-07-14
updated: 2026-07-14
qmd: "rating architecture"
related:
  - "./readme-en.md"
status: stale
~~~

</details>

> Nota 2026-10-14 (docs-audit): Analisi nata da un errore di compilazione in IndennitaResponsabilita, modulo che non esiste in questo repository (ls laravel/Modules, 2026-10-14); lo stato 'Implementation Ready' non descrive il codice di Modules/Rating. Contenuto non riscritto, verificare prima di usarlo.

# Rating System - Architecture Analysis & Fixes

**Module**: Rating (Agnostic)
**Context**: IndennitaResponsabilita compilation error
**Date**: 2026-02-11
**Status**: Analysis Complete, Implementation Ready

---

## 📋 Current Problem Analysis

### Error Messages in IndennitaResponsabilita
```
The Responsabilità di spesa must be a number.
The Realizzazione piani e programmi must be a number.
The Supporto decisioni del Dirigente must be a number.
The selected tot is invalid.
```

### Root Cause Identified

1. **Missing Total Display**: The "tot" field (ID: 9) is calculated but not displayed in the form
2. **Rule Enforcement**: Rating rules are correctly defined as `numeric|min:0|max:5` but validation is happening
3. **Agonstic Rating Module**: Rating module works across multiple modules (IndennitaResponsabilita, Performance, Progressioni)
4. **Missing Totale Punti**: Total points are calculated in `getViewData()` but not shown to user

---

## 🔍 Rating Module Architecture (Agnostic)

### Module Structure
```
Rating/
├── app/
│   ├── Models/
│   │   ├── BaseRating.php          # Base model with schemaless attributes
│   │   ├── Rating.php              # Core Rating model (connection-specific)
│   │   └── Traits/
│   │       └── HasRatingsTrait.php # DRY methods for all modules
│   └── Enums/
│       └── RuleEnum.php            # Validation rules enumeration
├── docs/
│   ├── schemaless-attributes.md    # Schemaless attributes guide
│   └── rating-architecture.md      # This file
```

### Cross-Module Usage Pattern
```php
// Each module has its own Rating model extending BaseRating
Modules/IndennitaResponsabilita/Models/Rating.php
Modules/Performance/Models/Rating.php
Modules/Progressioni/Models/Rating.php

// All use the same HasRatingsTrait
class IndennitaResponsabilita extends BaseScheda {
    use HasRatingsTrait; // Provides getRatingsRules(), getRatingsValidationAttributes()
}
```

---

## 📊 Rating Records Analysis for Record 9053

### Current Ratings (Anno: 2025)
| ID | Title                        | Rule                    | Editable |
|----|-----------------------------|-------------------------|----------|
| 3  | Autonomia                   | numeric|min:0|max:5     | ✅      |
| 4  | Responsabilità              | numeric|min:0|max:5     | ✅      |
| 5  | Responsabilità di spesa     | numeric|min:0|max:5     | ✅      |
| 6  | Realizzazione piani e programmi | numeric|min:0|max:5 | ✅      |
| 7  | Supporto decisioni del Dirigente | numeric|min:0|max:5 | ✅      |
| 9  | tot                         | min:0|max:25|not_in:1,2,3 | ❌ (auto) |
| 10 | importo mensile calcolato    | null                    | ❌ (auto) |
| 11 | importo mensile attribuito   | null                    | ❌ (auto) |
| 12 | importo annuale attribuito   | null                    | ❌ (auto) |

### Issue Analysis
- **Fields 5, 6, 7**: Require numeric input 0-5, validation working correctly
- **Field 9 (tot)**: Auto-calculated but not displayed → User confusion
- **Missing total display**: Users can't see their current total while editing

---

## 🎯 Solution Strategy

### 1. Form Enhancement - Show Total Points
Add total display in compila.blade.php:

```blade
<table class="table-auto">
    <!-- existing rating rows -->
    @foreach($form_data['ratings'] as $k=>$rating)
        <!-- existing code -->
    @endforeach

    <!-- NEW: Total row -->
    <tr class="bg-gray-100 font-bold">
        <td align="right">TOTALE PUNTI:</td>
        <td align="right">
            <span class="text-lg">{{ $tot ?? 0 }}</span> / 25
        </td>
    </tr>
</table>
```

### 2. Validation Rules - Fix "tot" field issue
The "tot" field has rule `not_in:1,2,3` which means values 1, 2, 3 are invalid.
This is causing "The selected tot is invalid" error.

### 3. Documentation Updates
Update rating architecture docs with:
- Cross-module usage patterns
- Best practices for validation rules
- Total calculation examples

---

## 🔧 Implementation Plan

### Phase 1: Documentation Updates
1. ✅ Create this architecture analysis file
2. ⏳ Update Rating module docs
3. ⏳ Update IndennitaResponsabilita docs

### Phase 2: Form Fixes
1. ⏳ Add total display in compila.blade.php
2. ⏳ Fix "tot" field validation rule
3. ⏳ Improve user experience with real-time total updates

### Phase 3: Testing & Validation
1. ⏳ Test form with various input values
2. ⏳ Verify validation rules work correctly
3. ⏳ Ensure cross-module compatibility

---

## 📚 Documentation Updates Required

### Rating Module (Core)
- [x] rating-architecture.md (this file)
- [ ] Update schemaless-attributes.md with cross-module examples
- [ ] Add validation-rules.md with best practices

### IndennitaResponsabilita Module
- [ ] Update rating-usage.md with total display pattern
- [ ] Add troubleshooting.md for common validation errors
- [ ] Update form-validation.md with rule explanations

### Cross-Module References
- [ ] Performance module docs
- [ ] Progressioni module docs
- [ ] PTV module docs

---

## ✅ Validation Rules Best Practices

### Recommended Rule Patterns
```php
// Input fields (user editable)
'autonomia' => 'required|numeric|min:0|max:5'

// Total fields (auto-calculated)
'tot' => 'nullable|numeric|min:0|max:25' // Remove not_in:1,2,3

// Currency fields
'importo_mensile' => 'nullable|numeric|min:0|max:9999.99'
```

### Rules to Avoid
```php
// ❌ AVOID - not_in creates confusing validation
'tot' => 'min:0|max:25|not_in:1,2,3'

// ✅ BETTER - Let total be any valid value
'tot' => 'nullable|numeric|min:0|max:25'
```

---

## 🎯 Next Steps

1. **Immediate**: Fix "tot" field validation rule
2. **Short term**: Add total display to form
3. **Long term**: Standardize rating patterns across all modules

---

**Author**: Development Team
**Status**: Ready for Implementation
**Priority**: High (User-facing validation errors)


<a id="architecture-rules-4d0dbdfda3"></a>

## Architectural Rules & Guidelines

Fonte `wiki/architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architectural Rules & Guidelines"
type: alias
status: superseded
canonical: "bmad/architecture-rules.md"
qmd: "architecture-rules alias superseded"
~~~

</details>

# Architectural Rules & Guidelines

Documento identico al canonico: [architecture-rules.md](raccolta-storie-e-requisiti-parte-a.md#architecture-rules-1e5177acb6).

Canonico: `laravel/Modules/Rating/docs/bmad/architecture-rules.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="contracts-naming-8b4dac877e"></a>

## Contracts Naming & Placement

Fonte `wiki/contracts-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contracts Naming & Placement"
type: alias
status: superseded
canonical: "bmad/contracts-naming.md"
qmd: "contracts-naming alias superseded"
~~~

</details>

# Contracts Naming & Placement

Documento identico al canonico: [contracts-naming.md](raccolta-storie-e-requisiti-parte-b.md#contracts-naming-eed61dfe66).

Canonico: `laravel/Modules/Rating/docs/bmad/contracts-naming.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="data-models-bb02dbc437"></a>

## data models

Fonte `wiki/data-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: data-models
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
title: "data models"
type: note
status: stub
updated: 2026-10-07
tags: [docs, rating, wiki]
qmd: "data models rating"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="duplicate-ratings-table-migrations-01157375af"></a>

## RatingTable gemelle e doppia migration ratings

Fonte `wiki/redundancy/duplicate-ratings-table-migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
updated: 2026-09-26
qmd: "duplicate ratings table migrations"
discussions: []
title: "RatingTable gemelle e doppia migration ratings"
type: redundancy
owner: Modules/Rating
severity: medium-high
created: 2026-05-22
issues:
  - "https://github.com/laraxot/platform/issues/90"
related:
  - ../../redundancy-report.md
  - ../../../docs/redundancy-report.md
status: draft
~~~

</details>

# Tabelle Filament e migration `ratings`

## Classi Table (stesso resource)

Sotto `RatingResource/Tables/`:

- `RatingTable.php`: schema “zen” (title, type, toggle, …)
- `RatingsTable.php`: colonne id/slug/order/timestamps

Sotto `RatingMorphResource/Tables/`:

- `RatingMorphTable.php` + `RatingMorphsTable.php` (stesso anti-pattern typo/plurale).

Nessun riferimento esplicito nel grep resource → possibile **orfane** o risolte solo da convenzione `XotBaseResource`.

## Migration

- `database/migrations/2023_01_01_000000_create_ratings_table.php`
- `database/migrations/2026_03_12_180000_create_ratings_table.php`

**Azione:** una sola `create` owner; colonne in `tableUpdate`; **`git rm`** sui duplicati (mai `_archive_redundant`).

## Widget

`StatsOverview` duplicato in `Filament/Widgets/` e `HasRatingResource/Widgets/`.

## Tracker

[#90](https://github.com/laraxot/platform/issues/90).


<a id="rating-contract-over-baserating-02e6e1d25c"></a>

## Helper rating: tipizzare RatingContract, non BaseRating

Fonte `wiki/rules/rating-contract-over-baserating.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Helper rating: tipizzare RatingContract, non BaseRating"
type: rule
module: Rating
status: accepted
created: 2026-09-23
updated: 2026-09-23
qmd: "RatingContract formFieldLabel ratingFieldName BaseRating Assert implementsInterface closure fn"
related:
  - ../../../../../../bashscripts/ai/wiki/rules/prefer-contracts-over-abstract-classes.md
  - ../../../../../../bashscripts/ai/wiki/skills/prefer-contracts-over-abstract-classes.md
  - ../../../../../../bashscripts/ai/wiki/memories/prefer-contracts-over-abstract-classes.md
  - ../../bmad/architecture/rating-entity-helpers-home-in-ratingdata.md
  - ../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md
  - ../../bmad/stories/5.240-ratingcontract-closures-not-baserating.story.md
  - ../../bmad/stories/5.241-prefer-contracts-over-abstract-classes-second-brain.story.md
  - ../../../app/Models/Contracts/RatingContract.php
  - ../../../../../IndennitaResponsabilita/docs/prompts/04.md
~~~

</details>

# Rating: applicazione della legge generale

**SSoT progetto:** [`prefer-contracts-over-abstract-classes.md`](../../../../../../bashscripts/ai/wiki/rules/prefer-contracts-over-abstract-classes.md)

Qui solo l’esempio Rating.

## Signature

```php
public static function formFieldLabel(RatingContract $rating): string
public function decorateRatingField(RatingContract $rating, Component $component): Component
```

## Closure (04.md 97–101)

```php
->reject(static fn (RatingContract $rating): bool => $rating->parent_id !== null)
```

## Assert

```php
Assert::implementsInterface($ratingClass, RatingContract::class);
```

## Eccezione Eloquent

`class-string<BaseRating>` / `EloquentCollection<int, BaseRating>` OK per scope.
