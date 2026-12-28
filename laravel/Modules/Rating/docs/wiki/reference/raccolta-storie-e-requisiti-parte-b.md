---
title: "Rating · Storie e requisiti parte b"
type: reference
qmd: "Rating Storie e requisiti parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Storie e requisiti parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Contracts Naming & Placement](#contracts-naming-eed61dfe66) · `bmad/contracts-naming.md`
- [Copilot Redundancy Audit](#copilot-redundancy-audit-770b8f7e16) · `bmad/copilot-redundancy-audit.md`
- [core functionality](#core-functionality-38c70de7e4) · `bmad/core-functionality.md`
- [Cosa migliorare: modulo Rating](#cosa-migliorare-b8d38d8ef1) · `bmad/cosa-migliorare.md`
- [Coverage del modulo Rating](#coverage-7277d07fef) · `bmad/coverage.md`
- [Criteri a scelta: opzioni in JSON, figli del criterio, o altro](#criteri-a-scelta-multipla-b94c7f61c1) · `bmad/criteri-a-scelta-multipla.md`
- [Cyclomatic Complexity Report - Module: Rating](#cyclomatic-complexity-report-ca149cd83f) · `bmad/cyclomatic-complexity-report.md`
- [data models](#data-models-2077bd1589) · `bmad/data-models.md`
- [Decision Log - Modulo Rating](#decision-log-844831935a) · `bmad/decision-log.md`
- [Dove vive un contratto: app/Models/Contracts/ o app/Contracts/](#dove-vive-un-contratto-127553d13c) · `bmad/dove-vive-un-contratto.md`
- [🐄 DRY & KISS Analysis - Rating](#dry-kiss-analysis-f95337355c) · `bmad/dry-kiss-analysis.md`
- [Analisi Metodi Duplicati - Modulo Rating](#duplicate-methods-analysis-57a0548f3e) · `bmad/duplicate-methods-analysis.md`
- [Report: Metodi con nome duplicato nei moduli e nei temi](#duplicate-methods-report-09c1979933) · `bmad/duplicate-methods-report.md`
- [Metodi duplicati: Rating](#duplicate-methods-e78334aeef) · `bmad/duplicate-methods.md`
- [Metodi duplicati: Rating](#duplicate-methods-fb0cfcb253) · `bmad/duplicate_methods.md`

<a id="contracts-naming-eed61dfe66"></a>

## Contracts Naming & Placement

Fonte `bmad/contracts-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contracts Naming & Placement"
type: concept
created: 2026-07-12
updated: 2026-07-12
tags: [contract, naming, architecture, laraxot, rating]
related:
  - ../../../../../docs/wiki/rules/module-contracts-naming-placement.md
qmd: "contracts naming & placement in rating rating"
status: superseded
superseded_by: ../contracts-naming.md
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


<a id="copilot-redundancy-audit-770b8f7e16"></a>

## Copilot Redundancy Audit

Fonte `bmad/copilot-redundancy-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Copilot Redundancy Audit"
type: guide
tags: [copilot, redundancy, audit, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "copilot redundancy audit"
related:
  - "./core-functionality.md"
status: superseded
superseded_by: ../copilot-redundancy-audit.md
~~~

</details>

Copilot Redundancy Audit: 2026-05-25

Sintesi
- Documentazione di rating e componenti correlati presente in più posizioni.

Raccomandazioni
- Consolidare pattern di rating e API in un documento riutilizzabile e linkarlo nei moduli che ne fanno uso.

Autore: Copilot CLI


<a id="core-functionality-38c70de7e4"></a>

## core functionality

Fonte `bmad/core-functionality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: core-functionality
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
title: "core functionality"
type: note
status: stub
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "core functionality rating"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="cosa-migliorare-b8d38d8ef1"></a>

## Cosa migliorare: modulo Rating

Fonte `bmad/cosa-migliorare.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cosa migliorare: modulo Rating"
type: report
module: Rating
updated: 2026-09-01
qmd: "cosa migliorare rating phpstan phpmd phpinsights coverage debito priorita"
tags: [docs, rating, bmad]
status: superseded
superseded_by: ../wiki/cosa-migliorare.md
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


<a id="coverage-7277d07fef"></a>

## Coverage del modulo Rating

Fonte `bmad/coverage.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Coverage del modulo Rating"
type: report
module: Rating
updated: 2026-09-22
qmd: "coverage rating pest misura reale test saltati database"
tags: [docs, rating, bmad]
status: superseded
superseded_by: ../wiki/coverage.md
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


<a id="criteri-a-scelta-multipla-b94c7f61c1"></a>

## Criteri a scelta: opzioni in JSON, figli del criterio, o altro

Fonte `bmad/criteri-a-scelta-multipla.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Criteri a scelta: opzioni in JSON, figli del criterio, o altro"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "criteri a scelta: opzioni in json, figli del criterio, o altro rating"
status: superseded
superseded_by: ../criteri-a-scelta-multipla.md
~~~

</details>

# Criteri a scelta: opzioni in JSON, figli del criterio, o altro

## Risposta breve

Fra le due strade proposte, i **figli** reggono meglio delle **opzioni in JSON**, ma nessuna
delle due va decisa per prima: prima il criterio deve dichiarare **di che tipo e'**, perche'
oggi lo si deduce confrontando il titolo con una lista di stringhe italiane dentro
un'Action. Senza quel dato, un criterio a scelta entra nel totale senza che nessuno lo abbia
deciso.

## Le sei strade a colpo d'occhio

| | dove stanno le opzioni | l'opzione e' | sopravvive a un rename | costo | quando e' la scelta giusta |
|---|---|---|---|---|---|
| **A** | `extra_attributes.options` (JSON) | un valore | no | nullo | poche voci, nessuno che debba puntarle |
| **B1** | figli del criterio, voto sul figlio | un'entita' | si | basso, tutto gia' in casa | le voci le configura un amministratore |
| **B2** | figli, `value` = id del figlio | un'entita' | si | nullo | **mai** (falsifica le somme) |
| **C** | tabella `rating_options` | un'entita' | si | alto | opzione e criterio sono concetti davvero diversi |
| **D** | enum PHP | una costante | si | nullo | le voci le fissa un contratto, non l'utente |
| **E** | `rule = in:2,4,6` | un vincolo | non applicabile | nullo | complemento, non soluzione (mancano i nomi) |
| **F** | (non e' un'alternativa: e' la premessa) | | | basso | **sempre**, prima delle altre |

Analisi, non implementazione. Nessuna riga di codice scritta, nessuna migrazione proposta
per l'esecuzione. Serve a scegliere, e a rendere visibile cosa si sta scegliendo.

## La domanda

Fra le valutazioni serve anche un criterio a scelta (un `Select`). Due strade sul tavolo:

1. aggiungere al criterio un campo dati di tipo JSON con dentro i valori del select;
2. usare padre e figlio: `parent_id` c'e' gia', i figli diventano le opzioni.

Sotto ci sono anche altre strade, e una osservazione che viene prima di tutte e tre.

## Cosa c'e' oggi, misurato

Installazione `indennita_responsabilita`, letta il giorno dell'analisi.

| fatto | valore |
|---|---|
| criteri in `ratings` | 38 (37 radici piu' un figlio di prova, id 54) |
| struttura | **4 gruppi identici da 9 criteri**, ripetuti |
| cosa distingue i gruppi | `extra_attributes`, es. `{"anno": 2026, "type": "polizia"}` e `{"type":"dip","anno":"2026"}` |
| dei 9, quanti sono giudizi | **5** (Autonomia, Responsabilita', Responsabilita' di spesa, Realizzazione piani e programmi, Supporto decisioni del Dirigente), `rule = numeric\|min:0\|max:5` |
| gli altri 4 | `tot` (`min:0\|max:25\|not_in:1,2,3`) e tre importi, tutti senza `rule` |
| il criterio nuovo | id 52, «ruolo», `{"type":"dip","anno":"2026"}`, **nessuna rule**: e' il caso che apre questa analisi |
| dove finisce il voto | `rating_morph.value`, **`int(11)`** qui e in `progressione_new`, **`decimal(10,3)`** in `ptv_lara`: una riga per criterio e per record valutato |
| ordini di grandezza in `value` | 0..5 per i giudizi, 0..25 per `tot`, 0..250 e 0..3000 per gli importi |
| righe pivot per criterio | fino a 193, di cui 83 con `value` NULL (preparate e mai compilate) |

Due cose si leggono gia' qui, e contano per la scelta.

**Il raggruppamento esiste gia', ed e' fatto per copia.** I 9 criteri non sono condivisi fra
anni e tipologie: sono **duplicati** e distinti da `extra_attributes`. Qualunque cosa si
decida sulle opzioni, seguira' la stessa sorte: le opzioni di «ruolo 2026 dip» non saranno le
stesse di «ruolo 2027 dip», perche' il criterio stesso e' un altro record.

**`value` e' una colonna sola per cose diverse.** Ci convivono un punteggio da 0 a 5, un
totale da 0 a 25 e un importo in euro fino a 3000. `RatingsColumn` fa
`sum('ratingMorphs','value')`: quel totale somma punti ed euro insieme. Non e' il tema di
questa analisi, ma e' il precedente esatto di cio' che succede se in `value` si mette anche
l'identificativo di un'opzione.

## Il fatto che cambia la domanda

Il tipo di un criterio oggi e' scritto **nel titolo**, in italiano, e viene riconosciuto
confrontando stringhe:

```php
// Modules/IndennitaResponsabilita/app/Actions/PrepareCompilaDataAction.php:68
$readonlyTitles = ['tot', 'importo mensile calcolato', 'importo mensile attribuito', 'importo annuale attribuito'];
```

Tutto cio' che non e' in quella lista viene sommato in `tot`, e da `tot` discendono per
moltiplicazione i tre importi. Quindi:

- un criterio nuovo entra **automaticamente** nel totale, qualunque cosa sia;
- se «ruolo» diventa un select e il suo valore e' un numero, quel numero finisce in `tot`;
- rinominare «tot» in «Totale» spegne il calcolo, in silenzio;
- non esiste modo di dire «questo criterio ha un valore, ma non si somma», **benche' il dato
  ci sia**: `is_readonly` e' `true` su tutti e sedici i campi calcolati e `false` sui giudizi,
  e nessuna riga di codice la interroga.

La domanda «JSON o figli» riguarda **dove stanno le opzioni**. La lacuna vera e' un'altra e
sta prima: **il criterio non dichiara che tipo di campo e'**. Numero, scelta, importo
calcolato, testo. Finche' quel dato non esiste, ogni soluzione sulle opzioni va appoggiata su
un titolo confrontato per stringa.

## Le strade

### A. Opzioni in JSON sul criterio

Le opzioni dentro `extra_attributes`, che e' gia' li' e gia' usato:

```json
{"anno": 2026, "type": "dip", "options": {"2": "Responsabile di servizio", "4": "Alta professionalita'"}}
```

**A favore.** Zero migrazioni e zero tabelle: `extra_attributes` esiste, e' castato
`SchemalessAttributes`, ha gia' lo scope `withExtraAttributes()`. Le opzioni restano quello
che sono, configurazione di quel criterio, e seguono il criterio nella duplicazione per anno
e tipologia senza fare nulla. Il pivot non cambia: una riga, `value` numerico, la somma e i
filtri continuano a funzionare come oggi. In Filament e' un `Select` con `->options(...)`
preso dal record.

**Contro.** L'opzione non e' referenziabile: nessuno puo' puntarla, contarla, disattivarla
senza cancellarla. Non ha ordine, colore, icona, traduzione, se non inventando altra
struttura dentro il JSON. Nessuna validazione a livello di database: `value = 7` su un
criterio con opzioni 2 e 4 e' accettato senza un fiato. Cercare «tutti i valutati come Alta
professionalita'» diventa una query sul JSON piu' una sul pivot. E se l'etichetta cambia,
cambia **anche per le valutazioni gia' fatte**, perche' il pivot conserva solo il numero.

### B. Le opzioni sono figli del criterio

`parent_id` c'e', `HasRecursiveRelationships` c'e', il RelationManager dei figli pure.

**A favore.** Ogni opzione diventa un'entita' con quello che un criterio ha gia': `title`,
`order_column` per l'ordine, `color` e `icon` per la resa, `is_disabled` per ritirarla senza
cancellare la storia, `extra_attributes` per il peso, i media, le traduzioni. La scelta
diventa **referenziale**: si sa esattamente quale opzione e' stata scelta, e resta vera anche
se domani la si rinomina. La UI di gestione e' gia' scritta. E il vincolo del punto
precedente si risolve da se': i figli di un criterio duplicato per anno e tipologia sono
gia' i figli di quel criterio.

**Contro.** `children()` diventa ambiguo. Un figlio e' un sotto-criterio (che si valuta e si
somma) o un'opzione (che si sceglie e non si somma)? Oggi nulla lo distingue, e ogni
consumatore dovrebbe saperlo per conto suo. Serve un discriminante esplicito sul padre (il
tipo di campo) o sui figli. In piu' le opzioni finiscono in `ratings` insieme ai criteri:
ogni conteggio, ogni lista, ogni filtro che oggi dice «i criteri» dovra' dire quali.

Due sotto-varianti, e non sono equivalenti.

**B1, la riga pivot sta sul figlio scelto.** `rating_id` punta all'opzione. E' la forma
referenziale piena: la scelta e' un fatto verificabile con una join. Ma il criterio padre
non ha piu' una riga propria, e i conteggi «quanti criteri compilati» cambiano significato.

**B2, la riga pivot sta sul padre e `value` contiene l'id del figlio.** Da scartare, e vale
la pena dire perche': `value` e' la colonna che `RatingsColumn` somma e su cui
`HasRatingValuesFilter` decide se un record e' valutato. Metterci un identificativo significa
che l'id 54 vale come 54 punti. Non si rompe niente subito, il che e' esattamente il modo in
cui questi difetti sopravvivono.

### C. Una tabella dedicata alle opzioni

`rating_options`: `rating_id`, `label`, `value`, `order_column`, `is_disabled`.

Sul nome serve attenzione: negli stessi database esiste gia' `criteri_options`, che **non
c'entra** (vedi la sezione sulle tabelle vicine, in fondo). Una tabella nuova va chiamata in
modo che non la si confonda: `rating_options` va bene, `criteri_*` no.

**A favore.** Separazione netta fra «criterio» e «opzione», chiave esterna vera, nessuna
ambiguita' su `children()`, e la liberta' di dare all'opzione i campi che servono a
un'opzione e nient'altro (per esempio un punteggio associato, distinto dall'etichetta).

**Contro.** Una tabella, un modello, una Resource e una migrazione per ognuna delle
installazioni, per ottenere il 90 per cento di quello che `ratings` sa gia' fare. E i figli
esistono gia'. Ha senso solo se si decide che opzione e criterio sono concetti davvero
diversi, e che quella differenza vale il costo.

### D. Le opzioni come enum PHP

Come `RuleEnum`, che gia' vive nel modulo. Il criterio dichiara quale enum usa, Filament
riceve la classe (`->options(MioEnum::class)`, che e' anche la regola del progetto) e ne trae
etichetta, colore e icona.

**A favore.** Tipizzato, verificabile staticamente, traduzioni via `HasLabel`, zero righe in
tabella, nessuna ambiguita'.

**Contro.** Le opzioni le cambia uno sviluppatore con un deploy, non un amministratore da
pannello. Se «ruolo» ha le stesse voci per contratto e per legge, e' un pregio, perche' quelle
voci **non devono** essere modificabili a mano. Se ogni ente o ogni anno ha voci diverse,
diventa una classe per contesto e non regge.

### E. Le opzioni come regola di validazione

Osservazione: `rule` e' gia' una stringa di regole Laravel, e in Laravel «un insieme chiuso di
valori ammessi» si scrive `in:0,2,4`. Un select e' esattamente questo. La strada minima
sarebbe `rule = 'in:2,4,6'`, e la validazione funzionerebbe da subito.

**Il limite e' che restano i numeri senza i nomi.** `in:2,4,6` dice cosa e' ammesso, non come
si chiama. Le etichette tornano a essere il problema, e vanno comunque in JSON o nei figli.
Utile come complemento (rende il vincolo vero anche fuori dal form), non come soluzione.

### F. Prima di tutte: dichiarare il tipo di campo

Un campo sul criterio che dica cosa e': `numero`, `scelta`, `calcolato`, `testo`. E' la cosa
che manca davvero, quella che oggi si deduce confrontando il titolo con una lista italiana
scritta in un'Action. Con quel dato:

- `PrepareCompilaDataAction` smette di riconoscere gli importi dal nome;
- diventa dicibile «questo criterio ha un valore ma non entra nel totale», che oggi non e'
  esprimibile;
- il posto delle opzioni diventa una conseguenza, non una premessa: si leggono solo quando il
  tipo e' `scelta`.

Da solo non risolve il select, ma senza di lui qualunque soluzione sul select nasce appoggiata
a un confronto di stringhe.

## Le domande che decidono

Non e' una preferenza di stile: quattro risposte determinano la strada.

1. **Chi crea le opzioni?** Un amministratore da pannello, o uno sviluppatore? Se il primo,
   D esce. Se il secondo, D e' la piu' sicura.
2. **L'opzione scelta deve restare identificabile nel tempo, anche dopo un cambio di
   etichetta?** Se si', serve un'entita' (B o C). Se le valutazioni passate possono seguire il
   nuovo nome, basta A.
3. **La scelta pesa sul punteggio?** Se «ruolo» concorre a `tot`, il valore deve essere il
   punteggio dell'opzione e la cosa va detta esplicitamente. Se non concorre, oggi **non c'e'
   modo di dirlo**: serve prima F.
4. **Quante opzioni, e cambiano per anno o per tipologia?** Poche e stabili: A. Tante, con
   ordine e stato: B o C.

## Dove porta l'analisi

Se le opzioni le configura un amministratore e la scelta deve restare leggibile fra tre anni,
**B con la riga pivot sul figlio (B1) e' la piu' solida**, e costa meno delle altre perche'
l'albero, il modello e la UI sono gia' in casa. A una condizione non negoziabile: che il
criterio dichiari di essere una scelta (F), altrimenti `children()` porta due cose diverse con
lo stesso nome e la distinzione vive nella testa di chi legge.

Se invece le voci di «ruolo» sono fissate da contratto e non cambiano per ente, **D e' piu'
onesta**: mette le opzioni dove nessuno le modifica per sbaglio, con traduzioni e colori
gratis.

**A e' la scorciatoia buona per un caso solo**: poche voci, nessuno che debba puntarle,
nessuna esigenza di ordine o disattivazione, e la consapevolezza che rinominare riscrive
anche il passato. Ha il pregio di non toccare niente, ed e' il motivo per cui va valutata sul
serio e non liquidata.

**B2 va scartata esplicitamente**, perche' e' la piu' facile da scrivere: un id dentro `value`
non rompe nulla il primo giorno e falsifica ogni somma da li' in avanti.

## Conseguenze da sorvegliare, qualunque strada si prenda

- `PrepareCompilaDataAction::calculateTotals()` somma **tutto** cio' che non e' nella lista
  dei titoli readonly. Un criterio a scelta entra nel totale senza che nessuno lo decida.
- `RatingsColumn::isRated()` considera valutato un record con somma diversa da zero. Una
  scelta che vale 0 e' indistinguibile da «non risposto».
- I 9 criteri sono duplicati per `anno` e `type`: le opzioni si duplicheranno con loro. Con B
  e' automatico, con D e' impossibile per costruzione (le opzioni sono globali), con A e C va
  verificato che la copia le porti dietro.
- `rating_morph.value` e' `int(11)` qui e in `progressione_new`, `decimal(10,3)` in
  `ptv_lara`, e la classe `RatingMorphData` la dichiara `decimal(10,3)` in creazione e
  `integer` in aggiornamento: quattro dichiarazioni per una colonna sola. Dove stiamo
  lavorando, qualunque cosa ci si metta viene letta come intero da chi somma. Vedi
  [tipo-di-campo-del-criterio.md](raccolta-storie-e-requisiti-parte-i.md#tipo-di-campo-del-criterio-f17816e2a8).

## Cosa non fare

- Non decidere il posto delle opzioni prima di aver deciso se il criterio dichiara il proprio
  tipo. E' la premessa, non un dettaglio successivo.
- Non usare `value` per contenere un identificativo.
- Non aggiungere «ruolo» ai `readonlyTitles` per tenerlo fuori dal totale: allungherebbe la
  lista di stringhe italiane che questa analisi indica come il difetto da chiudere.

## Lo stesso criterio nelle quattro forme

«ruolo» (id 52, `{"type":"dip","anno":"2026"}`), tre voci con pesi diversi. Cosi' si vede la
differenza dove conta, cioe' nei dati.

**A, JSON sul criterio.** Un record, nessuna riga in piu'.

```
ratings:      52  ruolo  extra_attributes = {"anno":"2026","type":"dip",
                          "options":{"2":"Responsabile di servizio","4":"Alta professionalita'","6":"Dirigente"}}
rating_morph: rating_id=52  model=Scheda#1234  value=4
```
La scheda 1234 ha scelto «Alta professionalita'». Domani quella voce diventa «Elevata
qualificazione»: la scheda 1234 risultera' aver scelto «Elevata qualificazione», perche' nel
pivot c'e' solo il 4.

**B1, figli con voto sul figlio.** Tre record in piu', una riga pivot che punta alla voce.

```
ratings:      52  ruolo                      parent_id=NULL
              55  Responsabile di servizio   parent_id=52  order_column=1  extra_attributes={"peso":2}
              56  Alta professionalita'      parent_id=52  order_column=2  extra_attributes={"peso":4}
              57  Dirigente                  parent_id=52  order_column=3  is_disabled=1
rating_morph: rating_id=56  model=Scheda#1234  value=4
```
La scelta e' una join, non un numero da interpretare. «Dirigente» si ritira mettendo
`is_disabled`, e le schede che l'avevano scelta restano leggibili. Il rename di 56 non tocca
il fatto che la scheda 1234 abbia scelto **la voce 56**.

**C, tabella dedicata.** Come B1, ma le tre voci non stanno in `ratings`: nessuna lista di
criteri le vede per sbaglio, al prezzo di una tabella, un modello e una Resource per ogni
installazione.

**D, enum.** Nessuna riga: le tre voci sono `case` di una classe, e `value=4` e' il
`RuoloEnum::AltaProfessionalita`. Nessun amministratore le puo' cambiare, il che e' il pregio
o il difetto a seconda della risposta alla domanda 1.

## Il peso dell'opzione e' una decisione a parte

In tutti gli esempi sopra `value = 4` fa due lavori insieme: dice **quale voce** e dice
**quanto vale**. Finche' i due coincidono nessuno se ne accorge. Si separano il giorno in cui
la stessa voce vale 4 per il personale dipendente e 6 per la polizia locale, oppure il giorno
in cui una voce non deve valere niente.

Con A e D il peso e' il valore, e separarli richiede di cambiare forma. Con B1 e C il peso e'
un attributo dell'opzione (`extra_attributes.peso`, o una colonna), e il pivot puo' registrare
la scelta, il peso, o entrambi. E' un altro argomento a favore dell'entita', e vale la pena
deciderlo adesso e non quando il primo ente chiedera' pesi diversi.

## Da leggere accanto

- `Modules/Rating/docs/stories/rating-gerarchia-parent-id-e-figli-in-edit.story.md`, che ha
  introdotto `parent_id` e i figli nell'edit
- `Modules/Rating/docs/stories/ratings-column-section-filter.story.md`, per come somma e
  filtro leggono `value`
- `Modules/IndennitaResponsabilita/app/Actions/PrepareCompilaDataAction.php`, riga 68, la
  lista di titoli italiani da cui parte tutto

## Tabelle vicine che non c'entrano, e cosa insegnano

Negli stessi database vivono tabelle con nomi che sembrano parlare di questo. **Non sono di
`ratings` e non vanno riusate**, ma vale la pena sapere cosa sono, perche' due di loro hanno
gia' affrontato gli stessi problemi con soluzioni diverse.

| tabella | dove | righe | che cos'e' |
|---|---|---|---|
| `criteri_esclusione` | `indennita_responsabilita`, `progressione` | 91 e oltre | le regole che escludono un dipendente dalla graduatoria. Sono **dati di modulo**, elenchi diversi fra installazioni |
| `criteri_options` | entrambe | 40 in `progressione`, 0 in `indennita_responsabilita` | **configurazione delle regole**, non opzioni di un select: `name`, `value`, `type`, `anno`, con righe come `lista_posiz_ruolo = 1` e `lista_posiz_tempo_determinato = 2,21`. Alimenta le Action in `Ptv/app/Actions/CriteriEsclusione/` |
| `criteri_valutazione` | `progressione` | 15 | i criteri di valutazione della progressione: `name`, `label`, `descr`, `post_type`, `posizione`, `anno`, `parent_id` |
| `criteri_precedenza` | `progressione` | 25 | i criteri di ordinamento a parita' di punteggio, stessa forma piu' `order_direction` |

Tre cose da portare via.

**`criteri_options` e' l'omonimo pericoloso.** Il nome suggerisce «le opzioni di un criterio»,
il contenuto sono liste di codici per anno che servono a decidere chi e' escluso. Chi cercasse
un posto dove mettere le voci di un select lo troverebbe per nome e sbaglierebbe bersaglio.

**`criteri_valutazione` ha `parent_id`, e vale `0` in tutte e quindici le righe.** Una colonna
di gerarchia introdotta e mai usata. E' esattamente lo stato in cui era `ratings.parent_id`
fino a questa settimana, ed e' il modo in cui una struttura predisposta muore: nessuno la
popola, nessuno se ne accorge, e dieci anni dopo sembra che ci sia un albero.

**`criteri_valutazione` separa `name` da `label`, e risolve un problema che qui e' aperto.**
`name` e' una chiave tecnica stabile (`excellences_count_last_3_years`), `label` e' il testo
italiano che si mostra. Cambiare la scritta non tocca l'identita' della riga. Nel documento
sopra, il contro principale della strada A e' che rinominare un'opzione riscrive anche il
passato: e' vero **perche' nel JSON l'identita' e' l'etichetta**. Con una chiave stabile
accanto (`{"resp_servizio": {"label": "Responsabile di servizio", "peso": 2}}`) quel contro si
attenua parecchio, e la distanza fra A e le entita' si riduce. Va detto, perche' cambia il
peso di un argomento.

Nota di metodo: `criteri_valutazione` duplica per anno esattamente come `ratings` duplica per
`anno` e `type`. Non e' una stranezza dei rating: e' come questo dominio tratta il tempo, e
qualunque struttura nuova ci si dovra' adattare.


<a id="cyclomatic-complexity-report-ca149cd83f"></a>

## Cyclomatic Complexity Report - Module: Rating

Fonte `bmad/cyclomatic-complexity-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Cyclomatic Complexity Report - Module: Rating"
type: guide
tags: [cyclomatic, complexity, report, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "cyclomatic complexity report"
related:
  - "./data-models.md"
status: superseded
superseded_by: ../cyclomatic-complexity-report.md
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


<a id="data-models-2077bd1589"></a>

## data models

Fonte `bmad/data-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: data-models
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
title: "data models"
type: note
status: stub
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "data models rating"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="decision-log-844831935a"></a>

## Decision Log - Modulo Rating

Fonte `bmad/decision-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Decision Log - Modulo Rating"
type: note
status: draft
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "decision log - modulo rating rating"
~~~

</details>

# Decision Log - Modulo Rating

## Formato

- **Data:** YYYY-MM-DD
- **Decisione:** Breve descrizione della decisione presa
- **Stato:** PROPOSTA, APPROVATA, RIFIUTATA, OBSOLETA
- **Impatto:** Alto/Medio/Basso
- **Alternatives considerate:** Elenco delle alternative valutate
- **Conseguenze:** Implicazioni della decisione

## Registro delle decisioni

### 2026-09-29
**Decisione:** [Esempio: Utilizzare Filament Widget invece di Livewire per i componenti di UI]
**Stato:** APPROVATA
**Impatto:** Alto
**Alternatives considerate:**
- Mantenere Livewire
- Utilizzare componenti Blade tradizionali
**Conseguenze:**
- Migliore integrazione con Filament
- Riduzione della complessità del codice
- Necessità di migrare componenti esistenti

### 2026-09-30
**Decisione:** [Esempio: Adottare la convenzione "una chiave per riga" per gli array PHP]
**Stato:** APPROVATA
**Impatto:** Medio
**Alternatives considerate:**
- Array inline
- Array multi-linea senza convenzione fissa
**Conseguenze:**
- Migliore leggibilità e gestione dei conflitti in git
- Necessità di refactor esistente


<a id="dove-vive-un-contratto-127553d13c"></a>

## Dove vive un contratto: app/Models/Contracts/ o app/Contracts/

Fonte `bmad/dove-vive-un-contratto.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Dove vive un contratto: app/Models/Contracts/ o app/Contracts/"
description: "Un contratto che solo un model puo' implementare sta in app/Models/Contracts/. Non e' una preferenza: e' gia' deciso dal contratto stesso, che lo dichiara con @phpstan-require-extends Model."
type: concept
document_type: concept
category: architecture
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
  - ../../app/Models/Contracts/RatingContract.php
  - ../../app/Contracts/RatingsFormCallerContract.php
  - ./criteri-a-scelta-multipla.md
  - ../stories/5.92.get-ratings-form-schema-nel-trait.story.md
maintainer: Laraxot
license: project-internal
status: superseded
superseded_by: ../dove-vive-un-contratto.md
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


<a id="dry-kiss-analysis-f95337355c"></a>

## 🐄 DRY & KISS Analysis - Rating

Fonte `bmad/dry-kiss-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "🐄 DRY & KISS Analysis - Rating"
type: concept
tags: [dry, kiss, analysis, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry kiss analysis"
related:
  - "./duplicate-methods-analysis.md"
status: superseded
superseded_by: ../dry-kiss-analysis.md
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


<a id="duplicate-methods-analysis-57a0548f3e"></a>

## Analisi Metodi Duplicati - Modulo Rating

Fonte `bmad/duplicate-methods-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Analisi Metodi Duplicati - Modulo Rating"
type: concept
tags: [duplicate, methods, analysis, rating, legacy]
created: 2026-07-14
updated: 2026-08-02
qmd: "duplicate methods analysis"
related:
  - "./duplicate_methods.md"
status: superseded
superseded_by: ../duplicate-methods-analysis.md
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


<a id="duplicate-methods-report-09c1979933"></a>

## Report: Metodi con nome duplicato nei moduli e nei temi

Fonte `bmad/duplicate-methods-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Report: Metodi con nome duplicato nei moduli e nei temi"
type: guide
tags: [duplicate, methods, report, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "duplicate methods report"
related:
  - "./filament-version.md"
status: superseded
superseded_by: ../duplicate-methods-report.md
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


<a id="duplicate-methods-e78334aeef"></a>

## Metodi duplicati: Rating

Fonte `bmad/duplicate-methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Metodi duplicati: Rating"
type: guide
tags: [duplicate, methods, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "duplicate methods"
related:
  - "./duplicate_methods_report.md"
status: superseded
superseded_by: ../duplicate-methods.md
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


<a id="duplicate-methods-fb0cfcb253"></a>

## Metodi duplicati: Rating

Fonte `bmad/duplicate_methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Metodi duplicati: Rating"
type: note
updated: 2026-10-07
tags: [docs, rating, bmad]
qmd: "metodi duplicati   rating rating"
status: superseded
superseded_by: ../duplicate-methods.md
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
