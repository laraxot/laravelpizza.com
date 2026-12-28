---
title: "Pannello Job: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Job: pagine interne

- `SchedulesTable`: comando (con il comando personalizzato sotto), espressione cron, stato come badge, ultima
  modifica; id, ambienti, "senza sovrapposizioni" e creazione dal selettore delle colonne; filtro per stato.
  Prima mostrava solo id e date e l'azione storico usava l'icona inesistente `history`: elenco in 500 con un record.
  Niente ripristino né eliminazione definitiva: `Schedule` non usa SoftDeletes.
- Enum `Status`: etichette, colori e icone in `lang/*/status.php` (`values.<caso>`), compreso il valore legacy `1`
  (= attivo).

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.

## Altri elenchi

- Job in coda e job in attesa: nome del job dal payload (`Filament\Support\JobPayload`, classe nel tooltip), coda,
  tentativi, quando parte. Tolto il filtro "stato" su una colonna che `jobs` non ha; tolta la tabella doppia
  `JobsWaitingResource/Tables/JobsTable.php` (vinceva sulla `JobsWaitingsTable` e mostrava una colonna `name`
  inesistente).
- Job falliti: job, coda, prima riga dell'errore (rossa), quando; "Riprova" per riga (`queue:retry <uuid>`),
  "Riprova tutti" ed "Elimina tutti" con messaggi tradotti.
- Esportazioni e importazioni: file, classe, righe elaborate / totali, riuscite, completato il.
- Righe d'importazione scartate: importazione, errore di validazione, dati.

## Job Monitor, Job Status, lotti ed esecuzioni (laraxot/laravelpizza.com#625)

- **Job Monitor** (`Filament/Pages/JobMonitor`): solo widget che leggono il database, nessun comando artisan.
  - `Widgets/JobMonitorOverviewWidget`: in coda (e in esecuzione), job falliti, esecuzioni delle ultime 24 ore con
    riuscite/fallite, lotti in corso (e con job falliti). Colore = c'è da intervenire; ogni riquadro porta all'elenco.
    Aggiornamento ogni 30 s.
  - `Widgets/FailedJobsWidget`: ultimi 5 job falliti (job dal payload, coda, prima riga dell'errore, da quanto), "Riprova"
    per riga, "Riprova tutti", "Vedi tutti"; stato vuoto «Nessun job fallito».
  - `Widgets/LatestJobRunsWidget`: ultime 8 esecuzioni con esito (badge con icona), partenza, durata; "Vedi tutte".
  - Prima: output testuale di `queue:monitor` e `worker:check` dentro `JobStatusWidget`. **`worker:check` avviava un
    `queue:listen` a ogni visita della pagina**; la tendina del widget riscriveva `QUEUE_CONNECTION` in `.env` dal
    browser; c'era un pulsante "1000 azioni di prova". `JobStatusWidget` resta nel modulo ma la pagina non lo usa più.
- **Job Status** (`Filament/Pages/JobStatus`): `Widgets/QueueConfigurationWidget` in sola lettura dalla config
  (connessione e cosa comporta il driver — `sync` = nessun worker —, tabella dei job falliti, dei lotti, `retry_after`),
  poi i comandi in due gruppi: manutenzione (grigi) e pulizia (rossi, conferma: `queue:prune-batches`,
  `queue:prune-failed`, `queue:flush`, `queue:clear`). Etichette in `lang/*/job_status.php` (`commands.*`), comando nel
  tooltip, output con escape. Allowlist a match esatto invariata (`AssertAllowedArtisanCommandAction`), come nel modulo
  condiviso. Tolti il widget orologio (lanciava `queue:listen` nella richiesta web), il pulsante "zibibbo" (metodo
  inesistente) e l'output stampato senza escape.
- **Lotti di job** (`JobBatchesTable`): unica tabella dei lotti (il doppione con refuso `JobBatchsTable`, mai risolto da
  `getTableClass()`, è stato tolto in #621); nome, stato (`JobBatch::getStatus()`: in corso, con errori, completato,
  annullato), avanzamento «elaborati / totali» con la percentuale, falliti (rosso se > 0), partito e finito; id, totale e
  in attesa nel selettore. Filtro per stato con le stesse regole del modello. Più recenti in alto. Righe: scheda in
  finestra ed eliminazione (un lotto non si modifica). "Elimina lotti vecchi" solo nell'intestazione della pagina, con
  conferma e messaggio tradotti. Tolta `JobBatchsTable` (doppione che non veniva mai usato).
- **Esecuzioni dei job** (`JobManagersTable`, `JobManagerResource`): job (nome breve, classe nel tooltip), coda, esito
  (badge con icona), partito (con «x ore fa»), durata (`JobManager::getDurationInSeconds()`, «3 min 5 s»), errore; id del
  job, tentativo e avanzamento nel selettore. Filtri per esito e coda. Registro in sola lettura: tolte le pagine
  `CreateJobManager`/`EditJobManager` ("Nuova esecuzione" non aveva senso), `canCreate()`/`canEdit()` falsi.
- Schede di lotto ed esecuzione con stato come badge e campi vuoti «—».
- `Actions/Queue/RetryFailedJobsAction`: unico punto per `queue:retry` (uno o tutti), usato dall'elenco dei job falliti
  e dal Job Monitor; i messaggi di "Riprova tutti" ed "Elimina tutti" sono tradotti (prima in inglese).

Test: `tests/Feature/Filament/JobMonitorTest.php`; pagine aperte dal test dei pannelli tecnici del progetto.

## Widget che eseguono comandi (laraxot/laravelpizza.com#627)

`ScheduleCrudWidget`, `ScheduleStatusWidget`, `QueueListenWidget`, `ClockWidget` avviano comandi sul server: solo
super-admin, con `canView()` e con `abort_unless()` in ogni metodo pubblico (`Modules/Xot/docs/panel-authorization.md`).
