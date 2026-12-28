---
title: "Rating · Verifiche"
type: reference
qmd: "Rating Verifiche indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Verifiche

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [PHPStan Level 10 Compliance: Rating Module](#phpstan-l10-e3c41d750d) · `PHPSTAN_L10.md`
- [Quality Report: Rating](#quality-report-0e2efe55c8) · `QUALITY_REPORT.md`
- [Code Quality Analysis - Rating Module](#code-quality-analysis-b338575519) · `code-quality-analysis.md`
- [Code Quality Improvement Report: Rating](#code-quality-improvement-report-60ee276c3c) · `code-quality-improvement-report.md`
- [code quality report](#code-quality-report-8a6fa1e0a7) · `code-quality-report.md`
- [Code redundancy audit: Rating](#code-redundancy-audit-a490640bbe) · `code-redundancy-audit.md`
- [Copilot Redundancy Audit](#copilot-redundancy-audit-62abfb03e3) · `copilot-redundancy-audit.md`
- [RATING — Coverage Target\n- Pest test directory: tests/\n- Coverage minimo: 80%\n- Fixture: app/Fixtures/ quando necessario per PH](#coverage-pest-50f57165c3) · `coverage-pest.md`
- [Coverage del modulo Rating](#coverage-24dc28a0db) · `coverage.md`
- [Rating: copertura model / migration / seeder / factory](#model-factory-coverage-dfa17796b3) · `model-factory-coverage.md`
- [Nwidart Test Convention: Rating](#nwidart-test-convention-91d4a07ff6) · `nwidart-test-convention.md`
- [README](#readme-a5a62a9586) · `phpstan/README.md`
- [phpstan fixes analysis](#phpstan-fixes-analysis-2500938afe) · `phpstan-fixes-analysis.md`
- [PHPStan Fixes - Modulo Rating](#phpstan-fixes-90094e7873) · `phpstan-fixes.md`
- [PHPStan: contratto linkedTo e attributo parent_id nei test](#phpstan-linked-to-contract-3ed329c721) · `phpstan-linked-to-contract.md`
- [PHPStan swarm — Rating (2026-09-07)](#phpstan-swarm-2026-91b5d0a5e3) · `phpstan-swarm-2026.md`
- [Ponytail audit: Rating (over-engineering)](#ponytail-audit-over-engineering-3b0962b141) · `ponytail-audit-over-engineering.md`
- [Rating redundancy audit 2026-05-21](#redundancy-audit-rating-85072cdcf6) · `redundancy-audit-rating.md`
- [Rating redundancy audit 2026-05-21](#redundancy-audit-f3b78cc8fc) · `redundancy-audit.md`
- [Test Location Rule: Rating](#test-location-rule-6d0638db0a) · `test-location-rule.md`
- [ponytail audit](#ponytail-audit-d481ec70c6) · `wiki/concepts/ponytail-audit.md`
- [Visual Testing con Playwright e Puppeteer: Modulo Rating](#visual-testing-playwright-puppeteer-24621915a1) · `wiki/concepts/visual-testing-playwright-puppeteer.md`
- [Copilot Redundancy Audit](#copilot-redundancy-audit-7d2af4f66f) · `wiki/copilot-redundancy-audit.md`
- [Coverage del modulo Rating](#coverage-e7424278e3) · `wiki/coverage.md`
- [Topic code-quality](#code-quality-3c930f57a9) · `wiki/topics/code-quality.md`
- [Topic phpstan-fixes](#phpstan-fixes-d90b9a5a90) · `wiki/topics/phpstan-fixes.md`
- [Topic ponytail-audit](#ponytail-audit-b41c7f9038) · `wiki/topics/ponytail-audit.md`
- [PHPStan Generic Limitation: MorphToMany with static](#phpstan-generic-limitation-morphtomany-547b1b3547) · `wiki/troubleshooting/phpstan-generic-limitation-morphtomany.md`
- [PHPStan Generic Type Limitations in Laravel](#phpstan-generic-limitations-15c371108c) · `wiki/troubleshooting/phpstan-generic-limitations.md`

<a id="phpstan-l10-e3c41d750d"></a>

## PHPStan Level 10 Compliance: Rating Module

Fonte `PHPSTAN_L10.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
updated: 2026-09-26
qmd: "PHPSTAN L10"
issues: []
discussions: []
title: PHPStan Level 10 Compliance: Rating Module
module: Rating
type: quality-gate
status: complete
created: 2026-08-02
~~~

</details>

# PHPStan Level 10 Compliance: Rating Module

## Summary

| Aspect | Value |
|--------|-------|
| **PHPStan L10** | ✅ 0 errors |
| **Status** | Complete |
| **Last verified** | 2026-08-02 |

## Patterns Applied

### 1. Rating Model Types
```php
/**
 * @return Collection<Rating>
 */
public function ratings(): Collection { }

/**
 * @param int $score
 * @return Rating|null
 */
public function getRating(int $score): ?Rating { }
```

### 2. Relation Generics
```php
/**
 * @return HasMany<Rating>
 */
public function ratings(): HasMany { }

/**
 * @return BelongsTo<User>
 */
public function user(): BelongsTo { }
```

### 3. Aggregation Types
```php
/**
 * @return float
 */
public function getAverageRating(): float { }

/**
 * @return array<int, int>
 */
public function getScoreDistribution(): array { }
```

## Verification

```bash
cd laravel/Modules/Rating
phpstan analyse app --level=10
# Expected: 0 errors found
```

## Related Docs

- [`phpstan-l10-compliance.md`](../../../../docs/wiki/rules/phpstan-l10-compliance.md)
- [GitHub Repo](https://github.com/laraxot/module_rating_fila5)

**Status:** ✅ Compliant (2026-08-02)


<a id="quality-report-0e2efe55c8"></a>

## Quality Report: Rating

Fonte `QUALITY_REPORT.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Quality Report: Rating"
type: report
tags: [quality, phpstan, pest, coverage]
module: Rating
created: 2026-08-24
updated: 2026-08-24
qmd: "Rating quality report phpstan pest coverage test ratio"
status: superseded
superseded_by: bmad/quality-report.md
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


<a id="code-quality-analysis-b338575519"></a>

## Code Quality Analysis - Rating Module

Fonte `code-quality-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Code Quality Analysis - Rating Module"
type: concept
tags: [code, quality, analysis, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "code quality analysis"
related:
  - "./code-redundancy-audit.md"
status: draft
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

- [PHPStan Fixes](raccolta-verifiche.md#phpstan-fixes-90094e7873)
- [Data Models](raccolta-architettura.md#data-models-597474d653)
- [Roadmap](raccolta-storie-e-requisiti-parte-j.md#roadmap-51abe96bc4)

*Ultimo aggiornamento: 2025-01-22*


<a id="code-quality-improvement-report-60ee276c3c"></a>

## Code Quality Improvement Report: Rating

Fonte `code-quality-improvement-report.md`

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
status: draft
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


<a id="code-quality-report-8a6fa1e0a7"></a>

## code quality report

Fonte `code-quality-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "code quality report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "code quality report"
issues: []
discussions: []
status: draft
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


<a id="code-redundancy-audit-a490640bbe"></a>

## Code redundancy audit: Rating

Fonte `code-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "code redundancy audit"
issues: []
discussions: []
title: "Code redundancy audit: Rating"
type: source
status: draft
tags: [code-audit, redundancy, dry, second-brain, module]
created: "2026-05-26"
updated: "2026-05-26"
owner: "Rating"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/150"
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


<a id="copilot-redundancy-audit-62abfb03e3"></a>

## Copilot Redundancy Audit

Fonte `copilot-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Copilot Redundancy Audit"
type: guide
tags: [copilot, redundancy, audit, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "copilot redundancy audit"
related:
  - "./core-functionality.md"
status: draft
~~~

</details>

Copilot Redundancy Audit: 2026-05-25

Sintesi
- Documentazione di rating e componenti correlati presente in più posizioni.

Raccomandazioni
- Consolidare pattern di rating e API in un documento riutilizzabile e linkarlo nei moduli che ne fanno uso.

Autore: Copilot CLI


<a id="coverage-pest-50f57165c3"></a>

## RATING — Coverage Target\n- Pest test directory: tests/\n- Coverage minimo: 80%\n- Fixture: app/Fixtures/ quando necessario per PH

Fonte `coverage-pest.md`

# RATING — Coverage Target\n- Pest test directory: tests/\n- Coverage minimo: 80%\n- Fixture: app/Fixtures/ quando necessario per PHPStan\n- Regola: git solo avanti, .md senza date


<a id="coverage-24dc28a0db"></a>

## Coverage del modulo Rating

Fonte `coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Coverage del modulo Rating"
type: report
module: Rating
updated: 2026-09-22
qmd: "coverage rating pest misura reale test saltati database"
status: draft
~~~

</details>

# Coverage del modulo Rating

## PHPStan: 22 settembre 2026 (gate post `stuck-rebase-real-divergence-recovery`, commit `d80dc62`)

Baseline dichiarata dal recovery: **9 errori pre-esistenti** su
`RatingsHostStub::ratingValuePath()` non definito. Verificato con `git log -S"ratingValuePath"`
nel repo del modulo: introdotto dal recovery `d80dc62`/dal WIP della story
`18.56.ratings-by-id-accessor` (già `status: done` nella sua story), non da questa sessione.

Fix chiusi (dettaglio in `docs/stories/18.56.ratings-by-id-accessor.story.md#Dev-Agent-Record`):

- `HasRatingsTrait::ratingValuePath()`: `$rating->getKey()` (mixed, `Model::getKey()` non
  tipizzato nel vendor Eloquent) → `$rating->id` (tipizzato `int` da `@property int $id` su
  `BaseRating`). Risolveva `binaryOp.invalid` fra `'ratings_by_id.'` e `mixed`.
- `tests/Unit/HasRatingsTraitRatingsByIdTest.php`, caso "ratingValuePath risolve davvero il
  valore sull'host": `Collection::first()` può restituire `null`; aggiunta guardia
  `instanceof BaseRating` + `Assert::fail()` (pattern nativo PHPStan, nessun plugin) e import
  mancante di `BaseRating`.

`phpstan analyse Modules/Rating --no-progress --memory-limit=-1` → **`[OK] No errors`**
(9 → 0).

`tools/phpmd.sh Modules/Rating/app`: solo findings preesistenti fuori scope
(`CamelCaseVariableName`/`ShortVariable` su `HasRating.php`/`RatingTrait.php`,
`UnusedFormalParameter` su `$model` nelle Policy) più il crash noto e preesistente di PDepend
su tipi DNF/classe anonima in `StatsOverview.php` (due varianti, Filament/Widgets e
HasRatingResource/Widgets): non tocca i file editati qui.

`tools/phpinsights.sh analyse Modules/Rating/app`: Code 92.9, Complexity 100,
Architecture 85.7, **Style 97.5** (era 85.2 il 16 settembre: miglioramento, non regressione;
non attribuibile a questa sessione, `app/` non toccato oltre a `HasRatingsTrait.php`).

`vendor/bin/pint --test` sul test file toccato: passed. Su `HasRatingsTrait.php`: fail, ma
solo su fixer di stile preesistenti nell'intero file (`braces`, `yoda_style`,
`phpdoc_align`, ...), non sulla riga toccata da questo fix; non applicato per restare nello
scope della story 18.56 (AC #7, "nessun file fuori scope").

Pest: **DB di test irraggiungibile** (`nc -z -w3 10.100.200.53 3306` → `DB_UNREACHABLE`,
verificato più volte). `./vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`
con timeout 60s: nessun output, terminato dal timeout (il bootstrap pende sul DB invece di
fallire subito). Skip ambientale, non un fallimento del fix: il test è DB-free per
costruzione (fixture `setRawAttributes()`/`setRelation()`), ma il bootstrap `TestCase` di
Pest lo precede. Nessuna nuova misura di coverage di riga oggi.

## Verifica PHPStan dell'8 settembre 2026

Nessuna nuova misura di coverage. Il preflight trova `app.env=testing` nella cache
configurazione, ma la connessione `indennita_responsabilita` usata da
`ChildrenRelationManagerParentTest` non ha un database con suffisso `_test`.
La suite con scritture non viene lanciata finché l'isolamento non è provato.

Il contratto `linkedTo()` è stato verificato con uno smoke CLI sul modello reale,
senza bootstrap Laravel: chiavi `model_type`/`model_id`, padre corretto, nessuna
connessione e nessuna query. Non equivale a una misura Pest o coverage.

Dettagli, gate statici e cause in [Contratto linkedTo](raccolta-verifiche.md#phpstan-linked-to-contract-3ed329c721).
I numeri e il comando nella sezione seguente descrivono la configurazione storica
del 1 settembre; il file `Modules/Rating/phpunit.xml` oggi non è presente e il
comando non va riutilizzato come configurazione corrente.

## Misura del 1 settembre 2026

Comando canonico (AD-25: servono **entrambe** le opzioni: `-c` sposta il perimetro
di coverage, il path sposta il bootstrap di `Pest.php` e `Helpers.php`):

```bash
cd laravel
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Rating/tests -c Modules/Rating/phpunit.xml --coverage --min=0
```

| | |
|---|---:|
| **Coverage di riga** | **80.8 %** |
| Test passati | 118 |
| Test saltati | 7 |
| Falliti | 0 |
| Asserzioni | 442 |

## Come leggere questo numero

La percentuale copre il codice sotto `Modules/Rating/app`, che e il perimetro
dichiarato in `Modules/Rating/phpunit.xml`.

**7 test sono stati saltati**, non falliti. I salti in questo progetto
vengono quasi sempre dal database di test irraggiungibile (`10.100.200.53:3306`)
e non da `skip()` scritti a mano: la suite resta verde e il numero descrive solo
la parte che ha girato davvero.

## Cosa e cambiato oggi

Prima di questa misura la suite era rossa su
`tests/Unit/ListRatingsPageTest.php:23`, che asserva 5 colonne su
`BaseListRatings::getTableColumns()`. Quel metodo pero e chiuso dentro un docblock
mai terminato: le colonne sono state spostate di proposito nelle classi sotto
`app/Filament/Resources/RatingResource/Tables/`.

Il test era vecchio, non il codice. Riscritto per asserire il contratto vero: la
pagina non possiede piu colonne, e le 9 colonne stanno in `RatingsTable`: la suite
e verde e il coverage e diventato misurabile: **80,8 %**.

## Precondizioni che invalidano la misura

1. **`bootstrap/cache/config.php` non deve esistere.** Con la config in cache
   `config('app.env')` vale `production` e `app()->runningUnitTests()` diventa falso:
   ogni guardia costruita su quel segnale smette di funzionare. Il file e gitignored e
   viene rigenerato da un qualsiasi `artisan optimize`, quindi va ricontrollato ogni volta.
2. **Nessun altro agente deve stare scrivendo sul tree.** Una run su file in scrittura
   produce risultati diversi a ogni giro.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
```

## Storico

| Data | Passati | Saltati | Falliti | Coverage |
|---|---:|---:|---:|---|
| 2026-09-01 | 118 | 7 | 0 | 80.8 % |


---

## Misura del 9 settembre 2026: story `IndennitaResponsabilita/8.22`

**Coverage non misurato, e va detto perché.** Il comando canonico qui sopra richiede
`-c Modules/Rating/phpunit.xml`; quel file (`phpunit.xml.dist`) risulta **cancellato nel
working tree** da un'altra sessione, insieme ad altre 54 cancellazioni pendenti nel modulo.
Finché non torna, la misura di coverage di questo modulo **non è ripetibile**. Non l'ho
ripristinato: non è materia della story 8.22 e non voglio interferire con quel working tree.

Eseguito invece `./vendor/bin/pest Modules/Rating/tests` (senza `-c`, quindi senza coverage):

| | 1 set 2026 | 9 set 2026 |
|---|---:|---:|
| Passati | 118 | **105** |
| Saltati | 7 | **5** |
| **Falliti** | **0** | **19** |
| Asserzioni | 442 | 404 |
| Durata |: | 248 s |

### I 19 falliti sono preesistenti, e sono di due famiglie

**17 su 19: refactor Filament in corso.** `Non-static method
BaseRatingForm::getFormSchema() cannot be called statically`: `XotBaseResourceForm` è stata
resa astratta e il metodo non statico (registrato in `docs/sprint-status.yaml` come
«structural-change-form-infolist»), i test la chiamano ancora staticamente. Colpisce
`RatingDatasDataTest` (5), `RatingFilamentSchemaTest` (4), `RatingFilamentRelationManagerTest`
(2), `RatingFilamentExtendedTest` (2), `ListRatingsPageTest` (2), `RatingBlockTest` (1),
`BaseRatingModelTest` (1).

**2 su 19: database di test indietro di una migrazione.** `SQLSTATE[42S22] Unknown column
'slug'` su `ptv_lara_test`. La colonna è creata da `RatingData::updateColumns()` (righe 73-74)
e serve a `Spatie\Sluggable\HasSlug`; **sulla connection di sviluppo esiste**: verificato con
`Schema::getColumnListing('ratings')`. È la divergenza di schema fra installazioni tracciata
da `Xot/5.87.guardia-divergenza-schema-fra-installazioni`.

### Cosa ha aggiunto la story 8.22

`RuleEnum::ZeroFour` e `RuleEnum::ZeroSix` (griglia art. 17 c. 6 del CCI 2026-2028), le due
voci in `lang/it/rule_enum.php`, e **tre test** in `RuleEnumTest`: le sei asserzioni sui
valori più due guardie che reggono anche il caso del prossimo rinnovo:

- ogni caso ha l'etichetta tradotta (`getLabel()` non comincia per `rating::`);
- i tetti `[5,6,4,4,6]` sono tutti esprimibili e sommano 25.

`RuleEnumTest`: **3 passati, 22 asserzioni**. PHPStan `[OK] No errors`, PHPMD 0 violazioni,
PHP Insights **100/100/100/100** su `app/Enums`, Pint `passed`.

**Il numero di test passati è sceso, il perimetro coperto è salito**: le due guardie nuove non
esistevano. I 13 test in meno rispetto al 1 settembre sono i falliti delle due famiglie sopra,
nessuno dei quali tocca l'enum.

---

## Verifica PHPStan del 16 settembre 2026: story `Rating/phpstan-fleet-fix-2026-09-16`

Comando: `cd laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress --memory-limit=-1`.

**Esito: `[OK] No errors`.** I 5 errori noti (evidence `laravel/build/phpstan-Rating.json`)
erano già risolti nel working tree da un fork precedente di questa stessa sessione (story
`Rating/5.157-phpstan-rating-pivot-get-test`, non ancora committata):

- `Models/BaseRating.php`: aggiunto `@property-read BaseRatingMorph $pivot` al docblock
  della classe. `ratings()` è una `MorphToMany<BaseRating, TModel, MorphPivot, 'pivot'>`
  (quarto/terzo generic = `MorphPivot`): Larastan non infila da solo `->pivot` come proprietà
  statica del modello, va dichiarato. Tipizza la pivot reale (`BaseRatingMorph`, con `value` e
  `note`) invece di castare `mixed`: risolve le 4 righe `property.notFound`/`property.nonObject`
  su `HasRatingsTrait.php:362-363` (`hydrateRatingsFormData()`).
- `tests/Unit/HasRatingsTraitOtherOptionTest.php:243`: lo stub `Get` per il test
  "la Textarea e required solo quando Get sul Select restituisce other" non usa più
  `Mockery::mock(Get::class)` (tipizzato `Get&MockInterface`, phpstan si aspettava
  `Get&MockInterface` di ritorno ma vedeva solo `MockInterface`): sostituito con una classe
  anonima che estende `Get` e sovrascrive `__invoke()` con la stessa firma del parent
  (`string|Component $path = '', bool $isAbsolute = false`), confrontando `$path === $select`
  com'era nel mock originale. Verificato contro l'uso reale in
  `HasRatingsTrait.php:517` (`->required(static fn (Get $get) => self::selectIsOther($get($select)))`)
 : il chiamante passa un `Component`, non una stringa, e lo stub lo rispecchia.

Nessuna soppressione, nessun cast a `mixed`, nessuna baseline/ignore: solo narrowing tipizzato.
`phpstan.neon` non toccato.

### PHPMD: `tools/phpmd.sh Modules/Rating/app`

Girato senza crash sui file toccati. Solo violazioni di stile preesistenti e fuori scope
(`CamelCaseVariableName`, `CyclomaticComplexity`, `BooleanArgumentFlag`, ecc. su
`Datas/RatingData.php`, `Models/Traits/HasRating.php`, `Models/Traits/RatingTrait.php`, ...).
Crash noto e preesistente (non introdotto da questa story, non tocca file editati qui) su
`Filament/Resources/HasRatingResource/Widgets/StatsOverview.php` e
`Filament/Widgets/StatsOverview.php`: PDepend non fa il parse di una classe anonima/tipo DNF
(vedi memoria `feedback-phpmd-phar-dies-on-dnf-types.md`).

### PHP Insights: `tools/phpinsights.sh analyse Modules/Rating/app`

Girato senza errori. Punteggi: Code 92.9, Complexity 100, Architecture 85.7, Style 85.2.
Findings tutti preesistenti e fuori scope (import ordering, `==` vs `===`, parametri non
usati nelle policy, ecc.), nessuno sui due file toccati da questa story oltre a un
riordino import segnalato su `Models/BaseRating.php` (stile, non bloccante, non toccato per
restare nello scope dichiarato dalla story 5.157).

### Pest: skip ambientale documentato

`nc -z -w3 10.100.200.53 3306` → **UNREACHABLE** (confermato due volte, a inizio e durante
questa verifica). `./vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitOtherOptionTest.php`
lanciato con timeout 120s: **nessun output, terminato per timeout** (non un fallimento del
fix: il bootstrap pende sul DB irraggiungibile invece di fallire subito, vedi memoria
`feedback-check-db-reachability-first.md`). Coverage non misurato oggi.

| Data | PHPStan Rating | PHPMD | Insights | Pest |
|---|---|---|---|---|
| 2026-09-16 | **0 errori** | 0 violazioni sui file toccati (crash preesistente altrove) | 92.9/100/85.7/85.2 | skip: DB `10.100.200.53:3306` unreachable |

## 2026-09-23: fix generics.notSubtype su RatingContract

Task utente: `phpstan analyse Modules` fleet-wide, fix in ordine random/parallelo
(swarm+subagents+bmad+second brain+ponytail). Unico finding reale trovato su tutto
`Modules/`: `RatingContract.php`: `@property Collection<int, RatingContract> $children`
non e' subtype di `TModel of Model` nel generic `Collection`. Fix: allineato al pattern
gia' in uso dall'interfaccia madre `HasRecursiveRelationshipsContract` (che usa sempre
`Collection<int, Model>`, mai l'interfaccia stessa, per le property self-referential con
`@phpstan-require-extends Model`): una riga, nessuna invenzione.

- PHPStan `analyse Modules/Rating` → 0 errori (EXIT:0).
- PHPStan `analyse Modules` (whole-tree) → 0 errori, 0 file_errors (EXIT:0, confermato).
- PHPMD `tools/phpmd.sh` sul file → 0 violazioni.
- PHP Insights sul file → 100/100/100/100.
- Pest → skip, DB `10.100.200.53:3306` UNREACHABLE (`nc -z -w3` fallito).

Story: `laravel/Modules/Rating/docs/bmad/stories/phpstan-fleet-fix.story.md`.


<a id="model-factory-coverage-dfa17796b3"></a>

## Rating: copertura model / migration / seeder / factory

Fonte `model-factory-coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating: copertura model / migration / seeder / factory"
type: reference
tags: [rating, models, factory, migration, seeder, pivot, coverage]
created: 2026-07-24
updated: 2026-07-24
qmd: "Rating models migration seeder factory coverage pivot morph audit"
status: draft
~~~

</details>

# Rating: copertura Model → Migration / Seeder / Factory

Obiettivo: ogni modello concreto (non-pivot / non-astratto) deve avere
migration + seeder + factory.

## Modelli in `app/Models/*.php`

| Modello | Tipo | Tabella | Concreto? | Factory |
|---|---|---|---|---|
| `Rating` | `BaseRating` → `BaseModel` → `XotBaseModel` | `ratings` | sì | **`RatingFactory` (definition realistica)** |
| `RatingMorph` | `BaseMorphPivot` → `MorphPivot` | `rating_morph` | **pivot → skip** |: |
| `BaseRating` | astratto |: | no (abstract) |: |
| `BaseRatingMorph` | astratto |: | no (abstract) |: |
| `BaseModel` | astratto |: | no (abstract) |: |
| `BaseMorphPivot` | astratto |: | no (abstract) |: |

## Lavoro svolto

- `database/factories/RatingFactory.php`: era uno **stub** (`definition()` restituiva
  `[]`). Riempita con `definition()` realistica basata su `BaseRating::$fillable` e sui
  cast: `title` (unique), `color` (hex), `txt`, `rule` (`RuleEnum::ZeroFive`),
  `is_disabled`/`is_readonly` (boolean), `order_column`. `slug` è generato
  automaticamente da `HasSlug` a partire da `title`. La factory è esposta via
  `HasXotFactory` (ereditato da `XotBaseModel`), come negli altri moduli.

## Skip motivati

- **`RatingMorph`**: è un **morph pivot** (`extends BaseMorphPivot extends
  Illuminate\Database\Eloquent\Relations\MorphPivot`). `MorphPivot` non usa il trait
  `HasFactory`/`HasXotFactory` e non supporta `Model::factory()`; una factory non è né
  possibile né appropriata per una tabella pivot di collegamento. **Skip da regola
  pivot.**
- I 6 modelli `Base*` sono **astratti** (o `BaseModel.php.backup-*`, non caricato) →
  nessuna factory.

## Analisi delle 6 migration (create vs alter)

Tutte usano `XotBaseMigration` (pattern `tableCreate` + `tableUpdate` idempotente:
crea-se-mancante, poi aggiunge/modifica colonne mancanti). Due sole tabelle fisiche:
`ratings` e `rating_morph`.

| Migration | Tabella | Natura effettiva |
|---|---|---|
| `2023_01_01_000000_create_ratings_table` | `ratings` | create + column-guard (create/alter ibrida) |
| `2023_01_01_000005_create_rating_morph_table` | `rating_morph` | create + column-guard (create/alter ibrida) |
| `2026_03_12_180000_create_ratings_table` | `ratings` | **alter**: re-run idempotente, aggiunge `slug` e colonne mancanti |
| `2026_03_27_000001_add_percentage_to_rating_morph_table` | `rating_morph` | **alter puro** (`Schema::table` add `percentage` + credit/count) |
| `2026_03_27_000002_add_percentage_..._on_rating_connection` | `rating_morph` (conn. `rating`) | **alter puro**: stessa alter sulla connessione `rating` |
| `2026_06_16_000003_create_ratings_table` | `ratings` | **alter**: aggiunge `txt`, `extra_attributes`, `is_disabled`, `is_readonly`, `order_column` |

Sintesi: 2 file "create" originari (comunque idempotenti/alter-safe) + 4 file di fatto
**alter** che estendono nel tempo le due tabelle. Il nome ripetuto `create_ratings_table`
è fuorviante: dal 2026 in poi quei file agiscono da migration incrementali sulla stessa
tabella `ratings`.


<a id="nwidart-test-convention-91d4a07ff6"></a>

## Nwidart Test Convention: Rating

Fonte `nwidart-test-convention.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Nwidart Test Convention: Rating"
type: note
status: draft
updated: 2026-10-19
tags: [docs, rating]
qmd: "nwidart test convention   rating rating"
~~~

</details>

# Nwidart Test Convention: Rating

- Tests: `laravel/Modules/Rating/tests/`.
- Module fixtures: `laravel/Modules/Rating/tests/Fixtures/`.
- Application, cross-module and theme tests may live under `laravel/tests/`.
- Never create a second `laravel/tests/Modules/Rating/` tree.


<a id="readme-a5a62a9586"></a>

## README

Fonte `phpstan/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# Analisi PHPStan per il modulo Rating

Data: Wed Sep 23 13:58:27 CEST 2026

## Riassunto

| Livello | Stato | Errori |
|---------|-------|--------|
| 1 | ❌ Errore | Errore di esecuzione |
| 2 | ❌ Errore | Errore di esecuzione |
| 3 | ⚠️ Errori | 2 errori trovati |
| 4 | ⚠️ Errori | 2 errori trovati |
| 5 | ⚠️ Errori | 2 errori trovati |
| 6 | ❌ Errore | Errore di esecuzione |
| 7 | ⚠️ Errori | 2 errori trovati |
| 8 | ❌ Errore | Errore di esecuzione |
| 9 | ⚠️ Errori | 2 errori trovati |
| 10 | ❌ Errore | Errore di esecuzione |


<a id="phpstan-fixes-analysis-2500938afe"></a>

## phpstan fixes analysis

Fonte `phpstan-fixes-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: phpstan-fixes-analysis
canonical: ../../../Themes/docs/shared-components/phpstan-fixes-storico-3.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/phpstan-fixes-storico-3.md


<a id="phpstan-fixes-90094e7873"></a>

## PHPStan Fixes - Modulo Rating

Fonte `phpstan-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PHPStan Fixes - Modulo Rating"
type: guide
tags: [phpstan, fixes, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan fixes"
related:
  - "./ponytail-audit-over-engineering.md"
~~~

</details>

# PHPStan Fixes - Modulo Rating

## ✅ Status: COMPLETATO - 0 Errori

**Data**: 11 Ottobre 2025
**PHPStan Level**: Max
**Errori Risolti**: 1 → 0 ✅

---

## 📊 Correzioni Implementate

### 1. Rimozione Generic Type da HasXotFactory ✅

**Problema**: PHPDoc tag `@use` conteneva tipo generico per trait non generico.

**Errore PHPStan**:
```
PHPDoc tag @use contains generic type Modules\Xot\Models\Traits\HasXotFactory<Illuminate\Database\Eloquent\Factories\Factory>
but trait Modules\Xot\Models\Traits\HasXotFactory is not generic.
🪪 generics.notGeneric
```

**File**: `app/Models/BaseModel.php:19`

**Soluzione Implementata**:

```php
// ❌ PRIMA (Errore PHPStan)
/**
 * Class BaseModel.
 *
 * @template TFactory of \Illuminate\Database\Eloquent\Factories\Factory
 */
abstract class BaseModel extends Model
{
    /** @use \Modules\Xot\Models\Traits\HasXotFactory<TFactory> */
    use \Modules\Xot\Models\Traits\HasXotFactory;
}

// ✅ DOPO (Corretto)
/**
 * Class BaseModel.
 */
abstract class BaseModel extends Model
{
    use \Modules\Xot\Models\Traits\HasXotFactory;
}
```

**Benefici**:
- ✅ PHPStan Level Max compliance
- ✅ Type safety corretta
- ✅ Coerenza con pattern Laraxot

---

## 📈 Metriche di Qualità

- **PHPStan Level**: Max ✅
- **Errori**: 0 ✅
- **File Analizzati**: 53
- **Type Coverage**: 100%
- **Architecture Score**: 100% (Laraxot compliant)

---

## 🎯 Pattern Applicati

### 1. Trait Usage Pattern
- ✅ Uso corretto di `HasXotFactory` non generico
- ✅ Rimozione PHPDoc errati
- ✅ Allineamento con implementazione Xot

### 2. BaseModel Pattern
- ✅ Connection dedicata: `rating`
- ✅ Primary key: `string` type
- ✅ Metodo `casts()` invece di property `$casts`
- ✅ Type hints completi

---

---

## 📊 Correzioni Gennaio 2025

### 2. Rimozione Assert Ridondante ✅

**Problema**: `Assert::float()` chiamato su valore già castato a `float`.

**Errore PHPStan**:
```
Call to static method Webmozart\Assert\Assert::float() with float and literal-string&non-falsy-string will always evaluate to true.
🪪 staticMethod.alreadyNarrowedType
```

**File**: `app/Actions/HasRating/GetSumByModelRatingIdAction.php:26`

**Soluzione Implementata**:

```php
// ❌ PRIMA (Errore PHPStan)
$opts = (float) $opts->sum('rating_morph.value');
Assert::float($opts, '['.__LINE__.']['.__FILE__.']');
return $opts;

// ✅ DOPO (Corretto)
$sum = $opts->sum('rating_morph.value');
$result = is_numeric($sum) ? (float) $sum : 0.0;
return $result;
```

**Benefici**:
- ✅ Rimozione assert ridondante
- ✅ Gestione corretta del caso null/non-numeric
- ✅ Type safety migliorata

---

**Status**: ✅ COMPLETATO
**Conformità**: ✅ Laraxot + Filament 5 + PHP 8.3 + PHPStan Max
**Errori Totali**: 0 ✅

---

## 📊 Verifica 2026-07-07

Comando: `php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Rating --no-progress`

**Errori di codice reali**: 0 ✅

**Residuo (non correggibile, non è codice Rating)**: PHPStan segnala 2 errori
`Ignored error pattern ... was not matched in reported errors` per i pattern
globali `#Cannot cast mixed to ...#` e `larastan.noEnvCallsOutsideOfConfig`
definiti in `phpstan.neon`. Sono falsi positivi da **scope parziale**: quei
pattern matchano errori che esistono in altri moduli, non in Rating (verificato:
nessun `env()` e nessun cast problematico in `Modules/Rating`). Stesso
meccanismo documentato in
[phpstan-partial-scope-false-positives](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-partial-scope-false-positives-de8d7c1bb1)
per un pattern analogo (`@mixin contains unknown class`).

Non risolvibile senza modificare `phpstan.neon` (vietato dal mandato). Sparisce
eseguendo l'analisi sull'intero albero `Modules/`.


<a id="phpstan-linked-to-contract-3ed329c721"></a>

## PHPStan: contratto linkedTo e attributo parent_id nei test

Fonte `phpstan-linked-to-contract.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PHPStan: contratto linkedTo e attributo parent_id nei test"
type: memory
status: active
created: 2026-09-08
updated: 2026-09-08
tags: [phpstan, bmad, second-brain, eloquent, testing]
qmd: "Rating linkedTo MorphTo model_type model_id parent_id getAttribute generici isolamento test"
~~~

</details>

# Contratto linkedTo e accesso a parent_id

Ripresa della [story BMAD 5.79](../../../../docs/stories/5.79.phpstan-542-errori-swarm-xot-user-longtail.story.md),
scope `codex-rating`. Il coordinatore possiede PHPStan e la cache condivisa;
il worker modifica sotto lock soltanto il metodo di relazione, l'accesso nel test
e questa documentazione. Nessuna modifica a schema o migrazioni.

## Evidenza e correzione

`git log -S 'function linkedTo'` nel repository principale identifica il commit
`2c7055584f`: durante il refactor adjacency list viene eliminato anche `linkedTo()`.
Il trait `HasRecursiveRelationships` fornisce le relazioni gerarchiche, ma non
questa relazione polimorfica. La storia del repository Rating, commit `60cc54b`,
conserva il contratto precedente:

```php
/** @return MorphTo<Model, $this> */
public function linkedTo(): MorphTo
{
    return $this->morphTo('model');
}
```

`BaseRatingModelTest` verifica già `model_type` e `model_id`. La modifica concorrente
presente all'avvio usava invece `morphTo(BaseRating::class, 'related_type', 'id')`
con generici `MorphTo<BaseRating, BaseRating>`: cambia le chiavi della relazione e
restringe senza evidenza il modello correlato. Il primo argomento di `morphTo()` è
il nome della relazione, non la classe correlata. La firma nel framework installato
è `MorphTo<Model, $this>`: il chiamante concreto è conservato da `$this`.

Il fix ristabilisce il contratto verificato e separa il PHPDoc di `getLabel()` da
quello di `linkedTo()`. Trait, contratto ricorsivo e campi introdotti da altri agenti
restano integri. Le note concorrenti 5.84/5.85 non costituiscono prova dei tipi o
dell'esecuzione dei test.

`ChildrenRelationManagerParentTest` usa ora `$child->getAttribute('parent_id')`:
legge lo stesso attributo Eloquent e mantiene la stessa `assertSame()` sul padre.
Non impone un tipo alla chiave e non presuppone che tutte le installazioni abbiano
la colonna. Le decisioni di schema 18.47/18.48/18.52 rimangono indipendenti dal fix.

## Gate eseguiti

| Verifica | Esito reale |
|---|---|
| `php -l` sui due file PHP modificati | Passato |
| Smoke CLI sul modello reale, senza bootstrap Laravel | `model_type` / `model_id`, identità del padre corretta, zero connessioni e zero query |
| PHPStan canonico `Modules` | Coordinatore, 15:46:45: exit 0, `errors=0`, `file_errors=0`; verifica finale serializzata a suo carico |
| PHPMD sui due file modificati | Exit 2: solo parametro `$media` inutilizzato preesistente in `registerMediaConversions()` |
| PHPMD intero `Modules/Rating` | Exit 3: segnalazioni preesistenti e parser PDepend incompatibile con i tipi DNF dei due `StatsOverview` |
| PHPInsights intero `Modules/Rating` | Exit 0: code 94,1; complexity 100; architecture 85,7; style 86,4; security 0 |
| Pest e coverage | Non eseguiti: isolamento della connessione IR non provato |

Report locali: `/tmp/codex-rating-phpmd.log`,
`/tmp/codex-rating-phpmd-touched.log`, `/tmp/codex-rating-phpinsights.json`.
Lo smoke usa un `SQLiteConnection` con risolutore PDO che solleva immediatamente
se richiesto: nessun database viene aperto, nessuna query viene eseguita.

## Preflight di sicurezza dei test

L'host è `192.168.1.35`. La cache configurazione presente dichiara
`app.env=testing`, ma la connessione `indennita_responsabilita` non punta a un
database con suffisso `_test`; le connessioni `rating`, `mysql` e `xot` lo hanno.
Il test dei figli usa il modello IR e compie una `create()`: il rollback non prova
l'isolamento del database. Non si lancia quindi la suite e non si cambia la
configurazione condivisa per ottenere un esito verde. Il coverage storico resta
storico; nessuna nuova percentuale è stata misurata.

## Regola riusabile

Prima di aggiungere generici a una relazione, confrontare implementazione del
framework, chiamate esistenti e storia Git. Un refactor delle relazioni gerarchiche
non rende redundantemente ereditata una relazione polimorfica distinta. Per i test
che controllano attributi Eloquent, `getAttribute()` preserva il contratto dinamico
senza inventare proprietà PHPDoc globali o modificare lo schema.


<a id="phpstan-swarm-2026-91b5d0a5e3"></a>

## PHPStan swarm — Rating (2026-09-07)

Fonte `phpstan-swarm-2026.md`

# PHPStan swarm — Rating (2026-09-07)
- 815 errori iniziali mappati (subagent PHPStan)
- Corretto SupportedLocale::toArray() (override esplicito)
- DB irraggiungibile → Pest saltato
- Lock mantenuto fino a chiusura su richiesta
- Second brain aggiornato in docs/chat/quality-gates-swarm.md


<a id="ponytail-audit-over-engineering-3b0962b141"></a>

## Ponytail audit: Rating (over-engineering)

Fonte `ponytail-audit-over-engineering.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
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
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/<nome repository>/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../../../docs/audit/ponytail-audit.md).

## Collegamenti

- [wiki/concepts/ponytail-audit.md](raccolta-verifiche.md#ponytail-audit-d481ec70c6)


<a id="redundancy-audit-rating-85072cdcf6"></a>

## Rating redundancy audit 2026-05-21

Fonte `redundancy-audit-rating.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-09-26
qmd: "redundancy audit 2026 05 21"
issues: []
discussions: []
title: "Rating redundancy audit 2026-05-21"
type: audit
module: Rating
tags: [redundancy, livewire, views]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
status: draft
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


<a id="redundancy-audit-f3b78cc8fc"></a>

## Rating redundancy audit 2026-05-21

Fonte `redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-09-26
qmd: "redundancy audit"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/89"]
discussions: []
title: "Rating redundancy audit 2026-05-21"
type: audit
module: Rating
tags: [redundancy, livewire, views]
created: 2026-05-21
related:
  - https://github.com/laraxot/platform/issues/89
status: draft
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


<a id="test-location-rule-6d0638db0a"></a>

## Test Location Rule: Rating

Fonte `test-location-rule.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Test Location Rule: Rating"
type: note
status: draft
updated: 2026-10-19
tags: [docs, rating]
qmd: "test location rule   rating rating"
~~~

</details>

# Test Location Rule: Rating

- Tests: `laravel/Modules/Rating/tests/`.
- Module fixtures: `laravel/Modules/Rating/tests/Fixtures/`.
- `laravel/tests/` is reserved for application, cross-module and theme tests.
- Do not create `laravel/tests/Modules/Rating/` as a duplicate.


<a id="ponytail-audit-d481ec70c6"></a>

## ponytail audit

Fonte `wiki/concepts/ponytail-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ponytail audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ponytail audit"
issues: []
discussions: []
status: draft
~~~

</details>

# Ponytail audit: Rating

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Rating](raccolta-verifiche.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.


<a id="visual-testing-playwright-puppeteer-24621915a1"></a>

## Visual Testing con Playwright e Puppeteer: Modulo Rating

Fonte `wiki/concepts/visual-testing-playwright-puppeteer.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "visual testing playwright puppeteer"
issues: []
discussions: []
title: Visual Testing con Playwright e Puppeteer: Modulo Rating
type: concept
sources:
  - https://playwright.dev/docs/test-snapshots
  - https://playwright-php.dev/
  - https://www.browserstack.com/guide/playwright-vs-puppeteer
confidence: high
created: 2026-05-04
updated: 2026-05-04
tags: [visual-testing, playwright, puppeteer, e2e, screenshot, laravel, Rating]
related:
  - playwright-testing-policy
status: draft
~~~

</details>

# Visual Testing con Playwright e Puppeteer: Modulo Rating

## Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md).

## Collocazione Test

I test Playwright del modulo Rating appartengono a:

```
laravel/Modules/Rating/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |
|----------|-----------|-----------|
| **Browser** | Chromium, Firefox, WebKit | Chrome/Chromium |
| **Auto-wait** | Integrato | Manuale |
| **Laravel** | Pest v4 nativo | Node.js |
| **Uso consigliato** | Standard progetto | Task Chrome-only |

## Esempio Base

```javascript
// laravel/Modules/Rating/tests/Playwright/visual-regression.spec.js
import { test, expect } from '@playwright/test';

test('Rating UI renders correctly', async ({ page }) => {
    await page.goto('/it/...');
    await page.waitForLoadState('networkidle');
    await expect(page).toHaveScreenshot('Rating-initial.png', {
        maxDiffPixelRatio: 0.02,
        animations: 'disabled'
    });
});
```

## Best Practices

1. **Atomici**: Screenshot di singoli componenti, non pagine intere
2. **Stabile**: Usa `maxDiffPixelRatio: 0.02` per tolleranza sub-pixel
3. **Mascherare dinamici**: Usa `mask` per timestamp, avatar, dati variabili
4. **Animazioni**: Disabilita con `animations: 'disabled'`
5. **CI/CD**: Esegui in ambiente Docker consistente

## Risorse

- [Playwright Docs](https://playwright.dev/)
- [Visual Control Mastery](../../../../../../docs/wiki/concepts/visual-control-mastery.md)
- [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md)


<a id="copilot-redundancy-audit-7d2af4f66f"></a>

## Copilot Redundancy Audit

Fonte `wiki/copilot-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Copilot Redundancy Audit"
type: alias
status: superseded
canonical: "bmad/copilot-redundancy-audit.md"
qmd: "copilot-redundancy-audit alias superseded"
~~~

</details>

# Copilot Redundancy Audit

Documento identico al canonico: [copilot-redundancy-audit.md](raccolta-storie-e-requisiti-parte-b.md#copilot-redundancy-audit-770b8f7e16).

Canonico: `laravel/Modules/Rating/docs/bmad/copilot-redundancy-audit.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="coverage-e7424278e3"></a>

## Coverage del modulo Rating

Fonte `wiki/coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Coverage del modulo Rating"
type: report
module: Rating
updated: 2026-09-22
qmd: "coverage rating pest misura reale test saltati database"
status: draft
tags: [docs, rating, wiki]
~~~

</details>

# Coverage del modulo Rating

## PHPStan: 22 settembre 2026 (gate post `stuck-rebase-real-divergence-recovery`, commit `d80dc62`)

Baseline dichiarata dal recovery: **9 errori pre-esistenti** su
`RatingsHostStub::ratingValuePath()` non definito. Verificato con `git log -S"ratingValuePath"`
nel repo del modulo: introdotto dal recovery `d80dc62`/dal WIP della story
`18.56.ratings-by-id-accessor` (già `status: done` nella sua story), non da questa sessione.

Fix chiusi (dettaglio in `docs/stories/18.56.ratings-by-id-accessor.story.md#Dev-Agent-Record`):

- `HasRatingsTrait::ratingValuePath()`: `$rating->getKey()` (mixed, `Model::getKey()` non
  tipizzato nel vendor Eloquent) → `$rating->id` (tipizzato `int` da `@property int $id` su
  `BaseRating`). Risolveva `binaryOp.invalid` fra `'ratings_by_id.'` e `mixed`.
- `tests/Unit/HasRatingsTraitRatingsByIdTest.php`, caso "ratingValuePath risolve davvero il
  valore sull'host": `Collection::first()` può restituire `null`; aggiunta guardia
  `instanceof BaseRating` + `Assert::fail()` (pattern nativo PHPStan, nessun plugin) e import
  mancante di `BaseRating`.

`phpstan analyse Modules/Rating --no-progress --memory-limit=-1` → **`[OK] No errors`**
(9 → 0).

`tools/phpmd.sh Modules/Rating/app`: solo findings preesistenti fuori scope
(`CamelCaseVariableName`/`ShortVariable` su `HasRating.php`/`RatingTrait.php`,
`UnusedFormalParameter` su `$model` nelle Policy) più il crash noto e preesistente di PDepend
su tipi DNF/classe anonima in `StatsOverview.php` (due varianti, Filament/Widgets e
HasRatingResource/Widgets): non tocca i file editati qui.

`tools/phpinsights.sh analyse Modules/Rating/app`: Code 92.9, Complexity 100,
Architecture 85.7, **Style 97.5** (era 85.2 il 16 settembre: miglioramento, non regressione;
non attribuibile a questa sessione, `app/` non toccato oltre a `HasRatingsTrait.php`).

`vendor/bin/pint --test` sul test file toccato: passed. Su `HasRatingsTrait.php`: fail, ma
solo su fixer di stile preesistenti nell'intero file (`braces`, `yoda_style`,
`phpdoc_align`, ...), non sulla riga toccata da questo fix; non applicato per restare nello
scope della story 18.56 (AC #7, "nessun file fuori scope").

Pest: **DB di test irraggiungibile** (`nc -z -w3 10.100.200.53 3306` → `DB_UNREACHABLE`,
verificato più volte). `./vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitRatingsByIdTest.php`
con timeout 60s: nessun output, terminato dal timeout (il bootstrap pende sul DB invece di
fallire subito). Skip ambientale, non un fallimento del fix: il test è DB-free per
costruzione (fixture `setRawAttributes()`/`setRelation()`), ma il bootstrap `TestCase` di
Pest lo precede. Nessuna nuova misura di coverage di riga oggi.

## Verifica PHPStan dell'8 settembre 2026

Nessuna nuova misura di coverage. Il preflight trova `app.env=testing` nella cache
configurazione, ma la connessione `indennita_responsabilita` usata da
`ChildrenRelationManagerParentTest` non ha un database con suffisso `_test`.
La suite con scritture non viene lanciata finché l'isolamento non è provato.

Il contratto `linkedTo()` è stato verificato con uno smoke CLI sul modello reale,
senza bootstrap Laravel: chiavi `model_type`/`model_id`, padre corretto, nessuna
connessione e nessuna query. Non equivale a una misura Pest o coverage.

Dettagli, gate statici e cause in [Contratto linkedTo](phpstan-linked-to-contract.md).
I numeri e il comando nella sezione seguente descrivono la configurazione storica
del 1 settembre; il file `Modules/Rating/phpunit.xml` oggi non è presente e il
comando non va riutilizzato come configurazione corrente.

## Misura del 1 settembre 2026

Comando canonico (AD-25: servono **entrambe** le opzioni: `-c` sposta il perimetro
di coverage, il path sposta il bootstrap di `Pest.php` e `Helpers.php`):

```bash
cd laravel
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Rating/tests -c Modules/Rating/phpunit.xml --coverage --min=0
```

| | |
|---|---:|
| **Coverage di riga** | **80.8 %** |
| Test passati | 118 |
| Test saltati | 7 |
| Falliti | 0 |
| Asserzioni | 442 |

## Come leggere questo numero

La percentuale copre il codice sotto `Modules/Rating/app`, che e il perimetro
dichiarato in `Modules/Rating/phpunit.xml`.

**7 test sono stati saltati**, non falliti. I salti in questo progetto
vengono quasi sempre dal database di test irraggiungibile (`10.100.200.53:3306`)
e non da `skip()` scritti a mano: la suite resta verde e il numero descrive solo
la parte che ha girato davvero.

## Cosa e cambiato oggi

Prima di questa misura la suite era rossa su
`tests/Unit/ListRatingsPageTest.php:23`, che asserva 5 colonne su
`BaseListRatings::getTableColumns()`. Quel metodo pero e chiuso dentro un docblock
mai terminato: le colonne sono state spostate di proposito nelle classi sotto
`app/Filament/Resources/RatingResource/Tables/`.

Il test era vecchio, non il codice. Riscritto per asserire il contratto vero: la
pagina non possiede piu colonne, e le 9 colonne stanno in `RatingsTable`: la suite
e verde e il coverage e diventato misurabile: **80,8 %**.

## Precondizioni che invalidano la misura

1. **`bootstrap/cache/config.php` non deve esistere.** Con la config in cache
   `config('app.env')` vale `production` e `app()->runningUnitTests()` diventa falso:
   ogni guardia costruita su quel segnale smette di funzionare. Il file e gitignored e
   viene rigenerato da un qualsiasi `artisan optimize`, quindi va ricontrollato ogni volta.
2. **Nessun altro agente deve stare scrivendo sul tree.** Una run su file in scrittura
   produce risultati diversi a ogni giro.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
```

## Storico

| Data | Passati | Saltati | Falliti | Coverage |
|---|---:|---:|---:|---|
| 2026-09-01 | 118 | 7 | 0 | 80.8 % |


---

## Misura del 9 settembre 2026: story `IndennitaResponsabilita/8.22`

**Coverage non misurato, e va detto perché.** Il comando canonico qui sopra richiede
`-c Modules/Rating/phpunit.xml`; quel file (`phpunit.xml.dist`) risulta **cancellato nel
working tree** da un'altra sessione, insieme ad altre 54 cancellazioni pendenti nel modulo.
Finché non torna, la misura di coverage di questo modulo **non è ripetibile**. Non l'ho
ripristinato: non è materia della story 8.22 e non voglio interferire con quel working tree.

Eseguito invece `./vendor/bin/pest Modules/Rating/tests` (senza `-c`, quindi senza coverage):

| | 1 set 2026 | 9 set 2026 |
|---|---:|---:|
| Passati | 118 | **105** |
| Saltati | 7 | **5** |
| **Falliti** | **0** | **19** |
| Asserzioni | 442 | 404 |
| Durata |: | 248 s |

### I 19 falliti sono preesistenti, e sono di due famiglie

**17 su 19: refactor Filament in corso.** `Non-static method
BaseRatingForm::getFormSchema() cannot be called statically`: `XotBaseResourceForm` è stata
resa astratta e il metodo non statico (registrato in `docs/sprint-status.yaml` come
«structural-change-form-infolist»), i test la chiamano ancora staticamente. Colpisce
`RatingDatasDataTest` (5), `RatingFilamentSchemaTest` (4), `RatingFilamentRelationManagerTest`
(2), `RatingFilamentExtendedTest` (2), `ListRatingsPageTest` (2), `RatingBlockTest` (1),
`BaseRatingModelTest` (1).

**2 su 19: database di test indietro di una migrazione.** `SQLSTATE[42S22] Unknown column
'slug'` su `ptv_lara_test`. La colonna è creata da `RatingData::updateColumns()` (righe 73-74)
e serve a `Spatie\Sluggable\HasSlug`; **sulla connection di sviluppo esiste**: verificato con
`Schema::getColumnListing('ratings')`. È la divergenza di schema fra installazioni tracciata
da `Xot/5.87.guardia-divergenza-schema-fra-installazioni`.

### Cosa ha aggiunto la story 8.22

`RuleEnum::ZeroFour` e `RuleEnum::ZeroSix` (griglia art. 17 c. 6 del CCI 2026-2028), le due
voci in `lang/it/rule_enum.php`, e **tre test** in `RuleEnumTest`: le sei asserzioni sui
valori più due guardie che reggono anche il caso del prossimo rinnovo:

- ogni caso ha l'etichetta tradotta (`getLabel()` non comincia per `rating::`);
- i tetti `[5,6,4,4,6]` sono tutti esprimibili e sommano 25.

`RuleEnumTest`: **3 passati, 22 asserzioni**. PHPStan `[OK] No errors`, PHPMD 0 violazioni,
PHP Insights **100/100/100/100** su `app/Enums`, Pint `passed`.

**Il numero di test passati è sceso, il perimetro coperto è salito**: le due guardie nuove non
esistevano. I 13 test in meno rispetto al 1 settembre sono i falliti delle due famiglie sopra,
nessuno dei quali tocca l'enum.

---

## Verifica PHPStan del 16 settembre 2026: story `Rating/phpstan-fleet-fix-2026-09-16`

Comando: `cd laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress --memory-limit=-1`.

**Esito: `[OK] No errors`.** I 5 errori noti (evidence `laravel/build/phpstan-Rating.json`)
erano già risolti nel working tree da un fork precedente di questa stessa sessione (story
`Rating/5.157-phpstan-rating-pivot-get-test`, non ancora committata):

- `Models/BaseRating.php`: aggiunto `@property-read BaseRatingMorph $pivot` al docblock
  della classe. `ratings()` è una `MorphToMany<BaseRating, TModel, MorphPivot, 'pivot'>`
  (quarto/terzo generic = `MorphPivot`): Larastan non infila da solo `->pivot` come proprietà
  statica del modello, va dichiarato. Tipizza la pivot reale (`BaseRatingMorph`, con `value` e
  `note`) invece di castare `mixed`: risolve le 4 righe `property.notFound`/`property.nonObject`
  su `HasRatingsTrait.php:362-363` (`hydrateRatingsFormData()`).
- `tests/Unit/HasRatingsTraitOtherOptionTest.php:243`: lo stub `Get` per il test
  "la Textarea e required solo quando Get sul Select restituisce other" non usa più
  `Mockery::mock(Get::class)` (tipizzato `Get&MockInterface`, phpstan si aspettava
  `Get&MockInterface` di ritorno ma vedeva solo `MockInterface`): sostituito con una classe
  anonima che estende `Get` e sovrascrive `__invoke()` con la stessa firma del parent
  (`string|Component $path = '', bool $isAbsolute = false`), confrontando `$path === $select`
  com'era nel mock originale. Verificato contro l'uso reale in
  `HasRatingsTrait.php:517` (`->required(static fn (Get $get) => self::selectIsOther($get($select)))`)
 : il chiamante passa un `Component`, non una stringa, e lo stub lo rispecchia.

Nessuna soppressione, nessun cast a `mixed`, nessuna baseline/ignore: solo narrowing tipizzato.
`phpstan.neon` non toccato.

### PHPMD: `tools/phpmd.sh Modules/Rating/app`

Girato senza crash sui file toccati. Solo violazioni di stile preesistenti e fuori scope
(`CamelCaseVariableName`, `CyclomaticComplexity`, `BooleanArgumentFlag`, ecc. su
`Datas/RatingData.php`, `Models/Traits/HasRating.php`, `Models/Traits/RatingTrait.php`, ...).
Crash noto e preesistente (non introdotto da questa story, non tocca file editati qui) su
`Filament/Resources/HasRatingResource/Widgets/StatsOverview.php` e
`Filament/Widgets/StatsOverview.php`: PDepend non fa il parse di una classe anonima/tipo DNF
(vedi memoria `feedback-phpmd-phar-dies-on-dnf-types.md`).

### PHP Insights: `tools/phpinsights.sh analyse Modules/Rating/app`

Girato senza errori. Punteggi: Code 92.9, Complexity 100, Architecture 85.7, Style 85.2.
Findings tutti preesistenti e fuori scope (import ordering, `==` vs `===`, parametri non
usati nelle policy, ecc.), nessuno sui due file toccati da questa story oltre a un
riordino import segnalato su `Models/BaseRating.php` (stile, non bloccante, non toccato per
restare nello scope dichiarato dalla story 5.157).

### Pest: skip ambientale documentato

`nc -z -w3 10.100.200.53 3306` → **UNREACHABLE** (confermato due volte, a inizio e durante
questa verifica). `./vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitOtherOptionTest.php`
lanciato con timeout 120s: **nessun output, terminato per timeout** (non un fallimento del
fix: il bootstrap pende sul DB irraggiungibile invece di fallire subito, vedi memoria
`feedback-check-db-reachability-first.md`). Coverage non misurato oggi.

| Data | PHPStan Rating | PHPMD | Insights | Pest |
|---|---|---|---|---|
| 2026-09-16 | **0 errori** | 0 violazioni sui file toccati (crash preesistente altrove) | 92.9/100/85.7/85.2 | skip: DB `10.100.200.53:3306` unreachable |


<a id="code-quality-3c930f57a9"></a>

## Topic code-quality

Fonte `wiki/topics/code-quality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic code-quality"
type: digest
status: active
qmd: "digest ceiling 100 code-quality"
~~~

</details>

# Topic code-quality

Sintesi automatica di 3 documenti (chiave `code-quality`).

## Code Quality Analysis - Rating Module

_Fonte: `code-quality-analysis.md`_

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

## Code Quality Improvement Report: Rating

_Fonte: `code-quality-improvement-report.md`_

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

## Code quality: modulo Rating

_Fonte: `code-quality-report.md`_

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

```


<a id="phpstan-fixes-d90b9a5a90"></a>

## Topic phpstan-fixes

Fonte `wiki/topics/phpstan-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic phpstan-fixes"
type: digest
status: active
qmd: "digest ceiling 100 phpstan-fixes"
~~~

</details>

# Topic phpstan-fixes

Sintesi automatica di 5 documenti (chiave `phpstan-fixes`).

## PHPStan Fixes - Modulo Rating

_Fonte: `bmad/phpstan-fixes.md`_

# PHPStan Fixes - Modulo Rating

**Data**: 2026-01-27
**Modulo**: Rating
**Status**: ✅ **COMPLETATO - 0 Errori**

---

## Correzioni Applicate

### 1. Conversione `$casts` in `casts()` (Laravel 13+)

**File**: `app/Models/Rating.php`

**Prima**:
```php
public $casts = [
    'extra_attributes' => SchemalessAttributes::class,
    'rule' => RuleEnum::class,
    'is_disabled' => 'boolean',
    'is_readonly' => 'boolean',
];
```

**Dopo**:
```php
/**
 * Get the attributes that should be cast.
 *
 * @return array<string, string>

## PHPStan Fixes - Modulo Rating

_Fonte: `phpstan-fixes-.md`_

# PHPStan Fixes - Modulo Rating

**Data**: 2026-01-27
**Modulo**: Rating
**Status**: ✅ **COMPLETATO - 0 Errori**

---

## Correzioni Applicate

### 1. Conversione `$casts` in `casts()` (Laravel 12+)

**File**: `app/Models/Rating.php`

**Prima**:
```php
public $casts = [
    'extra_attributes' => SchemalessAttributes::class,
    'rule' => RuleEnum::class,
    'is_disabled' => 'boolean',
    'is_readonly' => 'boolean',
];
```

**Dopo**:
```php
/**
 * Get the attributes that should be cast.
 *

## phpstan-fixes-analysis

_Fonte: `phpstan-fixes-analysis.md`_

See canonical documentation: ../../../Themes/docs/shared-components/phpstan-fixes.md

## PHPStan Fixes - Modulo Rating

_Fonte: `phpstan-fixes-modulo-rating.md`_

> **Superseded / storico** (nome con data: non creare altri così). Canonico: [phpstan-fixes.md](phpstan-fixes.md). Indice: [index.md](index.md).

# PHPStan Fixes - Modulo Rating

**Data**: 2026-01-27
**Modulo**: Rating
**Status**: ✅ **COMPLETATO - 0 Errori** (snapshot)

---

## Correzioni Applicate

### 1. Conversione `$casts` in `casts()` (Laravel 12+)

**File**: `app/Models/Rating.php`

**Prima**:
```php
public $casts = [
    'extra_attributes' => SchemalessAttributes::class,
    'rule' => RuleEnum::class,
    'is_disabled' => 'boolean',
    'is_readonly' => 'boolean',
];
```

**Dopo**:
```php
/**
 * Get the attributes that should be cast.

## PHPStan Fixes - Modulo Rating

_Fonte: `phpstan-fixes.md`_

# PHPStan Fixes - Modulo Rating

## Wave 2026-11-17 — 172 → 0

Verify: `cd laravel && ./vendor/bin/phpstan analyse Modules/Rating Modules/Lang --memory-limit=-1 --error-format=raw` → **0**.

Root causes: Eloquent PHPDoc `Builder<static>` (no Larastan in neon); `::query()` for where/create; HasRating array/MorphToMany types + `RateableHost`; dead traits removed; migrations `json('extra_attributes')`; Pest `Ensure` + XotBaseTestCase.

See also: [wiki/troubleshooting/phpstan-generic-limitation-morphtomany.md](wiki/troubleshooting/phpstan-generic-limitation-morphtomany.md).

---

## ✅ Status: COMPLETATO - 0 Errori

**Data**: 11 Ottobre 2025
**PHPStan Level**: Max
**Errori Risolti**: 1 → 0 ✅

---

## 📊 Correzioni Implementate

### 1. Rimozione Generic Type da HasXotFactory ✅

**Problema**: PHPDoc tag `@use` conteneva tipo generico per trait non generico.

**Errore PHPStan**:
```
PHPDoc tag @use contains generic type Modules\Xot\Models\Traits\HasXotFactory<Illuminate\Database\Eloquent\Factories\Factory>


<a id="ponytail-audit-b41c7f9038"></a>

## Topic ponytail-audit

Fonte `wiki/topics/ponytail-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic ponytail-audit"
type: digest
status: active
qmd: "digest ceiling 100 ponytail-audit"
~~~

</details>

# Topic ponytail-audit

Sintesi automatica di 3 documenti (chiave `ponytail-audit`).

## Ponytail audit: Rating (over-engineering)

_Fonte: `bmad/ponytail-audit-over-engineering.md`_

# Ponytail audit: Rating (over-engineering)

**Ultimo run:** 2026-06-30
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/<nome repository>/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md).

## Collegamenti

- [wiki/concepts/ponytail-audit.md](../wiki/concepts/ponytail-audit.md)

## Ponytail audit: Rating (over-engineering)

_Fonte: `ponytail-audit-over-engineering.md`_

# Ponytail audit: Rating (over-engineering)

**Ultimo run:** 2026-06-30
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/<nome repository>/discussions/228)

## Esito run 2026-06-30

Lean già sul perimetro codice principale. Nessun finding P0–P1 nel run repo-wide.

Eventuali voci storiche (ActivityLogger, contratti Geo) sono in [docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md).

## Collegamenti

- [wiki/concepts/ponytail-audit.md](./wiki/concepts/ponytail-audit.md)

## Ponytail audit: Rating

_Fonte: `wiki/concepts/ponytail-audit.md`_

# Ponytail audit: Rating

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Rating](raccolta-verifiche.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.


<a id="phpstan-generic-limitation-morphtomany-547b1b3547"></a>

## PHPStan Generic Limitation: MorphToMany with static

Fonte `wiki/troubleshooting/phpstan-generic-limitation-morphtomany.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PHPStan Generic Limitation: MorphToMany with static"
type: troubleshooting
sources: []
confidence: high
created: 2026-05-06
updated: 2026-05-06
tags: [phpstan, larastan, rating, generic-types, known-limitation]
related:
  - ../../Xot/docs/wiki/troubleshooting/phpstan-fatal-errors-eloquent-properties.md
~~~

</details>

# PHPStan Generic Limitation: MorphToMany with static

## Problem

PHPStan/Larastan cannot reconcile `MorphToMany<Rating, static>` return type when the interface declares `MorphToMany<Rating>`.

### Error Messages
```
Line   Rating/app/Models/Contracts/HasRatingContract.php
 20     Type string in generic type Illuminate\Database\Eloquent\Relations\MorphToMany<...> in PHPDoc tag @return is not subtype of template type...
```

```
Line   Rating/app/Models/Traits/HasRating.php (in context of class Modules\Blog\Models\Article)
 24     Return type MorphToMany<Rating, static(Article)> should be compatible with MorphToMany<Rating, Illuminate\Database\Eloquent\Relations\MorphPivot>
 26     Method Article::ratings() should return MorphToMany<Rating, static(Article)> but returns MorphToMany<Rating, $this(Article)>
```

## Root Cause

PHPStan's template type `TDeclaringModel` on `MorphToMany` is **not covariant**. This is a known PHPStan/Larastan limitation with Eloquent's `static` return type in trait context.

- Interface: `HasRatingContract::ratings(): MorphToMany<Rating>`
- Trait: `HasRating::ratings(): MorphToMany<Rating, static>`
- PHPStan expects exact match, but `static` vs explicit model creates generic type mismatch

## Solution

**This is a PHPStan limitation, NOT a code bug.**

### What we did
1. Documented the limitation (this page)
2. Verified code works at runtime (Eloquent handles `static` correctly)
3. Did NOT add `@phpstan-ignore` (per project protocol: 0 ignores, 0 baselines)

### Why no @phpstan-ignore
- Project protocol forbids `@phpstan-ignore` in code
- These are false positives from PHPStan's generic type system
- Runtime behavior is correct

## References
- PHPStan blog: https://phpstan.org/blog/whats-up-with-template-covariant
- Larastan issue: Generic type limitations with MorphToMany + static
- Project protocol: `laravel/phpstan.neon` is NEVER modified

## Status
- **5 remaining PHPStan errors** (as of 2026-05-06)
- All are generic type false positives in Rating module
- Code is correct, PHPStan cannot infer `static` in generic context


<a id="phpstan-generic-limitations-15c371108c"></a>

## PHPStan Generic Type Limitations in Laravel

Fonte `wiki/troubleshooting/phpstan-generic-limitations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "PHPStan Generic Type Limitations in Laravel"
type: guide
tags: [phpstan, generic, limitations, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan generic limitations"
~~~

</details>

# PHPStan Generic Type Limitations in Laravel

## Problem
PHPStan/Larastan reports errors about generic types in Eloquent relationships:

```
Type $this(Modules\Rating\Models\Contracts\HasRatingContract) in generic type
Illuminate\Database\Eloquent\Relations\MorphToMany<Modules\Rating\Models\Rating, $this, ...>
is not subtype of template type TDeclaringModel of Illuminate\Database\Eloquent\Model
```

## Root Cause
PHPStan/Larastan can't fully resolve Laravel's generic relationship types when using:
- `MorphToMany` with `MorphPivot` and `$this` type
- Interface contracts with generic return types
- `static::class` in generic type parameters

## Workaround attuale (HasRatingsTrait)

Il trait vivo è `HasRatingsTrait` (`@template TModel of Model`). Sull'host, finché **non** sta su `Ptv\BaseScheda` (story 7.2 ancora non implementata):

```php
/** @use HasRatingsTrait<static> */
use HasRatingsTrait;
```

Consumer: `IndennitaResponsabilita`, `LettF`, `LettI` (valutatore che compila voti). Non è il consolidamento DRY: è il ponte PHPStan. Non `@phpstan-ignore`.

## Files Affected (storico HasRating)

- `Modules/Rating/app/Models/Contracts/HasRatingContract.php` — contratto legacy
- `Modules/Rating/app/Models/Traits/HasRatingsTrait.php` — SSoT attuale

## Workaround
This is a **PHPStan/Larastan limitation**, not a code bug. The code works correctly at runtime.

### Option 1: Document and Accept (Recommended)
Mark as known limitation in project docs. These errors won't be fixed until PHPStan/Larastan improves generic support.

### Option 2: Simplify Contracts
Remove generic types from interfaces (lose some type safety):

```php
interface HasRatingContract
{
    // Remove generic: MorphToMany<Rating, static>
    public function ratings(): MorphToMany;
}
```

## Permanent Guardrail
**Never add `@phpstan-ignore` or baselines for generic type errors** - document them instead in `docs/wiki/`.

## Status
- [ ] PHPStan level 5: **3 generic type errors** (known limitation)
- [x] All other Modules: **0 errors**
- [x] 4918 files analyzed

## Related
- Story 8-121: PHPStan Modules Full Quality Gate
- PHPStan: https://phpstan.org/blog/whats-up-with-template-covariant
- Larastan generic support: limited for Eloquent relationships

## False Friend
- "Generic type errors are code bugs" → FALSE. These are PHPStan/Larastan type inference limitations.
