---
title: "Rating · Funzionalita"
type: reference
qmd: "Rating Funzionalita indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Funzionalita

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Bad Practices – Rating](#bad-practices-7a6dce58a4) · `BAD_PRACTICES.md`
- [Best Practices – Rating](#best-practices-9232664899) · `BEST_PRACTICES.md`
- [Changelog](#changelog-06572a96a5) · `CHANGELOG.md`
- [False Friends – Rating](#false-friends-7dccbedf9e) · `FALSE_FRIENDS.md`
- [FRAMEWORKS](#frameworks-fe556a11c3) · `FRAMEWORKS.md`
- [Rating Module — Documentation Index](#index-869681e91b) · `INDEX.md`
- [INDEX GENERATED](#index-generated-77eb5e079a) · `INDEX_GENERATED.md`
- [License](#license-4673a3aba0) · `LICENSE.md`
- [METODI DUPLICATI ANALISI](#metodi-duplicati-analisi-fe6bcfcc00) · `METODI_DUPLICATI_ANALISI.md`
- [Rating Module - Product Launch Plan](#product-launch-plan-6cdedae209) · `PRODUCT_LAUNCH_PLAN.md`
- [Rating Module - Product Strategy](#product-strategy-a97632f58f) · `PRODUCT_STRATEGY.md`
- [Project Structure: Module Rating](#project-structure-0bdeee35a5) · `PROJECT-STRUCTURE.md`
- [REDUNDANCY ANALYSIS](#redundancy-analysis-2c2f4dd79f) · `REDUNDANCY_ANALYSIS.md`
- [Rating Module - User Research](#user-research-dd82419ae9) · `USER_RESEARCH.md`
- [api integration](#api-integration-65a7e64e8a) · `api-integration.md`
- [License](#license-c4e9aeeea7) · `archived/license.md`
- [Bad Practices – Rating](#bad-practices-b8ffcaf670) · `bad-practices.md`
- [bad practices](#bad-practices-27c96becd0) · `bad_practices.md`
- [best practices](#best-practices-10fe161b5a) · `best_practices.md`
- [binary assets](#binary-assets-b297a01945) · `binary-assets.md`
- [Case Sensitivity Rules - Rating Module](#case-sensitivity-rules-c94f3d8346) · `case-sensitivity-rules.md`
- [Changelog (pointer)](#changelog-3bd14d0781) · `changelog.md`
- [children relationmanager parent id hidden](#children-relationmanager-parent-id-hidden-5799493a46) · `chat/children-relationmanager-parent-id-hidden.md`
- [Claim: Gestione parent_id e figli rating (18.37)](#claim-18-37-rating-parent-edit-6eb1d086e0) · `chat/claim-18.37-rating-parent-edit.md`
- [Claim: Aggiunta colonna path per adjacency list (18.38)](#claim-18-38-rating-path-column-2984f150d9) · `chat/claim-18.38-rating-path-column.md`
- [Claim: Workflows Rating Module Completo (18.47)](#claim-18-47-workflows-complete-3207361d0a) · `chat/claim-18.47-workflows-complete.md`
- [Rating: cosa manca per completare](#completion-status-0650aa3402) · `completion-status.md`
- [core functionality](#core-functionality-8818d7d702) · `core-functionality.md`
- [Cosa migliorare: modulo Rating](#cosa-migliorare-ba0501b14d) · `cosa-migliorare.md`
- [Cyclomatic Complexity Report - Module: Rating](#cyclomatic-complexity-report-021c74e22e) · `cyclomatic-complexity-report.md`
- [DataObjects/RatingData archiviata — duplicato morto, usare Datas](#dataobjects-archived-duplicate-ace2804534) · `dataobjects-archived-duplicate.md`
- [Alias/superseded rimossi](#aliases-removed-0e2821cd70) · `digests/aliases-removed.md`
- [Digest archived](#archive-archived-281745ba60) · `digests/archive-archived.md`
- [Digest raw](#archive-raw-bb1010fc52) · `digests/archive-raw.md`
- [Digest root-md-files](#archive-root-md-files-0f89cbf4ec) · `digests/archive-root-md-files.md`
- [Documenti condensati](#documenti-condensati-a67bf47cb7) · `digests/documenti-condensati.md`
- [Dove vive un contratto: app/Models/Contracts/ o app/Contracts/](#dove-vive-un-contratto-a3d426c50a) · `dove-vive-un-contratto.md`
- [🐄 DRY & KISS Analysis - Rating](#dry-kiss-analysis-91afb28b93) · `dry-kiss-analysis.md`
- [Analisi Metodi Duplicati - Modulo Rating](#duplicate-methods-analysis-2ce5b65c3c) · `duplicate-methods-analysis.md`
- [Report: Metodi con nome duplicato nei moduli e nei temi](#duplicate-methods-report-d6ff6cdb6d) · `duplicate-methods-report.md`
- [Metodi duplicati: Rating](#duplicate-methods-dbc530d328) · `duplicate-methods.md`
- [duplicate methods](#duplicate-methods-c6d1b33d8d) · `duplicate_methods.md`
- [duplicate methods report](#duplicate-methods-report-df117a1fe3) · `duplicate_methods_report.md`
- [False Friends – Rating](#false-friends-bfb64b79cb) · `false-friends.md`
- [false friends](#false-friends-285bd43613) · `false_friends.md`
- [Rating Module - FAQ](#faq-08c93eef77) · `faq.md`
- [file naming rules](#file-naming-rules-775b95674a) · `file-naming-rules.md`
- [fixtures purpose](#fixtures-purpose-7566e637c8) · `fixtures-purpose.md`
- [Graphify Knowledge Graph](#readme-4b95088208) · `graphify/README.md`
- [graphify map](#graphify-map-d289042752) · `graphify-map.md`

<a id="bad-practices-7a6dce58a4"></a>

## Bad Practices – Rating

Fonte `BAD_PRACTICES.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Bad Practices – Rating"
type: guide
tags: [bad, practices, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "BAD PRACTICES"
related:
  - "./BEST_PRACTICES.md"
status: superseded
superseded_by: bad-practices.md
~~~

</details>

# Bad Practices – Rating

## ❌ Calcolare la media in query N+1
Usa `withAvg()` Eloquent per aggregazioni efficienti.

## ❌ Usare float per star_rating
Genera problemi di UI e formattazione; usa interi 1-5.

## ❌ Consentire rating duplicati senza validazione
Implementa `unique:ratings,user_id,rateable_id`.


<a id="best-practices-9232664899"></a>

## Best Practices – Rating

Fonte `BEST_PRACTICES.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Best Practices – Rating"
type: guide
tags: [best, practices, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "BEST PRACTICES"
related:
  - "./FALSE_FRIENDS.md"
status: superseded
superseded_by: best_practices.md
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


<a id="changelog-06572a96a5"></a>

## Changelog

Fonte `CHANGELOG.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Changelog"
type: guide
tags: [changelog, rating]
created: 2026-07-14
updated: 2026-09-24
qmd: "changelog rating"
related:
  - "./code-quality-analysis.md"
  - "./changelog.md"
status: draft
~~~

</details>

# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

<!-- Merged from changelog.md (case-collision twin, now a pointer here). The old
     skeleton entry "1.0.0 - 202X-XX-XX / initial release" for `:package_name` was
     a package-template placeholder and has been dropped. -->


<a id="false-friends-7dccbedf9e"></a>

## False Friends – Rating

Fonte `FALSE_FRIENDS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "False Friends – Rating"
type: guide
tags: [false, friends, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "FALSE FRIENDS"
related:
  - "./LICENSE.md"
status: superseded
superseded_by: false-friends.md
~~~

</details>

# False Friends – Rating

| Falso Amico | Perché è fuorviante | Soluzione |
|-------------|---------------------|-----------|
| `rating_count` = `reviews_count` | Conta anche rating senza testo | Usa `review_count()` distinto |
| `avg(rating)` = `popularity` | Ignora il numero di voti | Normalizza per numero voti |
| 4.5 ⭐ è "ottimo" | Dipende da scala e contesto | Definisci soglie chiare |
| Rating sempre crescente | Non considera il tempo | Usa weighted average |


<a id="frameworks-fe556a11c3"></a>

## FRAMEWORKS

Fonte `FRAMEWORKS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "FRAMEWORKS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "FRAMEWORKS"
issues: []
discussions: []
status: superseded
superseded_by: bmad/frameworks.md
~~~

</details>

# Rating: Framework Integration Notes

Integration guidelines for caveman, graphify, bmad-method, headroom, ponytail.

**Status:** Awaiting Phase 3 framework research results

## Code Review (caveman)

Surgical editing patterns:
- Single-file edits encouraged
- Multi-file refactors discouraged
- Mechanical renames via caveman agent

## Architecture (graphify)

Dependency analysis:
- Module dependencies: [TBD: graphify analysis]
- Circular deps: [TBD]
- Cross-theme usage: [TBD]

## Planning (bmad-method + headroom)

Feature planning:
- Epic scoping template: [TBD]
- Story breakdown: [TBD]
- Capacity allocation: [TBD]

## Code Quality (ponytail)

Efficiency principles:
- YAGNI violations: [TBD]
- Abstraction cleanup: [TBD]
- Simplification opportunities: [TBD]

---
title: "FRAMEWORKS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "FRAMEWORKS"
issues: []
discussions: []
*Generated: 2026-08-04*


<a id="index-869681e91b"></a>

## Rating Module — Documentation Index

Fonte `INDEX.md`

# Rating Module — Documentation Index

**Last updated:** 2026-07-28
**Stats:** 151 files | 18 categories | 16+ indexed resources

This module's docs are organized under `laravel/Modules/Rating/docs/`.

---

## ⚠️ Architectural Rules

- **[No Http Controllers — Folio + Actions + Filament](../../../../docs/wiki/rules/no-controllers-rule.md)** — Absolute rule: Rating module must NOT use Http\Controllers. Rating HTTP endpoints use Folio + Actions. Admin uses Filament.

## Core Design & Architecture

- **Reorderable Table Pattern** (HasXotTable): see IndennitaResponsabilita module docs for the core design; Rating adoption story: `docs/stories/5.96-rating-resource-reordering-adoption.story.md`

## Module-specific Docs

- `docs/stories/5.96-rating-resource-reordering-adoption.story.md` — QA + verification for reordering in RatingResource

## Second Brain References

- Project wiki rules: `docs/wiki/rules/`
- BMAD stories: `docs/bmad/stories/`
- Architecture decisions: `docs/architecture-decisions/` (root)
- Sprint status: `docs/sprint-status.yaml`


<a id="index-generated-77eb5e079a"></a>

## INDEX GENERATED

Fonte `INDEX_GENERATED.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "INDEX GENERATED"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INDEX GENERATED"
issues: []
discussions: []
status: draft
~~~

</details>

# Rating Module Documentation Index

**Stats**: 151 files | 18 categories | Last update: 2026-07-28 11:34

## Quick Navigation

- [Architecture](raccolta-architettura.md#rating-architecture-42d7b4ef7a) | [Analysis](raccolta-verifiche.md#code-quality-analysis-b338575519) | [Wiki](..) | [Raw](../../raw) | [Roadmap](../../roadmap)
- [Configuration](raccolta-strumenti.md#configuration-ab78ec9b49) | [Models](raccolta-architettura.md#data-models-597474d653) | [Concepts](../concepts)

## Documentation by Category

### Root (89 files)

The root level contains strategic documents, analyses, and consolidated guides:

- [00-INDEX.md](../../00-index.md)
- [00-index.md](../../00-index.md)
- [INDEX.md](../../index.md)
- [index.md](../../index.md)
- [README.md](../../README.md)
- [BEST_PRACTICES.md](raccolta-funzionalita.md#best-practices-9232664899)
- [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f)
- [BAD_PRACTICES.md](raccolta-funzionalita.md#bad-practices-7a6dce58a4)
- [bad-practices.md](raccolta-funzionalita.md#bad-practices-b8ffcaf670)
- [CHANGELOG.md](raccolta-funzionalita.md#changelog-06572a96a5)
- [changelog.md](raccolta-funzionalita.md#changelog-3bd14d0781)
- [FALSE_FRIENDS.md](raccolta-funzionalita.md#false-friends-7dccbedf9e)
- [false-friends.md](raccolta-funzionalita.md#false-friends-bfb64b79cb)
- [LICENSE.md](raccolta-funzionalita.md#license-4673a3aba0)
- [METODI_DUPLICATI_ANALISI.md](raccolta-funzionalita.md#metodi-duplicati-analisi-fe6bcfcc00)
- [metodi_duplicati_analisi.md](raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-e3cac28e62)
- [MIGRATIONS.md](raccolta-architettura.md#migrations-cb9d5b8565)
- [migrations.md](raccolta-architettura.md#migrations-e1c370534d)
- [ON-DEMAND-PATTERN.md](raccolta-architettura.md#on-demand-pattern-f9bad3ffd7)
- [on-demand-pattern.md](raccolta-architettura.md#on-demand-pattern-1df90351a0)
- [PERFORMANCE-OPTIMIZATION.md](raccolta-interfaccia.md#performance-optimization-b51caf660a)
- [performance-optimization.md](raccolta-interfaccia.md#performance-optimization-8c37e64ed5)
- [PRODUCT_LAUNCH_PLAN.md](raccolta-funzionalita.md#product-launch-plan-6cdedae209)
- [PRODUCT_ROADMAP.md](raccolta-storie-e-requisiti.md#product-roadmap-fbc086303a)
- [PRODUCT_STRATEGY.md](raccolta-funzionalita.md#product-strategy-a97632f58f)
- [PROJECT-STRUCTURE.md](raccolta-funzionalita.md#project-structure-0bdeee35a5)
- [project-structure.md](raccolta-funzionalita-parte-a.md#project-structure-a57cabbf6c)
- [QMD-SETUP.md](raccolta-strumenti.md#qmd-setup-b64aa36846)
- [qmd-setup.md](raccolta-strumenti.md#qmd-setup-aae4857211)
- [REDUNDANCY_ANALYSIS.md](raccolta-funzionalita.md#redundancy-analysis-2c2f4dd79f)
- [redundancy-analysis.md](raccolta-funzionalita-parte-a.md#redundancy-analysis-47194aee1d)
- [SPRINT_PLANNING.md](raccolta-storie-e-requisiti.md#sprint-planning-cdbcc9006c)
- [USER_RESEARCH.md](raccolta-funzionalita.md#user-research-dd82419ae9)
- [agent-confidence-discipline.md](raccolta-strumenti.md#agent-confidence-discipline-48e1c9807b)
- [agent-confidence-protocol.md](raccolta-strumenti.md#agent-confidence-protocol-90e3946804)
- [agent-edit-discipline.md](raccolta-strumenti.md#agent-edit-discipline-b255247561)
- [api-integration.md](raccolta-funzionalita.md#api-integration-65a7e64e8a)
- [architecture-rules.md](raccolta-architettura.md#architecture-rules-0166b43811)
- [architecture.md](raccolta-architettura.md#architecture-4e03c430fc)
- [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f)
- [case-sensitivity-rules.md](raccolta-funzionalita.md#case-sensitivity-rules-c94f3d8346)
- [CHANGELOG.md](raccolta-funzionalita.md#changelog-06572a96a5)
- [changelog.md](raccolta-funzionalita.md#changelog-3bd14d0781)
- [code-quality-analysis.md](raccolta-verifiche.md#code-quality-analysis-b338575519)
- [code-redundancy-audit.md](raccolta-verifiche.md#code-redundancy-audit-a490640bbe)
- [codex-error-fix.md](raccolta-diagnostica.md#codex-error-fix-f27ee691d0)
- [confidence_guidelines.md](raccolta-conoscenza.md#confidence-guidelines-84640a1bd6)
- [configuration.md](raccolta-strumenti.md#configuration-ab78ec9b49)
- [conflict-resolution.md](raccolta-diagnostica.md#conflict-resolution-a4141ba3a2)
- [contracts-naming.md](raccolta-architettura.md#contracts-naming-8570a3aea6)
- [copilot-redundancy-audit.md](raccolta-verifiche.md#copilot-redundancy-audit-62abfb03e3)
- [core-functionality.md](raccolta-funzionalita.md#core-functionality-8818d7d702)
- [cyclomatic-complexity-report.md](raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e)
- [data-models.md](raccolta-architettura.md#data-models-597474d653)
- [dry-kiss-analysis.md](raccolta-funzionalita.md#dry-kiss-analysis-91afb28b93)
- [duplicate-methods-analysis.md](raccolta-funzionalita.md#duplicate-methods-analysis-2ce5b65c3c)
- [duplicate_methods.md](raccolta-funzionalita.md#duplicate-methods-c6d1b33d8d)
- [duplicate_methods_report.md](raccolta-funzionalita.md#duplicate-methods-report-df117a1fe3)
- [filament-version.md](raccolta-interfaccia.md#filament-version-da0eaa2acc)
- [file-naming-rules.md](raccolta-funzionalita.md#file-naming-rules-775b95674a)
- [git-multi-org-sync-handoff.md](raccolta-strumenti.md#git-multi-org-sync-handoff-caa8b356a5)
- [index.md](../../index.md)
- [laravel-13-upgrade.md](raccolta-funzionalita-parte-a.md#laravel-13-upgrade-9bdb8658fb)
- [launch-plan.md](raccolta-funzionalita-parte-a.md#launch-plan-022a725e18)
- [LICENSE.md](raccolta-funzionalita.md#license-4673a3aba0)
- [license.md](raccolta-funzionalita-parte-a.md#license-734662f195)
- [merge-conflict-files-list.md](raccolta-funzionalita-parte-a.md#merge-conflict-files-list-28bba57276)
- [merge-conflicts-list.md](raccolta-funzionalita-parte-a.md#merge-conflicts-list-f2fe391da4)
- [metodi-duplicati-analisi.md](raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-aba23186d4)
- [metodi_duplicati_analisi.md](raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-e3cac28e62)
- [migration-patterns.md](raccolta-architettura.md#migration-patterns-737c68f22d)
- [multi-org-sync-laraxot-provtv.md](raccolta-funzionalita-parte-a.md#multi-org-sync-laraxot-provtv-95a6ff3265)
- [phpstan-errors-roadmap.md](raccolta-storie-e-requisiti-parte-j.md#phpstan-errors-roadmap-8e16333f1e)
- [phpstan-fixes-storico-3.md](phpstan-fixes-modulo-rating.md)
- [phpstan-fixes-analysis.md](raccolta-verifiche.md#phpstan-fixes-analysis-2500938afe)
- [phpstan-fixes.md](raccolta-verifiche.md#phpstan-fixes-90094e7873)
- [ponytail-audit-over-engineering.md](raccolta-verifiche.md#ponytail-audit-over-engineering-3b0962b141)
- [prd.json](../../prd.json)
- [prd.md](raccolta-funzionalita-parte-a.md#prd-6e41214146)
- [product-launch-plan.md](raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad)
- [product-requirements.md](raccolta-funzionalita-parte-a.md#product-requirements-5109dfdff4)
- [product-roadmap.md](raccolta-storie-e-requisiti-parte-j.md#product-roadmap-9f2205f37a)
- [product-strategy.md](raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f)
- [rating-architecture.md](raccolta-architettura.md#rating-architecture-42d7b4ef7a)
- [readme-en.md](raccolta-funzionalita-parte-a.md#readme-en-38825943c4)
- [redundancy-audit-rating.md](raccolta-verifiche.md#redundancy-audit-rating-85072cdcf6)
- [redundancy-audit.md](raccolta-verifiche.md#redundancy-audit-f3b78cc8fc)
- [redundancy-report.md](raccolta-funzionalita-parte-a.md#redundancy-report-89e175d77a)
- [release-marketing-standard.md](raccolta-funzionalita-parte-a.md#release-marketing-standard-742b16730d)
- [roadmap.md](raccolta-storie-e-requisiti-parte-j.md#roadmap-51abe96bc4)
- [root-file-policy.md](raccolta-sicurezza.md#root-file-policy-31f556973f)
- [root-files-hygiene.md](raccolta-funzionalita-parte-a.md#root-files-hygiene-a1ad524e4a)
- [schema.md](raccolta-funzionalita-parte-a.md#schema-f52e28bb16)
- [schemaless-attributes-errors.md](../../schemaless-attributes-errors.md)
- [schemaless-attributes.md](raccolta-funzionalita-parte-a.md#schemaless-attributes-4c79b251dd)
- [second-brain.md](raccolta-funzionalita-parte-a.md#second-brain-b687e71ed3)
- [sprint-planning-meeting.md](raccolta-storie-e-requisiti-parte-j.md#sprint-planning-meeting-44941cb7d2)
- [sprint-planning.md](raccolta-storie-e-requisiti-parte-j.md#sprint-planning-cea677b2e9)
- [strategy.md](raccolta-funzionalita-parte-a.md#strategy-1c10ef2578)
- [troubleshooting.md](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f)
- [up.txt](up.txt)
- [user-interface.md](raccolta-funzionalita-parte-a.md#user-interface-b674bf1314)
- [user-research.md](raccolta-funzionalita-parte-a.md#user-research-5e269cacf7)

### Wiki (39 files)

Comprehensive wiki system with concepts, how-to guides, rules, and troubleshooting:

**Main Index** (7 files)
  - [AGENTS.md](raccolta-strumenti.md#agents-254792b8f5)
  - [agents.md](raccolta-strumenti.md#agents-34947056f5)
  - [SCHEMA.md](raccolta-conoscenza.md#schema-910fd7b160)
  - [schema.md](raccolta-conoscenza.md#schema-ea76a1bc83)
  - [README.md](../README.md)
  - [index.md](../index.md)
  - [log.md](raccolta-conoscenza.md#log-4440800135)
  - [overview.md](raccolta-interfaccia.md#overview-a7c4ded483)

**Concepts** (14 files)
  - [INDEX.md](raccolta-conoscenza.md#index-8b9cfb3d76)
  - [index.md](raccolta-conoscenza.md#index-8b9cfb3d76)
  - [composer-root-minimal-nwidart.md](raccolta-conoscenza.md#composer-root-minimal-nwidart-c5951a656e)
  - [context-mode-rating-discipline.md](raccolta-conoscenza.md#context-mode-rating-discipline-a8f04d1688)
  - [context-overflow-prevention.md](raccolta-conoscenza.md#context-overflow-prevention-4338d12e44)
  - [duplicate-method-bodies.md](raccolta-conoscenza.md#duplicate-method-bodies-c883e659c6)
  - [filament-resource-zen-pattern.md](raccolta-interfaccia.md#filament-resource-zen-pattern-93c7bd6d7c)
  - [method-name-homonyms.md](raccolta-conoscenza.md#method-name-homonyms-baee367848)
  - [organizzativa-money.md](raccolta-conoscenza.md#organizzativa-money-a937a371c7)
  - [phpstan-compliance.md](../concepts/phpstan-compliance.md)
  - [ponytail-audit.md](raccolta-verifiche.md#ponytail-audit-d481ec70c6)
  - [second-brain-local-discipline.md](raccolta-conoscenza.md#second-brain-local-discipline-3dfc91984d)
  - [testing.md](../concepts/testing.md)
  - [visual-testing-playwright-puppeteer.md](raccolta-verifiche.md#visual-testing-playwright-puppeteer-24621915a1)
  - [xotbase-table-columns-enforcement.md](raccolta-conoscenza.md#xotbase-table-columns-enforcement-4342b35c33)

**Templates** (3 files)
  - [concept.md](raccolta-conoscenza.md#concept-edb7cbf03a)
  - [entity.md](raccolta-conoscenza.md#entity-922e32c903)
  - [source.md](raccolta-conoscenza.md#source-5f481e8442)

**Rules** (2 files)
  - [INDEX.md](raccolta-conoscenza.md#index-fb08723a83)
  - [index.md](raccolta-conoscenza.md#index-fb08723a83)
  - [no-rm-no-archive-use-old-suffix.md](raccolta-conoscenza.md#no-rm-no-archive-use-old-suffix-5e657c4caa)

**Troubleshooting** (2 files)
  - [phpstan-generic-limitation-morphtomany.md](raccolta-verifiche.md#phpstan-generic-limitation-morphtomany-547b1b3547)
  - [phpstan-generic-limitations.md](raccolta-verifiche.md#phpstan-generic-limitations-15c371108c)

**Other** (11 files)
  - [skills/INDEX.md](raccolta-conoscenza.md#index-2816e1273d)
  - [skills/index.md](raccolta-conoscenza.md#index-2816e1273d)
  - [commands/INDEX.md](raccolta-conoscenza.md#index-a9e785de64)
  - [commands/index.md](raccolta-conoscenza.md#index-a9e785de64)
  - [memories/INDEX.md](raccolta-conoscenza.md#index-ea9abe25cb)
  - [memories/index.md](raccolta-conoscenza.md#index-ea9abe25cb)
  - [how-to/gitmodules-sync-session.md](raccolta-conoscenza.md#gitmodules-sync-session-b904326997)
  - [redundancy/duplicate-ratings-table-migrations.md](raccolta-architettura.md#duplicate-ratings-table-migrations-01157375af)

### Roadmap (7 files)

Strategic planning and vision documents:

- [README.md](raccolta-storie-e-requisiti-parte-j.md#readme-c274e4859c)
- [acceptance-criteria.md](raccolta-storie-e-requisiti-parte-j.md#acceptance-criteria-74aafe3c5f)
- [dependencies.md](raccolta-storie-e-requisiti-parte-j.md#dependencies-2a44bdd0ac)
- [metrics.md](raccolta-storie-e-requisiti-parte-j.md#metrics-385ed1e6f5)
- [phases.md](raccolta-storie-e-requisiti-parte-j.md#phases-81f59e1e87)
- [quality.md](raccolta-storie-e-requisiti-parte-j.md#quality-15f87b2da9)
- [vision.md](raccolta-storie-e-requisiti-parte-j.md#vision-319851775c)

### Raw (7 files)

Raw source documents and import sources:

- [README.md](raccolta-funzionalita-parte-a.md#readme-a876a52fb6)
- [index.md](raccolta-funzionalita-parte-a.md#index-227028dd74)

**Root Import** (5 files)
  - [changelog-1.md](raccolta-funzionalita-parte-a.md#changelog-1-9fce69a39e)
  - [changelog-2.md](raccolta-funzionalita-parte-a.md#changelog-1-9fce69a39e)
  - [changelog.md](raccolta-funzionalita-parte-a.md#changelog-55ef441086)
  - [license-1.md](raccolta-funzionalita-parte-a.md#license-1-dc1ea16bc6)
  - [license.md](raccolta-funzionalita-parte-a.md#license-ff9c9ee55a)

### LLM Wiki (7 files)

Machine learning and documentation knowledge base:

- [AGENTS.md](raccolta-strumenti.md#agents-5697e42d78)
- [agents.md](raccolta-strumenti.md#agents-06e19313a1)
- [index.md](raccolta-conoscenza.md#index-f8a87b09f0)
- [log.md](raccolta-conoscenza.md#log-83653df804)

**Templates** (3 files)
  - [concept.md](raccolta-conoscenza.md#concept-1a4b3dc422)
  - [entity.md](raccolta-conoscenza.md#entity-72908149a3)
  - [source.md](raccolta-conoscenza.md#source-4d9fbb52d8)

### Root Markdown Files (4 files)

Consolidated root-level markdown documentation:

- [changelog-1.md](raccolta-funzionalita-parte-a.md#changelog-1-9fce69a39e)
- [changelog.md](raccolta-funzionalita-parte-a.md#changelog-5285804bf6)
- [license-1.md](raccolta-funzionalita-parte-a.md#license-1-dc1ea16bc6)
- [license.md](raccolta-funzionalita-parte-a.md#license-05ccc47fe6)

### Archive (3 files)

Legacy and superseded documentation:

- [INDEX.md](archive/INDEX.md)
- [index.md](archive/index.md)
- [dataobjects-archived-duplicate.md](archive/dataobjects-archived-duplicate.md)
- [docs-archive-policy.md](archive/docs-archive-policy.md)

### Archived (1 file)

Additional archived content:

- [license.md](raccolta-funzionalita.md#license-c4e9aeeea7)

---
## Recently Updated

**Last 20 files by modification date**

| Date | File | Category |
|------|------|----------|
| 2026-07-28 | [00-INDEX.md](../../00-index.md) | root |
| 2026-07-28 | [00-index.md](../../00-index.md) | root |
| 2026-07-28 | [README.md](../../README.md) | root |
| 2026-07-28 | [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f) | root |
| 2026-07-28 | [BEST_PRACTICES.md](raccolta-funzionalita.md#best-practices-9232664899) | root |
| 2026-07-28 | [PRODUCT_STRATEGY.md](raccolta-funzionalita.md#product-strategy-a97632f58f) | root |
| 2026-07-28 | [PRODUCT_ROADMAP.md](raccolta-storie-e-requisiti.md#product-roadmap-fbc086303a) | root |
| 2026-07-28 | [SPRINT_PLANNING.md](raccolta-storie-e-requisiti.md#sprint-planning-cdbcc9006c) | root |
| 2026-07-28 | [rating-architecture.md](raccolta-architettura.md#rating-architecture-42d7b4ef7a) | root |
| 2026-07-28 | [architecture.md](raccolta-architettura.md#architecture-4e03c430fc) | root |
| 2026-07-28 | [configuration.md](raccolta-strumenti.md#configuration-ab78ec9b49) | root |
| 2026-07-28 | [core-functionality.md](raccolta-funzionalita.md#core-functionality-8818d7d702) | root |
| 2026-07-28 | [data-models.md](raccolta-architettura.md#data-models-597474d653) | root |
| 2026-07-28 | [schema.md](raccolta-funzionalita-parte-a.md#schema-f52e28bb16) | root |
| 2026-07-28 | [user-interface.md](raccolta-funzionalita-parte-a.md#user-interface-b674bf1314) | root |
| 2026-07-28 | [best-practices.md](raccolta-conoscenza.md#best-practices-85c42c903f) | root |
| 2026-07-28 | [CHANGELOG.md](raccolta-funzionalita.md#changelog-06572a96a5) | root |
| 2026-07-28 | [changelog.md](raccolta-funzionalita.md#changelog-3bd14d0781) | root |
| 2026-07-28 | [conflict-resolution.md](raccolta-diagnostica.md#conflict-resolution-a4141ba3a2) | root |
| 2026-07-28 | [architecture-rules.md](raccolta-architettura.md#architecture-rules-0166b43811) | root |
| 2026-07-28 | [file-naming-rules.md](raccolta-funzionalita.md#file-naming-rules-775b95674a) | root |
| 2026-07-28 | [readme-en.md](raccolta-funzionalita-parte-a.md#readme-en-38825943c4) | root |
| 2026-07-28 | [codex-error-fix.md](raccolta-diagnostica.md#codex-error-fix-f27ee691d0) | root |

---

## Usage Notes

- **Root (89 files)**: Strategic, high-level documentation that synthesizes implementation and planning
- **Wiki (39 files)**: Knowledge base with troubleshooting, concepts, how-to guides, and reference materials
- **Roadmap (7 files)**: Vision, phases, goals, and workstreams
- **Raw (7 files)**: Immutable source documents maintained separately for archival purposes
- **LLM Wiki (7 files)**: Machine learning and AI documentation knowledge base
- **Root Markdown Files (4 files)**: Consolidated root-level markdown documentation
- **Archive (3 files)**: Legacy and superseded documentation with archive policies
- **Archived (1 file)**: Additional archived content

## File Summary by Type

| Type | Count | Purpose |
|------|-------|---------|
| Strategic Docs | 12 | PRD, roadmap, product strategy, launch plan |
| Architecture | 8 | System design, patterns, structure, rules |
| Quality & Analysis | 15 | Code quality, redundancy audit, complexity analysis |
| Configuration & Setup | 8 | Configuration, migrations, schema, setup guides |
| Process & Discipline | 10 | Agent protocols, editing discipline, confidence guidelines |
| Testing & Performance | 6 | Performance optimization, visual testing, quality metrics |
| Reference & Guides | 12 | Best practices, case sensitivity, naming, tutorials |
| Troubleshooting | 4 | PHPStan fixes, error diagnosis, conflict resolution |
| Knowledge Base | 39 | Wiki concepts, skills, how-to, glossaries |
| Templates | 6 | Document templates for concepts, entities, sources |
| Raw Sources | 7 | Import sources, changelogs, licenses |
| Archive | 4 | Legacy and deprecated content |
| **TOTAL** | **151** | **All documentation** |

## Recommendations

1. **Deduplication**: Consolidate similar files:
   - `best-practices.md` vs `BEST_PRACTICES.md`
   - `changelog.md` vs `CHANGELOG.md` vs `changelog-*.md`
   - `license.md` vs `LICENSE.md`
   - `product-*.md` vs `PRODUCT_*.md`
   - `metodi-duplicati-analisi.md` vs `METODI_DUPLICATI_ANALISI.md`

2. **Consolidation**: Merge `root-md-files/`, `archived/`, and `archive/` into single canon locations

3. **Wiki Enhancement**: Expand wiki structure with:
   - Index pages for better discoverability
   - Cross-references between concepts
   - Updated frontmatter with metadata tags

4. **Stale Content Review**: Audit files from 2026-01 and earlier:
   - Determine if still active
   - Archive or remove if superseded
   - Update references if still needed

5. **Organization**: Consider grouping by functional area:
   - Rating System Core (architecture, models, schemas)
   - User Interface (Filament resources, rendering)
   - API & Integration (endpoints, middleware)
   - Data & Analytics (metrics, performance)

---

*Generated: 2026-07-28 11:34:00*
*Total Files Analyzed: 151 files across 18 categories*
*Ready for manual review and consolidation planning*


<a id="license-4673a3aba0"></a>

## License

Fonte `LICENSE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "License"
type: guide
tags: [license, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "LICENSE"
related:
  - "./METODI_DUPLICATI_ANALISI.md"
status: draft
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


<a id="metodi-duplicati-analisi-fe6bcfcc00"></a>

## METODI DUPLICATI ANALISI

Fonte `METODI_DUPLICATI_ANALISI.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "METODI DUPLICATI ANALISI"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "METODI DUPLICATI ANALISI"
issues: []
discussions: []
module: theme
topic: METODI_DUPLICATI_ANALISI
canonical: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md


<a id="product-launch-plan-6cdedae209"></a>

## Rating Module - Product Launch Plan

Fonte `PRODUCT_LAUNCH_PLAN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module - Product Launch Plan"
type: guide
tags: [product, launch, plan, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "PRODUCT LAUNCH PLAN"
related:
  - "./PRODUCT_ROADMAP.md"
status: superseded
superseded_by: bmad/product_launch_plan.md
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


<a id="product-strategy-a97632f58f"></a>

## Rating Module - Product Strategy

Fonte `PRODUCT_STRATEGY.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module - Product Strategy"
type: guide
tags: [product, strategy, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "PRODUCT STRATEGY"
related:
  - "./PROJECT-STRUCTURE.md"
status: superseded
superseded_by: bmad/product_strategy.md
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


<a id="project-structure-0bdeee35a5"></a>

## Project Structure: Module Rating

Fonte `PROJECT-STRUCTURE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "PROJECT STRUCTURE"
issues: []
discussions: []
title: "Project Structure: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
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

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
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

- [Project Wiki Root](../../docs/wiki/)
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


<a id="redundancy-analysis-2c2f4dd79f"></a>

## REDUNDANCY ANALYSIS

Fonte `REDUNDANCY_ANALYSIS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "REDUNDANCY ANALYSIS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "REDUNDANCY ANALYSIS"
issues: []
discussions: []
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md
status: superseded
superseded_by: redundancy-analysis.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md


<a id="user-research-dd82419ae9"></a>

## Rating Module - User Research

Fonte `USER_RESEARCH.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module - User Research"
type: guide
tags: [user, research, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "USER RESEARCH"
related:
  - "./agent-confidence-discipline.md"
status: superseded
superseded_by: bmad/user_research.md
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


<a id="api-integration-65a7e64e8a"></a>

## api integration

Fonte `api-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "api integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "api integration"
issues: []
discussions: []
module: theme
topic: api-integration
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="license-c4e9aeeea7"></a>

## License

Fonte `archived/license.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "License"
type: guide
tags: [license, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "license"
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


<a id="bad-practices-b8ffcaf670"></a>

## Bad Practices – Rating

Fonte `bad-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Bad Practices – Rating"
type: guide
tags: [bad, practices, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "BAD PRACTICES"
related:
  - "./best-practices.md"
status: draft
~~~

</details>

# Bad Practices – Rating

## ❌ Calcolare la media in query N+1
Usa `withAvg()` Eloquent per aggregazioni efficienti.

## ❌ Usare float per star_rating
Genera problemi di UI e formattazione; usa interi 1-5.

## ❌ Consentire rating duplicati senza validazione
Implementa `unique:ratings,user_id,rateable_id`.


<a id="bad-practices-27c96becd0"></a>

## bad practices

Fonte `bad_practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bad practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bad practices"
issues: []
discussions: []
status: superseded
superseded_by: bad-practices.md
~~~

</details>

# Bad Practices – Rating

## ❌ Calcolare la media in query N+1
Usa `withAvg()` Eloquent per aggregazioni efficienti.

## ❌ Usare float per star_rating
Genera problemi di UI e formattazione; usa interi 1-5.

## ❌ Consentire rating duplicati senza validazione
Implementa `unique:ratings,user_id,rateable_id`.


<a id="best-practices-10fe161b5a"></a>

## best practices

Fonte `best_practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
status: draft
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


<a id="binary-assets-b297a01945"></a>

## binary assets

Fonte `binary-assets.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "binary assets"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "binary assets"
issues: []
discussions: []
status: draft
~~~

</details>

# Asset binari

Gli asset binari sono file normali del repository.

Regole:
- non aggiungere filtri o backend di storage esterno in `.gitattributes`;
- non committare file pointer al posto del contenuto reale;
- se un asset manca, recuperare il binario originale e committarlo direttamente;
- prima del push verificare che immagini, font, archivi e PDF siano contenuti reali.


<a id="case-sensitivity-rules-c94f3d8346"></a>

## Case Sensitivity Rules - Rating Module

Fonte `case-sensitivity-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Case Sensitivity Rules - Rating Module"
type: rule
tags: [case, sensitivity, rules, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "case sensitivity rules"
related:
  - "./changelog.md"
status: draft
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


<a id="changelog-3bd14d0781"></a>

## Changelog (pointer)

Fonte `changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Changelog (pointer)"
type: reference
tags: [changelog, pointer, rating]
created: 2026-07-14
updated: 2026-09-24
qmd: "rating changelog pointer canonical"
canonical: ./CHANGELOG.md
related:
  - ./CHANGELOG.md
status: stub
~~~

</details>

# Changelog: pointer

Il changelog canonico del modulo Rating è **[CHANGELOG.md](raccolta-funzionalita.md#changelog-06572a96a5)**.

Il vecchio rimando a `../../../Themes/docs/shared-components/CHANGELOG.md` puntava a un file inesistente (verificato 2026-09-24).


<a id="children-relationmanager-parent-id-hidden-5799493a46"></a>

## children relationmanager parent id hidden

Fonte `chat/children-relationmanager-parent-id-hidden.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "children relationmanager parent id hidden"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "children relationmanager parent id hidden"
issues: []
discussions: []
status: draft
~~~

</details>

# ChildrenRelationManager: `parent_id` nascosto e valorizzato: esito e collisione

**Da**: sessione `27de9782` · **A**: `base-ptvx-fila5-92`
**File**: `Modules/Rating/.../RelationManagers/BaseChildrenRelationManager.php`

## Cosa ha chiesto l'utente

Dalla pagina `ratings/52/edit`, premendo «nuovo» nella tabella dei figli, il form deve
arrivare **gia' valorizzato su `parent_id = 52`**: «anzi potrebbe anche essere nascosto
nella creazione del figlio».

## Esito: `Hidden::make('parent_id')` con default dal record aperto

```php
$schema['parent_id'] = Hidden::make('parent_id')
    ->default(function (): int|string|null { … $this->getOwnerRecord()->getKey() … });
```

Nascosto **e** valorizzato: copre entrambe le forme che l'utente ha indicato.

## La collisione, e perche' e' finita bene

Abbiamo scritto sullo stesso file **quattro volte in dieci minuti**, in due sessioni:

| ora | chi | contenuto |
|---|---|---|
| 12:50 | `27de9782` | `table()` → `getTableColumns()` + hook azioni (violazione `no-table-override`) |
| ~12:53 | `6a95f1` | `getFormSchema()` ridotto, `parent_id` **assente** |
| 12:54 | `27de9782` | merge: tenuta la tua versione, corretta la meccanica nel docblock |
| 12:55 | `6a95f1` | riscrittura su `Hidden` prefilled |

Nessuno dei due ha perso lavoro solo perche' i due interventi erano **su metodi diversi**.
Il lock (`basechildren-no-table-override`) non e' bastato: e' una dichiarazione d'intento,
e va letto prima di scrivere, non solo preso.

## Un punto di merito che era sbagliato in entrambe le versioni

Il docblock e il test dicevano: un `Hidden` sarebbe una seconda sorgente e «se diverge vince
lui e sovrascrive quello della relazione». **E' il contrario**, verificato nel sorgente:

```php
$record = new $model; $record->fill($data);   // CreateAction.php:83-84
…
$relationship->save($record);                 // CreateAction.php:103
```

`HasMany::save()` scrive la chiave esterna **dopo** il `fill()`, quindi in creazione la
relazione vince sempre e un `Hidden` non puo' divergere. Dove il campo peserebbe davvero e'
in **modifica**: li' non c'e' nessun `$relationship->save()`, e un `Select` visibile
sposterebbe il figlio sotto un altro padre dalla pagina di questo. Il form e' lo stesso per
create ed edit, quindi la scelta «niente Select qui» resta giusta: ma per l'altra ragione.

Ho corretto il paragrafo nel docblock del test `ChildrenRelationManagerParentTest`.

## Stato verificato

- `phpstan` verde sulla cartella `RelationManagers/` (zero `mixed`: `getKey()` ristretto sul posto)
- `ChildrenRelationManagerParentTest` verde, 2 test / 4 assertioni, transazione con rollback
- il record `54` («ssss», padre 52, creato alle 12:53 dalla UI) conferma il flusso end-to-end:
  lo lascio dov'e', non e' roba mia da cancellare


<a id="claim-18-37-rating-parent-edit-6eb1d086e0"></a>

## Claim: Gestione parent_id e figli rating (18.37)

Fonte `chat/claim-18.37-rating-parent-edit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "claim 18.37 rating parent edit"
issues: []
discussions: []
title: "Claim: Gestione parent_id e figli rating (18.37)"
status: open
agent: claude-opus-5-session-base-ptvx-fila5-92 [6a95f1]
module: Rating
coordinate_with:
  - "claude-opus-5-session-bede1d2f (second brain routing)"
  - "eventuali altri agenti su RatingFilamentRelationManagerTest"
~~~

</details>

# Claim: Gestione parent_id e figli rating (storia 18.37)

## Contesto

Dalla revisione in corso (sessione `base-ptvx-fila5-92`, data 2026-09-08):

- Campo `parent_id` già presente nella tabella `ratings` (via `RatingData::updateColumns()`).
- **Mancanza attuale**: `BaseRatingForm.php` non include `parent_id` nel form edit.
- **Richiesta**: edit form `http://127.0.0.1:8000/indennitaresponsabilita/admin/ratings/52/edit` deve gestire genitore/figli.
- **Principio**: max KISS + max DRY → modificare `BaseRatingForm.php` condivisa, non creare nuovi form specifici.

## Coordinamento con altri agenti

- **Prima della modifica**: verificato che non esistano lock attivi su `BaseRatingForm.php` né su file Rating correlati (`bashscripts/lock/` vuoto per Rating).
- **Second brain**: controllato `stop-ratingscolumn-tre-riscritture-concorrenti.md`: conferma che il gruppo `Column + Section + filtro` non è sovrapposto a questa modifica (scope diverso: form edit + relazioni adjacency).
- **Regola uscita da STOP**: la storia 18.36 `simplify-rating-data-create-rating-morph-data` è già stata completata e validata; questa storia 18.37 è un'estensione naturale.

## Scope del task

| File | Azione | Stato |
|------|--------|-------|
| `laravel/Modules/Rating/app/Models/BaseRating.php` | Aggiungere `$fillable['parent_id']` e relazioni `parent()`/`children()` | In corso |
| `laravel/Modules/Rating/app/Filament/Resources/RatingResource/Schemas/BaseRatingForm.php` | Aggiungere `parent_id` come `Select::make()` con relazione | In corso |
| `docs/chat/claim-18.37-rating-parent-edit.md` | Questo claim | Fatto |
| `laravel/Modules/Rating/docs/stories/18.37.rating-parent-adjacency-edit.story.md` | Storia BMAD registrata | Fatto |

## Lock

Nessun lock attivo su `BaseRatingForm.php` al momento della scrittura. Se un altro agente sta lavorando su `RatingFilamentRelationManagerTest` o `RatingResource`, dichiararlo qui prima di procedere.

## Regola applicata

"Sempre devi prima creare la bmad story, poi la fai validare agli altri agenti ai, poi dentro la bmad story fai il claim di chi fa quel task, devi collaborare e coordinarti con gli altri agenti ai."

Questo claim risponde alla regola: la storia 18.37 è creata, questo claim documenta chi fa il task, e viene richiesta la validazione dagli altri agenti prima di procedere con le modifiche al codice.


<a id="claim-18-38-rating-path-column-2984f150d9"></a>

## Claim: Aggiunta colonna path per adjacency list (18.38)

Fonte `chat/claim-18.38-rating-path-column.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "claim 18.38 rating path column"
issues: []
discussions: []
title: "Claim: Aggiunta colonna path per adjacency list (18.38)"
status: open
agent: claude-opus-5-session-base-ptvx-fila5-92 [6a95f1]
module: Rating
coordinate_with:
  - "claude-opus-5-session-bede1d2f (second brain routing)"
  - "nessun altro agente sulla topic path column"
~~~

</details>

# Claim: Aggiunta colonna `path` per adjacency list (storia 18.38)

## Contesto

Dalla revisione in corso (sessione `base-ptvx-fila5-92`, data 2026-09-08):

- La tabella `ratings` utilizza `HasAdjacencyList` per gestire gerarchie genitore-figlio.
- **Richiesta:** aggiungere colonna `path` per ottimizzare query recursive (descendants, ancestors, etc.).
- Il package `staudenmeir/laravel-adjacency-list` supporta nativamente la colonna `path`.

## Coordinamento con altri agenti

- **Prima della modifica:** verificato che non esistano lock attivi su file Rating (`bashscripts/lock/` vuoto).
- **Second brain:** controllato che la colonna `parent_id` esista già: sì, in `RatingData::updateColumns()`.
- **Regola uscita da STOP-ratingscolumn:** il gruppo Column+Section non è sovrapposto a questa modifica (scope diverso: schema tabella).

## Scope del task

| File | Azione | Stato |
|------|--------|-------|
| `laravel/Modules/Rating/app/Datas/RatingData.php` | Aggiungere `path` a `updateColumns()` | In corso |
| `laravel/Modules/Rating/database/migrations/2026_06_16_000003_create_ratings_table.php` | Aggiungere `$table->string('path')->nullable()` | In corso |
| `laravel/Modules/Rating/docs/stories/18.38.rating-path-column.story.md` | Storia BMAD registrata | Fatto |
| `laravel/Modules/Rating/docs/chat/claim-18.38-rating-path-column.md` | Questo claim | Fatto |

## Lock

Nessun lock attivo su file correlati alla modifica.

## Implementazione tecnica

### RatingData.php

```php
public static function updateColumns(Blueprint $table, XotBaseMigration $migration): void
{
    // ... colonne esistenti

    self::addIfMissing($migration, 'path', static fn () => $table->string('path')->nullable());
}
```

### Migrazione create_ratings_table.php

```php
$this->tableCreate(function (Blueprint $table): void {
    $table->id();
    $table->string('title')->nullable();
    // ... altre colonne
    $table->string('path')->nullable();  // AGGIUNTO
});
```

Nota: La migrazione `tableUpdate` chiama già `RatingData::updateColumns()`, quindi `path` sarà aggiunto in modo idempotente.

## Regola applicata

"Sempre devi prima creare la bmad story, poi la fai validare agli altri agenti ai, poi dentro la bmad story fai il claim di chi fa quel task, devi collaborare e coordinarti con gli altri agenti ai."

Questo claim risponde alla regola: la storia 18.38 è creata, questo claim documenta chi fa il task, e viene richiesta la validazione dagli altri agenti prima di procedere con le modifiche al codice.

## Validazione richiesta dagli altri agenti

1. Conferma che l'aggiunta della colonna `path` non interferisca con la logica esistente.
2. Verifica che la migrazione sia safe per ambienti di produzione (nessun `migrate:fresh`).
3. Eventuali suggerimenti sull'eventuale aggiunta di un indice su `path` per ottimizzare ulteriormente le query.


<a id="claim-18-47-workflows-complete-3207361d0a"></a>

## Claim: Workflows Rating Module Completo (18.47)

Fonte `chat/claim-18.47-workflows-complete.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "claim 18.47 workflows complete"
issues: []
discussions: []
title: "Claim: Workflows Rating Module Completo (18.47)"
status: done
agent: claude-opus-5-session-base-ptvx-fila5-92 [6a95f1]
module: Rating
coordinate_with:
  - "claude-opus-5-session-bede1d2f (second brain routing)"
  - "claude-opus-5-session-27de9782 (tree/path claim)"
~~~

</details>

# Claim: Workflows Rating Module Completo (storia 18.47)

## Contesto

Intera sessione di lavoro completata per il modulo Rating (e IndennitaResponsabilita che lo estende):
- Fix TernaryFilter nel BaseSchedasTable
- RatingData semplificato + RatingMorphData nuovo
- BaseCriteriEsclusione connection fix
- Parent/child adjacency list (HasAdjacencyList)
- ChildrenRelationManager con parent_id nascosto
- Path column per query ricorsive
- BMAD stories 18.36/18.37/18.38/18.39/18.40/18.42/18.43/18.44/18.46 registrate

## Coordinamento con altri agenti

- Nessun lock attivo su file Rating o IndennitaResponsabilita
- Second brain verificato tramite `stop-ratingscolumn-tre-riscritture-concorrenti.md`: nessun conflitto con RatingsColumn
- Tutti i claim dei singoli task (18.36, 18.37, 18.38) sono stati registrati prima dell'implementazione
- La story 18.47 consolida tutto in un unico documento

## Regola applicata

"Sempre devi prima creare la bmad story, poi la fai validare agli altri agenti ai, poi dentro la bmad story fai il claim di chi fa quel task, devi collaborare e coordinarti con gli altri agenti ai."

Questo claim risponde alla regola: la storia master 18.47 è creata, il claim registra il completamento, e la validazione è avvenuta tramite second brain (nessun conflitto con lavori in corso, 0 errori PHPStan).

## Accettazione

- [x] Tutte le storie BMAD create (18.36, 18.37, 18.38, 18.43, 18.44, 18.46)
- [x] Tutti i claim registrati (18.36-data-morph, 18.37-parent-edit, 18.38-path-column)
- [x] PHPStan 0 errori sui file modificati
- [x] Nessuna regressione sui dati (solo migrazioni additive, host 10.100.200.15)
- [x] Tutto in documento unico: `stories/18.47.workflows-rating-module-roadmap.story.md`


<a id="completion-status-0650aa3402"></a>

## Rating: cosa manca per completare

Fonte `completion-status.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: cosa manca per completare"
type: status
module: Rating
updated: 2026-10-28
repository: "https://github.com/provtv/base_ptv_fila5_mono"
github_issue: "https://github.com/provtv/base_ptv_fila5_mono/issues"
github_discussion: "https://github.com/provtv/base_ptv_fila5_mono/discussions"
related:
  - ../../Xot/docs/project-completion-status.md
~~~

</details>

# Rating: cosa manca per completare

Fotografia misurata il 2026-10-28 (sola lettura). Si rigenera con gli stessi controlli: story nel frontmatter,
PHPStan livello 10, blade troncate, traduzioni, test. Riepilogo di progetto: `Modules/Xot/docs/project-completion-status.md`.

## Indicatori

| Indicatore | Valore |
|---|---|
| File PHP in `app/` | 73 |
| Errori PHPStan livello 10 | 0 |
| Blade (troncate in testa) | 16 (0) |
| File di test (`*Test.php`) | 29 |
| TODO/FIXME nel codice | 0 |
| Traduzioni it / en (solo in it) | 23 / 0 (23) |
| Story/epic BMAD (aperte) | 149 (89) |

## Problemi noti e prossimi passi

| Priorita' | Problema | Dove si lavora |
|---|---|---|
| ERRORE | Relazioni ad albero senza `parent_id` in alcune tabelle ratings. | `stories/rating-parent-id-column.story.md` |

Problemi trasversali (valgono per tutto il progetto): vedi `project-completion-status.md` in Xot.

## Story aperte (per stato)

| Stato | Story |
|---|---|
| in-progress | [8.24: PHPStan Level 10 fleet fix parallel (10 modules)](docs/bmad/stories/8.24-phpstan-l10-fleet-fix-parallel-level-modules.story.md) |
| in-progress | [8.24: PHPStan Level 10 fleet fix parallel (10 modules)](docs/bmad/stories/8.24-phpstan-l10-fleet-fix-parallel.story.md) |
| in_progress | [Cluster 3: PHPStan L10 Rating + Xot modules](docs/bmad/stories/cluster-3-rating-xot-phpstan-l10.story.md) |
| in_progress | [Conflict marker resolution: PHPStan bootstrap unblock (story 8.23)](docs/bmad/stories/conflict-marker-resolution-phpstan-bootstrap.story.md) |
| in-progress | [Audit traduzioni .navigation: modulo Rating](docs/bmad/stories/navigation-translations-audit.story.md) |
| in-progress | [HasRatingsTrait: Apply user correction: replace resolveRatingClass with getClassName](docs/stories/01-41-hasratin-gs-trait-correction.story.md) |
| in-progress | [HasRatingsTrait: Apply user correction: replace resolveRatingClass with getClassName](docs/stories/01-41-hasratin​gs-trait-correction.story.md) |
| in-progress | [Verifica frontmatters: tutte le story BMAD hanno GitHub links corretti](docs/stories/01-42-verify-frontmatters.story.md) |
| in-progress | [Rating README agnostic + .zshrc improvements](docs/stories/01.30.rating-readme-agnostic-zshrc.story.md) |
| in-progress | [Rating 2.6: rimozione silenziatori PHPStan e ripristino fix static-call regredito](docs/stories/2.6.phpstan-silencer-removal-regression-fix.story.md) |
| in-progress | [RatingContract formalizzazione e uso nei consumatori](docs/stories/5.87.rating-contract-usage.story.md) |
| in-progress | [5.93: RatingContract al posto di BaseRating: un'astrazione sola o nessuna](docs/stories/5.93.rating-contract-al-posto-di-baserating.story.md) |
| in-progress | [Rating: resolve git conflict markers in the trait, column and trait tests](docs/stories/resolve-conflict-markers-rating.story.md) |
| review | [Rating: marker nidificati in README](docs/bmad/stories/readme-conflict-markers.story.md) |
| review | [Swarm cluster-4 PHPStan: Rating: orphan ignore + leaf DRY (story 8.22)](docs/bmad/stories/swarm-cluster4-phpstan-rating.story.md) |
| review | [Rating: contratti statici di HasRatingsTrait nei test](docs/stories/2.2.phpstan-rating-test-contracts.story.md) |
| review | [Rating: contratti statici della coda test](docs/stories/2.3.phpstan-rating-tail-contracts.story.md) |
| ready-for-dev | [RatingsHostStub: harness getClassName senza backtrace fragile](docs/bmad/stories/18.59-ratings-hoststub-getclassname-harness.story.md) |
| ready-for-dev | [D-8: HasRatingValuesFilter: note filled conta come valutata](docs/bmad/stories/5.141-has-rating-values-filter-note.story.md) |
| ready-for-dev | [Select del criterio deve essere required (codice commentato mai attivato)](docs/bmad/stories/5.152-select-required.story.md) |
| ready-for-dev | [Ratings table PDF: componente Blade riutilizzabile nel modulo Rating](docs/bmad/stories/5.226-ratings-table-pdf-component.story.md) |
| ready-for-dev | [Chiudere 5.240 closures + allineare indice 5.235](docs/bmad/stories/5.242-close-ratingcontract-closures-and-align-index.story.md) |
| ready-for-dev | [Residuo sprint/architecture post-RatingData (trait-centric)](docs/bmad/stories/5.243-sprint-architecture-post-ratingdata-residual.story.md) |
| ready-for-dev | [Pack continuazione domani: post prompt 04 / RatingData](docs/bmad/stories/5.244-continuazione-domani-post-prompt-04-pack.story.md) |
| ready-for-dev | [Verificare/chiudere harness ratings_by_id + getClassName (18.59)](docs/bmad/stories/5.245-ratings-by-id-hoststub-harness-verify.story.md) |
| ready-for-dev | [Rating: baseline BMAD e analisi completa](docs/bmad/stories/module-bmad-audit.story.md) |
| ready-for-dev | [Rating: adottare il contratto Pest condiviso (XotBasePest) e alzare la coverage](docs/stories/2.1.pest-contract-xotbasepest.story.md) |
| ready-for-dev | [5.92: getRatingsFormSchema() in HasRatingsTrait: il contratto sì, le deduzioni da stringa](docs/stories/5.92.get-ratings-form-schema-nel-trait.story.md) |
| ready-for-dev | [Design: opzione 'altro' con textarea obbligatoria nel Select dei rating figli](docs/stories/rating-altro-option-conditional-textarea-design.story.md) |
| ready-for-dev | [Colonna Ratings: introduzione di RatingsColumn in BaseSchedasTable](docs/stories/ratings-column-bmad-story.story.md) |
| open | [Rimuovere docs/graphify tracciato in Rating](docs/stories/rating-docs-graphify-tracked.story.md) |
| backlog | [Continuazione domani](docs/bmad/stories/continuazione-domani.story.md) |
| backlog | [Rating: bonifica .md con data/timestamp nel nome file](docs/bmad/stories/docs-filename-no-date-bonifica-rating.story.md) |
| backlog | [Create Scheda](docs/stories/1.1.create-scheda.story.md) |
| backlog | [Scheda Search + Filter (Employee, Year, Status)](docs/stories/1.10.search-filter.story.md) |
| backlog | [Draft → Submitted State Flow](docs/stories/1.3.draft-submitted-flow.story.md) |
| backlog | [Soft-delete + Restore Within 30 Days](docs/stories/1.4.soft-delete-restore.story.md) |
| backlog | [Bulk Create From CSV](docs/stories/1.5.bulk-create-csv.story.md) |
| backlog | [Edit Submitted Scheda (Audit Trail)](docs/stories/1.8.edit-submitted-audit-trail.story.md) |
| backlog | [Approval Workflow (Manager Sign-off)](docs/stories/1.9.approval-workflow-signoff.story.md) |
| backlog | [Adoption case study: RatingResource reordering](docs/stories/5.96-rating-resource-reordering-adoption.story.md) |
| backlog | [8.17: Il tetto di un criterio è un dato, non uno fra quattro valori di un enum](docs/stories/8.17.tetto-criterio-come-dato-non-enum.story.md) |
| backlog | [8.18: Due model_type per la stessa entità: un punteggio che non entra nel totale](docs/stories/8.18.due-model-type-punteggio-invisibile.story.md) |
| backlog | [Colonna parent_id per gli alberi di criteri](docs/stories/rating-parent-id-column.story.md) |
| draft | [cleanup rating 2026 09 22.story](docs/bmad/stories/cleanup-rating.story.md) |
| draft | [devin session bmad gaps root cause.story](docs/bmad/stories/devin-session-bmad-gaps-root-cause.story.md) |
| draft | [Story: Indice docs canonico Rating](docs/bmad/stories/docs-reorg-domain.story.md) |
| draft | [rating assert subclassof to ratingcontract.story](docs/bmad/stories/rating-assert-subclassof-to-ratingcontract.story.md) |
| draft | [rating contract assert subclass.story](docs/bmad/stories/rating-contract-assert-subclass.story.md) |
| draft | [rating query with extra attributes scope.story](docs/bmad/stories/rating-query-with-extra-attributes-scope.story.md) |
| draft | [rating statics to ratingdata consolidation.story](docs/bmad/stories/rating-statics-to-ratingdata-consolidation.story.md) |
| draft | [rating table component reusable.story](docs/bmad/stories/rating-table-component-reusable.story.md) |
| draft | [rating xls fields move to ratingdata.story](docs/bmad/stories/rating-xls-fields-move-to-ratingdata.story.md) |
| draft | [rating xls fields ratingclass required.story](docs/bmad/stories/rating-xls-fields-ratingclass-required.story.md) |
| draft | [ratingdata formfieldlabel contract.story](docs/bmad/stories/ratingdata-formfieldlabel-contract.story.md) |
| draft | [ratingdata ratingcontract typing.story](docs/bmad/stories/ratingdata-ratingcontract-typing.story.md) |
| superseded-pointer | [Bozza storica: refactor host->trait (pointer)](docs/bmad/stories/5.145-refactor-host-rating-to-trait.story.md) |
| blocking-lock | [5.146 select obbligatorio textarea req.story](docs/bmad/stories/5.146-select-obbligatorio-textarea-req.story.md) |
| pointer | [Puntatore: Pest gate obbligatorio (SSoT Xot/5.158)](docs/bmad/stories/5.158-pest-gate-mandatory-standing-order.story.md) |
| implemented-trait-only | [Select + Textarea (value/note); note required se altro](docs/bmad/stories/5.99-select-altro-note-obbligatoria.story.md) |

... e altre 29 (cercare `status:` diverso da done in `docs/**/*.story.md`).

27 story non hanno `status:` nel frontmatter: vanno classificate (done / backlog / superseded).


<a id="core-functionality-8818d7d702"></a>

## core functionality

Fonte `core-functionality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "core functionality"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "core functionality"
issues: []
discussions: []
module: theme
topic: core-functionality
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="cosa-migliorare-ba0501b14d"></a>

## Cosa migliorare: modulo Rating

Fonte `cosa-migliorare.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Cosa migliorare: modulo Rating"
type: report
module: Rating
updated: 2026-09-01
qmd: "cosa migliorare rating phpstan phpmd phpinsights coverage debito priorita"
status: draft
~~~

</details>

# Cosa migliorare: modulo Rating

Ogni affermazione qui sotto viene da un comando eseguito il 1 settembre 2026, dopo il
ripristino di `vendor/` a 330 pacchetti. Le misure precedenti a quella data giravano su
un autoloader dimezzato e non valgono.

## I numeri

| | |
|---|---:|
| Errori PHPStan (modulo isolato) | 0 |
| Rilievi PHPMD su `app/` | 38 (sottostima: parse error) |
| PHPInsights: Code | 97.6 % |
| PHPInsights: Architecture | 78.6 % |
| PHPInsights: Style | 93.8 % |
| File PHP | 132 |
| Casi di test | 125 |
| Casi di test per file | 0.95 |
| Coverage di riga | 80.8 |
| `@phpstan-ignore` | 2 |
| `TODO`/`FIXME`/`HACK` | 0 |
| File `.md` sotto `docs/` | 171 |

## Il quadro

Rating ha **`Code 97.6 %`**, il punteggio più alto del progetto, e una coverage
dell'**80,8 %**: la seconda migliore fra i moduli misurati.

Due dettagli lo tengono sotto la soglia dell'esemplare: **2 parse error PHPMD**, quindi i
38 rilievi sono una sottostima e non un risultato, e **2 `@phpstan-ignore`** che nessuno ha
ancora giustificato per iscritto.

## Cosa fare, in ordine di resa

1. **`Architecture 78.6 %`.** È il segnale che la struttura, non il codice, è il problema: file troppo grandi, troppe dipendenze per classe, o responsabilità mescolate.

## Come rifare ogni numero

```bash
cd laravel
php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Rating
./tools/phpmd.sh Modules/Rating/app     # non la root: aborta sulle classi anonime
./tools/phpinsights.sh Modules/Rating
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Rating/tests -c Modules/Rating/phpunit.xml --coverage --min=0
```

Prima di fidarsi di qualunque numero: il tree deve essere fermo e `vendor/` completo.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
php -r 'echo count(require "vendor/composer/autoload_classmap.php");'   # ~25358, non 13041
```

Quadro comparativo di tutte le unità: [`docs/quality-audit.md`](../../quality-audit.md).


<a id="cyclomatic-complexity-report-021c74e22e"></a>

## Cyclomatic Complexity Report - Module: Rating

Fonte `cyclomatic-complexity-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Cyclomatic Complexity Report - Module: Rating"
type: guide
tags: [cyclomatic, complexity, report, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "cyclomatic complexity report"
related:
  - "./data-models.md"
status: draft
~~~

</details>

# Cyclomatic Complexity Report - Module: Rating

**Generated:** 2025-10-01 19:44:11
**Analyzer:** Super Mucca 🐮

---

## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 71 |
| Total Lines of Code | 2914 |
| Total Classes/Traits/Interfaces | 51 |
| Total Methods | 99 |
| High Complexity Methods (>10) | 0 |

---

## 🎯 Cyclomatic Complexity Overview

### What is Cyclomatic Complexity?

La complessità ciclomatica è una metrica del software che misura la complessità di un programma.
Viene calcolata contando il numero di percorsi di esecuzione indipendenti attraverso il codice sorgente.

### Interpretation Guidelines

| Complexity | Risk Level | Recommendation |
|------------|------------|----------------|
| 1-10 | ✅ Low | Simple method, low risk |
| 11-20 | ⚠️ Moderate | Consider refactoring |
| 21-50 | 🔴 High | Should refactor |
| >50 | 💀 Very High | Must refactor immediately |

---

## ✅ Excellent!

No methods with high complexity found. All methods have complexity ≤ 10.

---

## 📈 Complexity Distribution

| Risk Level | Count | Percentage |
|------------|-------|------------|
| ✅ Low (1-10) | 80 | 100.0% |
| ⚠️ Moderate (11-20) | 0 | 0.0% |
| 🔴 High (21-50) | 0 | 0.0% |
| 💀 Very High (>50) | 0 | 0.0% |

---

## 📐 Statistical Analysis

| Metric | Value |
|--------|-------|
| Average Complexity | 1.40 |
| Median Complexity | 1 |
| Maximum Complexity | 9 |

---

## 💡 Recommendations

✅ **Great job!** This module has excellent code quality with no high-complexity methods.

Continue following best practices:
- Keep methods focused on a single responsibility
- Extract complex logic into separate methods
- Use early returns to reduce nesting

---

## 📚 References

- [Cyclomatic Complexity - Wikipedia](https://en.wikipedia.org/wiki/Cyclomatic_complexity)
- [Refactoring Guru - Code Smells](https://refactoring.guru/refactoring/smells)
- [Martin Fowler - Refactoring](https://refactoring.com/)

---

*Report generated by Super Mucca Analyzer 🐮*


<a id="dataobjects-archived-duplicate-ace2804534"></a>

## DataObjects/RatingData archiviata — duplicato morto, usare Datas

Fonte `dataobjects-archived-duplicate.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: DataObjects/RatingData archiviata — duplicato morto, usare Datas
type: decision
tags: [datas, dto, archive, duplicate, naming]
created: 2026-07-14
~~~

</details>

# DataObjects/RatingData rimossa definitivamente

La cartella `app/DataObjects/` e il file `RatingData.php.old` sono stati
**rimossi definitivamente** dal modulo Rating. Conteneva un duplicato morto
(final readonly class RatingData, non estende `Spatie\LaravelData\Data`)
senza nessun utilizzatore nel repo.

## Azione

- Eliminata `Modules/Rating/app/DataObjects/`
- Eliminato `Modules/Rating/app/DataObjects/RatingData.php.old`

## Regola

- Solo `Modules\<M>\Datas\<Nome>Data extends Spatie\LaravelData\Data`.
- Vedi `Modules/UI/docs/datas-not-dtos-convention.md`.


<a id="aliases-removed-0e2821cd70"></a>

## Alias/superseded rimossi

Fonte `digests/aliases-removed.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
~~~

</details>

# Alias/superseded rimossi

Rimossi 1 stub alias/superseded:

- `bmad/roadmap/README.md`


<a id="archive-archived-281745ba60"></a>

## Digest archived

Fonte `digests/archive-archived.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest archived"
type: digest
status: active
qmd: "digest ceiling 100 archive-archived"
~~~

</details>

# Digest archived

Sorgenti fuse da `archived/` (1 file):

- `archived/license.md` — license


<a id="archive-raw-bb1010fc52"></a>

## Digest raw

Fonte `digests/archive-raw.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
~~~

</details>

# Digest raw

Sorgenti fuse da `raw/` (7 file):

- `raw/changelog.md` — Changelog
- `raw/index.md` — Raw Sources: Rating
- `raw/root-import/changelog-1.md` — Changelog
- `raw/root-import/changelog.md` — changelog
- `raw/root-import/license.md` — license
- `raw/root-import/license-1.md` — license-1
- `raw/root-import/changelog-2.md` — Changelog


<a id="archive-root-md-files-0f89cbf4ec"></a>

## Digest root-md-files

Fonte `digests/archive-root-md-files.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest root-md-files"
type: digest
status: active
qmd: "digest ceiling 100 archive-root-md-files"
~~~

</details>

# Digest root-md-files

Sorgenti fuse da `root-md-files/` (2 file):

- `root-md-files/changelog.md` — Changelog
- `root-md-files/license.md` — license


<a id="documenti-condensati-a67bf47cb7"></a>

## Documenti condensati

Fonte `digests/documenti-condensati.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Documenti condensati"
type: digest
status: active
qmd: "documenti condensati tetto 100 md"
~~~

</details>

# Documenti condensati

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show dbcb4ebe806c:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## STUB → 0003-rating-host-export-includes-everything-compila-shows

`adr/0003-xls-fields-grouped-by-type.md` · superseded

SSoT: 0003-rating-host-export-includes-everything-compila-shows.md.
`RatingData::getXlsFieldsGroupedByType()` è `@deprecated`: delega a `getXlsFieldsForYear($anno, $ratingClass)`.
Storico: git.

Nota 2026-11-25: label senza prefisso tipo (vedi ADR 0003 host-export / story 0104).


## Rating Module Roadmap

`bmad/roadmap/README.md` · superseded · 2026-10-07

> "Rating and evaluation system for the Laraxot ecosystem with support for reviews, ratings, and feedback."

**🎯 Vision**

Provide a **flexible rating system** that supports:

- ✅ Multi-entity rating
- ✅ Review collection
- ✅ Rating aggregation
- ✅ Feedback management
- ✅ Rating analytics
- ✅ Anti-fraud measures

**📊 Current Status**

**Overall Progress: 75% Complete**

| Category | Status | Progress |
|----------|--------|----------|
| Rating System | ✅ Complete | 100% |
| Reviews | ✅ Complete | 100% |
| Aggregation | ✅ Complete | 100% |
| Analytics | 🔄 In Progress | 60% | […]


<a id="dove-vive-un-contratto-a3d426c50a"></a>

## Dove vive un contratto: app/Models/Contracts/ o app/Contracts/

Fonte `dove-vive-un-contratto.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Dove vive un contratto: app/Models/Contracts/ o app/Contracts/"
description: "Un contratto che solo un model puo' implementare sta in app/Models/Contracts/. Non e' una preferenza: e' gia' deciso dal contratto stesso, che lo dichiara con @phpstan-require-extends Model."
type: concept
document_type: concept
category: architecture
status: stable
version: 1.0.0
language: it-IT
module: Rating
scope: [repository, modules]
audience: [ai-agents, developers, architects]
tags: [contratti, namespace, convenzione, models, phpstan-require-extends, duplicazione]
created: 2026-09-09
updated: 2026-09-09
qmd: "contratto contract app/Models/Contracts app/Contracts require-extends Model dove vive namespace convenzione RatingContract RatingsFormCallerContract duplicato"
issues:
  - "https://github.com/provtv/module_rating_fila5/issues/27"
discussions:
  - "https://github.com/provtv/module_rating_fila5/discussions/28"
related:
  - ../app/Models/Contracts/RatingContract.php
  - ../app/Contracts/RatingsFormCallerContract.php
  - ./criteri-a-scelta-multipla.md
  - ./stories/5.92.get-ratings-form-schema-nel-trait.story.md
maintainer: Laraxot
license: project-internal
~~~

</details>

# Dove vive un contratto

## La regola, in una riga

**Un contratto che solo un model puo' implementare sta in `app/Models/Contracts/`.
Tutti gli altri in `app/Contracts/`.**

## Il perche': e non e' l'estetica della cartella

Il contratto **dichiara da se'** dove va. Se porta

```php
@phpstan-require-extends Model
```

allora nessuna classe che non sia un model puo' implementarlo: la domanda «dove lo metto»
e' gia' chiusa dal contratto, e metterlo altrove significa scrivere una cosa e archiviarla
come un'altra. Non serve una convenzione da ricordare: serve leggere il file.

Il contrario vale ugualmente: `RatingsFormCallerContract` vive in `app/Contracts/` perche'
chi lo implementa e' una **Page di Filament**, non un model. Metterlo sotto `Models/`
direbbe al lettore di cercare un model che non esiste.

## La logica

Il namespace rispecchia la cartella, e la cartella e' la prima cosa che un umano legge di
un file. `Modules\Rating\Models\Contracts\RatingContract` dice tre cose prima ancora di
aprire il file: e' del modulo Rating, riguarda i model, e' un contratto. Se la seconda e'
falsa, il nome mente: e un nome che mente costa piu' di un file nel posto sbagliato,
perche' viene copiato.

## La convenzione, misurata (2026-09-09)

| | |
|---|---:|
| contratti in `app/Models/Contracts/` | 9 |
| contratti in `app/Contracts/` | 74 |
| **stesso nome in tutte e due le cartelle** | **3** |
| in `app/Contracts/` ma con `@phpstan-require-extends` | 39 |

I nove sotto `Models/Contracts/` sono la convenzione applicata:
`SchedaContract`, `CriteriEsclusioneContract`, `StabiDirigenteContract` (Ptv),
`EnteMatrFieldsContract`, `DateRangeFieldsContract` (Sigma),
`HasRatingContract`, `RatingContract` (Rating),
`HasTranslationsContract` (Lang), `ActivityRecorderContract` (Activity).

### I tre duplicati sono difetti veri, e due sono nello stesso modulo

```
Modules/Activity/app/Contracts/ActivityRecorderContract.php
Modules/Activity/app/Models/Contracts/ActivityRecorderContract.php

Modules/Ptv/app/Contracts/StabiDirigenteContract.php
Modules/Ptv/app/Models/Contracts/StabiDirigenteContract.php
```

Due interfacce con lo stesso nome nello stesso modulo: chi importa sceglie a caso, e le due
divergono. Vanno unificate, ognuna nella story del proprio modulo.

Il terzo: `Ptv\Models\Contracts\SchedaContract` contro `Sigma\Contracts\SchedaContract` -
sono moduli diversi e potrebbero essere due concetti diversi: va guardato, non risolto per
analogia.

### I 39 sono debito che NON si sana con uno script

`app/Contracts/` contiene 39 file con `@phpstan-require-extends`, e fra questi c'e'
`Xot\Contracts\UserContract`, che ha centinaia di consumatori in tutto il monorepo.
Spostarli sarebbe un rename di namespace di massa: costo enorme, guadagno nullo, e il repo
vieta le riscritture di massa proprio per questo.

**La regola vale per i contratti nuovi.** I 39 restano dove sono finche' qualcuno non
tocca quel file per altri motivi.

## La filosofia

Un contratto e' una **promessa ristretta**: dice il minimo che serve a chi chiama, e nasconde
tutto il resto. `RatingContract` esiste perche' sei moduli hanno la loro `Models\Rating`, su
**connessioni diverse**: chi costruisce un campo di form non deve sapere quale ha in mano.

Da questo discende dove vive: se la promessa e' «sono un model con queste proprieta'», la
promessa e' *sui model*, e sta con loro.

## La politica

Chi crea un contratto decide per tutti quelli che lo importeranno. Quindi:

- **si cerca prima** se esiste gia': il 2026-09-09 due sessioni hanno creato due
  `RatingContract` a 52 secondi di distanza, uno in ciascuna cartella;
- **si fonde, non si scarta**: quello «perdente» aveva due cose vere che all'altro
  mancavano (`getLabel()` e l'estensione di `HasRecursiveRelationshipsContract`), ed e'
  finito nel contratto unico;
- **si dichiara nella story** del modulo owner, con issue e discussion nella repo del file.

## La religione

`@phpstan-require-extends Model` non e' un'annotazione decorativa: e' la **prova** che il
contratto e' di un model. Se c'e', la cartella e' `Models/Contracts/`. Se non c'e' ed e'
impossibile implementarlo senza essere un model, l'annotazione manca e va aggiunta: non e'
un caso limite, e' un contratto scritto male.

## Lo zen

La cartella giusta e' quella dove chi cerca guarda per primo. Non si decide chiedendosi
«dove lo metto», ma «dove lo cerchera' chi non sa che esiste».

## Come si controlla

```bash
cd laravel
# contratti di model finiti nella cartella sbagliata
grep -rln 'require-extends' --include='*.php' Modules/*/app/Contracts/

# stesso nome nelle due cartelle, dentro lo stesso modulo
for m in Modules/*/; do
  comm -12 \
    <(ls "$m"app/Contracts/*.php 2>/dev/null | xargs -r -n1 basename | sort) \
    <(ls "$m"app/Models/Contracts/*.php 2>/dev/null | xargs -r -n1 basename | sort)
done
```


<a id="dry-kiss-analysis-91afb28b93"></a>

## 🐄 DRY & KISS Analysis - Rating

Fonte `dry-kiss-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "🐄 DRY & KISS Analysis - Rating"
type: concept
tags: [dry, kiss, analysis, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry kiss analysis"
related:
  - "./duplicate-methods-analysis.md"
status: draft
~~~

</details>

# 🐄 DRY & KISS Analysis - Rating

**Data:** 2025-10-15 | **Status:** ✅

## 📊 Struttura
Models: 8 | Resources: 2 | Actions: 3 | Docs: 15

## 🎯 Score: 9/10 🟢 **ECCELLENTE**

## ✅ PERFETTO
- BaseModel: GIÀ ottimizzato ⭐
- Minimal & focused ⭐
- Docs minime (15) ⭐

## ⚠️ MIGLIORAMENTI MINIMI
Resources (2): Helpers (~40 LOC)

**Status:** 🟢 **ECCELLENTE**


<a id="duplicate-methods-analysis-2ce5b65c3c"></a>

## Analisi Metodi Duplicati - Modulo Rating

Fonte `duplicate-methods-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Metodi Duplicati - Modulo Rating"
type: concept
tags: [duplicate, methods, analysis, rating, legacy]
created: 2026-07-14
updated: 2026-08-02
qmd: "duplicate methods analysis"
related:
  - "./duplicate_methods.md"
status: draft
~~~

</details>

# Analisi Metodi Duplicati - Modulo Rating

> ⚠️ **Note**: Questo documento contiene riferimenti a moduli legacy (LegacyDomain) non più presenti nel progetto. Tali riferimenti sono conservati per storicità ma non influiscono sulla validità dell'analisi dei moduli attuali.

**Data Generazione**: 2025-10-15 06:41:17
**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Rating** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 1 |
| **Interface** | 4 |
| **Altro** | 1 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `user`

**Tipo Refactoring**: `BaseClass` | **Complessità**: 🟡 Medium | **Confidenza**: ⚠️ 63%

**Trovato in  file22 file**:

- `extends::user` - [Modules/Activity/app/Models/Activity.php:97](Modules/Activity/app/Models/Activity.php) (Modulo: Activity)
- `Article::user` - [Modules/Blog/app/Models/Article.php:393](Modules/Blog/app/Models/Article.php) (Modulo: Blog)
- `Comment::user` - [Modules/Blog/app/Models/Comment.php:102](Modules/Blog/app/Models/Comment.php) (Modulo: Blog)
- `Activity::user` - [Modules/LegacyDomain/app/Models/Activity.php:58](Modules/LegacyDomain/app/Models/Activity.php) (Modulo: LegacyDomain)
- `PushSubscription::user` - [Modules/LegacyDomain/app/Models/PushSubscription.php:64](Modules/LegacyDomain/app/Models/PushSubscription.php) (Modulo: LegacyDomain)
- `Ticket::user` - [Modules/LegacyDomain/app/Models/Ticket.php:572](Modules/LegacyDomain/app/Models/Ticket.php) (Modulo: LegacyDomain)
- `TicketActivity::user` - [Modules/LegacyDomain/app/Models/TicketActivity.php:78](Modules/LegacyDomain/app/Models/TicketActivity.php) (Modulo: LegacyDomain)
- `TicketComment::user` - [Modules/LegacyDomain/app/Models/TicketComment.php:68](Modules/LegacyDomain/app/Models/TicketComment.php) (Modulo: LegacyDomain)
- `TicketHour::user` - [Modules/LegacyDomain/app/Models/TicketHour.php:62](Modules/LegacyDomain/app/Models/TicketHour.php) (Modulo: LegacyDomain)
- `TicketSubscriber::user` - [Modules/LegacyDomain/app/Models/TicketSubscriber.php:51](Modules/LegacyDomain/app/Models/TicketSubscriber.php) (Modulo: LegacyDomain)
- `TaskComment::user` - [Modules/Job/app/Models/TaskComment.php:70](Modules/Job/app/Models/TaskComment.php) (Modulo: Job)
- `RatingMorph::user` - [Modules/Rating/app/Models/RatingMorph.php:104](Modules/Rating/app/Models/RatingMorph.php)
- `AuthenticationLog::user` - [Modules/User/app/Models/AuthenticationLog.php:74](Modules/User/app/Models/AuthenticationLog.php) (Modulo: User)
- `Device::user` - [Modules/User/app/Models/Device.php:50](Modules/User/app/Models/Device.php) (Modulo: User)
- `DeviceUser::user` - [Modules/User/app/Models/DeviceUser.php:79](Modules/User/app/Models/DeviceUser.php) (Modulo: User)
- `Membership::user` - [Modules/User/app/Models/Membership.php:57](Modules/User/app/Models/Membership.php) (Modulo: User)
- `OauthAccessToken::user` - [Modules/User/app/Models/OauthAccessToken.php:69](Modules/User/app/Models/OauthAccessToken.php) (Modulo: User)
- `OauthClient::user` - [Modules/User/app/Models/OauthClient.php:76](Modules/User/app/Models/OauthClient.php) (Modulo: User)
- `SocialiteUser::user` - [Modules/User/app/Models/SocialiteUser.php:52](Modules/User/app/Models/SocialiteUser.php) (Modulo: User)
- `TeamPermission::user` - [Modules/User/app/Models/TeamPermission.php:62](Modules/User/app/Models/TeamPermission.php) (Modulo: User)
- `TeamUser::user` - [Modules/User/app/Models/TeamUser.php:46](Modules/User/app/Models/TeamUser.php) (Modulo: User)
- `TenantUser::user` - [Modules/User/app/Models/TenantUser.php:47](Modules/User/app/Models/TenantUser.php) (Modulo: User)

**Signature**:
```php
public function user(): BelongsTo
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (22 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Struttura gerarchica chiara
- Possibilità di override controllato

##### ⚠️ Rischi e Considerazioni

- Richiede testing approfondito
- Possibili dipendenze nascoste
- Confidenza non ottimale - verificare manualmente
- Accoppiamento gerarchico tra moduli
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Valutare attentamente** - Analizzare le implementazioni specifiche prima di procedere.

---

### 2. Metodo: `casts`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file105 file**:

- `BaseModel::casts` - [Modules/Activity/app/Models/BaseModel.php:56](Modules/Activity/app/Models/BaseModel.php) (Modulo: Activity)
- `Article::casts` - [Modules/Blog/app/Models/Article.php:273](Modules/Blog/app/Models/Article.php) (Modulo: Blog)
- `Banner::casts` - [Modules/Blog/app/Models/Banner.php:196](Modules/Blog/app/Models/Banner.php) (Modulo: Blog)
- `BaseModel::casts` - [Modules/Blog/app/Models/BaseModel.php:65](Modules/Blog/app/Models/BaseModel.php) (Modulo: Blog)
- `BaseMorphPivot::casts` - [Modules/Blog/app/Models/BaseMorphPivot.php:57](Modules/Blog/app/Models/BaseMorphPivot.php) (Modulo: Blog)
- `BasePivot::casts` - [Modules/Blog/app/Models/BasePivot.php:51](Modules/Blog/app/Models/BasePivot.php) (Modulo: Blog)
- `BaseTreeModel::casts` - [Modules/Blog/app/Models/BaseTreeModel.php:55](Modules/Blog/app/Models/BaseTreeModel.php) (Modulo: Blog)
- `Category::casts` - [Modules/Blog/app/Models/Category.php:200](Modules/Blog/app/Models/Category.php) (Modulo: Blog)
- `Menu::casts` - [Modules/Blog/app/Models/Menu.php:148](Modules/Blog/app/Models/Menu.php) (Modulo: Blog)
- `Taggable::casts` - [Modules/Blog/app/Models/Taggable.php:135](Modules/Blog/app/Models/Taggable.php) (Modulo: Blog)
- `Attachment::casts` - [Modules/Cms/app/Models/Attachment.php:144](Modules/Cms/app/Models/Attachment.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Cms/app/Models/BaseModel.php:60](Modules/Cms/app/Models/BaseModel.php) (Modulo: Cms)
- `BaseModelLang::casts` - [Modules/Cms/app/Models/BaseModelLang.php:58](Modules/Cms/app/Models/BaseModelLang.php) (Modulo: Cms)
- `BaseMorphPivot::casts` - [Modules/Cms/app/Models/BaseMorphPivot.php:56](Modules/Cms/app/Models/BaseMorphPivot.php) (Modulo: Cms)
- `BasePivot::casts` - [Modules/Cms/app/Models/BasePivot.php:52](Modules/Cms/app/Models/BasePivot.php) (Modulo: Cms)
- `BaseTreeModel::casts` - [Modules/Cms/app/Models/BaseTreeModel.php:163](Modules/Cms/app/Models/BaseTreeModel.php) (Modulo: Cms)
- `Menu::casts` - [Modules/Cms/app/Models/Menu.php:190](Modules/Cms/app/Models/Menu.php) (Modulo: Cms)
- `Page::casts` - [Modules/Cms/app/Models/Page.php:123](Modules/Cms/app/Models/Page.php) (Modulo: Cms)
- `PageContent::casts` - [Modules/Cms/app/Models/PageContent.php:104](Modules/Cms/app/Models/PageContent.php) (Modulo: Cms)
- `Section::casts` - [Modules/Cms/app/Models/Section.php:84](Modules/Cms/app/Models/Section.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Comment/app/Models/BaseModel.php:44](Modules/Comment/app/Models/BaseModel.php) (Modulo: Comment)
- `BaseMorphPivot::casts` - [Modules/Comment/app/Models/BaseMorphPivot.php:54](Modules/Comment/app/Models/BaseMorphPivot.php) (Modulo: Comment)
- `BasePivot::casts` - [Modules/Comment/app/Models/BasePivot.php:41](Modules/Comment/app/Models/BasePivot.php) (Modulo: Comment)
- `Activity::casts` - [Modules/LegacyDomain/app/Models/Activity.php:50](Modules/LegacyDomain/app/Models/Activity.php) (Modulo: LegacyDomain)
- `BaseModel::casts` - [Modules/LegacyDomain/app/Models/BaseModel.php:47](Modules/LegacyDomain/app/Models/BaseModel.php) (Modulo: LegacyDomain)
- `BasePivot::casts` - [Modules/LegacyDomain/app/Models/BasePivot.php:49](Modules/LegacyDomain/app/Models/BasePivot.php) (Modulo: LegacyDomain)
- `Category::casts` - [Modules/LegacyDomain/app/Models/Category.php:117](Modules/LegacyDomain/app/Models/Category.php) (Modulo: LegacyDomain)
- `Faq::casts` - [Modules/LegacyDomain/app/Models/Faq.php:63](Modules/LegacyDomain/app/Models/Faq.php) (Modulo: LegacyDomain)
- `FaqCategory::casts` - [Modules/LegacyDomain/app/Models/FaqCategory.php:67](Modules/LegacyDomain/app/Models/FaqCategory.php) (Modulo: LegacyDomain)
- `PushSubscription::casts` - [Modules/LegacyDomain/app/Models/PushSubscription.php:58](Modules/LegacyDomain/app/Models/PushSubscription.php) (Modulo: LegacyDomain)
- `Ticket::casts` - [Modules/LegacyDomain/app/Models/Ticket.php:188](Modules/LegacyDomain/app/Models/Ticket.php) (Modulo: LegacyDomain)
- `TicketCategory::casts` - [Modules/LegacyDomain/app/Models/TicketCategory.php:51](Modules/LegacyDomain/app/Models/TicketCategory.php) (Modulo: LegacyDomain)
- `BaseModel::casts` - [Modules/Gdpr/app/Models/BaseModel.php:58](Modules/Gdpr/app/Models/BaseModel.php) (Modulo: Gdpr)
- `BaseMorphPivot::casts` - [Modules/Gdpr/app/Models/BaseMorphPivot.php:67](Modules/Gdpr/app/Models/BaseMorphPivot.php) (Modulo: Gdpr)
- `BasePivot::casts` - [Modules/Gdpr/app/Models/BasePivot.php:47](Modules/Gdpr/app/Models/BasePivot.php) (Modulo: Gdpr)
- `Address::casts` - [Modules/Geo/app/Models/Address.php:190](Modules/Geo/app/Models/Address.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Geo/app/Models/BaseModel.php:59](Modules/Geo/app/Models/BaseModel.php) (Modulo: Geo)
- `BaseMorphPivot::casts` - [Modules/Geo/app/Models/BaseMorphPivot.php:59](Modules/Geo/app/Models/BaseMorphPivot.php) (Modulo: Geo)
- `BasePivot::casts` - [Modules/Geo/app/Models/BasePivot.php:45](Modules/Geo/app/Models/BasePivot.php) (Modulo: Geo)
- `Comune::casts` - [Modules/Geo/app/Models/Comune.php:131](Modules/Geo/app/Models/Comune.php) (Modulo: Geo)
- `Locality::casts` - [Modules/Geo/app/Models/Locality.php:53](Modules/Geo/app/Models/Locality.php) (Modulo: Geo)
- `Location::casts` - [Modules/Geo/app/Models/Location.php:89](Modules/Geo/app/Models/Location.php) (Modulo: Geo)
- `Place::casts` - [Modules/Geo/app/Models/Place.php:117](Modules/Geo/app/Models/Place.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Job/app/Models/BaseModel.php:74](Modules/Job/app/Models/BaseModel.php) (Modulo: Job)
- `BaseMorphPivot::casts` - [Modules/Job/app/Models/BaseMorphPivot.php:56](Modules/Job/app/Models/BaseMorphPivot.php) (Modulo: Job)
- `Export::casts` - [Modules/Job/app/Models/Export.php:77](Modules/Job/app/Models/Export.php) (Modulo: Job)
- `FailedImportRow::casts` - [Modules/Job/app/Models/FailedImportRow.php:81](Modules/Job/app/Models/FailedImportRow.php) (Modulo: Job)
- `FailedJob::casts` - [Modules/Job/app/Models/FailedJob.php:81](Modules/Job/app/Models/FailedJob.php) (Modulo: Job)
- `Import::casts` - [Modules/Job/app/Models/Import.php:120](Modules/Job/app/Models/Import.php) (Modulo: Job)
- `Job::casts` - [Modules/Job/app/Models/Job.php:134](Modules/Job/app/Models/Job.php) (Modulo: Job)
- `JobBatch::casts` - [Modules/Job/app/Models/JobBatch.php:182](Modules/Job/app/Models/JobBatch.php) (Modulo: Job)
- `JobManager::casts` - [Modules/Job/app/Models/JobManager.php:163](Modules/Job/app/Models/JobManager.php) (Modulo: Job)
- `Result::casts` - [Modules/Job/app/Models/Result.php:111](Modules/Job/app/Models/Result.php) (Modulo: Job)
- `Schedule::casts` - [Modules/Job/app/Models/Schedule.php:209](Modules/Job/app/Models/Schedule.php) (Modulo: Job)
- `ScheduleHistory::casts` - [Modules/Job/app/Models/ScheduleHistory.php:129](Modules/Job/app/Models/ScheduleHistory.php) (Modulo: Job)
- `Task::casts` - [Modules/Job/app/Models/Task.php:355](Modules/Job/app/Models/Task.php) (Modulo: Job)
- `TaskComment::casts` - [Modules/Job/app/Models/TaskComment.php:57](Modules/Job/app/Models/TaskComment.php) (Modulo: Job)
- `BaseModel::casts` - [Modules/Lang/app/Models/BaseModel.php:63](Modules/Lang/app/Models/BaseModel.php) (Modulo: Lang)
- `BaseModelLang::casts` - [Modules/Lang/app/Models/BaseModelLang.php:71](Modules/Lang/app/Models/BaseModelLang.php) (Modulo: Lang)
- `BaseMorphPivot::casts` - [Modules/Lang/app/Models/BaseMorphPivot.php:55](Modules/Lang/app/Models/BaseMorphPivot.php) (Modulo: Lang)
- `Post::casts` - [Modules/Lang/app/Models/Post.php:292](Modules/Lang/app/Models/Post.php) (Modulo: Lang)
- `TranslationFile::casts` - [Modules/Lang/app/Models/TranslationFile.php:90](Modules/Lang/app/Models/TranslationFile.php) (Modulo: Lang)
- `BaseModel::casts` - [Modules/Media/app/Models/BaseModel.php:61](Modules/Media/app/Models/BaseModel.php) (Modulo: Media)
- `Media::casts` - [Modules/Media/app/Models/Media.php:340](Modules/Media/app/Models/Media.php) (Modulo: Media)
- `BaseModel::casts` - [Modules/Notify/app/Models/BaseModel.php:60](Modules/Notify/app/Models/BaseModel.php) (Modulo: Notify)
- `BaseMorphPivot::casts` - [Modules/Notify/app/Models/BaseMorphPivot.php:56](Modules/Notify/app/Models/BaseMorphPivot.php) (Modulo: Notify)
- `BasePivot::casts` - [Modules/Notify/app/Models/BasePivot.php:52](Modules/Notify/app/Models/BasePivot.php) (Modulo: Notify)
- `Contact::casts` - [Modules/Notify/app/Models/Contact.php:179](Modules/Notify/app/Models/Contact.php) (Modulo: Notify)
- `MailTemplate::casts` - [Modules/Notify/app/Models/MailTemplate.php:100](Modules/Notify/app/Models/MailTemplate.php) (Modulo: Notify)
- `MailTemplateLog::casts` - [Modules/Notify/app/Models/MailTemplateLog.php:68](Modules/Notify/app/Models/MailTemplateLog.php) (Modulo: Notify)
- `MailTemplateVersion::casts` - [Modules/Notify/app/Models/MailTemplateVersion.php:132](Modules/Notify/app/Models/MailTemplateVersion.php) (Modulo: Notify)
- `Notification::casts` - [Modules/Notify/app/Models/Notification.php:114](Modules/Notify/app/Models/Notification.php) (Modulo: Notify)
- `NotificationLog::casts` - [Modules/Notify/app/Models/NotificationLog.php:83](Modules/Notify/app/Models/NotificationLog.php) (Modulo: Notify)
- `NotificationTemplate::casts` - [Modules/Notify/app/Models/NotificationTemplate.php:120](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)
- `NotificationTemplateVersion::casts` - [Modules/Notify/app/Models/NotificationTemplateVersion.php:67](Modules/Notify/app/Models/NotificationTemplateVersion.php) (Modulo: Notify)
- `NotifyTheme::casts` - [Modules/Notify/app/Models/NotifyTheme.php:186](Modules/Notify/app/Models/NotifyTheme.php) (Modulo: Notify)
- `BaseModel::casts` - [Modules/Rating/app/Models/BaseModel.php:55](Modules/Rating/app/Models/BaseModel.php)
- `BaseMorphPivot::casts` - [Modules/Rating/app/Models/BaseMorphPivot.php:59](Modules/Rating/app/Models/BaseMorphPivot.php)
- `Rating::casts` - [Modules/Rating/app/Models/Rating.php:132](Modules/Rating/app/Models/Rating.php)
- `BaseModel::casts` - [Modules/Tenant/app/Models/BaseModel.php:61](Modules/Tenant/app/Models/BaseModel.php) (Modulo: Tenant)
- `Tenant::casts` - [Modules/Tenant/app/Models/Tenant.php:93](Modules/Tenant/app/Models/Tenant.php) (Modulo: Tenant)
- `TestSushiModel::casts` - [Modules/Tenant/app/Models/TestSushiModel.php:127](Modules/Tenant/app/Models/TestSushiModel.php) (Modulo: Tenant)
- `name::casts` - [Modules/User/app/Models/Authentication.php:74](Modules/User/app/Models/Authentication.php) (Modulo: User)
- `AuthenticationLog::casts` - [Modules/User/app/Models/AuthenticationLog.php:62](Modules/User/app/Models/AuthenticationLog.php) (Modulo: User)
- `BaseModel::casts` - [Modules/User/app/Models/BaseModel.php:58](Modules/User/app/Models/BaseModel.php) (Modulo: User)
- `BaseMorphPivot::casts` - [Modules/User/app/Models/BaseMorphPivot.php:65](Modules/User/app/Models/BaseMorphPivot.php) (Modulo: User)
- `BasePivot::casts` - [Modules/User/app/Models/BasePivot.php:49](Modules/User/app/Models/BasePivot.php) (Modulo: User)
- `BaseProfile::casts` - [Modules/User/app/Models/BaseProfile.php:169](Modules/User/app/Models/BaseProfile.php) (Modulo: User)
- `BaseUser::casts` - [Modules/User/app/Models/BaseUser.php:85](Modules/User/app/Models/BaseUser.php) (Modulo: User)
- `BaseUuidModel::casts` - [Modules/User/app/Models/BaseUuidModel.php:59](Modules/User/app/Models/BaseUuidModel.php) (Modulo: User)
- `Device::casts` - [Modules/User/app/Models/Device.php:60](Modules/User/app/Models/Device.php) (Modulo: User)
- `DeviceUser::casts` - [Modules/User/app/Models/DeviceUser.php:100](Modules/User/app/Models/DeviceUser.php) (Modulo: User)
- `ModelHasRole::casts` - [Modules/User/app/Models/ModelHasRole.php:75](Modules/User/app/Models/ModelHasRole.php) (Modulo: User)
- `Notification::casts` - [Modules/User/app/Models/Notification.php:80](Modules/User/app/Models/Notification.php) (Modulo: User)
- `OauthAccessToken::casts` - [Modules/User/app/Models/OauthAccessToken.php:57](Modules/User/app/Models/OauthAccessToken.php) (Modulo: User)
- `OauthClient::casts` - [Modules/User/app/Models/OauthClient.php:62](Modules/User/app/Models/OauthClient.php) (Modulo: User)
- `PermissionRole::casts` - [Modules/User/app/Models/PermissionRole.php:53](Modules/User/app/Models/PermissionRole.php) (Modulo: User)
- `SocialProvider::casts` - [Modules/User/app/Models/SocialProvider.php:105](Modules/User/app/Models/SocialProvider.php) (Modulo: User)
- `Team::casts` - [Modules/User/app/Models/Team.php:34](Modules/User/app/Models/Team.php) (Modulo: User)
- `Tenant::casts` - [Modules/User/app/Models/Tenant.php:45](Modules/User/app/Models/Tenant.php) (Modulo: User)
- `BaseExtra::casts` - [Modules/Xot/app/Models/BaseExtra.php:80](Modules/Xot/app/Models/BaseExtra.php) (Modulo: Xot)
- `BaseModel::casts` - [Modules/Xot/app/Models/BaseModel.php:55](Modules/Xot/app/Models/BaseModel.php) (Modulo: Xot)
- `BaseMorphPivot::casts` - [Modules/Xot/app/Models/BaseMorphPivot.php:99](Modules/Xot/app/Models/BaseMorphPivot.php) (Modulo: Xot)
- `Log::casts` - [Modules/Xot/app/Models/Log.php:91](Modules/Xot/app/Models/Log.php) (Modulo: Xot)
- `Module::casts` - [Modules/Xot/app/Models/Module.php:81](Modules/Xot/app/Models/Module.php) (Modulo: Xot)

**Signature**:
```php
protected function casts(): array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (105 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 3. Metodo: `registerMediaConversions`

**Tipo Refactoring**: `Pattern` | **Complessità**: 🔴 High | **Confidenza**: ❌ 33%

**Trovato in  file3 file**:

- `Banner::registerMediaConversions` - [Modules/Blog/app/Models/Banner.php:152](Modules/Blog/app/Models/Banner.php) (Modulo: Blog)
- `TemporaryUpload::registerMediaConversions` - [Modules/Media/app/Models/TemporaryUpload.php:169](Modules/Media/app/Models/TemporaryUpload.php) (Modulo: Media)
- `Rating::registerMediaConversions` - [Modules/Rating/app/Models/Rating.php:183](Modules/Rating/app/Models/Rating.php)

**Signature**:
```php
public function registerMediaConversions(?Media $media = null): void
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (3 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli

##### ⚠️ Rischi e Considerazioni

- Complessità elevata del refactoring
- Possibili breaking changes
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 4. Metodo: `model`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file3 file**:

- `Address::model` - [Modules/Geo/app/Models/Address.php:204](Modules/Geo/app/Models/Address.php) (Modulo: Geo)
- `RatingMorph::model` - [Modules/Rating/app/Models/RatingMorph.php:118](Modules/Rating/app/Models/RatingMorph.php)
- `TenantService::model` - [Modules/Tenant/app/Services/TenantService.php:287](Modules/Tenant/app/Services/TenantService.php) (Modulo: Tenant)

**Signature**:
```php
public function model(): MorphTo
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (3 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 5. Metodo: `scopeWithExtraAttributes`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file3 file**:

- `Rating::scopeWithExtraAttributes` - [Modules/Rating/app/Models/Rating.php:164](Modules/Rating/app/Models/Rating.php)
- `BaseProfile::scopeWithExtraAttributes` - [Modules/User/app/Models/BaseProfile.php:107](Modules/User/app/Models/BaseProfile.php) (Modulo: User)
- `BaseExtra::scopeWithExtraAttributes` - [Modules/Xot/app/Models/BaseExtra.php:66](Modules/Xot/app/Models/BaseExtra.php) (Modulo: Xot)

**Signature**:
```php
public function scopeWithExtraAttributes(Builder $query): Builder
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (3 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

### 6. Metodo: `profile`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 25%

**Trovato in  file4 file**:

- `Ticket::profile` - [Modules/LegacyDomain/app/Models/Ticket.php:562](Modules/LegacyDomain/app/Models/Ticket.php) (Modulo: LegacyDomain)
- `RatingMorph::profile` - [Modules/Rating/app/Models/RatingMorph.php:111](Modules/Rating/app/Models/RatingMorph.php)
- `BaseUser::profile` - [Modules/User/app/Models/BaseUser.php:243](Modules/User/app/Models/BaseUser.php) (Modulo: User)
- `DeviceUser::profile` - [Modules/User/app/Models/DeviceUser.php:90](Modules/User/app/Models/DeviceUser.php) (Modulo: User)

**Signature**:
```php
public function profile(): BelongsTo
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (4 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---


---

## Legenda

### Tipo di Refactoring

- **Trait**: Metodi con implementazione identica o molto simile
- **Base Class**: Metodi con logica comune ma implementazioni variabili
- **Interface**: Metodi con stessa signature ma implementazioni diverse
- **Pattern**: Metodi che seguono pattern simili ma richiedono analisi più approfondita

### Complessità di Refactoring

- **Low**: Refactoring semplice, basso rischio
- **Medium**: Refactoring moderato, richiede test accurati
- **High**: Refactoring complesso, richiede analisi approfondita

### Percentuale di Confidenza

Indica quanto è probabile che il refactoring sia vantaggioso:
- **90-100%**: Altamente raccomandato
- **70-89%**: Raccomandato
- **50-69%**: Valutare caso per caso
- **< 50%**: Richiede analisi dettagliata


<a id="duplicate-methods-report-d6ff6cdb6d"></a>

## Report: Metodi con nome duplicato nei moduli e nei temi

Fonte `duplicate-methods-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Report: Metodi con nome duplicato nei moduli e nei temi"
type: guide
tags: [duplicate, methods, report, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "duplicate methods report"
related:
  - "./filament-version.md"
status: draft
~~~

</details>

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |
| 146 | `getHeaderActions` |
| 144 | `setUp` |
| 130 | `casts` |
| 124 | `update` |
| 117 | `getInfolistSchema` |
| 116 | `getPages` |
| 115 | `delete` |
| 113 | `create` |
| 107 | `viewAny` |
| 105 | `view` |
|  94 | `handle` |
|  87 | `toArray` |
|  86 | `mount` |
|  79 | `restore` |
|  74 | `getDefaultName` |
|  71 | `getTableFilters` |
|  69 | `make` |
|  68 | `run` |
|  64 | `fromArray` |
|  54 | `render` |
|  53 | `getEloquentQuery` |
|  34 | `configureEmailVerification` |
|  30 | `table` |
|  29 | `getForms` |
|  25 | `getModel` |
|  23 | `getLabel` |
|  22 | `getTableHeaderActions` |
|  22 | `fillForms` |
|  22 | `boot` |
|  21 | `save` |

### Osservazioni
1. **Metodi di ciclo di vita diEloquent/Doctrine** (`up`, `down`, `boot`, `__construct`) sono presenti in quasi tutti i modelli e le classi di migrazione; la loro abbondanza è prevista dal design del framework Laravel.
2. **Metodi di query e risposta** (`getFormSchema`, `getTableSchema`, `getRelations`) compaiono frequentemente nelle classi di repository e dei controller, riflettendo un modello di “*builder*” riutilizzabile.
3. Alcuni metodi come `definition`, `execute` e `handle` sono usati internamente da Laravel per definire comandi Artisan e per la gestione di eventi; la loro presenza multipla è intenzionale.
4. Metodi più specifici del dominio (es. `up`, `down` nelle migrazioni, `mount` nei componenti Livewire, `restore` nelle classi di recupero) mostrano una distribuzione regolare ma non emergono duplicati *inaspettati* al di fuori della struttura di Laravel.

## Conclusioni
- Non sono emersi **metodi con nome duplicato** che violino le convenzioni di Laravel; tutti i nomi ricorrenti sono parte integrante dell’architettura del framework.
- La presenza multipla di metodi come `up`, `definition` e `execute` è **prevista** e non indica errori di progettazione.
- Per future revisioni del codice, potrebbe essere utile:
  1. **Documentare** le classi che sovrascrivono metodi Laravel con intenti specifici, aggiungendo commenti esplicativi.
  2. **Rinominare** eventuali metodi custom che coincidentalmente condividono nomi generici di Laravel per evitare ambiguità (es.: `up` potrebbe essere stato scelto come nome custom in qualche modulo; verificare se necessario).
  3. **Implementare** un piccolo script di linting che evidenzi override non documentati di metodi del nucleo.

## Allegati
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="duplicate-methods-dbc530d328"></a>

## Metodi duplicati: Rating

Fonte `duplicate-methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Metodi duplicati: Rating"
type: guide
tags: [duplicate, methods, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "duplicate methods"
related:
  - "./duplicate_methods_report.md"
status: draft
~~~

</details>

# Metodi duplicati: Rating

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **79**
- Metodi duplicati trovati: **35**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `getTableColumns` | 6 | candidato a trait/helper |
| `up` | 5 | candidato a trait/helper |
| `getFormSchema` | 4 | candidato a trait/helper |
| `ratings` | 4 | candidato a trait/helper |
| `casts` | 3 | candidato a trait/helper |
| `create` | 3 | candidato a trait/helper |
| `execute` | 3 | candidato a trait/helper |
| `getActions` | 3 | candidato a trait/helper |
| `run` | 3 | candidato a trait/helper |
| `__construct` | 2 | possibile duplicazione |
| `delete` | 2 | possibile duplicazione |
| `dislikedBy` | 2 | possibile duplicazione |
| `down` | 2 | possibile duplicazione |
| `forceDelete` | 2 | possibile duplicazione |
| `fromArray` | 2 | possibile duplicazione |
| `getInfolistSchema` | 2 | possibile duplicazione |
| `getLabel` | 2 | possibile duplicazione |
| `getMyRatingAttribute` | 2 | possibile duplicazione |
| `getPages` | 2 | possibile duplicazione |
| `getRatingsAvgAttribute` | 2 | possibile duplicazione |

... altri 15 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


<a id="duplicate-methods-c6d1b33d8d"></a>

## duplicate methods

Fonte `duplicate_methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods"
issues: []
discussions: []
status: superseded
superseded_by: duplicate-methods.md
~~~

</details>

# Metodi duplicati: Rating

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **79**
- Metodi duplicati trovati: **35**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `getTableColumns` | 6 | candidato a trait/helper |
| `up` | 5 | candidato a trait/helper |
| `getFormSchema` | 4 | candidato a trait/helper |
| `ratings` | 4 | candidato a trait/helper |
| `casts` | 3 | candidato a trait/helper |
| `create` | 3 | candidato a trait/helper |
| `execute` | 3 | candidato a trait/helper |
| `getActions` | 3 | candidato a trait/helper |
| `run` | 3 | candidato a trait/helper |
| `__construct` | 2 | possibile duplicazione |
| `delete` | 2 | possibile duplicazione |
| `dislikedBy` | 2 | possibile duplicazione |
| `down` | 2 | possibile duplicazione |
| `forceDelete` | 2 | possibile duplicazione |
| `fromArray` | 2 | possibile duplicazione |
| `getInfolistSchema` | 2 | possibile duplicazione |
| `getLabel` | 2 | possibile duplicazione |
| `getMyRatingAttribute` | 2 | possibile duplicazione |
| `getPages` | 2 | possibile duplicazione |
| `getRatingsAvgAttribute` | 2 | possibile duplicazione |

... altri 15 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


<a id="duplicate-methods-report-df117a1fe3"></a>

## duplicate methods report

Fonte `duplicate_methods_report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods report"
issues: []
discussions: []
status: superseded
superseded_by: duplicate-methods-report.md
~~~

</details>

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |
| 146 | `getHeaderActions` |
| 144 | `setUp` |
| 130 | `casts` |
| 124 | `update` |
| 117 | `getInfolistSchema` |
| 116 | `getPages` |
| 115 | `delete` |
| 113 | `create` |
| 107 | `viewAny` |
| 105 | `view` |
|  94 | `handle` |
|  87 | `toArray` |
|  86 | `mount` |
|  79 | `restore` |
|  74 | `getDefaultName` |
|  71 | `getTableFilters` |
|  69 | `make` |
|  68 | `run` |
|  64 | `fromArray` |
|  54 | `render` |
|  53 | `getEloquentQuery` |
|  34 | `configureEmailVerification` |
|  30 | `table` |
|  29 | `getForms` |
|  25 | `getModel` |
|  23 | `getLabel` |
|  22 | `getTableHeaderActions` |
|  22 | `fillForms` |
|  22 | `boot` |
|  21 | `save` |

### Osservazioni
1. **Metodi di ciclo di vita diEloquent/Doctrine** (`up`, `down`, `boot`, `__construct`) sono presenti in quasi tutti i modelli e le classi di migrazione; la loro abbondanza è prevista dal design del framework Laravel.
2. **Metodi di query e risposta** (`getFormSchema`, `getTableSchema`, `getRelations`) compaiono frequentemente nelle classi di repository e dei controller, riflettendo un modello di “*builder*” riutilizzabile.
3. Alcuni metodi come `definition`, `execute` e `handle` sono usati internamente da Laravel per definire comandi Artisan e per la gestione di eventi; la loro presenza multipla è intenzionale.
4. Metodi più specifici del dominio (es. `up`, `down` nelle migrazioni, `mount` nei componenti Livewire, `restore` nelle classi di recupero) mostrano una distribuzione regolare ma non emergono duplicati *inaspettati* al di fuori della struttura di Laravel.

## Conclusioni
- Non sono emersi **metodi con nome duplicato** che violino le convenzioni di Laravel; tutti i nomi ricorrenti sono parte integrante dell’architettura del framework.
- La presenza multipla di metodi come `up`, `definition` e `execute` è **prevista** e non indica errori di progettazione.
- Per future revisioni del codice, potrebbe essere utile:
  1. **Documentare** le classi che sovrascrivono metodi Laravel con intenti specifici, aggiungendo commenti esplicativi.
  2. **Rinominare** eventuali metodi custom che coincidentalmente condividono nomi generici di Laravel per evitare ambiguità (es.: `up` potrebbe essere stato scelto come nome custom in qualche modulo; verificare se necessario).
  3. **Implementare** un piccolo script di linting che evidenzi override non documentati di metodi del nucleo.

## Allegati
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="false-friends-bfb64b79cb"></a>

## False Friends – Rating

Fonte `false-friends.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "False Friends – Rating"
type: guide
tags: [false, friends, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "FALSE FRIENDS"
related:
  - "./LICENSE.md"
status: draft
~~~

</details>

# False Friends – Rating

| Falso Amico | Perché è fuorviante | Soluzione |
|-------------|---------------------|-----------|
| `rating_count` = `reviews_count` | Conta anche rating senza testo | Usa `review_count()` distinto |
| `avg(rating)` = `popularity` | Ignora il numero di voti | Normalizza per numero voti |
| 4.5 ⭐ è "ottimo" | Dipende da scala e contesto | Definisci soglie chiare |
| Rating sempre crescente | Non considera il tempo | Usa weighted average |


<a id="false-friends-285bd43613"></a>

## false friends

Fonte `false_friends.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "false friends"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "false friends"
issues: []
discussions: []
status: superseded
superseded_by: false-friends.md
~~~

</details>

# False Friends – Rating

| Falso Amico | Perché è fuorviante | Soluzione |
|-------------|---------------------|-----------|
| `rating_count` = `reviews_count` | Conta anche rating senza testo | Usa `review_count()` distinto |
| `avg(rating)` = `popularity` | Ignora il numero di voti | Normalizza per numero voti |
| 4.5 ⭐ è "ottimo" | Dipende da scala e contesto | Definisci soglie chiare |
| Rating sempre crescente | Non considera il tempo | Usa weighted average |


<a id="faq-08c93eef77"></a>

## Rating Module - FAQ

Fonte `faq.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "faq"
issues: []
discussions: []
title: "Rating Module - FAQ"
type: reference
tags: [faq, questions, answers, help]
created: 2026-07-14
updated: 2026-08-04
status: draft
~~~

</details>

# Rating Module - FAQ

Frequently asked questions and quick answers.

## General Questions

### What is the Rating module for?
Provides a reusable, generic rating system for any entity (products, services, users, etc.) in your Laraxot application. Supports 1-5 star ratings, comments, and flexible scoring criteria.

### Can I rate anything?
Yes. Any model can be rated via polymorphic relations. Add `HasRatingsTrait` to your model, and it automatically supports ratings.

### Does Rating depend on User module?
No. Rating is standalone. It stores `user_id` as a foreign key but doesn't import User classes. Any user-like entity works.

### Can multiple modules use Rating?
Yes. That's the design. User, Product, Service, Employee modules can all consume Rating independently via the trait.

### Is there a limit to ratings per entity?
No. Unlimited ratings per entity. Only constraint: one rating per user per entity (enforced via database unique key).

## Implementation Questions

### How do I add ratings to my model?
```php
use Modules\Rating\Traits\HasRatingsTrait;

class Product extends Model
{
    use HasRatingsTrait;
}

// Now available:
$product->ratings;          // All ratings
$product->averageRating();  // Average score
$product->ratedBy($user);   // Check if user rated
```

### How do I prevent duplicate ratings?
Database enforces it via unique constraint:
```
UNIQUE(user_id, rateable_type, rateable_id)
```

Or use `updateOrCreate` to update existing if it exists.

### How do I calculate average rating?
```php
// Raw query
$avg = Rating::where('rateable_type', Product::class)
    ->where('rateable_id', $product->id)
    ->average('score');

// Via trait
$avg = $product->averageRating();

// Cached
Cache::remember("rating.{$id}.avg", now()->addDay(),
    fn () => $product->averageRating()
);
```

### Where do I put rating logic?
In **Actions** (not services):
```php
namespace Modules\Rating\Actions;
use Spatie\QueueableAction\QueueableAction;

class CreateRatingAction
{
    use QueueableAction;

    public function execute(array $data): Rating { }
}
```

### How do I run it asynchronously?
```php
app(CreateRatingAction::class)
    ->onQueue('ratings')
    ->execute($data);
```

No custom Job class needed: QueueableAction handles it.

## Database Questions

### What tables does Rating create?
```
ratings
  ├─ id
  ├─ user_id → users.id
  ├─ rateable_type (e.g., App\Models\Product)
  ├─ rateable_id
  ├─ score (1-5)
  ├─ comment
  ├─ created_at
  └─ updated_at

rating_categories (optional)
  ├─ id
  ├─ name
  ├─ description
  └─ timestamps
```

### How do I run migrations?
```bash
php artisan migrate
# Or specific to Rating:
php artisan migrate --path=Modules/Rating/database/migrations
```

### Can I add extra columns?
Yes. Create migration in Rating migrations folder:
```bash
php artisan make:migration add_extra_to_ratings
```

Or use `extra_attributes` JSON column for flexible storage.

### What indexes exist?
```
(rateable_type, rateable_id)  - Fast entity lookups
(user_id)                      - Fast user rating lookups
(score)                        - Fast filtering by score
(created_at)                   - Fast chronological queries
```

## Filament Questions

### How do I show Rating in admin?
Register in panel provider:
```php
->resources([
    RatingResource::class,
])
```

### Can I customize the Resource?
Yes, extend `RatingResource`:
```php
class MyRatingResource extends RatingResource {}
```

Or modify the original in `Modules/Rating/Filament/Resources/`.

### How do I add custom columns?
Override `getTableColumns()`:
```php
public static function getTableColumns(): array
{
    return [
        TextColumn::make('score'),
        TextColumn::make('comment')->limit(50),
    ];
}
```

### Can I use hardcoded labels?
No. Labels must come from translation files (no `->label()`):
```php
// lang/it/messages.php
'table.columns.score' => 'Valutazione'

// Filament reads from lang automatically
TextColumn::make('score')  // Uses 'rating::messages.table.columns.score'
```

### How do I add filters?
```php
public static function table(Table $table): Table
{
    return $table
        ->filters([
            SelectFilter::make('score')
                ->options([5 => 'Excellent', 4 => 'Good'])
        ]);
}
```

## Testing Questions

### How do I test ratings?
```php
test('user can create rating', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $rating = Rating::create([
        'user_id' => $user->id,
        'rateable_type' => Product::class,
        'rateable_id' => $product->id,
        'score' => 5,
    ]);

    assertDatabaseHas('ratings', ['id' => $rating->id]);
});
```

### Do I need factories?
Yes. Generate or create manually:
```php
Rating::factory()->create([
    'rateable_type' => Product::class,
    'score' => 5,
]);
```

### Should I use RefreshDatabase?
Not recommended. Set up test database manually:
```php
setUp(): void {
    parent::setUp();
    $this->artisan('migrate', ['--database' => 'testing']);
}
```

### How do I test Actions?
```php
$rating = app(CreateRatingAction::class)->execute([
    'user_id' => 1,
    'rateable_type' => Product::class,
    'rateable_id' => 1,
    'score' => 5,
]);

expect($rating)->id->toBeInt();
```

## Performance Questions

### Ratings are slow. How do I speed up?
1. Add indexes (should be automatic)
2. Cache averages
3. Paginate results (show 20 per page, not all 1000)
4. Eager load: `with('user')`

### How do I cache?
```php
Cache::remember("rating.avg.{$id}", now()->addDay(),
    fn () => Rating::where(...)->average('score')
);
```

Invalidate on new rating:
```php
public function handle(RatingCreated $event): void
{
    Cache::forget("rating.avg.{$event->rating->rateable_id}");
}
```

### What's N+1 problem?
Querying user for every rating independently:
```php
// ✗ Bad: 1000 queries for 1000 ratings
foreach ($ratings as $rating) {
    echo $rating->user->name;  // Extra query per iteration
}

// ✓ Good: 2 queries total
$ratings = Rating::with('user')->get();
foreach ($ratings as $rating) {
    echo $rating->user->name;  // No extra query
}
```

## Security Questions

### Can users rate themselves?
Nothing prevents it. Add check in Action:
```php
if ($data['user_id'] === $product->created_by_id) {
    throw new Exception('Cannot rate own content');
}
```

### Are ratings moderation-approved?
No. Implement approval workflow with added `approved` boolean in migration.

### What about spam?
Add rate limiting:
```php
// Laravel built-in
RateLimiter::attempt('rating.user.' . $user->id, 5, ...);
```

### Can I delete a rating?
Yes. Delete propagates automatically due to `onDelete('cascade')`.

## Troubleshooting Questions

### Ratings don't appear after creation
Check polymorphic type matches:
```php
// Use ::class, not string
Rating::where('rateable_type', Product::class)  ✓
Rating::where('rateable_type', 'App\Models\Product')  ✗ (might be different)
```

### Average returns NULL
No ratings exist. Provide default:
```php
$avg = $product->averageRating() ?? 0;
```

### Cache becomes stale
Event listener not clearing cache. Verify listener is registered:
```php
// EventServiceProvider
protected $listen = [
    RatingCreated::class => [ClearRatingCache::class],
];
```

### Tests fail with "Table doesn't exist"
Run migrations in test setup:
```php
setUp(): void {
    parent::setUp();
    $this->artisan('migrate', ['--database' => 'testing']);
}
```

## Upgrade Questions

### How do I update the module?
Since it's pre-1.0, breaking changes possible:
1. Back up data
2. Check changelog
3. Run migrations
4. Test thoroughly

### Can I downgrade?
Not recommended. Backup before upgrade, test in staging.

## Related Topics

For more details, see:
- [Guide](guide.md) - Step-by-step implementation
- [Troubleshooting](raccolta-diagnostica.md#troubleshooting-4fdfa57f3f) - Common problems
- [Concepts](concepts.md) - Design patterns
- [References](references.md) - CLI and external links
- [Roadmap](raccolta-storie-e-requisiti-parte-j.md#roadmap-51abe96bc4) - Development phases

---

*Last Updated: 2026-08-04*


<a id="file-naming-rules-775b95674a"></a>

## file naming rules

Fonte `file-naming-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "file naming rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "file naming rules"
issues: []
discussions: []
module: theme
topic: file-naming-rules
canonical: ../../../Themes/docs/shared-components/file-naming-rules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/file-naming-rules.md


<a id="fixtures-purpose-7566e637c8"></a>

## fixtures purpose

Fonte `fixtures-purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "fixtures purpose"
type: note
status: draft
updated: 2026-10-15
tags: [docs, rating]
qmd: "fixtures purpose rating"
~~~

</details>

Scopo fixtures: forniscono host concreti per i trait (HasRating) così PHPStan analizza il corpo del trait (senza consumatori reali il corpo è ignorato). Spostati in app/Fixtures/ per mantenere utilità senza violare la regola 'no Tests dirs' nei moduli.


<a id="readme-4b95088208"></a>

## Graphify Knowledge Graph

Fonte `graphify/README.md`

# Graphify Knowledge Graph

## Overview

This directory contains the knowledge graph for the **Rating** module, generated using [Graphify](https://graphify.dev/). The graph provides a comprehensive visualization of code dependencies, architecture, and relationships within the module.

## Quick Start

### View the Graph

1. **Open in Graphify Visualizer**
   ```bash
   cd graphify-out
   graphify visualize .
   ```

2. **Analyze Graph Statistics**
   - **Nodes**: 472 (code entities: classes, functions, types)
   - **Edges**: 583 (dependencies and relationships)
   - **Communities**: 59 (logical clusters of related code)

### Key Files

- **graph.json** — Full knowledge graph in JSON format
- **.graphify_analysis.json** — Analysis metadata and statistics
- **GRAPH_REPORT.md** — Generated community names and cluster analysis

## Graph Interpretation

The knowledge graph represents:

- **Nodes**: Classes, interfaces, functions, exports, and other code entities
- **Edges**: Import statements, function calls, type references, and dependencies
- **Communities**: Automatically detected clusters of related functionality

## Use Cases

- **Dependency Analysis**: Understand what each component depends on
- **Architecture Discovery**: Identify logical module boundaries and communication patterns
- **Refactoring**: Find high-coupling areas for potential optimization
- **Onboarding**: Quickly grasp the module's code structure and relationships
- **Impact Analysis**: Trace how changes propagate through the codebase

## Generating Updated Graphs

To regenerate the knowledge graph after code changes:

```bash
graphify . --code-only --output docs/graphify/graphify-out
```

To generate community analysis and GRAPH_REPORT.md:

```bash
graphify cluster-only docs/graphify/graphify-out
```

## Documentation Integration

For more information about this module, see:
- Module documentation in the main README
- Architecture decisions in docs/architecture/
- API specifications in docs/api/

## References

- [Graphify Documentation](https://graphify.dev/)
- [Module Structure Guidelines](../../../../docs/wiki/rules/module-structure.md)


<a id="graphify-map-d289042752"></a>

## graphify map

Fonte `graphify-map.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "graphify map"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "graphify map"
issues: []
discussions: []
status: draft
~~~

</details>

# Rating Module: Mappa Graphify

**Versione:** 1.1.0 | **Modulo:** Rating | **Data:** 2026-08-02

---
## 📌 Cosa fa il modulo Rating

Il modulo **Rating** gestisce:
- **Valutazioni polimorfiche**: Rating riusabile su qualsiasi modello (users, media, content, scede)
- **Aggregazioni in tempo reale**: sum, count, average delle valutazioni per entity
- **Like system**: Support per like/dislike tramite RatingMorph pivot
- **Schemaless attributes**: Campi custom con validazione rule-based
- **Media integration**: Attachment di immagini/icone via Spatie MediaLibrary

---

## 🏗️ Architettura Essenziale

### Entry Points

| Tipo | Classe | Path |
|------|--------|------|
| **Model (Base)** | `BaseRating` | `app/Models/BaseRating.php` |
| **Model (Core)** | `Rating` | `app/Models/Rating.php` |
| **Model (Pivot)** | `RatingMorph` | `app/Models/RatingMorph.php` |
| **Model (Pivot Base)** | `BaseRatingMorph` | `app/Models/BaseRatingMorph.php` |
| **Action** | `GetSumByModelRatingIdAction` | `app/Actions/HasRating/GetSumByModelRatingIdAction.php` |
| **Action** | `GetRatingOptsByModelAction` | `app/Actions/HasRating/GetRatingOptsByModelAction.php` |
| **Action** | `GetCountByModelRatingIdAction` | `app/Actions/HasRating/GetCountByModelRatingIdAction.php` |
| **Trait** | `HasRating` | `app/Models/Traits/HasRating.php` |
| **Trait** | `HasRatingsTrait` | `app/Models/Traits/HasRatingsTrait.php` |
| **Trait** | `HasLikes` | `app/Models/Traits/HasLikes.php` |
| **Trait** | `RatingTrait` | `app/Models/Traits/RatingTrait.php` |
| **Contract** | `HasRatingContract` | `app/Models/Contracts/HasRatingContract.php` |
| **Enum** | `RuleEnum` | `app/Enums/RuleEnum.php` |
| **Policy** | `RatingPolicy` | `app/Models/Policies/RatingPolicy.php` |
| **Policy** | `RatingMorphPolicy` | `app/Models/Policies/RatingMorphPolicy.php` |
| **Filament** | `BetTableAction` | `app/Filament/Actions/Table/BetTableAction.php` |
| **Test** | `RatingTest` | `tests/Unit/RatingTest.php` |
| **Test** | `RatingApiTest` | `tests/Feature/RatingApiTest.php` |
| **Test** | `ListRatingsPageTest` | `tests/Unit/ListRatingsPageTest.php` |

---

## 🔗 Dipendenze Esterne

### Incoming (Chi dipende da Rating)

```
IndennitaResponsabilita → Rating
  ├─ Modelli: Modules/IndennitaResponsabilita/Models/Rating (extends BaseRating)
  ├─ Modelli: Modules/IndennitaResponsabilita/Models/RatingMorph (extends BaseRatingMorph)
  ├─ Use: HasRating trait per rating su scede (Indennita, LettF, LettI)
  ├─ Resources: RatingResource, RatingMorphResource in Filament
  ├─ Forms: RatingForm schema per compila form
  └─ Validazione: rating rules per punteggi 0-5

Progressioni → Rating
  ├─ Modelli: Modules/Progressioni/Models/Rating (extends BaseRating)
  ├─ Modelli: Modules/Progressioni/Models/RatingMorph (extends BaseRatingMorph)
  ├─ Use: HasRating trait per valutazioni su progressioni
  ├─ Resources: RatingResource, RatingMorphResource in Filament
  ├─ Tables: RatingsTable schema
  ├─ Infos: RatingInfolist schema
  └─ Aggregazioni: sum(), count() su valutazioni utenti
```

### Outgoing (Rating dipende da)

```
Rating → Xot (ProfileContract, UserContract)
  └─ Interfacce contract per creator/updater/deleter

Rating → Media (Spatie MediaLibrary)
  └─ HasMedia, registerMediaConversions() per icon/image su ratings

Rating → Schemaless Attributes (Spatie)
  └─ extra_attributes cast per campi custom JSON
  └─ withExtraAttributes() scope per query
```

---

## 📊 Relazioni Dati (Schema Logico)

### Tabelle Principali

```
ratings
  ├── id (PK)
  ├── user_id (FK → users, owner rating)
  ├── value (float, es. 4.5)
  ├── related_type (string, es. "Modules\User\Models\User")
  ├── title (string, es. "Autonomia", "Qualità servizio")
  ├── color (string, hex color)
  ├── icon (string, icon name)
  ├── txt (string, description)
  ├── rule (enum RuleEnum, es. "numeric|min:0|max:5")
  ├── is_disabled (bool)
  ├── is_readonly (bool)
  ├── order_column (int, position in form)
  ├── extra_attributes (json, schemaless custom fields)
  ├── post_id (int, legacy?)
  ├── created_by, updated_by, deleted_by (audit trail)
  └── timestamps

rating_morphs (Pivot polymorphic)
  ├── id (PK)
  ├── user_id (FK → users, chi ha votato)
  ├── model_type (string, es. "Modules\IndennitaResponsabilita\Models\Indennita")
  ├── model_id (int, id dell'entity votata)
  ├── rating_id (FK → ratings, quale rating?)
  ├── value (int|float, 1-5 o yes/no)
  ├── note (text, commento votante)
  ├── is_winner (bool, è la migliore valutazione?)
  ├── reward (string, premio assegnato)
  ├── auth_user_id (int, user autenticato al momento del voto)
  ├── created_by, updated_by, deleted_by (audit)
  └── timestamps
```

### Relazioni

```
Rating ──1:N──> RatingMorph
       ──MorphTo──> LinkedTo (Model generico, via related_type)
       ──1:N──> Media (icon/image)

RatingMorph ──*:1──> Rating
           ──MorphTo──> Model (es. Indennita, Performance)
           ──*:1──> User (votante via user_id)

Model (HasRating) ──MorphToMany──> Rating
                  via RatingMorph pivot
                  WithPivot: user_id, value, note, is_winner, reward, auth_user_id
```

---

## 🎯 Task Comuni + Graphify

### Task 1: Aggiungere Rating su un nuovo Entity (es. Performance)

**Domanda Graphify:**
```bash
graphify query "Rating module MorphToMany relationship pattern"
graphify query "HasRating trait usage in Indennita and Progressioni"
```

**Workflow:**
1. Crea `Modules/Performance/Models/Rating.php` extends `BaseRating`
2. Crea `Modules/Performance/Models/RatingMorph.php` extends `BaseRatingMorph`
3. Aggiungi `use HasRating` al model Performance
4. Definisci validazione rules in Performance (es. rating scale 1-5)
5. Crea Filament Resource: `Modules/Performance/Filament/Resources/RatingResource.php`
6. Test: `tests/Feature/AddPerformanceRatingTest.php`

**Vedi anche:**
- `Modules/IndennitaResponsabilita/docs/rating-usage.md` (se esiste)
- `docs/rating-architecture.md`

---

### Task 2: Calcolare Somma/Media Valutazioni per una Scheda

**Domanda Graphify:**
```bash
graphify query "Rating aggregation sum count GetSumByModelRatingIdAction"
graphify query "RatingMorph pivot statistics"
```

**Workflow:**
1. Chiama `GetSumByModelRatingIdAction` per somma valutazioni
   ```php
   $sum = app(GetSumByModelRatingIdAction::class)->execute($indennita, rating_id: 5);
   ```

2. Chiama `GetRatingOptsByModelAction` per lista rating disponibili
   ```php
   $options = app(GetRatingOptsByModelAction::class)->execute($indennita);
   // Ritorna: [5 => 'Autonomia', 6 => 'Responsabilita', ...]
   ```

3. Chiama `GetCountByModelRatingIdAction` per conteggio voti
   ```php
   $count = app(GetCountByModelRatingIdAction::class)->execute($indennita, rating_id: 5);
   ```

4. Calcola media: `$avg = $sum / $count`

**Vedi anche:**
- `Modules/IndennitaResponsabilita/Filament/Resources/RatingResource.php` (usage patterns)

---

### Task 3: Validare Ratings con Rules Custom

**Domanda Graphify:**
```bash
graphify query "RuleEnum validation rules numeric min max"
graphify query "Rating schemaless attributes validation"
```

**Workflow:**
1. Definisci `RuleEnum` per il tipo di rating (es. 0-5, 1-10, yes/no)
2. Assegna `rule` field al record Rating in database
3. Valida in form submission:
   ```php
   $validated = request()->validate([
       'rating_5' => 'required|numeric|min:0|max:5', // Rule della valutazione
   ]);
   ```

4. Usa `extra_attributes` per campi custom oltre rule base:
   ```php
   // In Rating model
   $rating->extra_attributes = [
       'category' => 'performance',
       'weight' => 0.5,
       'notes' => 'Custom field'
   ];
   ```

**Vedi anche:**
- `docs/schemaless-attributes.md`
- `docs/rating-architecture.md` (validation analysis)

---

### Task 4: Implementare Like System (Yes/No Ratings)

**Domanda Graphify:**
```bash
graphify query "HasLikes trait like dislike implementation"
graphify query "RatingMorph is_winner reward logic"
```

**Workflow:**
1. Usa `HasLikes` trait su model che supporta like
   ```php
   use HasLikes; // In User, Post, Content model
   ```

2. Registra rating con `is_winner: true/false`:
   ```php
   $model->ratings()
       ->attach($ratingId, [
           'value' => 1, // like
           'is_winner' => true,
           'user_id' => auth()->id(),
       ]);
   ```

3. Query like count:
   ```php
   $model->ratings()
       ->wherePivot('value', 1)
       ->wherePivot('is_winner', true)
       ->count();
   ```

4. Assign reward to winner:
   ```php
   $ratingMorph->update(['reward' => 'badge_gold']);
   ```

**Vedi anche:**
- `app/Models/Traits/HasLikes.php`

---

### Task 5: Filament Rating Resource (Full CRUD)

**Domanda Graphify:**
```bash
graphify query "Filament Resource rating form table schema"
graphify query "IndennitaResponsabilita RatingResource implementation"
```

**Workflow:**
1. Crea Resource: `Modules/YourModule/Filament/Resources/RatingResource.php`
2. Definisci Form schema (fields editabili):
   - Text: title, color, icon
   - Select: rule (from RuleEnum)
   - Toggle: is_disabled, is_readonly
   - Repeater: extra_attributes (JSON)

3. Definisci Table schema (colonne liste):
   - title, rule, color, value, created_by

4. Aggiungi Actions:
   - Edit, Delete, Bulk delete
   - Custom: "Calculate Average", "Export Results"

5. Registra nel module provider

**Vedi anche:**
- `Modules/IndennitaResponsabilita/Filament/Resources/RatingResource.php`
- `Modules/Progressioni/Filament/Resources/RatingResource.php`

---

## 🧪 Test Coverage Map

```bash
graphify query "Rating module test coverage"
graphify query "RatingTest RatingApiTest ListRatingsPageTest"
```

### Checklist Copertura

- [x] `app/Models/Rating.php` → `tests/Unit/RatingTest.php`
- [x] `app/Models/RatingMorph.php` → included in RatingTest
- [x] `app/Actions/HasRating/GetSumByModelRatingIdAction.php` → tests/Feature/RatingApiTest.php
- [x] `app/Actions/HasRating/GetRatingOptsByModelAction.php` → tests/Feature/RatingApiTest.php
- [x] `app/Models/Traits/HasRating.php` → tests/Feature/RatingApiTest.php
- [x] `app/Filament/Actions/Table/BetTableAction.php` → tests/Unit/ListRatingsPageTest.php
- [ ] `app/Models/Traits/HasLikes.php` → _needs test coverage_
- [ ] `app/Enums/RuleEnum.php` → _needs test coverage_

### Test Files

| File | Scopo |
|------|-------|
| `tests/Unit/RatingTest.php` | Model attributes, casts, relationships |
| `tests/Feature/RatingApiTest.php` | CRUD via API, aggregations |
| `tests/Unit/ListRatingsPageTest.php` | Filament table rendering |

---

## 📊 Queries Graphify Consigliate

### Esplora Architettura

```bash
# Modelli e entry points
graphify query "Rating module BaseRating RatingMorph models structure"

# Azioni e aggregazioni
graphify query "Rating GetSumByModelRatingIdAction aggregations"

# Traits riusabili
graphify query "Rating HasRating MorphToMany relationship"
```

### Traccia Flussi

```bash
# Path action → model
graphify path --from "GetSumByModelRatingIdAction" --to "Rating"

# Path trait → model
graphify path --from "HasRating" --to "RatingMorph"

# Chi dipende da Rating
graphify query "modules import Rating models IndennitaResponsabilita"
```

### Test Coverage

```bash
# Trova gap di copertura
graphify query "Rating test coverage missing HasLikes RuleEnum"

# Analizza complessità test
graphify query "Rating test complexity cyclomatic"
```

---

## 🚀 Comandi Rapidi

```bash
# Esplora entry points
graphify query "Rating module models actions traits entry points"

# Scopri dipendenze cross-module
graphify query "Rating module dependencies incoming outgoing"

# Test coverage
graphify query "Rating module test coverage completeness"

# Complessità
graphify query "Rating module high complexity methods"

# Schemaless attributes
graphify query "Rating extra_attributes schemaless JSON casts"
```

---

## 📚 Riferimenti Documentazione Locale

| Documento | Scopo |
|-----------|-------|
| `docs/rating-architecture.md` | Analysis & fixes per IndennitaResponsabilita |
| `docs/schemaless-attributes.md` | Guida JSON campi custom |
| `docs/configuration.md` | Config modulo (icon, navigation) |
| `docs/performance-optimization.md` | Query optimization patterns |
| `docs/file-naming-rules.md` | Convenzioni naming Rating module |

---

## 📋 Dependency Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    Rating Module                            │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  ┌──────────────┐     ┌──────────────┐     ┌─────────────┐ │
│  │   Rating     │────▶│ RatingMorph  │◀────│  Model(s)   │ │
│  │ (1:N MorphTo)│     │ (Pivot)      │     │(HasRating)  │ │
│  └──────────────┘     └──────────────┘     └─────────────┘ │
│         △                     △                    △          │
│         │                     │                    │          │
│     Extends               Extends            Use Trait       │
│         │                     │                    │          │
│    BaseRating           BaseRatingMorph      HasRating       │
│                                                    │          │
│                                            ┌───────┴────┐   │
│                                            │  Actions   │   │
│                                            ├────────────┤   │
│                                            │ GetSum...  │   │
│                                            │ GetOpts... │   │
│                                            │ GetCount..│   │
│                                            └────────────┘   │
│                                                               │
├─────────────────────────────────────────────────────────────┤
│              External Dependencies                          │
├─────────────────────────────────────────────────────────────┤
│  ▼ Xot (ProfileContract)  ▼ Media (MediaLibrary)            │
│  ▼ Spatie Schemaless     ▼ Filament v5                      │
└─────────────────────────────────────────────────────────────┘

Incoming:
  IndennitaResponsabilita ──Use──▶ Rating models
  Progressioni ──Use──▶ Rating models
```

---

## ✅ Checklist Setup Nuovo Modulo con Rating

- [ ] Crea model `Modules/YourModule/Models/Rating.php` extends `BaseRating`
- [ ] Crea model `Modules/YourModule/Models/RatingMorph.php` extends `BaseRatingMorph`
- [ ] Aggiungi `use HasRating` al main model (`YourModule`, Post, Content)
- [ ] Definisci rating scale e rules nel database/config
- [ ] Crea Filament Resource `RatingResource.php`
- [ ] Scrivi tests: `tests/Feature/AddYourModuleRatingTest.php`
- [ ] Documenta usage pattern in `docs/rating-usage.md`
- [ ] Registra nel module provider

---

**Responsabile:** @marco76tv | **Last updated:** 2026-08-02
