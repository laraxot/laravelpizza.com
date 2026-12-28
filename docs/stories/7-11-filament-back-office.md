# Story 7.11: Back office Filament al massimo (pannelli, area organizzatori, eventi)

Status: review

## Story

As an organizzatrice di meetup e come super-admin di LaravelPizza,
I want un back office che parta dal mio compito (eventi in arrivo, iscritti, bozze), mostri solo i pannelli che il sito usa e non modifichi il repository mentre lo navigo,
so that creo e seguo un evento in pochi clic, da computer e da telefono, senza etichette tecniche né pagine di prova.

Issue: laraxot/laravelpizza.com#617. Audit e prima/dopo: [`docs/audit/ui-ux-back-office.md`](../audit/ui-ux-back-office.md).

## Acceptance Criteria

1. Navigare i pannelli non scrive file di lingua: scrittura governata da `xot.auto_label.write`, mai in produzione né sotto test; ordine del menu deterministico (niente `rand`).
2. `/admin` mostra al super-admin un hub dei pannelli; chi ha un solo pannello ci entra direttamente; "Profilo" del menu utente funziona.
3. Pannelli e pagine di altri progetti si nascondono per tenant con un meccanismo generico e configurabile, senza cancellare codice condiviso.
4. `/user/admin`: menu in gruppi tradotti senza doppioni, azioni per riga in un menu "⋮", "Disattiva" senza cestino, badge solo se > 0.
5. Le azioni secondarie tornano link/outline (vista scelta da Filament), senza rompere gli altri progetti.
6. Lista eventi: tab In arrivo / Bozze / Passati con badge, filtri a tendina, ricerca, colonne essenziali su mobile, stato vuoto con azione.
7. Modulo evento a due colonne con sezioni, campi condizionali (modalità, URL online, lingua, stato), iscritti in una tab, "Vedi sul sito" e "Duplica", date italiane.
8. Avviso di modifiche non salvate, SPA e notifiche database configurabili; l'organizzatore è avvisato alla prima iscrizione, a evento quasi pieno e pieno.
9. Dashboard con dati reali (trend iscrizioni, posti liberi, prossimo evento, bozze), widget morti tolti, colori neutri.
10. Marchio dei pannelli: rosso del sito, logo visibile anche nel tema scuro, favicon assoluta, titolo della sidebar non tecnico.
11. Verifiche: screenshot dopo a 1440/390 chiaro/scuro, test Pest dei comportamenti nuovi, Pint, PHPStan `Modules` a 0, suite `Project` verde, `check-docs-conventions.py` verde.

## Tasks / Subtasks

- [x] AC1: `ShouldWriteMissingTranslationsAction`, `getNavigationSort()` senza scritture, tenant `auto_label.write = false`, tolta la copia morta di `AutoLabelAction` in Xot
- [x] AC2-AC3: `XotPanel` (componenti nascosti), `disabled_panels`, `hidden_panel_components`, `admin_hub`, `GetAccessiblePanelsAction`, `PanelsHubWidget`, `MainDashboard` hub, profilo, `BaseUser` senza `restaurant::admin`
- [x] AC4: `UserNavigationGroup`, `groupSecondaryRecordActions()`, badge grigi solo > 0, colonne utenti
- [x] AC5: `LangServiceProvider` senza `button()` forzato
- [x] AC6-AC7: `ListEvents::getTabs()`, `EventsTable` (filtri a tendina, azioni dopo le colonne, stato vuoto), `EventForm` a due colonne, `EditEvent` (tab, Vedi sul sito, Duplica, Elimina in "⋮"), `RegistrationsRelationManager` (badge, colori, filtro)
- [x] AC8: `unsavedChangesAlerts`, `$spa`/`panels_spa`, `$databaseNotifications`, `NotifyOrganizerOfRegistrationAction`
- [x] AC9: `GetOrganizerDashboardStatsAction`, `MeetupStatsOverviewWidget`, `RecentEventsWidget`; tolti `CalendarWidget`, `EventCalendarWidget`, `EventsStats`, `EventsTimelineChart`, `EventStatsOverviewWidget`, `MeetupDashboard`
- [x] AC10: `panel_logo*` in `MetatagData`, `getFavicon()` assoluta, `sidebar_title` e `hub_card` per modulo
- [x] AC11: screenshot (`docs/audit/img/bo-*`), test, controlli
- [x] Moduli relatori, sponsor e sedi in sezioni con foto/logo (audit P2-7): fatto nella story [7-12](7-12-back-office-relatori-sponsor-sedi.md)
- [ ] Stati vuoti tradotti negli altri pannelli (P2-9) e pagina Ambiente senza segreti in chiaro (P2-10)
- [x] `information_schema_tables.json` scritto dai contatori dei badge: conteggi in cache e file fuori dal repository nella story [7-15](7-15-qualita-test-e-dipendenze.md)
- [ ] `->databaseTransactions()`, MFA, global search, export Filament (piano dell'audit, voci 13-18)

## Dev Agent Record

### Scelte

- I default dei moduli condivisi non cambiano il comportamento degli altri progetti: scrittura di lingua invariata in `local` (cambia solo: mai in produzione e sotto test), SPA spenta, notifiche database opt-in, nessun pannello nascosto senza config. Cambiano invece, come correzioni: badge a zero nascosti e grigi, azioni non più forzate a pulsante, `MainDashboard` non più doppia nel pannello Xot, favicon assoluta.
- Le chiavi `hub_card` dei moduli sono nuove e servono all'hub; il titolo della sidebar le usa per i pannelli `{modulo}::admin` ("Utenti e accessi" al posto di "User · Amministrazione").
- `BaseUser`: il ruolo `admin` entra nel pannello del modulo principale del tenant (`xra.main_module`): per Restaurant è lo stesso `restaurant::admin` se `main_module` è `Restaurant`.
- "Duplica" copia relatori e sponsor, azzera iscritti e porta la copia a bozza con titolo "Copia di …".

### File principali

Xot: `Actions/Trans/ShouldWriteMissingTranslationsAction`, `Actions/Panel/GetAccessiblePanelsAction`, `Filament/Panels/XotPanel`, `Filament/Widgets/PanelsHubWidget`, `Providers/Filament/XotBasePanelProvider`, `XotBaseMainPanelProvider`, `Filament/Traits/HasXotTable`, `Datas/XotData`, `Datas/MetatagData`. User: `Enums/UserNavigationGroup`, `UsersTable`. Lang: `LangServiceProvider`, `SaveTransAction`. Meetup: `EventForm`, `EventsTable`, `ListEvents`, `EditEvent`, `RegistrationsRelationManager`, widget della dashboard, `NotifyOrganizerOfRegistrationAction`, `GetOrganizerDashboardStatsAction`. Tenant: `config/local/laravelpizza/{xot,xra,metatag}.php`.

### Test

`Modules/Xot/tests/Feature/Lang/AutoLabelWriteTest.php`, `Modules/Xot/tests/Feature/Panel/XotPanelHiddenComponentsTest.php`, `Modules/User/tests/Feature/Filament/AdminPanelNavigationTest.php`, `Modules/Lang/tests/Feature/ActionViewNotForcedTest.php`, `Modules/Meetup/tests/Feature/Admin/BackOfficePanelsTest.php`, `Modules/Meetup/tests/Feature/Admin/EventBackOfficeTest.php`.

### Port nei moduli condivisi

Fatto: 12 repo, un commit ciascuno. Le differenze tra progetto e moduli (traduzioni, hub, nomi dei pannelli, opzioni SPA) e la decisione sulla sincronizzazione delle copie sono in `docs/audit/ui-ux-back-office.md`, sezione "Port nei moduli condivisi e differenze aperte".
