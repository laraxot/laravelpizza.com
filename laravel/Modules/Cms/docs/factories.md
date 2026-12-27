---
title: "Cms: factory dei modelli"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#623
---
# Cms: factory dei modelli

Test di guardia: `tests/Feature/Factories/MenuFactoryTest.php`.

## `Menu` (Sushi su `database/content/menus/*.json`)

- **Problema**: `Menu::factory()->create()` falliva con `table menus has no column named name`.
- **Causa**: `Menu` non usa la tabella `menus` della migrazione (`name`, `items`): e' un modello Sushi + `SushiToJsons`,
  le colonne sono quelle di `Menu::$schema` (`id`, `title`, `parent_id`, date e autori). La factory scriveva `name`
  e `items`.
- **Correzione**: la factory usa `title` (univoco) e `parent_id`.
- **Attenzione**: `create()` scrive davvero `database/content/menus/<id>.json` nella cartella del tenant, *prima*
  dell'insert; se l'insert fallisce il file resta. Chi usa la factory in un test cancella il record (`delete()` toglie
  il file), come fa il test.
- **Effetto collaterale corretto**: con la factory funzionante il test dei pannelli tecnici (LaravelPizza) apre anche
  la modifica di un menu, che andava in 500: `MenuForm` aveva un `SpatieMediaLibraryFileUpload` (icona) su un modello
  che non e' `HasMedia`. Ora l'icona e' un nome scelto con `IconPicker`, come nel modulo condiviso.
- **Aperto**: `items` e' fillable, castato ad array e modificato dal form del pannello (`Repeater::make('items')`), ma
  non e' in `Menu::$schema`: alla creazione non viene salvato e `ThemeComposer::getMenu()` lo legge sempre vuoto.

## Seeder: non lanciarli su un tenant vero

`CmsDatabaseSeeder` crea con le factory un record per ogni modello Sushi (allegati, menu, pagine, contenuti,
sezioni): ognuno diventa un file JSON nella cartella *versionata* del tenant (`config/local/<tenant>/database/content`),
quindi pagine finte sul sito. Inoltre `ConfSeeder` fallisce (`table confs has no column named key`): `Conf` e' l'elenco
di sola lettura dei file di configurazione del tenant (`name`), non una tabella chiave/valore. Da rivedere (seeder
solo per tenant di test, o niente seeder per i modelli Sushi): aperto in #623.
