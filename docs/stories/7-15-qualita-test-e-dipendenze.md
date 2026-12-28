# Story 7.15: Suite Xot verde, test senza effetti collaterali e dipendenze sicure

Status: review

## Story

As a sviluppatore (umano o agente AI) di LaravelPizza,
I want che la suite del modulo Xot sia verde, che nessun test o pagina del pannello modifichi file versionati e che le dipendenze non abbiano vulnerabilita' note evitabili,
so that un test rosso significa un problema vero, `git status` resta pulito e il deploy non porta debito di sicurezza nascosto.

Issue: laraxot/laravelpizza.com#621.

## Acceptance Criteria

1. `php vendor/bin/pest Modules/Xot/tests` senza fallimenti; i rischiosi solo con un motivo esplicito.
2. Le suite Xot e User non modificano `config/local/laravelpizza/{metatag,password}.php` e non creano `laravel/Xot`.
3. Navigare il pannello non riscrive `information_schema_tables.json`; i badge restano corretti.
4. `tecnickcom/tcpdf` 7 se compatibile; altrimenti motivo documentato e mitigazione.
5. Livewire non caricato dove non serve, se Livewire 4 e il layout lo permettono in modo pulito; misura dei byte prima/dopo.
6. Gate: Pint, PHPStan `Modules` a 0, suite `Project` verde, `composer audit`.

## Tasks / Subtasks

- [x] AC1: da 110 a 0 fallimenti. Cause raggruppate in [`docs/quality/test-xot-cause.md`](../quality/test-xot-cause.md); debito dei moduli in [`docs/quality/governance-baseline.json`](../quality/governance-baseline.json) letto da `GovernanceBaseline` (`laravel/Modules/Xot/docs/governance-baseline.md`)
- [x] AC2: `GetTenantFilePathAction::executeForWrite()` + `SaveTenantConfigAction` (`laravel/Modules/Tenant/docs/tenant-files-isolated-in-tests.md`); rimossi sweep senza asserzioni e `ResourceFormSchemaGenerator`
- [x] AC3: conteggi in cache (`laravel/Modules/Xot/docs/navigation-badge-counts.md`), JSON fuori dal repository
- [x] AC4: bloccato da spipu/html2pdf (prova con alias: `TCPDF_COLORS` mancante); `K_CURLOPTS` senza redirect (`laravel/Modules/Xot/docs/tcpdf-security.md`); debugbar 4.4.6
- [ ] AC5: misurato, non applicato: ogni pagina Folio e' un frammento Volt e Alpine arriva con Livewire. Piano in [`docs/audit/front-office.md`](../audit/front-office.md) (sezione "Livewire sulle pagine statiche")
- [x] AC6: gate eseguiti (vedi Dev Agent Record)
- [ ] Suite Tenant e User: fallimenti preesistenti (176 e 78), fuori da questa story
- [ ] Allineare le copie dei moduli a `module_*_fila5` per svuotare `governance-baseline.json`

## Dev Agent Record

### Scelte

- Il debito di governance e' del progetto, non del modulo condiviso: sta in un file del repository ospite, voce per voce con il motivo, e puo' solo scendere (violazione nuova o voce risolta = rosso). Senza il file i test si comportano come prima negli altri progetti.
- Isolamento dei file del tenant nel punto in cui si decide il percorso (come gia' per `database/content`), non con mock test per test.
- Badge: cache di 5 minuti invece del JSON (che non si aggiornava piu' dopo il primo conteggio).
- TCPDF: niente alias forzato a 7 (html2pdf si rompe), mitigazione con il punto di estensione previsto da TCPDF 6.

### Verifiche (dopo il merge di dev con #618, #619, #620)

- `vendor/bin/pest Modules/Xot/tests`: 1285 passati, 0 falliti, 97 saltati con motivo, 1 deprecato (vendor Mustache nel preset `php` di Pest arch).
- `vendor/bin/pest --testsuite=Project`: 667/667.
- `phpstan analyse Modules`: 0 errori. `composer audit`: solo `tecnickcom/tcpdf` (bloccato, mitigato).
- `git status` pulito dopo le suite Xot, User e Tenant.
- Port: module_xot_fila5 `63ee415`, module_tenant_fila5 `32c4de9`, module_geo_fila5 `6a41c20`, module_media_fila5 `2f27391`, module_meetup_fila5 `602c600`; module_rating_fila5 `f9ec818` committato ma non pubblicato (repository non autorizzato in sessione).

Cause e decisioni: [`docs/quality/test-xot-cause.md`](../quality/test-xot-cause.md).
