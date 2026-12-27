---
title: "Pannelli Filament per tenant: hub /admin, pannelli disattivati, componenti nascosti, opzioni dei pannelli"
type: reference
module: Xot
updated: 2026-12-26
qmd: "XotPanel hiddenComponents disabled_panels hidden_panel_components admin_hub panels_spa PanelsHubWidget MainDashboard GetAccessiblePanelsAction hub_card sidebar_title unsavedChangesAlerts databaseNotifications spa"
related:
  - ./auto-label-write.md
  - ./xotbase-extension-rules.md
---
# Pannelli Filament per tenant

I moduli sono repository condivisi: ogni modulo porta il suo pannello (`{modulo}::admin`), con pagine di prova e
integrazioni pensate per altri progetti. Un sito decide **dalla config del tenant** cosa esporre, senza cancellare codice
condiviso. Tutte le chiavi sono in `config/local/<tenant>/xra.php` (lette da `XotData`); senza chiavi il comportamento è
quello di prima.

## Chiavi del tenant

| Chiave | Default | Effetto |
|---|---|---|
| `disabled_panels` | `[]` | Id dei pannelli da non registrare (`rating::admin`). Il modulo resta installato: niente rotte, voce nell'hub o link. |
| `hidden_panel_components` | `[]` | `id pannello => [pattern]`: pagine, resource e widget da togliere. Pattern `Str::is()` sul nome corto (`*Map*`) o completo della classe. |
| `admin_hub` | `[]` | Ordine delle schede nell'hub di `/admin`; i pannelli non elencati seguono per titolo. |
| `panels_spa` | `false` | Navigazione SPA in tutti i pannelli dei moduli (un provider può forzarla con `$spa`). |

Esempio (LaravelPizza):

```php
'disabled_panels' => ['ai::admin', 'rating::admin', 'seo::admin', 'tenant::admin', 'ui::admin'],
'hidden_panel_components' => [
    'geo::admin' => ['*Map*', 'LatLng*'],
    'notify::admin' => ['Test', 'Send*'],
],
'admin_hub' => ['meetup::admin', 'user::admin'],
'panels_spa' => true,
```

## Come funziona

- `XotBasePanelProvider::register()` salta la registrazione se `getPanelId()` è in `disabled_panels`. L'id si calcola
  senza costruire il pannello (`$panelId` o `{modulo}::admin`).
- I pannelli dei moduli sono istanze di `Modules\Xot\Filament\Panels\XotPanel` (sottoclasse di `Filament\Panel`).
  `hiddenComponents()` memorizza i pattern; il filtro si applica in `register()`, dopo la discovery e dopo la cache dei
  componenti, prima che Filament crei rotte e navigazione. Una pagina nascosta risponde 404.
- `XotBasePanelProvider` imposta anche:
  - `$unsavedChangesAlerts = true`: avviso del browser se si esce da un form modificato;
  - `$spa = null`: la decide il tenant (`panels_spa`);
  - `$databaseNotifications = false`: campanella delle notifiche database con polling a 30 s, da accendere per pannello
    (il modulo Notify ha un suo trigger globale legato a `disable_database_notifications`: non accenderli insieme).

## Hub di `/admin`

`MainDashboard` (pannello principale) usa `GetAccessiblePanelsAction`, che restituisce i pannelli `{modulo}::...` in cui
l'utente può entrare (`canAccessPanel`):

- nessuno: redirect alla home pubblica;
- uno: redirect a quel pannello (l'organizzatore entra direttamente nel suo);
- due o più (il super-admin): `PanelsHubWidget`, una scheda per pannello.

Prima contavano solo i ruoli `{modulo}::admin`, e il super-admin, che non ne ha, finiva sulla home pubblica.

Testi della scheda, dal file di lingua del modulo (`lang/<locale>/panel.php`, chiavi nuove, non usate altrove):

```php
'hub_card' => ['title' => 'Utenti e accessi', 'description' => 'Utenti, ruoli...', 'icon' => 'heroicon-o-users'],
```

## Titolo della sidebar

`GetAccessiblePanelsAction::panelTitle()` (usato anche da `CoolModulesServiceProvider`): `<modulo>::panel.sidebar_title`,
poi `hub_card.title` per i pannelli `admin`, altrimenti "Modulo · Tipo" come prima. Il link "Pannello principale" in
fondo alla sidebar compare solo a chi vede più di un pannello ed è reso come le altre voci della sidebar.

## Altre correzioni nello stesso giro

- Menu utente del pannello principale: "Profilo" porta a `MyProfilePage` (prima l'URL era `#`).
- `MainDashboard` non è più scoperta né aggiunta nel pannello Xot, che ha già la sua Dashboard (doppione nel menu).
- `BaseUser::canAccessPanel()`: il ruolo `admin` entra nel pannello del modulo principale del tenant
  (`xra.main_module`), al posto dell'id `restaurant::admin` scritto nel modulo condiviso.
- `CoolModulesServiceProvider`: gli hook della sidebar si registrano per istanza di pannello, non per id (con
  un'applicazione ricreata, come nei test, i pannelli nuovi restavano senza titolo).

## Marchio dei pannelli (`config/local/<tenant>/metatag.php`)

- `panel_logo`, `panel_logo_dark`, `panel_logo_height`: logo dei pannelli se diverso da quello del sito (vuoti = come
  prima, `logo_header` e `logo_header_dark`). `ApplyMetatagToPanelAction` li passa a `brandLogo()` e
  `darkModeBrandLogo()`.
- `MetatagData::getFavicon()` restituisce sempre un URL assoluto: con un valore relativo il browser cercava la favicon
  sotto la pagina corrente (404 su ogni pagina interna dei pannelli).

## Badge, azioni di riga ed export

- `XotBaseResource::getNavigationBadge()`: il conteggio solo se ce n'è almeno un record (un "0" non segnala niente);
  `getNavigationBadgeColor()` grigio di default (il primario, rosso in molti marchi, sembrava un errore). Una resource
  che deve segnalare qualcosa da fare lo sovrascrive.
- `HasXotTable::groupSecondaryRecordActions($actions, ['edit'])`: opt-in per le tabelle. Le azioni indicate restano
  sulla riga (grigie), le altre vanno in un menu "⋮" (`xot::actions.more`) e tornano alla vista di voce di menu anche se
  erano `iconButton()`.
- `ExportXlsAction`: grigia, perché il colore primario spetta all'azione principale ("Nuovo").

## Test

- `Modules/Xot/tests/Feature/Panel/XotPanelHiddenComponentsTest.php` (pattern, filtro, default del provider).
- `Modules/Meetup/tests/Feature/Admin/BackOfficePanelsTest.php` (config di LaravelPizza, hub, redirect dell'organizzatore).
