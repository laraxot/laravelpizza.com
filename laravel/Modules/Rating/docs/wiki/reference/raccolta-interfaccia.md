---
title: "Rating · Interfaccia"
type: reference
qmd: "Rating Interfaccia indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Interfaccia

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Performance Optimization: Module Rating](#performance-optimization-b51caf660a) · `PERFORMANCE-OPTIMIZATION.md`
- [Rating: mai Filament\*, sempre XotBase*](#xotbase-never-extend-filament-3208a4e383) · `concepts/xotbase-never-extend-filament.md`
- [Dove si configura la tabella di una Resource Filament](#filament-table-architecture-6fd8db3506) · `filament-table-architecture.md`
- [Filament Version Declaration: Rating](#filament-version-da0eaa2acc) · `filament-version.md`
- [Performance Optimization: Module Rating](#performance-optimization-8c37e64ed5) · `performance-optimization.md`
- [Filament Resource Zen Pattern (Rating Module)](#filament-resource-zen-pattern-93c7bd6d7c) · `wiki/concepts/filament-resource-zen-pattern.md`
- [Wiki Overview](#overview-a7c4ded483) · `wiki/overview.md`
- [Workflow: estrarre uno schema Filament in un trait condiviso senza promuovere i difetti](#estrarre-uno-schema-filament-condiviso-d0704f19b0) · `workflows/estrarre-uno-schema-filament-condiviso.md`

<a id="performance-optimization-b51caf660a"></a>

## Performance Optimization: Module Rating

Fonte `PERFORMANCE-OPTIMIZATION.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "PERFORMANCE OPTIMIZATION"
issues: []
discussions: []
title: "Performance Optimization: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [performance, optimization, tokens, context]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: superseded
superseded_by: performance-optimization.md
~~~

</details>

# Performance Optimization: Module **Rating**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate: tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)
\`\`\`

**Risultato**:
- Clone più veloce (nessuna cache da scaricare)
- Git history pulito
- Nessun rischio di commit cache

### 3. Node Modules Puliti

\`\`\`diff
- bashscripts/ai/.agents/node_modules/ (58MB)
+ laravel/node_modules/ (singola installazione)
\`\`\`

### 4. Wiki Indici Locali

Ogni modulo ha i propri `rules/skills/commands/memories/INDEX.md`:
- Ricerca più rapida (scope limitato)
- Context rilevante per il modulo
- Non mischia contenuti eterogenei

> Nota: `agents.md`/`AGENTS.md` e `index.md`/`INDEX.md` esistono tuttora come varianti
> case-duplicate non deduplicate in questo modulo: qui si usa la forma maiuscola per
> coerenza con `ON-DEMAND-PATTERN.md`/`QMD-SETUP.md` citati più sotto; vedi
> `case-sensitivity-rules.md`.

## Metriche Attuali

| Metric | Before | After |
|--------|--------|-------|
| **Token startup** | ~50,000 | ~2,000 |
| **Context usage** | 90% | 60-70% |
| **Ricerca regole** | 500ms (grep) | 30ms (qmd) |
| **Repo size** | +58MB | -58MB |
| **Cache in git** | 8KB tracked | 0KB |

## Best Practice per Sviluppatori

### Caricamento Efficiente

\`\`\`python
# ❌ MAI fare così
Read all_rules = Read docs/wiki/rules/*.md  # TOO MANY TOKENS

# ✅ SEMPRE fare così
trigger = detect_task_trigger()
if trigger in trigger_map:
    Read specific_rule = Read docs/wiki/rules/$trigger.md
\`\`\`

### Query QMD Efficienti

\`\`\`bash
# ❌ Troppo generico: risultati enormi
qmd search "form"

# ✅ Specifico: risultati precisi
qmd search "filament form schema conventions"
\`\`\`

### Limitare lo Scope

\`\`\`bash
# Cerca solo nel modulo corrente
qmd search "validation" -c rating

# Cerca globalmente (solo se necessario)
qmd search "global validation rules"
\`\`\`

## Prossimi Miglioramenti (TODO)

1. **Auto-index rebuild**: Dopo 500 file changes, `qmd index rebuild`
2. **Hooks pre-task**: Auto-memory sync
3. **Context-mode batch**: Convertire script in batch exec
4. **Permissions allowlist**: .claude/settings.json

## Monitoring

Controlla performance attuali:

\`\`\`bash
# Dimensione cache
du -sh ~/.cache/qmd-cache/

# Token usage (se disponibile)
context-mode ctx-stats
\`\`\`

## Riferimenti

- [Global Performance Guide](../../docs/wiki/concepts/performance-optimization.md)
- [On-Demand Pattern](raccolta-architettura.md#on-demand-pattern-f9bad3ffd7)
- [QMD Setup](raccolta-strumenti.md#qmd-setup-b64aa36846)

---
*Status: Ottimizzato | Token risparmiati: ~48K per session*


<a id="xotbase-never-extend-filament-3208a4e383"></a>

## Rating: mai Filament\*, sempre XotBase*

Fonte `concepts/xotbase-never-extend-filament.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating: mai Filament\*, sempre XotBase*"
type: concept
module: Rating
tags: [rating, filament, xotbase, architecture]
created: 2026-07-16
updated: 2026-07-16
qmd: "Rating filament never extend Filament class XotBase mirror path"
related:
  - ../../../../../docs/wiki/rules/xotbase-critical-rules.md
  - ../../../../../docs/wiki/rules/xot-base-filament-widgets.md
  - ../../../../../docs/wiki/memories/xotbase-never-extend-filament.md
status: draft
~~~

</details>

# Mai `Filament\*`: sempre `Modules\Xot\Filament\...\XotBase*`

Bridge on-demand. Contenuto canonico: [docs/wiki/rules/xotbase-critical-rules.md](../../../../../docs/wiki/rules/xotbase-critical-rules.md).

## Zen (riassunto)

Nessuna classe in `Modules/Rating` estende una classe `Filament\...` direttamente.
Si estende sempre lo "specchio" in `Modules\Xot\Filament\...` allo stesso
percorso relativo (es. `Filament\Tables\Columns\ViewColumn` ->
`Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn`). Se manca il
mirror, va creato in Xot prima di usarlo qui, mai come scorciatoia nel modulo.

Non pre-caricare questo file: leggi la fonte canonica solo quando il task lo richiede.


<a id="filament-table-architecture-6fd8db3506"></a>

## Dove si configura la tabella di una Resource Filament

Fonte `filament-table-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Dove si configura la tabella di una Resource Filament"
type: guideline
module: Rating
updated: 2026-09-01
qmd: "tabella filament resource table class getTableFilters XotBaseResourceTable HasXotTable list page rating"
status: draft
~~~

</details>

# La tabella si configura nella Table class, non nella pagina

Vale per ogni Resource di questo modulo.

## La regola

Colonne, filtri e azioni di una Resource stanno in
`app/Filament/Resources/<Nome>Resource/Tables/<Plurale>Table.php`, che estende
`Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable`.

**Non** nella pagina `Pages/List<Plurale>.php`. Quello che scrivi li' dentro non viene
letto da nessuno.

```php
namespace Modules\Rating\Filament\Resources\FooResource\Tables;

use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class FoosTable extends XotBaseResourceTable
{
    /** @return array<string, Column> */
    public function getTableColumns(): array { return [...]; }

    /** @return array<string|int, BaseFilter> */
    public function getTableFilters(): array { return [...]; }
}
```

## Il percorso, per intero

```
List<Plurale>  (estende XotBaseListRecords)
  -> Filament: ListRecords::table()
    -> <Nome>Resource::table()            (XotBaseResource)
      -> ::getTableClass()                risolve <Plurale>Table
        -> XotBaseResourceTable::configure()
          -> HasXotTable::table()          legge getTableColumns/Filters/Actions
```

`XotBaseListRecords` **non usa** `HasXotTable`. Se lo usasse, definirebbe `table()` sulla
pagina, e in Filament il `table()` della pagina vince su quello della Resource: la Table
class non verrebbe mai eseguita. E' esattamente quello che succedeva fino al 1 settembre
2026, con 166 classi `*Table` scritte e mai chiamate.

## I nomi dei metodi non hanno prefisso

Si chiamano `getTableColumns()`, `getTableFilters()`, `getTableActions()`,
`getTableBulkActions()`, `getTableHeaderActions()`, `getTableHeading()`,
`getTableEmptyStateActions()`, `getTableFiltersLayout()`,
`getTableRecordActionsPosition()`, e: sulla sola `XotBaseResourceTable` -
`getTableSortColumn()` / `getTableSortDirection()`.

**Il nome dell'hook decide quanta impalcatura serve.** Tre casi:

| Il nome è… | Esito | Esempio |
|---|---|---|
| libero in Filament | `table()` lo chiama e basta | `getTableFiltersLayout()` |
| occupato da un metodo `@deprecated` | serve un resolver a reflection, per non far scattare `method.deprecated` | `getTableFilters()`, `getTableActions()` |
| occupato da un metodo **vivo del contratto** `HasTable` | dichiararlo nel trait rompe il framework | `getTableSortColumn()` |

Il terzo caso è il più insidioso: i metodi di un trait vincono su quelli ereditati dalla
classe padre, quindi un `getTableSortColumn()` nel trait sostituirebbe l'accessor che
Filament usa per leggere lo stato di sort corrente (`$tableSort`), e il click
sull'intestazione di colonna smetterebbe di funzionare. Per questo quei due hook stanno
**solo su `XotBaseResourceTable`**, che non implementa `HasTable`; relation manager e
widget, che invece lo implementano, usano il default privato del trait.

**Niente costanti hardcoded dentro `table()`.** Ogni scelta di configurazione passa da un
hook: il trait fornisce il default, la Table class lo cambia sovrascrivendo il metodo,
senza dover riscrivere `table()`. Un `->filtersLayout(FiltersLayout::AboveContent)` scritto
inline non e' un default, e' un muro: obbliga a duplicare tutto `table()` per cambiare una
riga.

**Niente `array_values()` sui risultati degli hook.** Filament reindicizza da solo
(`foreach (Arr::wrap($actions) as $action) { ...[] = $action; }`), quindi le chiavi
stringa degli array associativi non danno fastidio: normalizzare al chiamante e' rumore
ripetuto a ogni riga.

**`getXotTableFilters()` e i suoi fratelli non esistono piu'.** Erano nati per non
collidere con i metodi omonimi e deprecati di `Filament\Resources\Pages\ListRecords`,
quando il trait stava sulla pagina. Da quando sta solo su `XotBaseResourceTable`: che e'
una classe normale, non una pagina Filament: la collisione non c'e' e il prefisso non ha
piu' ragione di esistere.

Il prefisso non era neutro: `table()` chiamava il nome prefissato mentre le sottoclassi
overridavano quello semplice, quindi ogni override veniva **ignorato in silenzio**. Nessun
errore, nessun warning, nessun test rosso: solo filtri che non compaiono.

## Il nome della Table class

`getTableClass()` prova due candidati, in quest'ordine:

1. dal **model**: `Str::plural(class_basename(getModel())).'Table'`;
2. dalla **Resource**: `Str::plural(<Resource senza il suffisso Resource>).'Table'`.

Il secondo esiste perche' i file seguono la Resource e non sempre il model: `PesiResource`
ha `PesisTable` ma il suo model e' `Peso`, e `SettlementResource` non dichiara `$model`
affatto. Senza quel candidato si finiva nel fallback per model, che su alcune Resource
restituiva la Table class **di un altro modulo**.

Se nessuno dei due esiste, `getTableClass()` alza `LogicException`: una Resource senza
Table class non degrada a tabella vuota, va in errore. Il contratto e' tenuto da
`Modules/Xot/tests/Unit/ListPageHasTableClassTest.php`, che percorre tutte le list page
concrete del progetto.

## Come accorgersi che si sta sbagliando

Il sintomo e' sempre lo stesso: **la pagina si apre, la tabella c'e', i filtri no**.
Nessun errore da nessuna parte.

```bash
# la Table class che verra' usata davvero
php artisan tinker --execute="echo <Nome>Resource::getTableClass();"
```

Se quello che vedi a schermo non corrisponde a quel file, stai modificando il file
sbagliato.

## Storia, per non ripeterla

- **19 agosto 2026**: rename da `getTableX()` a `getXotTableX()` per schivare la
  deprecazione Filament. Fatto solo dentro `table()`: le sottoclassi restano al nome
  vecchio e diventano mute. `getTableColumns` fu l'unico salvato, con un adapter a
  reflection.
- **1 settembre 2026**: segnalazione utente: i filtri non compaiono su
  `/indennitaresponsabilita/admin/scheda-dips`. La catena reale passava per
  `BaseListSchedas::getTableFilters()`, col nome vecchio.
- **1 settembre 2026**: `use HasXotTable;` tolto da `XotBaseListRecords`, prefisso `Xot`
  rimosso dai nomi, candidato per-Resource in `getTableClass()`, test di regressione.


<a id="filament-version-da0eaa2acc"></a>

## Filament Version Declaration: Rating

Fonte `filament-version.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Filament Version Declaration: Rating"
type: guide
tags: [filament, version, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament version"
related:
  - "./file-naming-rules.md"
status: draft
~~~

</details>

# Filament Version Declaration: Rating

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer): template propagato ai package `docs/`


<a id="performance-optimization-8c37e64ed5"></a>

## Performance Optimization: Module Rating

Fonte `performance-optimization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "performance optimization"
issues: []
discussions: []
title: "Performance Optimization: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [performance, optimization, tokens, context]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# Performance Optimization: Module **Rating**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate: tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)
\`\`\`

**Risultato**:
- Clone più veloce (nessuna cache da scaricare)
- Git history pulito
- Nessun rischio di commit cache

### 3. Node Modules Puliti

\`\`\`diff
- bashscripts/ai/.agents/node_modules/ (58MB)
+ laravel/node_modules/ (singola installazione)
\`\`\`

### 4. Wiki Indici Locali

Ogni modulo ha i propri `rules/skills/commands/memories/INDEX.md`:
- Ricerca più rapida (scope limitato)
- Context rilevante per il modulo
- Non mischia contenuti eterogenei

> Nota: `agents.md`/`AGENTS.md` e `index.md`/`INDEX.md` esistono tuttora come varianti
> case-duplicate non deduplicate in questo modulo: qui si usa la forma maiuscola per
> coerenza con `ON-DEMAND-PATTERN.md`/`QMD-SETUP.md` citati più sotto; vedi
> `case-sensitivity-rules.md`.

## Metriche Attuali

| Metric | Before | After |
|--------|--------|-------|
| **Token startup** | ~50,000 | ~2,000 |
| **Context usage** | 90% | 60-70% |
| **Ricerca regole** | 500ms (grep) | 30ms (qmd) |
| **Repo size** | +58MB | -58MB |
| **Cache in git** | 8KB tracked | 0KB |

## Best Practice per Sviluppatori

### Caricamento Efficiente

\`\`\`python
# ❌ MAI fare così
Read all_rules = Read docs/wiki/rules/*.md  # TOO MANY TOKENS

# ✅ SEMPRE fare così
trigger = detect_task_trigger()
if trigger in trigger_map:
    Read specific_rule = Read docs/wiki/rules/$trigger.md
\`\`\`

### Query QMD Efficienti

\`\`\`bash
# ❌ Troppo generico: risultati enormi
qmd search "form"

# ✅ Specifico: risultati precisi
qmd search "filament form schema conventions"
\`\`\`

### Limitare lo Scope

\`\`\`bash
# Cerca solo nel modulo corrente
qmd search "validation" -c rating

# Cerca globalmente (solo se necessario)
qmd search "global validation rules"
\`\`\`

## Prossimi Miglioramenti (TODO)

1. **Auto-index rebuild**: Dopo 500 file changes, `qmd index rebuild`
2. **Hooks pre-task**: Auto-memory sync
3. **Context-mode batch**: Convertire script in batch exec
4. **Permissions allowlist**: .claude/settings.json

## Monitoring

Controlla performance attuali:

\`\`\`bash
# Dimensione cache
du -sh ~/.cache/qmd-cache/

# Token usage (se disponibile)
context-mode ctx-stats
\`\`\`

## Riferimenti

- [Global Performance Guide](../../docs/wiki/concepts/performance-optimization.md)
- [On-Demand Pattern](raccolta-architettura.md#on-demand-pattern-f9bad3ffd7)
- [QMD Setup](raccolta-strumenti.md#qmd-setup-b64aa36846)

---
*Status: Ottimizzato | Token risparmiati: ~48K per session*


<a id="filament-resource-zen-pattern-93c7bd6d7c"></a>

## Filament Resource Zen Pattern (Rating Module)

Fonte `wiki/concepts/filament-resource-zen-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "filament resource zen pattern"
issues: []
discussions: []
title: "Filament Resource Zen Pattern (Rating Module)"
type: concept
sources: []
confidence: high
created: 2026-05-06
updated: 2026-05-06
tags: [filament, xotbase, zen-pattern, rating-module]
related:
  - ../../Xot/docs/wiki/concepts/xotbase-resource-zen-pattern.md
  - ../../Xot/docs/wiki/concepts/xotbase-resourceform-zen-pattern.md
  - ../../Xot/docs/wiki/concepts/xotbase-resource-table-zen-pattern.md
status: draft
~~~

</details>

# Filament Resource Zen Pattern (Rating Module)

## Overview (2026-05-06)

Implementation of Zen philosophy for Rating module Filament resources per `wizard.txt` instructions.

## Core Zen Rules

1. **XotBaseResource does the magic** - don't override `form()`/`table()`
2. **XotBaseResourceForm** - `getFormSchema()` must be **static**
3. **XotBaseResourceTable** - no `configure()` override, only `getTable*()` static methods
4. **Safe functions mandatory** - `use function Safe\...` never removed
5. **No `->label()`/`->tooltip()`** - LangServiceProvider owns translations

## Rating Module Resources Status

| Resource | Form Schema | Table Schema | Zen Compliant |
|----------|-------------|--------------|---------------|
| RatingResource | ✅ RatingForm.php | ✅ RatingTable.php | ✅ Fixed 2026-05-06 |
| RatingMorphResource | ✅ RatingMorphForm.php | ✅ RatingMorphTable.php | ✅ Fixed 2026-05-06 |

## Key Fixes Applied (2026-05-06)

### RatingResource.php
- Removed wrong `table()` override (Zen: XotBaseResource does magic)
- Created `Tables/RatingTable.php` with correct `getTableColumns()` static method
- Fixed `getTableActions()` return type to match parent `array<int|string, Action|ActionGroup>`
- Fixed `getTableBulkActions()` return type to match parent `array<int|string, BulkAction|BulkActionGroup>`

### RatingMorphResource.php
- Removed wrong `table()` override
- Created `Tables/RatingMorphTable.php` with correct static methods

## PHPStan Results

All Rating module resources now pass PHPStan level 5 with:
- **0 errors**
- **0 ignores**
- **0 baselines**
- Per project protocol: never modify `laravel/phpstan.neon`

## Generic Type Limitation (Known Issue)

PHPStan shows 3 generic type false positives in:
- `Rating/app/Models/Contracts/HasRatingContract.php`
- `Rating/app/Models/Traits/HasRating.php`

These are **PHPStan/Larastan limitations** with `MorphToMany<Rating, static>`, not code bugs.
Documented in: `Rating/docs/wiki/troubleshooting/phpstan-generic-limitation-morphtomany.md`

## References

- Base class: `Modules/Xot/app/Filament/Resources/XotBaseResource.php`
- Wizard prompt: `laravel/Themes/Sixteen/docs/prompts/wizard.txt`
- Project wiki: `laravel/docs/wiki/index.md`
- Zen patterns: `laravel/Modules/Xot/docs/wiki/concepts/`


<a id="overview-a7c4ded483"></a>

## Wiki Overview

Fonte `wiki/overview.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "overview"
issues: []
discussions: []
title: "Wiki Overview"
module: "Rating"
type: overview
created: "2026-04-15T08:28:47Z"
updated: "2026-04-15T08:28:47Z"
status: draft
~~~

</details>

# Rating Wiki Overview

> **Based on:** Andrej Karpathy's LLM Knowledge Base pattern
> **Created:** 2026-04-15T08:28:47Z

## What This Wiki Is

This is a **self-maintaining knowledge base** for the Rating module. AI agents ingest raw documents, synthesize wiki pages, and keep everything organized.

## How to Use

### For Humans

1. **Drop raw documents** in `raw/articles/`, `raw/code-examples/`, etc.
2. **Tell AI:** "Ingest docs/raw/articles/{filename}"
3. **Ask questions:** "Based on the wiki, how does {feature} work?"
4. **Search:** `qmd search "your question"` (in docs/ folder)

### For AI Agents

1. **Read** `wiki/index.md` for overview
2. **Ingest** raw documents → create wiki pages with YAML frontmatter
3. **Update** `wiki/index.md` and `wiki/log.md` after each operation
4. **Link** related pages in frontmatter `related:` field
5. **Commit** after each ingest/query/lint

## Structure

```
docs/
├── wiki/           # LLM-generated knowledge
│   ├── index.md    # Content catalog
│   ├── log.md      # Activity log
│   ├── overview.md # This file
│   ├── concepts/   # Topics and themes
│   ├── entities/   # People, orgs, models
│   ├── sources/    # Raw file summaries
│   └── comparisons/# Synthesized analyses
├── raw/            # Immutable source material
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md       # Module-specific schema
```

## Quick Stats

- **Wiki Pages:** 0
- **Raw Sources:** 0
- **Last Ingest:** None
- **Last Query:** None
- **Last Lint:** None

---

**Status:** 🟢 Initialized, ready for ingest
**Maintained By:** All AI agents working on Rating


<a id="estrarre-uno-schema-filament-condiviso-d0704f19b0"></a>

## Workflow: estrarre uno schema Filament in un trait condiviso senza promuovere i difetti

Fonte `workflows/estrarre-uno-schema-filament-condiviso.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: rating-workflow-estrarre-schema-filament-condiviso
slug: estrarre-uno-schema-filament-condiviso
title: "Workflow: estrarre uno schema Filament in un trait condiviso senza promuovere i difetti"
description: "Procedura riusabile per portare un costruttore di campi da una pagina di modulo a un trait di piattaforma: misurare, separare generale da particolare, scegliere il canale del particolare, e non estrarre le deduzioni da stringa."
type: workflow
document_type: workflow
category: process
status: active
version: 1.1.0
language: it-IT
module: Rating
scope: [repository, modules]
audience: [ai-agents, developers, architects]
tags: [workflow, estrazione, trait, filament, schema, caller, contratto, duplicazione]
created: 2026-09-09
updated: 2026-09-09
qmd: "workflow estrarre schema Filament trait condiviso caller misurare duplicazione tre occorrenze generale particolare deduzione da stringa label"
issues:
  - "https://github.com/provtv/module_rating_fila5/issues/22"
discussions:
  - "https://github.com/provtv/module_rating_fila5/discussions/24"
related:
  - ../wiki/concepts/schema-form-dai-rating.md
  - ../../../../../bashscripts/ai/wiki/rules/normativa-atterra-dove-vive-il-meccanismo.md
  - ../../../Ptv/docs/form-column-parity.md
  - ../../../Xot/docs/stories/5.91.docs-moduli-e-temi-debito-misurato.story.md
maintainer: Laraxot
license: project-internal
~~~

</details>

# Estrarre uno schema Filament in un trait condiviso

Procedura per portare un costruttore di campi da una pagina di modulo a un trait che decine di
consumatori erediteranno. Scritta durante l'analisi di
`CompilaIndennitaResponsabilita::getRatingsSchema()` → `HasRatingsTrait::getRatingsFormSchema()`.

I passi 1 e 4 esistono perché al primo tentativo sono quelli che si saltano.

---

## 1. Misurare la duplicazione **prima**, e accettare la risposta

```bash
cd laravel
# quante pagine fanno la stessa cosa?
find Modules -name "Compila*.php" -path "*/Filament/*" | wc -l
# ma quante la fanno con lo STESSO meccanismo?
grep -rln "getFormSchema" <quelle pagine>       # schema Filament
grep -rln "getViewData\|form_data"  <quelle pagine>   # pagina Blade: e' un'altra cosa
```

Il conteggio grezzo mente. Nel caso reale: 13 pagine `Compila*`, ma **una sola** costruiva un
form di rating con lo schema Filament; 5 erano sottoclassi thin di quella, 2 erano pagine
Blade con un meccanismo diverso.

La regola del repo dice **non astrarre sotto le tre occorrenze**. Se ne trovi una:

- o **non estrai**, e lo dici;
- o estrai **dichiarando che non è deduplicazione** ma posa di un contratto, e allora il
  guadagno dev'essere il contratto: non le righe risparmiate, che sono zero.

Non c'è una terza uscita onesta.

## 2. Separare il generale dal particolare, per riga

Si prende il metodo e si annota ogni riga con **chi la decide**. Non «chi potrebbe», chi la
decide *nel dominio*.

| Domanda | Se la risposta è… | va… |
|---|---|---|
| vale per ogni consumatore? | sì | nel trait |
| dipende dal dominio dell'host? | sì | dall'host, via il canale del passo 3 |
| è dedotta da una **stringa**? | sì | **da nessuna delle due parti**: vedi passo 4 |

Nel caso reale il generale era: iterare le righe, il nome del campo, `is_readonly` →
`TextEntry`/`TextInput`, la regola di validazione, la reattività. Il particolare era: se il
campo è denaro, quale metodo lo ricalcola, il numero di colonne, la soglia minima.

## 3. Scegliere il canale del particolare, e sapere cosa costa

Tre forme, in ordine di accoppiamento crescente:

| forma | pro | contro |
|---|---|---|
| **closure** passate come parametro | nessun accoppiamento, testabile isolando, Filament stesso lavora così | il contratto non è dichiarato: si scopre leggendo la firma |
| **interfaccia** implementata dall'host (`$caller`) | il contratto è esplicito e verificabile con `Assert::isInstanceOf` | ogni host deve implementarla, anche per non fare nulla |
| **`$caller` + `method_exists`** | zero attrito | **rifà il problema del passo 4 a un altro livello**: indovina dal nome del metodo |

La terza sembra la più comoda ed è quella da non scegliere: sostituisce «dedurre dal titolo»
con «dedurre dal nome del metodo». Stessa famiglia di guasto.

**Il criterio**: se un consumatore che non implementa nulla deve continuare a funzionare, servono
le closure con default; se ogni consumatore ha per forza un comportamento proprio, serve
l'interfaccia.

## 4. Non estrarre le deduzioni da stringa: è il passo che decide se l'operazione è in perdita

Cercare, nel metodo che si sta per estrarre, ogni punto in cui il **comportamento** dipende da
un **testo**:

```bash
grep -nE "Str::contains|Str::studly|str_contains|method_exists\(.*Str::" <il metodo>
```

Nel caso reale ce n'erano due:

```php
if (Str::contains($label, 'Importo')) { $item->money('EUR'); }   // e' denaro se l'etichetta lo dice
$method = 'get'.Str::studly((string) $rf->title);                // il metodo si chiama come il titolo
```

Entrambe funzionano. Nessuna delle due solleva mai. Ed è il motivo per cui sono sopravvissute.

**Estrarle nel trait le promuove da difetto locale a piattaforma**: da quel momento «il
comportamento di un campo si decide dal testo dell'etichetta» è vero per tutti i consumatori,
e la prima traduzione lo rompe in silenzio.

La regola operativa: **una deduzione da stringa non attraversa il confine di un modulo
condiviso.** O diventa un dato prima dell'estrazione, o resta nell'host, o l'estrazione
aspetta.

## 5. Verificare quali divieti l'estrazione tocca

Un metodo che vive in una pagina viola le regole di quella pagina. Portato in un modulo
condiviso, le viola per tutti.

```bash
grep -cE "\->label\(|\->placeholder\(|\->helperText\(" <il metodo>   # no-filament-labels
grep -nE "app/Services|class .*Service" <il file>                    # no-services
grep -n "extends \\\\?Filament" <il file>                             # mai estendere Filament diretto
```

Nel caso reale: **otto** `->label()` in una pagina, sotto una regola che dice «SENZA ECCEZIONI».
Il che apre la domanda vera: se l'etichetta è **un dato** e non una costante, la regola ha una
lacuna o il dominio ha torto. Va deciso prima di estrarre, perché dopo il problema è di sei
moduli.

**Se una regola sembra assurda, prima controlla che sia leggibile.** Nel caso reale
`no-filament-labels` era un file di cinque righe che rimandava a se stesso: il canone vero
stava altrove. Una regola che non si può leggere non si può applicare: ed è la spiegazione,
non la scusa, delle otto violazioni.

## 6. Solo allora: la firma

Si scrive la firma **dopo** i cinque passi, e deve poter essere letta senza il resto del file:

- cosa restituisce, e in quale forma (array indicizzato per campo? la parità
  form ↔ column del pilastro 7 vale anche qui)
- cosa chiede all'host, e cosa succede se l'host non lo dà
- cosa **non** fa, scritto nel docblock

## 7. Chiudere il ciclo

- Story nel modulo **owner del trait**, non in quello che l'ha ispirata
  (regola `normativa-atterra-dove-vive-il-meccanismo`)
- Claim in `docs/chat/` e lock: un trait condiviso ha consumatori che stanno lavorando adesso
- Test: uno per il generale, uno per host che non passa nulla, uno per host che passa tutto
- Concetto in `docs/wiki/concepts/` del modulo owner, con il **fondamento**: perché, logica,
  scopo, filosofia, politica, religione, zen: non solo la firma
- `bash bashscripts/docs/llm-wiki-qmd.sh update`

## Checklist

- [ ] Duplicazione misurata **per meccanismo**, non per nome di file
- [ ] Sotto le tre occorrenze: o non estraggo, o dichiaro che il guadagno è il contratto
- [ ] Ogni riga assegnata a *chi la decide*
- [ ] Canale del particolare scelto fra closure e interfaccia, mai `method_exists` sul nome
- [ ] **Zero deduzioni da stringa** attraversano il confine
- [ ] Divieti toccati dall'estrazione elencati e risolti prima, non dopo
- [ ] Regole che sembrano assurde: verificato che siano leggibili
- [ ] Story nel modulo owner, claim, lock, test, concetto con il fondamento

## Collegamenti

- [Da riga di rating a campo di form](../concepts/schema-form-dai-rating.md): il caso che ha prodotto questo workflow
- [`normativa-atterra-dove-vive-il-meccanismo`](../../../../../bashscripts/ai/wiki/rules/normativa-atterra-dove-vive-il-meccanismo.md)
- [form-column-parity](../../../Ptv/docs/form-column-parity.md): la parità che vale anche per gli schemi estratti

---

## Due misure che mancavano al passo 3 e al passo 6 (aggiunte 2026-09-09, sessione c21fdd4e)

### Dove puo' vivere il metodo: il precedente non e' neutro

Il passo 3 sceglie **il canale** del particolare, ma non dice dove sta il generale. La
misura che manca:

**Nessun model del monorepo importa un componente form di Filament.** Sette file sotto
`app/Models` importano da `Filament\`, e importano solo contratti e infrastruttura:

```
Job/Models/Export.php                       Filament\Actions\Exports\Models\Export
User/Models/Scopes/TenantScope.php          Filament\Facades\Filament
User/Models/BaseUser.php                    Filament\Models\Contracts\*, Filament\Panel
User/Models/BaseTenant.php                  Filament\Models\Contracts\HasAvatar
User/Models/Traits/HasTenants.php           Filament\Panel
User/Models/Traits/IsProfileTrait.php       Filament\Notifications\Notification
User/Models/Traits/InteractsWithTenant.php  Filament\Facades\Filament
```

Zero `Filament\Forms\Components\*`. Mettere `TextInput`/`TextEntry` in un trait di model
sarebbe **il primo caso del monorepo**: non e' vietato, ma e' un precedente, e i precedenti
si citano. Va deciso da una persona, con la decisione scritta: non ereditato per inerzia
dal fatto che il trait era il posto comodo.

Aggiungere al passo 3 la domanda: *il generale va in un trait di model o in un componente
sotto `app/Filament/Forms/Components/`?* La regola `filament-form-components-vocabulary`
risponde gia' per i blocchi di campi riutilizzabili.

### Il gemello di sola lettura esiste gia'

Il passo 6 cita la parita' form <-> column. Nel caso concreto la meta' esiste ed e' scritta:
`Modules/Rating/app/Filament/Forms/Components/RatingsSection.php`, **di sola lettura per
scelta dichiarata**: «i voti non si scrivono da qui, si scrivono dove si valuta»: specchio
di `RatingsColumn`.

Quindi cio' che manca non e' «un componente per i rating»: e' il **gemello editabile** di uno
che c'e' gia'. Chi estrae deve guardarlo prima, perche' decide il nome, la sede e il confine.

### Le due deduzioni da stringa, sui dati veri

Il passo 4 le nomina. Ecco cosa sono sui 16 criteri readonly reali (4 gruppi anno/tipo):

| id | `title` -> dispatch | `txt` -> label e money | money | metodo atteso |
|---:|---|---|---|---|
| 9 | `tot` | `Totale Punti` | no | `getTot` |
| 10 | `importo mensile calcolato` | `Importo mensile calcolato` | si | `getImportoMensileCalcolato` |
| 11 | `importo mensile attribuito` | `Importo mensile attribuito` | si | `getImportoMensileAttribuito` |
| 12 | `importo annuale attribuito` | `Importo annuale attribuito` | si | `getImportoAnnualeAttribuito` |

**Due sistemi di naming sulla stessa riga**, entrambi editabili da chi amministra i criteri:
`title` tecnico che e' il nome di un metodo PHP, `txt` umano che decide la formattazione. E
nessuno dei due ha una guardia.

### Trappola Filament da mettere nel passo 3

Il `$caller` (o la closure) va catturato con `use (...)`. Un parametro di closure **tipizzato
con un'interfaccia** viene risolto dal container di Filament e la closure esplode a runtime:
il nome e il tipo del parametro sono il contratto.
