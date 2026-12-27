---
title: "Rating · Storie e requisiti"
type: reference
qmd: "Rating Storie e requisiti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Rating Module - Product Roadmap](#product-roadmap-fbc086303a) · `PRODUCT_ROADMAP.md`
- [Rating Module - Sprint Planning](#sprint-planning-cdbcc9006c) · `SPRINT_PLANNING.md`
- [RATING Module - Documentation Index](#00-index-0e6117235f) · `bmad/00-index.md`
- [Bad Practices – Rating](#bad-practices-270c4a998a) · `bmad/BAD_PRACTICES.md`
- [Best Practices – Rating](#best-practices-49f27d871c) · `bmad/BEST_PRACTICES.md`
- [Changelog](#changelog-2b1fa6a71b) · `bmad/CHANGELOG.md`
- [False Friends – Rating](#false-friends-04b5303716) · `bmad/FALSE_FRIENDS.md`
- [License](#license-01e646f00f) · `bmad/LICENSE.md`
- [METODI DUPLICATI ANALISI](#metodi-duplicati-analisi-cc21d0a666) · `bmad/METODI_DUPLICATI_ANALISI.md`
- [Rating Module: Migrations](#migrations-ee6e625c3a) · `bmad/MIGRATIONS.md`
- [On-Demand Pattern: Module Rating](#on-demand-pattern-1234f7c356) · `bmad/ON-DEMAND-PATTERN.md`
- [Performance Optimization: Module Rating](#performance-optimization-c5e57a669d) · `bmad/PERFORMANCE-OPTIMIZATION.md`
- [Rating Module - Product Launch Plan](#product-launch-plan-b5f8bc1863) · `bmad/PRODUCT_LAUNCH_PLAN.md`
- [Rating Module - Product Roadmap](#product-roadmap-19f27fccc6) · `bmad/PRODUCT_ROADMAP.md`
- [Rating Module - Product Strategy](#product-strategy-9cb432a64b) · `bmad/PRODUCT_STRATEGY.md`
- [Project Structure: Module Rating](#project-structure-a85313b9d5) · `bmad/PROJECT-STRUCTURE.md`
- [QMD Setup: Module Rating](#qmd-setup-0fda75fe25) · `bmad/QMD-SETUP.md`
- [BMAD Rating: Select altro / note](#readme-5ed3023f34) · `bmad/README.md`
- [REDUNDANCY ANALYSIS](#redundancy-analysis-3a93c27a25) · `bmad/REDUNDANCY_ANALYSIS.md`
- [Rating Module - Sprint Planning](#sprint-planning-b5d930d307) · `bmad/SPRINT_PLANNING.md`
- [Troubleshooting – Rating](#troubleshooting-111e2f900b) · `bmad/TROUBLESHOOTING.md`
- [Rating Module - User Research](#user-research-1385e3ad1a) · `bmad/USER_RESEARCH.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-376e6c84d5) · `bmad/agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-9f93f9596f) · `bmad/agent-confidence-protocol.md`
- [agent edit discipline](#agent-edit-discipline-5f7d4837fa) · `bmad/agent-edit-discipline.md`
- [api integration](#api-integration-f47d602b0d) · `bmad/api-integration.md`
- [formFieldLabel / ratingXlsValuePath / RatingData::getXlsFields: verdetto](#form-field-label-and-xls-path-home-ea7a1565b7) · `bmad/architecture/form-field-label-and-xls-path-home.md`
- [Rating: architettura BMAD](#module-boundary-b02a929320) · `bmad/architecture/module-boundary.md`
- [rating data export methods](#rating-data-export-methods-80edc3cb12) · `bmad/architecture/rating-data-export-methods.md`
- [rating export fields reusable](#rating-export-fields-reusable-5fa489eb28) · `bmad/architecture/rating-export-fields-reusable.md`

<a id="product-roadmap-fbc086303a"></a>

## Rating Module - Product Roadmap

Fonte `PRODUCT_ROADMAP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module - Product Roadmap"
type: guide
tags: [product, roadmap, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "PRODUCT ROADMAP"
related:
  - "./PRODUCT_STRATEGY.md"
status: superseded
superseded_by: bmad/product_roadmap.md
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


<a id="sprint-planning-cdbcc9006c"></a>

## Rating Module - Sprint Planning

Fonte `SPRINT_PLANNING.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module - Sprint Planning"
type: guide
tags: [sprint, planning, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "SPRINT PLANNING"
related:
  - "./USER_RESEARCH.md"
status: superseded
superseded_by: bmad/sprint_planning.md
~~~

</details>

# Rating Module - Sprint Planning

**Module:** Rating
**Sprint:** Sprint 1 (March 12-25, 2026)
**Version:** 1.0.0

---

## Sprint Goal

Implement core rating and review system with moderation capabilities.

**Success Criteria:**
- ✅ Star rating system working
- ✅ Review submission functional
- ✅ Moderation queue built
- ✅ Rating display implemented
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| RATING-101 | Star rating system | 5 |
| RATING-102 | Review submission | 5 |
| RATING-103 | Moderation queue | 5 |
| RATING-104 | Rating display | 3 |
| RATING-105 | Rating aggregation | 3 |
| RATING-106 | Rating tests | 5 |

---

## Capacity Planning

| Role | Availability |
|------|--------------|
| Backend | 100% |
| Frontend | 50% |
| QA | 50% |

**Capacity:** 26 story points

---

## Definition of Done

- Acceptance criteria met
- Code reviewed
- Tests passing
- Documentation updated

---

## Risks

| Risk | Mitigation |
|------|------------|
| **Spam reviews** | Moderation, rate limiting |
| **Low participation** | Optimize UX, timing |

---

*Last Updated: March 12, 2026*


<a id="00-index-0e6117235f"></a>

## RATING Module - Documentation Index

Fonte `bmad/00-index.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "RATING Module - Documentation Index"
type: index
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "rating module - documentation index rating"
~~~

</details>

# 📚 RATING Module - Documentation Index

**Path**: `laravel/Modules/Rating/docs/`
**Modulo**: @Modules/Rating

## 📄 Documenti

### Product
| File | Scopo |
|------|-------|
| PRD.md | Product Requirements |
| PRODUCT_ROADMAP.md | Roadmap |
| PRODUCT_STRATEGY.md | Strategy |
| PRODUCT_LAUNCH_PLAN.md | Launch Plan |

### Development
| File | Scopo |
|------|-------|
| GSD_WORKFLOW.md | GSD Workflow |
| SPRINT_PLANNING.md | Sprint Planning |
| USER_RESEARCH.md | User Research |

## 🔗 Riferimenti

- [Xot Module](../../../../Xot/docs/00-index.md) - Base classes
- [AGENTS.md](../../../../../AGENTS.md) - Project guidelines

---

**Ultimo Aggiornamento**: 2026-03-24

- [Criteri a scelta: opzioni in JSON, figli del criterio, o altro](raccolta-storie-e-requisiti-parte-b.md#criteri-a-scelta-multipla-b94c7f61c1)

- [Il tipo di campo di un criterio: intero, decimale, select, radio, testo libero](raccolta-storie-e-requisiti-parte-i.md#tipo-di-campo-del-criterio-f17816e2a8)


<a id="bad-practices-270c4a998a"></a>

## Bad Practices – Rating

Fonte `bmad/BAD_PRACTICES.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Bad Practices – Rating"
type: alias
status: superseded
canonical: "bmad/bad-practices.md"
qmd: "BAD_PRACTICES alias superseded"
~~~

</details>

# Bad Practices – Rating

Documento identico al canonico: [bad-practices.md](raccolta-storie-e-requisiti-parte-a.md#bad-practices-cccda5db8e).

Canonico: `laravel/Modules/Rating/docs/bmad/bad-practices.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="best-practices-49f27d871c"></a>

## Best Practices – Rating

Fonte `bmad/BEST_PRACTICES.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Best Practices – Rating"
type: guide
tags: [best, practices, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "BEST PRACTICES"
related:
  - "./FALSE_FRIENDS.md"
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


<a id="changelog-2b1fa6a71b"></a>

## Changelog

Fonte `bmad/CHANGELOG.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Changelog"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "changelog rating"
~~~

</details>

# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

---

<!-- Merged from changelog.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Changelog"
type: guide
tags: [changelog, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "changelog"
related:
  - "./code-quality-analysis.md"
---

# Changelog

All notable changes to `:package_name` will be documented in this file.

## 1.0.0 - 202X-XX-XX

- initial release


<a id="false-friends-04b5303716"></a>

## False Friends – Rating

Fonte `bmad/FALSE_FRIENDS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "False Friends – Rating"
type: alias
status: superseded
canonical: "bmad/false-friends.md"
qmd: "FALSE_FRIENDS alias superseded"
~~~

</details>

# False Friends – Rating

Documento identico al canonico: [false-friends.md](raccolta-storie-e-requisiti-parte-c.md#false-friends-6c249e0294).

Canonico: `laravel/Modules/Rating/docs/bmad/false-friends.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="license-01e646f00f"></a>

## License

Fonte `bmad/LICENSE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "License"
type: guide
tags: [license, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "LICENSE"
related:
  - "./METODI_DUPLICATI_ANALISI.md"
status: superseded
superseded_by: ../LICENSE.md
~~~

</details>

The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.

---

<!-- Merged from license.md, which collided with this file on case-insensitive filesystems. -->

---
related:
  - "./merge-conflict-files-list.md"
---

The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


<a id="metodi-duplicati-analisi-cc21d0a666"></a>

## METODI DUPLICATI ANALISI

Fonte `bmad/METODI_DUPLICATI_ANALISI.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: METODI_DUPLICATI_ANALISI
canonical: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md
title: "METODI DUPLICATI ANALISI"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "metodi duplicati analisi rating"
status: superseded
superseded_by: ../METODI_DUPLICATI_ANALISI.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md


<a id="migrations-ee6e625c3a"></a>

## Rating Module: Migrations

Fonte `bmad/MIGRATIONS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module: Migrations"
type: guide
tags: [migrations, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "MIGRATIONS"
related:
  - "./ON-DEMAND-PATTERN.md"
status: superseded
superseded_by: ../migrations.md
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


<a id="on-demand-pattern-1234f7c356"></a>

## On-Demand Pattern: Module Rating

Fonte `bmad/ON-DEMAND-PATTERN.md`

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
qmd: "on-demand pattern   module **rating** rating"
status: superseded
superseded_by: on-demand-pattern.md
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


<a id="performance-optimization-c5e57a669d"></a>

## Performance Optimization: Module Rating

Fonte `bmad/PERFORMANCE-OPTIMIZATION.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Performance Optimization: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [performance, optimization, tokens, context]
related:
  - ../../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
qmd: "performance optimization   module **rating** rating"
status: superseded
superseded_by: ../performance-optimization.md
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
- [On-Demand Pattern](raccolta-storie-e-requisiti.md#on-demand-pattern-1234f7c356)
- [QMD Setup](raccolta-storie-e-requisiti.md#qmd-setup-0fda75fe25)

---
*Status: Ottimizzato | Token risparmiati: ~48K per session*


<a id="product-launch-plan-b5f8bc1863"></a>

## Rating Module - Product Launch Plan

Fonte `bmad/PRODUCT_LAUNCH_PLAN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Product Launch Plan"
type: guide
tags: [product, launch, plan, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "PRODUCT LAUNCH PLAN"
related:
  - "./PRODUCT_ROADMAP.md"
status: superseded
superseded_by: product_launch_plan.md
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


<a id="product-roadmap-19f27fccc6"></a>

## Rating Module - Product Roadmap

Fonte `bmad/PRODUCT_ROADMAP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Product Roadmap"
type: guide
tags: [product, roadmap, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "PRODUCT ROADMAP"
related:
  - "./PRODUCT_STRATEGY.md"
status: superseded
superseded_by: product_roadmap.md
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


<a id="product-strategy-9cb432a64b"></a>

## Rating Module - Product Strategy

Fonte `bmad/PRODUCT_STRATEGY.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Product Strategy"
type: guide
tags: [product, strategy, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "PRODUCT STRATEGY"
related:
  - "./PROJECT-STRUCTURE.md"
status: superseded
superseded_by: product_strategy.md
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


<a id="project-structure-a85313b9d5"></a>

## Project Structure: Module Rating

Fonte `bmad/PROJECT-STRUCTURE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Project Structure: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
qmd: "project structure   module **rating** rating"
status: superseded
superseded_by: project-structure.md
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


<a id="qmd-setup-0fda75fe25"></a>

## QMD Setup: Module Rating

Fonte `bmad/QMD-SETUP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "QMD Setup: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
qmd: "qmd setup per module **rating** rating"
status: superseded
superseded_by: qmd-setup.md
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


<a id="readme-5ed3023f34"></a>

## BMAD Rating: Select altro / note

Fonte `bmad/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "README"
issues: []
discussions: []
title: "BMAD Rating: Select altro / note"
type: index
module: Rating
updated: 2026-09-16
status: draft
~~~

</details>

# BMAD: Rating Select «altro»

## Kit BMAD owner (canonico)

- [BMAD Planning](raccolta-storie-e-requisiti-parte-a.md#bmad-planning-355dbd317e)
- [BMAD Brainstorming](raccolta-storie-e-requisiti-parte-j.md#bmad-brainstorming-e796c49dcf)
- [Filament blueprint](../../bmad/filament-blueprint.md)
- [Project context](raccolta-storie-e-requisiti-parte-d.md#project-context-ea3f0ed968)
- [Decision log](raccolta-storie-e-requisiti-parte-b.md#decision-log-844831935a)

## Kit BMAD owner (canonico)

- [BMAD Planning](raccolta-storie-e-requisiti-parte-a.md#bmad-planning-355dbd317e)
- [BMAD Brainstorming](raccolta-storie-e-requisiti-parte-j.md#bmad-brainstorming-e796c49dcf)
- [Filament blueprint](../../bmad/filament-blueprint.md)
- [Project context](raccolta-storie-e-requisiti-parte-d.md#project-context-ea3f0ed968)
- [Decision log](raccolta-storie-e-requisiti-parte-b.md#decision-log-844831935a)

Pack documentazione per `HasRatingsTrait`: rating con figli → **Group(Select + Textarea)**, note obbligatoria solo su «altro».

## Contratto rapido (canon 2026-09-16)

1. Con figli: **Select + Textarea sempre visibili**, affiancati (2 colonne) in un `Fieldset`
   Filament (`Fieldset::setUp()` chiama già `columns(2)` di suo: vedi
   [layouts#fieldset-component](https://filamentphp.com/docs/5.x/schemas/layouts#fieldset-component);
   `columnSpan(2)` sul wrapper così nel form parent a 2 colonne il blocco le occupa entrambe).
   Select è `->required()` (no `nullable()`, tensione contraddittoria con required).
   Un tentativo intermedio con `Section` è stato scartato (niente `columns(2)` di default,
   pensata per aree più grandi/collassabili, non per una coppia di campi sempre accoppiati).
2. Select → `pivot.value`; Textarea → `pivot.note` (`ratingFieldName(..., 'note')`).
3. Textarea **required** solo se è selezionata l'opzione «altro»; **mai** nascosta (un
   tentativo di nasconderla finché non si sceglie «altro» è stato scartato su richiesta
   esplicita dell'utente: deve vedersi sempre).
4. «Altro» in coda alle options: chiave **`'other'`** (`OTHER_OPTION_KEY`). Placeholder Select → stato **`null`**. Label = `trans('rating::fields.altro')`.
   La vecchia sentinella `''` collassava a `null` via `blank('')` in `select.js`
   (vendor `OptionStateCast.php:17,62` → `if ($this->isNullable && blank($state)) { return null; }`),
   quindi `selectIsOther()` non scattava mai a runtime e la Textarea non diventava mai obbligatoria.
   `'other'` è stringa non vuota → non passa `blank()` → resta distinguibile per tutto il ciclo JS→Livewire→PHP.
   Fix 2026-09-16.
5. Gate: `selectIsOther($value)` → `$value === 'other'` (=== `OTHER_OPTION_KEY`). **Mai** `blank()`.
   Textarea: `$get($select)` sul **Component** Select (non path `isAbsolute`: toglie `data.`).
6. Select con figli: validazione **`Rule::in(chiavi options)`**, **non** `RuleEnum` numeric
   (altrimenti `'other'` fallisce prima che la note sia required: story **5.152** / **5.156**).
7. Identificatori codice **inglese**; host decora con `->label($label)` sul `Fieldset` (stesso
   pattern di `->label()` sui `Field` singoli: `Fieldset` usa lo stesso trait `HasLabel`).
8. **Pass-through pivot generico nel trait** (2026-09-16, story 5.147): `hydrateRatingsFormData()`/
   `syncRatingsFormData()`: fill/save di `value`+`note` per qualunque host, incluso il remap
   dell'opzione «altro» e la normalizzazione `''`/`null` → `null` (mai `0`). Prima duplicato
   (parziale, con bug) in `CompilaIndennitaResponsabilita.php`.

## Navigazione

| Artefatto | Path |
|-----------|------|
| Architecture (SSoT contratto) | [architecture/rating-select-altro-note.md](raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-note-bbde84c7e6) |
| **Spec codice proposto** | [architecture/rating-select-altro-implementation-spec.md](raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-implementation-spec-5700e893c2) |
| Epic | [epics/rating-select-altro.md](raccolta-storie-e-requisiti-parte-c.md#rating-select-altro-1745dd8e3d) |
| Brainstorming | [brainstorming/rating-select-altro-note-obbligatoria.md](raccolta-storie-e-requisiti-parte-a.md#rating-select-altro-note-obbligatoria-8ce4cc423c) |
| Story 5.99 | [stories/5.99-select-altro-note-obbligatoria.story.md](stories/0045-select-altro-note-obbligatoria.story.md) |
| Story 5.141 D-8 filtro | [stories/5.141-has-rating-values-filter-note.story.md](stories/0005-has-rating-values-filter-note.story.md) |
| Story 5.142 review gate | [stories/5.142-review-gate-select-altro-impl.story.md](stories/0006-review-gate-select-altro-impl.story.md) |
| Story 5.143 lang altro | [stories/5.143-lang-fields-altro.story.md](stories/0007-lang-fields-altro.story.md) |
| Story 5.144 rename EN | [stories/5.144-rename-select-is-other.story.md](stories/0008-rename-select-is-other.story.md) |
| Story 5.146 Section/Fieldset UI | [stories/5.146-select-textarea-section-ui.story.md](stories/0011-select-textarea-section-ui.story.md) |
| **Story 5.147 pivot fill/save nel trait** | [stories/5.147-hydrate-sync-ratings-form-data.story.md](stories/0012-hydrate-sync-ratings-form-data.story.md) |
| Story 5.148 Fieldset UI | [stories/5.148-fieldset-always-visible-two-columns.story.md](stories/0013-fieldset-always-visible-two-columns.story.md) |
| Story 5.149 confine Compila↔trait | [stories/5.149-compila-vs-trait-reusable-boundary.story.md](stories/0014-compila-vs-trait-reusable-boundary.story.md) |
| Story 5.151 validation UI | [stories/5.151-human-validation-attribute.story.md](stories/0015-human-validation-attribute.story.md) |
| Design SSoT | [../stories/rating-altro-option-conditional-textarea-design.story.md](../stories/0063-rating-altro-option-conditional-textarea-design.story.md) |
| Smoke IR | ../../../IndennitaResponsabilita/docs/bmad/stories/5.140-compila-altro-note-smoke.story.md _(riferimento non presente nel repository, verificato 2026-10-14)_ |

## GitHub

| | |
|--|--|
| Design | https://github.com/laraxot/module_rating_fila5/issues/57 |
| Impl | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Discussion | https://github.com/laraxot/module_rating_fila5/discussions/59 |
| D-8 filtro | https://github.com/laraxot/module_rating_fila5/issues/60 |
| Review gate impl | https://github.com/laraxot/module_rating_fila5/issues/61 |
| Lang fields.altro | https://github.com/laraxot/module_rating_fila5/issues/62 |
| Rename EN identifiers | https://github.com/laraxot/module_rating_fila5/issues/63 |
| Section/Fieldset UI Select+note | https://github.com/laraxot/module_rating_fila5/issues/64 |
| **Refactor pivot fill/save → trait** | https://github.com/laraxot/module_rating_fila5/issues/65 |
| Confine Compila↔trait (5.149) | https://github.com/laraxot/module_rating_fila5/issues/67 |
| IR Compila (pass-through pivot) | https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36 |
| IR Compila review (host+label EN) | https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/37 |

## Stub superseded / anti-drift

| File | Nota |
|------|------|
| brainstorming/rating-other-option-note-required.md _(riferimento non presente nel repository, verificato 2026-10-14)_ | Pointer EN obsoleto |
| [stories/5.99-select-altro-textarea-obbligatoria.story.md](stories/0046-select-altro-textarea-obbligatoria.story.md) | Bozza intermedia → pointer |
| [../stories/5.99-rating-select-altro-textarea-obbligatoria.story.md](../stories/0052-rating-select-altro-textarea-obbligatoria.story.md) | Bozza `ALTRO_KEY='altro'` → pointer |
| ../../../../docs/stories/5.109-… _(riferimento non presente nel repository, verificato 2026-10-14)_ | is_altro/migration → superseded |
| [stories/5.145-refactor-host-rating-to-trait.story.md](stories/0009-refactor-host-rating-to-trait.story.md) | Bozza pivot fill/save (nomi diversi) → pointer a 5.147. **Numero 5.145 riusato** da due story diverse nello stesso giro (questa e Section UI, ora 5.146): se citi "5.145" verifica su disco quale intendi |
| `docs/*.md` con `<<<<<<<` (≈33 file fuori bmad) | Debito merge: non SSoT; vedi ../index.md |

**Regola swarm:** se un agente rivendica «utente ha confermato `'altro'` stringa», verificare
`docs/prompts/01.md` (*chiave "" o null*) e i commenti **più recenti** su #57/#58 prima di
riscrivere il pack. Canone: `'other'` + placeholder `null` + `selectIsOther`.


<a id="redundancy-analysis-3a93c27a25"></a>

## REDUNDANCY ANALYSIS

Fonte `bmad/REDUNDANCY_ANALYSIS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md
title: "REDUNDANCY ANALYSIS"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "redundancy analysis rating"
status: superseded
superseded_by: ../redundancy-analysis.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md


<a id="sprint-planning-b5d930d307"></a>

## Rating Module - Sprint Planning

Fonte `bmad/SPRINT_PLANNING.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Sprint Planning"
type: guide
tags: [sprint, planning, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "SPRINT PLANNING"
related:
  - "./USER_RESEARCH.md"
status: superseded
superseded_by: sprint_planning.md
~~~

</details>

# Rating Module - Sprint Planning

**Module:** Rating
**Sprint:** Sprint 1 (March 12-25, 2026)
**Version:** 1.0.0

---

## Sprint Goal

Implement core rating and review system with moderation capabilities.

**Success Criteria:**
- ✅ Star rating system working
- ✅ Review submission functional
- ✅ Moderation queue built
- ✅ Rating display implemented
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| RATING-101 | Star rating system | 5 |
| RATING-102 | Review submission | 5 |
| RATING-103 | Moderation queue | 5 |
| RATING-104 | Rating display | 3 |
| RATING-105 | Rating aggregation | 3 |
| RATING-106 | Rating tests | 5 |

---

## Capacity Planning

| Role | Availability |
|------|--------------|
| Backend | 100% |
| Frontend | 50% |
| QA | 50% |

**Capacity:** 26 story points

---

## Definition of Done

- Acceptance criteria met
- Code reviewed
- Tests passing
- Documentation updated

---

## Risks

| Risk | Mitigation |
|------|------------|
| **Spam reviews** | Moderation, rate limiting |
| **Low participation** | Optimize UX, timing |

---

*Last Updated: March 12, 2026*


<a id="troubleshooting-111e2f900b"></a>

## Troubleshooting – Rating

Fonte `bmad/TROUBLESHOOTING.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Troubleshooting – Rating"
type: guide
tags: [troubleshooting, debugging, rating]
created: 2026-07-28
updated: 2026-07-28
qmd: "rating troubleshooting"
related:
  - "./patterns.md"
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
- [BEST_PRACTICES.md](raccolta-storie-e-requisiti.md#best-practices-49f27d871c): DRY rule definitions
- [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac): Rating model casts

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
- [PATTERNS.md: Score Aggregation](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)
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
- [PATTERNS.md: Polymorphic Rating](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)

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
- [PATTERNS.md: Score Aggregation](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)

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
- [PATTERNS.md: Audit Trail](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)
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
- [PATTERNS.md: Audit Trail](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)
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
- [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac): Policy setup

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
- [PATTERNS.md: Audit Trail](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)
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
- [PATTERNS.md: Category Management](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)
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

- **Architecture issues** → [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac)
- **Design patterns** → [PATTERNS.md](raccolta-storie-e-requisiti-parte-d.md#patterns-dd7bfcaab5)
- **Code style** → [BEST_PRACTICES.md](raccolta-storie-e-requisiti.md#best-practices-49f27d871c)
- **Wiki concepts** → [wiki/](./wiki/)
- **PHPStan errors** → Prefix with `phpstan` in QMD: `qmd search "phpstan rating"`

**Last resort:** Check [INDEX_GENERATED.md](raccolta-funzionalita.md#index-generated-77eb5e079a) for all 151 documentation files.


<a id="user-research-1385e3ad1a"></a>

## Rating Module - User Research

Fonte `bmad/USER_RESEARCH.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - User Research"
type: guide
tags: [user, research, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "USER RESEARCH"
related:
  - "./agent-confidence-discipline.md"
status: superseded
superseded_by: user_research.md
~~~

</details>

# Rating Module - User Research

**Module:** Rating
**Version:** 1.0.0
**Last Updated:** March 12, 2026
**Owner:** Product Team

---

## Research Goals

1. Understand rating behavior
2. Identify trust factors
3. Validate review UX
4. Determine incentive effectiveness

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What motivates users to rate? | P0 |
| RQ2 | What makes reviews trustworthy? | P0 |
| RQ3 | How should rating UX work? | P1 |
| RQ4 | What incentives work? | P1 |

---

## Methodology

- **Surveys:** 300+ users on rating habits
- **Interviews:** 15 reviewers/non-reviewers
- **Usability Testing:** Rating flow testing
- **A/B Testing:** Incentive variations

---

## Participant Profiles

### Active Reviewer
- **Characteristics:** Leaves reviews regularly
- **Motivation:** Help others, share experience
- **Needs:** Easy process, recognition

### Occasional Reviewer
- **Characteristics:** Reviews for extreme experiences
- **Motivation:** Warn or praise
- **Needs:** Quick process

### Non-Reviewer
- **Characteristics:** Never leaves reviews
- **Barriers:** Time, complexity, no incentive
- **Needs:** Simplicity, motivation

---

## Key Findings

### Finding 1: Simplicity Drives Participation
Easy rating process increases reviews.

### Finding 2: Trust Signals Important
Verified badges increase review credibility.

### Finding 3: Timing Matters
Requesting reviews at right moment increases rate.

### Finding 4: Recognition Valued
Reviewers appreciate acknowledgment.

---

## Recommendations

### Immediate
- Simplify rating flow
- Add verification badges
- Optimize request timing

### Long-Term
- Build reviewer recognition program
- Create helpful voting system
- Develop review highlights

---

*Last Updated: March 12, 2026*


<a id="agent-confidence-discipline-376e6c84d5"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `bmad/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/<nome repository>/issues/152"
qmd: "disciplina agenti per massimizzare la confidenza rating"
status: superseded
superseded_by: ../agent-confidence-discipline.md
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-9f93f9596f"></a>

## Massima confidenza agente

Fonte `bmad/agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../../docs/wiki/rules/agent-confidence-protocol.md"
qmd: "massima confidenza agente rating"
status: superseded
superseded_by: ../wiki/agent-confidence-protocol.md
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-5f7d4837fa"></a>

## agent edit discipline

Fonte `bmad/agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: agent-edit-discipline
canonical: ../../../Themes/docs/shared-components/agent-edit-discipline-Modules.md
title: "agent edit discipline"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "agent edit discipline rating"
status: superseded
superseded_by: ../agent-edit-discipline.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/agent-edit-discipline-Modules.md


<a id="api-integration-f47d602b0d"></a>

## api integration

Fonte `bmad/api-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: api-integration
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
title: "api integration"
type: note
status: stub
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "api integration rating"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="form-field-label-and-xls-path-home-ea7a1565b7"></a>

## formFieldLabel / ratingXlsValuePath / RatingData::getXlsFields: verdetto

Fonte `bmad/architecture/form-field-label-and-xls-path-home.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "formFieldLabel / ratingXlsValuePath / RatingData::getXlsFields: verdetto"
type: architecture
module: Rating
status: accepted
created: 2026-09-23
updated: 2026-09-23
qmd: "formFieldLabel ratingXlsValuePath RatingData getXlsFields trait BaseRating debate swarm"
related:
  - ./rating-xls-fields-reusable.md
  - ../stories/5.228-form-field-label-and-rating-xls-value-path-location.md
  - ../stories/rating-data-export-methods.story.md
  - ../stories/18.60-rating-xls-fields-catalog.story.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md
  - ../../../../IndennitaResponsabilita/docs/prompts/04.md
~~~

</details>

> **AMENDED 2026-09-23**: il verdetto sotto (~78%, "restano nel trait") è stato
> **ribaltato** da correzione esplicita dell'utente in `04.md` righe 66-79:
> chiamare `TraitName::staticMethod()` va evitato "come la peste" a prescindere dal
> dominio del metodo: i due helper sono spostati in `RatingData` con type hint
> `RatingContract` (non `BaseRating`). Vedi
> [story 5.232](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md)
> per il verdetto finale e la contro-analisi dei punti 1-3 sotto. Documento
> mantenuto come storico del dibattito, non più normativo.

# Verdetto: dove vivono label, path e catalogo XLS (storico, vedi nota sopra)

Prompt utente (`04.md` 35–64): spostare `formFieldLabel` + `ratingXlsValuePath`
in `RatingData`; Resource con `...RatingData::getXlsFields($where)`.

## Premessa: mettere tutto in discussione

| Claim | Verifica |
|-------|----------|
| «RatingData è il posto naturale» | Debole: file già **due** concetti (blocco UI + migration); docblock lo ammette |
| «Il trait è solo relazioni» | Falso oggi: path, label, form schema, sync, export: god-object |
| «Spostare i 2 helper risolve il god-object» | Parziale: 2 metodi su ~700 righe; non tocca la radice |
| «User API `RatingData::getXlsFields`» | Valida come **facade catalogo**; invalida se include colonne host IR |
| «getClassName torna alias» (5.228) | **Falso**: torna FQCN `Modules\<Mod>\Models\Rating` |

## Debate (agent paralleli + story 5.179)

| Sede | formFieldLabel | ratingXlsValuePath | Catalogo colonne rating |
|------|----------------|--------------------|-------------------------|
| RatingData (raw move) | **22%** | **15%** | **35%** se solo rating+`$ratingClass` |
| HasRatingsTrait | **55%** | **75%** | **62%** (già 18.60) |
| BaseRating accessor | **70%** (futuro) | 20% | 25% |
| Support/Export helper | 45% | 50% | 48% |
| Action Spatie | 30% | 25% | 48% |

### Perché NON spostare i 2 helper in RatingData

1. **`formFieldLabel`**: presentazione entità *e* form Filament (validationAttribute,
   DecoratesRatingFormFields). Non è “dato export”. Miglior futuro: accessor
   `BaseRating` (`form_field_label`), non DTO Spatie.
2. **`ratingXlsValuePath`**: codifica `ratings_by_id.*`, layout **host** (hydration
   trait). Un DTO entità che conosce la shape array dell’host = leak inverso.
3. Spostare i dipendenti di `ratingXlsFields` (trait) in Data → dipendenza
   trait↔Data o duplicazione.
4. Story `rating-data-export-methods` che sposta i 2 helper → **superseded**.

### Cosa fare di `RatingData::getXlsFields` (già nel worktree, difettoso)

Diffetti rilevati (5.179 §9):

1. Query su `Modules\Rating\Models\Rating` senza FQCN modulo → tabella/connection sbagliata per IR
2. **Leak**: colonne host IR (`matr`, `stabi_txt`, …) dentro modulo Rating
3. Duplicato quasi identico `getXlsExportFields`
4. Nome collide col Resource (tollerabile se FQCN diverso; semantica deve essere chiara)

### Decisione accettata (allinea preferenza UX utente + confini)

```php
// Resource IR: API preferita utente
$where = ['anno' => $anno, 'type' => $type];
return [
    ...$fields,                          // SOLO colonne host (Resource)
    ...RatingData::getXlsFields($where, Rating::class), // SOLO catalogo rating
];
```

`RatingData::getXlsFields` = **facade sottile** → delega a
`HasRatingsTrait::ratingXlsFields($where, $ratingClass)`.

- Nessun campo host nel Data.
- `$ratingClass` obbligatorio in pratica (default `Rating::getClassName()` fragile da static).
- `formFieldLabel` / `ratingXlsValuePath` **restano nel trait** (finché non si fa
  accessor BaseRating in story dedicata).
- Rimuovere `getXlsExportFields` duplicato.

Confidenza decisione complessiva: **~78%**.

## Fuori scope

- Split `RatingBlockData` / `RatingData` entity
- Accessor `form_field_label` su BaseRating (story futura, ~70% come sede label)


<a id="module-boundary-b02a929320"></a>

## Rating: architettura BMAD

Fonte `bmad/architecture/module-boundary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: architettura BMAD"
type: architecture
status: active
module: Rating
created: 2026-09-28
updated: 2026-09-28
qmd: "Rating architettura confini componenti PHP Laravel Filament"
tags: [docs, rating, bmad]
~~~

</details>

# Rating: architettura

## Scopo osservato

Valutazioni e criteri di rating. Scheda derivata da `module.json`, struttura `app/` e conteggi del repository; non sostituisce decisioni architetturali non ancora approvate.

## Inventario verificato

- PHP in `app/`: 71 file.
- Test PHP in `tests/`: 39 file.
- Aree applicative: `Enums`, `Http`, `Filament`, `Contracts`, `Models`, `Console`, `Actions`, `Providers`, `Aggregates`, `View`, `DataObjects`, `Datas`.
- Persistenza: `database/factories`, `database/migrations`, `database/seeders` presenti.

## Confini

Il modulo espone risorse, azioni e contratti verso i consumatori; la logica di dominio deve restare nelle Action e nei modelli del modulo. Le dipendenze verso Xot, User, Tenant e UI vanno verificate tramite namespace/import reali prima di ogni estensione.

## Decisioni da confermare

1. API pubblica e invarianti.
2. Flussi che richiedono transazioni, autorizzazione e audit.
3. Copertura Pest rappresentativa.
4. Integrazioni esterne obbligatorie od opzionali.

## Gate

PHPStan level max con `laravel/phpstan.neon` immutabile, Pint, Pest nello scope e verifica dei marker di merge. Ogni modifica deve avere lock e story BMAD.


<a id="rating-data-export-methods-80edc3cb12"></a>

## rating data export methods

Fonte `bmad/architecture/rating-data-export-methods.md`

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

# Architecture: spostamento formFieldLabel e ratingXlsValuePath in RatingData

## Scopo
Spostare i metodi statici `formFieldLabel` e `ratingXlsValuePath` da `HasRatingsTrait.php` a `RatingData.php`, perché sono utility di rating e non di relazioni.

## Design
`RatingData` diventa il punto unico per:
- Utility di rating: `formFieldLabel(BaseRating $rating): string`
- Utility di export rating: `ratingXlsValuePath(BaseRating $rating): string`
- Catalogo colonne export XLS/XLSX dai criteri rating (`getXlsFields`, `criteriaToXlsFields`)

## Flusso
1. `HasRatingsTrait` mantiene le relazioni (`ratings()`, `ratingMorphs()`, `myRatings()`, ecc.) ma perde `formFieldLabel` e `ratingXlsValuePath`.
2. `RatingData` guadagna i due metodi e li usa internamente (in `getXlsFields`, `criteriaToXlsFields`).
3. Tutti i callers chiamano `RatingData::formFieldLabel($rating)` e `RatingData::ratingXlsValuePath($rating)`.
4. Il resource `IndennitaResponsabilita` chiama `RatingData::getXlsFields($where)` e ottiene solo i campi rating (non i campi base dell'host).

## Dipendenze
- `BaseRating`
- `RatingData`
- `HasRatingsTrait` (per le relazioni, ma non più per queste utility)
- Nessun altro modulo

## Sicurezza
- Nessuna query SQL dinamica: si usa `withExtraAttributes` che è già parametrizzato e sicuro.
- I dati in input (`$data`) sono attenduti provenire da form validati (dal resource Filament).
- Le etichette vengono tradotte tramite Laravel Lang (safe).

## Testing
- Aggiornare i test esistenti (`HasRatingsTraitFormFieldLabelTest`) per chiamare `RatingData::formFieldLabel`.
- Verificare PHPStan su `Rating` e `IndennitaResponsabilita`.
- Verificare Pest su moduli toccati.

## Note
- Il refactoring è stato richiesto esplicitamente dall'utente.
- `RatingData` è già il DTO di rating; spostare qui le utility migliora la coesione del dominio rating.
- Non serve mantenere alias nel trait per evitare confusione e duplicazione.


<a id="rating-export-fields-reusable-5fa489eb28"></a>

## rating export fields reusable

Fonte `bmad/architecture/rating-export-fields-reusable.md`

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

# Architecture: metodo riutilizzabile per getXlsFields dei rating

## Scopo
Fornire un metodo riutilizzabile per generare l logica di preparazione dei campi per l'esportazione XLS/XLSX dei rating collegati a un modello host tramite `extra_attributes`.

## Contesto
Attualmente, la logica per costruire l'array di campi da esportare (vedi `IndennitaResponsabilitaResource::getXlsFields()`) è duplicata o molto simile in altri resource host che hanno bisogno di esportare rating (es. Ptv, Performance, Progressioni). Questa logica include:
- Recupero di parametri (anno, type) dai dati del form
- Risoluzione del modello host e del relativo alias tipo
- Query sui rating con filtri su `extra_attributes`
- Filtraggio dei soli criteri (rating senza figli)
- Eager load delle relazioni necessarie (`children`)
- Costruzione delle colonne di export:
  - Colonna valore: `ratings_by_id.{id}.xls_export_value` (txt del figlio se Select, altrimenti pivot.value)
  - Colonna nota (se applicabile): `ratings_by_id.{id}.pivot.note`
  - Etichette leggibili tramite `HasRatingsTrait::formFieldLabel()`

## Progettazione
### Opzione 1: Metodo in RatingData.php (preferita dall'utente)
```php
namespace Modules\Rating\Datas;

use Illuminate\Support\Arr;
use Modules\Rating\Models\Rating;
use Modules\Rating\Traits\HasRatingsTrait;
use Illuminate\Support\Facades\Lang;

class RatingData extends Data
{
    // ... proprietà esistenti ...

    /**
     * Genera l'array di campi per l'esportazione XLS/XLSX dei rating collegati a un host.
     *
     * @param  array<string, mixed>  $data  Dati del form (deve contenere 'anno' e 'type' o equivalente)
     * @param  class-string<\Modules\Rating\Models\BaseRating>  $ratingClass  Classe rating da usare (default: Rating::getClassName())
     * @return array<int|string, string>  Mappatura path -> label per l'export
     */
    public static function getRatingXlsFields(array $data, ?string $ratingClass = null): array
    {
        $ratingClass ??= Rating::getClassName();

        $anno = Arr::get($data, 'anno/valutatore.anno', null) ?? Arr::get($data, 'anno_valutatore.anno', null);
        if ($anno === null) {
            // Senza anno, restituire solo i campi base (gestito dal chiamante)
            return [];
        }

        // Nella maggior parte dei casi, il tipo è risolto dal modello host
        // Se necessario, può essere passato come parametro aggiuntivo o estratto da $data
        $type = Arr::get($data, 'type') ?? Arr::get($data, 'tipo'); // esempio, da adattare

        // Se il tipo non è fornito, assumiamo che il chiamante lo risolva esternamente
        // e lo passi tramite un parametro aggiuntivo (vedi sotto)
        // Per ora, manteniamo la logica originale: il tipo deve essere disponibile
        if ($type === null) {
            throw new \InvalidArgumentException('Tipo mancante per filtrare i rating');
        }

        $ratings = Rating::withExtraAttributes([
            'anno' => $anno,
            'type' => $type,
        ])->ordered()->get()
            ->reject(fn (Rating $r) => $r->parent_id !== null)
            ->each(fn (Rating $r) => $r->loadMissing('children'));

        $fields = [];

        foreach ($ratings as $rating) {
            $label = HasRatingsTrait::formFieldLabel($rating);
            if ($label === '') {
                $label = 'Rating '.$rating->id;
            }

            $fields[HasRatingsTrait::ratingXlsValuePath($rating)] = $label;

            if ($rating->children->isNotEmpty()) {
                $fields[HasRatingsTrait::ratingValuePath($rating, 'note')] = Lang::get(
                    'rating::fields.note_for',
                    ['label' => $label]
                );
            }
        }

        return $fields;
    }
}
```

### Opzione 2: Nuova classe servizio (consigliato)
```php
namespace Modules\Rating\Services;

use Illuminate\Support\Arr;
use Modules\Rating\Models\Rating;
use Modules\Rating\Traits\HasRatingsTrait;
use Illuminate\Support\Facades\Lang;

class RatingExportService
{
    /**
     * Genera l'array di campi per l'esportazione XLS/XLSX dei rating collegati a un host.
     *
     * @param  array<string, mixed>  $data  Dati del form (deve contenere 'anno' e 'type')
     * @param  class-string<\Modules\Rating\Models\BaseRating>  $hostModelClass  Classe del modello host (per risolvere l'alias tipo)
     * @param  class-string<\Modules\Rating\Models\BaseRating>  $ratingClass  Classe rating da usare (default: Rating::getClassName())
     * @return array<int|string, string>  Mappatura path -> label per l'export
     */
    public static function getXlsFieldsForHost(
        array $data,
        string $hostModelClass,
        ?string $ratingClass = null
    ): array {
        $ratingClass ??= Rating::getClassName();

        $anno = Arr::get($data, 'anno/valutatore.anno', null) ?? Arr::get($data, 'anno_valutatore.anno', null);
        if ($anno === null) {
            return []; // nessun rating da esportare
        }

        // Risolviamo l'alias tipo dal modello host (es. SchedaDip -> 'dip')
        $type = (new $hostModelClass)->classToAlias($hostModelClass);

        $ratings = Rating::withExtraAttributes([
            'anno' => $anno,
            'type' => $type,
        ])->ordered()->get()
            ->reject(fn (Rating $r) => $r->parent_id !== null)
            ->each(fn (Rating $r) => $r->loadMissing('children'));

        $fields = [];

        foreach ($ratings as $rating) {
            $label = HasRatingsTrait::formFieldLabel($rating);
            if ($label === '') {
                $label = 'Rating '.$rating->id;
            }

            $fields[HasRatingsTrait::ratingXlsValuePath($rating)] = $label;

            if ($rating->children->isNotEmpty()) {
                $fields[HasRatingsTrait::ratingValuePath($rating, 'note')] = Lang::get(
                    'rating::fields.note_for',
                    ['label' => $label]
                );
            }
        }

        return $fields;
    }
}
```

### Opzione 3: Metodo statico su HasRatingsTrait (alternativa)
```php
namespace Modules\Rating\Traits;

use Illuminate\Support\Arr;
use Modules\Rating\Models\Rating;
use Illuminate\Support\Facades\Lang;

trait HasRatingsTrait
{
    // ... metodi esistenti ...

    /**
     * Genera l'array di campi per l'esportazione XLS/XLSX dei rating collegati a un host.
     *
     * @param  array<string, mixed>  $data  Dati del form (deve contenere 'anno' e 'type')
     * @param  class-string  $hostModelClass  Classe del modello host (es. IndennitaResponsabilita::class)
     * @return array<int|string, string>  Mappatura path -> label per l'export
     */
    public static function getRatingXlsFields(array $data, string $hostModelClass): array
    {
        $anno = Arr::get($data, 'anno/valutatore.anno', null) ?? Arr::get($data, 'anno_valutatore.anno', null);
        if ($anno === null) {
            return [];
        }

        // In contesto di trait usato sul modello host, $this è l'istanza del host
        // Ma essendo statico, passiamo la classe esplicitamente
        $type = (new $hostModelClass)->classToAlias($hostModelClass);

        $ratings = Rating::withExtraAttributes([
            'anno' => $anno,
            'type' => $type,
        ])->ordered()->get()
            ->reject(fn (Rating $r) => $r->parent_id !== null)
            ->each(fn (Rating $r) => $r->loadMissing('children'));

        $fields = [];

        foreach ($ratings as $rating) {
            $label = self::formFieldLabel($rating);
            if ($label === '') {
                $label = 'Rating '.$rating->id;
            }

            $fields[self::ratingXlsValuePath($rating)] = $label;

            if ($rating->children->isNotEmpty()) {
                $fields[self::ratingValuePath($rating, 'note')] = Lang::get(
                    'rating::fields.note_for',
                    ['label' => $label]
                );
            }
        }

        return $fields;
    }
}
```

## Flussi di dati
1. Resource host (es. IndennitaResponsabilitaResource) chiama il metodo riutilizzabile
2. Passa i dati del form (`$data`) e, a seconda dell'opzione:
   - Opzione 1: nessun altro parametro (tipo risolto internamente se possibile)
   - Opzione 2: classe host e classe rating (opzionale)
   - Opzione 3: classe host
3. Il metodo restituisce un array `['ratings_by_id.{id}.xls_export_value' => 'Etichetta', ...]`
4. Il resource host lo restituisce da `getXlsFields()` così com'è

## Dipendenze
- `Modules\Rating\Models\Rating` (con `withExtraAttributes` scope)
- `Modules\Rating\Traits\HasRatingsTrait` (helper: `formFieldLabel`, `ratingXlsValuePath`, `ratingValuePath`)
- `Illuminate\Support\Arr` (per accesso sicuro ai dati)
- `Illuminate\Support\Facades\Lang` (per traduzione delle etichette nota)

## Sicurezza
- Nessuna query SQL dinamica: si usa `withExtraAttributes` che è già parametrizzato e sicuro
- I dati in input (`$data`) sono attenduti provenire da form validati (dal resource Filament)
- Le etichette vengono tradotte tramite Laravel Lang (safe)

## Testing
- Unit test sul metodo (opzione servizio o trait) con mock dei dati e dei rating
- Test di integrazione su almeno un resource host (IndennitaResponsabilita)
- Verificare che l'array restituito sia compatibile con `CollectionExport::map`

## Nota sull'opzione scelta dall'utente
L'utente ha espresso preferenza per `laravel/Modules/Rating/app/Datas/RatingData.php`. Se si sceglie questa opzione:
- Il metodo sarà statico e pubblico in `RatingData`
- Si manterrà la stessa firma e logica dell'opzione 1 sopra
- Si dovrà valutare l'impatto sulla coesione della classe (DTO UI + logica di export)
- Si consiglia di aggiungere un commento chiarificatore sul doppio ruolo della classe
