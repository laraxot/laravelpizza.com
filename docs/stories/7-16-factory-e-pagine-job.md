# Story 7.16: Factory dei moduli e pagine del pannello Job

Status: review

## Story

As a super-admin di LaravelPizza (e come sviluppatore che prepara dati demo e test),
I want che le factory dei moduli creino record validi e che Job Monitor, Job Status, Log di sistema, lotti, esecuzioni e caricamenti temporanei siano leggibili come il resto dei pannelli,
so that capisco a colpo d'occhio lo stato delle code, riprovo i job falliti dal pannello e ho dati demo e test che non si rompono.

Issue: laraxot/laravelpizza.com#623 (factory) e laraxot/laravelpizza.com#625 (pagine). Seguito della story
[7-14](7-14-pannelli-tecnici-pagine-interne.md). Audit e prima/dopo:
[`docs/audit/ui-ux-back-office-pagine-interne.md`](../audit/ui-ux-back-office-pagine-interne.md) (P3-2, P3-3, P3-4).

## Acceptance Criteria

1. `Model::factory()->create()` funziona e il record si rilegge per: Notify `Notification`, Job `FailedJob`,
   `JobManager`, `Export` (più `Import`, `FailedImportRow`, `JobBatch`, `Job`, rotte allo stesso modo), Gdpr `Profile`,
   Cms `Menu`, Media `TemporaryUpload`; un test Pest per factory nella cartella `tests` del modulo.
2. Dove il modello ha davvero bisogno di una colonna, migrazione additiva `add_…_to_…_table` con `XotBaseMigration`
   (mai una seconda create); dove sbaglia il modello, si corregge il modello.
3. `reset-demo.sh` gira pulito e crea anche i dati del pannello Job e dei caricamenti temporanei; i seeder dei moduli
   toccati girano senza errori (Cms: vedi aperti).
4. Job Monitor: panoramica con conteggi, job falliti con "Riprova", ultime esecuzioni, solo widget Filament; nessun
   comando artisan all'apertura.
5. Job Status: configurazione in sola lettura e comandi descritti; chi cancella dati chiede conferma; output con escape.
6. Lotti, esecuzioni, caricamenti temporanei: colonne utili a vista, le altre nel selettore, etichette tradotte, date
   del tenant, filtri, stato vuoto, badge con significato; esecuzioni in sola lettura.
7. Log di sistema: titolo tradotto, riepilogo per livello, pagina non più lunga 20 000 px.
8. Screenshot prima/dopo a 1440 e 390 px; Pint, PHPStan `Modules` a 0, suite `Project` verde, suite dei moduli toccati
   senza fallimenti nuovi.

## Tasks / Subtasks

- [x] AC1-2: migrazioni `2026_12_27_000001_add_delivery_columns_to_notifications_table` (Notify) e
  `2026_12_27_000001_add_timestamps_to_job_managers_table` (Job); `FailedJob` senza timestamp, `Job`/`JobBatch` con
  `$dateFormat = 'U'`, `Export` con `HasXotFactory`; factory riscritte; test in `tests/Feature/Factories` di Notify, Job,
  Gdpr, Cms
- [x] AC3: `laravel/Themes/Meetup/docs/manuale-utente/tools/seed-demo.php` usa le factory per i dati del pannello Job
- [x] AC4: `JobMonitor` con `JobMonitorOverviewWidget`, `FailedJobsWidget`, `LatestJobRunsWidget`; `RetryFailedJobsAction`
- [x] AC5: `JobStatus` con `QueueConfigurationWidget` e comandi in due gruppi (come il modulo condiviso)
- [x] AC6: `JobBatchesTable`, `JobManagersTable` (+ risorsa in sola lettura), schede, `TemporaryUploadsTable`
- [x] AC7: `LogViewer` con `NavigationLabelTrait`, `levelCounts`, blocchi da 50
- [x] AC8: immagini `docs/audit/img/bo-int-{job-monitor,job-status,activity-logviewer,job-lotti,job-esecuzioni,media-caricamenti}-*`
- [ ] Seeder Cms: non scrivere file JSON finti nella cartella versionata del tenant; `ConfSeeder` rotto
- [ ] `Gdpr\Models\Profile` non genera la chiave UUID fuori dalla factory; `Menu.items` fuori da `Menu::$schema`;
  `TemporaryUpload::createForFile()` con `file_name` obbligatorio

## Dev Agent Record

### Cause (factory)

- Notify `Notification`: il modello e `SendNotificationAction` (canale database) scrivono `tenant_id`, `user_id`,
  `message`, `channels`, `status`, `sent_at`, ma la tabella aveva solo lo schema delle database notification di Laravel:
  falliva anche l'invio vero, non solo la factory. `notifiable_id` era intero, i destinatari hanno chiave UUID.
- Job: `failed_jobs`, `jobs`, `job_batches` sono tabelle di Laravel (queue worker, Bus): niente `updated_at`, date
  intere. `job_managers` invece è del monitor e il modello usa i timestamp (`prunable()` per `created_at`).
- Gdpr `Profile`: chiave stringa senza generazione nel modello (righe con id `''`).
- Cms `Menu`: modello Sushi, colonne in `$schema` (`title`), non nella tabella `menus` della migrazione. Con la factory
  funzionante il test dei pannelli ha aperto la modifica di un menu: 500 per un upload Spatie su un modello non
  `HasMedia`, tolto.

### Scelte

- Job Monitor e Job Status senza effetti collaterali all'apertura: prima `worker:check` avviava un `queue:listen` a ogni
  visita e il widget orologio lo lanciava nella richiesta web. La configurazione delle code si legge, non si scrive più
  da browser in `.env`.
- Comandi di Job Status allineati al modulo condiviso (stessa allowlist con `danger`), presentati in due gruppi.
- Registro delle esecuzioni in sola lettura come i registri di Activity (7-14).

### Test

Factory: `Modules/{Notify,Job,Gdpr,Cms}/tests/Feature/Factories/*`. Pagine: `Modules/Job/tests/Feature/Filament/JobMonitorTest.php`,
`Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php`; tutte le pagine dei pannelli dallo smoke test della suite
`Project` (`Modules/Meetup/tests/Feature/Admin/TechnicalPanelsSmokeTest.php`, nessuna pagina nuova da aggiungere).
