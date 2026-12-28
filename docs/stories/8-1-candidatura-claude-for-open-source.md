# Story 8.1: Repository pronto per la candidatura a Claude for Open Source

Status: review

## Story

As a maintainer che si candida a Claude for Open Source,
I want che il repository dimostri qualità reale e che chi arriva da fuori riesca a installarlo e a contribuire,
so that la domanda si regga su fatti verificabili e cresca il numero di contributor esterni.

Bando confermato da Marco il 28/12/2026. Requisiti, stato e bozza: [`docs/claude-for-open-source-eligibility.md`](../claude-for-open-source-eligibility.md).
Issue di riferimento: laraxot/laravelpizza.com#608.

## Acceptance Criteria

1. Requisiti e soglie presi dal regolamento ufficiale, stato misurato senza bot né membri dell'organizzazione.
2. Un clone pulito parte con `.env.example` così com'è, senza MySQL, e il sito risponde 200.
3. Workflow con permessi minimi e action fissate per hash; analisi statica di sicurezza attiva.
4. Nessuna vulnerabilità npm nota nei lockfile; nessun account reale nei file versionati.
5. Guida per contribuire, README e modelli delle issue corrispondono al progetto reale (meetup, ramo `dev`).
6. Bozza di candidatura sotto le 500 parole, senza affermazioni non verificate.

## Tasks / Subtasks

- [x] AC1: playbook riscritto; `.github/scripts/claude-oss-eligibility-check.sh` pagina le PR e scarta bot e membri
- [x] AC2: `config/database.php` senza connessione `user` MySQL quando `DB_CONNECTION=sqlite`, `APP_URL` del tenant in
  `.env.example`, seeder Meetup nell'autoload, `composer setup` completo; test `Modules/Meetup/tests/Unit/App/SqliteSetupTest.php`
- [x] AC3: 14 workflow aggiornati, `codeql.yml` nuovo; [`docs/quality/supply-chain-security.md`](../quality/supply-chain-security.md)
- [x] AC4: cinque lockfile npm aggiornati; account e sessione tolti da `laravel/database/database.sqlite`
- [x] AC5: `CONTRIBUTING.md` e `docs/contributing.md` riscritti in inglese, README con introduzione in inglese
- [x] AC6: bozza nel playbook
- [ ] Prove di uso reale nella bozza (solo chi si candida le conosce)
- [ ] Impostazioni GitHub: protezione di `dev`, segnalazione privata delle vulnerabilità, descrizione del repository
- [ ] Issue `good first issue` nuove: le 5 aperte non bastano per una serata di contribuzione

## Dev Agent Record

### Cause

- Installazione: `connections.user` fissa su MySQL (audit P-01) fermava `migrate` alla prima tabella utenti;
  `APP_URL=http://localhost` sceglieva una configurazione senza pagine (404); `MeetupDatabaseSeeder` esisteva ma il suo
  namespace mancava nell'autoload del modulo, quindi `module:seed Meetup` rispondeva "has no seeder".
- La guida per contribuire descriveva un negozio di pizze (ordini, carrello) e il ramo `master`, che non esiste.
- `laravel/database/database.sqlite` conteneva un account reale con hash della password. Resta nella storia git: quella
  password va cambiata ovunque sia stata riusata.

### Verifica

Clone pulito in un container PHP 8.4: chiave, migrazioni su SQLite, seeder, `/it`, `/it/events`, `/en`, login e
registrazione a 200, `user:super-admin` funzionante. Suite `Project` su MySQL 8: 669 test superati. Build del tema
riuscita con i lockfile nuovi. Pint pulito sui file toccati.
