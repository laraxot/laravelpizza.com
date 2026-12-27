---
title: "Job: factory dei modelli"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#623
---
# Job: factory dei modelli

Ogni factory crea un record che si rilegge dal database. Test di guardia:
`tests/Feature/Factories/JobFactoriesTest.php` (un caso per factory, piu' payload del job fallito e stati delle
esecuzioni). Le factory danno anche i dati del pannello Job nel database demo (vedi sotto).

| Modello | Tabella | Problema | Causa e correzione |
|---|---|---|---|
| `FailedJob` | `failed_jobs` | `Unknown column 'updated_at'` | La tabella e' quella del queue worker di Laravel: solo `failed_at`. Il modello aveva i timestamp di Eloquent: ora `$timestamps = false` e cast `failed_at => datetime`. La factory non inventa piu' l'`id` (collisioni) e scrive un payload come quello vero (`displayName`, `data.commandName`), che la tabella dei job falliti legge. |
| `JobManager` | `job_managers` | `Unknown column 'updated_at'` | Il modello usa i timestamp e `prunable()` cancella per `created_at`, come la tabella originale di mooxphp/jobs; la create non li aveva. Migrazione additiva `2026_12_27_000001_add_timestamps_to_job_managers_table` (`updateTimestamps`). Factory con esecuzione riuscita di default e stati `failed()` e `running()`. |
| `Export` | `exports` | `Call to undefined method Export::factory()` | Estende il modello di Filament, non il `BaseModel` del modulo, quindi non aveva il trait della factory: aggiunto `HasXotFactory`. La factory era vuota (e `file_disk`, `exporter`, `total_rows` sono obbligatori): ora un'esportazione completata. |
| `Import` | `imports` | `Field 'file_name' doesn't have a default value` | Factory vuota: ora un'importazione completata (file, importer, righe). |
| `JobBatch` | `job_batches` | `Data truncated for column 'cancelled_at'` | La tabella del Bus di Laravel salva le date come interi Unix; i cast `datetime` scrivevano `Y-m-d H:i:s`. Il modello ora ha `$dateFormat = 'U'` (anche per i lotti scritti dal pannello). Factory con lotto finito, `failing()` e `pending()`. |
| `Job` (e `JobsWaiting`) | `jobs` | `Data truncated for column 'created_at'` | Come sopra per la coda database (`created_at`, `available_at`, `reserved_at` interi): `$dateFormat = 'U'` e `UPDATED_AT = null` (il worker non lo scrive). Factory con payload vero, `reserved()` per un job in esecuzione. |
| `FailedImportRow` | `failed_import_rows` | `Field 'data' doesn't have a default value` | Factory vuota: ora dati della riga, errore di validazione e importazione collegata (chiave esterna). |

## Seeder

`JobDatabaseSeeder` chiama i seeder delle entita', tutti vuoti: girano senza errori e non scrivono nulla. I dati
demo del monitor (job falliti, esecuzioni, esportazioni) li crea `Themes/Meetup/docs/manuale-utente/tools/seed-demo.php`
con queste factory.
