---
title: "Audit di LaravelPizza: il second brain del progetto"
type: index
document_type: index
issue: 608
created: 2026-12-26
updated: 2026-12-28
---

# Audit di LaravelPizza: il second brain del progetto

Questa cartella è il punto di partenza per chi (persona o agente AI) deve capire **lo stato reale del progetto**: cosa funziona, cosa è rotto, cosa è già stato corretto e con quale sicurezza lo sappiamo. Nasce dall'audit completo dell'issue #608 (26/12/2026, story [7-9](../stories/7-9-audit-completo-e-correzioni.md)). Ogni affermazione dei report ha una prova ripetibile (file:riga, comando, commit).

Come usarla: prima di lavorare su un'area leggi il suo report; quando correggi un punto, aggiorna la colonna "Stato" del report e la tabella qui sotto nello stesso commit.

## Report per area

| Area | Report | Conoscenza | Confidenza | Stato delle correzioni |
|---|---|---:|---:|---|
| Architettura e qualità del codice | [architettura.md](architettura.md) | 70% | 90% (verificato) / 65% (probabile) | 4 punti corretti su 20 (output tracciati, viste morte, provider morti, `@see` del perimetro); aperti codice morto Meetup, header/footer non CMS-driven, doppie implementazioni auth, contenuti di altri progetti nei moduli |
| Database e modelli | [database.md](database.md) | ~75% | ~88% | 7 su 19 corretti (migrazione AI su SQLite, cancellazione account unica, promemoria, import, build-test-sqlite, indice composto, file sqlite); connessione `user` su SQLite corretta (story 8-1); aperti anonimizzazione completa, FK, migrazioni `create_*` duplicate |
| Sicurezza | [sicurezza.md](sicurezza.md) | ~80% | ~85% | 10 su 14 corretti (98b26eaef, 0b94f486c): i due "Alta" chiusi (token MCP solo con email verificata e revoca al reset; dipendenze da 27 pacchetti con advisory a 1, resta tecnickcom/tcpdf), upload SVG, limiti email, politica password, sessioni; aperti policy per organizzatori e limiti del modulo AI; password grant di Passport spento (story 7-13) |
| Test, CI e operatività | [test-e-ci.md](test-e-ci.md) | 75% | 85% | 7 su 15 corretti (CI verde, test organizzatore e concorrenza, SeedEventsTest, health check e prune, workflow, manuale); aperti backup automatico, valori della dashboard, script del DB di test, story tutte in `review` |
| Front office (UX, accessibilità, i18n) | [front-office.md](front-office.md) | 75% | 85% | tutti gli A e quasi tutti i B corretti (`defb11d26`); aperti privacy dell'assistente AI, `fallback_locale`, pulizie C |
| Front office, misure dal vivo | [front-office-verifica-dal-vivo.md](front-office-verifica-dal-vivo.md) | 90% | 95% (corretti) / 70% (prestazioni reali) | story [7-17](../stories/7-17-audit-dal-vivo-front-office.md) (#626): 19 problemi corretti (host falsi, JavaScript non compresso, pagine `noindex` in 4 lingue, focus, contrasti, traduzioni); aperti fornitore AI nella privacy, testi legali in 4 lingue, CSP degli script, lettori di schermo veri |
| UI/UX del front office (redesign) | [ui-ux-front-office.md](ui-ux-front-office.md) | ~85% | ~85% | story [7-10](../stories/7-10-ui-ux-front-office.md): voto impeccable 11/20 → 18/20; aperti foto vere degli incontri, Livewire sulle pagine statiche, registrazione corta e redirect `/my-events` e `/profile` fatti in story [7-13](../stories/7-13-registrazione-e-account.md) |
| Back office (Filament, UI/UX) | [ui-ux-back-office.md](ui-ux-back-office.md) | 85% | 85% | story [7-11](../stories/7-11-filament-back-office.md) (#617): scritture di lingua a runtime fermate, hub `/admin`, pannelli e pagine per tenant, menu Utenti, area organizzatori (tab, modulo a due colonne, dashboard, notifiche), marchio; Nielsen Meetup 27→34/40, pannelli tecnici 14→23/40; aperti moduli relatori/sponsor/sedi, stati vuoti e pagine interne dei pannelli tecnici |
| Pagine interne dei pannelli tecnici | [ui-ux-back-office-pagine-interne.md](ui-ux-back-office-pagine-interne.md) | 85% | 85% | story [7-14](../stories/7-14-pannelli-tecnici-pagine-interne.md) (#620): sei pagine in 500/404 corrette, registri di Activity in sola lettura, default XotBase per elenchi, moduli e schede, etichette tradotte, smoke test di 8 pannelli; Nielsen per pannello da 12-22/40 a 25-30/40; aperti pagine custom di Job, alcune colonne, factory dei moduli |
| Back office (permessi, utenti, registro) | [back-office-sicurezza.md](back-office-sicurezza.md) | ~80% | ~85% | story [7-18](../stories/7-18-audit-back-office-sicurezza.md) (#627): 12 problemi corretti su 19 (super-admin assegnabile da `user::admin`, utenti non attivi che entravano, "Disattiva" che cancellava, policy vuote, registro); aperti verifica in due passaggi, password scaduta, registro eliminabile |
| Documentazione | [documentazione.md](documentazione.md) | 90% (numeri) / 40% (contenuto storico) | 85% | riorganizzazione fatta: `docs/` da 7 260 a 691 `.md`, 0 cartelle oltre 100, 0 coppie di maiuscole, 0 link rotti in `docs/`, manuale ripristinato, Action di controllo; aperti digest dei moduli fuori perimetro; prompt di `bashscripts` allineati (laraxot/bashscripts_fila5#61) |
| Candidatura open source | [../claude-for-open-source-eligibility.md](../claude-for-open-source-eligibility.md) | 90% | 85% | story [8-1](../stories/8-1-candidatura-claude-for-open-source.md): installazione da zero riparata, workflow e dipendenze messi in sicurezza ([dettagli](../quality/supply-chain-security.md)), guida riscritta; aperti prove di uso reale, protezione di `dev`, 15 contributor esterni |

**Conoscenza complessiva del progetto: ~75%. Confidenza complessiva: ~85%.** Le zone meno note sono i moduli condivisi in profondità (User, Cms, Notify), il comportamento mobile reale (non provato in un browser) e la configurazione di produzione.

## Priorità aperte (in ordine)

1. **Sicurezza #1 e #2**: `verified` per token e MCP, revoca dei token al reset password; `composer update` di Filament, symfony/http-foundation, medialibrary, power-joins, guzzle e `composer audit` in CI.
2. **Database P-04**: anonimizzazione completa e idempotente con purge pianificato.
3. **Sicurezza #3-#7**: niente SVG nelle copertine, policy degli organizzatori (decisione di prodotto), limiti sulle email Livewire, `AuthenticateSession`, `Password::defaults()` ovunque.
4. **Back office**: verifica in due passaggi per gli amministratori (decisione di prodotto) e password scaduta o temporanea.
5. **Operatività**: backup automatico fuori dal server e prova di ripristino.
6. **Architettura**: codice morto di Meetup, header e footer guidati dal CMS, chiave post-login unica, icone SVG in file con test di guardia.
7. **Docs**: digest dei moduli fuori perimetro, 85 story in `*/docs/bmad/stories/`, prompt condivisi di `bashscripts`.

## Altri documenti in questa cartella

| Documento | Contenuto |
|---|---|
| [docs-removal-map.csv](docs-removal-map.csv) | ogni file tolto da `docs/` nella pulizia del 26/12, con motivo e sostituto; recupero con `git show 043a2ba97:<percorso>` |
| [risk-register.md](risk-register.md) | registro dei rischi trasversali (citato da `.github/workflows/ci.yml`) |
| [test-coverage.md](test-coverage.md) | copertura dei moduli condivisi misurata in CI (citato da `.github/workflows/ci.yml`) |
| [functional-coverage.md](functional-coverage.md) | copertura dei requisiti al ciclo 3 (5/11/2026) |
| [completion-roadmap.md](completion-roadmap.md) | backlog unico del 5/11/2026 (gap, debito, miglioramenti) |
| [architecture-overview.md](architecture-overview.md), [module-inventory.md](module-inventory.md), [project-overview.md](project-overview.md) | vista d'insieme, inventario dei moduli e panoramica del 5/11/2026 |
| [git-repository-object-report.md](git-repository-object-report.md) | peso degli oggetti nel repository git |
