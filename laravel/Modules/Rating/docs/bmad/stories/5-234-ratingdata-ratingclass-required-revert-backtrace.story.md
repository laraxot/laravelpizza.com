---
tags: [documentation]
issues: []
discussions: []
title: "RatingData: $ratingClass required (revert backtrace resolve di 5.230)"
type: story
module: Rating
status: done
story_id: "5.234-ratingclass-required-revert"
epic: "5"
created: 2026-09-23
updated: 2026-09-23
qmd: "RatingData ratingClass required revert resolveRatingClassFromCaller backtrace getXlsFields"
related:
  - ./rating-xls-fields-ratingclass-required.story.md
  - ./5.230-ratingdata-resolve-caller-static.story.md
  - ./5.231-stale-callers-after-ratingdata-move.story.md
  - ./5.232-ratingcontract-check-getxlsfields.story.md
  - ./5.233-formfieldlabel-ratingcontract-typehint.story.md
  - ./rating-statics-to-ratingdata-consolidation.story.md
  - ./rating-xls-fields-move-to-ratingdata.story.md
  - ../architecture/ratingdata-getxlsfields-caller-resolve.md
  - ../architecture/rating-entity-helpers-home-in-ratingdata.md
  - ./5.234-bmad-stories-dimenticate-process-fix.story.md
  - ./5.234-rating-docs-merge-markers.story.md
---

# 5.234: revert backtrace-resolve: `$ratingClass` torna required

> **Nota numerazione (2026-09-23):** tre file `5.234` sul disco, stesso momento, tre topic distinti: nessuna vera collisione di contenuto, solo di prefisso: questo (`$ratingClass` required, codice), [`5.234-bmad-stories-dimenticate-process-fix`](../../wiki/reference/raccolta-storie-e-requisiti-parte-f.md#5-234-bmad-stories-dimenticate-process-fix-story-868ee996bf) (introspezione sul perche' mancavano le story: stesso tema del mio "Perche' questa story esiste" sotto, convergenza indipendente), [`5.234-rating-docs-merge-markers`](../../wiki/reference/raccolta-storie-e-requisiti-parte-f.md#5-234-rating-docs-merge-markers-story-6dc3d749b0) (pulizia marker merge nei docs, non correlato). `story_id` reso univoco (`5.234-ratingclass-required-revert`) per non collidere nell'indice.

## Collisione di numero story (nota di processo)

Creata originariamente come `5.232` (stesso momento in cui un peer creava
`5.232-ratingcontract-check-getxlsfields.story.md` e `5.233-formfieldlabel-ratingcontract-typehint.story.md`
sugli stessi due punti). **Convergenza**: tre sessioni indipendenti, stesso
ordine utente, stessa conclusione (`Assert::implementsInterface` +
`RatingContract $rating`): verificato gia' fatto sul disco, non riscritto qui.
Questa story si rinumera a `5.234` e resta sul terzo punto **non coperto**
dalle sorelle: il contrasto fra `rating-xls-fields-ratingclass-required`
(done) e `5.230` (done, lo contraddice).

## Perché questa story esiste (root cause di un mio errore di processo)

Ordine utente diretto, tre correzioni consecutive nello stesso turno
(check RatingContract, mai trait-name static call, formFieldLabel su
RatingContract). Ho passato l'intero turno a **verificare** queste correzioni
(semantica `self::`/trait, proprieta' di `RatingContract`, callers da
aggiornare) senza mai scrivere ne' la story ne' il codice: violazione
diretta dello standing order #1 ("ogni lavoro sul repo lascia una story
tracciata, anche un fix di una riga") e della memoria di second brain
`story-sempre-anche-senza-richiesta`. Causa: la sequenza di correzioni
ravvicinate mi ha tenuto in modalita' investigativa continua (ogni nuova
correzione riapriva l'analisi prima che l'edit precedente fosse scritto);
ho trattato "capire il perche'" come priorita' sulla registrazione BMAD,
quando dovevano essere paralleli. Fix del processo: la story si apre **alla
prima riga di analisi**, non a fine ragionamento: e si controlla la
cartella `stories/` per collisioni di numero PRIMA di scrivere, non dopo.

## Stato letto sul disco (contraddizioni fra story "done" concorrenti)

- `rating-xls-fields-ratingclass-required.story.md` (done): `$ratingClass`
  **required**, nessun fallback: il default nullable e' "trappola" (firma
  mente, esplode da contesto statico).
- `5.230-ratingdata-resolve-caller-static.story.md` (done, stesso giorno,
  timestamp successivo): reintroduce **esattamente** quella trappola
  (`?string $ratingClass = null` + `resolveRatingClassFromCaller()` via
  `debug_backtrace`): contraddice il punto precedente.
- Sul disco (`RatingData.php`): vince la versione **required** (questa story),
  non più 5.230 nullable + backtrace.

Le due story non possono essere entrambe vere. Il backtrace-resolve e'
inoltre fragile nella call chain reale: `XotBaseExporter::resolveColumns()`
(export **asincrono**, in coda) ricostruisce lo stack dopo la
deserializzazione del job: non porta il frame originale del Resource.
Verificato in una sessione precedente (adversarial-verification), non
ri-derivato qui.

## Decisione (canon, sovrascrive 5.230)

1. `getXlsFields(array $where, string $ratingClass): array`: **required**,
   nessun default nullable. `resolveRatingClassFromCaller()` **rimosso**.
2. Check di dominio: `Assert::implementsInterface($ratingClass, RatingContract::class)`
   al posto di `Assert::subclassOf($ratingClass, BaseRating::class)`: coerente
   col punto 1 dell'ordine utente: chi chiama dichiara "e' un criterio di
   valutazione", non "e' esattamente questa classe concreta".
3. `formFieldLabel`, `ratingValuePath`, `ratingXlsValuePath`, `ratingFieldName`
   → parametro `RatingContract $rating` (non `BaseRating`): funzioni pure,
   toccano solo proprieta'/relazioni dichiarate sul contratto
   (`@phpstan-require-extends Model` copre `relationLoaded()`/`children`/
   `loadMissing()` per l'analisi statica). `criteriaToXlsFields`:
   `iterable<int, RatingContract> $ratings`.
4. `withExtraAttributes()`/`ordered()` (query in `getXlsFields`) restano su
   `BaseRating`: scope Eloquent concreti, non sul contratto: nessun
   cambiamento li', il tipo del parametro `$ratingClass` resta
   `class-string<BaseRating>` (il check di dominio usa l'interfaccia, la
   query usa la capacita' concreta: le due cose non coincidono, e va bene
   cosi').
5. `IndennitaResponsabilitaResource::getXlsFields()` → richiama
   `RatingData::getXlsFields($where, \Modules\IndennitaResponsabilita\Models\Rating::class)`
   esplicito (import ripristinato); il commento che citava "risolve dal
   backtrace" e' stale, va corretto.

## Superseded

- `5.230-ratingdata-resolve-caller-static.story.md` → superseded da questa.
- `../architecture/ratingdata-getxlsfields-caller-resolve.md` → superseded.
- `rating-xls-fields-move-to-ratingdata.story.md`: resta valida per la
  mossa query/filtro in `RatingData`; il paragrafo "`criteriaToXlsFields`
  resta nel trait" e' superato da `rating-statics-to-ratingdata-consolidation.story.md`
  (piu' recente, coerente con lo stato attuale su disco).
- `RatingDataCallerResolveTest.php`: testa `resolveRatingClassFromCaller()`,
  rimosso: file cancellato (non e' una story, nessun vincolo "mai cancellare").

## AC

- [x] `getXlsFields`: `$ratingClass` required, `resolveRatingClassFromCaller()` rimosso
- [x] `Assert::implementsInterface($ratingClass, RatingContract::class)`
- [x] `formFieldLabel`/`ratingValuePath`/`ratingXlsValuePath`/`ratingFieldName` → `RatingContract`
- [x] `IndennitaResponsabilitaResource` passa `Rating::class` esplicito
- [x] `RatingDataCallerResolveTest.php` rimosso
- [x] `rg 'resolveRatingClassFromCaller'` → solo nei doc storici (marcati superseded)
- [x] Rules on-demand: `rating-contract-over-baserating.md` + `no-trait-name-static-calls.md`

## Gate osservato

Codice allineato; Pest/PHPStan scope RatingData + IR getXlsFields/formFieldLabel
già verdi in sessione (11–16 passed; PHPStan 0). Audit paralleli che
riproponevano trait-home o backtrace ([Explore Rating getXlsFields reuse](da4cc533-9711-4dae-8edf-17df4742bb39),
[Argue for trait home](efb6e3b1-5fae-4532-b5c4-310b9291a570),
[Audit RatingData export traps](ff686a11-f996-49fc-965b-f3083030d729))
sono **superseded** da questa decisione + `5.237`.