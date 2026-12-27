# Story 7.9: Audit completo del progetto e correzioni

Status: review

## Story

As a manutentore di LaravelPizza (persona o agente AI),
I want un audit completo e verificabile di architettura, database, sicurezza, test/CI, front office e documentazione, con le correzioni ad alto valore già applicate,
so that so dove il progetto è solido, cosa resta da correggere e con quale confidenza, senza dover ricostruire tutto da capo a ogni sessione.

Issue: laraxot/laravelpizza.com#608. Second brain: [`docs/audit/README.md`](../audit/README.md).

## Acceptance Criteria

1. Un report per area in `docs/audit/` (architettura, database, sicurezza, test e CI, front office, documentazione), ognuno con problemi ordinati per impatto, prova ripetibile, stato della correzione, cose verificate e a posto, livello di conoscenza e confidenza.
2. `docs/audit/README.md` riassume conoscenza, confidenza e stato per area e le priorità aperte.
3. Le correzioni di dati, operatività, CI e front office sono committate con `Refs #608` e la suite `Project` resta verde.
4. Documentazione riorganizzata secondo le decisioni del proprietario: `docs/` alla radice solo per il progetto (con indice), al massimo 100 `.md` per cartella senza digest, un solo indice `README.md` per cartella, nessuna coppia di nomi che differisce solo per le maiuscole, nomi minuscolo-con-trattini senza date.
5. Le story BMAD stanno in `docs/stories/` (con `sprint-status.yaml`), la configurazione BMAD punta lì e `_bmad-output/README.md` lo spiega.
6. Il manuale utente del tema ha di nuovo i capitoli `.md` (IT ed EN), verificati contro il codice, e i PDF rigenerati.
7. `CLAUDE.md`, `README.md` e `AGENTS.md` non contraddicono il codice e non puntano a file assenti; nessun `@see` rotto in `laravel/Modules/Meetup`, `laravel/Themes/Meetup`, `laravel/app`.
8. Una GitHub Action (niente hook git) controlla nomi, tetto di 100 `.md` e indici delle cartelle docs, e passa.

## Tasks / Subtasks

- [x] Audit in sola lettura delle sei aree, con script ripetibili (`docs/audit/*.md`)
- [x] Correzioni dati e operatività: migrazione AI su SQLite, cancellazione account unica, import eventi, indice composto, health check di coda e DB utenti, log giornalieri, prune pianificati (`ce6aafa44`, `ba11dd957`, `3ea837db9`, `fa3d72dd5`, `e7a14c8b1`)
- [x] CI: Pint verde, workflow morti o rischiosi corretti, output di test e `.env` inutili tolti da git (`2cc553cc5`, `d6702c48f`, `289523503`)
- [x] Test: capienza, eliminazione con iscritti, CSV, bozza → pubblicato, ultimo posto conteso, `SeedEventsTest` pulito (`ad9be8985`, `043a2ba97`)
- [x] Front office: header/footer, menu mobile, `app.js`, contrasti, stato dell'evento, registrazione, accessibilità, viste morte (`defb11d26`)
- [x] Docs: coppie di maiuscole fuse (`850af3b6d`)
- [x] Docs: `docs/` svuotata e riordinata per argomento con mappa dei file tolti (`c2e8c8e62`)
- [x] Story in `docs/stories/`, config BMAD aggiornata, cartelle di `_bmad-output` senza date (`d98b4c352`)
- [x] Manuale del tema recuperato, verificato e PDF rigenerati (`9d9f13776`)
- [x] `CLAUDE.md`, `README.md`, `AGENTS.md`, `@see` rotti; digest di Meetup e tema ridotti a pagine per argomento (`851bb48ad`)
- [x] Digest di Cms, User e Xot ridotti a pagine per argomento (`effe6e6fd`)
- [x] GitHub Action `docs-conventions.yml` con script in `.github/scripts/` (`b3c9a616c`)
- [x] Report di audit in `docs/audit/` e questa story
- [x] Sicurezza #1 e #2: token MCP solo con email verificata, revoca token e sessioni al reset/cambio password (98b26eaef); dipendenze da 27 pacchetti con advisory a 1 (0b94f486c, ec0b9dfa1; resta tecnickcom/tcpdf, serve la 7.x)
- [ ] Database P-01 (connessione `user`) e P-04 (anonimizzazione completa)
- [x] Sicurezza #3-#7: upload solo JPEG/PNG/WebP (SafeImageUpload), limiti su verifica e password dimenticata, politica password unica, AuthenticateSession, iscrizione rapida senza account cancellati
- [ ] Policy per organizzatori (solo i propri eventi?): decisione del proprietario
- [x] Password grant di Passport: non usato, spento per tenant (story 7-13, #619)
- [ ] Backup automatico, codice morto di Meetup, header/footer guidati dal CMS
- [ ] Digest dei moduli fuori perimetro (AI, Activity, Gdpr, Geo, Job, Lang, Media, Notify, Rating, Tenant, UI) e 85 story in `*/docs/bmad/stories/`
- [ ] Schermate italiane mancanti del manuale (`v01-home`, `p10-menu-utente`, `p14-password-dimenticata`)
- [ ] Code review BMAD delle story 1-x…7-x in `review`

## Dev Agent Record

### Numeri della documentazione (prima → dopo)

- `.md` in `docs/`: 7 260 → 691; file nella radice di `docs/`: 4 882 → 3.
- Cartelle con più di 100 `.md`: 4 → 0 (la più piena ne ha 81).
- Coppie che differiscono solo per le maiuscole: 57 → 0; `.md` vuoti: 458 → 0.
- Link relativi rotti: `docs/` 11 939 → 0; modulo Meetup 109 → 0; tema Meetup 319 → 3 (verso `bashscripts/`); in tutte le aree 22 069 → 5 973 (moduli fuori perimetro).
- `@see` verso `.md` rotti: Meetup/tema/`app` 3 → 0; Cms 7 → 2; User 100 → 28.

### Scelte e limiti

- In `docs/` sono rimaste le pagine che parlano di LaravelPizza; quelle di altri progetti, le note Laraxot generiche (import di massa `13d1e8a38`), le copie e i file vuoti sono tolti e elencati in `docs/audit/docs-removal-map.csv`. La classificazione è per parole chiave: un file tolto per errore si recupera con `git show 043a2ba97:<percorso>`.
- Le pagine storiche tenute non sono state rilette una per una: gli indici lo dicono ("se contraddice il codice, vale il codice").
- I digest contenevano pagine troncate: sono state ripristinate dalla storia git le versioni intere, non il testo del digest.
- Manuale: le password di reset e di cambio dal profilo oggi accettano 8 caratteri (sicurezza #7); il manuale indica la regola completa, che vale per la registrazione.

### Verifiche

- `python3 .github/scripts/check-docs-conventions.py .`: nessuna violazione.
- Link relativi dei `.md` toccati: 0 rotti (`audit-scripts/links.py`), salvo i 3 verso `bashscripts/` nel tema.
- `see.sh` su Meetup, tema e `app`: 0 rotti su 29.
- Suite `Project` con MySQL (`DB_DATABASE=laravelpizza_data_test`): filtro `Theme` 7/7 verdi, `Unit/Architecture` 9/9; suite intera 537 passati e 9 falliti, tutti `TestCase::livewire()` non definito in `EventLifecycleTest` e `OrganizerPanelTest`: falliscono uguali sul commit di partenza `043a2ba97` con lo stesso `vendor` (helper Livewire di Pest assente), non dipendono dalle docs.

### Chiusura (2026-12-26)

Unito su `dev`: 076fd63c7 (dati, operatività, CI), b5e7dfb34 (front office), 98b26eaef (sicurezza), 0b94f486c + ec0b9dfa1 (dipendenze), 64ccc5364 (documentazione).
Verifica sull'insieme: suite Project 557 passati (erano 482), PHPStan Modules 0 errori (erano 28), `pint --test` pulito (la CI era rossa da un mese), Action delle convenzioni docs verde (3.738 file in 446 cartelle, la più piena 82), PHPMD e PHPInsights sui file nuovi.
Moduli condivisi e tema: modifiche portate nei loro repository (`laraxot/module_*_fila5`, `theme_meetup_fila5`) con merge analizzato dei file divergenti.
