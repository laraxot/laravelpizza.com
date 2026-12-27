---
title: "File del tenant isolati nei test"
type: decision
module: Tenant
issue: "laraxot/laravelpizza.com#621"
---

# File del tenant isolati nei test

`config/<tenant>/` contiene file versionati: le config del sito (`metatag.php`, `xra.php`, `morph_map.php`...) e i
contenuti JSON di Sushi (`database/content/`). Un test non deve mai riscriverli: prima la suite di Xot lasciava
`config/local/<tenant>/metatag.php` modificato in git (con `logo_height => NULL`, che poi rompeva `MetatagData` nei
test successivi).

Lo stesso valeva per `config/local/<tenant>/password.php`: la suite del modulo User (sweep di copertura che invocano
`Modules\User\Filament\Pages\Password::save()`) lo riscriveva. Passa da `SaveTenantConfigAction`, quindi ora finisce
nella copia isolata: verificato con `vendor/bin/pest Modules/User/tests` (albero git pulito, la copia e' in
`storage/framework/testing/tenant-config/local/laravelpizza/password.php`).

## Come funziona

| Cosa | Produzione | Test (`app()->runningUnitTests()`) |
|------|------------|------------------------------------|
| `GetTenantFilePathAction::execute('database/content/...')` | file versionato | copia in `storage/framework/testing/tenant-content/<tenant>/`, rifatta una volta per processo |
| `GetTenantFilePathAction::executeForWrite('<nome>.php')` | file versionato | copia in `storage/framework/testing/tenant-config/<tenant>/`, inizializzata dal file reale |
| `GetTenantFilePathAction::execute('<nome>.php')` | file versionato | la copia, se un test l'ha scritta; altrimenti il file reale |

- `SaveTenantConfigAction` (unico scrittore delle config PHP del tenant: pagine impostazioni, `MetatagPage`,
  `GetTenantModelClassAction` per la `morph_map`) usa `executeForWrite()`: il merge parte dagli stessi dati reali e il
  risultato resta in storage.
- La cartella `tenant-config` riparte vuota una volta per processo: nulla passa da un'esecuzione all'altra.
- Le letture dirette (`GetTenantConfigArrayAction`, `TranslateTenantKeyAction`...) restano sul file reale finche'
  nessun test lo ha scritto.

## Perche' non un mock nei test

La scrittura passa da molti punti (pagine Filament, sweep di copertura, Action di dominio): un mock in ogni test non
garantisce nulla per il test successivo che se ne dimentica. Il confine sta dove si decide il percorso, come gia'
per i contenuti JSON.

## Guardia

`Modules/Tenant/tests/Unit/Config/TenantConfigWritesIsolatedInTestsTest.php`.
