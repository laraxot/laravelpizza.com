---
title: "Rating · Storie e requisiti parte d"
type: reference
qmd: "Rating Storie e requisiti parte d indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte d

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Git LFS vietato: linea guida e prototipo .gitattributes](#no-git-lfs-951c683086) · `bmad/no-git-lfs.md`
- [On-Demand Pattern: Module Rating](#on-demand-pattern-cb3ebc2a3e) · `bmad/on-demand-pattern.md`
- [Architectural Patterns – Rating](#patterns-dd7bfcaab5) · `bmad/patterns.md`
- [Performance Optimization: Module Rating](#performance-optimization-5573899d5c) · `bmad/performance-optimization.md`
- [Ponytail audit: Rating (over-engineering)](#ponytail-audit-over-engineering-dea99cba71) · `bmad/ponytail-audit-over-engineering.md`
- [PRD: Rating Module](#prd-79802d22a0) · `bmad/prd.md`
- [Rating - Product Launch Plan](#product-launch-plan-13305bc32a) · `bmad/product-launch-plan.md`
- [Product Requirements Document (PRD)](#product-requirements-5e70761d9e) · `bmad/product-requirements.md`
- [Rating - Product Roadmap](#product-roadmap-9317be5e6c) · `bmad/product-roadmap.md`
- [Rating - Product Strategy](#product-strategy-695248555d) · `bmad/product-strategy.md`
- [Rating Module - Product Launch Plan](#product-launch-plan-a5418d4738) · `bmad/product_launch_plan.md`
- [Rating Module - Product Roadmap](#product-roadmap-9296c9e98d) · `bmad/product_roadmap.md`
- [Rating Module - Product Strategy](#product-strategy-93642db900) · `bmad/product_strategy.md`
- [Project context: Rating](#project-context-ea3f0ed968) · `bmad/project-context.md`
- [Project Structure: Module Rating](#project-structure-84c6cafd7f) · `bmad/project-structure.md`
- [Rating: scopo del modulo e come raggiungerlo meglio](#purpose-700e645eb4) · `bmad/purpose.md`
- [QMD Setup: Module Rating](#qmd-setup-37a6f61169) · `bmad/qmd-setup.md`
- [Audit di qualita: modulo Rating](#quality-audit-646020474e) · `bmad/quality-audit.md`
- [Quality Report: Rating](#quality-report-77030500f2) · `bmad/quality-report.md`
- [Rating: Quick Reference](#quick-reference-82a7904bc7) · `bmad/quick-reference.md`
- [Rating System - Architecture Analysis & Fixes](#rating-architecture-839bfb1c4e) · `bmad/rating-architecture.md`
- [Analisi: tipi di campo per value in rating_morph (intero, decimal, select, radio, testo, condizionale)](#ratings-value-field-types-5a77a4a4b9) · `bmad/ratings-value-field-types.md`
- [⭐ Rating: English presentation](#readme-en-c8f47ad8ea) · `bmad/readme-en.md`
- [redundancy analysis](#redundancy-analysis-63c258be24) · `bmad/redundancy-analysis.md`
- [Rating redundancy audit 2026-05-21](#redundancy-audit-rating-980da6107f) · `bmad/redundancy-audit-rating.md`
- [Rating redundancy audit 2026-05-21](#redundancy-audit-6f9a5612c3) · `bmad/redundancy-audit.md`
- [Redundancy Report: Modulo Rating](#redundancy-report-9052abe051) · `bmad/redundancy-report.md`
- [redundancy analysis](#redundancy-analysis-0e76d0b81c) · `bmad/redundancy_analysis.md`
- [Release e README marketing: Rating](#release-marketing-standard-dc74fde393) · `bmad/release-marketing-standard.md`
- [Criteri di accettazione per le fasi](#acceptance-criteria-be00f9033a) · `bmad/roadmap/acceptance-criteria.md`

<a id="no-git-lfs-951c683086"></a>

## Git LFS vietato: linea guida e prototipo .gitattributes

Fonte `bmad/no-git-lfs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Git LFS vietato: linea guida e prototipo .gitattributes"
type: guideline
module: Rating
updated: 2026-09-01
qmd: "git lfs vietato gitattributes prototipo binari blob normali rating puntatori immagini"
tags: [docs, rating, bmad]
status: superseded
superseded_by: ../no-git-lfs.md
~~~

</details>

# Git LFS non si usa in questo progetto

Vale per il repo root, per `bashscripts/` e per ogni modulo e tema. Questo modulo non fa
eccezione.

## La regola

I binari: immagini, font, PDF, archivi: si versionano come **blob git normali**.

Vietato:

- aggiungere `filter=lfs diff=lfs merge=lfs` in un qualunque `.gitattributes`;
- eseguire `git lfs install` o `git lfs track` dentro questo repo;
- committare come contenuto di un file il testo `version https://git-lfs.github.com/spec/v1`.

## Perche'

Non e' una preferenza di stile, e' il risultato di incidenti ripetuti.

- **Gli asset sono piccoli.** Circa 10 MB in tutto il progetto: LFS non porta nessun
  beneficio e aggiunge un punto di rottura.
- **I puntatori orfani.** LFS ha prodotto piu' volte file il cui contenuto committato era
  il testo del puntatore invece del binario. Il push viene respinto con
  `GH008: unknown Git LFS objects`, e a runtime immagini e SVG sono rotti.
- **Il workflow multi-org lo rende irrecuperabile.** Questo progetto pubblica su due
  organizzazioni (`laraxot` e `provtv`). Gli oggetti LFS non erano presenti su entrambe:
  un puntatore che punta a un oggetto che nessun remote ha e' un file perduto.

## Il prototipo

Fonte unica: `bashscripts/templates/gitattributes.module`. Il `.gitattributes` di questo
modulo ne e' una copia identica e **non va modificato a mano**: si modifica il prototipo e
si rilancia il sync, altrimenti alla propagazione successiva la modifica sparisce.

```bash
bash bashscripts/templates/sync-gitattributes-modules.sh
```

```gitattributes
# Prototipo .gitattributes per laravel/Modules/* e laravel/Themes/*
# Canon: bashscripts/ai/wiki/rules/no-git-lfs.md
# Sync:  bash bashscripts/templates/sync-gitattributes-modules.sh
#
# Git LFS VIETATO. I binari sono blob git normali.
# Mai: filter=lfs / diff=lfs / merge=lfs

* text=auto

*.css linguist-vendored
*.scss linguist-vendored
*.js linguist-vendored
CHANGELOG.md export-ignore

# Binari come blob git normali: NIENTE git-lfs.
# `binary` disattiva diff e normalizzazione di fine riga.
# `!filter` annulla un eventuale filter.lfs ereditato dalla configurazione di sistema:
# e' questa la protezione vera, perche' filter.lfs.* puo' restare installato sulla
# macchina per altri progetti e senza `!filter` verrebbe applicato anche qui.
*.png binary !filter
*.jpg binary !filter
*.jpeg binary !filter
*.gif binary !filter
*.webp binary !filter
*.ico binary !filter
*.svg binary !filter
*.pdf binary !filter
*.zip binary !filter
*.woff binary !filter
*.woff2 binary !filter
*.ttf binary !filter
*.eot binary !filter
*.otf binary !filter
*.mp4 binary !filter
*.psd binary !filter
*.phar binary !filter
*.db binary !filter
*.sqlite binary !filter
```

### Perche' `binary !filter` e non solo `binary`

`binary` disattiva diff e normalizzazione di fine riga, ma **non** impedisce a un filtro
LFS di intervenire. `!filter` annulla per path qualunque `filter.lfs` ereditato.

Serve davvero: su questa macchina `filter.lfs.*` e' installato a livello **system**
(`git config --system`) e serve ad altri progetti: `<repo progetto>` ha 38 file
(`git config --system`) e serve ad altri progetti: `base_predict_fila5` ha 38 file
legittimamente in LFS. Non si disinstalla il pacchetto. Cio' che tiene questo monorepo
fuori da LFS non e' l'assenza del filtro, e' il `!filter` del prototipo.

### Una sola `.gitattributes` per modulo

Solo la root del modulo puo' averne una. Una `.gitattributes` in una sottocartella
sovrascrive la policy per i path che copre, ed e' il modo in cui LFS e' rientrato dalla
finestra le altre volte. Lo script di sync le cancella.

## Verifica

```bash
bash bashscripts/tools/check-no-git-lfs.sh
```

Esce 0 se pulito, 1 con l'elenco. Controlla sei cose: righe `filter=lfs` attive nei
`.gitattributes` (le righe di commento del prototipo citano la stringa e sono escluse),
marker di conflitto negli stessi file, puntatori nei file committati, file tracciati da
LFS, hook LFS in `.git/hooks/`, e testo di puntatore annegato dentro artefatti di build.

Due trappole che quel controllo evita e che a mano si sbagliano:

1. **`grep filter=lfs` da 12 risultati anche quando tutto e' pulito**, perche' il
   prototipo cita la stringa nella propria intestazione. Va cercata la riga *attiva*:
   `grep "^[^#]*filter=lfs"`.
2. **Invocare `git lfs` ricrea cio' che si sta verificando.** Un `git lfs ls-files` di
   controllo riscrive `lfs.repositoryformatversion` nel config locale. Se la sezione
   `[lfs]` ricompare dopo un check, l'ha creata il check.

## Se LFS e' rientrato

Ripulire i `.gitattributes` non basta: `git lfs install` lascia hook e configurazione
dentro `.git/`, che nessuna ricerca sui file versionati trova. Il monorepo ha un repo per
la root, uno per `laravel/`, uno per `bashscripts/` e uno per ogni modulo e tema: la
bonifica va ripetuta su ognuno.

```bash
for d in . laravel bashscripts laravel/Modules/*/ laravel/Themes/*/; do
  [ -e "$d/.git" ] || continue
  (cd "$d" && git lfs uninstall --local)
  (cd "$d" && git config --local --remove-section lfs 2>/dev/null)
done
```

`--local` e' la parola chiave: agisce sul singolo repository e non tocca l'installazione
di sistema.

## Se un file e' diventato un puntatore

In un conflitto fra un lato puntatore e un lato con contenuto reale, si tiene **sempre il
contenuto reale**. Se entrambi i lati sono puntatori, si recupera dalla cache locale:

```bash
oid=$(sed -n 's|^oid sha256:||p' path/al/file.svg | head -1)
cp ".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid" path/al/file.svg
```

Il caso peggiore non e' il puntatore ma il **blob ibrido**: le tre righe del puntatore e,
subito sotto, il payload reale, nato da un merge risolto concatenando invece di scegliere.
`git lfs ls-files` non lo elenca perche' non e' un puntatore valido, il file si apre e
sembra pieno, ma nessun parser lo accetta. Si riconosce dalla dimensione: pesa esattamente
il payload piu' l'intestazione.

## Non tutto cio' che sembra rotto viene da LFS

Verificato su questo progetto il 1 settembre 2026: **1355 fra immagini e PDF esaminati per
magic number, zero puntatori**. Le 43 immagini con header non valido avevano due cause
diverse, nessuna delle due LFS:

- **39** erano placeholder da 3 byte con dentro la stringa `png`, artefatti di un test
  finiti committati;
- **4** erano stub markdown a cui era rimasta l'estensione `.png` / `.jpg`, prodotti da una
  de-duplicazione che aveva sostituito il binario con un rimando a un percorso canonico
  mai esistito. Recuperate dalla storia del modulo.

Prima di dare la colpa a LFS conviene guardare i primi byte del file: un puntatore comincia
con `version https://git-lfs.github.com/spec/v1`, e qualunque altra cosa e' un altro
problema.

## Canone

`bashscripts/ai/wiki/rules/no-git-lfs.md`: regola completa, storico degli incidenti e
procedura per gli oggetti mancanti in push.


<a id="on-demand-pattern-cb3ebc2a3e"></a>

## On-Demand Pattern: Module Rating

Fonte `bmad/on-demand-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "On-Demand Pattern: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
qmd: "on-demand pattern   module **rating** rating"
~~~

</details>

# On-Demand Pattern: Module **Rating**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../../docs/wiki/rules/on-demand-pattern.md)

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

- [Global On-Demand Pattern](../../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](./wiki/index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="patterns-dd7bfcaab5"></a>

## Architectural Patterns – Rating

Fonte `bmad/patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Architectural Patterns – Rating"
type: guide
tags: [patterns, architecture, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating patterns"
related:
  - "./BEST_PRACTICES.md"
  - "./architecture.md"
  - "./TROUBLESHOOTING.md"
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

- [Best Practices](raccolta-storie-e-requisiti.md#best-practices-49f27d871c): DRY, KISS, clean code
- [Architecture](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac): Detailed system design
- [Troubleshooting](raccolta-storie-e-requisiti.md#troubleshooting-111e2f900b): Common issues & solutions
- [Wiki Concepts](./wiki/concepts/): Schemaless attributes, polymorphism


<a id="performance-optimization-5573899d5c"></a>

## Performance Optimization: Module Rating

Fonte `bmad/performance-optimization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Performance Optimization: Module Rating"
type: alias
status: superseded
canonical: "bmad/PERFORMANCE-OPTIMIZATION.md"
qmd: "performance-optimization alias superseded"
~~~

</details>

# Performance Optimization: Module Rating

Documento identico al canonico: [PERFORMANCE-OPTIMIZATION.md](raccolta-storie-e-requisiti.md#performance-optimization-c5e57a669d).

Canonico: `laravel/Modules/Rating/docs/bmad/PERFORMANCE-OPTIMIZATION.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="ponytail-audit-over-engineering-dea99cba71"></a>

## Ponytail audit: Rating (over-engineering)

Fonte `bmad/ponytail-audit-over-engineering.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Ponytail audit: Rating (over-engineering)"
type: guide
tags: [ponytail, audit, over, engineering, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "ponytail audit over engineering"
related:
  - "./prd.md"
status: draft
~~~

</details>

# Ponytail audit: Rating (over-engineering)

**Ultimo run:** 2026-06-30
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/<nome repository>/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md).

## Collegamenti

- [wiki/concepts/ponytail-audit.md](raccolta-verifiche.md#ponytail-audit-d481ec70c6)


<a id="prd-79802d22a0"></a>

## PRD: Rating Module

Fonte `bmad/prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PRD: Rating Module"
type: guide
tags: [prd, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "prd"
related:
  - "./product-launch-plan.md"
status: superseded
superseded_by: ../prd.md
~~~

</details>

# PRD: Rating Module

## 📋 Overview
- **Author:** Gemini CLI
- **Status:** Draft
- **Target Release:** 1.0.0

## ❓ Problem Statement
Specialized logic for Rating needs a dedicated, type-safe Module to ensure maintainability.

## 🎯 Goals & Success Metrics
- **Goal 1:** 100% PHPStan L10 compliance.
- **Goal 2:** Seamless integration with XotBase.


<a id="product-launch-plan-13305bc32a"></a>

## Rating - Product Launch Plan

Fonte `bmad/product-launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating - Product Launch Plan"
type: guide
tags: [product, launch, plan, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "product launch plan"
related:
  - "./product-requirements.md"
status: superseded
superseded_by: ../product-launch-plan.md
~~~

</details>

# Rating - Product Launch Plan

> Piano di lancio. Modulo.
> Launch readiness stimata: 64%.

## Obiettivo del lancio

Rilasciare **Rating** in modo controllato, misurabile e coerente con il suo ruolo: outcome, rating e segnali di preferenza/mercato.

## Audience interna

- owner di modulo o tema
- admin/operatori
- sviluppatori che dipendono dal componente

## Criteri di readiness

- PRD e roadmap aggiornati
- test critici verdi
- smoke test del runtime completato
- gap P0 documentati o chiusi

## Piano di rilascio

### Fase 1 - Internal readiness
- confermare scope
- verificare quality gates
- aggiornare docs e issue

### Fase 2 - Controlled rollout
- abilitare il componente nel flusso reale
- monitorare errori, regressioni e feedback

### Fase 3 - Post-launch review
- confrontare outcome e target
- spostare i gap residui nel backlog

## Metriche di lancio

| Metrica | Target |
|--------|--------|
| Regressioni P0 | 0 |
| Issue bloccanti dopo rilascio | < 5% delle issue aperte |
| Documentazione di supporto aggiornata | 100% |

## Rischi

- lancio di superfici non ancora supportate dal backend
- documentazione non aderente al codice reale
- dipendenze inter-modulo sottostimate

## Collegamenti

- [PRD](raccolta-storie-e-requisiti-parte-d.md#prd-79802d22a0)
- [User Research](raccolta-storie-e-requisiti-parte-j.md#user-research-8ac0dacc57)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="product-requirements-5e70761d9e"></a>

## Product Requirements Document (PRD)

Fonte `bmad/product-requirements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Product Requirements Document (PRD)"
type: guide
tags: [product, requirements, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "product requirements"
related:
  - "./product-roadmap.md"
status: superseded
superseded_by: ../product-requirements.md
~~~

</details>

# Product Requirements Document (PRD)

## Metadata

| Campo | Valore |
|-------|--------|
| **Version** | 1.0.0 |
| **Status** | Approved |
| **Last Updated** | 2026-03-03 |
| **Owner** | User Team |
| **Module** | Rating |
| **Repository** | laraxot/module_rating_fila5 |

---

## 1. Panoramica del Prodotto

### Descrizione Breve
Il modulo Rating fornisce un sistema per **ratings e valutazioni** con supporto per attributi schemaless. Permette di aggiungere valutazioni a qualsiasi entità.

### Visione
Sistema flessibile per:
- User ratings
- Reviews
- Feedback
- Polling

---

## 2. Problema

### Problema Risolto
- Ratings hardcoded
- Schema rigido
- Difficoltà estensione

---

## 3. Soluzione Proposta

### Funzionalità

#### 3.1 Rating System
- [x] Star ratings
- [x] Numerical ratings
- [x] Thumbs up/down
- [x] Custom scales

#### 3.2 Review System
- [x] Text reviews
- [x] Photos
- [x] Responses
- [x] Moderation

#### 3.3 Schemaless
- [x] Dynamic attributes
- [x] No migration needed
- [x] Flexible schema

---

## 4. Scope

### In Scope
- [x] Star ratings
- [x] Reviews
- [x] Schemaless attributes

### Out of Scope
- [ ] Gamification

---

## 5. Dipendenze

### Esterne
| Pacchetto | Scopo |
|-----------|-------|
| spatie/laravel-schemaless-attributes | Attributi dinamici |

### Interne
Xot, Tenant, User


<a id="product-roadmap-9317be5e6c"></a>

## Rating - Product Roadmap

Fonte `bmad/product-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating - Product Roadmap"
type: guide
tags: [product, roadmap, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "product roadmap"
related:
  - "./product-strategy.md"
status: superseded
superseded_by: ../product-roadmap.md
~~~

</details>

# Rating - Product Roadmap

> Documento vivente. Modulo.
> Maturita' stimata: 64% implementato, 36% gap residuo.

## Visione di avanzamento

Questo roadmap traduce il PRD in sequenza di rilascio per **Rating**, che nel progetto copre: outcome, rating e segnali di preferenza/mercato.

## Orizzonte 0-30 giorni

- chiudere i gap P0 descritti in [PRD](raccolta-storie-e-requisiti-parte-d.md#prd-79802d22a0)
- riallineare codice, test e documentazione
- rimuovere le ambiguita' tra stato reale e stato percepito

## Orizzonte 30-90 giorni

- consolidare test, osservabilita' e metriche
- completare le superfici utente o admin critiche
- ridurre le dipendenze manuali o i fallback fragili

## Orizzonte 90-180 giorni

- estendere le capacita' avanzate solo dopo convergenza del core
- migliorare UX, automazioni e operativita'

## Milestone

### M1 - Convergenza Core
- focus: contratto funzionale minimo affidabile
- target completamento: 80%

### M2 - Superfici Vere
- focus: UI, API e processi allineati al backend reale
- target completamento: 90%

### M3 - Eccellenza Operativa
- focus: qualita', osservabilita', performance e governance
- target completamento: 95%+

## Dipendenze

- [PRD](raccolta-storie-e-requisiti-parte-d.md#prd-79802d22a0)
- [Product Strategy](raccolta-storie-e-requisiti-parte-d.md#product-strategy-695248555d)
- [Sprint Planning Meeting](raccolta-storie-e-requisiti-parte-e.md#sprint-planning-meeting-2b3795fbe3)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="product-strategy-695248555d"></a>

## Rating - Product Strategy

Fonte `bmad/product-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating - Product Strategy"
type: guide
tags: [product, strategy, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "product strategy"
related:
  - "./rating-architecture.md"
status: superseded
superseded_by: ../product-strategy.md
~~~

</details>

# Rating - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 64%.

## Missione

Portare **Rating** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: outcome, rating e segnali di preferenza/mercato.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere
- truth over demo: nessuna feature solo apparente
- docs come interscambio tra agenti AI

## Scelte strategiche

- concentrare gli investimenti sui gap P0 e P1
- misurare il progresso con percentuali e quality gates
- collegare ogni evoluzione a issue, discussion e test

## Cosa non fare

- aggiungere feature cosmetiche prima del core
- introdurre stack o dipendenze senza ownership chiara
- lasciare zone grigie tra codice reale e documento di prodotto

## Metriche strategiche

| Area | Target |
|------|--------|
| Chiarezza di scope | 100% |
| Aderenza docs-codice | > 90% |
| Gap P0 aperti | < 10% |

## Collegamenti

- [PRD](raccolta-storie-e-requisiti-parte-d.md#prd-79802d22a0)
- [Product Roadmap](raccolta-storie-e-requisiti-parte-d.md#product-roadmap-9317be5e6c)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)

## Regola architetturale

- Action-first: niente generic `Services` per la business logic
- Standard operativo: `spatie/laravel-queueable-action`
- Convenzione: Action con metodo `execute()` e dispatch tramite container


<a id="product-launch-plan-a5418d4738"></a>

## Rating Module - Product Launch Plan

Fonte `bmad/product_launch_plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Product Launch Plan"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "rating module - product launch plan rating"
~~~

</details>

# Rating Module - Product Launch Plan

**Module:** Rating
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Launch Objectives

1. **Product:** Deploy rating and review system
2. **Participation:** 5% review rate
3. **Quality:** 4.0+ average rating
4. **Trust:** <5% fraud rate

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Rating requirements defined
- [ ] Moderation policies created
- [ ] UX design approved

### T-6 Weeks
- [ ] Rating system implemented
- [ ] Review submission working
- [ ] Moderation queue built

### T-4 Weeks
- [ ] Testing complete
- [ ] Guidelines published
- [ ] Documentation written

### T-2 Weeks
- [ ] Go/No-Go decision
- [ ] Moderator training
- [ ] Communication prepared

### T-1 Week
- [ ] Production deployment verified
- [ ] Test reviews submitted

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable ratings |
| 10:00 AM | Verify functionality |
| 2:00 PM | Monitor submissions |
| 4:00 PM | Review metrics |

---

## Post-Launch Activities

### T+1 Week
- [ ] Review submission rates
- [ ] Check rating quality
- [ ] Address issues

### T+4 Weeks
- [ ] Month 1 analysis
- [ ] Moderation efficiency review
- [ ] Feature prioritization

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Review Rate** | 5%+ |
| **Average Rating** | 4.0+ stars |
| **Fraud Rate** | <5% |
| **Critical Issues** | 0 |

---

*Last Updated: March 12, 2026*


<a id="product-roadmap-9296c9e98d"></a>

## Rating Module - Product Roadmap

Fonte `bmad/product_roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Product Roadmap"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "rating module - product roadmap rating"
~~~

</details>

# Rating Module - Product Roadmap

**Module:** Rating
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team
**Status:** In Development

---

## Vision Statement

To create a **comprehensive rating and review system** that builds trust through authentic user feedback, drives quality improvements, and helps users make informed decisions.

### Vision Pillars

1. **Authenticity:** Real, verified user ratings
2. **Trust:** Transparent, fraud-resistant system
3. **Insight:** Actionable feedback for improvement
4. **Engagement:** Easy, rewarding rating experience
5. **Analytics:** Deep rating insights

---

## Quarterly Timeline (2026)

### Q1 2026 - Core Ratings
- Star rating system
- Written reviews
- Basic moderation

### Q2 2026 - Trust Features
- Verified purchase badges
- Helpful voting
- Review responses

### Q3 2026 - Advanced Features
- Photo/video reviews
- Rating analytics
- Review highlights

### Q4 2026 - Intelligence
- AI fraud detection
- Sentiment analysis
- Review summarization

---

## Now / Next / Later

### NOW
- [ ] Star rating system
- [ ] Written review submission
- [ ] Basic moderation queue
- [ ] Rating display

### NEXT
- [ ] Verified badges
- [ ] Helpful voting
- [ ] Owner responses
- [ ] Rating summaries

### LATER
- [ ] Media reviews
- [ ] AI fraud detection
- [ ] Sentiment analysis
- [ ] Auto-summaries

---

## Milestones

| Milestone | Target | Success Criteria |
|-----------|--------|------------------|
| **M1: Ratings Live** | March 31, 2026 | Users can rate and review |
| **M2: Trust Features** | June 30, 2026 | Verification and voting |
| **M3: Media Reviews** | September 30, 2026 | Photo/video support |
| **M4: AI Features** | December 31, 2026 | Fraud detection deployed |

---

## Dependencies

| Module | Type |
|--------|------|
| **User** | Required |
| **Media** | Optional |
| **AI** | Optional |
| **Activity** | Optional |

---

## Success Metrics

| Metric | Q1 | Q2 | Q3 | Q4 |
|--------|-----|-----|-----|-----|
| **Ratings/Day** | 100 | 500 | 2000 | 5000 |
| **Review Rate** | 5% | 10% | 15% | 20% |
| **Helpful Rate** | N/A | 30% | 40% | 50% |
| **Fraud Rate** | <5% | <3% | <1% | <0.5% |

---

*Last Updated: March 12, 2026*


<a id="product-strategy-93642db900"></a>

## Rating Module - Product Strategy

Fonte `bmad/product_strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Product Strategy"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "rating module - product strategy rating"
~~~

</details>

# Rating Module - Product Strategy

**Module:** Rating
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Executive Summary

The Rating module enables authentic user feedback through ratings and reviews, building trust and providing valuable insights for continuous improvement.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **Review Platforms** | $10B | $1B | $50M |
| **Trust & Safety** | $5B | $500M | $25M |
| **Total** | $15B | $1.5B | $75M |

---

## Strategic Pillars

### Pillar 1: Authenticity
Only real user reviews.

### Pillar 2: Trust
Transparent, fraud-resistant.

### Pillar 3: Value
Actionable feedback.

### Pillar 4: Engagement
Make reviewing easy and rewarding.

---

## Go-to-Market Strategy

### Phase 1: Core (Q1 2026)
- Rating and review system
- Basic moderation

### Phase 2: Trust (Q2-Q3 2026)
- Verification features
- Community moderation

### Phase 3: Intelligence (Q4 2026)
- AI features
- Advanced analytics

---

## Financial Projections

| Year | Trust Value | Improvement Value | Total |
|------|-------------|-------------------|-------|
| 2026 | $200K | $100K | $300K |
| 2027 | $500K | $300K | $800K |
| 2028 | $1M | $500K | $1.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Fake reviews** | Verification, AI detection |
| **Low participation** | Incentives, reminders |
| **Negative sentiment** | Response system, improvements |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Review Rate** | 20% of users |
| **Average Rating** | 4.0+ stars |
| **Fraud Rate** | <0.5% |
| **Helpful Rate** | 50%+ |

---

*Last Updated: March 12, 2026*


<a id="project-context-ea3f0ed968"></a>

## Project context: Rating

Fonte `bmad/project-context.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project context: Rating"
type: constitution
module: Rating
track: quick-flow
status: active
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, constitution, rating]
qmd: "project context rating costituzione"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./filament-blueprint.md
~~~

</details>

# Costituzione: Rating

Raccogliere feedback polimorfico affidabile dopo un esito civico eleggibile.

## Utenti

cittadino post-chiusura, analyst PA

## Vincoli

1. Docs solo in questo owner (`docs/`), mai `bmad-output/`.
2. Actions + XotBase Filament; mai Controllers.
3. Non assorbire scope degli owner collegati (vedi Out nel planning).

## Artefatti

- [bmad-planning.md](../bmad-planning.md)
- [bmad-brainstorming.md](raccolta-storie-e-requisiti-parte-j.md#bmad-brainstorming-e796c49dcf)
- [filament-blueprint.md](../../bmad/filament-blueprint.md)


<a id="project-structure-84c6cafd7f"></a>

## Project Structure: Module Rating

Fonte `bmad/project-structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project Structure: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
status: draft
qmd: "project structure   module **rating** rating"
~~~

</details>

# Project Structure: Module **Rating**

## Directory Structure

\`\`\`
./laravel/Modules/Rating/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-INDEX.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── INDEX.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── ON-DEMAND-PATTERN.md          # 🌟 QUESTO FILE: Pattern on-demand
├── QMD-SETUP.md                  # Configurazione QMD
├── PERFORMANCE-OPTIMIZATION.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

> Nota (verificata 2026-09-22 via `ls`/`git ls-tree` sul filesystem reale, non per ipotesi):
> `docs/architecture.md` (minuscolo) è il file realmente presente in questa cartella: non
> esiste un `ARCHITECTURE.md` sotto `docs/`. Un `ARCHITECTURE.md` esiste invece alla root del
> modulo (un livello sopra), dove è oggetto di una hygiene separata e in corso: vedi
> `root-files-hygiene.md`; non va confuso con questo file. Altri file elencati qui hanno
> tuttora varianti case-duplicate non deduplicate (`index.md`/`INDEX.md`,
> `on-demand-pattern.md`/`ON-DEMAND-PATTERN.md`, `qmd-setup.md`/`QMD-SETUP.md`): vedi
> `case-sensitivity-rules.md`.

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `ON-DEMAND-PATTERN.md` | **Leggi prima**: pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `link`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](..)
- [Global Rules](../rules)
- [Global Skills](../skills)
- [Global Commands](../commands)
- [Global Memories](../memories)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/INDEX.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for Rating"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


<a id="purpose-700e645eb4"></a>

## Rating: scopo del modulo e come raggiungerlo meglio

Fonte `bmad/purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-10-06
tags: [rating, purpose, criteri, valutazione, polimorfici, morph]
qmd: "rating scopo modulo criteri valutazione polimorfici morphs rating_morph hasratings"
updated: 2026-10-06
issues:
  - "https://github.com/laraxot/module_rating_fila5/issues/"
discussions:
  - "https://github.com/laraxot/module_rating_fila5/discussions/"
~~~

</details>

# Rating: perche' esiste

## Lo scopo in una frase

**Rating fornisce un sistema polimorfico di criteri di valutazione condiviso fra moduli diversi (schede, indennitá, progressioni) tramite `HasRatingsTrait`: ogni scheda raccoglie punteggi e note secondo un criterio diverso, senza duplicare il codice.**

## L'evidenza

- `RatingMorphTrait`, `HasRatingsTrait`: relazione polimorfca su `ratings` e `rating_morph`
- 34 Action, 15 Widget, 412 file di documentazione
- Ogni modulo che valuta (Performance, Progressioni, IndennitaResponsabilita) usa Rating tramite trait

## Confini: cosa **non** appartiene a Rating

- Il **calcolo della performance**: dominio di Performance
- La **valutazione della progressione**: dominio di Progressioni
- Le **classi base Filament**: Xot

## Il rischio strutturale del polimorfismo

Una relazione morph non ha vincoli di integrita' referenziale: il database non puo'
garantire che `ratable_id` punti a qualcosa che esiste. Se l'entita' valutata viene
cancellata, il punteggio resta orfano.

## Come raggiungerlo **meglio**

### 1. PHPStan Level 10 compliance (2026-10-06)

**Status:** 10 errori fixati in commit `bfeac9d2f1`. Fix applicati a:
- Type hints su Builder generici
- Trans() cast guards
- Migration method fixes (json() vs schemalessAttributes())
- Scope return types

Prossimi passi: test coverage + async export validation.

### 2. Serve un controllo di consistenza per gli orfani

Una action che elenchi i `RatingMorph` il cui bersaglio non esiste piu'.

### 3. La scala va dichiarata, non dedotta

Attributi di scala (minimo, massimo, passo) validati in scrittura.

### 4. Un punteggio che cambia deve lasciare traccia

I punteggi che alimentano un provvedimento sono immutabili.

### 5. `BaseRating` esiste: va usato come contratto

Le classi base indicano un punto di estensione previsto.

## Collegamenti

- `docs/wiki/rules/`: convenzioni e pattern
- `docs/bmad/stories/rating-phpstan-l10-swarm.story.md`: audit swarm


<a id="qmd-setup-37a6f61169"></a>

## QMD Setup: Module Rating

Fonte `bmad/qmd-setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QMD Setup: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
qmd: "qmd setup per module **rating** rating"
~~~

</details>

# QMD Setup per Module **Rating**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c rating
# Cerca solo in ./laravel/Modules/Rating/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
\`\`\`

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK: non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
\`\`\`bash
qmd index rebuild --force
\`\`\`

2. **Usa -c per limitare scope**:
\`\`\`bash
qmd search "form" -c rating  # Solo questo modulo
\`\`\`

3. **Evita query troppo generiche**: più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c rating` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](raccolta-storie-e-requisiti.md#on-demand-pattern-1234f7c356)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="quality-audit-646020474e"></a>

## Audit di qualita: modulo Rating

Fonte `bmad/quality-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit di qualita: modulo Rating"
type: report
module: Rating
updated: 2026-09-01
qmd: "audit qualita rating phpstan phpmd phpinsights pest coverage soppressioni collisioni case"
status: draft
tags: [docs, rating, bmad]
~~~

</details>

# Audit di qualita: modulo Rating

Misurato il 1 settembre 2026 a tree fermo. Ogni numero viene da un comando
eseguito, non da una stima; i comandi sono in fondo, cosi la misura si puo
rifare e contestare.

## Stato misurato

| Metrica | Valore |
|---|---:|
| File PHP | 137 |
| Righe di codice | 6678 |
| File di test `*Test.php` | 20 |
| Casi di test | 125 |
| Casi di test per file PHP | 0.91 |
| `@phpstan-ignore` nel codice | 2 |
| Rilievi PHPMD su `app/` | 38 *(analisi parziale: abortita in corso)* |
| PHPInsights: Code | 97.6 % |
| PHPInsights: Complexity | 100.0 % |
| PHPInsights: Architecture | 78.6 % |
| PHPInsights: Style | 93.8 % |
| File `.md` sotto `docs/` | 169 |
| `TODO`/`FIXME`/`HACK` | 0 |
| Test con casi che non girano (senza suffisso `Test.php`) | 0 |
| Collisioni di case nel codice | 2 |
| Collisioni di case nei docs | 0 |
| Marker di conflitto | 0 |
| File `.lock` committati | 0 |
| File `.code-workspace` | 1 |

PHPStan su tutto `Modules/` e a **0 errori, exit 0**, con `ignoreErrors` vuoto in
`phpstan.neon` e `reportUnmatchedIgnoredErrors: true`. Quello zero pero non copre le
soppressioni scritte nel codice come commenti `@phpstan-ignore`: quelle non passano
da `ignoreErrors` e non vengono contate da nessun gate.

## Cosa non va

### 2 parse error PHPMD

Due file non vengono analizzati affatto: il conteggio di 38 rilievi e' una sottostima.
Si trovano cercando `Unexpected token` nell'output.

### Il coverage e' stato sbloccato il 1 settembre

La suite era rossa su `tests/Unit/ListRatingsPageTest.php`, che asseriva 5 colonne su
`BaseListRatings::getTableColumns()`. Quel metodo e' chiuso dentro un docblock mai
terminato, perche' le colonne sono state spostate di proposito in
`app/Filament/Resources/RatingResource/Tables/`. Il test era vecchio, non il codice:
riscritto sul contratto vero, la suite e' verde e il coverage e' **80,8 %**.

### 2 soppressioni `@phpstan-ignore`

Ogni soppressione e un errore vero che qualcuno ha deciso di non affrontare.
Il `phpstan.neon` di questo progetto lo dice esplicitamente in testa al proprio
output: «Do not add `@phpstan-ignore` comments». Vanno lette una per una e
chiuse alla sorgente o cancellate se non corrispondono piu a niente.

### 2 collisioni di case nel codice

Due percorsi che differiscono solo per maiuscole convivono su Linux e si
fondono su macOS e Windows. Quando sono file di test, uno dei due non viene
nemmeno raccolto: due file con lo stesso basename generano la stessa classe.

Percorsi coinvolti:

- `CHANGELOG.md`
- `LICENSE.md`

## Coverage

La misura sta in [`coverage.md`](raccolta-storie-e-requisiti-parte-b.md#coverage-7277d07fef), che va aggiornato a ogni run e non
sostituito.

## Cosa questa misura non vede

- **Il database di test non risponde.** `10.100.200.53:3306` e irraggiungibile: i
  test che scrivono vengono saltati, non falliti. Un conteggio di test verdi qui
  dentro non dice quanti test hanno davvero girato.
- **PHPStan e a zero, ma le soppressioni inline non sono contate da nessun gate.**
  `reportUnmatchedIgnoredErrors` controlla `ignoreErrors` nel neon, non i commenti
  `@phpstan-ignore` sparsi nel codice.
- **PHPMD misurato su `app/`, non sulla root del modulo.** Puntandolo alla root,
  una singola classe anonima nei test fa abortire tutta l'analisi e stampare zero
  rilievi. Uno zero PHPMD sulla root non e una prova di pulizia.
- **I file sotto `tests/` senza suffisso `Test.php` non sono tutti test.** Una
  prima passata ne aveva contati 62 come "test che non girano": verificati uno a uno,
  47 sono stub, fake, helper e classi base che correttamente non hanno il suffisso.
  Il conteggio qui sopra riporta solo i file che contengono davvero casi di test.
- **PHPInsights `Complexity 100 %` su tutte e 22 le unita.** Un valore identico
  ovunque non sta discriminando niente: va trattato come non informativo finche
  non se ne capisce la configurazione.

## Come rifare la misura

```bash
cd laravel
php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Rating
./tools/phpmd.sh Modules/Rating/app          # non la root: aborta sulle classi anonime
./tools/phpinsights.sh Modules/Rating
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Rating/tests -c Modules/Rating/phpunit.xml --coverage --min=0
grep -rc "@phpstan-ignore" --include=*.php Modules/Rating | grep -v ":0$"
```

Prima di fidarsi di qualunque numero: verificare che nessun altro agente stia
scrivendo sul tree, altrimenti la misura e falsa e diversa a ogni run.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
```

Audit complessivo e confronto fra tutte le unita: [`docs/quality-audit.md`](../../quality-audit.md) nella root del progetto.


<a id="quality-report-77030500f2"></a>

## Quality Report: Rating

Fonte `bmad/quality-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Quality Report: Rating"
type: report
tags: [quality, phpstan, pest, coverage]
module: Rating
created: 2026-08-24
updated: 2026-08-24
qmd: "Rating quality report phpstan pest coverage test ratio"
status: draft
~~~

</details>

# Quality Report: Rating

Aggiornato: 2026-08-24. Rigenera con: `bashscripts/tools/quality-report.sh Rating`

| Metrica | Valore |
|---|---|
| File PHP (app/) | 58 |
| LOC app/ | 2826 |
| File test | 25 |
| LOC test | 2349 |
| Test/App LOC ratio | 83.1% |
| PHPStan (level max) |  |

## Come misurare la coverage Pest

```bash
cd laravel
XDEBUG_MODE=coverage php -d memory_limit=2G ./vendor/bin/pest Modules/Rating/tests \
  --coverage-text --colors=never
```

## Note

- PHPStan gira a level max su tutto `Modules/`: il valore sopra è quello del singolo modulo.
- Il coverage completo per tutti i moduli è costoso (~2 min/modulo con Xdebug): da eseguire selettivamente o via CI.


<a id="quick-reference-82a7904bc7"></a>

## Rating: Quick Reference

Fonte `bmad/quick-reference.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: Quick Reference"
type: note
module: Rating
tags:
  - bmad
  - rating
  - quick-reference
created: 2026-09-28
updated: 2026-10-07
qmd: "rating quick reference trait ratingdata risorse filament test"
related:
  - README.md
  - architecture.md
  - setup-guide.md
status: draft
~~~

</details>

# Rating: Quick Reference

> **SUMMARY**: Riferimento rapido del modulo `Rating`: dove sta cosa, quali simboli usare,
> quali test leggere prima di toccare il codice. Paths relativi a `laravel/Modules/Rating`.

## SSoT e contratti

| Simbolo | Path |
|---------|------|
| `RatingData` (SSoT export/path/label) | `app/Datas/RatingData.php` |
| `RatingContract` | `app/Models/Contracts/RatingContract.php` |
| `HasRatingContract` | `app/Models/Contracts/HasRatingContract.php` |
| `RatingsFormCallerContract` | `app/Contracts/RatingsFormCallerContract.php` |
| `HasLikeContract` | `app/Contracts/HasLikeContract.php` |
| `RuleEnum` | `app/Enums/RuleEnum.php` |
| `SupportedLocale` | `app/Enums/SupportedLocale.php` |

Metodi chiave di `RatingData`: `ratingValuePath()`, `ratingXlsValuePath()`, `ratingFieldName()`,
`formFieldLabel()`, `getXlsFields()`, `criteriaToXlsFields()`, `updateColumns()`.

## Modelli

| File | Ruolo |
|------|-------|
| `app/Models/BaseRating.php` | base astratta del criterio (media, slug, sortabile, albero) |
| `app/Models/Rating.php` | concreta del catalogo |
| `app/Models/BaseRatingMorph.php` | base del pivot con `rating()`, `user()`, `profile()`, `model()` |
| `app/Models/RatingMorph.php` | concreta del pivot |
| `app/Models/BaseMorphPivot.php` | base pivot |
| `app/Models/AbstractRatingsHost.php` | base host |
| `app/Models/Like.php` | like |

## Trait host

| Metodo di `HasRatingsTrait` | Path |
|----------------------------|------|
| `ratingMorphs()`, `ratings()`, `ratingObjectives()`, `myRatings()` | `app/Models/Traits/HasRatingsTrait.php` |
| `ratingFormFields()`, `getRatingsFormSchema()` | idem |
| `hydrateRatingsFormData()`, `syncRatingsFormData()`, `clearRatingsFormData()` | idem |
| `getRatingsRules()`, `getRatingsValidationAttributes()` | idem |
| `ratingsById`, `ratingsAvg`, `ratingsCount`, `myRating` (accessor) | idem |
| `OTHER_OPTION_KEY = 'other'` (costante privata) | idem |

## Action

| Azione | Path |
|--------|------|
| Opzioni rating per host | `app/Actions/HasRating/GetRatingOptsByModelAction.php` |
| Conteggio host + rating | `app/Actions/HasRating/GetCountByModelRatingIdAction.php` |
| Somma host + rating | `app/Actions/HasRating/GetSumByModelRatingIdAction.php` |

## Filament

| Simbolo | Path |
|---------|------|
| Catalogo rating | `app/Filament/Resources/RatingResource.php` |
| Pivot rating-host | `app/Filament/Resources/RatingMorphResource.php` |
| Vista lato host | `app/Filament/Resources/HasRatingResource/` (directory: nessuna classe Resource, solo RelationManagers e Widgets) |
| Sezione form ratings | `app/Filament/Forms/Components/RatingsSection.php` |
| Decorazione campi | `app/Filament/Concerns/DecoratesRatingFormFields.php` |
| Colonna ratings | `app/Filament/Tables/Columns/RatingsColumn.php` |
| Filtro valori | `app/Filament/Tables/Filters/HasRatingValuesFilter.php` |
| Blocchi/pagine/widget | `app/Filament/Blocks/Rating.php`, `app/Filament/Pages/Dashboard.php`, `app/Filament/Widgets/StatsOverview.php` |

## Config e provider

- `config/config.php`: solo `name`, `icon`, `navigation_sort`.
- Provider: `app/Providers/RatingServiceProvider.php`, `app/Providers/Filament/AdminPanelProvider.php`,
  `app/Providers/RouteServiceProvider.php`, `app/Providers/EventServiceProvider.php`.
- `routes/web.php` e `routes/api.php` sono vuoti di rotte.

## Traduzioni

`lang/it/fields.php` (etichette campo, incluso `altro`), `lang/it/rating.php`, `lang/it/ratings.php`,
`lang/it/rating_form.php`, `lang/it/rating_infolist.php`, `lang/it/rating_morph.php`,
`lang/it/ratings_section.php`, `lang/it/child.php`, `lang/it/enums.php`, `lang/it/rule_enum.php`,
`lang/it/has_rating_values.php`, `lang/it/favorites.php`.

## Test da leggere prima di toccare il codice

| Test | Path |
|------|------|
| Trait: accessors | `tests/Unit/HasRatingsTraitAccessorsTest.php` |
| Trait: form data pivot | `tests/Unit/HasRatingsTraitFormDataTest.php` |
| Trait: opzione «altro» | `tests/Unit/HasRatingsTraitOtherOptionTest.php` |
| Trait: label campo | `tests/Unit/HasRatingsTraitFormFieldLabelTest.php` |
| Trait: `ratingsById` | `tests/Unit/HasRatingsTraitRatingsByIdTest.php` |
| SSoT export | `tests/Unit/RatingDataCriteriaToXlsFieldsTest.php` |
| SSoT label | `tests/Unit/RatingDataFormFieldLabelTest.php` |
| Export su modello | `tests/Unit/BaseRatingXlsExportValueTest.php` |
| Action host | `tests/Unit/HasRatingActionsTest.php` |
| Filament | `tests/Unit/RatingFilamentSchemaTest.php`, `RatingFilamentExtendedTest.php`, `RatingFilamentRelationManagerTest.php` |
| Modelli | `tests/Unit/BaseRatingModelTest.php`, `RatingMorphModelTest.php` |
| API | `tests/Feature/RatingApiTest.php` |

## Enum

- `RuleEnum` (`app/Enums/RuleEnum.php`): regole di validazione Laravel, non opzioni. Casi: `Null` (`''`), `ZeroFour`, `ZeroFive`, `ZeroSix`, `ZeroOrMin4Max25`, `NullableNumericMin0Max25`.
- `SupportedLocale` (`app/Enums/SupportedLocale.php`): `IT` (`it`), `EN` (`en`).

## Altri simboli del modulo

- Trait in `app/Models/Traits/`: `HasRatingsTrait` (form pivot), `HasRating`, `HasLikes`, `RatingTrait`.
- Resource base in `app/Filament/Resources/`: `BaseRatingResource`, `BaseRatingMorphResource`, oltre a `RatingResource` e `RatingMorphResource`.
- `app/Aggregates/BettableAggregate.to_predict` e `BettableAggregate.to_rating`: due file non PHP (estensione `.to_*`) con una `AggregateRoot` Spatie EventSourcing vuota; non sono stati di un host e non sono autoloadati.

## Pattern del modulo

- Criterio con figli: Select e Textarea sempre visibili in un `Fieldset`; `Fieldset::setUp()` imposta gia `columns(2)`, quindi si usa `columnSpan(2)` sul wrapper (vedi `HasRatingsTrait`, blocco `Fieldset::make()`).
- Select scrive `pivot.value`; Textarea scrive `pivot.note` tramite `ratingFieldName(..., 'note')`.
- Opzione «altro» = chiave `'other'` (`OTHER_OPTION_KEY`), mai `''`: la stringa vuota collassa a `null` e la nota non diventa obbligatoria.
- Il gate e' `selectIsOther($value)`, cioe' `$value === 'other'`; mai `blank()`.
- Validazione della Select con figli: `Rule::in(chiavi delle options)`, non `RuleEnum`.
- Fill e save generici: `hydrateRatingsFormData()` e `syncRatingsFormData()`; gli host non duplicano il pivot.
- Nelle firme tipizzare su `RatingContract` (o `HasRatingContract`), mai su `BaseRating`.

## Verifica

```bash
cd laravel
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Rating
./vendor/bin/pest Modules/Rating
./vendor/bin/pint
```

Sull'host `10.100.200.15` non si lanciano test Pest.

## Comandi BMAD per Rating

Flusso consigliato (help: `bmad-help`):

| Fase | Comandi |
|---|---|
| 1 Analisi | `bmad-domain-research` (valutazioni, opzioni, note), `bmad-technical-research` (attributi schemaless, morph pivot) |
| 2 Pianificazione | `bmad-create-prd`, `bmad-create-architecture` (BaseRating, BaseRatingMorph, host) |
| 3 Soluzione | `bmad-create-epics-and-stories`, `bmad-check-implementation-readiness` |
| 4 Implementazione | `bmad-sprint-planning`, `bmad-create-story`, `bmad-dev-story`, `bmad-code-review` |

Agenti: Mary (`bmad-agent-analyst`), John (`bmad-agent-pm`), Winston (`bmad-agent-architect`), Amelia (`bmad-agent-dev`), Quinn (`bmad-agent-qa`).
Scorciatoie: `bmad-quick-dev "<richiesta>"`, `bmad-quick-spec "<richiesta>"`.
Le story vanno in `docs/bmad/stories/` di questo modulo.


<a id="rating-architecture-839bfb1c4e"></a>

## Rating System - Architecture Analysis & Fixes

Fonte `bmad/rating-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating System - Architecture Analysis & Fixes"
type: concept
tags: [rating, architecture]
created: 2026-07-14
updated: 2026-07-14
qmd: "rating architecture"
related:
  - "./readme-en.md"
status: draft
~~~

</details>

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


<a id="ratings-value-field-types-5a77a4a4b9"></a>

## Analisi: tipi di campo per value in rating_morph (intero, decimal, select, radio, testo, condizionale)

Fonte `bmad/ratings-value-field-types.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: ratings-value-field-types
title: "Analisi: tipi di campo per value in rating_morph (intero, decimal, select, radio, testo, condizionale)"
description: "Brainstorming sui tipi di campo value per la tabella rating_morph, senza implementare codice"
document_type: analysis
category: ptvx
version: 1.0.0
language: it-IT
project: PTVX
ecosystem: Laraxot
domain: performance-evaluation
priority: medium
source_of_truth: true
scope: [rating]
audience: [ai-agents, developers, maintainers]
depends_on:
- ../docs/stories/ratings-edit-resource-management.md
- ../../app/Datas/RatingMorphData.php
github:
  repo: <repo progetto>
  repo: base_ptvx_fila5
tags: [ptvx, rating, value, field-types, analysis, bmad]
created_at: '2026-08-27'
updated_at: '2026-08-27'
maintainer: PTVX
license: project-internal
type: note
updated: 2026-10-07
qmd: "analisi: tipi di campo per `value` in `rating_morph` rating"
status: superseded
superseded_by: ../ratings-value-field-types.md
~~~

</details>

# Analisi: tipi di campo per `value` in `rating_morph`

## Contesto

- **Tabella**: `rating_morph` (pivot tra `ratings` e modello host)
- **Campo**: `value` (voto dell'utente su un criterio)
- **Stato attuale**: `value` è `int` nullable (NULL = non valutato, 0 = valutato zero)
- **Obiettivo**: brainstorming sui tipi di campo per `value` senza implementare

## Tipi di campo analizzati

| Tipo | Descrizione | Pro | Contro |
|------|-------------|-----|--------|
| **Intero** | `int` nullable | Semplice, queryabile | Solo numeri interi |
| **Decimale** | `decimal(10,3)` nullable | Supporta frazioni | Più complesso da gestire |
| **Select** | `int` FK verso `options` tabella | Opzioni predefinite | Richiede tabella opzioni |
| **Radio** | `int` con opzioni fixed | Scegli una opzione | Limitato alle opzioni definite |
| **Testo libero** | `text` nullable | Flessibile | Non queryabile per valori numerici |
| **Condizionale** | `value` + `type` colonna | Flessibile | Più complesso da gestire |

## Opzione consigliata

**Combinazione `int` + `select`**: usare `int` per il valore numerico e un campo `type` per il tipo (intero/decimal/select/radio/testo). Questo permette:
- Queryabile via SQL
- Flessibile nei tipi
- Supporta opzioni predefinite (select/radio)

## Note

- `criteri_options` e `criteri_esclusioni` sono tabelle separate, non usate per `value`
- `rating_morph` è il pivot per il voto, non `criteri_options`


<a id="readme-en-c8f47ad8ea"></a>

## ⭐ Rating: English presentation

Fonte `bmad/readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "⭐ Rating: English presentation"
type: guide
tags: [readme, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme en"
related:
  - "./redundancy-audit.md"
status: draft
~~~

</details>

# ⭐ Rating: English presentation

[![Domain-Rating](https://img.shields.io/badge/Domain-Polymorphic%20Rating-FF6F00.svg)](#)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Rating Module](https://img.shields.io/badge/Module-Rating-008758.svg)](#)

> **Rate anything: once, properly.** Polymorphic ratings, likes, real-time stats.

---

## Why it exists

Feedback and satisfaction on services, content, operators.

## Superpowers

- Reusable `HasRating` trait
- Queueable Actions for aggregates
- Full Filament resources
- PHPStan 10 and test suite

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Numbers that **drive public service improvement**.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5**: see [STORY-133](../../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../../bmad) |

---

**Module** `rating` · **Laraxot** · **Rating Module** · PHPStan 10 · Filament 5


<a id="redundancy-analysis-63c258be24"></a>

## redundancy analysis

Fonte `bmad/redundancy-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md
title: "redundancy analysis"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "redundancy analysis rating"
status: superseded
superseded_by: ../redundancy-analysis.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md


<a id="redundancy-audit-rating-980da6107f"></a>

## Rating redundancy audit 2026-05-21

Fonte `bmad/redundancy-audit-rating.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating redundancy audit 2026-05-21"
type: audit
module: Rating
tags: [redundancy, livewire, views]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
~~~

</details>

# Rating redundancy audit 2026-05-21

High-risk findings:
- Favorite Livewire views are byte-identical in multiple paths:
  - `resources/views/livewire/favorite2.blade.php`
  - `resources/views/livewire/favorite/favorite2.blade.php`
  - `resources/views/livewire/favorite/streamit.blade.php`
- `favorite.blade.php` and `favorite/default.blade.php` are also byte-identical.
- `admin/dashboard/item.blade.php` is duplicated with `Modules/Fixcity`.
- PHP CS Fixer config files duplicate common module boilerplate.

Risk:
- Livewire view resolution can drift when multiple files imply the same component intent.
- Dashboard item ownership between Rating and Fixcity is unclear.

Suggested cleanup order:
1. Identify Livewire component class/view mapping, then keep only the resolved view.
2. If dashboard item is generic, move to UI/Xot; if domain-specific, keep it in the owner module only.


<a id="redundancy-audit-6f9a5612c3"></a>

## Rating redundancy audit 2026-05-21

Fonte `bmad/redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating redundancy audit 2026-05-21"
type: audit
module: Rating
tags: [redundancy, livewire, views]
created: 2026-05-21
related:
  - https://github.com/laraxot/platform/issues/89
updated: 2026-10-07
qmd: "rating redundancy audit 2026-05-21 rating"
status: superseded
superseded_by: ../redundancy-audit.md
~~~

</details>

# Rating redundancy audit 2026-05-21

High-risk findings:
- Favorite Livewire views are byte-identical in multiple paths:
  - `resources/views/livewire/favorite2.blade.php`
  - `resources/views/livewire/favorite/favorite2.blade.php`
  - `resources/views/livewire/favorite/streamit.blade.php`
- `favorite.blade.php` and `favorite/default.blade.php` are also byte-identical.
- `admin/dashboard/item.blade.php` is duplicated with `Modules/LegacyDomain`.
- PHP CS Fixer config files duplicate common module boilerplate.

Risk:
- Livewire view resolution can drift when multiple files imply the same component intent.
- Dashboard item ownership between Rating and LegacyDomain is unclear.

Suggested cleanup order:
1. Identify Livewire component class/view mapping, then keep only the resolved view.
2. If dashboard item is generic, move to UI/Xot; if domain-specific, keep it in the owner module only.


<a id="redundancy-report-9052abe051"></a>

## Redundancy Report: Modulo Rating

Fonte `bmad/redundancy-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Redundancy Report: Modulo Rating"
type: guide
tags: [redundancy, report, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy report"
related:
  - "./release-marketing-standard.md"
status: draft
~~~

</details>

- Inventario [ridondanze cross-modulo](raccolta-funzionalita-parte-a.md#redundancy-report-89e175d77a)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report: Modulo Rating

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Rilevamenti rapidi (scan modulo)

- **Filament:** 2 `*Resource.php` (`RatingResource`, `RatingMorphResource`); nessun nome Resource duplicato a livello root, ma **classi Table gemelle** in `RatingResource/Tables/` (`RatingTable.php` + `RatingsTable.php`) e in `RatingMorphResource/Tables/` (`RatingMorphTable.php` + `RatingMorphsTable.php`): verificare quale è referenziata e rimuovere l’altra.
- **Widget / RelationManager duplicati:** `StatsOverview` in `Filament/Widgets/` e in `HasRatingResource/Widgets/`; `RatingsRelationManager` in `RelationManagers/` e in `HasRatingResource/RelationManagers/`.
- **Migrazioni:** 5 file in `database/migrations/`; **doppio `create_ratings_table`** (`2023_01_01_000000` e `2026_03_12_180000`): allineare a una sola create + alter (vedi tabella §12 nel [report cross-modulo](raccolta-funzionalita-parte-a.md#redundancy-report-89e175d77a)).
- **Modelli base:** `BaseRating` canonico qui; copia parallela in `Modules/Xot/app/Models/BaseRating.php` da eliminare o delegare.
- **Conformità Laraxot:** `BaseMorphPivot` estende `MorphPivot` invece di `XotBaseMorphPivot`; `EventServiceProvider` non usa `XotBaseEventServiceProvider`.

## Problemi Trovati

### 1. 🟠 BaseMorphPivot NON estende XotBaseMorphPivot

**File**: `app/Models/BaseMorphPivot.php`

```php
// ATTUALE (NON conforme)
abstract class BaseMorphPivot extends MorphPivot
{
    use Updater;
}

// CORRETTO
abstract class BaseMorphPivot extends XotBaseMorphPivot {}
```

### 2. 🟠 BaseRating: Duplicato in Xot

**File**: `app/Models/BaseRating.php`

Esiste una copia in `Modules/Xot/app/Models/BaseRating.php`. Rating è il modulo canonico per questo modello.

**Azione suggerita**: Eliminare la copia in Xot. Tutti gli import dovrebbero puntare a `Modules\Rating\Models\BaseRating`.

### 3. 🟡 EventServiceProvider: Non usa XotBaseEventServiceProvider

**File**: `app/Providers/EventServiceProvider.php`

Estende `BaseEventServiceProvider` (Laravel) invece di `XotBaseEventServiceProvider`.

### 4. 🟠 Filament: Table e widget duplicati nello stesso modulo

| Coppia | Path |
|--------|------|
| `RatingTable` / `RatingsTable` | `RatingResource/Tables/` |
| `RatingMorphTable` / `RatingMorphsTable` | `RatingMorphResource/Tables/` |
| `StatsOverview` | `Filament/Widgets/` vs `HasRatingResource/Widgets/` |
| `RatingsRelationManager` | `RelationManagers/` vs `HasRatingResource/RelationManagers/` |

**Azione suggerita:** Una sola implementazione per tipo; `HasRatingResource` dovrebbe riusare classi condivise, non clonarle.

### 5. 🔴 Migrazioni `ratings`: Doppia create

| File | Tabella |
|------|---------|
| `2023_01_01_000000_create_ratings_table.php` | `ratings` |
| `2026_03_12_180000_create_ratings_table.php` | `ratings` (seconda create) |

**Azione suggerita:** Tenere la create storica e convertire la 2026 in migration `alter` o rimuoverla se già applicata in ambienti target.

## Riepilogo

| Priorità | Problema | Stato |
|----------|----------|-------|
| 🔴 | Doppia migration `create_ratings_table` | Da consolidare |
| 🟠 | Table/widget Filament duplicati | Da unificare |
| 🟠 | BaseMorphPivot non conforme | Da risolvere |
| 🟠 | BaseRating duplicato in Xot | Xot da pulire |
| 🟡 | EventServiceProvider inconsistente | Da standardizzare |


<a id="redundancy-analysis-0e76d0b81c"></a>

## redundancy analysis

Fonte `bmad/redundancy_analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "redundancy analysis"
type: alias
status: superseded
canonical: "bmad/redundancy-analysis.md"
qmd: "redundancy_analysis alias superseded"
~~~

</details>

# redundancy analysis

Documento identico al canonico: [redundancy-analysis.md](raccolta-storie-e-requisiti-parte-d.md#redundancy-analysis-63c258be24).

Canonico: `laravel/Modules/Rating/docs/bmad/redundancy-analysis.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="release-marketing-standard-dc74fde393"></a>

## Release e README marketing: Rating

Fonte `bmad/release-marketing-standard.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Release e README marketing: Rating"
type: reference
tags: [release, semantic-versioning, changelog, readme, marketing]
created: "2026-05-26"
updated: "2026-05-26"
issue: "https://github.com/provtv/<nome repository>/issues/153"
qmd: "release e readme marketing   rating rating"
status: superseded
superseded_by: ../release-marketing-standard.md
~~~

</details>

# Release e README marketing: Rating

## Scopo

Ogni modulo/tema deve essere pubblicabile, comprensibile e desiderabile: workflow release, changelog automatico e README vetrina.

## File canonici locali

- `../README.md`
- `../.github/workflows/semantic-release.yml`
- `../.releaserc.json`
- `../CHANGELOG.md`

## Confidenza

La configurazione usa semantic-release con Conventional Commits, changelog, GitHub release e commit automatico del changelog.


<a id="acceptance-criteria-be00f9033a"></a>

## Criteri di accettazione per le fasi

Fonte `bmad/roadmap/acceptance-criteria.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Criteri di accettazione per le fasi"
type: guide
tags: [acceptance, criteria, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "acceptance criteria"
status: superseded
superseded_by: ../../roadmap/acceptance-criteria.md
~~~

</details>

# Criteri di accettazione per le fasi

Criteri misurabili e verificabili per considerare completata ogni fase della roadmap.
Riferimento architettura: [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac).

---

## Fase 1 · Stabilizzazione della base tecnica

### PHPStan e tipi

- [ ] `./vendor/bin/phpstan analyse Modules/Rating --memory-limit=-1` eseguito dalla root `laravel/` termina con **0 errori**.
- [ ] Nessun file PHP nel modulo senza `declare(strict_types=1);`.
- [ ] Nessun metodo pubblico/protetto senza tipo di ritorno esplicito (eccetto override documentati).
- [ ] Nessun uso di `property_exists()` su istanze Eloquent; sostituiti con `isset($model->attr)` o `Schema::hasColumn()` dove appropriato.

### Modelli e relazioni

- [ ] Ogni modello in `Modules/Rating/Models/` estende `Modules\Rating\Models\BaseModel` (o la classe base indicata in [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac)).
- [ ] Relazioni con PHPDoc completo (`@return BelongsTo<...>`, `MorphMany<...>`, ecc.) e type hint di ritorno.
- [ ] Uso di `casts()` method (non `$casts` property) dove richiesto da Laravel 13 / regole progetto.

### Filament (se presente)

- [ ] Nessuna chiamata a `->label()`, `->placeholder()`, `->helperText()` nei componenti Filament; tutte le stringhe utente da `lang/it` (e `lang/en`) con struttura espansa.
- [ ] `getTableColumns()`, `getTableFilters()`, `getInfolistSchema()` restituiscono `array<string, Component>` (chiavi stringa verificabili in analisi statica).
- [ ] Resource/Page/Widget estendono solo classi `XotBase*` (nessuna estensione diretta di classi Filament).

### Test

- [ ] Almeno un test Pest che crea un rating, aggiorna un punteggio e verifica persistenza.
- [ ] Test eseguibili con `php artisan test --filter=Rating` (o path equivalente) senza errori.
- [ ] Nessuna cartella `tests/` esclusa da PHPStan (nessun excludePaths per Rating).

---

## Fase 2 · Funzionalità core di rating

### HasRatingsTrait e pivot

- [ ] Il trait `HasRatingsTrait` è documentato in [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac) con signature dei metodi e contratti (parametri, ritorni, eccezioni).
- [ ] Esiste una tabella pivot (o equivalente) che collega l’entità rateable ai punteggi; migrazione in `database/migrations/` con convenzioni Laraxot (XotBaseMigration se previsto).
- [ ] Un modello “consumer” (anche solo in test) usa il trait e può associare/disassociare rating e valori senza errori.

### Criteri e validazione

- [ ] Modello (o DTO) per i criteri di valutazione con campi chiari: identificativo, nome, descrizione, peso, scala (es. 1–10), attivo, eventuali extra.
- [ ] Regole di validazione per l’inserimento/aggiornamento dei punteggi centralizzate (Form Request o Action con rules) e coperte da test.

### Actions

- [ ] Almeno un’Action dedicata al calcolo del punteggio aggregato (es. media pesata) richiamabile da altri moduli senza conoscere il dominio Rating.
- [ ] Logica di business (calcolo, aggregazione) **non** in controller o in view; solo in Action/Service documentati.

---

## Fase 3 · Integrazione con moduli consumer

### Documentazione integrazione

- [ ] In `docs/` esiste un documento (o sezione) che spiega come un modulo consumer usa Rating (es. use trait, chiamare Action, struttura pivot).
- [ ] Esempi di utilizzo senza riferimenti hardcoded a un singolo modulo (es. “Modulo X” generico o due moduli di esempio).

### Traduzioni

- [ ] File in `Modules/Rating/lang/it/` (e opzionale `lang/en`) con struttura completa per: navigation, fields, actions, messages (nessuna chiave lasciata come placeholder tipo `resource.navigation`).
- [ ] Nessuna stringa utente visibile proveniente da codice (solo da lang).

### Filament dimostrativo (opzionale)

- [ ] Se presente una Resource/Widget di esempio, essa è puramente dimostrativa e documentata come tale; non introduce dipendenze da moduli applicativi specifici.
