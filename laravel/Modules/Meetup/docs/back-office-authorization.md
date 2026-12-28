---
title: "Back office: chi vede e modifica eventi, relatori, sponsor e sedi"
type: reference
module: Meetup
updated: 2026-12-27
issue: 618
qmd: "autorizzazione back office organizzatore organizer_id super-admin EventPolicy MeetupBasePolicy MeetupCatalogPolicy scopeManagedBy getEloquentQuery authorizeIndividualRecords canViewForRecord catalogo condiviso isUsedByOtherOrganizers"
related:
  - back-office-panels.md
  - back-office-catalog.md
  - ../../../../docs/stories/7-12-back-office-relatori-sponsor-sedi.md
---
# Back office: chi vede e modifica cosa

Decisione di #618 (story [7-12](../../../../docs/stories/7-12-back-office-relatori-sponsor-sedi.md)).

## Regole

| Chi | Eventi | Relatori, sponsor, sedi |
|---|---|---|
| Super-admin (ruolo `super-admin`) | tutti: vede, crea, modifica, duplica, elimina; sceglie l'organizzatore | tutto |
| Organizzatore (`meetup::admin`, `meetup::operator`, `admin`) | solo quelli che organizza (`events.organizer_id`) | catalogo condiviso: vede, crea e modifica tutto; elimina solo ciò che non è usato da eventi di altri organizzatori |
| Altri utenti | niente (non entrano nel pannello, e la policy nega comunque) | niente |

Un evento senza organizzatore (importato prima di questa modifica, o da console) lo vede solo il super-admin, che può
assegnarlo dal campo "Organizzatore" del modulo evento. Una voce del catalogo usata da un evento senza organizzatore
conta come "usata da altri".

## Perché il catalogo è condiviso

La stessa sede o lo stesso sponsor tornano in meetup di organizzatori diversi: duplicarli per organizzatore porterebbe
doppioni nella pagina pubblica e nei dati strutturati. Modificarli è innocuo (le correzioni servono a tutti); eliminare
no, perché toglierebbe il relatore, lo sponsor o la sede da pagine che l'organizzatore non gestisce. La conferma di
eliminazione dice da quanti eventi sparirà la voce.

## Come è fatto

- **Policy**: `Models/Policies/MeetupBasePolicy` sostituisce `XotBasePolicy::before()`. In Xot il ruolo `{modulo}::admin`
  passa sempre (ADR "module admin role"), ma in Meetup `meetup::admin` è il ruolo degli organizzatori (lo assegna
  `assignModule('meetup')`): qui salta i controlli solo il super-admin.
  `EventPolicy`: `viewAny`/`create`/`deleteAny` agli organizzatori, `view`/`update`/`delete`/`replicate` solo
  sull'evento che organizzano (`Event::isOrganizedBy()`). `MeetupCatalogPolicy` (base di `PerformerPolicy`,
  `SponsorPolicy`, `VenuePolicy`): tutto agli organizzatori, `delete` solo se `isUsedByOtherOrganizers()` è falso.
  Laravel le trova da solo (`Models\Policies\{Modello}Policy`).
- **Query**: `Event::scopeManagedBy($user)` (tutti per il super-admin, altrimenti `organizer_id = utente`, nessuno senza
  utente). `EventResource::getEloquentQuery()` la applica, quindi lista, tab, ricerca, URL di modifica (404 per un
  evento altrui), azioni multiple e relation manager partono solo dagli eventi dell'utente. La usano anche il badge
  del menu (`EventResource::getNavigationBadge()`), i badge delle tab (`ListEvents::getTabs()`),
  `RecentEventsWidget` e `GetOrganizerDashboardStatsAction` (parametro `user`).
- **Azioni multiple**: `DeleteBulkAction::authorizeIndividualRecords('delete')` su eventi e catalogo: ogni record
  selezionato passa dalla policy.
- **Iscritti**: `RegistrationsRelationManager::canViewForRecord()` chiede `update` sull'evento.
- **Creazione**: `CreateEventAction` mette l'utente corrente come organizzatore se il modulo non ne indica un altro;
  il campo `organizer_id` compare solo al super-admin (`EventForm::organizerOptions()`: utenti con un ruolo da
  organizzatore). Anche l'import degli eventi di esempio dal pannello assegna l'evento a chi lo importa.
- **Catalogo**: contratto `Contracts/EventCatalogItemContract` + trait `Models/Traits/IsEventCatalogItem`
  (`isUsedByOtherOrganizers()`), implementati da `Performer`, `Sponsor`, `Venue`.

Nessuna migrazione: `events.organizer_id` esiste già (`2026_03_04_000001_add_organizer_id_to_events_table.php`).

## Test

`tests/Feature/Admin/BackOfficeAuthorizationTest.php` (lista, badge, URL di modifica 404, policy, azioni multiple,
iscritti, dashboard, super-admin, scelta dell'organizzatore) e `tests/Feature/Admin/CatalogBackOfficeTest.php`
(eliminazione nel catalogo condiviso).

## Eliminazione di un evento

`DeleteEventAction` cancella anche iscrizioni e associazioni, quindi prima lascia nel registro attività (`event`,
`deleted`) chi ha eliminato, titolo, organizzatore e quante iscrizioni c'erano. Test: `BackOfficeSecurityTest`.
