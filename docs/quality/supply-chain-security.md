---
title: "Sicurezza della filiera: workflow, dipendenze, CodeQL e Scorecard"
type: guide
created: 2026-12-28
updated: 2026-12-28
---

# Sicurezza della filiera

Come sono protetti i workflow GitHub e le dipendenze, e perché. Verifica automatica: [OpenSSF Scorecard](https://securityscorecards.dev/viewer/?uri=github.com/laraxot/laravelpizza.com) a ogni push.

## Regole per i workflow

1. **Permessi minimi.** In testa al file `permissions: contents: read`; un permesso di scrittura si dà solo al job che lo usa. Un'action compromessa in un job di test non può così scrivere nel repository.
2. **Action fissate per hash**, con la versione nel commento: `uses: actions/checkout@<sha> # v7`. Un tag si può spostare su codice diverso, un hash no. Dependabot aggiorna hash e commento.
3. **Nessun dato esterno dentro `run:`** (titoli di issue, nomi di branch): si passa da `env:`.

Per l'hash di un tag annotato serve la riga con `^{}`: `git ls-remote https://github.com/<owner>/<repo> 'refs/tags/v2*'`.

## CodeQL

`.github/workflows/codeql.yml` analizza JavaScript e workflow. CodeQL non supporta PHP: per il PHP restano PHPStan livello 10 e la revisione. Sono esclusi i file minificati e gli asset compilati.

## Dipendenze

| Lockfile | Stato il 28/12/2026 |
|---|---|
| `package-lock.json` (radice), `laravel/`, `laravel/Modules/Geo/`, `laravel/Themes/Meetup/` e il suo `resources/html/` | 0 vulnerabilità note (prima 54, di cui 10 critiche) |
| `laravel/composer.lock` | 1 media: `tecnickcom/tcpdf`, bloccata da `html2pdf` (story [7.15](../stories/7-15-qualita-test-e-dipendenze.md)) |

`laravel/Themes/Meetup/package.json` forza `postcss-selector-parser` 6.1.6 dentro `@tailwindcss/typography` con `overrides`, perché il plugin dichiara una versione vulnerabile. Si toglie quando il plugin si aggiorna.

**Il lockfile PHP vale solo con due install su una copia nuova.** Al primo `composer install` con `vendor/` vuota, `composer-merge-plugin` ricalcola le dipendenze e riscrive `composer.lock`: la CI provava versioni diverse da quelle dichiarate. Ora CI, `composer setup` e [runbook](../deploy/runbook.md) installano prima con `--no-plugins`, e la CI fallisce se il lockfile cambia (story [7.18](../stories/7-18-audit-back-office-sicurezza.md)).

Controllo: `npm audit --package-lock-only` in ogni cartella, `composer audit --locked` in `laravel/`.

## Risultati Scorecard ancora aperti

| Controllo | Perché | Cosa serve |
|---|---|---|
| Branch-Protection | `dev` non è protetto | impostazione GitHub: vietare force push e cancellazione (i push diretti restano possibili) |
| Code-Review | i maintainer pubblicano direttamente su `dev` | scelta di progetto, resta a 0 |
| Pinned-Dependencies | immagini Docker di `laravel/docker/`, `npm install -g` nei workflow di rilascio, script in `Modules/Geo/docs` | fissare le versioni o togliere i file non usati |
| Fuzzing, CII-Best-Practices | non attivi | facoltativi; il badge OpenSSF si chiede a mano |

I workflow `release.yml`, `semantic-release.yml`, `module-release.yml` e `commit-lint.yml` partono solo su `main` o `master`, rami che non esistono: oggi non girano mai. Da decidere se toglierli.
