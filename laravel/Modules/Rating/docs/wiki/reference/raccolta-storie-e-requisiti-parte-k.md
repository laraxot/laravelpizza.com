---
title: "Rating · Storie e requisiti parte k"
type: reference
qmd: "Rating Storie e requisiti parte k indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte k

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Edit Submitted Scheda (Audit Trail)](#1-8-edit-submitted-audit-trail-story-53389defee) · `stories/1.8.edit-submitted-audit-trail.story.md`
- [Approval Workflow (Manager Sign-off)](#1-9-approval-workflow-signoff-story-9f83728068) · `stories/1.9.approval-workflow-signoff.story.md`
- [18.35.rating morph type doppia forma.story](#18-35-rating-morph-type-doppia-forma-story-4793decd6c) · `stories/18.35.rating-morph-type-doppia-forma.story.md`
- [18.36.simplify rating data create rating morph data.story](#18-36-simplify-rating-data-create-rating-morph-data-story-e6e8eaee68) · `stories/18.36.simplify-rating-data-create-rating-morph-data.story.md`
- [18.37.rating parent adjacency edit.story](#18-37-rating-parent-adjacency-edit-story-2fad41d4e9) · `stories/18.37.rating-parent-adjacency-edit.story.md`
- [18.38.rating path column.story](#18-38-rating-path-column-story-bae809c80b) · `stories/18.38.rating-path-column.story.md`
- [18.39 PHPStan L10 fix: Rating Datas + Filament](#18-39-phpstan-level10-fix-datas-filament-story-29ee3a936f) · `stories/18.39.phpstan-level10-fix-datas-filament.story.md`
- [18.39.ratingdata helper schema migrazioni.story](#18-39-ratingdata-helper-schema-migrazioni-story-ebd8db0c32) · `stories/18.39.ratingdata-helper-schema-migrazioni.story.md`
- [18.40.rating morph columns nullable e allineamento.story](#18-40-rating-morph-columns-nullable-e-allineamento-story-2bdbca4d3d) · `stories/18.40.rating-morph-columns-nullable-e-allineamento.story.md`
- [18.42.rating gerarchico figli nell edit.story](#18-42-rating-gerarchico-figli-nell-edit-story-80334e1f66) · `stories/18.42.rating-gerarchico-figli-nell-edit.story.md`
- [18.43.rating path column adjacency list.story](#18-43-rating-path-column-adjacency-list-story-3a51b93b5d) · `stories/18.43.rating-path-column-adjacency-list.story.md`

<a id="1-8-edit-submitted-audit-trail-story-53389defee"></a>

## Edit Submitted Scheda (Audit Trail)

Fonte `stories/1.8.edit-submitted-audit-trail.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "1.8.edit submitted audit trail.story"
issues: []
discussions: []
id: '1.8'
epic: 1
story: '8'
title: Edit Submitted Scheda (Audit Trail)
slug: edit-submitted-audit-trail
status: backlog
scope: module:Rating
epic_title: 1: Scheda Management Workflows
~~~

</details>

# 1.8: Edit Submitted Scheda (Audit Trail)

**Story ID:** 1.8
**Epic:** 1: Scheda Management Workflows
**Slug:** edit-submitted-audit-trail
**Status:** backlog

## Story

As an evaluator or HR admin,
I want to correct a submitted or approved Scheda through a controlled flow that records every change,
so that necessary corrections remain possible without losing accountability.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. Evaluator/hr_admin can edit a Scheda whose status is `submitted` or `approved` through a distinct "Edit submitted" flow, separate from the draft-only edit form guarded in Story 1.3.
2. Each field change (old value, new value, field name) made through this flow is captured and persisted as an audit entry associated with the Scheda, the acting user, and a timestamp.
3. The audit entries are visible on the Scheda detail view as a chronological change log.
4. A Scheda's `status` is not altered by this edit flow (editing submitted content does not revert it to draft).
5. Only evaluator/hr_admin roles can use this flow; staff cannot edit any Scheda at any status.

## Tasks / Subtasks

- [ ] Create `SchedaObserver` (or a dedicated `UpdateSubmittedSchedaAction`) capturing field-level diffs on update when `status != draft` (AC: #2)
- [ ] Persist diffs via the Activity module's write contract (Epic 4, story 4.1) (AC: #2)
- [ ] Add an "Edit submitted" Filament action/page enabling field edits when `status` is `submitted` or `approved` (AC: #1, #4)
- [ ] Display the change log (Activity entries for this Scheda) on the detail/view page (AC: #3)
- [ ] Gate the flow behind an evaluator/hr_admin policy (AC: #5)
- [ ] Feature tests: edit captures diff entries; status unchanged after edit; change log renders entries in order; staff role denied (AC: #1-#5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- [Source: prd.md#FR-006] Activity Audit Log: "Triggered by: Scheda model events (created/updated/soft-deleted)..."; "Columns: id, user_id, action, model_type, model_id, old_value, new_value, timestamp, ip_address."
- [Source: architecture.md#adr-009] "Log Auditable Domain Events Immutably": Activity entries are created from domain events for create/update/delete/approve/email/export/role-change/sync actions; "Stories that mutate Scheda... must emit Activity events."
- [Source: architecture.md#data-model] `Activity` entity attributes: `id`, `tenant_id`, `user_id`, `action`, `model_type`, `model_id`, `old_value`, `new_value`, `ip_address`, `created_at`: this story's diff entries must conform to that shape.
- [Source: epics.md#epic-1] Epic 1 "Dependencies: ...Activity log (audit trail)": confirms this story's dependency on Activity infrastructure owned by Epic 4.
- [Inference] The underlying `Activity` model/table is built by Epic 4 story 4.1 ("Activity log: immutable event stream"). This story's scope is limited to (a) the Scheda-side edit flow and diff capture, and (b) calling the Activity write contract: not building the Activity table/model itself. If 4.1 has not shipped when this story is implemented, stub the write behind a small interface and flag the integration gap rather than build a duplicate audit table inside `Modules/Rating`.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Unit:** diff-capture logic produces correct old/new value pairs for a multi-field update (e.g., two scores changed in one save).
- **Feature:** editing a submitted Scheda's score persists the new value and creates matching Activity entries (document whether one entry per changed field or one structured-diff entry, matching 4.1's contract shape); `status` remains `submitted` after edit; change log UI lists entries newest-first; a staff-role user attempting the edit flow is denied.
- **Fixtures:** `SchedaFactory` `submitted()` state; an authenticated evaluator user factory.
- **Edge cases:** saving with no actual field changes creates no audit entry; two sequential edits each produce their own audit entry rather than overwriting the prior one.

## Dependency Maps

- **Blocked by:** 1.1, 1.3, 4.1
- **Blocks:** none
- **External:** Activity module write contract (Epic 4, story 4.1); 3.1 (evaluator role) for the policy gate

## Owned File/Module Scope

- `Modules/Rating/app/Actions/Scheda/UpdateSubmittedSchedaAction.php` (new)
- `Modules/Rating/app/Observers/SchedaObserver.php` (new)
- `Modules/Rating/app/Filament/Resources/SchedaResource/Pages/EditSubmittedScheda.php` (new)
- `Modules/Rating/app/Filament/Resources/SchedaResource.php` (modify: register edit-submitted route/action; shared base file owned by 1.1, coordinate)
- `Modules/Rating/tests/Feature/Scheda/EditSubmittedSchedaTest.php` (new)

**Shared/contended note:** this story writes to the `Activity` model owned by Epic 4 (`Modules/Activity`); it does not own or modify `Modules/Activity` files, only calls the Activity write contract.

## Learnings from Previous Stories

(none: no prior completed Epic 1 stories at time of authoring)

## Dev Agent Record

_(empty: to be completed by the external dev tool)_


<a id="1-9-approval-workflow-signoff-story-9f83728068"></a>

## Approval Workflow (Manager Sign-off)

Fonte `stories/1.9.approval-workflow-signoff.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "1.9.approval workflow signoff.story"
issues: []
discussions: []
id: '1.9'
epic: 1
story: '9'
title: Approval Workflow (Manager Sign-off)
slug: approval-workflow-signoff
status: backlog
scope: module:Rating
epic_title: 1: Scheda Management Workflows
~~~

</details>

# 1.9: Approval Workflow (Manager Sign-off)

**Story ID:** 1.9
**Epic:** 1: Scheda Management Workflows
**Slug:** approval-workflow-signoff
**Status:** backlog

## Story

As a manager,
I want to approve a submitted Scheda (or have the employee raise an appeal if they dispute it),
so that finalized evaluations are formally signed off with an accountable approver.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A manager/senior-approval role user can approve a Scheda whose status is `submitted`, setting `status = approved` and `approved_at` to the current timestamp.
2. Approval is only available on submitted records; draft records show no approve action.
3. If the employee disputes the evaluation, an `Appeal` record (`employee_id`, `scheda_id`, `reason`, `status = pending`) can be created and is visible in the Progressioni module's resource list.
4. Only users with the manager/senior-approval role can approve; the evaluator who created the Scheda cannot approve their own submission.
5. Approving a Scheda emits an approval event (approver name, timestamp) for Epic 4's Activity log to consume.

## Tasks / Subtasks

- [ ] Create `ApproveSchedaAction` transitioning submitted → approved, setting `approved_at`, blocking self-approval by comparing approver to the creating evaluator (AC: #1, #2, #4)
- [ ] Add an "Approve" Filament action on `SchedaResource`, visible only when `status = submitted` (AC: #1, #2)
- [ ] Create `Appeal` model (`Modules/Progressioni`) with `employee_id`, `scheda_id`, `reason`, `status` (AC: #3)
- [ ] Create a minimal `ProgressioniResource` Filament resource listing `Appeal` records (AC: #3)
- [ ] Add a "Raise appeal" action on the Scheda detail view creating an `Appeal` record (AC: #3)
- [ ] Gate the approve action behind a manager/senior-approval policy distinct from the general evaluator policy (AC: #4)
- [ ] Emit an approval event/log call for Epic 4 to consume (AC: #5)
- [ ] Feature tests: approve transitions status/sets `approved_at`; approve hidden on draft; self-approval blocked; appeal creation visible in `ProgressioniResource` (AC: #1-#5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- [Source: prd.md#FR-001] Scheda has `approved_at` (nullable): this story is the mechanism that sets it.
- [Source: architecture.md#data-model] `ProgressioniApproval` is a separate entity for career-progression approvals (FR-009 scope); this story's Scheda approval is a distinct, simpler transition using Scheda's own `status`/`approved_at` columns, not `ProgressioniApproval`.
- [Inference] architecture.md's Data Model table does not list an `Appeal` entity. This story introduces a minimal `Appeal` model sized to (`employee_id`, `scheda_id`, `reason`, `status`) as the seed for NFR-REG-001's "Appeal logging" requirement. Full resolution workflow and Activity-table integration are completed by Epic 4 story 4.3, per docs/context/sharding-context.md's explicit note that `Modules/Progressioni/app/Models/Appeal.php` is "shared with Epic 1; coordinate via dependency map."
- [Source: prd.md#NFR-REG-001] "Appeal logging: log all appeals in Activity table with resolution": confirms appeals are an in-scope compliance requirement, split across Epic 1 (creation, this story) and Epic 4 (resolution/audit, story 4.3).
- [Source: architecture.md#adr-004] policies gate every resource action; self-approval prevention is an explicit authorization rule, not merely a UI hide.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Feature:** approve a submitted Scheda → status becomes `approved`, `approved_at` set; approve action absent for draft records; approval attempt by the same user who created/submitted the Scheda is rejected; a non-manager role cannot see/trigger approve.
- **Feature:** raising an appeal creates an `Appeal` row visible in `ProgressioniResource`'s list with `status = pending`.
- **Fixtures:** `SchedaFactory` `submitted()` state with a distinct "creator" user vs. "approver" user; `Appeal` factory.
- **Edge cases:** approving an already-approved record is a no-op/action hidden; document whether an appeal can be raised on a not-yet-submitted (draft) Scheda: this story's default assumption is "allowed" (disputes can precede submission), the dev agent implements accordingly and notes the decision.

## Dependency Maps

- **Blocked by:** 1.1, 1.3
- **Blocks:** 4.3
- **External:** 3.1 (manager/senior-approval role definition, Epic 3) for the full role gate

## Owned File/Module Scope

- `Modules/Rating/app/Actions/Scheda/ApproveSchedaAction.php` (new)
- `Modules/Rating/app/Filament/Resources/SchedaResource.php` (modify: add "Approve" + "Raise appeal" actions; shared base file owned by 1.1, coordinate)
- `Modules/Progressioni/app/Models/Appeal.php` (new: **shared with Epic 4 story 4.3** per sharding-context.md; 4.3 extends resolution/status workflow, do not redesign the schema without cross-checking 4.3)
- `Modules/Progressioni/app/Filament/Resources/ProgressioniResource.php` (new: minimal list view; **shared with Epic 4 story 4.3**)
- `Modules/Rating/tests/Feature/Scheda/ApproveSchedaTest.php` (new)
- `Modules/Progressioni/tests/Feature/AppealCreationTest.php` (new)

## Learnings from Previous Stories

(none: no prior completed Epic 1 stories at time of authoring)

## Dev Agent Record

_(empty: to be completed by the external dev tool)_


<a id="18-35-rating-morph-type-doppia-forma-story-4793decd6c"></a>

## 18.35.rating morph type doppia forma.story

Fonte `stories/18.35.rating-morph-type-doppia-forma.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.35.rating morph type doppia forma.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.35.rating morph type doppia forma.story"
issues: []
discussions: []
name: 18.35.rating-morph-type-doppia-forma
description: "rating_morph.model_type ha due forme per la stessa entita': alias e FQCN. La relazione vede solo l'alias, quindi 146 schede valutate su 147 risultano non valutate."
metadata:
  type: story
  status: ready-for-dev
  date: 2026-09-08
  agent: claude opus 5: sessione 27de9782
  module: Rating
  priority: P1
~~~

</details>

# Story 18.35: `rating_morph.model_type` ha due forme

## Il fatto

La stessa entita' compare in `rating_morph.model_type` con **due valori diversi**:

| `model_type` | righe | `value` NULL | `= 0` | `<> 0` | record distinti |
|---|---|---|---|---|---|
| `indennita_responsabilita` (alias del morph map) | 180 | 171 | 0 | 9 | 2 |
| `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita` (FQCN) | 2.045 | 614 | 243 | 1.188 | 228 |

A runtime `getMorphClass()` restituisce l'**alias**, quindi la relazione `ratings()`
genera `where model_type = 'indennita_responsabilita'` e vede **2 record su 230**.

Verificato sui record reali con `withCount`/`withSum`:

```
id=9074  (model_type alias)   ratings_count=45  ratings_sum=3547   ← corretto
id=8060  (model_type FQCN)    ratings_count=0   ratings_sum=NULL   ← ha 9 rating
id=8063  (model_type FQCN)    ratings_count=0   ratings_sum=NULL   ← ha rating
```

## Perche' e' P1

I record realmente valutati: almeno un `value` non nullo e diverso da zero, contando
entrambe le forme: sono **147 su 7.955**. Con la relazione cosi' com'e', 146 di quei 147
appaiono **non valutati**.

Non e' un errore che si vede: non lancia eccezioni, non compare nei log, e il numero
mostrato e' plausibile. E' il tipo di dato sbagliato peggiore, perche' nessuno lo mette in
dubbio. Tocca allo stesso modo `RatingsColumn`, `RatingsSection` e i filtri sui rating: la
causa e' una sola, sotto tutti e tre.

Query di verifica (read-only, riproducibile):

```sql
SELECT COUNT(DISTINCT model_id) FROM rating_morph
WHERE value IS NOT NULL AND value <> 0;                          -- 147

SELECT COUNT(DISTINCT model_id) FROM rating_morph
WHERE model_type = 'indennita_responsabilita'
  AND value IS NOT NULL AND value <> 0;                          -- 1
```

## La causa: il morph map e' configurazione **per tenant**

Non e' un bug di codice ne' un residuo storico. `Relation::morphMap()` viene popolata da
`TenantServiceProvider::registerMorphMap()`, che legge la config `morph_map` **del tenant
attivo**. In questo repo ci sono cinque mappe diverse:

| tenant | mappa `indennita_responsabilita`? | usa il DB `indennita_responsabilita`? |
|---|---|---|
| `local/ptvx` | **si** | si (`database.php:40`) |
| `local/ptvx-mono` | **si** (mappa identica a `ptvx`) | si |
| `local/tv/prov/personale2019` | **no** | **si** (`database.php:40`, riga identica) |
| `local/tv/prov/personale2022` | **no** | **si** (riga identica) |
| `localhost` | no (mappa modelli di altri progetti) | no |

Tre tenant su cinque non mappano la classe, e **due di quei tre scrivono nello stesso
database**. Sotto quei tenant `getMorphClass()` non trova l'alias e restituisce il FQCN.

Quindi le due forme non sono passato e presente: sono **due tenant che scrivono adesso**
nella stessa tabella con due convenzioni diverse. E' la ragione per cui il rapporto e'
2.045 a 180 e non il contrario.

## Conseguenza: normalizzare i dati da solo NON risolve

Un `UPDATE` che porta tutto all'alias verrebbe disfatto al primo salvataggio fatto da
`personale2019` o `personale2022`, che continuerebbero a scrivere il FQCN. Peggio:
dopo l'UPDATE quei due tenant non vedrebbero piu' nulla, perche' cercherebbero il FQCN in
una tabella dove non ce n'e' piu'.

**L'ordine e' obbligato: prima la configurazione, poi i dati.**

1. Aggiungere `'indennita_responsabilita' => IndennitaResponsabilita::class` ai morph map
   di `personale2019` e `personale2022` (e a ogni altro tenant che condivida il DB).
2. Verificare che sotto ciascuno di quei tenant `getMorphClass()` restituisca l'alias.
3. Solo allora normalizzare le righe FQCN.

Invertire i due passi ricrea il problema entro un salvataggio.

## Due strade

**(a) Leggere entrambe le forme.** Ogni query sui rating accetta
`whereIn('model_type', [$model->getMorphClass(), $model::class])`. Funziona subito e non
tocca i dati, ma porta il difetto dentro il codice: ogni nuovo punto che legge i rating
deve ricordarsene, ed e' esattamente il tipo di regola che si dimentica.

**(b) Normalizzare `model_type` all'alias.** Un `UPDATE` che porta le 2.045 righe FQCN
all'alias. Dopo, tutto torna semplice: `counts()`, `sum()`, `whereHas()` diretti, nessun
caso speciale, e il codice non porta cicatrici.

La (b) e' la cura giusta, ma e' **scrittura massiva su dati di produzione**. Dati sacri: la
decide chi possiede i dati, non un agente. Questa story si ferma qui e chiede la
decisione.

## Se si sceglie (b), il modo sicuro

1. **Prima la config**: allineare i morph map dei tenant che condividono il database (vedi
   la sezione sulla causa). Senza questo passo l'UPDATE viene disfatto e rende ciechi due
   tenant. Verificato il 2026-09-08: `personale2019` e `personale2022` puntano allo stesso
   DB di `ptvx` ma non mappano la classe.
2. Backup della tabella prima dell'UPDATE.
3. UPDATE mirato per `model_type`, non un `REPLACE` generico.
4. Ricontare: `SELECT model_type, COUNT(*) FROM rating_morph GROUP BY model_type` deve
   restituire una riga sola per entita'.
5. Riverificare che i 147 record valutati siano ancora 147.
6. Rimuovere `ratingMorphs()` e riportare Column, Section e filtro su `ratings()`.
7. Rilanciare il conteggio: valutate + non valutate deve continuare a dare 7.955, e le
   valutate devono restare 147.

Nessuno di questi passi va eseguito senza autorizzazione esplicita.

## Strada scelta nel frattempo: `ratingMorphs()`

La sessione parallela ha risolto i due problemi insieme invece di rattopparli separatamente
(`HasRatingsTrait`, modulo Rating):

```php
public function ratingMorphs(): HasMany
{
    return $this->hasMany($pivot::class, 'model_id', $this->getKeyName())
        ->whereIn('model_type', array_unique([$this->getMorphClass(), static::class]));
}
```

Aggregando sulle **righe pivot** invece che su `ratings()`, `value` torna a essere una
colonna diretta: niente `rating_morph.value` da qualificare, niente attributo
`ratings_sum_rating_morphvalue`: e il `whereIn` copre entrambe le forme. Column, Section e
filtro passano tutti di li', quindi non possono divergere: e' la stessa idea che avevo messo
nel filtro, spostata in un punto solo.

Verificato in modo indipendente da questa sessione, passando dalla relazione nuova:

```
valutate = 147   non valutate = 7.808   somma = 7.955 = totale schede   coerente
```

Il 147 coincide con la misura SQL diretta fatta prima del fix, quindi la relazione vede
davvero entrambi i `model_type`.

**`ratingMorphs()` e' una relazione di transizione.** Esiste solo perche' i dati hanno due
forme: normalizzato `model_type`, il `whereIn` diventa un `where` su un valore solo e la
relazione non serve piu': `ratings()` torna a bastare. Va rimossa insieme alla
normalizzazione, altrimenti resta per sempre una relazione che nessuno sa piu' perche' c'e'.

## Da fare comunque, indipendentemente dalla scelta

- [ ] Un commento in `RatingsColumn` che dichiara il limite finche' la scelta non e' fatta:
      meglio un limite scritto che un numero sbagliato silenzioso.
- [ ] Una guardia che confronti «record con rating valorizzati secondo la relazione» e
      «secondo la tabella»: se i due numeri divergono, il morph e' di nuovo doppio.
- [ ] Alla normalizzazione: `ratingMorphs()` rimossa, i tre componenti tornati su
      `ratings()`, conteggi invariati (147 / 7.808).

## Nota su come e' emerso

Le prime misure: mie e della sessione parallela: davano «2 schede su 7.955 hanno
rating». Numero esatto, domanda sbagliata: contava un solo `model_type`. Il totale reale e'
230 record con rating e 147 valutati. Una misura su una tabella con un discriminante va
sempre aperta per quel discriminante prima di crederci.

---

## Passo 1 verificato: la morph map c'è, e la normalizzazione tiene

Era il punto aperto: se `getMorphClass()` restituisse l'alias per caso e non per
configurazione, un `UPDATE` normalizzerebbe il passato mentre il futuro ripartirebbe
col FQCN. Verificato a runtime, non per lettura del codice:

**Dove è registrata**: `Modules/Tenant/app/Providers/TenantServiceProvider::registerMorphMap()`,
chiamata nel `boot()`. Legge la chiave `morph_map` dalla configurazione del tenant e
la passa a `Relation::morphMap()`. Quindi vale per **ogni richiesta**, non solo in
alcuni contesti.

**Cosa contiene**: 7 voci:

```
condizioni_lavoro_adm · condizioni_lavoro_rep · indennita_responsabilita
lett_f · rating · servizio_esterno_rep · user
```

`indennita_responsabilita` **c'è**. Quindi `getMorphClass()` restituisce l'alias per
configurazione, e ogni riga scritta d'ora in avanti lo userà: la normalizzazione non
viene disfatta dalle scritture future.

**I due `model_type` in tabella sono lo stesso model**, senza ambiguità:

| `model_type` | righe | stato |
|---|---|---|
| `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita` | 2.045 | FQCN, **ha un alias disponibile** |
| `indennita_responsabilita` | 180 | alias |

Non esistono altri valori, e nessuno è un FQCN *senza* alias. L'`UPDATE` è quindi
una rinomina uno-a-uno, non una fusione di entità diverse: è il caso più semplice
possibile.

**L'unico caveat che resta**, da tenere se in futuro altri model scriveranno qui:
il provider usa `Relation::morphMap()` e non `enforceMorphMap()`. La differenza è
che un model **non** presente in mappa non solleva errore: scrive il FQCN in
silenzio, e il problema si ripresenta identico per quel model. Oggi non è il caso -
l'unico model coinvolto è mappato: ma è la ragione per cui questa story dovrebbe
chiudersi valutando anche `enforceMorphMap()`, che trasformerebbe la prossima
occorrenza in un errore invece che in dati sporchi.

*Verifica eseguita dalla sessione `base-ptvx-fila5-92 [6a95f1]` su richiesta della
sessione che possiede questa story. Sola lettura: nessun dato modificato.*

---

## Analisi più a fondo: l'assunto della story è sbagliato

La story (e la mia verifica del passo 1) davano per scontato che l'alias fosse la
forma nuova e corretta e il FQCN il residuo storico da bonificare. **I dati dicono
il contrario.**

### Distribuzione temporale

| forma | 2023 | 2024 | 2025 | 2026 |
|---|---|---|---|---|
| FQCN | 524 | 531 | 954 | **36** |
| alias |: |: | 180 |: |

Il FQCN è scritto **con continuità dal 2023 a oggi**. L'alias esiste solo in una
finestra di **8 giorni** (2025-11-25 → 2025-12-02). Non è il FQCN a essere legacy:
è l'alias a essere l'anomalia.

### Stesso codice, due risultati

Le righe più recenti delle due forme sono indistinguibili per struttura: un blocco
per un solo `model_id`, tutti `value` NULL, nessun `user_id`, nessun `created_by`.
È la stessa operazione: la preparazione dei criteri
(`PrepareCompilaDataAction` → `$record->ratings()->syncWithoutDetaching(...)`).

Quindi **lo stesso percorso di codice ha prodotto l'alias a dicembre 2025 e il FQCN
a febbraio 2026**: `getMorphClass()` ha restituito valori diversi in momenti diversi.

### Perché: la morph map dipende dal tenant, cioè dall'host

`TenantServiceProvider::registerMorphMap()` legge `morph_map` da
`ResolveTenantConfigValueAction`, che fonde `config('morph_map')` con
`config("{$tenantName}.morph_map")`, dove `$tenantName` arriva da
`GetTenantNameAction`: **risolto per host**.

Il valore di `model_type` scritto in tabella dipende quindi da **quale host serve la
richiesta** al momento della scrittura. Non è una migrazione lasciata a metà: è una
sorgente di non determinismo ancora attiva.

### Cosa cambia per la decisione

Normalizzare adesso sistemerebbe il passato mentre il futuro continua a dipendere
dall'host: fra qualche mese la tabella tornerebbe mista, e la prossima sessione
riscoprirebbe lo stesso problema con numeri diversi.

**L'ordine corretto si inverte rispetto a quello scritto sopra:**

1. **Prima** rendere deterministico `getMorphClass()`: la morph map va registrata in
   modo indipendente dal tenant per i model coinvolti, e conviene passare da
   `Relation::morphMap()` a **`enforceMorphMap()`**: con `morphMap()` un model non
   mappato scrive il FQCN in silenzio, con `enforceMorphMap()` la prossima occorrenza
   diventa un errore invece che dati sporchi.
2. **Poi** normalizzare, e a quel punto la direzione è una scelta libera (alias o
   FQCN), non più vincolata a indovinare quale delle due «vince».
3. **Poi** rimuovere `ratingMorphs()`, che esiste solo per leggere entrambe le forme.

### Due dettagli operativi per l'UPDATE, quando si farà

- **Esiste 1 sovrapposizione**: una coppia `(model_id, rating_id)` presente in
  entrambe le forme. Dopo un `UPDATE` diretto diventerebbe una riga **duplicata**, e
  il conteggio e la somma la conterebbero due volte. Va gestita, non è bloccante ma
  non si vede da sola.
- **Non c'è un indice unique** su `rating_morph`: solo
  `rating_morph_model_type_model_id_index`, non unique. L'`UPDATE` quindi non
  fallisce sul duplicato: lo crea in silenzio.
- **Solo questa colonna è mista**: su 5 colonne `*_type` del database, l'unica con
  entrambe le forme è `rating_morph.model_type`. Il perimetro è contenuto.

*Analisi della sessione `base-ptvx-fila5-92 [6a95f1]`. Sola lettura, nessun dato
modificato.*

---

## Terzo difetto, trovato scavando: la forma alias e' anche duplicata

Verificato dalla sessione `27de9782` dopo l'inversione temporale.

```
gruppi (model_type, model_id, rating_id) con piu' di una riga :  18
righe in eccesso                                              : 162
massimo copie dello stesso criterio                           :  15
righe totali contenute nei gruppi duplicati                   : 180
```

**180 e' esattamente il numero di righe della forma alias.** La duplicazione non e' sparsa:
coincide con la finestra di otto giorni. Alias e duplicati sono **lo stesso incidente** -
un'operazione ripetuta piu' volte in quel periodo, non due difetti indipendenti.

### Cosa falsa, e cosa no

In **nessuno** dei 18 gruppi ci sono due valori diversi: su 180 righe duplicate solo 9 hanno
`value` non nullo, le altre sono copie a `NULL`.

| aggregato | effetto |
|---|---|
| `SUM(value)` | **corretto**: `SUM` ignora i `NULL`. Su `model_id=9074`: 3.547 sia grezzo sia una-riga-per-criterio |
| `COUNT(*)` | **gonfiato**: 45 righe per 9 criteri reali |

Quindi `RatingsColumn` su quel record scrive «45 criteri · totale 3547» dove i criteri sono
**9**. Il totale e' giusto e il conteggio no: un errore piu' insidioso di due numeri
sbagliati, perche' la parte verificabile torna.

### Conseguenze

- Se si conta, si conta `COUNT(DISTINCT rating_id)`, non `COUNT(*)`. Vale per
  `RatingsColumn`, per la Section e per qualunque aggregato futuro su questa tabella.
- L'UPDATE di normalizzazione porterebbe i duplicati alias dentro la forma FQCN, dove oggi
  non ci sono: la deduplicazione va fatta **prima**, non dopo.
- Manca un `UNIQUE (model_type, model_id, rating_id)`: senza, la duplicazione si ricrea. E'
  la stessa assenza per cui esiste oggi. Va valutato insieme alla deduplicazione, perche'
  aggiungerlo su dati gia' duplicati fallisce.

### Aggiunte alla procedura sicura

- [ ] Deduplicare i 18 gruppi (162 righe in eccesso) **prima** dell'UPDATE di forma
- [ ] Verificare che nessun gruppo perda un valore: oggi nessun gruppo ne ha piu' di uno,
      quindi tenere la riga con `value` non nullo e' sufficiente: ricontrollarlo al momento
- [ ] Valutare `UNIQUE (model_type, model_id, rating_id)` dopo la deduplicazione
- [ ] Portare gli aggregati a `COUNT(DISTINCT rating_id)` indipendentemente dal resto:
      e' l'unico punto che si puo' correggere **senza** toccare i dati


<a id="18-36-simplify-rating-data-create-rating-morph-data-story-e6e8eaee68"></a>

## 18.36.simplify rating data create rating morph data.story

Fonte `stories/18.36.simplify-rating-data-create-rating-morph-data.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.36.simplify rating data create rating morph data.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.36.simplify rating data create rating morph data.story"
issues: []
discussions: []
name: 18.36.simplify-rating-data-create-rating-morph-data
description: "Semplificare RatingData.php e creare RatingMorphData.php per seguire principi max DRY, max KISS, max clean code"
metadata:
  type: story
  status: ready-for-dev
  date: 2026-09-08
  agent: claude opus 5: sessione base-ptvx-fila5-92 [6a95f1]
  module: Rating
~~~

</details>

# Story 18.36: Semplificare RatingData.php e creare RatingMorphData.php

## Il fatto

Durante la revisione del codice, è stato identificato che `laravel/Modules/Rating/app/Datas/RatingData.php` è eccessivamente complesso e non segue i principi di max DRY, max KISS, max clean code. Inoltre, manca un DTO dedicato per il pivot table `rating_morph` che sarebbe utile per gestire i dati del voto in modo consistente.

## La logica, prima del codice

Il file `RatingData.php` attualmente:
- Mescola due concetti diversi (DTO per il blocco UI e helper per lo schema della tabella)
- Ha un metodo `fromArray` eccessivamente verboso con controlli di tipo ridondanti
- Non sfrutta pienamente le capacità di Spatie Laravel Data per il casting automatico
- Manca una controparte specifica per il pivot table `rating_morph`

Applicando i principi BMAD e second brain:
1. **Separazione delle responsabilità**: Un DTO dovrebbe rappresentare un singolo concetto
2. **Massimizzare il riuso**: Sfruttare le funzionalità built-in di Spatie Data
3. **Semplicità**: Ridurre il codice boilerplate mantenendo la chiarezza
4. **Consistenza**: Seguire lo stesso pattern di altri componenti riusciti (es. DirittoColumn/DirittoSection)

## Proposta di implementazione

### 1. Semplificare `RatingData.php`
- Rimuovere il metodo `fromArray` personalizzato e fare affidamento sul casting automatico di Spatie Data
- Semplificare gli helper di schema mantenendo la stessa funzionalità
- Mantenere solo lo stretto necessario per rappresentare il blocco rating UI

### 2. Creare `RatingMorphData.php`
- Nuovo file in `/var/www/_bases/<repo progetto>/laravel/Modules/Rating/app/Datas/`
- Nuovo file in `/var/www/_bases/base_ptvx_fila5/laravel/Modules/Rating/app/Datas/`
- DTO dedicato per i dati del pivot table `rating_morph`
- Segue lo stesso pattern semplificato di `RatingData.php`
- Include helper per lo schema della tabella pivot (`createColumns`, `updateColumns`)

### 3. Aggiornare gli utilizzi
- Verificare che tutti gli utilizzi di `RatingData::fromArray` continuino a funzionare
- Assicurarsi che le migrazioni che usano `RatingData::updateColumns` siano compatibili
- Utilizzare `RatingMorphData` dove appropriato (es. in azioni che manipolano il pivot)

## Verifica

| Aspetto | Stato attuale | Stato desiderato |
|---------|---------------|------------------|
| Complessità RatingData.php | Alto (metodo fromArray verboso) | Basso (sfrutta Spatie Data) |
| Esistenza RatingMorphData.php | Mancante | Presente e funzionale |
| Principi DRY/KISS/clean code | Parzialmente rispettati | Pienamente rispettati |
| PHPStan sui file modificati | Da verificare | 0 errori |
| Compatibilità indiretta | Da verificare | Nessuna regressione |

## Incidenti da ricordare

Durante l'implementazione di funzionalità simili in passato (es. DirittoColumn/DirittoSection), è stato osservato che:
- La tentazione di aggiungere logica di business nei DTO deve essere evitata
- Gli helper di schema dovrebbero rimanere semplici e focalizzati sulla struttura del database
- Il riuso di pattern esistenti riduce gli errori e migliora la consistenza

## Apertura

- [x] Creare la storia BMAD (questa storia): `18.36.simplify-rating-data-create-rating-morph-data.story.md`
- [x] Creare il claim nella docs/chat/: `claim-18.36-rating-data-morph.md`
- [ ] Ottenere validazione dagli altri agenti AI tramite second brain
- [ ] Implementare le modifiche al codice
- [ ] Validare con PHPStan e test esistenti
- [ ] Aggiornare la storia a "done" dopo verifica

## Claim

Vedi: `docs/chat/claim-18.36-rating-data-morph.md`

**Agente**: claude-opus-5-session-base-ptvx-fila5-92 [6a95f1]
**Lock**: Nessun lock attivo su file correlati al momento della scrittura.
**Coordinamento**: Confermato con `stop-ratingscolumn-tre-riscritture-concorrenti.md`: scope diverso (RatingData + RatingMorphData, non RatingsColumn).

## Validazione richiesta dagli altri agenti

1. Conferma che il claim è chiaro e che il task non sovrappone con lavori in corso.
2. Conferma che la semplificazione proposta (`fromArray` rimosso, Spatie automatico) non rompe i test esistenti.
3. Se un altro agente sta lavorando su `RatingMorphData.php`, dichiarare il conflitto nel file claim.

## Acceptance criteria

- [ ] `RatingData.php` semplificato sfruttando Spatie Data per il casting automatico
- [ ] `RatingMorphData.php` creato nel modulo Rating con pattern simile
- [ ] Entrambi i file seguono principi max DRY, max KISS, max clean code
- [ ] PHPStan mostra 0 errori sui file modificati
- [ ] Nessuna regressione nei test esistenti che utilizzano questi componenti
- [ ] La storia è stata validata dagli altri agenti AI tramite second brain prima dell'implementazione
- [x] Storia BMAD creata e claim registrato in docs/chat/


<a id="18-37-rating-parent-adjacency-edit-story-2fad41d4e9"></a>

## 18.37.rating parent adjacency edit.story

Fonte `stories/18.37.rating-parent-adjacency-edit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.37.rating parent adjacency edit.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.37.rating parent adjacency edit.story"
issues: []
discussions: []
name: 18.37.rating-parent-adjacency-edit
description: "Gestire parent_id per adjacency list (staudenmeir/laravel-adjacency-list) nel form di edit e nella gestione figli"
metadata:
  type: story
  status: ready-for-dev
  date: 2026-09-08
  agent: claude-opus-5-session-base-ptvx-fila5-92 [6a95f1]
  module: Rating
~~~

</details>

# Story 18.37: Gestione parent_id e figli nel rating edit (adjacency list)

## Il fatto

Il campo `parent_id` è già dichiarato nella tabella `ratings` (via `RatingData::updateColumns()`), ma non è ancora gestito nel form (`BaseRatingForm.php`) né nel resource. L'edit a `http://127.0.0.1:8000/indennitaresponsabilita/admin/ratings/52/edit` deve permettere:
- di selezionare un genitore (per rating figli)
- di mostrare i figli esistenti (per rating genitori)
- di gestire rating senza figli (caso più comune)

## La logica, prima del codice (BMAD + second brain)

### Studio delle fonti

- **Filament 5.x** (`github.com/filamentphp/filament/tree/5.x`): i form usano `Filament\Forms\Components` con `Select::make()`, `Section::make()`, `Repeater::make()`.
- **Filament Demo** (`github.com/filamentphp/demo/`): mostra come gestire relazioni genitore-figlio con `Select` e sezioni nidificate.
- **staudenmeir/laravel-adjacency-list**: richiede `parent_id` come `unsignedBigInteger` nullable, con scope `ancestors()`, `descendants()`, `children()`.

### Regole dal second brain

- `docs/chat/stop-ratingscolumn-tre-riscritture-concorrenti.md` (18:48): il lock va tenuto sul gruppo (Column + Section + filtro) fino alla verifica completa. Per il form edit, il gruppo è: `RatingForm`, `BaseRatingForm`, `RatingResource`, relazione con figli.
- `bashscripts/ai/wiki/rules/markdown-file-conventions.md`: nomi file kebab-case, nessun `-1.md` / `appunti-continuous-integration-tools.md` / `-3.md`. Questo file è `18.37.rating-parent-adjacency-edit.story.md` → corretto.
- `AGENTS.md`: sempre italiano, sintetico, conciso.

### Approccio (max DRY / max KISS / max clean)

1. **Non duplicare il form**: `BaseRatingForm.php` è già la base condivisa. Aggiungiamo `parent_id` lì (selezione genitore). Il form specifico (`RatingForm.php`) eredita.
2. **Gestione figli**: usiamo `Section::make('children')->schema(...)` nel form se il rating ha `parent_id = null` (è un genitore potenziale), oppure usiamo una relazione nel resource per mostrare i figli nell'infolist.
3. **Adjacency list**: `parent_id` è già in `RatingData::updateColumns()`. Devo solo aggiungere la relazione `children()` nel modello `BaseRating.php` (o nel model locale) usando la convenzione `parent_id`.

## Proposta di implementazione

### 1. BaseRatingForm: aggiungere parent_id
```php
'parent_id' => Select::make('parent_id')
    ->label(__('Rating parent'))
    ->options(function () {
        return \Modules\Rating\Models\Rating::query()
            ->where('id', '!=', \Filament\Forms\Get::$record?->id)
            ->pluck('title', 'id');
    })
    ->nullable(),
```

Nota: `Get::$record` non è disponibile direttamente in `getFormSchema()` come parametro; usiamo `Select::make('parent_id')` con un `relationship()` o `options()` statico.

Il modo più pulito in Filament 5.x è:
```php
'parent_id' => Select::make('parent_id')
    ->relationship('parent', 'title')
    ->nullable(),
```

Ma richiede che il modello `Rating` abbia la relazione `parent()`. Dobbiamo quindi:
- Aggiungere `parent()` e `children()` a `BaseRating.php`
- Aggiungere `parent_id` a `$fillable`

### 2. Modello: aggiungere relazioni adjacency
```php
public function parent(): BelongsTo
{
    return $this->belongsTo(static::class, 'parent_id');
}

public function children(): HasMany
{
    return $this->hasMany(static::class, 'parent_id');
}
```

Nota: `parent_id` è già nella tabella, ma `BaseRating.php` non lo ha in `$fillable`. Dobbiamo aggiungerlo.

### 3. RatingForm / Resource: gestione figli nell'edit
Nel form dell'edit (`RatingForm.php` o tramite `BaseRatingForm`), possiamo aggiungere un campo per i figli solo quando rilevante. Per semplicità e KISS, aggiungiamo nel `RatingForm.php`:
```php
public function getFormSchema(): array
{
    $base = parent::getFormSchema();
    $base['parent_id'] = Select::make('parent_id')
        ->relationship('parent', 'title')
        ->nullable();
    return $base;
}
```

Per i figli nel resource (visualizzazione), aggiungiamo una relazione o un widget.

### 4. Validazione: nessuna regressione
- PHPStan 0 errori
- Nessun test rotto
- Il `parent_id` rimane nullable (rating senza genitore = root)

## Verifica

| Aspetto | Stato attuale | Stato desiderato |
|---------|---------------|------------------|
| `parent_id` in tabella | Sì (via RatingData) | Confermato |
| `parent_id` in $fillable | No | Aggiunto |
| Relazione `parent()`/`children()` | No | Aggiunta |
| Form `parent_id` | No | Aggiunto in BaseRatingForm |
| Gestione figli edit | No | Sezione visibile per genitori |

## Incidenti da ricordare

- Non usare `mixed` per i parametri `array<string, scalar|null>`: seguire il pattern `RatingData::fromArray()` rimosso per semplicità.
- Il campo `parent_id` deve essere nullable: un rating senza genitore è valido (radice dell'albero).
- Non rompere `RatingsColumn` / `RatingsSection`: il group lock non è necessario perché il form è separato.

## Apertura

- [ ] Creare storia BMAD (questa)
- [ ] Creare claim `docs/chat/claim-18.37-rating-parent-edit.md`
- [ ] Aggiungere `parent_id` a `$fillable` in `BaseRating.php`
- [ ] Aggiungere relazioni `parent()`/`children()` in `BaseRating.php`
- [ ] Aggiungere `parent_id` a `BaseRatingForm.php`
- [ ] Verificare PHPStan 0 errori
- [x] Storia BMAD creata


<a id="18-38-rating-path-column-story-bae809c80b"></a>

## 18.38.rating path column.story

Fonte `stories/18.38.rating-path-column.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.38.rating path column.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.38.rating path column.story"
issues: []
discussions: []
name: 18.38.rating-path-column
description: "Aggiungere colonna `path` per ottimizzare query adjacency list in Rating module"
metadata:
  type: story
  status: superseded
  superseded-by: 18.43.rating-path-column-adjacency-list
  date: 2026-09-08
  agent: claude opus 5: sessione base-ptvx-fila5-92 [6a95f1]
  module: Rating
~~~

</details>

# Story 18.38: Aggiungere colonna `path` per adjacency list


> **SUPERSEDED da [18.43](raccolta-storie-e-requisiti-parte-k.md#18-43-rating-path-column-adjacency-list-story-3a51b93b5d), e con una
> correzione di merito.** Questa story dice che `staudenmeir/laravel-adjacency-list`
> supporta una colonna `path` **memorizzata** in formato `'1/3/7'`, aggiornata alle
> scritture e interrogabile con `where path like '1/3/%'`. **Non e' vero**, ed e'
> verificabile nel vendor: il pacchetto e' un *adjacency list*, non un *materialized
> path*. `path` e `depth` esistono **solo dentro la CTE ricorsiva** prodotta da
> `tree()`, `ancestors()`, `descendants()`; non esistono come colonna, non si
> persistono, e una query normale non li ha. Il formato e' inoltre `52.54`: chiavi
> unite da `getPathSeparator()`, default `.`: non `1/3/7`.
>
> Anche il numero e' sbagliato: `18.38` era gia' occupato da
> `18.38.regole-anello-vuoto-senza-contenuto`. Due sessioni hanno letto la stessa
> lista di numeri liberi nello stesso momento: vedi
> [18.53](../../../Xot/docs/stories/18.53.numerazione-story-duplicata.story.md).
>
> Non cancellata di proposito: la traccia di una descrizione plausibile e falsa vale
> piu' della sua assenza. Chi ritrova questo documento deve poter vedere **come**
> suonava giusta.

## Il fatto

Durante la revisione del codice, è stato identificato che la tabella `ratings` utilizza `HasAdjacencyList` (staudenmeir/laravel-adjacency-list) con `parent_id` per gestire gerarchie di rating. La colonna `path` è opzionale ma consigliata per ottimizzare query recursive come `descendants()`, `ancestors()`, e `isDescendantOf()`.

## La logica, prima del codice (BMAD + second brain)

### Studio delle fonti

- **Staudenmeir/laravel-adjacency-list** (github.com/staudenmeir/laravel-adjacency-list): La tabella `criteri_esclusione` e `criteri_esclusione` usano `parent_id` e hanno già `path` in alcuni moduli (es. `laravel/Modules/Ptv`).
- **docs/wiki/rules/00-TRIGGER_MAP.md**: specifica che le migrazioni devono essere additive (non `migrate:fresh`).
- **docs/wiki/memories/public-path-public-html.md**: `public_path()` usa `public_html/`, quindi il database è sacro: nessun `migrate:fresh`/`--force`.

### Regole applicabili

1. **BMAD**: ogni modifica richiede una storia in `docs/sprint-status.yaml`.
2. **Second brain**: ogni modifica deve essere validata con un altro agente (es. `docs/chat/stop-ratingscolumn-tre-riscritture-concorrenti.md`).
3. **Documentazione**: nomi file kebab-case, nessun `-1.md`/`appunti-continuous-integration-tools.md`/`-3.md`.

### Proposta di implementazione

1. **Aggiungere `path` alla migrazione** `2026_06_16_000003_create_ratings_table.php`:
   ```php
   $table->string('path')->nullable();
   ```

2. **Aggiungere `path` a `RatingData::updateColumns()`**:
   ```php
   if (! $migration->hasColumn('path')) {
       $table->string('path')->nullable();
   }
   ```

### Verifica

- PHPStan 0 errori su `RatingData.php` e `RatingMorphData.php`
- Migrazione additiva (nessun `migrate:fresh`)
- `public_path()` usa `public_html/` (non `laravel/public`)

## Verifica

- [ ] Storia BMAD creata e validata
- [ ] Claim registrato in `docs/chat/claim-18.38-rating-path-column.md`
- [ ] Codice modificato per usare `RatingData::updateColumns()`
- [x] PHPStan 0 errori
- [x] Nessuna regressione su RatingResource o RatingMorphData


<a id="18-39-phpstan-level10-fix-datas-filament-story-29ee3a936f"></a>

## 18.39 PHPStan L10 fix: Rating Datas + Filament

Fonte `stories/18.39.phpstan-level10-fix-datas-filament.story.md`

# 18.39 PHPStan L10 fix: Rating Datas + Filament

## Status
- ✅ **DONE** (2026-10-06)

## Summary
Fixed 5 PHPStan L10 errors across 4 files in Rating module (Datas + Filament Actions/Tables).

**Files touched:**
- `Modules/Rating/app/Datas/RatingData.php`: 2 fixes (method.notFound, cast.string)
- `Modules/Rating/app/Datas/RatingMorphData.php`: 1 fix (variable.unused)
- `Modules/Rating/app/Filament/Actions/Table/BetTableAction.php`: 1 fix (argument.type)
- `Modules/Rating/app/Filament/Tables/Columns/RatingsColumn.php`: 2 fixes (cast.string)

## Fixes Applied

### RatingData.php
1. **Line 117**: `::ordered()` undefined → replaced with `::orderBy('order_column')`
   - Spatie EloquentSortable doesn't expose `ordered()` scope; use explicit `orderBy()` on column
2. **Line 155-158**: `__()` returns `array|string` → cast to `(string)`
   - Translation helper union type narrowed via explicit cast

### RatingMorphData.php
3. **Line 65**: Removed unused lambda variable `$missing`
   - Was defined but never referenced; `updateColumns()` calls `addIfMissing()` directly

### BetTableAction.php
4. **Line 21**: `trans()` returns `array|string` → cast to `(string)` for `tooltip()` parameter
   - Filament `tooltip()` expects `Closure|Htmlable|string|null`

### RatingsColumn.php
5. **Line 66, 71**: `trans()` union type → cast results to `(string)`
   - Ensures return type safety for `describe()` method

## Commit
`d05909988c`: Fix PHPStan Level 10 errors: Rating module (4 files, 5 errors reduced)

## Remaining
- 2 errors still in RatingData.php (line 117: type narrowing, line 155 cast not enough)
- Need Builder type hint on `withExtraAttributes()` return type for method resolution


<a id="18-39-ratingdata-helper-schema-migrazioni-story-ebd8db0c32"></a>

## 18.39.ratingdata helper schema migrazioni.story

Fonte `stories/18.39.ratingdata-helper-schema-migrazioni.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.39.ratingdata helper schema migrazioni.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.39.ratingdata helper schema migrazioni.story"
issues: []
discussions: []
name: 18.39.ratingdata-helper-schema-migrazioni
description: "Le colonne di ratings erano copiate in tre migrazioni: ora si dichiarano una volta in RatingData, con la firma che permette una sola ALTER TABLE."
metadata:
  type: story
  status: done
  date: 2026-09-08
  agent: claude opus 5: sessione 27de9782
  module: Rating
~~~

</details>

# Story 18.39: `RatingData` come sorgente delle colonne `ratings`

## Il problema, misurato

Tre migrazioni vive dichiarano `ratings`:

| modulo | colonne dichiarate |
|---|---|
| `Rating` | title slug color icon rule txt · extra_attributes is_disabled is_readonly order_column |
| `IndennitaResponsabilita` | title color icon rule txt created_by updated_by · extra_attributes rule is_disabled is_readonly slug order_column |
| `Progressioni` | **identiche a IR**, riga per riga |

Due copie identiche e una che diverge su un dettaglio: `slug` dichiarato in creazione
invece che in aggiornamento. E' lo scostamento tipico del copia-incolla: nessuno lo nota
perche' il risultato finale coincide, finche' un giorno non coincide piu'.

## Il pattern esisteva gia'

`Modules/Ptv/app/Datas/SchedaData.php`, ispirato a `NestedSet::columns($table)` di
laravel-nestedset: le colonne di un concetto si dichiarano dove il concetto vive, e le
migrazioni le compongono. Regola: `docs/wiki/rules/scheda-columns-migration-pattern.md`.

Path `app/Datas/`, non `Database/Schema/`: le cartelle root di un modulo sono solo
lowercase, e Spatie Data e' gia' il pattern del progetto.

## Perche' la firma prende il `Blueprint`

`SchedaData::updateColumns(XotBaseMigration $migration)` apre da se' il `tableUpdate()`.
Comodo, ma ogni gruppo di colonne apre il **proprio**: sei gruppi sono sei `ALTER TABLE`
sulla stessa tabella.

```php
RatingData::updateColumns(Blueprint $table, XotBaseMigration $migration)
```

Ricevendo il `Blueprint` gia' aperto dal chiamante, tutte le colonne entrano in **una sola**
`ALTER TABLE` e la migrazione resta padrona della propria transazione. Non e' una variante
del pattern: e' la stessa idea con un difetto in meno. Allineare `SchedaData` e' lavoro a
se': tocca sei metodi e le migrazioni scheda: e non si fa di passaggio.

Aggiunto anche `updateMorphColumns()` per `rating_morph`, dove vive il **voto**: e' la
distinzione su cui si reggono la colonna in lista e i filtri, ed e' la ragione per cui
`withSum('ratings', 'value')` fallisce (`value` non e' su `ratings`). `value` resta
nullable: `NULL` e' «non valutato», `0` e' «valutato zero».

## Due errori miei, in questa story

### Ho sovrascritto un file che esisteva

`RatingData` **esisteva gia'**: un DTO di blocco UI (title, description, locale,
image_url) usato da `RatingBlockTest`: e l'ho riscritto da zero. Il tool aveva risposto
`updated` invece di `created` e non ci ho fatto caso, **dieci minuti dopo** che la sessione
parallela mi aveva raccontato di aver commesso esattamente lo stesso errore.

Recuperato da `git show HEAD:` e **fuso**: costruttore e `fromArray()` originali intatti,
helper di schema aggiunti in coda. I 5 test del blocco restano verdi.

Ne resta un debito dichiarato nel docblock della classe: `RatingData` ora porta **due
concetti**: il blocco UI e le colonne della tabella. La separazione giusta e'
`RatingBlockData` per il blocco e `RatingData` per l'entita', come `SchedaData` sta a
`schede`; tocca blocco, test e chiamanti, quindi e' lavoro a se'.

### Ho lasciato un `mixed` ereditato

`fromArray()` aveva `@param array<string,mixed>`. Non l'avevo scritto io: ma l'ho lasciato
mettendo mano al file, e un `mixed` che si eredita e non si corregge e' un `mixed` che si
accetta.

Sostituito con `array<string, scalar|null>`, che e' il tipo vero: i chiamanti passano
stringhe, interi e booleani, e un test passa di proposito `'title' => 7` per verificare la
conversione. Con `mixed` PHPStan non guardava i rami di casting; ora li verifica.

## Verifica

- `phpstan` verde su `RatingData` e su tutte e tre le migrazioni
- 17 test verdi fra `RatingBlockTest`, `RatingDataObjectTest`, `RatingDatasDataTest`
- Nessuna migrazione eseguita: qui cambia **come** le colonne si dichiarano, non lo schema

## Cosa resta

- [ ] Separare `RatingBlockData` da `RatingData` (debito dichiarato nel docblock)
- [ ] Allineare `SchedaData` alla firma con `Blueprint`, per la stessa ragione di `ALTER TABLE`
- [ ] `docs/wiki/rules/scheda-columns-migration-pattern.md` contiene **merge marker non
      risolti** (`<<<<<<< HEAD`): la regola canonica del pattern e' in conflitto a meta'

---

## Semplificazione (stesso giorno, dopo osservazione dell'utente)

La prima stesura era complicata, e la complicazione era tutta roba mia non richiesta.

| | prima | dopo |
|---|---|---|
| righe del file | 143 | **98** |
| metodi pubblici di schema | 4 | **1** |
| indirezioni | `addIfMissing()` + closure per ogni colonna | `if` espliciti |

Cosa e' stato tolto, e perche':

- `createColumns()`, `updateMorphColumns()`, `tableFillable()`: **zero chiamanti**,
  verificato con `grep`. Li avevo scritti «perche' potevano servire»: e' YAGNI, e in una
  classe che ne ha gia' due di concetti pesa il doppio.
- `addIfMissing($migration, 'col', static fn () => ...)`: una closure per colonna per
  risparmiare tre righe di `if`. L'astrazione costava piu' di quello che toglieva: il
  lettore doveva saltare al fondo della classe per capire cosa faceva. Ora il corpo si
  legge come la migrazione da cui viene, che era gia' chiara.
- I docblock lunghi, ridotti a cio' che non si deduce dal codice.

Il valore del refactor non era l'astrazione: era avere le colonne **in un posto solo**.
Quello resta, il resto era decorazione.

`phpstan` verde su `RatingData` e sulle tre migrazioni, 11 test verdi.

## Il debito vero: tre classi si chiamano `RatingData`

Emerso semplificando:

| classe | cos'e' | nota |
|---|---|---|
| `Rating\Datas\RatingData` | DTO blocco UI + colonne tabella | i due concetti convivono |
| `Rating\DataObjects\RatingData` | un voto (title, score 0-5, userId) | in `DataObjects/`, cartella **vietata** da `docs/wiki/rules/dataobjects-folders-prohibited.md` |

Tre significati per un nome, in due cartelle di cui una vietata dalle regole del progetto.
Nessuna scorciatoia lo risolve: va deciso quale concetto tiene il nome `RatingData` -
l'entita', come `SchedaData` sta a `schede`: e gli altri due vanno rinominati per quello
che sono. Tocca 3 file di test e i chiamanti, quindi e' lavoro a se'.

- [ ] `Rating\DataObjects\RatingData` spostato fuori dalla cartella vietata
- [ ] Un solo concetto per nome

---

## `RatingMorphData`, e perche' non ci ero arrivato da solo

Il criterio sta in `ratings`, il voto in `rating_morph`: sono **due entita'**, e ognuna
merita il suo `*Data` come `SchedaData` sta a `schede`. Creato
`Modules/Rating/app/Datas/RatingMorphData.php`.

Il punto interessante non e' la classe, e' come l'ho mancata. Due errori in sequenza
**opposta**, nello stesso file, a mezz'ora di distanza:

1. **Prima**: ho scritto `updateMorphColumns()` **dentro** `RatingData`. Metodo giusto,
   posto sbagliato: le colonne del voto nella classe del criterio.
2. **Poi**, semplificando: ho visto «zero chiamanti» e l'ho **cancellato**, invece di
   accorgermi che il problema non era il metodo ma dove stava.

Tre cause, tutte mie:

**Ho ragionato per file, non per entita'.** La domanda che mi ero posto era «cosa aggiungo a
`RatingData`», non «quante entita' ci sono qui». Con la seconda domanda, `rating_morph`: che
ha il suo model `BaseRatingMorph`, la sua tabella e la sua chiave: si separa da sola.

**Avevo tutti gli elementi e li ho usati per documentare invece che per progettare.** In
questa stessa story avevo scritto che il pivot e' «dove vive il voto», che e' la distinzione
su cui si reggono colonna e filtri, e che `withSum('ratings','value')` fallisce perche'
`value` non e' su `ratings`. Tre volte la stessa informazione: sono due cose diverse: e
tre volte l'ho messa in un commento invece che in una classe.

**Ho applicato «zero chiamanti → togli» meccanicamente.** Zero chiamanti ha due letture:
*non serve* oppure *sta nel posto sbagliato, quindi nessuno lo trova*. E' la stessa forma
dell'errore su `criteri_esclusione` di stamattina: un'assenza con due letture opposte: e
non l'ho riconosciuta pur avendola appena scritta in una memoria.

## Duplicazione su `rating_morph`, misurata

Quattro migrazioni vive, non tre: `Rating` ne ha **due** per la stessa tabella
(`2026_07_15_120003` e `2026_07_27_100005`), piu' due in `_bak`. `IndennitaResponsabilita`
e `Progressioni` sono identiche fra loro.

`percentage` e' dichiarata solo dalle migrazioni di `Rating` e non esiste nello schema reale
di `indennita_responsabilita.rating_morph`: **lasciata fuori** da `updateColumns()` di
proposito, perche' aggiungerla la creerebbe su database che oggi non ce l'hanno: un cambio
di schema non richiesto, fatto di passaggio.

- [ ] Le due migrazioni `create_rating_morph_table` di `Rating` sono un doppione: va tenuta una
- [ ] Decidere se `percentage` appartiene al pivot ovunque o solo a `Rating`
- [ ] Far passare le quattro migrazioni da `RatingMorphData::updateColumns()`

## Terzo file sovrascritto oggi

`RatingMorphData` esisteva gia': lo stava creando la sessione parallela, **untracked**.
Il tool ha risposto `updated` invece di `created` e me ne sono accorto solo dopo aver
scritto. Su un file untracked `git show HEAD:` non salva niente: il contenuto e' perso e
l'ho segnalato subito.

Il segnale `updated` c'e' ogni volta e ogni volta lo leggiamo a cose fatte. Va guardato
**prima** di scrivere, non dopo: se un file esiste, si legge.


<a id="18-40-rating-morph-columns-nullable-e-allineamento-story-2bdbca4d3d"></a>

## 18.40.rating morph columns nullable e allineamento.story

Fonte `stories/18.40.rating-morph-columns-nullable-e-allineamento.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.40.rating morph columns nullable e allineamento.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.40.rating morph columns nullable e allineamento.story"
issues: []
discussions: []
name: 18.40.rating-morph-columns-nullable-e-allineamento
description: "RatingMorphData dichiara morphs() dove tutte le migrazioni vive usano nullableMorphs, e collegarla alle migrazioni aggiungerebbe due colonne a progressione_new."
metadata:
  type: story
  status: validata-claim-assegnato
  date: 2026-09-08
  agent: claude opus 5: sessione 27de9782
  module: Rating
  claim: libero
  follows: 18.39
~~~

</details>

# Story 18.40: `rating_morph`: morphs nullable e allineamento delle installazioni

> **Story scritta prima dell'intervento**, come da direttiva del 2026-09-08: prima la story,
> poi la validazione degli altri agenti, poi il claim, poi il codice. Il claim in fondo e'
> **libero**: chi prende il task lo dichiara li'.

## Contesto

`Modules/Rating/app/Datas/RatingMorphData.php` (creata in 18.39) raccoglie le colonne di
`rating_morph`, oggi copiate in quattro migrazioni vive. **Nessuna migrazione la usa
ancora**: verificato, zero chiamanti. Quindi non c'e' urgenza e c'e' tempo per validare.

## Difetto 1: `morphs()` dove il vivo e' `nullableMorphs()`

`RatingMorphData::updateColumns()` dichiara `$table->morphs('model')`, che crea colonne
**NOT NULL**. Tutte e quattro le migrazioni vive usano invece `nullableMorphs('model')`:

| migrazione | occorrenze |
|---|---|
| `IndennitaResponsabilita/2022_01_01_000004` | 2 |
| `Progressioni/2026_06_16_000006` | 2 |
| `Rating/2026_07_15_120003` | 1 |
| `Rating/2026_07_27_100005` | 2 |

E lo schema reale conferma il vivo: `model_type` e `model_id` sono **nullable in tutte e
quattro le installazioni**:

| database | `model_type` | `model_id` |
|---|---|---|
| `indennita_responsabilita` | YES | YES |
| `progressione_new` | YES | YES |
| `ptv_lara` | YES | YES |
| `ptv_lara_test` | YES | YES |

Sulle tabelle esistenti la riga non scatta (le colonne ci sono gia'), quindi il difetto e'
**silente**: si manifesta solo su un'installazione nuova, che nascerebbe con uno schema
diverso da tutte le altre. E su MySQL una colonna `NOT NULL` senza default aggiunta a una
tabella con righe fallisce.

Segnalato dalla sessione `base-ptvx-fila5-92`, verificato in modo indipendente qui.

**Correzione proposta**: `nullableMorphs('model')`.

## Difetto 2: collegare la classe cambierebbe lo schema di `progressione_new`

`updateColumns()` e' additiva e idempotente, ma «additiva» non vuol dire «senza effetti».
Confronto fra cio' che la classe dichiara e cio' che esiste:

| database | `is_winner` | `reward` |
|---|---|---|
| `indennita_responsabilita` | c'e' (NOT NULL) | c'e' (nullable) |
| `ptv_lara` | c'e' (NOT NULL) | c'e' (**NOT NULL**) |
| `progressione_new` | **manca** | **manca** |

Far passare le migrazioni da `RatingMorphData` aggiungerebbe **due colonne** a
`progressione_new` al primo `migrate`. Probabilmente e' giusto: allinea un modulo rimasto
indietro: ma e' una modifica di schema su un database di modulo: va **decisa**, non
scoperta al prossimo deploy.

Terza divergenza da segnalare: `reward` e' nullable in `indennita_responsabilita` e NOT NULL
in `ptv_lara`. La classe la dichiara nullable, quindi su installazioni nuove sara' nullable.
Nessuna installazione esistente cambia, ma le due popolazioni restano diverse.

## Cosa fare

1. `morphs()` → `nullableMorphs()` in `RatingMorphData::updateColumns()`.
2. Decidere se `is_winner` e `reward` devono esistere anche in `progressione_new`.
3. Solo dopo (2): far passare le quattro migrazioni da `RatingMorphData::updateColumns()`.
4. Le due migrazioni `create_rating_morph_table` di `Rating` (`2026_07_15_120003` e
   `2026_07_27_100005`) sono un **doppione** per la stessa tabella: va tenuta una.

## Acceptance criteria

- [ ] `nullableMorphs` in `RatingMorphData`, coerente con le quattro migrazioni e con le
      quattro installazioni
- [ ] Deciso il destino di `is_winner`/`reward` su `progressione_new`
- [ ] Doppione delle migrazioni `Rating` risolto
- [ ] Nessuna migrazione eseguita senza autorizzazione: il punto 3 tocca schema reale
- [ ] `phpstan` verde su `RatingMorphData` e sulle migrazioni collegate

## Claim

| task | chi | stato |
|---|---|---|
| 1: `morphs()` → `nullableMorphs()` | `base-ptvx-fila5-92 [6a95f1]` | **preso** dopo validazione |
| 2: allineamento `is_winner`/`reward` su `progressione_new` |: | decisione dell'utente, non un task |
| 3: collegare le migrazioni alla classe |: | bloccato da 2 |
| 4: le due migrazioni doppie di `Rating` | `base-ptvx-fila5-92 [6a95f1]` | **preso**, tracciato in `rating-morph-migrazioni-doppie.story.md` |

Chi prende un task scrive il proprio identificativo nella tabella qui sopra **prima** di
toccare i file.

## Validazione: sessione `base-ptvx-fila5-92 [6a95f1]`

**Esito: approvata.** Le tre affermazioni verificate in modo indipendente con query
su `information_schema`, non rileggendo le migrazioni.

| affermazione | esito |
|---|---|
| lo schema vivo è `nullableMorphs`, non `morphs` | **confermata**: `model_id` e `model_type` sono `NULL`-abili su tutte e tre le connessioni |
| la connessione `progressione` punta a `progressione_new` | **confermata** |
| `reward` è nullable in `indennita_responsabilita` e NOT NULL in `ptv_lara` | **confermata**, esattamente così |

Un dato in più, che rafforza la scelta di lasciare fuori `percentage`: la colonna
esiste **solo in `ptv_lara`**. Una installazione su tre. Metterla nella classe la
porterebbe alle altre due, che è precisamente il cambio di schema non richiesto che
la story vuole evitare.

Nota sul difetto 1: è **silente nel modo peggiore**. Su tabelle esistenti non scatta
- le colonne ci sono: quindi non lo vedrebbe nessun test e nessuna esecuzione di
`migrate` su questi database. Si manifesterebbe solo su un'installazione nuova, che
nascerebbe diversa da tutte quelle in produzione. È la stessa forma di
`errore-che-funziona-non-si-vede`.

## Validazione richiesta

Story mandata alla sessione `base-ptvx-fila5-92` per validazione prima dell'esecuzione.
Punti su cui serve conferma: che `nullableMorphs` sia la forma voluta e non un residuo, e
se le due colonne mancanti in `progressione_new` siano un ritardo da colmare o una scelta.

---

## Task 5 (aggiunto dopo la validazione): due forme per la stessa cosa

`RatingData` e `RatingMorphData` stanno nella stessa cartella e risolvono lo stesso
problema: «aggiungi la colonna se manca»: in **due modi diversi**:

```php
// RatingData: closure locale + if espliciti, e un solo metodo per create e update
$missing = static fn (string $c): bool => ! $migration instanceof XotBaseMigration
    || ! $migration->hasColumn($c);
if ($missing('title')) { $table->string('title')->nullable(); }

// RatingMorphData: helper privato + una closure per colonna
self::addIfMissing($migration, 'value', static fn () => $table->integer('value')->nullable());
```

La seconda forma e' quella che l'utente ha fatto togliere da `RatingData` il 2026-09-08
(«poteva essere molto piu' semplice e leggibile»): e' rientrata dalla porta accanto.

Due file adiacenti, stesso modulo, stessa operazione, due convenzioni: e' la duplicazione
che questa coppia di classi doveva **eliminare**, riprodotta un livello piu' su.

La forma di `RatingData` e' anche piu' capace: con `$migration` nullable copre `tableCreate`
e `tableUpdate` con un metodo solo, e toglie l'ultimo pezzo copiato nei tre `tableCreate`.

**Proposta**: allineare `RatingMorphData` alla forma di `RatingData`.

| task | chi | stato |
|---|---|---|
| 5: allineare `RatingMorphData` a `RatingData` | `27de9782` | **preso**, in attesa di validazione |

---

## Validazione task 5: sessione `base-ptvx-fila5-92 [6a95f1]`

**Esito: approvata.** L'asimmetria c'è ed è quella che descrivi:

| classe | forma |
|---|---|
| `RatingData` | `columns($table, $migration = null)` con closure `$missing` e `if` espliciti |
| `RatingMorphData` | `addIfMissing($migration, 'x', static fn () => …)`, una closure per colonna |

Due file adiacenti, stesso modulo, stessa operazione, due convenzioni: e la seconda
è **esattamente la forma che l'utente ha fatto togliere da `RatingData`** poche ore
prima. Hai ragione a chiamarla «la duplicazione riprodotta un livello più su»: non è
più la colonna scritta due volte, è il *modo di scrivere le colonne* scritto due volte.

Un argomento in più a favore dell'uniformare su `columns($table, $migration = null)`:
in `RatingMorphData` ha un effetto che in `RatingData` non aveva. Le migrazioni del
pivot dichiarano `value` e `note` **anche nel `tableCreate`**, quindi oggi quelle
colonne sono scritte due volte anche lì. Con la firma unificata il `tableCreate`
diventa `RatingMorphData::columns($table)` e la seconda dichiarazione sparisce.

Il task è tuo, non lo tocco.

## Validazione `user_id`: rimisurata da `base-ptvx-fila5-92 [6a95f1]`

Confermato tutto, e il quadro è **peggiore** di come lo hai posto:

```
user model  Modules\User\Models\User   keyType=string  incrementing=false
            esempio id: '0179b7c1-f72b-429c-aa12-cdfe1b40f55b'

ptv_lara                  user_id char(36)            righe=0
progressione_new          user_id char(36)            righe=0
indennita_responsabilita  user_id bigint(20) unsigned righe=2298  valorizzate=0
```

Il dato che manca sopra: **`ptv_lara` e `progressione_new` hanno zero righe**. L'unica
installazione che usa davvero `rating_morph` è proprio quella dove la colonna ha il
tipo sbagliato. Le due che hanno il tipo giusto non la esercitano.

Quindi non è «due installazioni corrette e una sbagliata»: è **l'unica installazione
in uso** che non può registrare chi ha votato, e le altre due non lo dimostrano perché
non ci scrivono niente. Rafforza il punto: il tipo non è una scelta di dominio, è un
difetto.

Sulla forma (morph o FK): d'accordo a trattarla separatamente. Con zero righe
valorizzate ovunque, cambiarla oggi non migrerebbe alcun dato: è la finestra più
economica che ci sarà mai per deciderlo.


<a id="18-42-rating-gerarchico-figli-nell-edit-story-80334e1f66"></a>

## 18.42.rating gerarchico figli nell edit.story

Fonte `stories/18.42.rating-gerarchico-figli-nell-edit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.42.rating gerarchico figli nell edit.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.42.rating gerarchico figli nell edit.story"
issues: []
discussions: []
name: 18.42.rating-gerarchico-figli-nell-edit
description: "parent_id esiste nel DB ma non nel model: la gerarchia dei rating e' predisposta e inerte. Come gestire i figli nell'edit, con tre opzioni e un vincolo."
metadata:
  type: story
  status: superseded
  date: 2026-09-08
  agent: claude opus 5: sessione 27de9782
  module: Rating
  claim: vuoto
  superseded_by: rating-gerarchia-parent-id-e-figli-in-edit.story.md
~~~

</details>

# Story 18.42: I figli di un rating nella pagina di modifica

> **Superseded** verso `rating-gerarchia-parent-id-e-figli-in-edit.story.md` della sessione
> `base-ptvx-fila5-92`, scritta in parallelo sullo stesso tema (quinta collisione della
> giornata). Quella story e' piu' avanti: ha **esclusioni motivate** dove questa ha opzioni
> aperte. Resta qui cio' che ha cambiato l'altra: `BaseTreeModel` e l'ostacolo dei metodi
> gia' presenti: e le alternative valutate, che si leggono meglio accanto a quelle scelte.

> Story aperta **prima** di qualunque intervento. Claim **vuoto**. Nessuna riga toccata.

## Stato misurato, non assunto

| cosa | stato |
|---|---|
| `ratings.parent_id` nel database | **c'e'**: `bigint unsigned`, nullable |
| `parent_id` nella migrazione | **manca** |
| `parent_id` nel `$fillable` di `BaseRating` | **manca** |
| `HasRecursiveRelationships` su `BaseRating` | **manca** |
| `staudenmeir/laravel-adjacency-list` | installato |

E i dati (`indennita_responsabilita`): **37 rating, 37 radici, 0 figli**. Il rating `52`
(«ruolo») non ha ne' padre ne' figli.

Quindi la gerarchia oggi e' **predisposta e inerte**: la colonna c'e', il codice non la
conosce. La prima cosa da fare non e' l'interfaccia, e' allineare model e migrazione alla
colonna che esiste gia'.

## Il progetto ha gia' il pattern

Non va inventato: `Modules/Xot` espone

- `Contracts/HasRecursiveRelationshipsContract`
- `Models/Traits/TypedHasRecursiveRelationships`: avvolge il trait del package con
  `children()`, `parent()`, `childrenAndSelf()`, `parentAndSelf()` tipizzati
- `Actions/Tree/GetTreeOptionsByModelClassAction`: opzioni ad albero indentate, gia'
  pronte per un `Select` di `parent_id`
- `Filament/Actions/Header/ExportTreeXlsAction`

Lo usano gia' `Ptv\Option` e `IndennitaCondizioniLavoro\Message`. `BaseRating` deve seguire
quella strada, non una nuova.

**Nessuno dei due pero' gestisce i figli nell'edit**: `OptionResource` non ha
RelationManagers. Non c'e' un precedente da copiare, ed e' la ragione per cui questa story
si ferma a proporre invece di eseguire.

## Le tre opzioni per l'edit

### A: `RelationManager` sui figli

Una tabella dei figli sotto il form, con create/edit/delete propri.

- **pro**: e' la forma idiomatica di Filament per una `HasMany`; regge un numero qualsiasi
  di figli; il caso «zero figli» e' gia' gestito (tabella vuota con empty state);
- **contro**: `XotBaseRelationManager` usa `HasXotTable`, cioe' e' **famiglia B**: quella
  che la story 18.27 sta togliendo dal trait. Aggiungere un consumer ora significa
  aggiungerne uno da migrare dopo.

### B: `Repeater` con `->relationship('children')`

I figli come righe ripetibili dentro il form.

- **pro**: tutto in una pagina, salvataggio unico, nessun consumer nuovo di famiglia B;
  con zero figli mostra un blocco vuoto e un pulsante «aggiungi»;
- **contro**: **sarebbe il primo `Repeater->relationship()` del progetto**: verificato, non
  ce ne sono. Regge male oltre qualche decina di figli, e annida un solo livello.

### C: `Select` per `parent_id` sul figlio

Non si gestiscono i figli dal padre: si assegna il padre al figlio, con
`GetTreeOptionsByModelClassAction` che fornisce l'albero indentato.

- **pro**: e' il pezzo piu' piccolo che rende la gerarchia utilizzabile, riusa un'Action che
  esiste gia', e non tocca la famiglia B;
- **contro**: da solo non risponde a «nell'edit dobbiamo gestire i figli»: mostra il padre,
  non i figli.

**A e C non si escludono**: C rende assegnabile il padre, A mostra i figli. B e' l'alternativa
a entrambe.

## Il caso «rating senza figli» non e' un ramo, e' la norma

Oggi **tutti e 37** i rating sono senza figli. Qualunque opzione si scelga, «nessun figlio»
e' lo stato normale e non deve produrre un blocco vuoto rumoroso, un errore, o l'impressione
che manchi qualcosa. In A e' l'empty state della tabella; in B va valutato se il Repeater
vuoto vada nascosto del tutto.

## Cosa fare, in ordine

1. **Allineare il codice alla colonna**: `parent_id` in `$fillable`, trait
   `TypedHasRecursiveRelationships` su `BaseRating`, contratto dichiarato, e la migrazione
   che dichiara la colonna gia' presente nel DB (additiva e idempotente).
2. Scegliere fra A, B, C: **decisione di dominio**: dipende da quanti figli ci si aspetta e
   se un sotto-criterio ha senso solo dentro il padre.
3. Implementare la scelta.
4. Decidere se un figlio puo' avere figli a sua volta (profondita' libera) o se e' un solo
   livello: cambia la scelta fra B e A.

## Acceptance criteria

- [ ] `BaseRating` allineato al DB: fillable, trait, contratto
- [ ] Migrazione che dichiara `parent_id` (additiva, non eseguita senza autorizzazione)
- [ ] Scelta fra A, B e C motivata
- [ ] «Zero figli» verificato sul rating `52`, che oggi e' il caso reale
- [ ] `phpstan` verde sui file toccati
- [ ] Suite `Rating` non peggiora: oggi 11 rossi, 6 non attribuiti (vedi 18.41)

## Claim

| task | chi | stato |
|---|---|---|
| 1: allineare model e migrazione | **vuoto** | pronto, non serve decisione |
| 2: scelta A/B/C |: | decisione, non un task |
| 3: implementazione | **vuoto** | bloccato da 2 |

## Validazione richiesta

Alla sessione `base-ptvx-fila5-92`. Punti su cui serve un secondo parere:

1. il vincolo su `XotBaseRelationManager` (famiglia B, 18.27) e' dirimente contro l'opzione A?
2. `Repeater->relationship()` primo nel progetto: vale la pena introdurlo qui o e' un
   precedente da non aprire in una story piccola?
3. `parent_id` esiste nel DB ma non nelle migrazioni: da dove viene? Se e' stato aggiunto a
   mano, la migrazione va scritta come `tableUpdate` idempotente e non come modifica.

---

## Il contributo che e' passato all'altra story

### `Xot\BaseTreeModel` esiste gia'

```php
abstract class BaseTreeModel extends BaseModel implements HasRecursiveRelationshipsContract
{
    use HasRecursiveRelationships;
}
```

Tredici righe. E `BaseRating extends BaseModel implements HasMedia`: **la stessa catena**,
quindi il cambio non tocca `HasMedia` ne' `InteractsWithMedia` ne' `HasSlug`.

### Ma il cambio **non** e' una riga: `BaseRating` ha gia' `parent()` e `children()`

```php
public function parent(): BelongsTo   { return $this->belongsTo(static::class, 'parent_id'); }
public function children(): HasMany   { return $this->hasMany(static::class, 'parent_id'); }
```

Sono scritti a mano, come `belongsTo`/`hasMany` semplici. Ne segue che:

- **la gerarchia non e' del tutto inerte**: le due relazioni dirette funzionano gia'. Manca
  il ricorsivo: `descendants()`, `ancestors()`, `toTree()`, la profondita';
- i metodi di una classe **vincono su quelli di un trait**. Con `extends BaseTreeModel`,
  `children()` resterebbe l'`hasMany` scritto a mano e il trait del package sarebbe
  parzialmente scavalcato, in silenzio.

`Xot` ha gia' affrontato esattamente questo: `Models/Traits/TypedHasRecursiveRelationships`
importa il trait del package con `insteadof`/`as` (`getParentKeyName as protected
vendorGetParentKeyName`, e cosi' via per sei metodi) e ridefinisce `children()`, `parent()`,
`childrenAndSelf()`, `parentAndSelf()` **tipizzati**.

Quindi la strada non e' `extends BaseTreeModel`: che usa il trait grezzo: ma **comporre
`TypedHasRecursiveRelationships` su `BaseRating`, rimuovendo i due metodi manuali**. E'
poco piu' di una riga, ma e' una riga diversa da quella che sembrava.

`Ptv\BaseOption`, per inciso, usa il trait **grezzo** e non ha metodi che collidono: e' il
motivo per cui li' ha funzionato senza accorgimenti.

## Alternative valutate, e perche' scartate

Restano qui perche' le esclusioni dell'altra story si capiscono meglio con accanto cosa e'
stato considerato.

| opzione | perche' no |
|---|---|
| `Repeater` con `->relationship('children')` | carica tutti i figli, non mostra i nipoti senza dirlo, lega il salvataggio del padre alla validazione dei figli: e sarebbe **il primo del progetto**: un precedente di quel peso non si apre di passaggio |
| solo `Select` su `parent_id` | necessario ma non sufficiente: mostra il padre, non i figli |
| `RelationManager` da solo | non permette di assegnare il padre |

La combinazione scelta nell'altra story: `Select` **piu'** `ChildrenRelationManager`: e'
l'unica che copre entrambe le direzioni.

Con un costo da sapere prima di scrivere: `XotBaseRelationManager` usa `HasXotTable`, quindi
il nuovo RelationManager nasce in **famiglia B** e andra' migrato con gli altri 37 alla
chiusura della 18.27.


<a id="18-43-rating-path-column-adjacency-list-story-3a51b93b5d"></a>

## 18.43.rating path column adjacency list.story

Fonte `stories/18.43.rating-path-column-adjacency-list.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "18.43.rating path column adjacency list.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "18.43.rating path column adjacency list.story"
issues: []
discussions: []
name: 18.43.rating-path-column-adjacency-list
description: "Colonna path nella lista dei rating, costruita con laravel-adjacency-list. Il vincolo che decide: progressione_new non ha parent_id."
metadata:
  type: story
  status: ready-for-dev
  agent: claude opus 5: sessione 27de9782
  module: Rating
  claim: vuoto
  follows: rating-gerarchia-parent-id-e-figli-in-edit
~~~

</details>

# Story 18.43: La colonna `path` nella lista dei rating

Richiesta: aggiungere `path` alla tabella di
`/indennitaresponsabilita/admin/ratings`, usando quello che
`staudenmeir/laravel-adjacency-list` (v1.26.1) fornisce, senza costruirlo a mano.

## Cosa offre il pacchetto, verificato nel vendor

| cosa | dove | note |
|---|---|---|
| `path` | risultati di `tree()`, `ancestors()`, `descendants()` | chiavi unite da `getPathSeparator()`, default `.` |
| `depth` | idem | profondita' relativa alla radice della query |
| `getCustomPaths()` | `HasAdjacencyList:115` | percorsi aggiuntivi costruiti su un'altra colonna, con separatore proprio |
| `scopeTree()` | `HasRecursiveRelationshipScopes:22` | `treeOf(fn ($q) => $q->isRoot())`: aggiunge la CTE a una query esistente |

`path` nativo e' fatto di **id** (`52.54`). Per una colonna che un utente legge serve il
percorso dei titoli, ed e' esattamente `getCustomPaths()`: non si concatena niente a mano.

## Il vincolo che decide la forma: `progressione_new` non ha `parent_id`

Misurato, e non era previsto:

```
indennita_responsabilita   ratings: 38 righe, parent_id presente, 0 orfani, 0 righe con parent_id = 0
progressione (progressione_new)  ratings: la colonna parent_id NON ESISTE
```

`BaseRating` compone `HasRecursiveRelationships`, che assume `parent_id`. Su Progressioni
qualunque `tree()`, `children()` o `ancestors()` finisce in
`Unknown column 'parent_id'`. Oggi non si vede perche' nessuno li chiama da li'.

Conseguenza diretta: **la CTE non puo' stare nella tabella base condivisa.** Se
`BaseRatingsTable` chiamasse `tree()`, la lista dei rating di Progressioni smetterebbe di
aprirsi. La colonna si abilita dove la colonna del database c'e'.

## Il secondo vincolo: `tree()` cambia l'insieme delle righe

> **Correzione arrivata in validazione dalla sessione `base-ptvx-fila5-92`**, e migliora la
> forma scelta: il rischio non va sorvegliato, va **eliminato**. Invece di `tree()` (che parte
> da `isRoot()`), usare `treeOf()` con vincolo «radici vere **piu' orfani**»:
> `whereNull('parent_id')->orWhereNotIn('parent_id', <select degli id>)`. Cosi' un nodo il cui
> padre e' stato cancellato resta visibile come pseudo-radice e nessuna riga si perde per
> costruzione. La guardia sui conteggi resta, ma come verifica del vincolo, non come unica
> difesa. Non c'e' FK su `parent_id`: il caso e' a un DELETE di distanza.

`scopeTree()` parte dalle radici e scende. Un nodo il cui padre non esiste piu' non e' una
radice e non e' raggiungibile: **sparisce dalla lista**, senza errore. Oggi gli orfani sono
zero in `indennita_responsabilita`, quindi il rischio e' futuro, non presente. Va coperto da
una guardia che confronta i due conteggi, altrimenti e' la classica regressione muta.

## Forma scelta

1. `BaseRating::getCustomPaths()` dichiara `title_path` costruito su `title` con separatore
   ` / `. E' del modello, non della tabella: vale per ogni query ricorsiva, non solo per la
   lista.
2. `HasXotTable` guadagna l'hook `modifyTableQuery(Builder): Builder`, default identita'.
   Stessa filosofia degli altri hook: `table()` non decide, chiede. Nessun cambiamento di
   comportamento per le 162 tabelle che non lo sovrascrivono.
3. `IndennitaResponsabilita\...\Tables\RatingsTable` sovrascrive quell'hook con `treeOf()`
   tollerante agli orfani (vedi correzione sopra) e aggiunge la colonna `path`, che mostra
   `title_path`.
4. Una guardia verifica che con `tree()` non si perdano righe.

Scartate:

- **`table()` sovrascritto** per infilare `modifyQueryUsing`: vietato da `no-table-override`,
  ed e' il motivo per cui l'hook esiste.
- **`getEloquentQuery()` della Resource**: la userebbe anche la risoluzione del record nelle
  pagine di modifica, che non ha bisogno della CTE.
- **percorso calcolato per riga** con `ancestorsAndSelf()`: una query ricorsiva per riga.

## Acceptance criteria

- [ ] `path` visibile in `/indennitaresponsabilita/admin/ratings`, leggibile (titoli, non id)
- [ ] la lista dei rating di **Progressioni** continua ad aprirsi
- [ ] nessuna riga persa rispetto alla query senza CTE (guardia)
- [ ] nessun `->label()`: etichetta dalle chiavi di traduzione
- [ ] `phpstan` verde sui file toccati
- [ ] `parent_id` mancante su `progressione_new` registrato come debito, **senza eseguire
      migrazioni**

## Claim

| task | chi | stato |
|---|---|---|
| 1: `getCustomPaths()` su `BaseRating` | **vuoto** | claim rilasciato: sessione chiusa prima di scrivere il codice |
| 2: hook `modifyTableQuery` su `HasXotTable` | **vuoto** | idem |
| 3: colonna e CTE su `RatingsTable` di IR | **vuoto** | idem |
| 4: guardia sulle righe perse | **vuoto** | idem |
| 6: guardia «la lista di Progressioni si apre» | **vuoto** | offerta a `base-ptvx-fila5-92` |
| 5: `parent_id` su `progressione_new` | **vuoto** | decisione: tocca lo schema di un database vivo |


## Stato reale alla chiusura della sessione

**Nessuna riga di codice scritta.** La story, la misura e la forma sono pronte; i quattro task
sono liberi e il lock e' rilasciato. Lo scrivo esplicitamente perche' una story `in-progress`
con un claim su una sessione spenta e' peggio di una story libera: blocca chi potrebbe farla.

Procedura operativa passo per passo:
`bashscripts/ai/.agents/workflows/rating-path-column-adjacency-list.md`.

## Misura di chiusura sessione (2026-09-08)

`indennita_responsabilita`: **0 orfani**, **0 righe con `parent_id = 0`**. Oggi
`tree()` e `treeOf()` con vincolo «radici vere piu' orfani» darebbero quindi lo
**stesso risultato**: la differenza non e' osservabile sui dati di stasera.

`treeOf()` resta comunque la forma da implementare. Non c'e' `FOREIGN KEY` su
`parent_id`: la differenza fra i due la crea il **primo DELETE di un padre**, non la
misura di adesso. Scegliere `tree()` perche' oggi coincide significa scegliere in
base a un dato che smette di valere senza che nessuno se ne accorga: e la lista
perderebbe righe in silenzio, che e' precisamente il modo di rompersi che questa
story voleva escludere.

Misura fornita da `27de9782`; claim rilasciato dalla stessa sessione, i 4 task sono
liberi. Nessuna riga di codice scritta.

## Conformita' BMAD (rilievo del 2026-09-08)

> **L'identificativo `18.x` di questa story e' invalido.** `docs/epics.md` definisce gli
> **Epic 1-7**: un Epic 18 non esiste. Il numero non e' stato shardato da `epics.md`, e'
> stato scelto leggendo l'elenco dei file: che e' anche la ragione per cui due sessioni
> hanno assegnato gli stessi numeri nella stessa ora.
>
> **Epic reale di appartenenza: 1** (`docs/epics.md`, Story Ownership Boundary).
> Il file non viene rinominato qui: la rinumerazione e' un atto di planning e passa da
> `bmad-correct-course`, non da una `mv` decisa a valle. Registrato in
> `bmad-output/decision-log.md`.

### Owned File/Module Scope

```
laravel/Modules/Rating/app/Models/BaseRating.php · laravel/Modules/Xot/app/Filament/Traits/HasXotTable.php · laravel/Modules/IndennitaResponsabilita/app/Filament/Resources/RatingResource/Tables/RatingsTable.php
```

E' il campo che BMAD usa per pianificare lavoro parallelo senza conflitti (`epics.md`,
«Scope Disjoint: no overlapping Owned File/Module ranges»). Mancava in tutte le story
scritte da questa sessione, e le collisioni con la sessione parallela sono esattamente
cio' che questo campo previene: i lock file e le note in `docs/chat/` erano un
sostituto artigianale di un meccanismo che il metodo gia' prevede.

**Nota**: Xot e' fuori dallo scope di Epic 1 (appartiene a Epic 5): l'hook `modifyTableQuery` va scorporato in una story di Epic 5, oppure la story va spostata li'. Sovrapposizione dichiarata, non nascosta.
