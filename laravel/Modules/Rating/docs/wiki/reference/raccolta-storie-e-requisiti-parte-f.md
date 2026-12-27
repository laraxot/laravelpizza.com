---
title: "Rating · Storie e requisiti parte f"
type: reference
qmd: "Rating Storie e requisiti parte f indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte f

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Review gate: rifiutare drift sull'impl Select+Textarea 5.99](#5-142-review-gate-select-altro-impl-story-be95ee712b) · `bmad/stories/5.142-review-gate-select-altro-impl.story.md`
- [Lang: rating::fields.altro (+ placeholder scegli)](#5-143-lang-fields-altro-story-49cac511ae) · `bmad/stories/5.143-lang-fields-altro.story.md`
- [Rename selectIsAltro → selectIsOther (English identifiers)](#5-144-rename-select-is-other-story-75c564d54b) · `bmad/stories/5.144-rename-select-is-other.story.md`
- [Bozza storica: refactor host- trait (pointer)](#5-145-refactor-host-rating-to-trait-story-3de11cd9e8) · `bmad/stories/5.145-refactor-host-rating-to-trait.story.md`
- [5.146 select obbligatorio textarea req.story](#5-146-select-obbligatorio-textarea-req-story-7bcdca8ef2) · `bmad/stories/5.146-select-obbligatorio-textarea-req.story.md`
- [Select+Textarea in Section (Filament schemas) per UI/UX](#5-146-select-textarea-section-ui-story-4c0b35287a) · `bmad/stories/5.146-select-textarea-section-ui.story.md`
- [hydrateRatingsFormData/syncRatingsFormData nel trait: pass-through pivot generico](#5-147-hydrate-sync-ratings-form-data-story-a3da429b6a) · `bmad/stories/5.147-hydrate-sync-ratings-form-data.story.md`
- [Fieldset Select+Textarea sempre visibili, span 2 colonne](#5-148-fieldset-always-visible-two-columns-story-102e74d1bb) · `bmad/stories/5.148-fieldset-always-visible-two-columns.story.md`
- [Confine Compila↔trait: pezzi riutilizzabili vs dominio IR](#5-149-compila-vs-trait-reusable-boundary-story-e4bfef2520) · `bmad/stories/5.149-compila-vs-trait-reusable-boundary.story.md`
- [Messaggi validazione rating leggibili (non ratings.52.pivot.value)](#5-151-human-validation-attribute-story-8be4e9905e) · `bmad/stories/5.151-human-validation-attribute.story.md`
- [Textarea obbligatoria quando Select = altro (fix runtime)](#5-152-note-required-when-other-story-d2f6e767fe) · `bmad/stories/5.152-note-required-when-other.story.md`
- [Select del criterio deve essere required (codice commentato mai attivato)](#5-152-select-required-story-810740fe87) · `bmad/stories/5.152-select-required.story.md`
- [Select obbligatorio + note required via Get(Select component)](#5-156-select-required-note-get-component-story-72329255d7) · `bmad/stories/5.156-select-required-note-get-component.story.md`
- [Correzione PHPStan su pivot BaseRating e mock Get](#5-157-phpstan-rating-pivot-get-test-story-4156c0bfad) · `bmad/stories/5.157-phpstan-rating-pivot-get-test.story.md`
- [Puntatore: Pest gate obbligatorio (SSoT Xot/5.158)](#5-158-pest-gate-mandatory-standing-order-story-85946be891) · `bmad/stories/5.158-pest-gate-mandatory-standing-order.story.md`
- [clear/sync rating_morph solo per model_id corrente (alias+FQCN)](#5-162-clear-ratings-scoped-to-model-id-story-9ddab706e0) · `bmad/stories/5.162-clear-ratings-scoped-to-model-id.story.md`
- [Ratings table PDF: componente Blade riutilizzabile nel modulo Rating](#5-226-ratings-table-pdf-component-story-6be3c038b5) · `bmad/stories/5.226-ratings-table-pdf-component.story.md`
- [formFieldLabel + ratingXlsValuePath: NON spostare in RatingData](#5-228-form-field-label-and-rating-xls-value-path-location-34f4668664) · `bmad/stories/5.228-form-field-label-and-rating-xls-value-path-location.md`
- [ratingXlsFields -  RatingData::getXlsFields (sposta + rename)](#5-229-ratingdata-getxlsfields-move-45a1f96fc4) · `bmad/stories/5.229-ratingdata-getxlsfields-move.md`
- [getXlsFields($where): resolve IR Rating da backtrace statico](#5-230-ratingdata-resolve-caller-static-story-fbcd661255) · `bmad/stories/5.230-ratingdata-resolve-caller-static.story.md`
- [Trap post-move helper → RatingData: caller stale](#5-231-stale-callers-after-ratingdata-move-story-936f7ffd77) · `bmad/stories/5.231-stale-callers-after-ratingdata-move.story.md`
- [getXlsFields: check sul contratto RatingContract, non su BaseRating](#5-232-ratingcontract-check-getxlsfields-story-d46cbd58e9) · `bmad/stories/5.232-ratingcontract-check-getxlsfields.story.md`
- [SUPERSEDED: vedi 5.234](#5-232-ratingdata-ratingcontract-typing-and-ratingclass-requi-d99e64bc50) · `bmad/stories/5.232-ratingdata-ratingcontract-typing-and-ratingclass-required.story.md`
- [formFieldLabel(RatingContract $rating): type-hint sul contratto non su BaseRating](#5-233-formfieldlabel-ratingcontract-typehint-story-395f0b8485) · `bmad/stories/5.233-formfieldlabel-ratingcontract-typehint.story.md`
- [Rating wiki AGENTS.md: marker merge e duplicati](#5-233-rating-wiki-agents-merge-markers-story-54f52e781d) · `bmad/stories/5.233-rating-wiki-agents-merge-markers.story.md`
- [Process-fix: BMAD stories dimenticate durante refactor RatingData (didattica)](#5-234-bmad-stories-dimenticate-process-fix-story-868ee996bf) · `bmad/stories/5.234-bmad-stories-dimenticate-process-fix.story.md`
- [Rating docs: marker merge residui (index/README/wiki)](#5-234-rating-docs-merge-markers-story-6dc3d749b0) · `bmad/stories/5.234-rating-docs-merge-markers.story.md`
- [Reconcile architecture/sprint vs SSoT RatingData export](#5-237-ratingdata-export-ssot-architecture-reconcile-story-0ee1a8fbf8) · `bmad/stories/5.237-ratingdata-export-ssot-architecture-reconcile.story.md`

<a id="5-142-review-gate-select-altro-impl-story-be95ee712b"></a>

## Review gate: rifiutare drift sull'impl Select+Textarea 5.99

Fonte `bmad/stories/5.142-review-gate-select-altro-impl.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.142-review-gate-select-altro-impl
title: "Review gate: rifiutare drift sull'impl Select+Textarea 5.99"
status: done
module: Rating
priority: P0
phase: review-while-implementing
depends_on: Rating/5.99-select-altro-note-obbligatoria
updated: 2026-09-16
qmd: "review gate HasRatingsTrait OTHER_OPTION_KEY selectIsOther blank dehydrate"
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.141-has-rating-values-filter-note.story.md
  - 5.143-lang-fields-altro.story.md
  - ../architecture/rating-select-altro-implementation-spec.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.140-compila-altro-note-smoke.story.md
~~~

</details>

# Story Rating/5.142: Review gate (mentre un altro agente implementa)

## Perché

Un agente parallelo sta (o sta per) implementare `HasRatingsTrait` / 5.99. Questa story **non
implementa**: elenca **deviazioni da rifiutare in review** rispetto al canone BMAD, basate
sull’audit codice as-is del 2026-09-16 e sul drift docs già visto (`ALTRO_KEY='altro'`).

## GitHub

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue review | https://github.com/laraxot/module_rating_fila5/issues/61 |
| Impl da revieware | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Design | https://github.com/laraxot/module_rating_fila5/issues/57 |
| Discussion | https://github.com/laraxot/module_rating_fila5/discussions/59 |
| D-8 | https://github.com/laraxot/module_rating_fila5/issues/60 |
| IR host | https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36 |

## Stato as-is (audit 2026-09-16, pre-impl trait)

File: `app/Models/Traits/HasRatingsTrait.php` `buildRatingComponent` (~343–373)

- Con figli: **solo** `Select` (options = id figli): **nessuna** Textarea, **nessuna** option «altro»
- `ratingFieldName(BaseRating $rating): string`: **solo** `pivot.value` (manca 2° arg `note`)
- Nessun `OTHER_OPTION_KEY` / `selectIsOther`, nessun import `Textarea`/`Group`/`Fieldset`
- Lang: **nessuna** chiave `fields.altro` / `fields.scegli` sotto `lang/it/`

→ Qualsiasi PR che chiude #58 deve colmare questi gap **e** passare i check sotto.

## Checklist review (fail = blocca merge)

### Chiave / validazione

- [x] **PASS**: nessun `ALTRO_KEY = 'altro'`: `HasRatingsTrait::OTHER_OPTION_KEY = ''` (riga ~265)
- [x] **PASS**: nessun `blank()`/`empty()`/`filled()` sul required: `selectIsOther()` fa `$v === self::OTHER_OPTION_KEY` (confronto stretto)
- [x] **PASS**: `selectIsOther(mixed $selectValue)` chiamato come `self::selectIsOther($get($field))` nel closure `required()`
- [x] **PASS**: `->placeholder(trans('rating::fields.scegli'))` sul Select; stato iniziale `null` via placeholder, distinto dall'opzione `''`

### UI schema

- [x] **PASS**: con figli: `Group::make([$select, $note])`, nessun `->visible()` sulla note (sempre nel Group)
- [x] **PASS**: `nullable()/rules()/live()/afterStateUpdated()` solo su `$select`, il `Group` non li riceve
- [x] **PASS**: nessun `->label()` nel trait; label opzione via `trans('rating::fields.altro')` come valore in `$options`
- [x] **PASS**: senza figli resta `TextInput`; readonly resta `TextEntry` (test dedicati)

### Persistenza / host

- [ ] **NON TOCCATO**: `CompilaIndennitaResponsabilita::fillFormWithInitialData()/save()` continuano a leggere/scrivere solo `pivot.value`; issue IR **lasciata esplicitamente aperta** come blocker (provtv/module_indennitaresponsabilita_fila5#36): questo giro era scope-limitato al trait Rating
- [ ] Save host: non toccato, stesso motivo sopra

### Test

- [x] **PASS**: Pest `selectIsOther` diretto: `null` → `false`, `''` → `true`, id figlio → `false` (test su valore già risolto, non su `Get`: vedi nota metodologica sotto)
- [x] **PASS**: Pest: opzione `''` presente con label tradotta; `Group` ha 2 children (Select+Textarea)
- [x] **PASS**: PHPStan `Modules/Rating` (incluso il trait) → `[OK] No errors`; Pint/PHPMD/PHPInsights verdi

**Nota metodologica sul test "null → non required":** `Textarea::isRequired()` valuta il closure
tramite `Get`, che richiede un componente agganciato a un container Filament live
(`Component::$container must not be accessed before initialization` fuori da quel contesto) -
non testabile in isolamento senza costruire un form Livewire reale. La copertura equivalente,
corretta e più diretta, è sulla funzione pura che quel closure chiama (`selectIsOther`), che
riceve esattamente lo stesso identico valore che `$get($field)` avrebbe restituito.

### Follow-up obbligatori (non silenziare)

- [x] D-8 / #60 / story 5.141: **lasciata aperta**, filtro `HasRatingValuesFilter` non toccato in questo giro
- [x] Lang 5.143: chiavi `altro`/`scegli` aggiunte in `lang/it/fields.php`, story 5.143 chiusa separatamente

## Coordinamento

- Lock PHP: `bashscripts/lock/rating-5.99-*` sul trait: review docs può procedere in parallelo
- Commentare esito review su #58 e #61

## Fatto quando

Tutti i FAIL sopra verificati su diff reale; issue #61 aggiornata con esito (pass/fail + file).

## Esito (2026-09-16)

**PASS su tutto lo scope trait/UI/lang/test.** Persistenza host (IR fill/save) intenzionalmente
non toccata in questo giro: tracciata come blocker esplicito su #36/5.140, non silenziata.
Diff reale: `laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php`,
`laravel/Modules/Rating/lang/it/fields.php`,
`laravel/Modules/Rating/tests/Unit/HasRatingsTraitOtherOptionTest.php`.


<a id="5-143-lang-fields-altro-story-49cac511ae"></a>

## Lang: rating::fields.altro (+ placeholder scegli)

Fonte `bmad/stories/5.143-lang-fields-altro.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.143-lang-fields-altro
title: "Lang: rating::fields.altro (+ placeholder scegli)"
status: done
module: Rating
priority: P1
phase: implementation
depends_on: Rating/5.99-select-altro-note-obbligatoria
updated: 2026-09-16
qmd: "story lang fields altro scegli HasRatingsTrait no label"
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.142-review-gate-select-altro-impl.story.md
  - ../architecture/rating-select-altro-implementation-spec.md
~~~

</details>

# Story Rating/5.143: Chiavi lang «altro» / placeholder

## Perché

Canon richiede `trans('rating::fields.altro')` (e placeholder tipo `rating::fields.scegli`)
**senza** `->label()` sul componente. Audit 2026-09-16: sotto `Modules/Rating/lang/it/` **non
esiste** file/chiave `fields.altro`: l’impl trait mostrerebbe la chiave grezza o stringa vuota.

## GitHub

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue | https://github.com/laraxot/module_rating_fila5/issues/62 |
| Impl trait | https://github.com/laraxot/module_rating_fila5/issues/58 |

## To-be (docs)

Verificare convenzione Lang del modulo (file `fields.php` vs chiavi in `rating.php` / `txt.php`).
Aggiungere almeno:

```php
// esempio: allineare al path reale usato da trans('rating::fields.altro')
'altro' => 'Altro',
'scegli' => 'Scegli…', // placeholder Select; stato null
```

Lingue presenti nel modulo: stessa chiave in ciascuna.

## AC

- [x] `trans('rating::fields.altro')` non restituisce la chiave grezza: file creato `laravel/Modules/Rating/lang/it/fields.php`
- [x] Placeholder Select usa chiave tradotta (`rating::fields.scegli`, non hardcoded nel trait)
- [x] Nessun `->label('Altro')` nel trait
- [x] Issue #62 commentata con path file reale (`Modules/Rating/lang/it/fields.php`, chiavi `altro`/`scegli`): chiudibile

Modulo Rating ha solo locale `it` (nessuna cartella `en/` sotto `lang/`): nessun'altra lingua da
allineare.

## Coordinamento

Può atterrare **nello stesso PR** di #58; se l’altro agente dimentica le lang → fail review 5.142.


<a id="5-144-rename-select-is-other-story-75c564d54b"></a>

## Rename selectIsAltro → selectIsOther (English identifiers)

Fonte `bmad/stories/5.144-rename-select-is-other.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.144-rename-select-is-other
title: "Rename selectIsAltro → selectIsOther (English identifiers)"
status: done
module: Rating
priority: P0
phase: fix-while-impl-locked
updated: 2026-09-16
qmd: "story rename selectIsOther OTHER_OPTION_KEY english identifiers"
depends_on: Rating/5.99-select-altro-note-obbligatoria
related:
  - ../../../../../../docs/wiki/rules/english-only-code-identifiers.md
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.142-review-gate-select-altro-impl.story.md
  - ../architecture/rating-select-altro-implementation-spec.md
~~~

</details>

# Story Rating/5.144: English identifiers

## GitHub

| | |
|--|--|
| Repo | [`laraxot/module_rating_fila5`](https://github.com/laraxot/module_rating_fila5) |
| Issue | https://github.com/laraxot/module_rating_fila5/issues/63 (chiusa) |
| Impl | https://github.com/laraxot/module_rating_fila5/issues/58 |
| Review gate | https://github.com/laraxot/module_rating_fila5/issues/61 |

## Perché

Utente: *«selectIsAltro non si puo' vedere! potevi chiamarlo selectIsOther»*.
Regola: identificatori codice **solo inglese**; italiano solo in `lang`/UI.

## Lock (storico)

Durante l’impl peer, trait+test erano lockati (`ux-hide-note-until-altro`). Rename simboli fatto dal peer; rename file test `*OtherOption*` fatto a lock libero.

## Rename obbligatorio

| Prima | Dopo |
|-------|------|
| `ALTRO_OPTION_KEY` | `OTHER_OPTION_KEY` |
| `selectIsAltro()` | `selectIsOther()` |
| test / docblock che citano i nomi vecchi | aggiornare |
| file test `*AltroOption*` | preferibile `*OtherOption*` (kebab/Pascal inglese) |

## Nota canon UI (non confondere)

User canon: Select+Textarea **sempre** con figli; note required solo su other.
Se l’impl usa `->visible()` sulla note finché non other, è **contro** canon 5.99: segnalare in review #61, non “miglioramento” silenzioso.

## AC

- [x] Nessun simbolo `selectIsAltro` / `ALTRO_OPTION_KEY` in `app/` o `tests/`
- [x] Pest verdi sul rename (verifica sotto)
- [x] PHPStan ok (scope trait; gate proporzionato)
- [x] Spec BMAD allineate a `selectIsOther` / `OTHER_OPTION_KEY`
- [x] Test file → `HasRatingsTraitOtherOptionTest.php`
- [x] Issue #63 chiusa

## Esito

Peer ha già applicato rename nel trait durante lock `ux-hide-note-until-altro`.
Questa sessione: regola always-on, docs, GH #63, rename file test inglese.


<a id="5-145-refactor-host-rating-to-trait-story-3de11cd9e8"></a>

## Bozza storica: refactor host- trait (pointer)

Fonte `bmad/stories/5.145-refactor-host-rating-to-trait.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
qmd: "5.145 refactor host rating to trait.story"
issues: []
discussions: []
title: "Bozza storica: refactor host->trait (pointer)"
status: superseded-pointer
module: Rating
updated: 2026-09-16
~~~

</details>

# Bozza intermedia: non usare

Storico: proponeva `getRatingsFormState()`/`syncRatingsFromFormState()`/
`validateMinimumPositiveRatings()`/`getRatingsForContext()`. Il ragionamento
"generale vs particolare" era corretto; nomi e scope sono stati rivisti in implementazione.

**Canon:** [5.147-hydrate-sync-ratings-form-data.story.md](raccolta-storie-e-requisiti-parte-f.md#5-147-hydrate-sync-ratings-form-data-story-a3da429b6a)
(nomi reali: `hydrateRatingsFormData`/`syncRatingsFormData`; `getRatingsForContext` non
creato, si riusa `getRatingsWhere()` già esistente; `validateMinimumPositiveRatings` non
estratto in questo giro: resta IR-specifico).

Nota numerazione (aggiornata più volte da agenti concorrenti nello stesso giro: verificare
sempre `find docs/bmad/stories -iname "5.14*"` sul disco, non fidarsi di un numero citato a
memoria): il numero libero per questo contenuto è **5.147**, non 5.146 (occupato nel
frattempo da `5.146-select-textarea-section-ui.story.md`, argomento diverso, UI).


<a id="5-146-select-obbligatorio-textarea-req-story-7bcdca8ef2"></a>

## 5.146 select obbligatorio textarea req.story

Fonte `bmad/stories/5.146-select-obbligatorio-textarea-req.story.md`

---
title: "5.146 select obbligatorio textarea req.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.146 select obbligatorio textarea req.story"
issues: []
discussions: []
title: "5.146 select obbligatorio textarea req.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.146 select obbligatorio textarea req.story"
issues: []
discussions: []
title: "5.146 select obbligatorio textarea req.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.146 select obbligatorio textarea req.story"
issues: []
discussions: []
title: "Select obbligatorio + Textarea obbligatoria se seleziona 'altro'"
status: blocking-lock
module: Rating
priority: P1
phase: analysis
updated: 2026-09-16
qmd: "bmad story select obbligatorio requisito textarea altro"
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.140-compila-altro-note-smoke.story.md
github_issues:
  - design: https://github.com/laraxot/module_rating_fila5/issues/57
  - impl: https://github.com/laraxot/module_rating_fila5/issues/58
  - consumer IR: https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36
  ---

# Story Rating/5.146: Select obbligatorio + Textarea obbligatoria se seleziona altro

## Perché

**Utente:** *il select deve essere obbligatorio; se seleziono 'altro', la textarea deve essere obbligatoria*

Attualmente, il componente Select in `HasRatingsTrait::buildRatingComponent` ha `->nullable()` (non obbligatorio) e manca una regola di validazione che lo renda obbligatorio. La Textarea è obbligatoria solo quando il select è `''` (altro), ma l'UI consente di non selezionare nulla (stato null) che l'utente segnala come confuso.

Questa story registra la **regola** e le **azioni di estrazione** per implementare:

1. **Select:** aggiungere `->required()` (inoltre alla regola di validazione esistente) in modo che l'utente debba scegliere un'opzione: l'opzione '' (altro) è consentita.
2. **Textarea:** mantenuta come attualmente obbligatoria solo quando il select è `''` (`selectIsOther`).
3. **Leggibilità dell'errore:** assicurarsi che il campo Select abbia un `validationAttribute` leggibile (l'altro agente lavora su `validation-attribute-readable`, status: bloccato).

## Perché è un problema per gli host

- IndennitaResponsabilita (CompilaIndennitaResponsabilita) dipende dal fatto che il select abbia un valore (altrimenti il bug della nota "obbligatorio" per il select non si manifesta).
- Tutti gli host consumano `HasRatingsTrait::buildRatingComponent`: un cambiamento di comportamento in un unico posto porta un'affinità per tutti.
- La regola BMAD evita il blocco: il componente del trait decide i campi dei rating in modo indipendente.

## Scenari di successo

- Il componente Select ha `->required()` aggiunto.
- Il componente Select mantiene il placeholder (bozza) e l'opzione '' (altro).
- La Textarea è obbligatoria solo quando il select è `''` (altro): come attualmente definito in `selectIsOther()`.
- Messaggi di errore di validazione leggibili (es. "Campo richiesto" su select; "Nota obbligatoria per 'altro'" su Textarea).
- Pest include un test per il select obbligatorio (il test esistente `selectIsOther` può essere ampliato per testare la regola required).
- Vengono aggiornati i test in `HasRatingsTraitAltroOptionTest.php` (bloccati; aggiornati dopo lo sblocco).
- Vengono aggiornate le storie BMAD di IR (IndennitaResponsabilita/5.140) per riflettere i cambiamenti di comportamento.

## Passaggi necessari (story-to-story)

| Story | Accesso (lock) |
|-------|----------|
| **5.146** (questa) | elenco delle modifiche necessarie: **dipende da 5.144** (selectIsOther→selectIsOther) perché il rename è già richiesto |
| **5.144** | rename `selectIsAltro` → `selectIsOther` (in corso, bloccato da un altro agente) |
| **5.99** | conferma che il comportamento `textarea required solo su altro` è documentato; coerente con 5.146 |
| **5.140** | IR smoke aggiornato dopo l'implementazione del trait |
| **5.142** | review gate per le modifiche del trait |

## Stato di blocco (2026-09-16, ora)

- `laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php`: bloccato da un altro agente (task: `validation-attribute-readable`, bloccato per 2m 45s, quindi non scaduto)
- `laravel/Modules/Rating/tests/Unit/HasRatingsTraitOtherOptionTest.php`: bloccato dallo stesso agente

**Scelta:** documentare la modifica richiesta qui; attendere lo sblocco (o >10m) prima di apportare modifiche.

## Acceptance Criteria (per me quando posso sbloccare)

- [ ] `HasRatingsTrait::buildRatingComponent` Select con `->required()` aggiunto (senza rompere la regola esistente)
- [ ] Regola la regole di validazione del select in modo che `nullable` + `required` siano compatibili (Filament: required > nullable: required prevale). Documentare se si vuole `->rules(['required', ...])`
- [ ] `validationAttribute()` leggibile impostato sul select (l'altro agente sta lavorando su questo)
- [ ] La Textarea rimane obbligatoria solo quando il select è `''` (`selectIsOther`)
- [ ] Test Pest aggiornati in `HasRatingsTraitOtherOptionTest.php` (oblittivi, dopo lo sblocco)
- [ ] Sostituzione in `sprint-status.yaml` aggiornata per riflettere lo stato (draft


<a id="5-146-select-textarea-section-ui-story-4c0b35287a"></a>

## Select+Textarea in Section (Filament schemas) per UI/UX

Fonte `bmad/stories/5.146-select-textarea-section-ui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.146-select-textarea-section-ui
title: "Select+Textarea in Section (Filament schemas) per UI/UX"
status: done
module: Rating
priority: P1
updated: 2026-09-16
qmd: "story Fieldset to Section columns compact selectIsOther"
depends_on: Rating/5.144-rename-select-is-other
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - ../architecture/rating-select-altro-implementation-spec.md
  - https://filamentphp.com/docs/5.x/schemas/sections
~~~

</details>

# Story Rating/5.146: Section UI per Select+note

## GitHub

| | |
|--|--|
| Rating | https://github.com/laraxot/module_rating_fila5/issues/64 |
| Docs | https://filamentphp.com/docs/5.x/schemas/sections |

## Perché

Utente: migliorare UI/UX Select+Textarea con Filament 5 `Section` invece di `Fieldset`.

## Canon invariato

- Select + Textarea **sempre** visibili
- `OTHER_OPTION_KEY = ''`; note required solo se `selectIsOther`
- Trait non setta heading/label (D-1); host → `heading($label)`

## Cambio fatto

| Prima | Dopo |
|-------|------|
| `Fieldset::make()->schema([...])` | `Section::make()->columns(2)->compact()->schema([...])` |
| Host `instanceof Fieldset` → `label()` | Host `instanceof Section` → `heading()` |

## AC

- [x] Trait restituisce `Section` per rating con figli
- [x] IR `decorateRatingField` applica `heading($label)` alla Section
- [x] Pest Rating 10/10 + IR decorate 4/4
- [x] PHPStan ok
- [x] Docs BMAD README/spec/memoria aggiornate
- [x] GH #64 chiusa

## Esito

Card Filament per criterio: heading host, Select|Textarea affiancati, `compact()` per densità.


<a id="5-147-hydrate-sync-ratings-form-data-story-a3da429b6a"></a>

## hydrateRatingsFormData/syncRatingsFormData nel trait: pass-through pivot generico

Fonte `bmad/stories/5.147-hydrate-sync-ratings-form-data.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.147-hydrate-sync-ratings-form-data
title: "hydrateRatingsFormData/syncRatingsFormData nel trait: pass-through pivot generico"
status: done
module: Rating
priority: P0
phase: implementation
depends_on: Rating/5.99-select-altro-note-obbligatoria
updated: 2026-09-16
qmd: "hydrateRatingsFormData syncRatingsFormData HasRatingsTrait pivot note reusable IR fillFormWithInitialData save"
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.145-refactor-host-rating-to-trait.story.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.140-compila-altro-note-smoke.story.md
github_issue: https://github.com/laraxot/module_rating_fila5/issues/58
github_issue_ir: https://github.com/provtv/module_indennitaresponsabilita_fila5/issues/36
~~~

</details>

# Story Rating/5.147: pass-through pivot generico nel trait

## Perché

`CompilaIndennitaResponsabilita.php` (unico consumer reale di `RatingsFormCallerContract`)
duplicava, solo parzialmente e con un bug, logica che è generica a **qualunque** host che
consumi `getRatingsFormSchema()`:

- `fillFormWithInitialData()`: leggeva solo `pivot.value` dal record, mai `pivot.note` -
  la nota scritta dall'utente spariva silenziosamente al reload del form.
- `save()`: scriveva solo `value`, con `is_numeric($value) ? $value : 0`: l'opzione
  «altro» (form state `''`) o uno stato non numerico venivano castati a `0`, indistinguibile
  da un voto reale zero e capace di rompere `HasRatingValuesFilter` (D-8, story 5.141).

Questo è esattamente il blocker che la story IR/5.140 aveva già isolato e lasciato
esplicitamente aperto invece di implementarlo localmente in IR (per non duplicare la logica
del sentinel `''`/`OTHER_OPTION_KEY`, di proprietà del trait).

## Cosa si estrae (generico: vive nel trait)

```php
public function hydrateRatingsFormData(array $data): array   // fill: value+note, remap null+note->''
public function syncRatingsFormData(array $ratingsData): void // save: ''/null -> null, mai 0; note pass-through
```

Entrambi generici per costruzione: chiunque consumi `getRatingsFormSchema()` deve fare lo
stesso identico fill/save, incluso il remap `value=null && note filled -> ''` (altro già
salvato) e la normalizzazione `''`/`null` -> `null` (mai `0`) sulla colonna numerica.
Se questa logica vivesse in ogni host, ogni consumer la riscriverebbe uguale o: più
probabile: la dimenticherebbe, come è successo con `note` in IR.

`getRatingsForYear()` (IR) duplicava anche la query generica `getRatingsWhere()` già
presente nel trait (`->where('extra_attributes->anno', ...)->where('extra_attributes->type', ...)`
== `getRatingsWhere(['anno' => ..., 'type' => ...])`): il metodo host resta (nome
intention-revealing), ma delega al trait invece di ripetere la query.

## Cosa NON si estrae, e perché (resta nell'host)

- **`decorateRatingField()`**: label, formato denaro dedotto dal testo (`Str::contains($label,
  'Importo')`, difetto noto, story `IndennitaResponsabilita/18.49`), colonne: dati
  dell'host, non del dominio Rating.
- **`recalculateReadonlyFields()` / `getTot()` / `getImporto*()`**: calcolo economico
  specifico di IndennitaResponsabilita (percentuale part-time, moltiplicatori mensili/annuali).
  Promuoverlo al trait lo renderebbe vero per i sei moduli che consumano `Rating`, che non
  hanno questo dominio economico.
- **`ensureMinimumPositiveRatings()`**: **deliberatamente NON estratto in questo giro**
  (a differenza di quanto proposto nella bozza precedente 5.145, vedi sotto): usa una
  costante (`MIN_POSITIVE_RATINGS`), messaggi di notifica e regole di validazione
  interamente IR-specifiche. Generalizzarlo ora sarebbe estrazione prematura (YAGNI) senza
  un secondo consumer che ne mostri la vera forma comune: se/quando servirà, story separata.
- **`getRatingsForContext()`**: proposto nella bozza 5.145 come sostituto generico di
  `getRatingsForYear()`, ma il trait ha **già** `getRatingsWhere(array $filters)` con la
  stessa firma concettuale: creare un secondo metodo pubblico duplicato viola DRY. Si
  riusa `getRatingsWhere()` esistente.

## Relazione con la bozza 5.145

`5.145-refactor-host-rating-to-trait.story.md` (draft, stato "needs lock clearance /
planning") aveva già intuito la stessa estrazione con nomi diversi
(`getRatingsFormState()`/`syncRatingsFromFormState()`) e scope più ampio (anche
`validateMinimumPositiveRatings()`/`getRatingsForContext()`). Questa story è la versione
implementata: nomi e scope reali, non la proposta. La 5.145 resta come pointer storico
(vedi nota in testa a quel file): non cancellata, il ragionamento su "generale vs
particolare" che contiene resta valido e citato qui.

**Nota numerazione:** il numero 5.145 nel pack esistente (`docs/bmad/README.md`) è già
occupato da `5.145-select-textarea-section-ui.story.md` (argomento diverso, UI). Questa
story usa `5.146` per non collidere: la bozza `5.145-refactor-host-rating-to-trait.story.md`
resta con quel nome file (solo contenuto convertito a pointer), non rinumerata.

## Acceptance criteria

- [x] `HasRatingsTrait::hydrateRatingsFormData(array $data): array`: Pest: value+note
      mappati; remap `null`+note filled -> `''`; nessun remap se value è un numero reale
      (incluso `0`)
- [x] `HasRatingsTrait::syncRatingsFormData(array $ratingsData): void`: Pest:
      `updateExistingPivot` chiamato con value numerico invariato; `''` -> `null`; valore
      non numerico -> `null` (mai `0`); `note` passa invariata
- [x] `CompilaIndennitaResponsabilita::fillFormWithInitialData()` chiama
      `$record->hydrateRatingsFormData($data)` invece del loop manuale (solo `value`)
- [x] `CompilaIndennitaResponsabilita::save()` chiama `$record->syncRatingsFormData($ratingsData)`
      invece del loop manuale con cast a `0`
- [x] `getRatingsForYear()` delega a `getRatingsWhere(['anno' => ..., 'type' => ...])`
      invece di ripetere la query
- [x] Nessuna migration; nessun cambiamento di comportamento visibile lato utente per i
      criteri senza figli o con valore numerico già valido
- [x] PHPStan level max + Pint + PHPMD + PHPInsights verdi su entrambi i file (PHPMD:
      violazioni residue sono pre-esistenti, righe non toccate da questo refactor: vedi
      verifica sotto)
- [ ] Issue #58 e IR#36 commentate con l'esito reale (non chiuse finché non verificato) -
      in corso, vedi commento di chiusura

## Fix aggiuntivo verificato in questa sessione

`BaseRating` non dichiarava `@property-read $pivot`: PHPStan level max falliva su
`hydrateRatingsFormData()` (`property.notFound` su `$rating->pivot->value/note`, attributo
dinamico Eloquent invisibile all'analisi statica). Aggiunta annotazione
`@property-read BaseRatingMorph $pivot` su `BaseRating` (docblock-only, nessun cambio di
comportamento). Verificato anche un bug indipendente e transitorio nel layout Select/Textarea
(`->columnSpan(2)` su `Section` in un momento della sessione causava `property.notFound` su
`Section::$column` con cascata a `return.type`/`method.nonObject`): auto-risolto quando il
componente è tornato a `Fieldset` da un'altra sessione; non richiede azione ulteriore, PHPStan
è pulito sullo stato attuale.

## Verifica AC + gate: sessione quality-gates review (2026-09-16)

Verifica indipendente via subagent (task explore) contro il codice reale del trait e
dell'host, più gate sulla macchina corrente.

| AC | Esito | Evidenza |
|----|-------|----------|
| 1a hydrate mappa value+note | ✅ | `HasRatingsTrait.php:360-368` |
| 1b remap `null`+note filled → `''` | ✅ | `HasRatingsTrait.php:363-365` |
| 1c nessun remap se value numerico (0 incluso) | ✅ | `HasRatingsTrait.php:363` (condizione `=== null`) |
| 2a sync valore numerico invariato | ✅ | `HasRatingsTrait.php:398` |
| 2b `''` → `null` | ✅ | `HasRatingsTrait.php:396-397` |
| 2c non numerico → `null` mai 0 | ✅ | `HasRatingsTrait.php:398` |
| 2d `note` passa invariata | ✅ | `HasRatingsTrait.php:393,400` |
| 3 host usa hydrateRatingsFormData | ✅ | `CompilaIndennitaResponsabilita.php:131` |
| 4 host usa syncRatingsFormData | ✅ | `CompilaIndennitaResponsabilita.php:419` |
| 5 getRatingsForYear delega a getRatingsWhere | ✅ | `CompilaIndennitaResponsabilita.php:287-294` |
| 6 Pest copre entrambi i metodi | ✅ | `HasRatingsTraitFormDataTest.php:26-65` (hydrate) + `67-127` (sync) |

Gate eseguiti (host NOLWA004, DB `10.100.200.53` raggiungibile):

- **PHPStan** `phpstan analyse Modules/Rating/app/Models/Traits/HasRatingsTrait.php Modules/IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource/Pages/CompilaIndennitaResponsabilita.php` → `[OK] No errors`
- **Pest** `Modules/Rating/tests/Unit/HasRatingsTraitFormDataTest.php` → `7 passed (8 assertions)`

Conclusione: tutte le AC della story sono coperte dal codice reale; i gate dedicati ai
due file della story sono verdi. Rimanda ai gate globali di modulo (altri agenti stanno
refactorando in parallelo sullo stesso trait: eventuali errori aggregati `Modules`
possono essere WIP altrui non correlati al pass-through pivot, verificare di nuovo prima
di chiudere la issue).

## Fuori scope (segnalato, non silenziato)

- `ensureMinimumPositiveRatings()`: resta IR-specifico, vedi sopra
- D-8 / `HasRatingValuesFilter`: story 5.141, non toccata da questo refactor
- Test Livewire end-to-end (AC già in IR/5.140): questo refactor rende quel test **più
  facile da scrivere** (meno stato duplicato da mockare) ma non lo sostituisce


<a id="5-148-fieldset-always-visible-two-columns-story-102e74d1bb"></a>

## Fieldset Select+Textarea sempre visibili, span 2 colonne

Fonte `bmad/stories/5.148-fieldset-always-visible-two-columns.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.148-fieldset-always-visible-two-columns
title: "Fieldset Select+Textarea sempre visibili, span 2 colonne"
status: done
module: Rating
priority: P0
updated: 2026-09-16
qmd: "story Fieldset always visible textarea columnSpan 2"
depends_on: Rating/5.146-select-textarea-section-ui
related:
  - https://filamentphp.com/docs/5.x/schemas/layouts#fieldset-component
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.147-hydrate-sync-ratings-form-data.story.md
~~~

</details>

# Story Rating/5.148: Fieldset, sempre affiancati, 2 colonne

> Nota: **5.147** è riservata a `hydrate-sync-ratings-form-data` (peer). Questa UI = **5.148**.

## GitHub

https://github.com/laraxot/module_rating_fila5/issues/66

## Perché

Utente: textarea **sempre** affianco al select; blocco a 2 campi **occupa 2 colonne**;
ok Fieldset o Section: scelta **Fieldset**.

## Spec applicata

```php
return Fieldset::make()
    ->columnSpan(2)
    ->schema([$select, $note]); // columns(2) da setUp; nessun ->visible() sulla note
```

Host IR: `instanceof Fieldset` → `label($label)`.

## AC

- [x] Wrapper = `Fieldset`
- [x] Textarea senza `->visible(...)`
- [x] Interno columns(2) + esterno columnSpan(2)
- [x] Pest 14/14 + PHPStan OK
- [x] Canon README già allineato a Fieldset


<a id="5-149-compila-vs-trait-reusable-boundary-story-e4bfef2520"></a>

## Confine Compila↔trait: pezzi riutilizzabili vs dominio IR

Fonte `bmad/stories/5.149-compila-vs-trait-reusable-boundary.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.149-compila-vs-trait-reusable-boundary
title: "Confine Compila↔trait: pezzi riutilizzabili vs dominio IR"
status: done
module: Rating
priority: P1
updated: 2026-09-16
qmd: "audit CompilaIndennitaResponsabilita HasRatingsTrait reusable decorate formFieldLabel DecoratesRatingFormFields"
depends_on: Rating/5.147-hydrate-sync-ratings-form-data
related:
  - 5.92.get-ratings-form-schema-nel-trait.story.md
  - 5.147-hydrate-sync-ratings-form-data.story.md
  - ../../wiki/concepts/schema-form-dai-rating.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.140-compila-altro-note-smoke.story.md
~~~

</details>

# Story Rating/5.149: pezzi riutilizzabili, non tutto

## Perché

Utente: in `CompilaIndennitaResponsabilita.php` ci sono cose che **probabilmente**
dovrebbero stare in `HasRatingsTrait`: pezzi riutilizzabili, BMAD + second brain.

Non significa spostare tutto: significa **separare generale e particolare** (canon 5.92 / 5.147).

## Mappa attuale (post-5.147)

| Pezzo in Compila | Dove vive | Motivo |
|------------------|-----------|--------|
| `hydrateRatingsFormData` / `syncRatingsFormData` | **trait** ✅ | Ogni host fill/save stesso pivot value+note |
| `getRatingsFormSchema` / `buildRatingComponent` / Fieldset | **trait** ✅ | Schema da righe `ratings` |
| `getRatingsWhere` / `ratingFormFields` / `ratingFieldName` | **trait** ✅ | Query e naming |
| `getRatingsForYear()` thin wrapper | host OK | Nome dominio IR; delega già al trait |
| `decorateRatingField`: label Fieldset/Field | **→ estraibile** | Stesso pattern per ogni host Filament |
| `decorateRatingField`: TextEntry + money su «Importo» | **host** | Difetto noto IR (`18.49`); non piattaforma |
| `recalculate*` / `getTot` / `getImporto*` | **host** | Economia IR (part-time, ×10, ×12) |
| `ensureMinimumPositiveRatings` | **host** | Soglia + copy IR; YAGNI senza 2° consumer |
| `infolist` matr/cognome/nome | **host** | Dominio scheda IR |
| `dal`/`al`/`note` form + save only | **host** | Colonne modello IR |
| Gate `compila`, back Action | **host** | Auth/UX pagina |

## Estrazione di questo giro (KISS)

1. **`HasRatingsTrait::formFieldLabel(BaseRating): string`**
   Convenzione form: `strip_tags(txt ?? title)`. Diversa da `BaseRating::getLabel()` (albero/`title` only).

2. **`Modules\Rating\Filament\Concerns\DecoratesRatingFormFields`**
   Trait per **page** Filament (non modello): applica label a `Fieldset` e `Field` (columns 2, helperText '').
   Non tocca TextEntry/money: resta override host.

3. Compila: `decorateRatingField` = ramo money IR + `applyDefaultRatingFieldDecoration(...)`.

## Cosa NON si estrae (ribadito)

- Calcoli economici, soglia minima criteri, infolist anagrafica, Gate.
- `Str::studly($title)` → dispatch metodi: promuoverlo a trait ripete l’anti-pattern 5.91/5.92.

## AC

- [x] `formFieldLabel` nel trait + Pest
- [x] Concern `DecoratesRatingFormFields` + uso in Compila
- [x] Test IR decorate ancora verdi
- [x] Docs: questa story + README BMAD + memoria confine
- [x] PHPStan ok
- [x] GH #67 chiusa

## Esito

Non tutto Compila va nel trait. Estratti: stringa label form + concern Filament per
Fieldset/Field. Restano in IR: money, tot/importi, min ratings, infolist, Gate.


<a id="5-151-human-validation-attribute-story-8be4e9905e"></a>

## Messaggi validazione rating leggibili (non ratings.52.pivot.value)

Fonte `bmad/stories/5.151-human-validation-attribute.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.151-human-validation-attribute
title: "Messaggi validazione rating leggibili (non ratings.52.pivot.value)"
status: done
module: Rating
priority: P0
updated: 2026-09-16
qmd: "story validationAttribute formFieldLabel human readable required message"
depends_on: Rating/5.149-compila-vs-trait-reusable-boundary
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - https://filamentphp.com/docs/5.x/forms/validation
~~~

</details>

# Story Rating/5.151: validation attribute umano

## GitHub

https://github.com/laraxot/module_rating_fila5/issues/68

## Perché

Select vuoto → path tecnico nel messaggio. Causa: `hiddenLabel()` senza `validationAttribute()`.

## Spec applicata

- Select/TextInput: `validationAttribute(formFieldLabel($rating))`
- Textarea note: `trans('rating::fields.note_for', ['label' => …])` → «Nota (Ruolo)»
- `getRatingsValidationAttributes` → `formFieldLabel` su BaseRating
- D-1: nessun `->label()` UI

## AC

- [x] validationAttribute umano
- [x] Lang `note_for`
- [x] Pest
- [x] PHPStan
- [x] Docs/sprint


<a id="5-152-note-required-when-other-story-d2f6e767fe"></a>

## Textarea obbligatoria quando Select = altro (fix runtime)

Fonte `bmad/stories/5.152-note-required-when-other.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.152-note-required-when-other
title: "Textarea obbligatoria quando Select = altro (fix runtime)"
status: done
module: Rating
priority: P0
updated: 2026-09-16
qmd: "story note required selectIsOther OTHER_OPTION_KEY other Rule in not numeric"
depends_on: Rating/5.151-human-validation-attribute
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.151-human-validation-attribute.story.md
~~~

</details>

# Story Rating/5.152: note required on «altro» (bug reale)

## Perché

Utente: seleziono «altro» ma la Textarea **non** è obbligatoria: richiesto da tempo;
i test esistenti verificavano solo `instanceof Closure`, non il comportamento.

## Root cause (verificata)

1. Select con figli applicava ancora `->rules(RuleEnum)` tipo `numeric|min:0|max:5`.
   Valore sentinella `other` **non è numeric** → validazione Select falliva prima
   che la note potesse risultare obbligatoria.
2. Path `Get`: vedi supersede in **Rating/5.156**: `isAbsolute: true` era la
   diagnosi intermedia **sbagliata** (toglieva il prefisso `data.` del form).
   Canon corretto: `$get($select)` passando il **Component** Select.
3. Test note: solo «c’è una Closure su required», mai valutazione con Get stub.

## Fix

- Select con figli: `Rule::in(array_keys stringati)` (+ `required`), **niente** numeric enum.
- Note: `$get($select)` (Component): **non** `$get($field, isAbsolute: true)`
  (bug regressivo documentato in 5.156).
- `OTHER_OPTION_KEY = 'other'` invariato (non `''`).

## AC

- [x] Select options keys ⊆ validation `in:...` (Pest Validator su `'other'`/`'10'`/`'999'`)
- [x] Pest: note required Closure returns true when Get→`other`, false otherwise
- [x] Pest: chiave altro !== `''`
- [x] PHPStan OK su `HasRatingsTrait.php`
- [x] Canon Get: `$get($select)`: supersede di qualsiasi consiglio `isAbsolute: true`
  (allineato a 5.156)

## Esito

Implementato in `HasRatingsTrait::buildRatingComponent` + `HasRatingsTraitOtherOptionTest`.
Canon path Get: story **Rating/5.156-select-required-note-get-component**.
Lock `rating-note-required-when-other`.

## STOP agenti

**Non** ripristinare `$get(..., isAbsolute: true)` leggendo solo questa story:
è obsoleto. Seguire 5.156 / codice attuale.


<a id="5-152-select-required-story-810740fe87"></a>

## Select del criterio deve essere required (codice commentato mai attivato)

Fonte `bmad/stories/5.152-select-required.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.152-select-required
title: "Select del criterio deve essere required (codice commentato mai attivato)"
status: ready-for-dev
module: Rating
priority: P0
phase: implementation
depends_on: Rating/5.99-select-altro-note-obbligatoria
updated: 2026-09-16
qmd: "select required nullable HasRatingsTrait buildRatingComponent commented code"
related:
  - 5.99-select-altro-note-obbligatoria.story.md
  - 5.148-fieldset-always-visible-two-columns.story.md
github_issue: https://github.com/laraxot/module_rating_fila5/issues/69
github_issue_impl: https://github.com/laraxot/module_rating_fila5/issues/58
~~~

</details>

# Story Rating/5.152: Select required

## Perché

Istruzione diretta dell'utente 2026-09-16: "il select deve essere obbligatorio, se
selezioni altro deve essere obbligatoria la textarea". La seconda metà è già
implementata e corretta (`Textarea::required(fn (Get $get) => self::selectIsOther($get($field)))`).
La prima metà no: in `HasRatingsTrait::buildRatingComponent()` il `Select` ha
`->nullable()` e un `//->required()` commentato, mai attivato: un requisito noto ma
dimenticato, non un'omissione di design.

Coerente con `CompilaIndennitaResponsabilita::ensureMinimumPositiveRatings()`, che già
impone un minimo di criteri valorizzati: un criterio con figli che resta senza risposta
non dovrebbe essere permesso silenziosamente a livello di singolo campo.

## Cosa cambiare

```php
$select = Select::make($field)
    ->options($options)
    ->hiddenLabel()
    ->validationAttribute($validationAttribute)
    ->placeholder(trans('rating::fields.scegli'))
    ->live()
    ->required()               // attivare, era commentato
    // ->nullable()             // rimuovere: in tensione con required()
    ->rules((string) ($rating->rule->value ?? ''))
    ->afterStateUpdated($afterStateUpdated);
```

**Tensione `nullable()` vs `required()`**: `nullable()` aggiunge tipicamente la regola
`nullable` (permette vuoto), `required()` aggiunge `required` (vieta vuoto): insieme
danno un set di regole Laravel contraddittorio (`nullable|required`), dove `nullable`
di norma fa saltare le regole successive se il campo è vuoto, rendendo `required` di
fatto inefficace. Rimuovere `nullable()` quando si attiva `required()`, non tenerli
entrambi "per sicurezza".

**Nota**: verificare se `->placeholder()` resta compatibile con `->required()`: un
Select required con placeholder ma senza valore iniziale deve comunque bloccare il
submit finché non si sceglie un'opzione reale (figlio o «altro»), il placeholder è solo
testo guida, non un'opzione selezionabile.

## Acceptance criteria

- [ ] `Select::required()` attivo, `nullable()` rimosso
- [ ] Pest: verificare lo stato "required" del componente costruito (stesso approccio
      già usato in questa storia per `selectIsOther`/`getPlaceholder`: leggere la
      property interna via Reflection se `isRequired()` richiede container Filament
      live, come già documentato per la Textarea in 5.99)
- [ ] Nessuna regressione: Textarea resta required solo su «altro», sempre visibile
- [ ] `ensureMinimumPositiveRatings()` (IR) invariato: non duplica questa regola, resta
      dominio suo (soglia minima aggregata, non per-campo)
- [ ] PHPStan + Pint + PHPMD + PHPInsights verdi

## Fuori scope

- Cambiare `ensureMinimumPositiveRatings()`: resta IR-specifico
- Il comportamento «altro»/note: già corretto, non toccare

## Nota di processo

Codice commentato con un requisito noto ma mai attivato (`//->required()`) è un pattern
da tenere d'occhio: la regola era già scritta a metà, solo disattivata: non è stata
dimenticata dal design, è stata dimenticata l'attivazione. Vale la pena, quando si trova
un `//->qualcosa()` isolato senza spiegazione nel diff della stessa sessione, chiedersi
se sia un requisito a metà prima di ignorarlo come "codice morto".


<a id="5-156-select-required-note-get-component-story-72329255d7"></a>

## Select obbligatorio + note required via Get(Select component)

Fonte `bmad/stories/5.156-select-required-note-get-component.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.156-select-required-note-get-component
title: "Select obbligatorio + note required via Get(Select component)"
status: done
module: Rating
priority: P0
updated: 2026-09-16
qmd: "story Select required note altro Get component statePath data isAbsolute"
depends_on: Rating/5.152-note-required-when-other
related:
  - 5.152-note-required-when-other.story.md
  - 5.152-select-required.story.md
  - ../architecture/rating-select-altro-note.md
~~~

</details>

# Story Rating/5.156: Select required + note on «altro» (Get path fix)

## Perché

Utente: *il select deve essere obbligatorio, se selezioni altro deve essere obbligatoria
la textarea*.

Il Select aveva già `->required()` e `Rule::in` (5.152), ma la note **non** scattava a
runtime su Compila (`statePath('data')`).

## Root cause

`->required(fn (Get $get) => selectIsOther($get($field, isAbsolute: true)))` risolva il
path come `ratings.{id}.pivot.value` **senza** il prefisso `data.` del form → Get non
trova il Select → `null` → `selectIsOther` false → Textarea mai obbligatoria.

## Fix

```php
$select = Select::make($field)->required()->rules([Rule::in(...)])->live()...;
$note = Textarea::make(...)->required(
    static fn (Get $get): bool => self::selectIsOther($get($select)) // Component!
);
Fieldset::make()->markAsRequired()->columnSpan(2)->schema([$select, $note]);
```

`$get($select)` usa lo statePath reale del componente (incl. `data.`).

## AC

- [x] Select `->required()` + `Rule::in` (no RuleEnum numeric)
- [x] Note required solo se Get(Select) === `'other'`
- [x] Pest valuta Closure con Get stub sul Component Select
- [x] PHPStan OK
- [x] Memoria + architecture aggiornate


<a id="5-157-phpstan-rating-pivot-get-test-story-4156c0bfad"></a>

## Correzione PHPStan su pivot BaseRating e mock Get

Fonte `bmad/stories/5.157-phpstan-rating-pivot-get-test.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.157-phpstan-rating-pivot-get-test
title: "Correzione PHPStan su pivot BaseRating e mock Get"
status: done
module: Rating
priority: P0
phase: implementation
updated: 2026-09-16
qmd: "Rating PHPStan BaseRating pivot Filament Get Mockery test"
related:
  - 5.147-hydrate-sync-ratings-form-data.story.md
github_issue: DA CREARE: cd laravel/Modules/Rating && gh issue create --title "PHPStan: pivot BaseRating e mock Get"
~~~

</details>

# Story Rating/5.157: PHPStan pivot e test Get

## Obiettivo

Portare `phpstan analyse Modules/Rating` a zero errori correggendo i tipi reali,
senza baseline, ignore, modifica della configurazione o alterazione del comportamento.

## Acceptance criteria

- [x] `BaseRating` dichiara il pivot Eloquent concreto usato da `hydrateRatingsFormData()`.
- [x] Il test del requisito della Textarea restituisce un `Get` reale tipizzato.
- [x] PHPStan del modulo è verde.
- [ ] Il test Pest pertinente è verde, se l'ambiente lo consente: DB `10.100.200.53:3306`
      irraggiungibile, skip ambientale (vedi sotto), non un fallimento del fix.
- [x] L'esito verificato e le eventuali limitazioni sono riportati qui.

## Evidenza iniziale

Run: `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Rating --error-format=raw --no-progress`

Errori iniziali: 4 su `HasRatingsTrait.php:362-363` (`pivot` non dichiarato e accesso
su `mixed`) e 1 su `HasRatingsTraitOtherOptionTest.php:243` (mock `Get` restituito come
solo `MockInterface`).

## Coordinamento

Scope esclusivo: `BaseRating.php`, `HasRatingsTraitOtherOptionTest.php` e questa story.
`docs/sprint-status.yaml` è lockato da altro agente e non viene modificato.

## Esito finale: 16 settembre 2026 (sessione `phpstan-fleet-fix-2026-09-16`)

Ripresa da un'altra sessione dello stesso claim di campagna (`Rating/phpstan-fleet-fix-2026-09-16`):
le due modifiche sotto erano già presenti nel working tree (non committate) e sono state
verificate, non riscritte.

- `app/Models/BaseRating.php`: `@property-read BaseRatingMorph $pivot` sul docblock di
  classe. Verificato contro `ratings(): MorphToMany<BaseRating, TModel, MorphPivot, 'pivot'>`
  in `HasRatingsTrait.php`: Larastan non deduce `->pivot` come proprietà statica del modello
  dalla relazione, quindi va dichiarato esplicitamente con il tipo pivot reale
  (`BaseRatingMorph`, che ha `value`/`note`): narrowing tipizzato, non `mixed`.
- `tests/Unit/HasRatingsTraitOtherOptionTest.php:236-248`: lo stub `Get` è una classe
  anonima `extends Get` con `__invoke()` a firma identica al parent
  (`string|Component $path = '', bool $isAbsolute = false`), verificata contro il chiamante
  reale `HasRatingsTrait.php:517` (`->required(static fn (Get $get) => ...($get($select)))`,
  che passa un `Component`). Comportamento equivalente al mock Mockery originale
  (`$path === $select`), ma con tipo di ritorno reale invece di `MockInterface`.

`cd laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress --memory-limit=-1`
→ **`[OK] No errors`**. PHPMD e PHP Insights girati senza errori nuovi (dettaglio in
`Modules/Rating/docs/coverage.md`). Pest: skip ambientale, DB `10.100.200.53:3306`
irraggiungibile (`nc -z` fallito, run con timeout 120s senza output).


<a id="5-158-pest-gate-mandatory-standing-order-story-85946be891"></a>

## Puntatore: Pest gate obbligatorio (SSoT Xot/5.158)

Fonte `bmad/stories/5.158-pest-gate-mandatory-standing-order.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
qmd: "5.158 pest gate mandatory standing order.story"
issues: []
discussions: []
id: Rating/5.158-pest-gate-mandatory-standing-order
title: "Puntatore: Pest gate obbligatorio (SSoT Xot/5.158)"
status: pointer
module: Rating
updated: 2026-09-16
related:
  - ../../../../Xot/docs/bmad/stories/5.158-pest-gate-mandatory-standing-order.story.md
~~~

</details>

# Rating/5.158: puntatore

SSoT: [`Xot/5.158-pest-gate-mandatory-standing-order`](../../../../Xot/docs/bmad/stories/5.158-pest-gate-mandatory-standing-order.story.md).

Verifica locale: `HasRatingsTraitOtherOptionTest` (select required + note su `other`).


<a id="5-162-clear-ratings-scoped-to-model-id-story-9ddab706e0"></a>

## clear/sync rating_morph solo per model_id corrente (alias+FQCN)

Fonte `bmad/stories/5.162-clear-ratings-scoped-to-model-id.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
id: Rating/5.162-clear-ratings-scoped-to-model-id
title: "clear/sync rating_morph solo per model_id corrente (alias+FQCN)"
status: done
module: Rating
priority: P0
updated: 2026-09-16
qmd: "clearRatingsFormData ratingMorphs model_id scope syncRatingsFormData no global wipe"
related:
  - 5.147-hydrate-sync-ratings-form-data.story.md
  - ../../IndennitaResponsabilita/docs/bmad/stories/5.148-compila-ui-ux-spaziatura-svuota.story.md
  - ../../stories/18.35.rating-morph-type-doppia-forma.story.md
~~~

</details>

# Story Rating/5.162: Svuota/sync scoped a un solo record

## Perché

Utente 2026-09-16: «hai ucciso tutti i record !! dovevi solo azzerare quelli
riferiti a quel record !!»

`rating_morph` ha due forme di `model_type` (alias `indennita_responsabilita` e
FQCN). `updateExistingPivot` via `ratings()` vede **solo** l'alias. Effetti:

1. i dati reali spesso stanno sul FQCN e restano orfani / inconsistenti
2. al reload, `syncRatingsWhere` + `js(reload)` creava pivot alias **vuoti**
3. rischio percepito di wipe globale se lo scope non e' esplicito su `model_id`

## Fix (aggiornato)

1. `HasRatingsTrait::clearEvaluation()`: `ratingMorphs()->update([value=>null, note=>null])`
   sul **solo** `model_id` corrente (alias+FQCN). Niente `delete()`, niente attach.
2. `clearRatingsFormData()`: alias BC che delega a `clearEvaluation()`
3. Page Compila: header Svuota → chiama `$record->clearEvaluation()` + hydrate UI
4. Blade: Svuota solo header; Indietro|Salva in barra; `<br/><br/>` prima/dopo blocco basso

## AC

- [x] Clear/sync toccano solo `model_id` del record corrente
- [x] Entrambi i `model_type` legacy aggiornati insieme
- [x] Clear non crea nuove pivot
- [x] Pest: `HasRatingsTraitFormDataTest` + `CompilaActionsSvuotaTest`

## Verifica

```text
./vendor/bin/pest Modules/Rating/tests/Unit/HasRatingsTraitFormDataTest.php \
  Modules/IndennitaResponsabilita/tests/Unit/CompilaActionsSvuotaTest.php
→ 12 passed
```


<a id="5-226-ratings-table-pdf-component-story-6be3c038b5"></a>

## Ratings table PDF: componente Blade riutilizzabile nel modulo Rating

Fonte `bmad/stories/5.226-ratings-table-pdf-component.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Ratings table PDF: componente Blade riutilizzabile nel modulo Rating"
type: story
module: Rating
status: ready-for-dev
story_id: "5.226"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "ratings table pdf blade component reusable Rating module getTxtHtml getValueHtml getNoteHtml"
related:
  - ../../../Ptv/resources/views/scheda/index/pdf.blade.php
  - ../../../IndennitaResponsabilita/resources/views/scheda/index/pdf.blade.php
  - ../../../IndennitaResponsabilita/resources/views/indennita_responsabilita/show/pdf.blade.php
  - ../../../IndennitaResponsabilita/resources/views/indennita_responsabilita/index/pdf.blade.php
  - ../../../IndennitaResponsabilita/resources/views/scheda/show/pdf.blade.php
  - ../../../IndennitaResponsabilita/resources/views/scheda/index/pdf.blade.php
  - ../../../IndennitaResponsabilita/resources/views/actions/make-pdf.blade.php
  - ../../../IndennitaResponsabilita/resources/views/actions/make-pdf-by-record.blade.php
  - ../../../app/Models/Traits/HasRatingsTrait.php
  - ../../../app/Models/BaseRating.php
  - ../../../Ptv/resources/views/scheda/index/pdf.blade.php
~~~

</details>

# 5.226: Ratings table PDF: estrarre in componente Blade riutilizzabile nel modulo Rating

## Sintomo

Lo stesso blocco HTML della tabella ratings è duplicato in **8 file PDF**
(spread tra Ptv e IndennitaResponsabilita):

| File | Note |
|------|------|
| `Ptv/resources/views/scheda/index/pdf.blade.php` | ha `getNoteHtml()` inline |
| `IndennitaResponsabilita/resources/views/scheda/index/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/scheda/show/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/indennita_responsabilita/index/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/indennita_responsabilita/show/pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/actions/make-pdf.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/actions/make-pdf-by-record.blade.php` | colonna note a parte |
| `IndennitaResponsabilita/resources/views/indennita-responsabilita/show/pdf.blade.php` | colonna note a parte |

## Root cause

Nessun componente condiviso; ogni modulo ripete la stessa struttura HTML.
Viola il principio DRY e rende difficile mantenere coerenza (es. colonna
note con `rowspan` su `$loop->last` vs inline per riga).

## Fix

1. Crea componente Blade `rating-pdf-row` nel modulo Rating
   (`laravel/Modules/Rating/resources/views/components/rating-pdf-row.blade.php`)
2. Componente accetta: `$rating`, opzionale `$showNote` (default true),
   opzionale `$noteRowspan` (default false)
3. Sostituisce tutti i 8 blocchi duplicati con `<x-rating::pdf-row .../>`
4. Quando `$noteRowspan=true`, accumula note come nell'originale
   (`$loop->last` + `rowspan`)
5. Test Pest che verifica il rendering del componente

## AC

- [x] Componente `rating-table.blade.php` esiste (già presente): PRIMA di modificare i file PDF
- [x] Fix `HaDirittoFilter` import mancante in `BaseSchedasTable.php` (errore Intero Server Error su `/indennitaresponsabilita/admin/scheda-dips`)
- [ ] Test Pest verde: rendering componente con rating foglia e con rating padre
- [ ] PHPStan scope Rating OK
- [ ] Sprint-status.yaml aggiornato

## Note tecniche

Il componente delega a:
- `$rating->getTxtHtml()` → txt (oppure child txt se rating ha figli)
- `$rating->getValueHtml()` → valore numerico (oppure txt child se rating ha figli)
- `$rating->getNoteHtml()` → note dal pivot

Per la colonna note con rowspan, il componente supporta modalità accumulo
(`$noteRowspan=true`) che concatena le note solo all'ultima riga.


<a id="5-228-form-field-label-and-rating-xls-value-path-location-34f4668664"></a>

## formFieldLabel + ratingXlsValuePath: NON spostare in RatingData

Fonte `bmad/stories/5.228-form-field-label-and-rating-xls-value-path-location.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "formFieldLabel + ratingXlsValuePath: NON spostare in RatingData"
type: story
module: Rating
status: superseded
superseded_by: "5.232"
story_id: "5.228"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "formFieldLabel ratingXlsValuePath RatingData Action DRY SRP XLS export reusable"
related:
  - ../architecture/form-field-label-and-xls-path-home.md
  - ./rating-data-export-methods.story.md
  - ./18.60-rating-xls-fields-catalog.story.md
  - ./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md
~~~

</details>

> **SUPERSEDED 2026-09-23 da [5.232](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md).**
> Il verdetto "resta trait" sotto è stato ribaltato da correzione esplicita
> dell'utente: mai chiamare `TraitName::staticMethod()` (vedi
> `docs/wiki/rules/no-trait-static-calls-use-data-class.md`), a prescindere dal
> dominio del metodo. `formFieldLabel`/`ratingXlsValuePath` sono ora su `RatingData`
> con type hint `RatingContract`. Contenuto sotto mantenuto come storico.

# 5.228: dove metterli? Verdetto (storico, vedi nota sopra)

## Decisione

| Metodo | Sede | % |
|--------|------|---|
| `formFieldLabel` | resta trait (futuro: accessor BaseRating ~70%) | **55–70%** |
| `ratingXlsValuePath` | **resta trait** | **75%** |
| Catalogo XLS | `RatingData::getXlsFields` = facade → trait `ratingXlsFields` | **API utente OK** |

Spostare i 2 helper in RatingData: **rifiutato (~20%)**: vedi
[architecture/form-field-label-and-xls-path-home.md](raccolta-storie-e-requisiti.md#form-field-label-and-xls-path-home-ea7a1565b7).

## AC

- [x] Documentazione debate + scoring
- [x] RatingData senza leak host IR; senza `getXlsExportFields` duplicato
- [x] Resource IR: `...RatingData::getXlsFields($where, Rating::class)`
- [x] formFieldLabel / ratingXlsValuePath restano sul trait
- [ ] (futuro) story accessor `form_field_label` su BaseRating

## Nota su 5.228 draft precedente

Opzione C `RatingExport` helper resta valida come alleggerimento trait, ma
**non** è richiesta ora: facade Data + trait SSoT basta (KISS).


<a id="5-229-ratingdata-getxlsfields-move-45a1f96fc4"></a>

## ratingXlsFields -  RatingData::getXlsFields (sposta + rename)

Fonte `bmad/stories/5.229-ratingdata-getxlsfields-move.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "ratingXlsFields -> RatingData::getXlsFields (sposta + rename)"
type: story
module: Rating
status: done
story_id: "5.229"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "ratingXlsFields rename getXlsFields RatingData move SSoT trait god-object export"
related:
  - ../../../app/Datas/RatingData.php
  - ../../../app/Models/Traits/HasRatingsTrait.php
  - ../../../IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource.php
  - ../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md
  - ./18.60-rating-xls-fields-catalog.story.md
  - ./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md
~~~

</details>

# 5.229: `HasRatingsTrait::ratingXlsFields` → `RatingData::getXlsFields`

## Perché (architettura)

1. `RatingData` è il data layer del dominio rating: `getXlsFields`
   (contratto del sistema Xot exporter) ci appartiene.
2. `HasRatingsTrait` è un god-object (~700 righe): relazioni, mutatori,
   form, export. `ratingXlsFields` non è relazionale → non è sua casa.
3. Il wrapper attuale `RatingData::getXlsFields → HasRatingsTrait::ratingXlsFields`
   è un'indirezione inutile ( doppia SSoT).
4. `getXlsFields` è il nome canonico del contratto export (XotBaseExporter).
   Toglierlo dal trait evita il collision warning con il contratto Resource.
5. Firma con `$ratingClass` esplicito = onesta (il default `Rating::getClassName()`
   lancia `RuntimeException` in contesto statico: documentato come trappola).

## Analisi contro-verifica (metti tutto in discussione)

| Claim | Verifica |
|-------|----------|
| "RatingData è il posto giusto" | **Forte**: è già il data layer del rating, ha `updateColumns`, `fromArray`. L'aggiunta è coerente. |
| "Il trait è solo relazioni" | **Falso oggi**: contiene anche `ratingFormFields`, `formFieldLabel`, `ratingXlsValuePath`, `ratingObjectives`, `syncRatingsWhere`. |
| "Spostare risolve il god-object" | **Parziale**: un metodo su ~700 righe, ma il pattern è la cura giusta. |
| "User API `RatingData::getXlsFields`" | **Valida**: firma statica, `$ratingClass` esplicito, testabile senza istanza. |
| "getClassName risolve da static" | **Falso**: documentato come trappola: `ratingClass` required. |
| "RatingData ha già 2 concetti" | **Vero**, ma questo è il terzo: è un debito esistente, non da peggiorare a 4. |
| "formFieldLabel/ratingXlsValuePath restano nel trait" | **Ribaltato in [5.232](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md)**: l'argomento "layout host" non regge: nessuno dei due usa `$this`, sono funzioni pure di `$rating`; e chiamarli via `HasRatingsTrait::metodo()` è la violazione che 5.232 vieta a prescindere dal dominio. |

## Fix

1. `RatingData::getXlsFields(array $where, string $ratingClass): array`: corpo pieno
   (query + reject + load + map), nessun delega.
2. `HasRatingsTrait::ratingXlsFields`: rimosso (o wrapper thin che chiama `RatingData::getXlsFields` se serve compatibilità).
3. `IndennitaResponsabilitaResource::getXlsFields`: già usa `RatingData::getXlsFields($where, Rating::class)`.
4. Aggiornare docs: `rating-xls-fields-reusable.md` (§6 stato swarm), `form-field-label-and-xls-path-home.md` (verdetto), `5.179`, `18.60`, `5.228`.

## AC

- [x] `RatingData::getXlsFields` ha il corpo pieno, nessun delega
- [x] `HasRatingsTrait::ratingXlsFields` rimosso (o wrapper thin)
- [x] `IndennitaResponsabilitaResource` usa `RatingData::getXlsFields($where, Rating::class)` con spread
- [x] `php -l` OK
- [x] PHPStan Modules/Rating + Modules/IndennitaResponsabilita → 0 errori
- [x] Pest: `HasRatingsTraitCriteriaToXlsFieldsTest` + `IndennitaResponsabilitaResourceGetXlsFieldsTest` + `ResourceLegacySchemaTest`
- [x] BMAD docs aggiornati

## Re-verify swarm 2026-09-24

API statiche confermate su `RatingData` (incl. `criteriaToXlsFields` + path helpers);
PHPStan Rating 0 errori. Dettaglio: `rating-statics-to-ratingdata-consolidation.story.md`.


<a id="5-230-ratingdata-resolve-caller-static-story-fbcd661255"></a>

## getXlsFields($where): resolve IR Rating da backtrace statico

Fonte `bmad/stories/5.230-ratingdata-resolve-caller-static.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "getXlsFields($where): resolve IR Rating da backtrace statico"
type: story
module: Rating
status: superseded
story_id: "5.230"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "5.230 resolveRatingClassFromCaller RatingData getXlsFields without Rating class"
related:
  - ../architecture/ratingdata-getxlsfields-caller-resolve.md
  - ./rating-xls-fields-ratingclass-required.story.md
~~~

</details>

# 5.230: firma a un argomento come nel prompt 04.md

## AC

- [x] `RatingData::resolveRatingClassFromCaller()` (frame statici Filament\Resources)
- [x] `getXlsFields(array $where, ?string $ratingClass = null)`
- [x] IR Resource: `...RatingData::getXlsFields($where)` senza secondo arg
- [x] Pest resolve + regressione getXlsFields
- [x] PHPStan scope OK

## Nota

Story `rating-xls-fields-ratingclass-required` resta valida come *warning* sul
vecchio `getClassName()`; la resolve dedicata abilita la firma utente.

## Superseded (2026-09-23)

Contraddiceva direttamente `rating-xls-fields-ratingclass-required.story.md`
(done, stesso giorno): quella story chiude il default nullable come "trappola"
(firma mente, esplode da contesto statico), questa lo reintroduce via
`debug_backtrace`. Fragile anche nella call chain reale: l'export Filament
asincrono (`XotBaseExporter::resolveColumns()`) ricostruisce lo stack dopo la
deserializzazione del job: non porta il frame originale del Resource.
Vedi [`5.232`](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md)
per la decisione finale: `$ratingClass` required, `resolveRatingClassFromCaller()`
rimosso.


<a id="5-231-stale-callers-after-ratingdata-move-story-936f7ffd77"></a>

## Trap post-move helper → RatingData: caller stale

Fonte `bmad/stories/5.231-stale-callers-after-ratingdata-move.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Trap post-move helper → RatingData: caller stale"
type: story
module: Rating
status: done
story_id: "5.231"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "ratingFieldName formFieldLabel Compila stale caller HasRatingsTrait RatingData trap"
related:
  - ../architecture/rating-entity-helpers-home-in-ratingdata.md
  - ../architecture/ratingdata-getxlsfields-caller-resolve.md
  - ./5.230-ratingdata-resolve-caller-static.story.md
  - ./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md
  - ../../../../../../bashscripts/ai/wiki/memories/ratingdata-move-requires-caller-sweep.md
~~~

</details>

# 5.231: Bug: caller lasciati sul trait dopo mossa a RatingData

## Perché (standing order)

«migliorare il migliorabile» + «bug/trappole → BMAD». Swarm ha spostato
`formFieldLabel` / `ratingFieldName` / path in `RatingData` senza sweep completo
dei caller.

## Trappole osservate (Pest)

| # | Sintomo | Causa | Fix |
|---|---------|-------|-----|
| 1 | `Call to undefined method IndennitaResponsabilita::ratingFieldName()` | Compila `getTot`: `$record::ratingFieldName($valueField)`: static sul **model host** | `RatingData::ratingFieldName($valueField)` |
| 2 | Test `HasRatingsTrait::formFieldLabel` → undefined | Metodo rimosso dal trait | `RatingDataFormFieldLabelTest` → `RatingData::formFieldLabel` |
| 3 | Docs BMAD contraddittorie (trait vs Data come SSoT helper) | Story parallele non consolidate | Canon `rating-entity-helpers-home-in-ratingdata.md` |

## AC

- [x] Compila `getTot` usa `RatingData::ratingFieldName`
- [x] Test formFieldLabel punta a RatingData
- [x] `rg 'HasRatingsTrait::(formFieldLabel|ratingFieldName|ratingValuePath|ratingXlsValuePath)' --glob '*.php'` → vuoto (solo docs storici)
- [x] Pest scope: **16 passed (39 assertions)**, exit 0
- [x] PHPStan Compila + RatingData: **[OK] No errors**, exit 0
- [x] Memoria: `bashscripts/ai/wiki/memories/ratingdata-move-requires-caller-sweep.md`

## Gate osservato

```
PEST:0: 16 passed (39 assertions)
PHPSTAN:0: No errors (CompilaIndennitaResponsabilita.php + RatingData.php)
```


<a id="5-232-ratingcontract-check-getxlsfields-story-d46cbd58e9"></a>

## getXlsFields: check sul contratto RatingContract, non su BaseRating

Fonte `bmad/stories/5.232-ratingcontract-check-getxlsfields.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "getXlsFields: check sul contratto RatingContract, non su BaseRating"
type: story
module: Rating
status: superseded
superseded_by: "5.234"
story_id: "5.232"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "RatingContract implementsInterface check getXlsFields RatingData baseRating subclassOf"
related:
  - ../../../app/Datas/RatingData.php
  - ../../../app/Models/Contracts/RatingContract.php
  - ../../../app/Models/BaseRating.php
  - ./5.230-ratingdata-resolve-caller-static.story.md
  - ../../../../IndennitaResponsabilita/docs/bmad/stories/5.179-rating-xls-fields-reusable-component.story.md
  - ./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md
~~~

</details>

# 5.232: `getXlsFields`: verifica via `RatingContract`, non via `BaseRating` (storico, vedi nota)

> **SUPERSEDED 2026-09-23 da [5.234](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md).**
> Stesso numero story (`5.232`) assegnato in parallelo da due sessioni sullo
> stesso ordine utente: collisione di processo, non di contenuto: il punto
> `Assert::implementsInterface(RatingContract)` qui descritto e' corretto e resta
> live in `RatingData.php`. 5.234 lo assorbe insieme al revert di `$ratingClass`
> a required (5.230 superato) ed e' ora il canone completo. Il Gate sotto cita
> `RatingDataCallerResolveTest` come verde: quel file e' stato rimosso da 5.234
> (testava `resolveRatingClassFromCaller()`, funzione anch'essa rimossa).

## Perche' (ordine PO diretto)

> "non farei questi controlli `Assert::subclassOf($ratingClass, BaseRating::class);`
> fare il controllo che utilizza RatingContract che dovrebbe proprio servire a questi scopi"

## Fatto

- In `RatingData::getXlsFields()` il controllo e':
  ```php
  Assert::implementsInterface($ratingClass, RatingContract::class);
  ```
  (era `Assert::subclassOf($ratingClass, BaseRating::class);`)

## Perche' il contratto e non la classe base (capire in profondita')

1. **Rating data un oggetto concreto per modulo**: `IndennitaResponsabilita\Rating`,
   `Ptv\Rating`, ... 6 moduli, ognuno con `connection` propria. `BaseRating` e' la
   base del solo modulo Rating; una futura classe concreta di un altro modulo puo'
   NON estenderla ma IMPLEMENTARE `RatingContract`.
2. **`RatingContract` e' la semantica di dominio**: dichiara
   `getLabel(): string`, `@property` `id/parent_id/title/txt/slug/...`, ed estende
   `HasRecursiveRelationshipsContract`. Chi consuma un criterio programma contro
   il contratto, non contro la concreta.
3. **`subclassOf(BaseRating)` accoppia alla concreta** e di fatto dice "solo i
   rating del modulo Rating", tradendo lo scopo cross-module del catalogo export.
4. L'asserzione resta cosi' debole ma precisa: "ha le capacita' di contratto di
   un criterio valutativo", senza buttarli su dettagli di implementazione.

## Gate

- [x] `Assert::implementsInterface` in `RatingData::getXlsFields`
- [x] `RatingDataCallerResolveTest` verde
- [x] PHPStan scope Rating+IR pulito


<a id="5-232-ratingdata-ratingcontract-typing-and-ratingclass-requi-d99e64bc50"></a>

## SUPERSEDED: vedi 5.234

Fonte `bmad/stories/5.232-ratingdata-ratingcontract-typing-and-ratingclass-required.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "SUPERSEDED: vedi 5.234"
type: story
module: Rating
status: superseded
story_id: "5.232-draft"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "superseded duplicate draft ratingdata ratingclass required revert"
related:
  - ./5.234-ratingdata-ratingclass-required-revert-backtrace.story.md
~~~

</details>

# 5.232 (bozza): SUPERSEDED da 5.234

Bozza iniziale di questa stessa analisi, scritta con lo stesso story_id `5.232`
di due story già esistenti sul disco (`5.232-ratingcontract-check-getxlsfields.story.md`,
`5.233-formfieldlabel-ratingcontract-typehint.story.md`): collisione di numero
per edit concorrenti. Marcata `done` prematuramente (prima di scrivere il
codice), poi corretta. Contenuto pieno, root-cause del processo e AC onesti
sono in [`5.234-ratingdata-ratingclass-required-revert-backtrace.story.md`](../../bmad/stories/5.234-ratingdata-ratingclass-required-revert-backtrace.story.md).
File mantenuto (non cancellato) per lo storico dei link già scritti da altre
story/rule; nessun contenuto tecnico nuovo qui.


<a id="5-233-formfieldlabel-ratingcontract-typehint-story-395f0b8485"></a>

## formFieldLabel(RatingContract $rating): type-hint sul contratto non su BaseRating

Fonte `bmad/stories/5.233-formfieldlabel-ratingcontract-typehint.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "formFieldLabel(RatingContract $rating): type-hint sul contratto non su BaseRating"
type: story
module: Rating
status: done
story_id: "5.233"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "formFieldLabel RatingContract type-hint BaseRating contract interface label"
related:
  - ../../../app/Datas/RatingData.php
  - ../../../app/Models/Contracts/RatingContract.php
  - ../../../app/Models/BaseRating.php
  - ../architecture/rating-entity-helpers-home-in-ratingdata.md
  - ./5.232-ratingcontract-check-getxlsfields.story.md
~~~

</details>

# 5.233: `formFieldLabel(RatingContract $rating)`: type-hint sul contratto

## Perche' (ordine PO diretto)

> "piuttosto di `public static function formFieldLabel(BaseRating $rating)`
> avrei fatto `public static function formFieldLabel(RatingContract $rating)`"

## Fatto

- `RatingData::formFieldLabel` ora riceve `RatingContract $rating`:
  ```php
  public static function formFieldLabel(RatingContract $rating): string
  {
      return strip_tags((string) ($rating->txt ?? $rating->title));
  }
  ```
- Usato da `DecoratesRatingFormFields`, da
  `RatingData::criteriaToXlsFields` e da `HasRatingsTrait` interna
  (`self::` host → `RatingData::`).

## Perche' il contratto e non la classe base

1. La firma dice **cosa serve** (un criterio valutativo tipizzato) non **cosa e'**
   (la concreta `BaseRating` dei soli rating del modulo Rating).
2. Consumo cross-module: `IndennitaResponsabilita\Rating`, `Ptv\Rating` ecc.
   implementano `RatingContract` anche senza estendere `BaseRating`.
3. Accordo con la 5.232: **sia il check sia il type-hint** puntano al contratto -
   coerenza totale tra i due punti in cui il rating entra in `RatingData`.
4. `BaseRating` resta solo dove e' davvero la concreta (query, `relation`),
   mai dove il rating e' gia' un valore di dominio in input.

## Gate

- [x] Firma `formFieldLabel(RatingContract $rating)`
- [x] `RatingDataFormFieldLabelTest` verde (preferisce txt, toglie HTML, fallback title)
- [x] PHPStan scope pulito


<a id="5-233-rating-wiki-agents-merge-markers-story-54f52e781d"></a>

## Rating wiki AGENTS.md: marker merge e duplicati

Fonte `bmad/stories/5.233-rating-wiki-agents-merge-markers.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Rating wiki AGENTS.md: marker merge e duplicati"
type: story
module: Rating
status: done
story_id: "5.233-rating-wiki-agents-merge-markers"
epic: quality
created: 2026-09-23
updated: 2026-09-23
qmd: "rating wiki AGENTS merge conflict markers duplicate agents INDEX"
related:
  - ../../wiki/AGENTS.md
  - ../../wiki/rules/index.md
  - ./git-status-fleet-merge-markers-rating.story.md
  - ./5.233-formfieldlabel-ratingcontract-typehint.story.md
~~~

</details>

# 5.233: Rating `docs/wiki/AGENTS.md` (merge markers)

> **Nota numerazione:** esiste anche `5.233-formfieldlabel-ratingcontract-typehint.story.md`
> (codice PHP). Questa story è solo wiki/bootstrap agenti.

## Perché

Marker `<<<<<<< HEAD` / `=======` / `>>>>>>> laraxot/dev` e copie intere duplicate
rompono il bootstrap LLM wiki e violano DRY (collisione `agents.md` / `AGENTS.md`).

## Acceptance criteria

- [x] Zero marker di conflitto in `docs/wiki/AGENTS.md`
- [x] Un solo corpo canonico (niente triplicazioni del template Karpathy)
- [x] Frontmatter YAML valido
- [x] Link a [Module Rules Index](raccolta-conoscenza.md#index-fb08723a83)
- [x] Link project wiki agent: solo `AGENTS.md` (convenzione root uppercase), non doppio `agents.md`
- [x] `rules/INDEX.md` rimosso se duplicato di `rules/index.md`

## Scelte

| Tenuto | Rimosso |
|--------|---------|
| Frontmatter + corpo wiki agent (Role, Workflows, Checklist) | Tutti i marker merge e blocchi «Contenuto assorbito» |
| Link `../../docs/wiki/AGENTS.md` | Link duplicato `../../docs/wiki/agents.md` in Related |
| `rules/index.md` con regole trait/RatingContract | `rules/INDEX.md` (stale, senza le due regole nuove) |
| `agents.md` → puntatore one-liner verso `AGENTS.md` | Corpo completo duplicato in `agents.md` |

## Gate

```bash
rg '<<<<<<|======|>>>>>>' laravel/Modules/Rating/docs/wiki/AGENTS.md
# (output vuoto: exit 0, nessuna riga)
```

Pest: N/A (solo docs).

## Sprint

`Rating/5.233-rating-wiki-agents-merge-markers`: done


<a id="5-234-bmad-stories-dimenticate-process-fix-story-868ee996bf"></a>

## Process-fix: BMAD stories dimenticate durante refactor RatingData (didattica)

Fonte `bmad/stories/5.234-bmad-stories-dimenticate-process-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Process-fix: BMAD stories dimenticate durante refactor RatingData (didattica)"
type: story
module: Rating
status: done
story_id: "5.234"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "bmad stories dimenticate processo correzione orchestrazione swarm subagent lesson learned"
related:
  - ./5.229-ratingdata-getxlsfields-move.md
  - ./5.230-ratingdata-resolve-caller-static.story.md
  - ./5.231-stale-callers-after-ratingdata-move.story.md
  - ./5.232-ratingcontract-check-getxlsfields.story.md
  - ./5.233-formfieldlabel-ratingcontract-typehint.story.md
  - ./5.239-orchestrator-forgot-bmad-stories-root-cause.story.md
  - ./rating-statics-to-ratingdata-consolidation.story.md
  - ../../../../../../bashscripts/ai/wiki/memories/orchestrator-must-own-bmad-story.md
~~~

</details>

# 5.234: Perche' sono mancate le BMAD stories durante il refactor? (introsp.)

> **Follow-up 2026-09-23:** root cause orchestratore *verify-only* approfondita in
> [`5.239`](raccolta-storie-e-requisiti-parte-g.md#5-239-orchestrator-forgot-bmad-stories-root-cause-story-98a7f74b2e) + gap story
> `5.235`–`5.238` create nello stesso turno.
## Il sintomo (repo)

Durante il refactor `HasRatingsTrait` → `RatingData` la **sessione orchestratore
(main agent) faceva verifica/esplorazione senza produrre story BMAD proprie**,
delegando "tutto" all'agente swarm `devin`. Risultato osservato dal PO:

> «crea tutte le bmad stories mancanti, e devi capire anche perche' ti sei
> dimenticato di fare le bmad stories e correggere questo tuo errore»

Le stories effettive (5.229-5.233 + consolidation + move + sweep) le ha scritte
**l'agente worker**, non chi orchestava. Chi orchestava leggeva, verificava,
lockava, ma **non apriva mai una story per il proprio lavoro** (la story di
verifica/gate).

## Perche' e' successo (root cause)

1. **Confusione di ownership della story**: in swarm si assume che "chi fa i
   commit scrive la story". Ma l'orchestratore ha comunque `dev` NON WIP sulla
   MIA checklist: deve aprire la story PRIMA di ogni lavoro e chiuderla con
   l'esito. Il lavoro di orchestrazione/verifica e' lavoro.
2. **Verifica ≠ delega**: l'orchestratore ha fatto più volte `git status`, lock,
   letture, pest, phpstan: tutte attivita' BMAD-trackable, mai tracciate.
3. **Assenza di story-track per lo step corrente**: quando `qmd`/lock dicono che
   esiste gia' una story del worker (5.229/5.230), l'orchestratore assume
   "story già fatta" e smette di aggiornarla col proprio esito: violando
   "CONFRONTO CON GLI ALTRI AGENTI = BMAD stories".

## Correzione (rule on-demand, da integrare in AGENTS.md)

1. **Prima di ogni comando/sessione**: aprire o identificare la BMAD story
   corrente (epic, AC, task). Se manca → crearla. (memory: `bmad-story-then-dev-story-mandatory.md`)
2. **Ogni step di verifica** (git status, lock, pest, phpstan) aggiorna la story
   con l'esito reale: non e' solo il worker a farlo.
3. **Alla chiusura**: status done/review con esito reale + `docs/sprint-status.yaml`.
4. In swarm, l'orchestratore NON delega mai il "fare BMAD": apre la story,
   definisce AC, e il worker la implementa. Se il worker la apre da solo, va bene,
   ma l'orchestratore la aggiorna con il proprio contributo.

## Esito verifica richiesta PO (stories mancanti ora coperte)

| Ordine PO | Story |
|-----------|-------|
| helper statics in `RatingData` (non trait) | `rating-statics-to-ratingdata-consolidation` + `rating-xls-fields-move-to-ratingdata` |
| resolve caller statico senza FQCN | `5.230` |
| trap caller stale | `5.231` |
| check `RatingContract` in `getXlsFields` | `5.232` (nuova) |
| type-hint `formFieldLabel(RatingContract)` | `5.233` (nuova) |
| process-fix oblio stories | `5.234` (questa) |

## Gate

- [x] Tutte le stories 5.229-5.234 + consolidation presenti e coerenti
- [x] Memory `ratingdata-move-requires-caller-sweep.md` + `bmad-story-then-dev-story-mandatory.md` aggiornate
- [x] Sprint-status 5.229-5.234 done


<a id="5-234-rating-docs-merge-markers-story-6dc3d749b0"></a>

## Rating docs: marker merge residui (index/README/wiki)

Fonte `bmad/stories/5.234-rating-docs-merge-markers.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Rating docs: marker merge residui (index/README/wiki)"
type: story
module: Rating
status: done
story_id: "5.234"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
completed: 2026-09-23
qmd: "merge markers Rating docs AGENTS index README bmad improve migliorabile"
related:
  - ./readme-conflict-markers.story.md
  - ./git-status-fleet-merge-markers-rating.story.md
  - ../../wiki/AGENTS.md
  - ../../../../../../bashscripts/ai/wiki/memories/improve-migliorabile-bugs-always-bmad.md
~~~

</details>

# 5.234: Marker `<<<<<<<` residui in docs Rating

## Perché

Standing order «migliorare il migliorabile + bug/trappole → BMAD».
Scan post-5.231: codice export/form CLEAN; docs Rating ancora con conflict markers.

## Scope

File con marker (verificato `rg '<<<<<<'`):

- `docs/wiki/AGENTS.md`: già ripulito in sessione (zero marker)
- `docs/index.md`
- `docs/README.md`
- `docs/bmad/README.md`
- eventuali altri sotto `Modules/Rating/docs` (non `historical/`)

Fuori scope: Xot/UI historical e liste intentionali di conflitti.

## AC

- [x] `rg -n '^<<<<<<<|^=======|^>>>>>>>' laravel/Modules/Rating/docs --glob '*.md'` → **zero** (2026-09-23); citazioni testuali solo in story (`5.234`, `readme-conflict-markers`, `git-status-fleet`, `18.39`, `quality-gates`)
- [x] `docs/index.md`, `docs/README.md`, `docs/bmad/README.md`, `docs/wiki/AGENTS.md`: nessun marker reale (già puliti; 5.233 per AGENTS)
- [x] sprint-status riga `Rating/5.234-rating-docs-merge-markers`: done
- [x] `docs/INDEX.md` vs `docs/index.md`: **non** duplicati (hub BMAD 2026-09 vs indice stats 2026-07); nessuna rimozione

## Esito verifica

```text
rg -n '^<<<<<<<|^=======|^>>>>>>>' laravel/Modules/Rating/docs --glob '*.md'
# (exit 0, output vuoto)
```

`HasRatingsTrait` PHPDoc `hydrateRatingsFormData`: già allineato (`RatingData::ratingFieldName()` SSoT path form); nessuna modifica PHP.

## File toccati in questo passaggio

- Nessun `.md` riscritto (marker assenti al claim)
- Story 5.234 chiusa; sprint-status aggiornato


<a id="5-237-ratingdata-export-ssot-architecture-reconcile-story-0ee1a8fbf8"></a>

## Reconcile architecture/sprint vs SSoT RatingData export

Fonte `bmad/stories/5.237-ratingdata-export-ssot-architecture-reconcile.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
issues: []
discussions: []
title: "Reconcile architecture/sprint vs SSoT RatingData export"
type: story
module: Rating
status: done
story_id: "5.237"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "reconcile architecture sprint criteriaToXlsFields RatingData SSoT stale docs"
related:
  - ../architecture/rating-entity-helpers-home-in-ratingdata.md
  - ../architecture/form-field-label-and-xls-path-home.md
  - ../architecture/rating-xls-fields-reusable.md
  - ./rating-xls-fields-move-to-ratingdata.story.md
  - ./18.60-rating-xls-fields-catalog.story.md
  - ../../../IndennitaResponsabilita/docs/bmad/stories/5.235-ir-prompt-04-traceability-index.story.md
~~~

</details>

# 5.237: Docs/sprint obsoleti vs codice RatingData

## Bug documentale (trappola)

Dopo la mossa, sprint e story `done` ancora dicevano:

- «`criteriaToXlsFields` resta nel trait»
- «formFieldLabel / path restano nel trait» (5.228 sprint)
- «`ratingXlsFields` su HasRatingsTrait» (18.60 sprint)

**Codice vero:** tutto in `RatingData` (`getXlsFields`, `criteriaToXlsFields`,
helpers). Trait = solo host (relazioni / form schema / hydrate).

## Fix

1. Canon unico: `architecture/rating-entity-helpers-home-in-ratingdata.md`
2. `form-field-label-and-xls-path-home.md` = superseded (già amendato)
3. Sprint-status: note correttive su 1702/1706/1708 (vedi riga 5.237)
4. Story `rating-xls-fields-move` / `18.60`: leggere con caveat «pre-consolidation»

## AC

- [x] Canon helpers home pubblicato
- [x] Sprint riga 5.237 + correzioni note obsolete
- [x] Nessun PHP change richiesto
