---
title: "Scritture a runtime dei file di lingua (auto-label) e ordine del menu"
type: reference
module: Xot
updated: 2026-12-26
qmd: "xot.auto_label.write ShouldWriteMissingTranslationsAction SaveTransAction NavigationLabelTrait getNavigationSort rand lang.save_missing_translations runningUnitTests production"
related:
  - ../../Lang/docs/filament-auto-labels.md
  - ../../Lang/docs/adr/0007-missing-translations-written-only-in-local.md
---
# Scritture a runtime dei file di lingua e ordine del menu

## Il problema

Navigare un pannello Filament creava componenti senza traduzione; tre punti chiedevano allora di **scrivere** la chiave
mancante nel file di lingua del modulo:

- `Modules\Lang\Actions\Filament\AutoLabelAction` (etichette di campi, colonne, azioni, sezioni);
- `Modules\Xot\Filament\Traits\TransFuncTrait::persistGeneratedTransFuncLabel()` (etichette e gruppi di navigazione);
- `Modules\Xot\Filament\Traits\NavigationLabelTrait::getNavigationSort()`, che salvava un numero **casuale** da 1 a 100.

Effetti: file del repository modificati a ogni visita (21 in un solo giro dell'audit del back office), etichette grezze
(`cover_image`, `logo.navigation`) dalla seconda visita in poi, menu in ordine diverso da un'installazione all'altra.

## La regola

Tutte le scritture passano da `SaveTransAction::execute()`, che chiede a
`Modules\Xot\Actions\Trans\ShouldWriteMissingTranslationsAction` se può scrivere. Ordine, dalla regola più forte:

| # | Condizione | Risultato |
|---|---|---|
| 1 | `app()->isProduction()` oppure `app()->runningUnitTests()` | **mai**, qualunque cosa dica la config |
| 2 | `xot.auto_label.write` è un booleano | quel valore |
| 3 | `lang.save_missing_translations` è un booleano (chiave storica) | quel valore |
| 4 | nessuna delle due | solo con `APP_ENV=local` (comportamento di prima) |

`SaveTransAction::persist()` resta senza interruttore: lo usa il pannello Lang quando il traduttore preme "Salva".

### Dove si imposta

La chiave sta nella config del tenant, che il modulo Tenant fonde in `config('xot')`:

```php
// config/local/<tenant>/xot.php
'auto_label' => [
    'write' => false, // nessuna scrittura navigando; true per raccogliere le chiavi mancanti in locale
],
```

Un progetto che non imposta niente mantiene il comportamento precedente in `local` e smette solo di poter scrivere in
produzione e sotto test. LaravelPizza la imposta a `false`: con la scrittura spenta un'etichetta mancante resta quella di
Filament ("Cover image"), mai la chiave grezza.

## Ordine del menu

`getNavigationSort()` legge `<chiave>.navigation.sort` senza scrivere: un intero diverso da zero è l'ordine, altrimenti
`null`. Con `null` Filament ordina per gruppo e per ordine di registrazione, che è sempre lo stesso. Per fissare un ordine si
aggiunge la chiave nel file di lingua (`'navigation' => ['sort' => 10]`).

## Test

- `Modules/Xot/tests/Feature/Lang/AutoLabelWriteTest.php`: le quattro regole, nessun file scritto con l'interruttore spento,
  ordine del menu deterministico.
- `Modules/Lang/tests/Feature/SaveTransActionDefaultTest.php`: default, produzione, precedenza fra le due chiavi.

## Codice rimosso

`Modules/Xot/app/Actions/Filament/AutoLabelAction.php` (e i file `.to_lang`, `.to_lang1`): copia morta della action di Lang,
nessun riferimento nel codice. La sola action attiva è quella di Lang.
