---
title: "Audit della documentazione"
type: audit
area: documentazione
issue: 608
created: 2026-12-26
updated: 2026-12-26
---

# Audit della documentazione

Ambito: `docs/`, `laravel/Modules/*/docs`, `laravel/Themes/Meetup/docs`, `_bmad-output`, file `.md` della radice. Metodo: script ripetibili (nomi, duplicati md5, coppie di maiuscole, link relativi rotti, `@see` verso `.md`), lettura a campione dei documenti chiave, confronto con il codice.

## Numeri prima e dopo la riorganizzazione (story [7-9](../stories/7-9-audit-completo-e-correzioni.md))

| Misura | Prima (`043a2ba97`) | Dopo |
|---|---:|---:|
| `.md` in `docs/` | 7 260 | 691 |
| file direttamente nella radice di `docs/` | 4 882 | 3 (`README.md`, `contributing.md`, `claude-for-open-source-eligibility.md`) |
| `.md` in tutte le cartelle docs | 8 794 | 2 389 |
| cartelle con più di 100 `.md` | 4 (`docs/` 4 702, `docs/_integration`, `docs/-integration`, `docs/filament`) | 0 (la più piena: `laravel/Modules/Meetup/docs`, 81) |
| coppie che differiscono solo per le maiuscole | 57 | 0 |
| copie esatte ridondanti di `.md` | ~1 100 | ~50, solo nei moduli fuori perimetro |
| `.md` vuoti (≤2 byte) | 458 | 0 |
| link relativi rotti in `docs/` | 11 939 su 17 270 | 0 |
| link rotti in `laravel/Modules/Meetup/docs` / `laravel/Themes/Meetup/docs` | 109 / 319 | 0 / 3 (verso `bashscripts/`, risolvibili col clone affiancato) |
| link rotti in tutte le aree | 22 069 su 29 451 | 5 973 su 9 580 (moduli fuori perimetro: User, Cms, Notify, Lang…) |
| `@see` rotti in Meetup, tema e `app/` | 3 su 29 | 0 su 29 |
| `@see` rotti in Cms / User | 7 / 100 | 2 / 28 |

## Problemi e stato

| # | Problema | Stato |
|---|---|---|
| P1 | `docs/` era un import di massa (commit `13d1e8a38`) con contenuti di altri progetti (pazienti, dottori, PTV, Fixcity, `themes/one`), 4 indici concorrenti, cartelle ricorsive di backup | corretto in `c2e8c8e62`: ciò che riguarda LaravelPizza resta, per argomento e con indice; il resto è tolto ed elencato in [docs-removal-map.csv](docs-removal-map.csv) |
| P2 | `AGENTS.md` con 21 link su 22 verso `.agents/` (git-ignorato); `CLAUDE.md` con 22 percorsi inesistenti | corretto in `851bb48ad` |
| P3 | Capitoli 01-04 del manuale del tema cancellati in `39624309f` | corretto in `9d9f13776` (recuperati, verificati, PDF rigenerati) |
| P4 | Tetto di 100 rispettato concatenando pagine in `digests/` (contratti e story citati dal codice compresi) | corretto per Meetup, tema, Cms, User, Xot (`851bb48ad`, `effe6e6fd`); digest ancora presenti in AI, Activity, Gdpr, Geo, Job, Lang, Media, Notify, Rating, Tenant, UI |
| P5 | 57 coppie README.md/readme.md, CHANGELOG/changelog, AGENTS/agents, INDEX/index, `.MD` | corretto in `850af3b6d` (contenuti fusi nel nome canonico) |
| P6 | Documenti che contraddicono il codice: Laravel 12 (è 13), layout nella cartella sbagliata, branch feature invece di "solo dev" | corretto in `CLAUDE.md` e `README.md`; le pagine storiche di `docs/` restano con l'avviso "se contraddice il codice vale il codice" |
| P7 | Story BMAD in tre posti | registro ufficiale `docs/stories/` (`d98b4c352`); restano 85 story in `*/docs/bmad/stories/` dei moduli |
| P8 | Contraddizioni nei prompt condivisi di `bashscripts` (strumenti di qualità, eccezioni di maiuscole, indice di cartella, manuale, agnosticità) | aperto: repository separato, fuori da questa story |
| P9 | Nomi: maiuscole, date, underscore, nomi mutilati (`*-sumy.md`, `seo-keting-plan.md`), cartelle con date in `_bmad-output` | corretto nelle aree toccate; la GitHub Action [`docs-conventions.yml`](../../.github/workflows/docs-conventions.yml) li controlla su tutte le cartelle docs |
| P10 | 75% dei link interni rotti | vedi tabella; i link già rotti nei file toccati sono ridotti a testo |
| P11 | `@see` rotti in Meetup/tema (`ThemeIntegrityTest`) | corretto: ripristinata `laravel/Modules/Xot/docs/lessons/module-sync-merge-conflicts.md` |
| P12 | Cartelle senza indice o con più indici; doppioni fra modulo e tema Meetup | indici unici `README.md` in `docs/`, tema e modulo Meetup; doppioni esatti tolti |
| P13 | Storia appiattita, commit "." | da evitare: ogni commit con prefisso convenzionale e `Refs #N` |

## Decisioni del proprietario applicate

1. `docs/` alla radice: sposta e pulisci.
2. Al massimo 100 `.md` per cartella, mai digest.
3. Indice di cartella `README.md`; `changelog.md` minuscolo.
4. Story in `docs/stories/`, `_bmad-output` solo per gli artefatti di pianificazione.
5. Manuale del tema recuperato dalla storia e verificato.
6. Nessun hook git: controlli in GitHub Actions.

## Conoscenza e confidenza

| Aspetto | Valore | Criterio |
|---|---:|---|
| Stato quantitativo delle docs | 90% | script deterministici, rilanciati prima e dopo |
| Classificazione "LaravelPizza / altro progetto / generico" dei file tolti | 75% | per parole chiave nel contenuto e nel percorso; i file tolti sono recuperabili dalla mappa |
| Correttezza del contenuto delle pagine storiche tenute | 40% | non rilette una per una: sono marcate come storiche |
| Manuale utente del tema | 85% | ogni etichetta in grassetto confrontata con viste e traduzioni; mancano 3 screenshot italiani |
