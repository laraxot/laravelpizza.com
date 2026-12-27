---
title: "Rating · Storie e requisiti parte e"
type: reference
qmd: "Rating Storie e requisiti parte e indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte e

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Dipendenze e confini del modulo Rating](#dependencies-d73fb2a7e2) · `bmad/roadmap/dependencies.md`
- [Metriche e obiettivi di qualità](#metrics-dc53c6e031) · `bmad/roadmap/metrics.md`
- [Fasi di Sviluppo del Modulo Rating](#phases-b6728943fb) · `bmad/roadmap/phases.md`
- [Checklist Qualità Modulo Rating](#quality-1902212e4a) · `bmad/roadmap/quality.md`
- [Rating Module Roadmap](#readme-3f9acc1d06) · `bmad/roadmap/readme.md`
- [Visione del Modulo Rating](#vision-227aad3a11) · `bmad/roadmap/vision.md`
- [Roadmap: Rating, il modulo più piccolo con la coscienza più pulita](#roadmap-miglioramenti-0cbc8d82da) · `bmad/roadmap-miglioramenti.md`
- [Product Roadmap - Rating Module](#roadmap-9a47d10534) · `bmad/roadmap.md`
- [Module Schema](#schema-60cb35c06b) · `bmad/schema.md`
- [Schemaless Attributes - Errori e Correzioni](#schemaless-attributes-errors-b55bee35e6) · `bmad/schemaless-attributes-errors.md`
- [Schemaless Attributes: Rating Module](#schemaless-attributes-39e43ad262) · `bmad/schemaless-attributes.md`
- [Rating: scopo, confini e come servirlo meglio](#scopo-4ddc20f546) · `bmad/scopo.md`
- [second brain](#second-brain-cf34d0b907) · `bmad/second-brain.md`
- [Un criterio di valutazione con risposta a scelta: analisi](#select-nelle-valutazioni-analisi-9348246c4e) · `bmad/select-nelle-valutazioni-analisi.md`
- [Rating: Setup Guide](#setup-guide-44acebc671) · `bmad/setup-guide.md`
- [Rating - Sprint Planning Meeting](#sprint-planning-meeting-2b3795fbe3) · `bmad/sprint-planning-meeting.md`
- [Sprint Planning: Rating Module](#sprint-planning-dbd6dbf28c) · `bmad/sprint-planning.md`
- [Rating Module - Sprint Planning](#sprint-planning-0fe3056893) · `bmad/sprint_planning.md`
- [Story 18.56: Accessor ratings_by_id e ratingValuePath in HasRatingsTrait](#18-56-ratings-by-id-accessor-story-1101d6857d) · `bmad/stories/18.56-ratings-by-id-accessor.story.md`
- [BaseRating xls_export_value: txt del figlio selezionato (export riusabile)](#18-58-xls-export-value-selected-child-story-66f36f4df8) · `bmad/stories/18.58-xls-export-value-selected-child.story.md`
- [RatingsHostStub: harness getClassName senza backtrace fragile](#18-59-ratings-hoststub-getclassname-harness-story-fd3abb0c02) · `bmad/stories/18.59-ratings-hoststub-getclassname-harness.story.md`
- [ratingXlsFields: catalogo colonne XLS riusabile (schemaless)](#18-60-rating-xls-fields-catalog-story-ea65251f04) · `bmad/stories/18.60-rating-xls-fields-catalog.story.md`
- [D-8: HasRatingValuesFilter: note filled conta come valutata](#5-141-has-rating-values-filter-note-story-62bec287b0) · `bmad/stories/5.141-has-rating-values-filter-note.story.md`

<a id="dependencies-d73fb2a7e2"></a>

## Dipendenze e confini del modulo Rating

Fonte `bmad/roadmap/dependencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Dipendenze e confini del modulo Rating"
type: guide
tags: [dependencies, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "dependencies"
status: superseded
superseded_by: ../../roadmap/dependencies.md
~~~

</details>

# Dipendenze e confini del modulo Rating

Relazioni con altri moduli e pacchetti, cosa il modulo **dipende** e da cosa può essere **usato**.

---

## Dipendenze in ingresso (il Rating dipende da)

- **Laravel / Framework**: Laravel 13, Eloquent, migrazioni, container.
- **Xot**: classi base Filament (`XotBaseResource`, `XotBasePage`, …), convenzioni di namespace e traduzioni, eventuale `XotBaseMigration`.
- **Spatie (se in uso)**: es. `spatie/schemaless-attributes` per `extra_attributes` sul modello Rating (vedi [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac)); versioni allineate al `composer.json` del modulo.
- **Nessun modulo di dominio applicativo**: Rating non deve dipendere da User, Patient, Cms, ecc. per la sua logica core.

---

## Dipendenze in uscita (chi usa il Rating)

- **Moduli consumer**: qualsiasi modulo che necessiti di valutazioni (es. User per reputazione, servizi per rating qualità, contenuti per rating utenti). Integrazione tramite:
  - uso del trait `HasRatingsTrait` sui modelli rateable;
  - chiamata ad Actions esposte per calcolo/aggregazione;
  - eventuale uso di Resource/Widget Filament generici del modulo Rating.
- **Filament / Admin**: pannello admin può registrare le Resource del modulo Rating per gestire criteri e (se previsto) punteggi.

---

## Rischio dipendenze circolari

- **Regola**: il modulo Rating non deve importare modelli o servizi da moduli “consumer”. Le dipendenze devono essere solo verso framework, Xot e pacchetti generici.
- **Verifica**: nessun `use Modules\<AltroModulo>\` nei file sotto `Modules/Rating/` (eccetto test che mockano o usano modelli fittizi).

---

## Versioni minime (riferimento)

- PHP 8.2+
- Laravel ^12.0
- Filament ^5.0 (se usato)
- Estensioni e pacchetti come da `Modules/Rating/composer.json`.


<a id="metrics-dc53c6e031"></a>

## Metriche e obiettivi di qualità

Fonte `bmad/roadmap/metrics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Metriche e obiettivi di qualità"
type: guide
tags: [metrics, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "metrics"
status: superseded
superseded_by: ../../roadmap/metrics.md
~~~

</details>

# Metriche e obiettivi di qualità

Indicatori misurabili per lo stato del modulo e il successo delle fasi.

---

## Qualità codice

| Metrica | Obiettivo | Come verificare |
|--------|-----------|-----------------|
| PHPStan | 0 errori Level 10 | `./vendor/bin/phpstan analyse Modules/Rating --memory-limit=-1` da `laravel/` |
| Strict types | 100% file PHP | `declare(strict_types=1);` in ogni file |
| Return types | 100% metodi pubblici/protetti | Analisi manuale o PHPStan |
| Estensione base | Tutti i modelli | Ogni modello estende `BaseModel` del modulo |

---

## Test

| Metrica | Obiettivo | Come verificare |
|--------|-----------|-----------------|
| Test esistenti | Almeno 1 test feature/unit per flusso rating | `php artisan test --filter=Rating` |
| Test passano | 100% | Nessun test skipped/failed in CI o locale |
| Test in PHPStan | Inclusi | Nessuna esclusione di `Modules/Rating/tests` in phpstan.neon |

---

## Documentazione

| Metrica | Obiettivo | Come verificare |
|--------|-----------|-----------------|
| roadmap.md | Indice con link a roadmap/ | Presenza e link relativi a vision, phases, quality |
| architecture.md | Allineato a codice | Riferimenti a trait, modelli, relazioni corretti |
| roadmap/ | vision, phases, quality (+ opzionali) | File presenti e link relativi funzionanti |
| Naming .md | Solo minuscolo, no date nei nomi | Convenzioni progetto |

---

## Traduzioni

| Metrica | Obiettivo | Come verificare |
|--------|-----------|-----------------|
| Chiavi navigation/fields/actions | Piene, non placeholder | Nessun valore tipo `resource.navigation` |
| Lingue | it (obbligatorio), en (opzionale) | File in `lang/it/` e eventuale `lang/en/` |

---

## Integrazione (Fase 3)

| Metrica | Obiettivo | Come verificare |
|--------|-----------|-----------------|
| Doc integrazione | Un documento o sezione dedicata | Spiega uso trait + Action da modulo consumer |
| Dipendenze circolari | Zero | Nessun use di moduli consumer in Rating |


<a id="phases-b6728943fb"></a>

## Fasi di Sviluppo del Modulo Rating

Fonte `bmad/roadmap/phases.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fasi di Sviluppo del Modulo Rating"
type: guide
tags: [phases, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "phases"
status: superseded
superseded_by: ../../roadmap/phases.md
~~~

</details>

# Fasi di Sviluppo del Modulo Rating

## Fase 1 · Stabilizzazione della base tecnica

### Obiettivi

- Portare il modulo a **PHPStan Level 10** senza errori.
- Allineare tutte le dipendenze e il codice a **Laravel 13** e **Filament v5**.
- Garantire che il modulo sia **sicuro da riutilizzare** in altri progetti Laraxot senza regressioni.

### Attività

- Normalizzare namespace, tipi di ritorno e nullable secondo le regole Laraxot Core.
- Verificare che tutti i modelli del modulo estendano il `BaseModel` corretto del modulo.
- Adeguare eventuali Resource / Widget Filament alle XotBase classes e alle regole:
  - niente `->label()` / `->placeholder()` / `->helperText()`
  - array con **chiavi stringa** per `getTableColumns()`, `getTableFilters()`, `getInfolistSchema()`.
- Aggiungere o correggere test Pest minimi ma significativi sulla logica di rating.

## Fase 2 · Funzionalità core di rating

### Obiettivi

- Implementare in modo stabile il **trait `HasRatingsTrait`** e le sue relazioni pivot.
- Consentire la configurazione di **criteri di valutazione** con campi chiari (nome, descrizione, peso, scala, attivo, ecc.).
- Definire regole di validazione configurabili per l’inserimento/aggiornamento dei punteggi.

### Attività

- Disegnare e documentare il modello dati:
  - tabella criteri
  - eventuale tabella di configurazione scala/valori
  - pivot per collegare entità valutate e punteggi.
- Estrarre la logica di calcolo del punteggio in Actions riusabili (es. `ComputeRatingAction`, `UpdateRatingAggregateAction`).
- Scrivere test di integrazione che coprano:
  - creazione di un rating
  - aggiornamento
  - cancellazione/logica di soft delete se prevista.

## Fase 3 · Integrazione con moduli consumer

### Obiettivi

- Fornire pattern chiari per l’integrazione con altri moduli (es. User, Patient, Cms, ecc.).
- Garantire che le traduzioni siano complete in italiano e inglese per tutti i concetti di rating.
- Documentare scenari di utilizzo tipici (es. valutazione di utenti, servizi, contenuti).

### Attività

- Definire esempi di integrazione in documentazione (non hardcodare riferimenti ad un singolo modulo consumer).
- Aggiungere esempi di componenti Filament (widget/list) puramente dimostrativi per mostrare l’uso del modulo.
- Allineare file di traduzione `lang/it` e `lang/en` con struttura espansa (navigation, fields, actions, messages).

---

Per i **criteri di accettazione** dettagliati e verificabili di ogni fase si veda [acceptance-criteria.md](raccolta-storie-e-requisiti-parte-d.md#acceptance-criteria-be00f9033a).
Per le **metriche** di qualità e test si veda [metrics.md](raccolta-storie-e-requisiti-parte-e.md#metrics-dc53c6e031).


<a id="quality-1902212e4a"></a>

## Checklist Qualità Modulo Rating

Fonte `bmad/roadmap/quality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Checklist Qualità Modulo Rating"
type: guide
tags: [quality, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "quality"
status: superseded
superseded_by: ../../roadmap/quality.md
~~~

</details>

# Checklist Qualità Modulo Rating

Questa checklist serve come riferimento operativo per mantenere il modulo `Rating` allineato agli standard Laraxot (PHPStan Level 10, PSR-12, documentazione aggiornata).

## Qualità del codice

- [ ] Tutti i file PHP espongono `declare(strict_types=1);`.
- [ ] Tutte le funzioni e i metodi hanno tipi di ritorno espliciti.
- [ ] Nessun uso di `mixed` se non strettamente necessario (e documentato).
- [ ] Nessun modello estende direttamente `Illuminate\Database\Eloquent\Model` o `Modules\Xot\Models\XotBaseModel`: si usa sempre il `BaseModel` del modulo.
- [ ] Nessun uso di `property_exists()` sui modelli Eloquent.
- [ ] Nessun override di `table()` o di metodi marcati come `final` nelle XotBase classes.

## Static analysis e testing

- [ ] PHPStan Level 10 per l’intero modulo:
  - comando di riferimento in `laravel/`:
    `./vendor/bin/phpstan analyse Modules/Rating --memory-limit=-1`
- [ ] Copertura di test Pest per:
  - creazione/aggiornamento/cancellazione di un rating
  - calcolo dei punteggi aggregati principali
  - interazione base di eventuali trait (es. `HasRatingsTrait`).
- [ ] Nessun test escluso da PHPStan: i test devono passare anche l’analisi statica.

## Filament e UI (se presenti)

- [ ] Nessun uso di `->label()`, `->placeholder()`, `->helperText()` nei componenti Filament.
- [ ] I metodi `getTableColumns()`, `getTableFilters()`, `getInfolistSchema()` ritornano sempre `array<string, Component>`.
- [ ] Tutti i Resource/Page/Widget estendono le classi `XotBase*` corrette, non direttamente quelle Filament.
- [ ] Le configurazioni JavaScript embeddate nei widget seguono i pattern documentati (nowdoc/heredoc, nessun copia/incolla fragile).

## Traduzioni e documentazione

- [ ] Traduzioni complete in `Modules/Rating/lang/it/` e, quando necessario, in `lang/en/`.
- [ ] Nessuna data nei nomi file `.md` e nessuna data nel contenuto (le informazioni temporali vivono nei changelog o nella storia git).
- [ ] Documentazione aggiornata in:
  - `Modules/Rating/docs/roadmap.md` (vista di insieme)
  - file specifici in `Modules/Rating/docs/roadmap/`.
- [ ] Link sempre relativi tra documenti (mai URL assolute del filesystem).


<a id="readme-3f9acc1d06"></a>

## Rating Module Roadmap

Fonte `bmad/roadmap/readme.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module Roadmap"
type: index
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "rating module roadmap rating"
status: superseded
superseded_by: ../../roadmap/README.md
~~~

</details>

# Rating Module Roadmap

> "Rating and evaluation system for the Laraxot ecosystem with support for reviews, ratings, and feedback."

## 🎯 Vision

Provide a **flexible rating system** that supports:

- ✅ Multi-entity rating
- ✅ Review collection
- ✅ Rating aggregation
- ✅ Feedback management
- ✅ Rating analytics
- ✅ Anti-fraud measures

## 📊 Current Status

### Overall Progress: 75% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Rating System | ✅ Complete | 100% |
| Reviews | ✅ Complete | 100% |
| Aggregation | ✅ Complete | 100% |
| Analytics | 🔄 In Progress | 60% |
| Anti-fraud | 🔄 In Progress | 40% |

## 🏗️ Key Features

### 1. Rating System
- Star ratings
- Numerical ratings
- Custom rating scales
- Rating criteria
- Rating weights

### 2. Reviews
- Text reviews
- Photo reviews
- Video reviews
- Rich content
- Moderation tools

### 3. Aggregation
- Average ratings
- Weighted averages
- Rating distributions
- Trend analysis
- Comparative ratings

### 4. Analytics
- Rating trends
- User behavior
- Rating patterns
- Performance metrics
- Export capabilities

---


<a id="vision-227aad3a11"></a>

## Visione del Modulo Rating

Fonte `bmad/roadmap/vision.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Visione del Modulo Rating"
type: guide
tags: [vision, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "vision"
status: superseded
superseded_by: ../../roadmap/vision.md
~~~

</details>

# Visione del Modulo Rating

Il modulo `Rating` ha l'obiettivo di fornire un'infrastruttura **agnostica e riusabile** per la gestione di criteri di valutazione e punteggi, indipendente dal dominio applicativo specifico.

## Obiettivi di business

- Definire un modello di **rating generico** applicabile a qualunque entità (utente, servizio, struttura, progetto, ecc.).
- Supportare scenari in cui **più moduli** consumano il sistema di rating senza duplicare logica o tabelle.
- Permettere la configurazione di **criteri di valutazione** flessibili (peso, scala, vincoli) mantenendo la semplicità d’uso.
- Abilitare reportistica e analisi sui punteggi senza introdurre logica di domain-specific nel modulo Rating.

## Obiettivi tecnici

- Esposizione di un `HasRatingsTrait` riusabile, con relazioni pivot tipizzate e documentate.
- Calcolo di punteggi aggregati (media, somma, pesata, ecc.) demandato ad **Actions dedicate**, non a controller o view.
- Allineamento completo con:
  - PHP 8.2+ e `declare(strict_types=1);`
  - Laravel 13 e pattern Eloquent moderni
  - Filament v5 per eventuali UI di amministrazione/configurazione.
- Integrazione naturale con il sistema di traduzioni modulare Laraxot (naming chiavi coerente e nessuna label hardcoded).

## Confini del modulo

- Il modulo **non** deve conoscere i dettagli di business dei moduli che usano il rating (es. Patient, Dental, ecc.).
- Il modulo espone:
  - Modelli e relazioni base
  - Actions per calcolo/aggiornamento dei punteggi
  - Eventuali widget/risorse Filament generiche
- I moduli consumer si occupano di:
  - Collegare le proprie entità alla infrastruttura di rating
  - Definire le esperienze utente (UI/UX, workflow)

## Non-goals (fuori ambito)

- **Logica di business specifica per dominio**: es. “rating dentisti” o “rating articoli” resta nei moduli applicativi; Rating fornisce solo strumenti generici (trait, criteri, aggregazione).
- **UI pubblica di voto**: eventuali form/widget per votare sono costruiti dai moduli consumer; Rating può fornire solo widget/admin generici.
- **Gamification o livelli utente**: badge, livelli, punti esperienza non fanno parte del modulo Rating (possono usare i dati di rating come input).


<a id="roadmap-miglioramenti-0cbc8d82da"></a>

## Roadmap: Rating, il modulo più piccolo con la coscienza più pulita

Fonte `bmad/roadmap-miglioramenti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Roadmap: Rating, il modulo più piccolo con la coscienza più pulita"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "roadmap   rating, il modulo più piccolo con la coscienza più pulita rating"
status: superseded
superseded_by: ../roadmap-miglioramenti.md
~~~

</details>

# Roadmap: Rating, il modulo più piccolo con la coscienza più pulita

> Numeri misurati: [`docs/cosa-migliorare.md`](raccolta-storie-e-requisiti-parte-b.md#cosa-migliorare-b8d38d8ef1) (80,
> 2026-09-01): PHPStan 0, PHPMD app/ 38 ⚠, Code 97.6, Arch 78.6, 125 casi
> test, coverage 80,8%. Coverage più alta dei cinque moduli qui analizzati e
> il Code score migliore: coerente con quello che segue, un modulo piccolo
> che si prende cura di sé: con l'eccezione dei due trait morti sotto.

59 file PHP, il più snello dei cinque moduli qui analizzati, e l'unico dove i
`@phpstan-ignore` trovati in `app/` non sono scuse ma referti firmati:

```
app/Models/Traits/RatingTrait.php:20
/** @phpstan-ignore trait.unused (verificato zero consumer in questo repo il 2026-09-01) */

app/Models/Traits/HasRating.php:12
/** @phpstan-ignore trait.unused (verificato zero consumer reale il 2026-09-01 -
solo riferimenti a `HasRatingContract`/namespace `Actions\HasRating\*`, non `use HasRating;`) */
```

Questa è la differenza fra sopprimere un errore e *chiudere un'indagine*: chi
ha scritto quel commento ha verificato, con data, che nessuno usa quei trait,
e lo ha scritto per il prossimo che passa di lì: coerente con la regola di
questo progetto per cui "ogni soppressione nasconde un errore vero" finché
non è dimostrato il contrario. Qui il contrario è dimostrato. Il passo
successivo, ovvio e mai fatto: **se sono morti da prima del 2026-09-01,
cancellali**. Un `@phpstan-ignore` con verifica scritta sopra è un cadavere
con l'autopsia già firmata; lasciarlo lì è solo procrastinazione con le
credenziali in regola.

## Tre repository path che non portano da nessuna parte in CI

`composer.json` dichiara `repositories` verso `../Xot`, `../Tenant`, `../UI`
- ma **nessuno di questi tre nomi compare nel blocco `require`**. Sono
dipendenze fantasma: dichiarate per l'IDE o per un'epoca passata del modulo,
mai effettivamente richieste da composer. In un monorepo va bene, il
resolver le ignora; ma è il primo indizio, insieme a `require-dev: []`, che
questo `composer.json` non è mai stato pensato per un `composer install`
standalone. Se Rating dovesse mai avere una pipeline CI reale (il progetto ci
sta lavorando adesso, modulo per modulo), quei path repository vanno
sostituiti con i veri repository VCS GitHub (`laraxot/module_xot_fila5`,
`laraxot/module_tenant_fila5`, `laraxot/module_ui_fila5`: il pattern di
naming è meccanico) oppure rimossi se davvero non servono.

## 172 documenti per 59 file di codice

Un rapporto di quasi 3 documenti per ogni file PHP. `bad-practices.md` e
`BAD_PRACTICES.md` coesistevano (collisione di case, lo stesso pattern già
visto altrove nel monorepo), così come `best-practices.md` /
`BEST_PRACTICES.md`. Su un filesystem case-insensitive questi sarebbero già
un errore fatale; sopravvivevano solo perché Linux è permissivo, non
perché qualcuno li avesse voluti entrambi. `docs/00-INDEX.md` esiste, quindi
il modulo ha già un punto d'ingresso: usarlo per marcare come deprecati (o
cancellare) i cluster duplicati sarebbe più utile di scriverne un altro.

**Aggiornamento 2026-09-02**: `bad-practices.md`/`BAD_PRACTICES.md` erano
byte-identici, cancellata la copia uppercase. `best-practices.md`/
`BEST_PRACTICES.md` NON erano deduplicabili per contenuto: uno rimandava a
un canonical Themes vuoto (`.gitkeep-Modules`), l'altro descriveva classi
(`RatingService`, `RatingStar`, `AverageRating`) inesistenti nel modulo -
verificato con grep, zero risultati. Nessuno dei due era tenibile; sostituiti
con una nota onesta in `best-practices.md`, vedi quel file.

## Priorità concrete

1. ~~Cancellare `RatingTrait`/`HasRating` se l'indagine del 2026-09-01 regge
   ancora~~: riverificato 2026-09-02: zero consumer, ancora vero. Tenuti con
   motivo scritto (`@phpstan-ignore trait.unused`), non cancellati: sono API
   di piattaforma dichiarate, non morte per errore. Vedi
   `docs/chat/phpstan-ignore-audit-2026-09-02.md`.
2. Popolare `require-dev` e decidere il destino dei tre `repositories` path
   inutilizzati, come primo passo verso una CI reale.
3. ~~Deduplicare `bad-practices.md`/`BAD_PRACTICES.md` e
   `best-practices.md`/`BEST_PRACTICES.md`~~: fatto 2026-09-02.

Rating è il modulo di questi cinque più vicino a essere davvero pulito: gli
basta smettere di accumulare fantasmi: di trait e di file: invece di
continuare a documentarli.


<a id="roadmap-9a47d10534"></a>

## Product Roadmap - Rating Module

Fonte `bmad/roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Product Roadmap - Rating Module"
type: guide
tags: [roadmap, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "roadmap"
related:
  - "./root-file-policy.md"
status: superseded
superseded_by: ../roadmap.md
~~~

</details>

# Product Roadmap - Rating Module

## 🎯 Vision & Strategy
Develop the Rating Module as a high-performance, specialized component of the Laraxot ecosystem.

## 🗓️ Timeline
### Q1 2026: Foundation
- Standardize Rating Module Documentation - *Status: Shipped*
- PHPStan Level 10 Audit - *Status: In Progress*


<a id="schema-60cb35c06b"></a>

## Module Schema

Fonte `bmad/schema.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Module Schema"
module: "Rating"
created: "2026-04-15T08:28:47Z"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "rating module schema rating"
status: superseded
superseded_by: ../schema.md
~~~

</details>

# Rating Module Schema

> **Purpose:** Defines folder rules, frontmatter standards, and workflows for AI agents.

## Module Identity

- **Name:** Rating
- **Type:** Laravel Module (Laraxot)
- **Location:** `laravel/Modules/Rating/`
- **Docs:** `laravel/Modules/Rating/docs/`

## Wiki Rules

### raw/ Rules
- ✅ Immutable: AI reads but never modifies or deletes
- ✅ Drop liberally: articles, code snippets, decisions
- ✅ Subdivide by type: `articles/`, `papers/`, `code-examples/`, `decisions/`

### wiki/ Rules
- ✅ AI-owned: synthesizes raw documents into structured knowledge
- ✅ Every page MUST have YAML frontmatter
- ✅ Link related pages via `related:` in frontmatter
- ✅ Update `index.md` and `log.md` after each operation

### YAML Frontmatter Standard

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison
sources:
  - ../raw/articles/filename.md
related:
  - concepts/related-concept.md
  - entities/related-entity.md
created: 2026-04-15T10:00:00Z
updated: 2026-04-15T14:30:00Z
confidence: high|medium|low
---
```

## Workflows

### Ingest Workflow

1. Human drops file in `raw/`
2. AI reads raw file
3. AI creates/updates wiki pages in `concepts/`, `entities/`, `sources/`
4. AI updates `index.md` with new entries
5. AI appends to `log.md` with timestamp
6. AI commits changes

### Query Workflow

1. AI reads `wiki/index.md` to find relevant pages
2. AI reads linked `wiki/concepts/` and `wiki/entities/` files
3. AI synthesizes answer with file citations
4. If high-value insight, AI suggests filing as `wiki/comparisons/new-page.md`

### Lint Workflow

1. AI scans all wiki pages for broken links
2. AI flags pages with no `related:` links (orphans)
3. AI detects contradictions across pages
4. AI suggests missing concepts based on uningested `raw/` files
5. AI updates `log.md` with lint results

---

**Maintained By:** All AI agents working on Rating
**Last Updated:** 2026-04-15T08:28:47Z


<a id="schemaless-attributes-errors-b55bee35e6"></a>

## Schemaless Attributes - Errori e Correzioni

Fonte `bmad/schemaless-attributes-errors.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Schemaless Attributes - Errori e Correzioni"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "schemaless attributes - errori e correzioni rating"
~~~

</details>

# Schemaless Attributes - Errori e Correzioni

**Modulo**: Rating
**Data**: 2026-02-11
**Status**: FIX APPLICATI

---

## Errori Trovati

### 1. Rating estende BaseModel invece di BaseRating (DRY Violation)

**File**: `app/Models/Rating.php`

**Problema**: `Rating` estendeva `BaseModel` e duplicava tutto il codice di `BaseRating`:
- `casts()` identico
- `$fillable` identico
- `linkedTo()` identico
- `registerMediaConversions()` identico
- `scopeWithExtraAttributes()` diverso (conflittuale)

**Fix**: `Rating` ora estende `BaseRating`, rimuovendo tutto il codice duplicato.

**Riferimento**: https://github.com/spatie/laravel-schemaless-attributes

### 2. Scope scopeWithExtraAttributes() Conflittuale

**Problema**: Due implementazioni diverse e incompatibili:

**Rating.php** (ERRATO - senza parametri, solo `modelScope()`):
```php
public function scopeWithExtraAttributes(Builder $query): Builder
{
    if (isset($this->extra_attributes) && is_object($this->extra_attributes)
        && method_exists($this->extra_attributes, 'modelScope')) {
        $result = $this->extra_attributes->modelScope();
        if ($result instanceof Builder) {
            return $result;
        }
    }
    return $query;
}
```

**BaseRating.php** (CORRETTO - con parametri per filtrare):
```php
public function scopeWithExtraAttributes(Builder $query, array|string $attributes = [], mixed $value = null): Builder
{
    if (is_string($attributes) && $value !== null) {
        return $query->where("extra_attributes->{$attributes}", $value);
    }
    if (is_array($attributes)) {
        foreach ($attributes as $key => $val) {
            $query = $query->where("extra_attributes->{$key}", $val);
        }
    }
    return $query;
}
```

**Fix**: `Rating` eredita lo scope da `BaseRating`, che supporta:
- `Rating::withExtraAttributes('anno', 2024)->get()`
- `Rating::withExtraAttributes(['anno' => 2024, 'type' => 'foo'])->get()`

### 3. Migrazione Mancante per extra_attributes

**File**: `database/migrations/2023_01_01_000000_create_ratings_table.php`

**Problema**: La migrazione non creava la colonna `extra_attributes` (JSON).
Il modello definiva `'extra_attributes' => SchemalessAttributes::class` nei casts,
ma la colonna non esisteva nel database.

**Fix**: Aggiunta `$table->schemalessAttributes('extra_attributes')` nella sezione UPDATE.

### 4. PHPDoc Mismatch

**Problema**: Rating dichiarava `@method static Builder|Rating withExtraAttributes()`
(senza parametri), BaseRating dichiarava la versione corretta con parametri.

**Fix**: Unificato con l'ereditarieta', ora la signature corretta e' in BaseRating.

### 5. Deprecazione della Proprietà `$casts` per Schemaless Attributes ✅ RISOLTO

**Problema**: L'utilizzo della proprietà `protected $casts` è deprecato nelle versioni più recenti di Laravel. Il modello `BaseRating` è stato aggiornato per adottare il metodo `protected function casts(): array` per definire i casts, inclusi `SchemalessAttributes`.

**Fix Applicato**: La proprietà `$casts` è stata convertita nel metodo `casts()`.

```php
protected function casts(): array
{
    return [
        'extra_attributes' => \Spatie\SchemalessAttributes\Casts\SchemalessAttributes::class,
        // Altri casts...
    ];
}
```

---

## Pattern Corretto (da usare in tutti i moduli)

```php
// 1. Model setup: estendere BaseRating
class Rating extends BaseRating
{
    // Solo override specifici del modulo (connection, fillable aggiuntivi, etc.)
}

// 2. Migration: aggiungere colonna JSON
$table->schemalessAttributes('extra_attributes');

// 3. Query:
Rating::withExtraAttributes('anno', 2024)->get();
Rating::withExtraAttributes(['anno' => 2024, 'type' => 'performance'])->get();
Rating::where('extra_attributes->anno', 2024)->get();

// Via HasRatingsTrait (host model): syncRatingsWhere chiama
// Rating::getClassName()::withExtraAttributes($where): class-string del Rating del modulo caller.

// 4. Set attributes:
$rating->extra_attributes->set('anno', 2024);
$rating->save(); // OBBLIGATORIO!

// 5. Get attributes:
$anno = $rating->extra_attributes->get('anno', date('Y'));
```

---

## Riferimenti

- [spatie/laravel-schemaless-attributes](https://github.com/spatie/laravel-schemaless-attributes)
- [Laravel News Article](https://laravel-news.com/laravel-schemaless-attributes-package)
- [IndennitaResponsabilita Rating Usage](../../IndennitaResponsabilita/docs/rating-schemaless-usage.md)
- [Xot Schemaless Rules](../../Xot/docs/schemaless-attributes-rules.md)


<a id="schemaless-attributes-39e43ad262"></a>

## Schemaless Attributes: Rating Module

Fonte `bmad/schemaless-attributes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Schemaless Attributes: Rating Module"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "schemaless attributes   rating module rating"
~~~

</details>

# Schemaless Attributes: Rating Module

**Package**: [`spatie/laravel-schemaless-attributes`](https://github.com/spatie/laravel-schemaless-attributes)
**Status**: ✅ CORRECT (Rating extends BaseRating)

---

## Architecture

```
Rating (Modules\Rating\Models\Rating)
  └── extends BaseRating (Modules\Rating\Models\BaseRating)
        └── extends BaseModel (Modules\Rating\Models\BaseModel)
              └── extends XotBaseModel (Modules\Xot\Models\XotBaseModel)
```

`BaseRating` is the single source of truth for:
- `casts()`: defines `'extra_attributes' => SchemalessAttributes::class`
- `scopeWithExtraAttributes()`: filters by JSON attributes
- `$fillable`, `linkedTo()`, `registerMediaConversions()`

> [!IMPORTANT]
> Never duplicate these methods in `Rating.php`. Extend `BaseRating` instead.

---

## Setup Checklist

### 1. Model: Correct Cast

```php
// BaseRating.php: inherited by all Rating models
use Spatie\SchemalessAttributes\Casts\SchemalessAttributes;

/** @return array<string, string> */
protected function casts(): array
{
    return [
        'extra_attributes' => SchemalessAttributes::class,
        // ...
    ];
}
```

> [!WARNING]
> Use `Spatie\SchemalessAttributes\Casts\SchemalessAttributes` (with `Casts\`).
> NOT `Spatie\SchemalessAttributes\SchemalessAttributes`.

### 2. PHPDoc

```php
/**
 * @property \Spatie\SchemalessAttributes\SchemalessAttributes $extra_attributes
 * @method static Builder|Rating withExtraAttributes(array|string $attributes = [], mixed $value = null)
 */
```

### 3. Migration

```php
$table->schemalessAttributes('extra_attributes');
```

---

## Query Patterns

```php
// Single attribute filter
Rating::withExtraAttributes('anno', 2024)->get();

// Multiple attribute filter
Rating::withExtraAttributes(['anno' => 2024, 'type' => 'performance'])->get();

// Direct JSON path (alternative)
Rating::where('extra_attributes->anno', 2024)->get();
```

### Scope Implementation (BaseRating)

```php
public function scopeWithExtraAttributes(
    Builder $query,
    array|string $attributes = [],
    mixed $value = null
): Builder {
    if (is_string($attributes) && $value !== null) {
        return $query->where("extra_attributes->{$attributes}", $value);
    }
    if (is_array($attributes)) {
        foreach ($attributes as $key => $val) {
            $query = $query->where("extra_attributes->{$key}", $val);
        }
    }
    return $query;
}
```

---

## Get & Set Attributes

```php
// Set (always call save() after!)
$rating->extra_attributes->set('anno', 2024);
$rating->extra_attributes->set(['anno' => 2024, 'type' => 'performance']);
$rating->save();

// Get (with default)
$anno = $rating->extra_attributes->get('anno', (int) date('Y'));

// Dot notation for nested values
$value = $rating->extra_attributes->get('nested.property', 'default');

// Remove
$rating->extra_attributes->forget('key');
$rating->save();
```

---

## Common Errors

| Error | Why | Fix |
|-------|-----|-----|
| `$casts` property | Deprecated in Laravel 11+ | Use `protected function casts(): array` |
| Wrong import | Missing `Casts\` namespace | `use Spatie\...\Casts\SchemalessAttributes` |
| Scope ignores params | Old `modelScope()` pattern | Use `where("extra_attributes->{$key}", $value)` |
| Missing `save()` | Attributes not persisted | Always call `$model->save()` after set |
| `property_exists()` | Doesn't work with casts | Use `isset()` or `getAttribute()` |

---

## Integration with Laravel Data

```php
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Lazy;
use Spatie\LaravelData\Attributes\Validation\Max;

class RatingData extends Data {
    public function __construct(
        public string $title,
        #[Max(100)]
        public ?string $description = null,
        public Lazy|int|null $anno = null,
    ) {}

    public static function fromModel(Rating $rating): self {
        return new self(
            title: $rating->title ?? '',
            description: $rating->extra_attributes->get('description'),
            anno: Lazy::create(fn() => $rating->extra_attributes->get('anno')),
        );
    }
}
```

---

## References

- [spatie/laravel-schemaless-attributes](https://github.com/spatie/laravel-schemaless-attributes)
- [Laravel News Article](https://laravel-news.com/laravel-schemaless-attributes-package)
- [Xot Schemaless Guide](../../Xot/docs/spatie-schemaless-attributes.md)
- [IndennitaResponsabilita Usage](../../IndennitaResponsabilita/docs/rating-schemaless-usage.md)
- [Rating Errors & Fixes](raccolta-storie-e-requisiti-parte-e.md#schemaless-attributes-errors-b55bee35e6)


<a id="scopo-4ddc20f546"></a>

## Rating: scopo, confini e come servirlo meglio

Fonte `bmad/scopo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: scopo, confini e come servirlo meglio"
type: concept
module: Rating
status: active
created: 2026-09-02
updated: 2026-09-02
tags: [scopo, confini, valutazioni, schemaless, classi-base, filament, dipendenze]
qmd: "scopo rating valutazioni schemaless classi base foglie tabelle filament confini dipendenze"
~~~

</details>

# Rating: scopo, confini e come servirlo meglio

## Lo scopo, dedotto dal codice

Rating non è una foglia applicativa: è **una piattaforma**, come Xot e Sigma. Non
contiene le valutazioni di nessun dominio: contiene la forma che una valutazione ha in
questo progetto, e le classi Base che i moduli di dominio estendono per averla.

| Fatto | Dove si verifica | Cosa significa |
|---|---|---|
| 10 classi fuori dal modulo estendono `BaseRating` o `BaseRatingMorph` | `Modules/{Ptv,Performance,Progressioni,IndennitaResponsabilita,IndennitaCondizioniLavoro}/app/Models/Rating.php` e `RatingMorph.php` | ogni dominio ha i propri rating, sulla propria connessione, ma la stessa struttura |
| `BaseRatingResource`, `BaseRatingMorphResource`, `BaseRatingsTable`, `BaseRatingForm`, `BaseListRatings` | `app/Filament/Resources/` | il modulo esporta anche l'interfaccia, non solo il modello |
| `Modules/Ptv/app/Models/BaseScheda.php:111` compone `HasRatingsTrait` | `use HasRatingsTrait;` | la Scheda è valutabile perché compone un trait di Rating, non perché Rating conosca la Scheda |
| `$table->schemalessAttributes('extra_attributes')` su `ratings` | `database/migrations/2026_06_16_000003_create_ratings_table.php` | i criteri di valutazione non hanno colonne: cambiano senza migrazione |
| `require`: `spatie/laravel-schemaless-attributes`, `php ^8.3` | `composer.json` | un solo pacchetto terzo, ed è quello che regge lo schemaless |
| Due tabelle: `ratings` (il criterio) e `rating_morph` (la valutazione data, `nullableMorphs('model')` + `nullableUuidMorphs('user')`) | le 2 migrazioni | il criterio è un'entità, il voto è una relazione polimorfa |
| `protected $connection = 'rating'` | `app/Models/BaseModel.php:14`, `BaseMorphPivot.php:30` | default sovrascrivibile dalle foglie, che infatti lo sovrascrivono |

> **Rating è il vocabolario condiviso delle valutazioni: definisce cosa sia un criterio
> (`ratings`, senza schema fisso) e cosa sia una valutazione data (`rating_morph`,
> polimorfa), e offre le classi Base che cinque moduli di dominio estendono. Non
> conosce nessuno di quei domini.**

La direzione delle dipendenze è corretta e va detto: 38 file di Rating toccano
`Modules\Xot`, 2 toccano `Modules\Media`, **zero** toccano un modulo di dominio.
L'unica occorrenza di `Modules\Rating` dentro Xot
(`Modules/Xot/app/Models/XotBaseMorphPivot.php:85,93`) è in due commenti che usano
`RatingMorph` come esempio: non è un import.

La connessione `rating` è dichiarata esplicitamente in `config/localhost/database.php:264`,
ma non nella mappa del tenant di produzione `config/local/ptvx/database.php` (righe
25-46): lì esiste perché `TenantServiceProvider::mergeModuleConnections()`
(`Modules/Tenant/app/Providers/TenantServiceProvider.php:138-159`) la genera copiando la
default. È un giunto disponibile, non ancora usato.

## I confini, e dove oggi sono rotti

### Le colonne stanno nelle `Tables/`, ma sono scritte tre volte

La domanda canonica del progetto: *le colonne sono nelle `Tables/` o ancora nelle
Pages?*: su Rating ha una risposta a due facce.

Nelle Pages il debito è quasi chiuso, ma male: in
`RatingResource/Pages/BaseListRatings.php` il metodo `getTableColumns()` (righe 17-45)
è **dentro un docblock mai chiuso**: la riga 16 apre `/**`, il `*/` arriva solo alla
riga 45. Il metodo non è stato rimosso: è stato spento allargando un commento, e la
classe astratta che ne risulta è un guscio con una sola proprietà. In
`RatingMorphResource/Pages/ListRatingMorphs.php:19` invece `getTableColumns()` è vivo e
compila, ma `XotBaseListRecords` non lo chiama più (riga 64: la dichiarazione astratta è
commentata; righe 23-24: rimando esplicito a `XotBaseResource::table()`). Sei colonne
che nessuna pagina renderizza.

Nelle `Tables/` il debito è invece pieno: 5 classi per 2 Resource.

| Classe | Stato |
|---|---|
| `RatingResource/Tables/BaseRatingsTable.php` | astratta, **è la base vera**: la estendono `Progressioni` e `IndennitaResponsabilita` |
| `RatingResource/Tables/RatingsTable.php` | quella che `getTableClass()` risolve: ma estende `XotBaseResourceTable`, **non** `BaseRatingsTable`: le 9 colonne sono ricopiate identiche |
| `RatingResource/Tables/RatingTable.php` | mai risolta, mai estesa: gli unici riferimenti sono in `tests/Unit/RatingFilamentSchemaTest.php` |
| `RatingMorphResource/Tables/RatingMorphsTable.php` | quella risolta da `getTableClass()` |
| `RatingMorphResource/Tables/RatingMorphTable.php` | mai risolta; stesse colonne di `RatingMorphsTable` ma con modificatori diversi (`->numeric()`, `->limit(50)`, ordine differente). Viva solo nei test |

Due classi morte tenute in piedi da un file di test, e una duplicazione di nove colonne
fra la base condivisa e la classe concreta del modulo che la ospita.

### Le uniche due classi Filament del progetto che estendono Filament direttamente

`app/Filament/RelationManagers/RatingsRelationManager.php:16` e
`app/Filament/Resources/HasRatingResource/RelationManagers/RatingsRelationManager.php:16`
dichiarano entrambe `extends RelationManager`: la classe di Filament, non una
`XotBase*`. Sono due copie dello stesso file: differiscono per il namespace, per un
blocco di sei righe commentate e per un array di filtri scritto su una riga invece che
su due. Nei tre moduli esaminati (Activity, Job, Rating) sono le uniche due violazioni
della regola.

### Un modello senza tabella

`app/Models/Like.php:21` dichiara `protected $table = 'likes'`, ma **nessuna migrazione
in tutto il repository crea `likes`**. La regola "1 modello = 1 migrazione" è rotta dal
lato opposto a quello solito: non una tabella con due migrazioni, ma un modello senza
nessuna. Attorno gli gravitano `Models/Traits/HasLikes.php` e
`Contracts/HasLikeContract.php`: il secondo con zero riferimenti nel repo.

### Lo stesso nome per due contratti diversi

`RatingData` esiste due volte, e non sono due versioni della stessa classe:

| File | Base | Campi |
|---|---|---|
| `app/DataObjects/RatingData.php` | `final readonly class` | `title`, `score` (validato 0-5), `description`, `userId` |
| `app/Datas/RatingData.php` | `extends Spatie\LaravelData\Data` | `title`, `description`, `disabled`, `position`, `locale`, `image_url` |

Il codice applicativo usa solo la seconda (`app/Filament/Blocks/Rating.php:16`); la
prima è importata unicamente da `tests/Unit/RatingDataObjectTest.php`. La cartella
canonica del progetto è `Datas/`.

### Codice morto dichiarato tale e lasciato lì

- `app/Models/Traits/RatingTrait.php`: zero riferimenti nel repo
- `app/Contracts/HasLikeContract.php`: zero riferimenti
- `app/Models/Traits/HasRating.php`: porta in testa (riga 12) un
  `@phpstan-ignore trait.unused` con la nota *«verificato zero consumer reale il
  2026-09-01»*. La verifica è stata fatta, la conseguenza no
- `app/Aggregates/BettableAggregate.to_predict` e `BettableAggregate.to_rating`: due
  file da 296 byte senza estensione `.php`, residui di uno spostamento fra Rating e
  Predict rimasto a metà

### Confine con il dominio: da tenere d'occhio

`app/Filament/Actions/Table/BetTableAction.php`, `app/Enums/RuleEnum.php` e gli
`Aggregates` scommessa (`Bettable`) parlano un linguaggio che non è quello delle
valutazioni. Non è una violazione misurata: non c'è un import di modulo di dominio in
nessuno di questi file: ma è il punto da cui una piattaforma comincia a diventare
un'applicazione.

## Come servire meglio lo scopo

### 1. Una sola definizione di colonne per Resource

Far estendere `BaseRatingsTable` a `RatingsTable` e togliere le nove colonne ricopiate;
cancellare `RatingTable.php` e `RatingMorphTable.php` insieme agli assert che le tengono
vive in `tests/Unit/RatingFilamentSchemaTest.php`. Se una colonna serve solo a Rating e
non alle foglie, si sovrascrive `getTableColumns()` nella concreta: è esattamente il
motivo per cui la base è astratta.

```bash
cd laravel && find Modules/Rating/app/Filament/Resources/*/Tables -name '*.php' | wc -l   # oggi 5, obiettivo 3
```

### 2. Riportare i RelationManager sotto `XotBase*` e tenerne uno

Cancellare `app/Filament/RelationManagers/RatingsRelationManager.php` (fuori dalla
gerarchia delle Resource) e far estendere alla copia superstite la base Xot invece di
`Filament\Resources\RelationManagers\RelationManager`. Sono le uniche due classi
Filament dei tre moduli fuori regola: chiuderle riporta il conteggio a zero.

```bash
cd laravel && grep -rn 'extends RelationManager\b' --include=*.php Modules/Rating/app | wc -l   # oggi 2, obiettivo 0
```

### 3. Decidere su `Like`

Due strade oneste: o `likes` è un concetto del progetto e ha diritto alla sua migrazione
(`{timestamp}_create_likes_table.php`, `XotBaseMigration`, `nullableMorphs('likeable')`),
o non lo è e allora `Like.php`, `HasLikes.php` e `HasLikeContract.php` escono dal repo.
La terza strada: un modello che punta a una tabella inesistente: è quella che rompe
al primo `Like::query()`.

```bash
cd laravel && grep -rl "'likes'" --include=*.php Modules/*/database/migrations database/migrations | wc -l   # oggi 0
```

### 4. Un solo `RatingData`, sotto `Datas/`

Cancellare `app/DataObjects/RatingData.php` e, se la validazione `0 <= score <= 5` ha
valore, portarla come regola dentro `app/Datas/RatingData.php`. Aggiornare
`tests/Unit/RatingDataObjectTest.php`, che è l'unico consumatore della versione da
rimuovere. La cartella `DataObjects/` sparisce.

```bash
cd laravel && ls Modules/Rating/app/DataObjects 2>/dev/null | wc -l   # obiettivo: 0
```

### 5. Rimuovere ciò che è già stato dichiarato morto

`RatingTrait`, `HasLikeContract`, `HasRating` (quest'ultimo con la nota di verifica già
scritta nel file) e i due `BettableAggregate.to_*`. Un `@phpstan-ignore trait.unused` è
una diagnosi, non una cura: se la verifica è stata fatta e ha detto "zero consumer", il
passo successivo è la cancellazione, non l'annotazione.

```bash
cd laravel && ls Modules/Rating/app/Aggregates/*.to_* 2>/dev/null | wc -l   # obiettivo: 0
cd laravel && grep -rn '@phpstan-ignore trait.unused' --include=*.php Modules/Rating/app | wc -l   # obiettivo: 0
```

## Cosa NON è compito di Rating

- **Non** conosce la Scheda, la Performance, la Progressione, l'Indennità. Se una classe
  di Rating nominasse uno di quei concetti, quel codice sarebbe della foglia: vale qui
  la stessa regola di direzione che vale per Sigma verso Ptv.
- **Non** definisce la scala di valutazione. È il senso di `extra_attributes` schemaless:
  chi valuta decide i criteri, il modulo garantisce solo che siano persistiti e
  tracciabili.
- **Non** possiede i modelli concreti delle foglie. `Modules/Performance/app/Models/Rating.php`
  è di Performance: Rating fornisce `BaseRating`, non il figlio.
- **Non** ospita UI di dominio. Una Resource che filtra per anno di scheda o per reparto
  appartiene alla foglia che estende `BaseRatingResource`, non alla base.
- **Non** è il posto delle scommesse. `Bettable`/`BetTableAction` sono lessico di
  Predict: se restano qui, restano come debito dichiarato, non come funzionalità.

## Verifica

```bash
cd laravel

# 1. Rating è una piattaforma: le foglie lo estendono, lui non le conosce
grep -rl 'extends BaseRating\b\|extends BaseRatingMorph\b' --include=*.php Modules/ \
  | grep -v '^Modules/Rating/' | wc -l                                       # oggi 10
for m in Ptv Performance Progressioni Sigma IndennitaResponsabilita IndennitaCondizioniLavoro; do
  echo "$m: $(grep -rl "Modules\\\\$m\\\\" Modules/Rating/app | wc -l)"      # tutti 0
done

# 2. una sola classe Tables per Resource (+ la base astratta condivisa)
find Modules/Rating/app/Filament/Resources/*/Tables -name '*.php' | wc -l    # oggi 5, obiettivo 3

# 3. nessuna estensione diretta di Filament
grep -rn 'extends RelationManager\b' --include=*.php Modules/Rating/app | wc -l   # oggi 2, obiettivo 0

# 4. 1 modello = 1 migrazione, in entrambe le direzioni
ls Modules/Rating/app/Models/*.php | wc -l                                   # oggi 8 (5 astratti/base + 3 concreti)
ls Modules/Rating/database/migrations/*.php | wc -l                          # oggi 2: ratings + rating_morph
grep -rl "'likes'" --include=*.php Modules/*/database/migrations database/migrations | wc -l   # oggi 0: Like non ha tabella

# 5. un solo RatingData, niente DataObjects/
ls Modules/Rating/app/DataObjects 2>/dev/null | wc -l                        # obiettivo 0

# 6. codice dichiarato morto
grep -rn '@phpstan-ignore trait.unused' --include=*.php Modules/Rating/app | wc -l   # obiettivo 0
ls Modules/Rating/app/Aggregates/*.to_* 2>/dev/null | wc -l                  # obiettivo 0

# 7. no-services
ls Modules/Rating/app/Services 2>/dev/null | wc -l                           # oggi 0, deve restare 0

# 8. analisi statica, config di progetto, nuda
./vendor/bin/phpstan analyse Modules/Rating                                  # deve restare a 0 errori
```

## Collegamenti

- [quality-audit.md](raccolta-storie-e-requisiti-parte-d.md#quality-audit-646020474e): i numeri di qualità già misurati
- [Sigma: scopo](../../Sigma/docs/scopo.md): la stessa disciplina su un altro modulo di piattaforma
- [parental-sti-filament-schemas](../../../../../docs/wiki/rules/parental-sti-filament-schemas.md): perché ogni figlio ha bisogno delle proprie classi Schema
- [migration-filename-from-model-name](../../../../../docs/wiki/rules/migration-filename-from-model-name.md): 1 modello = 1 migrazione
- [architecture.md](raccolta-storie-e-requisiti-parte-a.md#architecture-93fb08bfac): l'architettura già documentata


<a id="second-brain-cf34d0b907"></a>

## second brain

Fonte `bmad/second-brain.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: second-brain
canonical: ../../../Themes/docs/shared-components/second-brain.md
title: "second brain"
type: note
status: stub
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "second brain rating"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/second-brain.md


<a id="select-nelle-valutazioni-analisi-9348246c4e"></a>

## Un criterio di valutazione con risposta a scelta: analisi

Fonte `bmad/select-nelle-valutazioni-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Un criterio di valutazione con risposta a scelta: analisi"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "un criterio di valutazione con risposta a scelta: analisi rating"
status: superseded
superseded_by: ../select-nelle-valutazioni-analisi.md
~~~

</details>

# Un criterio di valutazione con risposta a scelta: analisi

**Stato: brainstorming.** Nessun codice scritto, nessuna decisione presa. Serve a
mettere le strade sul tavolo con i numeri veri, non a chiuderne una.

## La domanda posta

Fra le valutazioni serve anche un **select**. Le due strade proposte:

1. aggiungere al rating un campo `data` di tipo JSON con i valori del select;
2. usare padre/figlio: `parent_id` c'è già: e far diventare i figli le opzioni.

## La domanda si sdoppia, ed è il punto

Sono **due** domande, e vengono confuse perché di solito si risolvono insieme:

| | |
|---|---|
| **dove vivono le opzioni** | la lista di scelte offerte: «Base / Media / Alta» |
| **dove vive la risposta** | cosa ha scelto il valutatore per *questa* scheda |

La seconda è la più vincolante, e oggi ha già una risposta: la risposta vive in
`rating_morph.value`, che è **`decimal(10,3)`**. Numerico.

Da cui il vincolo che filtra tutte le strade:

> Un select le cui opzioni hanno un **peso numerico** si salva senza toccare niente.
> Un select di **etichette senza numero** non ha oggi un posto dove andare.

Se «Alta» vale 25 e «Base» vale 5, la scelta *è già* un valore: si continua a
scrivere `value`, e la lista serve solo a **guidare l'inserimento** invece di lasciare
un campo numerico libero. Se invece le opzioni sono etichette non ordinabili: «Ufficio
A / Ufficio B»: allora serve anche una colonna nuova sul pivot, e questa è una
decisione separata da dove mettere le opzioni.

**Prima domanda da girare a chi conosce il dominio: le opzioni hanno un punteggio?**
Da lì dipende metà del resto.

## Cosa c'è già, misurato

| | |
|---|---|
| `ratings.rule` (`RuleEnum`) | non è un tipo di widget, è una **stringa di validazione**: `numeric\|min:0\|max:5`, `min:0\|max:25\|not_in:1,2,3` |
| `ratings.extra_attributes` | colonna schemaless Spatie, **già presente** |
| `ratings.parent_id` + `HasRecursiveRelationships` | attivi, ma **0 righe** con padre: 37 criteri, 37 radici |
| `rating_morph.value` | **tipo divergente fra installazioni**: `int(11)` in IR e Progressioni, `decimal(10,3)` in Ptv. Più `note` (text), `percentage`, `is_winner`, `reward` |
| tabella `options` (`Ptv\BaseOption`) | esiste: `option_type`/`option_id` (morph), `name`, `value`, `year`, `txt`, `txt1`, `parent_id`, `pos`: e usa già l'adjacency list |
| dati in `options` | 3 righe in `indennita_responsabilita`, `option_type` **NULL**: usata come lista piatta globale, il morph non è mai stato sfruttato |
| `criteri_options` (`CriteriOption`) | **non c'entra**: è la configurazione della campagna per anno (`min_gg_asz_tip_cod_escluso_subito`, `no_posiz`, `data_presenza_al`, `lista_posiz_ruolo`), letta dai criteri di **esclusione**. Vedi sotto |
| `criteri_esclusione` | **non c'entra**: le regole di chi resta fuori (`field_name`, `op`, `value`, per anno) |

Due cose da notare prima di scegliere. `rule` dice *come si valida* un criterio, non
*come si presenta*: qualunque strada si prenda, «questo criterio è un select» è
un'informazione **nuova**, che oggi non c'è. E l'unica entità opzione riutilizzabile
del progetto è **una sola**, `options`: una forma nuova va giustificata contro quella.

### La trappola della parola «criterio»

Nel progetto «criterio» significa **due cose diverse**, in due fasi diverse:

| | |
|---|---|
| **criterio di esclusione** | *chi partecipa*. `criteri_esclusione` + `criteri_options`, chiave `anno`, di piattaforma (Ptv) |
| **criterio di valutazione** | *come si valuta chi partecipa*. `ratings` + `rating_morph`, chiave il criterio stesso, del modulo Rating |

Sono domini separati: fasi diverse, proprietari diversi, chiavi diverse. `criteri_options`
non tiene le opzioni di una valutazione, tiene i **parametri della campagna**: misurato
sui dati: `min_gg_asz_tip_cod_escluso_subito = 730`, `lista_posiz_tempo_determinato = "2,21"`,
`data_presenza_al = 2024-12-31`. Il suo `type` (`list|int|date`) serve a trasformare
`"2,21"` in una lista: descrive **quei** parametri, non un widget.

Una prima versione di questo documento le proponeva come casa delle opzioni di
valutazione. È sbagliato, ed è sbagliato per il motivo più comune: **il nome
condiviso**. Cercando «criteri» si trovano tabelle dell'altro dominio, e sembrano
pertinenti perché si chiamano come la cosa che si sta cercando.

## Le strade

### A. Campo JSON `data` sul rating

Le opzioni in una colonna JSON del criterio: `[{"label":"Base","value":5}, …]`.

**Pro**: una migrazione additiva, nessuna entità nuova, le opzioni viaggiano con il
criterio (esporti il criterio, esporti le sue opzioni).

**Contro**: le opzioni smettono di essere **dati interrogabili**: non si può chiedere
«quali criteri offrono l'opzione Alta», né ordinarle, né tradurle, né disattivarne una
lasciando storia di chi l'aveva scelta. E un JSON non ha vincoli: la prima etichetta
scritta a mano in modo diverso crea un doppione che nessuna query vede.

**Il difetto vero**: se le opzioni cambiano nel tempo: e in un sistema per anno
cambiano: il JSON descrive **solo l'oggi**. Una scheda del 2024 valutata con opzioni
poi modificate non è più interpretabile, perché la lista che l'utente vide non esiste
più da nessuna parte.

### B. `extra_attributes` invece di una colonna nuova

Identica ad A nella sostanza, ma senza migrazione: la colonna schemaless c'è già.

**Pro**: costo zero, reversibile.

**Contro**: gli stessi di A, più uno: `extra_attributes` è già usata per altro
(`type`, `anno` compaiono nei form), quindi diventerebbe un contenitore di cose non
omogenee. Va bene per **provare**, non per restare.

### C. Padre/figlio: i figli sono le opzioni

Il criterio è il padre, ogni opzione è un `rating` figlio. La scelta si registra come
riga `rating_morph` sul **figlio**.

**Pro**: nessuna entità nuova, l'infrastruttura è già in piedi (`parent_id`, trait,
RelationManager dei figli), le opzioni sono righe vere: ordinabili con `order_column`,
disattivabili con `is_disabled`, e il **peso** è `value` sul pivot. La risposta non
richiede colonne nuove.

**Contro, e sono due seri.**

1. **Un'opzione non è un criterio.** Diventerebbero la stessa entità, e tutto ciò che
   conta i criteri comincerebbe a contare anche le opzioni. Conseguenza concreta e
   già scritta: la `RatingsColumn` mostra `children_count` come «sotto-criteri» -
   con questa strada quel numero diventerebbe «numero di opzioni», e la stessa
   colonna direbbe due cose diverse a seconda del criterio. Servirebbe un
   discriminante (`is_option`, o un `rule` dedicato), ed è quello il vero costo.
2. **L'albero perde un significato solo.** Oggi `children` può voler dire
   «sotto-criterio» *oppure* «opzione», e `descendants()` mescolerebbe i due. Il
   ricorsivo, appena abilitato, diventerebbe ambiguo.

### D. La tabella `options` esistente, usata come morph

`options` ha già tutto: `option_type`/`option_id` per puntare al criterio, `name` e
`value` per etichetta e peso, `pos` per l'ordine, `parent_id` per opzioni annidate, e
soprattutto **`year`**.

**Pro**: nessuna entità nuova *e* nessuna ambiguità: un'opzione è un'opzione, un
criterio è un criterio. `year` risolve il problema che affonda A e B: le opzioni del
2024 restano, quelle del 2026 sono altre righe, e una scheda vecchia resta leggibile.
L'infrastruttura morph esiste già, semplicemente non è mai stata usata.

E: verificato: **sta sulla connessione del modulo**, non su `ptv`: la tabella esiste
in `indennita_responsabilita`, in `performance` e in `ptv_lara`, e in IR `options` e
`ratings` sono **nello stesso database**. Non c'è nessuna questione cross-database:
una prima versione di questo documento diceva il contrario, ed era la stessa
supposizione non misurata che aveva portato a preferire `criteri_options`.

**Contro**: due, entrambi concreti:

1. `option_type` è NULL su tutte e 3 le righe presenti: nessuno ha ancora usato il
   morph, quindi è terreno da inaugurare;
2. **i tipi non combaciano**: `options.option_id` è `int(10) unsigned`, `ratings.id`
   è `bigint(20) unsigned`. Oggi non rompe niente perché i valori sono piccoli, ma è
   una chiave esterna più stretta della chiave che punta: lo stesso difetto già
   trovato su `rating_morph.user_id`. Si allarga adesso o si eredita.

### E. `criteri_options`: strada ritirata

Era la raccomandazione della prima versione di questo documento. **Non regge**, e vale
la pena tenerne traccia invece di cancellarla, perché l'errore è istruttivo.

Sembrava giusta per tre motivi, tutti veri e tutti irrilevanti: la tabella esiste, sta
sulla connessione del modulo, ed è letta come `etichetta => valore`
(`getCriteriOptionsParsedByYear` → `pluck('value_real','name')`). Ma è la forma ad
assomigliare, non il contenuto: quelle righe sono **parametri della campagna annuale**
letti dai criteri di esclusione, non scelte offerte a un valutatore. Metterci dentro
le opzioni di un rating significherebbe mescolare due domini in una tabella sola, e la
prima query che chiede «tutti i parametri del 2026» se le troverebbe in mezzo.

Il segnale che avrebbe dovuto fermarmi c'era: **0 righe in IR**. Una tabella «che esiste
già per questo» e che nessuno ha mai riempito in quel modulo non è una tabella per
quello.

### F. Enum PHP

Se le opzioni sono **poche e non cambiano**, non sono dati: sono codice. Un enum le
rende tipizzate, traducibili e verificabili dall'analisi statica, e il progetto ha già
la convenzione (`->options(MioEnum::class)`).

**Pro**: la forma più solida di tutte, zero query, zero migrazioni.

**Contro**: se cambiano per anno o le configura un utente, è la strada sbagliata:
ogni modifica diventa un rilascio.

**Domanda che la decide**: le opzioni le decide uno sviluppatore o le configura un
amministratore dalla UI?

### G. Il problema ortogonale: «questo criterio è un select»

Qualunque strada si scelga, resta da dire **come si presenta** un criterio. Oggi
`rule` porta una stringa di validazione, non un tipo. Le forme possibili: estendere
`RuleEnum` con casi che implicano il widget, oppure aggiungere `input_type`, oppure
dedurlo dalla presenza di opzioni («se ha opzioni è un select»).

L'ultima è la più economica e la più fragile: un criterio a cui vengono tolte tutte
le opzioni tornerebbe silenziosamente a campo numerico.

## Come si scelgono, in ordine

Tre domande di dominio, e ognuna ne elimina almeno una:

1. **Le opzioni hanno un peso numerico?**
   Se sì, `rating_morph.value` basta e non servono colonne nuove.
   Se no, serve comunque una colonna per la risposta, **indipendentemente** da dove
   stanno le opzioni.
2. **Le opzioni cambiano per anno?**
   Se sì, cadono A e B: un JSON non ha versioni: e resta in piedi D, che `year` ce
   l'ha già.
3. **Chi le configura?**
   Uno sviluppatore → F (enum). Un amministratore → serve una UI, e allora sono dati.

## Cosa direi io, e perché

**La strada è D: `options` come morph del criterio.** Non per eleganza: perché ha già
la forma esatta del problema: `option_type`/`option_id` per appartenere a un criterio,
`name` e `value` per etichetta e peso, `pos` per l'ordine, `year` per la versione,
`parent_id` per opzioni annidate: e sta sulla stessa connessione dei rating. È
un'infrastruttura montata e mai accesa.

Ordine di preferenza e motivo, in una riga ciascuno:

| | strada | perché sì / perché no |
|---|---|---|
| 1 | **D: `options` morph** | ha già tutto: appartenenza, etichetta, peso, ordine, anno; stesso database dei rating. Costa: inaugurare il morph e allargare `option_id` |
| 2 | **F: enum** | la più solida, **se** le opzioni non cambiano e non le configura un utente |
| 3 | **B: `extra_attributes`** | solo come prototipo, sapendo che i dati andranno migrati |
| 4 | **A: colonna JSON** | come B ma con una migrazione in più, e senza nessun vantaggio in cambio |
| 5 | **C: figli come opzioni** | l'unica che **peggiora** qualcosa: rende ambiguo un albero appena nato pulito |
|: | ~~E: `criteri_options`~~ | ritirata: altro dominio, vedi sopra |

**Su C, che è la strada proposta, il no è motivato.** È attraente perché
l'infrastruttura è stata montata oggi, ma paga con un'ambiguità permanente: `children`
vorrebbe dire «sotto-criterio» *oppure* «opzione», e `descendants()` li mescolerebbe.
Conseguenza già scritta e verificabile: `RatingsColumn` mostra `children_count` come
sotto-criteri, e su un criterio-con-opzioni quel numero direbbe un'altra cosa. Servirebbe
un flag discriminante, e quel flag è il costo vero della strada: pagato per non usare
una tabella che c'è già.

L'albero oggi è **37 radici, zero figli**: è ancora tutto da usare per la gerarchia
vera. Riempirlo di opzioni prima significa non poterle più distinguere.

Nota su D e C insieme: `options` ha **anch'essa** `parent_id`. Se un giorno servissero
opzioni annidate, l'albero è di là: dove annidare opzioni è l'unico significato
possibile, e quindi non è ambiguo.

## Domande aperte

- Le opzioni hanno un punteggio, o sono etichette?
- Cambiano per anno? Se sì, `year` su `options` risponde già.
- Le configura un amministratore o sono fisse nel codice?
- Le opzioni esistono già da qualche parte (un file, un foglio, una tabella legacy) o
  vanno inserite da zero? `options` in IR ha 3 righe con `option_type` NULL: vanno
  capite prima di scrivere accanto.
- `options.option_id` è `int` mentre `ratings.id` è `bigint`: si allarga la colonna
  ora o si accetta il restringimento?

## Riferimenti

- `laravel/Modules/Rating/docs/stories/rating-gerarchia-parent-id-e-figli-in-edit.story.md`
- `laravel/Modules/Rating/docs/stories/ratings-column-section-filter.story.md`
- `laravel/Modules/Rating/docs/stories/18.35.rating-morph-type-doppia-forma.story.md`


<a id="setup-guide-44acebc671"></a>

## Rating: Setup Guide

Fonte `bmad/setup-guide.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating: Setup Guide"
type: note
module: Rating
tags:
  - bmad
  - rating
  - setup
created: 2026-09-28
updated: 2026-10-07
qmd: "rating setup provider config migrate seed test"
related:
  - README.md
  - quick-reference.md
status: draft
~~~

</details>

# Rating: Setup Guide

> **SUMMARY**: Come si porta il modulo `Rating` in un ambiente funzionante: provider da
> registrare, config, migrazioni, seeders e test. Comandi da eseguire dalla root di `laravel/`.

## 1. Registrazione provider

Dichiarati in `module.json` e in `composer.json` (`extra.laravel.providers`):

- `Modules\Rating\Providers\RatingServiceProvider`
- `Modules\Rating\Providers\Filament\AdminPanelProvider`

`app/Providers/RatingServiceProvider.php` e' una classe di 20 righe che estende
`XotBaseServiceProvider` e non sovrascrive `boot()`/`register()`: il boot del modulo e' tutto
in `Filament/AdminPanelProvider.php` e nella scoperta automatica delle risorse.

## 2. Config

`config/config.php` contiene solo:

| Chiave | Uso |
|--------|-----|
| `name` | nome del modulo |
| `icon` | icona sulla dashboard (`heroicon-o-star`) |
| `navigation_sort` | ordine di navigazione |

Non ci sono chiavi di connessione DB nel modulo: `BaseRating` e `BaseRatingMorph` usano la
connessione standard, mentre le concrete in altri moduli sono su connessioni dedicate
(vedi `RatingContract` docblock).

## 3. Migrazioni

Migrazioni attive in `database/migrations/`:

| File | Oggetto |
|------|---------|
| `2023_01_01_000000_create_ratings_table.php` | tabella ratings |
| `2023_01_01_000005_create_rating_morph_table.php` | tabella rating_morph |
| `2026_03_12_180000_create_ratings_table.php` | ratings |
| `2026_03_27_000001_add_percentage_to_rating_morph_table.php` | colonna percentage |
| `2026_03_27_000002_add_percentage_to_rating_morph_table_on_rating_connection.php` | percentage su connessione rating |
| `2026_06_16_000003_create_ratings_table.php` | ratings |
| `2026_07_15_120003_create_rating_morph_table.php` | rating_morph |
| `2026_07_27_100005_create_rating_morph_table.php` | rating_morph |

Copie spostate in `database/migrations/_archive_redundant/` e `database/migrations/_bak/`.
Prima di applicare, verificare quali sono idempotenti: piu' file creano la stessa tabella.

Vincoli di progetto: mai `migrate:fresh`, mai `--force`, mai `RefreshDatabase`.

## 4. Factory e seeders

| File | Path |
|------|------|
| `BaseRatingFactory`, `RatingFactory`, `LikeFactory` | `database/factories/` |
| `RatingSeeder`, `RatingMorphSeeder`, `RatingDatabaseSeeder` | `database/seeders/` |

## 5. Rotte

`routes/web.php` e `routes/api.php` contengono solo `declare(strict_types=1);`.
Non esiste superficie HTTP dichiarata dal modulo.

## 6. Test

Da `laravel/`:

```bash
./vendor/bin/pest --filter=Rating
./vendor/bin/pest Modules/Rating
```

Supporto: `tests/Pest.php`, `tests/TestCase.php`, stub in `tests/Fixtures/`
(`HasRatingHostStub.php`, `RatingsHostStub.php`, `RatedModelStub.php`, `OwnedModelStub.php`,
`BaseEditRatingStub.php`, `BaseRatingsTableStub.php`, `LikeableStub.php`).

Nota di progetto: sull'host `10.100.200.15` non si lanciano test (dati sacri).

## 7. Dashboard

`app/Filament/Pages/Dashboard.php`, `app/Filament/Blocks/Rating.php` e
`app/Filament/Widgets/StatsOverview.php` compongono la vista dashboard del modulo; la traduzione
dell'etichetta dashboard e' in `lang/it/admin_panel_provider.php`.

## 8. Dipendenze runtime

`spatie/laravel-schemaless-attributes` e PHP `^8.3` (`composer.json`). Verificare che la colonna JSON degli attributi sia valorizzata sulle tabelle host.

## 9. Regole del modulo

Buone pratiche:

- Documentare prima di implementare (PRD prima del codice).
- Estendere XotBase: modelli da `BaseModel`, pivot da `BaseMorphPivot`, resource da `Base*Resource`, mai Filament diretto.
- Actions e non Services: logica in `app/Actions/` con `execute()`.
- PHPStan al livello massimo, nessun `ignoreErrors`, `phpstan.neon` non si modifica.
- Traduzioni da file, mai label hardcoded; array PHP con una chiave per riga.
- Tipizzare su `RatingContract` e `HasRatingContract`, mai su `BaseRating`.

Da evitare:

- Usare `''` come sentinella per «altro» (collassa a `null`, la nota non diventa obbligatoria).
- Usare `RuleEnum` sulla Select con figli (usare `Rule::in`).
- Duplicare fill e save del pivot negli host (esiste `HasRatingsTrait`).
- Creare Services.

## 10. False friends

| Termine | Sembra | In realta |
|---|---|---|
| Rating | una valutazione | la definizione di un insieme di opzioni, con i suoi figli |
| RatingMorph | una relazione | il pivot con `value` e `note` tra rating e host |
| RuleEnum | enum di opzioni | enum di regole di validazione Laravel |
| BaseRating, BaseRatingMorph | classi base generiche | basi riusabili dai moduli host |
| HasRating, HasRatingsTrait | due trait simili | il primo espone il rating, il secondo gestisce il form pivot |
| Service | servizio generico | vietato in Xot, si usano le Actions |

## 11. Struttura directory

- `app/Actions/`: `HasRating/` e le action di conteggio, somma e opzioni.
- `app/Models/`: basi e concrete, `Contracts/`, `Traits/`.
- `app/Enums/`: `RuleEnum`, `SupportedLocale`.
- `app/Filament/`: resource, `Forms/`, `Concerns/`, `Tables/`, `Blocks/`, `Widgets/`, `RelationManagers/`.
- `database/migrations/`: `ratings` e `rating_morph` (con `percentage`), schema incrementale.
- `lang/it/`: chiavi di traduzione.
- `docs/bmad/`: questa documentazione.


<a id="sprint-planning-meeting-2b3795fbe3"></a>

## Rating - Sprint Planning Meeting

Fonte `bmad/sprint-planning-meeting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating - Sprint Planning Meeting"
type: guide
tags: [sprint, planning, meeting, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "sprint planning meeting"
related:
  - "./sprint-planning.md"
status: superseded
superseded_by: ../sprint-planning-meeting.md
~~~

</details>

# Rating - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 64%.

## Obiettivo sprint

Spostare **Rating** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](raccolta-storie-e-requisiti-parte-d.md#prd-79802d22a0)
- [Product Roadmap](raccolta-storie-e-requisiti-parte-d.md#product-roadmap-9317be5e6c)
- issue e discussion aperte
- quality gates del componente

## Proposta agenda

1. Stato attuale e percentuali
2. Gap bloccanti
3. Decisioni di scope
4. Task candidati per sprint
5. Rischi e dipendenze
6. Definizione di done

## Candidate stories

- chiusura gap P0
- aggiornamento test e smoke test
- riallineamento docs e backlog

## Definizione di done

- codice aderente al requisito
- test pertinenti verdi
- documentazione aggiornata
- issue/discussion allineate

## Retro da pianificare

- cosa ha creato attrito nello sprint precedente
- quali documenti erano fuori sync
- quali automatismi conviene aggiungere

## Collegamenti

- [Product Strategy](raccolta-storie-e-requisiti-parte-d.md#product-strategy-695248555d)
- [Product Launch Plan](raccolta-storie-e-requisiti-parte-d.md#product-launch-plan-13305bc32a)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="sprint-planning-dbd6dbf28c"></a>

## Sprint Planning: Rating Module

Fonte `bmad/sprint-planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sprint Planning: Rating Module"
type: guide
tags: [sprint, planning, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "sprint planning"
related:
  - "./strategy.md"
status: superseded
superseded_by: ../sprint-planning.md
~~~

</details>

# Sprint Planning: Rating Module

## 🏁 Sprint Goal
Finalize documentation and validation for Rating.


<a id="sprint-planning-0fe3056893"></a>

## Rating Module - Sprint Planning

Fonte `bmad/sprint_planning.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module - Sprint Planning"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "rating module - sprint planning rating"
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


<a id="18-56-ratings-by-id-accessor-story-1101d6857d"></a>

## Story 18.56: Accessor ratings_by_id e ratingValuePath in HasRatingsTrait

Fonte `bmad/stories/18.56-ratings-by-id-accessor.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Story 18.56: Accessor ratings_by_id e ratingValuePath in HasRatingsTrait"
type: story
module: Rating
status: done
track: export/trait-accessor
story_id: "18.56"
epic: "18"
created: 2026-09-22
updated: 2026-09-22
qmd: "ratings_by_id ratingValuePath HasRatingsTrait data_get pivot value export"
related:
  - ../../Ptv/docs/bmad/architecture/export-schede-due-canali.md
  - ../../Ptv/app/Filament/Resources/IndennitaResponsabilitaResource.php
github_issue: https://github.com/laraxot/module_rating_fila5/issues/70
github_discussion: https://github.com/laraxot/module_rating_fila5/discussions/71
~~~

</details>

# 18.56: Accessor `ratings_by_id` per esportazione ratings con titolo

## Perché
`data_get($record, 'ratings.3.value')` fallisce perche' `ratings` e' indexed per posizione (0..N), non per `id`. L'accessor `ratings_by_id` (keyBy('id')) permette `data_get($record, 'ratings_by_id.52.pivot.value')`.

## Accettazione
- [x] `HasRatingsTrait::getRatingsByIdAttribute()` restituisce collection keyed per `id`
- [x] `HasRatingsTrait::ratingValuePath()` restituisce `ratings_by_id.{id}.pivot.value`
- [x] `IndennitaResponsabilita::getXlsFields()` usa `ratingValuePath()` per generare chiavi
- [x] `CollectionExport` e `XotBaseExporter` estraggono con `data_get()` sullo stesso percorso
- [x] Test `HasRatingsTraitRatingsByIdTest` verde

## Note per continuare
Se si modifica la relazione `ratings()` (es. da `morphToMany` a `hasMany`), `keyBy('id')` potrebbe non funzionare: verificare `getKeyName()` sul model Rating.


<a id="18-58-xls-export-value-selected-child-story-66f36f4df8"></a>

## BaseRating xls_export_value: txt del figlio selezionato (export riusabile)

Fonte `bmad/stories/18.58-xls-export-value-selected-child.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "BaseRating xls_export_value: txt del figlio selezionato (export riusabile)"
type: story
module: Rating
status: done
story_id: "18.58"
epic: "18"
created: 2026-09-23
updated: 2026-09-23
qmd: "BaseRating xls_export_value resolveSelectedChild pivot value children HasRatingsTrait ratingXlsValuePath"
related:
  - ./18.56-ratings-by-id-accessor.story.md
  - ../../../IndennitaResponsabilita/docs/bmad/stories/5.174-xls-ratings-child-txt-and-note.story.md
  - ../../../app/Models/BaseRating.php
  - ../../../app/Models/Traits/HasRatingsTrait.php
~~~

</details>

# 18.58: Valore export XLS riusabile sul rating

## Perché

`getValueHtml()` (PDF) sa già: se il criterio ha figli, `pivot.value` è l’id del
figlio e va mostrato il suo testo. L’export Excel ha lo stesso bisogno ma
**plain text** (niente HTML Money/RichEditor).

La logica deve vivere sul modello Rating, non nei Resource host: ogni host
(IR, eventualmente Ptv/Performance) riusa path + accessor.

## Contratto

### `BaseRating::resolveSelectedChild(): ?self`

- Solo se `hasChildRatings()` e `pivot.value` valorizzato.
- Preferisce `children` già caricati (`firstWhere('id', …)`); altrimenti query
  `find` (fallback, da evitare in export grazie a eager load).

### Accessor `xls_export_value` (`getXlsExportValueAttribute`)

| Caso | Valore |
|------|--------|
| Figlio trovato | `strip_tags(txt ?? title)` |
| Ha figli ma value vuoto / figlio assente | `''` |
| Foglia | `pivot.value` (numerico o null) |

### `HasRatingsTrait::ratingXlsValuePath(BaseRating $rating): string`

`ratings_by_id.{id}.xls_export_value`: unico path `data_get` per la colonna
valore in export (foglia o padre).

`ratingValuePath($rating, 'note')` resta per la colonna note.

## AC

- [x] `resolveSelectedChild` + `xls_export_value` su `BaseRating`
- [x] `ratingXlsValuePath` su trait
- [x] `getValueHtml` riusa `resolveSelectedChild` (DRY, meno query se children loaded)
- [x] Pest unit sul trait/host stub (`BaseRatingXlsExportValueTest` 4 passed)
- [x] PHPStan Rating OK

## Fuori scope

- Contenuto di `getXlsFields` nei Resource (story IR 5.174)
- Eager load (story Xot 5.174)


<a id="18-59-ratings-hoststub-getclassname-harness-story-fd3abb0c02"></a>

## RatingsHostStub: harness getClassName senza backtrace fragile

Fonte `bmad/stories/18.59-ratings-hoststub-getclassname-harness.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "RatingsHostStub: harness getClassName senza backtrace fragile"
type: story
module: Rating
status: ready-for-dev
story_id: "18.59"
epic: "18"
created: 2026-09-23
updated: 2026-09-23
qmd: "RatingsHostStub getClassName getRatingsByIdAttribute pivot-only unit test harness"
related:
  - ./18.56-ratings-by-id-accessor.story.md
  - ./18.58-xls-export-value-selected-child.story.md
  - ../../../tests/Fixtures/RatingsHostStub.php
  - ../../../tests/Unit/HasRatingsTraitRatingsByIdTest.php
~~~

</details>

# 18.59: Harness `getClassName` nei test ratings_by_id

## Perché

`getRatingsByIdAttribute()` crea un `Rating` minimo via `Rating::getClassName()`
quando il pivot esiste ma il model non è in `ratings` (story 18.56/18.57,
model_type doppio). Nei unit test il backtrace di `getClassName()` non risolve
il caller → `RuntimeException: Unable to resolve caller object for getClassName()`.

Due casi in `HasRatingsTraitRatingsByIdTest` falliscono ancora (ratings vuoti +
solo `ratingMorphs`). Note in 18.56 e IR 5.160: «da tracciare a parte»: questa
è quella story.

## Obiettivo

Harness stabile (stub / binding / force morph class) così i test pivot-only
passano **senza** DB e senza dipendere dal backtrace di produzione.

## AC

- [ ] I due test pivot-only di `HasRatingsTraitRatingsByIdTest` passano
- [ ] Nessun cambiamento al comportamento runtime di `getClassName()` in app
- [ ] Documentato in `RatingsHostStub` (o fixture dedicata) il contratto del harness
- [ ] PHPStan Rating OK; Pest suite ratings_by_id verde

## Non-goals

- Riscrittura di `XotBaseModel::getClassName()`
- Cambiare la logica di merge pivot / alias model_type


<a id="18-60-rating-xls-fields-catalog-story-ea65251f04"></a>

## ratingXlsFields: catalogo colonne XLS riusabile (schemaless)

Fonte `bmad/stories/18.60-rating-xls-fields-catalog.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "ratingXlsFields: catalogo colonne XLS riusabile (schemaless)"
type: story
module: Rating
status: done
story_id: "18.60"
epic: "18"
created: 2026-09-23
updated: 2026-09-23
qmd: "ratingXlsFields HasRatingsTrait withExtraAttributes getClassName export xls catalog"
related:
  - ../architecture/rating-xls-fields-reusable.md
  - ../brainstorming/rating-xls-fields-home.md
  - ./18.58-xls-export-value-selected-child.story.md
  - ./5.149-compila-vs-trait-reusable-boundary.story.md
  - ./rating-query-with-extra-attributes-scope.story.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.182-delegate-rating-xls-fields.story.md
~~~

</details>

# 18.60: `HasRatingsTrait::ratingXlsFields`

## Perché

Il catalogo colonne export (criteri + note) è piattaforma Rating, non UI IR.
Canon: [architecture/rating-xls-fields-reusable.md](raccolta-storie-e-requisiti-parte-a.md#rating-xls-fields-reusable-14640f844f).

## AC

- [x] `HasRatingsTrait::ratingXlsFields(array $where, ?string $ratingClass = null): array<string,string>`
- [x] Query solo `::withExtraAttributes($where)->ordered()`; reject `parent_id !== null`; `loadMissing('children')`
- [x] Path via `ratingXlsValuePath` + note via `ratingValuePath(..., 'note')` + label `formFieldLabel`
- [x] `$ratingClass ??= Rating::getClassName()`; Assert subclassOf BaseRating
- [x] Pest `HasRatingsTraitCriteriaToXlsFieldsTest`: 3 passed
- [x] PHPStan scope Rating+IR Resource OK
- [x] Non rinominare in `getXlsFields` (contratto Resource)

## Esito

`criteriaToXlsFields(iterable)` testabile senza DB; Resource IR delega (5.182).


<a id="5-141-has-rating-values-filter-note-story-62bec287b0"></a>

## D-8: HasRatingValuesFilter: note filled conta come valutata

Fonte `bmad/stories/5.141-has-rating-values-filter-note.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.141-has-rating-values-filter-note
title: "D-8: HasRatingValuesFilter: note filled conta come valutata"
status: ready-for-dev
module: Rating
priority: P1
phase: documentation-only
depends_on: Rating/5.99-select-altro-note-obbligatoria
updated: 2026-09-16
qmd: "story D-8 HasRatingValuesFilter note filled valutata value null altro"
related:
  - ../architecture/rating-select-altro-note.md
  - ../architecture/rating-select-altro-implementation-spec.md
  - 5.99-select-altro-note-obbligatoria.story.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.140-compila-altro-note-smoke.story.md
  - ../../stories/ratings-column-section-filter.story.md
~~~

</details>

# Story Rating/5.141: D-8 filtro «valutata» + note

## GitHub (tracciamento)

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue (questa) | https://github.com/laraxot/module_rating_fila5/issues/60 |
| Upstream Select+Textarea | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Design | https://github.com/laraxot/module_rating_fila5/issues/57 |
| Discussion | https://github.com/laraxot/module_rating_fila5/discussions/59 |
| Dead duplicate filter Ptv | https://github.com/provtv/module_ptv_fila5/issues/33 |
| IR Compila note | https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36 |

## Claim / coordinamento

- **Fase:** documentation-only. **No code** finché #58 non è in review (o claim esplicito su questo file + lock).
- Lock proposto: `bashscripts/lock/rating-5.141-d8-docs.lock` / sul PHP `HasRatingValuesFilter.php`
- Altri agenti su 5.99 / reorder: file diverso (`HasRatingValuesFilter` ≠ `HasRatingsTrait`): parallelizzabile dopo docs

## Perché

Con il contratto «altro» (`value = null` in DB + `note` filled), la definizione attuale di «valutata» in `HasRatingValuesFilter::constrainToValued()`:

```php
$rows->whereNotNull('value')->where('value', '!=', 0);
```

classifica come **non valutate** schede dove il valutatore ha compilato solo testo libero. Bug di prodotto, non di UI.

## Decisione preferita (KISS): opzione (a)

«Valutata» = esiste almeno una riga pivot con:

- `value IS NOT NULL AND value != 0`, **oppure**
- `note IS NOT NULL AND note != ''`

Opzione (b) sentinel numerico in `value` → **scartata** (rompe colonna numerica / getTot / coerenza con null).

## Codice proposto (to-be)

File: `Modules/Rating/app/Filament/Tables/Filters/HasRatingValuesFilter.php`

```php
protected function constrainToValued(Builder $rows): void
{
    $rows->where(static function (Builder $q): void {
        $q->where(static function (Builder $numeric): void {
            $numeric->whereNotNull('value')->where('value', '!=', 0);
        })->orWhere(static function (Builder $withNote): void {
            $withNote->whereNotNull('note')->where('note', '!=', '');
        });
    });
}
```

Aggiornare il docblock di classe: «valutata» non è più solo value numerico non-zero.

### Allineamento UI gemelli (se esistono)

Se `RatingsColumn` / aggregati usano la **stessa** definizione di «valutata», estrarre un scope Eloquent o helper unico (DRY): es. `RatingMorph::scopeValued()`: e riusarlo da filtro + column. Verificare in claim codice leggendo `docs/stories/ratings-column-section-filter.story.md`; se column resta «solo value», documentare divergenza consapevole o allineare.

## Acceptance criteria

- [ ] Docblock + `constrainToValued` riflettono value **o** note
- [ ] Pest: pivot `value=null, note='x'` → passa filtro «valutate»; pivot entrambi null → «non valutate»; `value=0, note=null` → non valutate
- [ ] Nessuna migration
- [ ] PHPStan level max sul filtro
- [ ] Issue #60 chiusa dopo codice + test
- [ ] Commento su discussion #59 con esito

## Sequenza

1. Atterraggio #58 (schema Select+Textarea)
2. IR #36 / 5.140 (persist note, no cast a 0)
3. **Questa story #60 / 5.141** (filtro coerente)

## Out of scope

- Layout filtri scheda-dips (Ptv/5.130)
- Cleanup classi morte Ptv (#33): se il filtro morto in Ptv è copia, cleanup **dopo** o in PR separata
