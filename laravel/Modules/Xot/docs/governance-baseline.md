---
title: "Debito di governance dichiarato dal progetto ospite"
type: decision
module: Xot
issue: "laraxot/laravelpizza.com#621"
---

# Debito di governance dichiarato dal progetto ospite

I test di governance di Xot (`tests/Architecture`, `tests/Unit/Architecture`, `tests/Unit/Docs`,
`tests/Unit/Filament/*Test.php` sulle regole XotBase, `EveryModuleHasSettingPageTest`...) controllano **tutti** i moduli
del progetto in cui girano. I moduli sono repository condivisi (`module_*_fila5`): quando la copia di un progetto e'
indietro, le violazioni sono debito di quel progetto, non del modulo Xot.

Prima i test contenevano liste e soglie misurate in un progetto (cicli tra moduli, `TRAIT_SHADOWING_BASELINE`,
`DOCS_CHAT_MARKDOWN_CEILING`...) e fallivano negli altri: in un progetto ospite 110 fallimenti, quasi tutti per questo.

## Decisione

`Modules\Xot\Tests\Support\GovernanceBaseline` legge `docs/quality/governance-baseline.json` alla radice del
repository ospite:

- `rules.<regola>.entries`: le violazioni ammesse, voce per voce, con `reason`.
  `GovernanceBaseline::assertWithin($regola, $trovate)` fallisce per ogni violazione **nuova** e per ogni voce
  **risolta** ancora elencata: il debito puo' solo scendere.
- `ceilings.<regola>.value`: soglie numeriche del progetto (tetti a conteggio, minimi di copertura delle guardie),
  lette con `GovernanceBaseline::number($regola, $default)`.
- Senza il file valgono i default scritti nei test (di solito zero): gli altri progetti non cambiano comportamento.

Il file sta nel progetto, non nel modulo: i moduli condivisi non nominano il progetto ospite e non portano il suo
debito.

## Regole

| Regola | Test |
|--------|------|
| `service-named-php`, `services-dirs`, `module-cycles` | `tests/Architecture/ModulesArchitectureTest.php` |
| `no-services-*`, `no-jobs-*`, `no-support-*`, `datas-dir-name` | `tests/Unit/Architecture/NoServicesTest.php`, `NoJobsTest.php` |
| `datas-folder` | `tests/Unit/Architecture/DatasFolderConventionTest.php` |
| `resolve-action-files`, `resolve-action-classes` | `tests/Unit/Actions/NoResolveActionNamingTest.php` |
| `livewire-dirs` | `tests/Unit/NoLivewireDirectoriesInModulesTest.php` |
| `module-code-host-names`, `module-code-sqlite-name` | `tests/Unit/Docs/ModuleCodeIsProjectAgnosticTest.php` |
| `contracts-*`, `adr-*`, `actor-manuals-*`, `bmad-stories-*`, `manual-screenshots-provenance` | `tests/Unit/Docs/*` |
| `filament-direct-extends`, `list-page-table-columns`, `form-schema-*`, `table-columns-keyed`, `one-table-per-resource` | `tests/Unit/Filament/*` |
| `setting-page-missing`, `setting-page-empty`, `setting-readers` | `tests/Unit/Filament/Pages/EveryModuleHasSettingPageTest.php` |

Il debito di classe dei test `arch()` di Pest resta in `tests/Arch/debt.php` di ogni pacchetto (ADR 0020).

## Correzioni ai test fatte insieme (#621)

- La lista dei progetti ospite nei test "agnostici" conteneva il segnaposto `<nome progetto>` (residuo di una
  sostituzione di massa del nome di un progetto): segnalava il segnaposto stesso. Ripristinato il nome reale.
- `InstructionReferencesExistTest` salta i riferimenti dentro cartelle locali ignorate da git (`.cursor`, `.claude`,
  `bashscripts`), come dice il `CLAUDE.md`.
- `FilamentSchemasTablesStructureTest`: l'infolist e' richiesta solo se la Resource ha una pagina View; uno schema
  ereditato da una classe del modulo conta; le basi astratte delle tabelle non contano.
- `EveryModuleHasSettingPageTest`: ricerca dei lettori senza distinguere maiuscole (`indexnow_key` -> `indexNowKey()`).
