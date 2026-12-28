---
title: "Audit di test, CI e operatività"
type: audit
area: test-ci
issue: 608
created: 2026-12-26
updated: 2026-12-26
---

# Audit di test, CI e operatività

Ambito: suite `Project` (`laravel/Modules/Meetup/tests`, quella che blocca la CI), workflow in `.github/workflows`, ultimi run di GitHub Actions, [`../deploy/runbook.md`](../deploy/runbook.md) confrontato con il codice, PRD (FR-1…FR-21), story e manuale utente.

## Esito dei test (26/12/2026)

| Esecuzione | Esito |
|---|---|
| `pest --testsuite=Project` senza MySQL | 470 falliti per `Connection refused`: la suite richiede un MySQL migrato (`.env.testing` punta a `127.0.0.1:3306`) |
| Stessa suite con MySQL 8 migrato da vuoto | 482 passati (1 614 asserzioni), anche in ordine casuale |
| CI del 23/12 su `dev` | Tests, PHPStan, build del tema verdi; **Pint rosso** da un mese (file dei moduli condivisi) |

## Suite Xot (#621, 27/12/2026)

Da 110 fallimenti a 0, nessun test che scrive file versionati (metatag.php, password.php, laravel/Xot). Cause e
decisioni: [`docs/quality/test-xot-cause.md`](../quality/test-xot-cause.md). Il debito delle copie dei moduli e'
dichiarato in [`docs/quality/governance-baseline.json`](../quality/governance-baseline.json) e puo' solo scendere.
Ancora rosse (preesistenti, fuori da #621): suite Tenant (176) e User (78).

## Problemi e stato

| # | Impatto | Problema | Stato |
|---|---|---|---|
| 1 | Alto | CI rossa solo per Pint da un mese: il segnale non vuol più dire niente | corretto in `2cc553cc5` |
| 2 | Alto | Funzioni dell'organizzatore senza test: capienza obbligatoria, eliminazione con iscritti (regressione del conteggio a 0), CSV, bozza → pubblicato | corretto in `ad9be8985` (`EventLifecycleTest`) |
| 3 | Alto | Capitoli del manuale utente cancellati (`39624309f`): restavano solo i PDF | corretto in `9d9f13776` (recuperati, verificati sul codice, PDF rigenerati) |
| 4 | Medio | FR-3 dashboard: i test contano le card, non i valori; un test crea `event_user` a mano | aperto |
| 5 | Medio | Nessun test di concorrenza sull'ultimo posto | corretto in `ad9be8985` (due processi) |
| 6 | Medio | `SeedEventsTest` lasciava 6 eventi nel DB e dipendeva da dati fissi | corretto in `ad9be8985` e `043a2ba97` |
| 7 | Medio | Operatività: nessun controllo della coda e del DB utenti, nessuna pulizia pianificata, log senza rotazione, backup solo descritti | corretto in `e7a14c8b1` (QueueCheck, DatabaseCheck su `user`, `LOG_STACK=daily`, prune pianificati); **backup automatico aperto** |
| 8 | Medio | Workflow inutili o rischiosi: `quality.yml` morto, `sync-remote-repo.yml` rosso ogni notte (secret mancante), `fetch-metadata@latest`, dependabot su `/`, stale che chiude il backlog, Node 20 | corretto in `d6702c48f`, salvo `sync-remote-repo.yml` (serve il secret `BASHSCRIPTS_TOKEN`) |
| 9 | Medio | `composer test` non corrisponde alla CI e manca uno script che prepari il DB di test | aperto |
| 10 | Basso | Test duplicati o deboli (14 di sola istanziazione, 3 `expect(true)`) | aperto |
| 11 | Basso | File morti nei test (`EnsuresMeetupDatabaseSchema.php.old`, `RegisterTypeWidgetTest.php.broken`) | aperto |
| 12 | Basso | CI lenta: job "Shared module suites" 33–40 minuti, `xdebug` senza coverage | aperto |
| 13 | Basso | 31 tabelle con più migrazioni `create_*` | aperto (vedi [database.md](database.md) P-08) |
| 14 | Basso | Tutte le 29 story in `review` dall'11/11, nessuna code review BMAD | aperto |
| 15 | Basso | `.env.testing` tracciato con `APP_KEY` reale | aperto |

## Copertura dei requisiti (PRD)

- **Coperti**: FR-5/6 liste, FR-7 dettaglio, FR-8 filtri, FR-9 iscrizione, FR-11 sovra-iscrizione (anche in concorrenza), FR-14 aggiornamento senza deploy, FR-15/16 lingue, FR-18 cookie, FR-20 SEO, FR-21 JSON-LD; dal 26/12 anche FR-1 (capienza, eliminazione, bozza → pubblicato) e FR-4 (download CSV).
- **Parziali**: FR-2 (creazione e modifica dal pannello), FR-10 (data e sede nel corpo dell'email), FR-12, FR-17.
- **Scoperti**: FR-3 (valori della dashboard), FR-13 (ogni vista citata dai JSON esiste), FR-19 (WCAG solo con `npm run a11y` manuale); flusso amministratore "dare e togliere il ruolo" (manuale 4.2); scheduler e `/up`.

Test proposti, in ordine: valori della dashboard, scheduler e health check, contenuto dell'email di conferma, assegnazione del ruolo dal pannello, pulsante dell'assistente con e senza chiave AI, integrità delle viste dei blocchi CMS, posti liberi esatti nel dettaglio.

## Verificato e a posto

- 482/482 verdi in locale e in CI, anche in ordine casuale; nessun `skip`/`only`/`todo` ingiustificato.
- Isolamento con `DatabaseTransactions` su `mysql`, `user`, `meetup`; date da `now()`.
- Test feature veri sui flussi principali (iscrizione rapida, sold out, annullamento, profilo, cancellazione account, reset password, contatti, MCP, assistente, token, SEO, cookie, https).
- `ci.yml`: push e PR verso `dev`, `migrate` su DB vuoto a ogni run, `pest --testsuite=Project` senza `|| true`, PHPStan, Pint, build del tema.
- Runbook coerente col codice (`/up`, health check, scheduler, comandi `user:super-admin` e `meetup:send-reminders`, notifiche in coda).

## Conoscenza e confidenza

- **Conoscenza del perimetro: 75%** (letti tutti gli 80 file della suite Project, i workflow, il runbook, il PRD, lo sprint e il manuale; non letti riga per riga i test dei moduli condivisi).
- **Confidenza: 85%** (alta su esiti, cause dei fallimenti CI, duplicati e workflow; circa 70% sui "test mancanti" che potrebbero essere coperti indirettamente da altri moduli).

## Copertura dei moduli condivisi

Elenco e piano della copertura dei moduli condivisi, misurata in CI senza bloccare: [test-coverage.md](test-coverage.md).
