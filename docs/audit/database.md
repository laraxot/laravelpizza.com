---
title: "Audit database e modelli"
type: audit
area: database
issue: 608
created: 2026-12-26
updated: 2026-12-26
---

# Audit database e modelli

Ambito: moduli Meetup, User, Gdpr, Activity, Notify, Cms, Seo, Xot, Tenant, AI. Metodo: lettura di migrazioni, modelli, Actions e risorse Filament; mappa migrazione → tabella reale ricavata a runtime (`getTable()` su 222 file); **migrazione completa da vuoto** su MySQL 8 (DB principale e DB utenti separati) e su SQLite, in database usa e getta.

## Problemi e stato

| ID | Gravità | Problema | Stato |
|---|---|---|---|
| P-01 | Alta | `config/database.php` definisce la connessione `user` fissa su MySQL con default `laravelpizza_user`: con il setup documentato (`DB_CONNECTION=sqlite`) tutto va su SQLite tranne gli utenti, che falliscono su MySQL | corretto (story 8-1): con SQLite `user` si ricava da `user_sqlite` del tenant; test `SqliteSetupTest` |
| P-02 | Alta (SQLite) | `create_ai_agent_runs_table` usa `charset('ascii')->collation('ascii_bin')`: su SQLite `migrate` si ferma (221/222) | corretto in `ce6aafa44` |
| P-03 | Alta (GDPR) | Due percorsi di cancellazione account: la rotta Gdpr `/{lingua}/account/delete` faceva solo soft delete (PII, iscrizioni e promemoria restavano) | corretto in `ba11dd957` (contratto `DeletesOwnAccountContract` legato a `DeleteOwnAccountAction`) |
| P-04 | Alta (GDPR) | Anonimizzazione parziale: restano `fiscal_code`, social, `two_factor_secret`, `socialite_users` (token OAuth), IP in `authentication_logs`; non atomica, nessun purge differito | aperto |
| P-05 | Media | Promemoria agli account cancellati e N+1 su `users` | corretto in `ba11dd957` (`with('user')`, salta i cancellati) |
| P-06 | Media | L'import JSON sovrascriveva `attendees_count`, slug e stato degli eventi esistenti | corretto in `3ea837db9` |
| P-07 | Media | `profiles.user_id` senza indice unico: profili doppi in concorrenza | aperto |
| P-08 | Media | Più migrazioni `create_*` per la stessa tabella (Meetup: `profiles`, `events`, pivot; fuori: `users` ×7, `teams` ×7, `mail_templates` ×6…): schema finale dipendente dall'ordine | aperto |
| P-09 | Media | `xot:build-test-sqlite` usciva con successo anche con migrazioni fallite; connessioni copiate da altri progetti | corretto in `ce6aafa44` |
| P-10 | Media | Nessuna FK su `event_user`, `event_performer`, `event_sponsor`, `feedback`, `events.location_id`; `DeleteEventAction` non cancella `feedback` | aperto |
| P-11 | Bassa | `attendees_count` denormalizzato senza riallineamento | aperto (proposta: conteggio reale sotto lock o `meetup:recount-attendees`) |
| P-12 | Bassa | Tabelle fantasma su due DB (`profiles`, `notifications` in `lp` e `lp_user`) | aperto |
| P-13 | Bassa | `->with('venue')` inutile nelle liste pubbliche | aperto |
| P-14 | Bassa | Manca l'indice composto `events (status, start_date)` | corretto in `fa3d72dd5` |
| P-15 | Bassa | Cast mancanti (`door_time`, `previous_start_date`, `registration_opens_at`, `schedule_end_date`, `is_accessible_for_free`): JSON-LD non ISO 8601 | aperto |
| P-16 | Bassa | `event_user.registered_at` mai valorizzata | aperto |
| P-17 | Bassa | `EventBookingController` del tema: endpoint non autenticato, oggi non registrato | aperto (da eliminare) |
| P-18 | Bassa | `.env.latest`, `.env.sqlite`, `database/*.sqlite` tracciati | corretto in `289523503` (resta `.env.testing`) |
| P-19 | Bassa | `socialite_users (provider, provider_id)` non unico | aperto |

## Verificato e a posto

- `migrate` da vuoto su MySQL 8 con DB utenti separato: 222/222 (80 tabelle in `lp`, 31 in `lp_user`).
- Iscrizione doppia impossibile (unico `event_user (event_id, user_id)` + controllo sotto lock).
- Posti massimi in concorrenza: `RegisterAttendeeToEventAction` usa transazione + `SELECT … FOR UPDATE`; tutte le vie di iscrizione passano da lì. Dal 26/12 c'è anche il test con due processi sull'ultimo posto (`ad9be8985`).
- Connessioni modulari alias della default (transazioni multi-modulo atomiche); file del tenant conforme alla regola 0c.
- Nessun `belongsToMany(` diretto; indici richiesti presenti; liste pubbliche e Filament senza N+1; cancellazione evento in transazione con pulizia dei pivot; notifiche d'iscrizione in coda dopo il commit.

## Conoscenza e confidenza

| Area | Conoscenza | Confidenza |
|---|---:|---:|
| Migrazioni (esecuzione da vuoto, duplicati, mappa tabelle) | 90% | 95% |
| Connessioni e config DB | 85% | 95% |
| Integrità iscrizioni e concorrenza | 85% | 90% |
| Cancellazione account (GDPR) | 80% | 90% |
| Modelli Meetup | 85% | 90% |
| Moduli User/Cms/Seo/Notify/Activity in profondità | 45% | 70% |
| **Complessivo** | **~75%** | **~88%** |

Non coperto: profilazione delle query con dati reali, PostgreSQL, il caso `DB_DATABASE_USER == DB_DATABASE`.

## Audit precedente (5/11/2026)

> Audit del 2026-11-05. Fonti: migrazioni dei moduli e modelli. Schema verificato eseguendo le migrazioni su MySQL 8.0 locale (vedi [test-coverage.md](test-coverage.md)).

### Rilievi

| ID | Gravità | Problema | Evidenza | Stato |
|---|---|---|---|---|
| D-01 | Alta | **Migrazioni duplicate per la stessa tabella**, in violazione della regola "una tabella, una migrazione" (AD-8). 27 tabelle hanno più `create_*_table`: `mail_templates` ×13 (6 in `_archive_redundant/`), `activity` ×9, `profiles` ×8 (3 in Meetup e 5 in User, **stessa tabella `profiles`**), `users` ×6, `consents` ×5, `events` ×2, `event_user` ×2… | `find Modules -path '*/database/migrations/*'` | ⏳ consolidare modulo per modulo, verificando lo stato `migrations` in ogni ambiente |
| D-02 | Alta | Tabelle orfane: `2026_03_05_000002_create_event_performers_table` e `…000003_create_event_sponsors_table` creano tabelle **plurali** che nessun modello usa (`EventPerformer::$table = 'event_performer'`, `EventSponsor::$table = 'event_sponsor'`) | `Modules/Meetup/database/migrations/` | ⏳ |
| D-03 | Alta | Nessuna foreign key sulle tabelle del dominio (`event_user`, `event_performer`, `event_sponsor`, `events.location_id`, `events.user_id`): eliminare un evento lasciava iscrizioni orfane | migrazioni Meetup | ✔ in parte: `DeleteEventAction` ora rimuove le righe pivot nella stessa transazione. Le FK reali restano da valutare (connessioni separate, `user_id` stringa UUID) |
| D-04 | Alta | Transazioni aperte sulla connessione sbagliata (default invece di `meetup`) | `Modules/Meetup/app/Actions/Event/*` | ✔ |
| D-05 | Media | `attendees_count` è un contatore denormalizzato, modificabile a mano dal form admin e mai riconciliato con `event_user` | `EventResource`, `Event::isFull()` | ✔ campo in sola lettura nel form. ⏳ comando di riconciliazione |
| D-06 | Media | Lo slug è generato da `Str::slug($title)` senza gestire le collisioni: due eventi con lo stesso titolo violano l'indice `unique` e il salvataggio fallisce con un errore SQL | `Event::booted()` | ⏳ suffisso progressivo, o `spatie/laravel-sluggable` già presente in `config/sluggable.php` |
| D-07 | Media | `events.slug` è `unique()->nullable()` nella migrazione 2026 e `unique()` in quella 2025: lo schema finale dipende dall'ordine di esecuzione | due `create_events_table` | ⏳ |
| D-08 | Bassa | Nessun indice composto per le query pubbliche (`status`, `start_date`) | migrazioni | ⏳ utile solo con molti eventi |
| D-10 | **Critica** | Su un database nuovo `profiles.id` era `uuid` (da `User/…/2022_01_01_000000` e `2026_01_01_000000`), mentre `BaseProfile` è incrementale (`HasUuids` commentato) e le migrazioni successive usano `id()`. Ogni richiesta autenticata che crea il profilo andava in 500 (`Field 'id' doesn't have a default value`) | Test `EventVisibilityPageTest`, `EventRegistrationTest` | ✔ le due migrazioni creano `id()` come le successive. Database esistenti non toccati (`tableCreate` agisce solo se la tabella manca). **Da verificare in produzione** lo schema reale di `profiles` |
| D-11 | **Critica** | `php artisan migrate` su MySQL vuoto falliva: (1) `->after('title')` dentro `CREATE TABLE events`; (2) migrazione `Activity/…/2026_02_13_171410_fix_causer_id_to_uuid.php` **vuota (0 byte)**, committata in `c6b3499c5`; (3) `organizer_id ->after('user_id')` prima che `user_id` esista | Run locale delle migrazioni | ✔ tutte e tre corrette; la migrazione Activity è ripristinata dalla copia in `_bak/` |
| D-12 | Alta | Contenuti CMS duplicati: due sezioni con slug `header` (`1.json`, `header.json`) e due `footer` → `Page::sole()` lancia `MultipleRecordsFoundException` e **ogni pagina con il layout app va in 500**. Inoltre 171 sezioni `test-section` e 7 pagine Faker (`1…8.json`) scritte dai test e committate | `config/local/laravelpizza/database/content/` | ✔ rimossi i duplicati vecchi (2025) e i file generati dai test. ⏳ `Cms/tests/Feature/PageManagementBusinessLogicTest.php` scrive ancora nei JSON reali |
| D-13 | Media | 55 file PHP vuoti (0 byte), tra cui `Notify/app/Console/Commands/CleanupNotificationLogsCommand.php`, `Notify/app/Http/Controllers/NotificationTrackingController.php`, factory e seeder in `Cms/database/Factories` e `Seeders` | `find -size 0` | ⏳ verificare caso per caso con la storia Git (probabile troncamento nello stesso sync di D-11) |
| D-09 | Info | Database SQLite committati (`laravel/database/*.sqlite`): contengono solo dati di test (440 utenti `@example.test`) | ispezione in sola lettura | ⏳ igiene del repo |

### Backup, restore, migrazioni reversibili

Nel repository non ci sono procedure di backup o restore né runbook. Le migrazioni Xot usano `tableCreate`/`tableUpdate` idempotenti (`hasTable`/`hasColumn`): ripetibili, ma i `down()` non sono stati verificati.
