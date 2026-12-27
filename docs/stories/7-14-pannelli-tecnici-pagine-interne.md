# Story 7.14: Pagine interne dei pannelli tecnici (elenchi, moduli, schede)

Status: review

## Story

As a super-admin di LaravelPizza,
I want che elenchi, moduli e schede dei pannelli tecnici (Cms, Notify, Job, Activity, Gdpr, Lang, Media, Geo) si aprano senza errori, parlino italiano e mostrino per prima l'informazione utile,
so that controllo contatti, job falliti, registri e consensi senza decifrare chiavi tecniche e senza pagine rotte.

Issue: laraxot/laravelpizza.com#620 (seguito di #617). Audit e prima/dopo: [`docs/audit/ui-ux-back-office-pagine-interne.md`](../audit/ui-ux-back-office-pagine-interne.md).

## Acceptance Criteria

1. Nessuna pagina interna dei pannelli attivi risponde 500 o 404 al super-admin; nessun errore JS in console.
2. Nessuna chiave di traduzione grezza a schermo; etichette di colonne, filtri, sezioni e nomi delle risorse tradotti in tutte le lingue dei file toccati.
3. Elenchi: colonne utili a vista, le altre nel selettore; ricerca e ordinamento dove servono; filtri in tendina che funzionano; date `d/m/Y H:i`; badge con colori che significano qualcosa; azioni secondarie nel menu "⋮".
4. Moduli sui campi veri del modello, in sezioni; schede con "Modifica"; registri in sola lettura.
5. Correzioni generali nello strato XotBase solo se valgono per tutti, documentate; correzioni di modulo nel modulo.
6. Test Pest: ogni pagina (elenco, creazione, modifica, scheda, pagine custom) dei pannelli tecnici risponde 200 al super-admin senza chiavi grezze.
7. Voto prima/dopo per pannello; screenshot a 1440 (e 390 per gli elenchi principali); Pint, PHPStan `Modules` a 0, suite `Project` verde.

## Tasks / Subtasks

- [x] AC1: Cms `Headernav`, Job `SchedulesTable` e `Status`, `EnumTrait::getIcon()`, Activity `JsonPreview`, Media filtri, Notify anteprima
- [x] AC2: `AutoLabelAction` (ripiego leggibile), `model.*` e `fields.*` in Notify, Job, Activity, Gdpr, Lang, Media, Geo, Cms
- [x] AC3: default di `HasXotTable` (azioni dopo le colonne e in "⋮", filtri in tendina, un solo "Nuovo"), formati data in `XotServiceProvider`, colonne per modulo
- [x] AC4: `ContactForm`, registri di Activity in sola lettura, `XotBaseViewRecord` con "Modifica", `XotBaseEditRecord` con "Elimina" nel menu
- [x] AC5: `Modules/Xot/docs/back-office-internal-pages.md` + `admin-panel-pages.md` nei moduli
- [x] AC6: `Modules/Meetup/tests/Feature/Admin/TechnicalPanelsSmokeTest.php`
- [x] AC7: audit con voti e immagini in `docs/audit/img/bo-int-*`
- [x] Pagine custom di Job (Job Monitor, Job Status) e LogViewer da riprogettare → story [7-16](7-16-factory-e-pagine-job.md)
- [x] Colonne di lotti di job, esecuzioni dei job e caricamenti temporanei → story 7-16
- [x] Factory dei moduli rotte (vedi audit, P3-4) → story 7-16

## Dev Agent Record

### Scelte

- I default nuovi di XotBase cambiano tutti i pannelli di tutti i progetti, di proposito: azioni dopo le colonne e secondarie nel menu, filtri in tendina, un solo "Nuovo", date del tenant, "Modifica" dalla scheda, "Elimina" nel menu della modifica. Le tabelle che vogliono altro sovrascrivono il metodo (`getTableFiltersLayout()`, `getTableRecordActionsPosition()`, `getTableActions()`).
- Le etichette `model.label/plural/create` sono facoltative: senza chiavi resta il comportamento di prima.
- Registri di Activity in sola lettura: le pagine `Create…`/`Edit…` sono state tolte, l'eliminazione resta (pulizia del super-admin).
- Lo smoke test sta nella suite `Project` (Meetup) perché la lista dei pannelli è quella del tenant e quella suite blocca la CI.
- Il cluster Gdpr "Profilo" è nascosto solo per LaravelPizza (config del tenant), non tolto dal modulo.

### File principali

Xot: `Filament/Traits/HasXotTable`, `Filament/Resources/XotBaseResource`, `Resources/Pages/XotBase{List,Create,Edit,View}Record(s)`, `Providers/XotServiceProvider`, `Traits/EnumTrait`. Lang: `Actions/Filament/AutoLabelAction`, `TranslationFilesTable`. Activity: risorse, tabelle, schede, `Filament/Support/{JsonPreview,ActivityEventColor}`. Job: tabelle, `Filament/Support/JobPayload`, `lang/*/status.php`. Notify: `ContactsTable`, `ContactForm`, `PreviewNotificationTemplate`. Gdpr, Media, Geo, Cms: tabelle e `Headernav`. Tenant: `config/local/laravelpizza/xra.php`.

### Test

`Modules/Meetup/tests/Feature/Admin/TechnicalPanelsSmokeTest.php` (8 pannelli); test di modulo aggiornati in Activity, Cms, Job, Media, Notify.
