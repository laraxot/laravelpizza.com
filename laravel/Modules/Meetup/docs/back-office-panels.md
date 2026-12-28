---
title: "Back office di LaravelPizza: pannelli, area organizzatori, eventi, dashboard, marchio"
type: reference
module: Meetup
updated: 2026-12-27
qmd: "back office pannelli area organizzatori ListEvents getTabs EventsTable FiltersLayout Dropdown EventForm due colonne EditEvent ReplicateAction view_public RegistrationsRelationManager NotifyOrganizerOfRegistrationAction GetOrganizerDashboardStatsAction MeetupStatsOverviewWidget panel-logo favicon disabled_panels hidden_panel_components"
related:
  - ../../Xot/docs/panels-per-tenant.md
  - ../../Xot/docs/auto-label-write.md
  - ../../User/docs/admin-panel-navigation.md
  - ../../../../docs/audit/ui-ux-back-office.md
  - ../../../../docs/stories/7-11-filament-back-office.md
  - back-office-authorization.md
  - back-office-catalog.md
---
# Back office di LaravelPizza

Scelte del sito per i pannelli Filament. I meccanismi generici stanno nei moduli condivisi
([Xot: pannelli per tenant](../../Xot/docs/panels-per-tenant.md), [Xot: scritture di lingua](../../Xot/docs/auto-label-write.md));
qui c'è cosa LaravelPizza ne fa. Audit e prima/dopo: `docs/audit/ui-ux-back-office.md`; story: `docs/stories/7-11-filament-back-office.md`.

## Config del tenant (`config/local/laravelpizza`)

| File | Chiave | Valore | Perché |
|---|---|---|---|
| `xot.php` / `laravel/config/lang.php` | `auto_label.write` = `false` (Xot con AutoLabel che scrive) / `save_missing_translations` assente (Xot attuale, spento di default in Lang) | — | Navigare i pannelli non scrive file di lingua ([Xot: scritture di lingua](../../Xot/docs/auto-label-write.md)) |
| `xra.php` | `disabled_panels` | AI, Rating, Seo, Tenant, UI | Moduli installati ma non usati dal sito: niente pannelli vuoti |
| `xra.php` | `hidden_panel_components` | mappe di prova di Geo, test di Notify e Media, OAuth/Passport/Socialite/SSO/Team/Tenant di User | Pagine di prova e integrazioni di altri progetti |
| `xra.php` | `admin_hub` (Xot precedente) | Meetup, User, Cms, Notify, Activity | Ordine delle schede in `/admin`; con lo Xot attuale l'ordine viene da `navigation_sort` dei moduli (sotto) |
| `xra.php` | `panels_spa` (Xot precedente) / `filament.spa`, `filament.unsaved_changes_alerts` (Xot attuale, `FilamentFeaturesData`) | `true` | Cambio pagina senza ricaricare; avviso se si esce da un form modificato |
| `metatag.php` | `favicon` | `/favicon.svg` | Percorso assoluto (prima 404 sulle pagine interne) |
| `metatag.php` | `panel_logo`, `panel_logo_dark`, `panel_logo_height` | `meetup::svg/panel-logo.svg`, `...-dark.svg`, `2rem` | Fetta con il nome; variante chiara per il tema scuro |

Il colore primario resta `filament_primary = red` e il font Inter locale (servito da `public_html/fonts/filament`), come il sito.

Hub di `/admin`: l'area organizzatori è la prima scheda (`navigation_sort = 0` in `config/config.php`); nome e descrizione
del pannello da `lang/*/module.php` (`name`, `description`), la stessa traduzione usata per la voce di menu, il titolo
della sidebar e il sottotitolo del login. Lo Xot precedente legge invece `lang/*/panel.php` (`sidebar_title`,
`hub_card.title|description|icon`), con gli stessi testi: il modulo tiene entrambi i file finché tutti i progetti non
usano lo Xot attuale (allineamento delle copie: laraxot/laravelpizza.com#622).

## Area organizzatori (`/meetup/admin`)

- **Pannello**: titolo della sidebar "Area organizzatori" (`lang/*/module.php`, `name`; `lang/*/panel.php`,
  `sidebar_title` per lo Xot precedente), nessun gruppo nel menu (quattro voci), campanella delle notifiche sempre
  accesa (`AdminPanelProvider::hasDatabaseNotifications()` per lo Xot attuale, `$databaseNotifications` per il
  precedente: il provider dichiara entrambi).
- **Dashboard** (`MeetupStatsOverviewWidget` + `GetOrganizerDashboardStatsAction`): iscrizioni degli ultimi 30 giorni con
  grafico e confronto coi 30 giorni prima, posti liberi nei prossimi eventi pubblicati, prossimo evento (link alla
  modifica, o "Crea il prossimo meetup"), bozze da pubblicare (arancio se ce ne sono). Grigio per l'informazione.
  `RecentEventsWidget`: riga cliccabile, "tra 2 settimane" sotto la data, capienza colorata a 50/80/100%, stato vuoto con
  "Nuovo evento". Tolti i widget morti (`CalendarWidget`, `EventCalendarWidget`, `EventsStats`, `EventsTimelineChart`,
  `EventStatsOverviewWidget`) e la pagina doppia `MeetupDashboard`.
- **Lista eventi** (`ListEvents`, `EventsTable`): tab "In arrivo" (default, dal più vicino), "Bozze" (badge arancio),
  "Passati", "Tutti"; filtri in un menu a tendina (pubblicazione, date, posti); azioni dopo le colonne, matita grigia e
  "⋮" con "Vedi sul sito" ed "Elimina" (conferma con il numero di iscritti); città e sede nascoste su schermi piccoli;
  stato vuoto con "Nuovo evento". Niente riquadri di statistiche sopra la tabella: stanno nella dashboard.
- **Modulo evento** (`EventForm`, tre colonne da `lg`): a sinistra Contenuto (titolo, descrizione, copertina) e
  Relatori e sponsor; a destra Quando (picker non nativi `d/m/Y H:i`, settimana dal lunedì), Dove (modalità in presenza /
  online / mista; sede e città nascoste o facoltative online, link obbligatorio online e nascosto in presenza), Stato e
  posti (pubblicazione con colori, stato schema.org, lingua, posti, iscritti in sola lettura solo in modifica).
  "Salva" fisso in basso (`$formActionsAreSticky`).
- **Modifica evento** (`EditEvent`): tab "Dettagli" e "Iscritti (N)" in cima; "Vedi sul sito" (solo pubblicati),
  "Duplica" (`ReplicateAction`: bozza, zero iscritti, titolo "Copia di …", stessi relatori e sponsor, poi alla modifica
  della copia), "Elimina" nel menu "⋮".
- **Iscritti** (`RegistrationsRelationManager`): stato verde/grigio con icona, filtro per stato, badge con il numero di
  iscritti nella tab.
- **Chi vede cosa** (story 7-12): ogni organizzatore vede e modifica solo i suoi eventi, il super-admin tutti e
  sceglie l'organizzatore; lista, tab, badge, dashboard e iscritti sono filtrati. Dettagli in
  [back-office-authorization.md](back-office-authorization.md).
- **Relatori, sponsor, sedi** (story 7-12): moduli e liste allo stesso livello del modulo evento, foto e logo caricati,
  catalogo condiviso. Dettagli in [back-office-catalog.md](back-office-catalog.md).
- **Notifiche** (`NotifyOrganizerOfRegistrationAction`, chiamata da `RegisterAttendeeToEventAction`): prima iscrizione,
  evento quasi pieno (80% dei posti, solo con almeno 5 posti) ed evento pieno, nella campanella dell'organizzatore con il
  link alla modifica. Un errore della notifica non fa fallire l'iscrizione.

## Test

- `tests/Feature/Admin/BackOfficePanelsTest.php`: pannelli disattivati e componenti nascosti per il tenant, hub `/admin`,
  redirect dell'organizzatore, titolo della sidebar.
- `tests/Feature/Admin/EventBackOfficeTest.php`: tab, filtri a tendina, azioni raggruppate, stato vuoto, campi
  condizionali, "Duplica", notifiche, numeri della dashboard.
