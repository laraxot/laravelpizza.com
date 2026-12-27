# Story 7.12: Back office di relatori, sponsor e sedi; organizzatori solo sui propri eventi

Status: review

## Story

As an organizzatrice di meetup,
I want gestire relatori, sponsor e sedi con moduli chiari come quello degli eventi (foto e logo caricati, testi d'aiuto, errori comprensibili) e vedere nel pannello solo i miei eventi,
so that preparo un meetup senza incollare URL di immagini, senza toccare per sbaglio gli eventi di altri organizzatori e senza togliere uno sponsor dalle loro pagine.

As a super-admin, I want vedere tutto e assegnare un evento a un organizzatore.

Issue: laraxot/laravelpizza.com#618. Continua la story [7-11](7-11-filament-back-office.md) (voce aperta "Moduli relatori, sponsor e sedi in sezioni con foto/logo", audit P2-7). Audit e prima/dopo: [`docs/audit/ui-ux-back-office.md`](../audit/ui-ux-back-office.md).

## Acceptance Criteria

1. Moduli di relatore, sponsor e sede a tre colonne da `lg` (contenuto 2, laterale 1) con sezioni, come il modulo evento; funzionano anche nel "crea nuovo" dentro il modulo evento.
2. Foto del relatore e logo dello sponsor caricati (solo JPEG/PNG/WebP, massimo 2 MB, anteprima, ritaglio), salvati sul disco `public`; i vecchi loghi salvati come URL restano validi.
3. Validazione: nome obbligatorio, link solo http(s), GitHub e X solo come nome utente, biografia e descrizioni con un limite, coordinate a coppie e nei limiti, città della sede obbligatoria; testi d'aiuto dove servono.
4. Liste: colonne essenziali (foto/logo con segnaposto, nome con un dettaglio sotto, ruolo/livello colorati, numero di eventi), filtri in un menu a tendina (ruolo, livello, città, "usato in eventi"), stato vuoto con "Nuovo …", matita sulla riga ed "Elimina" nel menu "⋮" con la conferma che dice da quanti eventi sparirà la voce.
5. Traduzioni nelle sei lingue del sito (it, en, de, fr, es, ru), con le stesse chiavi.
6. Un organizzatore vede e modifica solo gli eventi che organizza: lista, tab e badge, URL di modifica di un evento altrui (404), azioni multiple, iscritti, dashboard. Il super-admin vede tutto e sceglie l'organizzatore.
7. Relatori, sponsor e sedi sono un catalogo condiviso: ogni organizzatore li crea e li modifica; elimina solo ciò che non è usato da eventi di altri organizzatori. Regola documentata.
8. Verifiche: test Pest in `Modules/Meetup/tests/Feature/Admin/`, Pint, PHPStan `Modules` a 0, suite `Project` verde, schermate a 1440/390 chiaro/scuro.

## Tasks / Subtasks

- [x] AC1: `PerformerForm`, `SponsorForm`, `VenueForm` a sezioni; campi comuni in `Filament/Schemas/EventCatalogFormFields`; pagine `Resources/Pages/CreateEventCatalogRecord`, `EditEventCatalogRecord` ("Salva" fisso, "Elimina" nel "⋮")
- [x] AC2: `SafeImageUpload` (2 MB) per `photo` e `logo`; `BaseModel::publicImageUrl()`, `Performer::photoUrl()`, `Sponsor::logoUrl()`; JSON-LD dello sponsor corretto (`contact_email`, `contact_name`, URL del logo)
- [x] AC3: regole e testi d'aiuto nei moduli
- [x] AC4: `Filament/Tables/EventCatalogTable` (base comune) e le tre tabelle; segnaposti `public/img/placeholder-*.svg`
- [x] AC5: file di lingua delle tre resource in sei lingue + `event_catalog_form_fields`; test di parità delle chiavi
- [x] AC6: `MeetupBasePolicy` (solo il super-admin salta i controlli), `EventPolicy`, `Event::scopeManagedBy()`, `EventResource::getEloquentQuery()` e badge, tab, widget e statistiche della dashboard filtrati, `authorizeIndividualRecords('delete')`, `RegistrationsRelationManager::canViewForRecord()`, campo "Organizzatore" solo per il super-admin, import di esempio assegnato a chi importa
- [x] AC7: `MeetupCatalogPolicy` + `EventCatalogItemContract` / `IsEventCatalogItem::isUsedByOtherOrganizers()`
- [x] AC8: test, controlli, schermate (`docs/audit/img/bo-org-relator*`, `bo-org-sponsor-*`, `bo-org-sede-*`)
- [ ] Foto dei relatori e loghi degli sponsor nella pagina pubblica dell'evento (front office)
- [ ] Gli eventi già senza `organizer_id` (import vecchi) restano visibili solo al super-admin finché non li assegna

## Dev Agent Record

### Scelte

- Proprietà dell'evento = `events.organizer_id` (esiste già, lo imposta `CreateEventAction`): nessuna migrazione. Non si usa `user_id` (autore), che può differire dall'organizzatore.
- In Xot `{modulo}::admin` salta tutte le policy; in Meetup quel ruolo è l'organizzatore, quindi `MeetupBasePolicy::before()` lascia passare solo `super-admin`. Organizzatori: `meetup::admin`, `meetup::operator`, `admin` (gli stessi ruoli che entrano nel pannello).
- Filtro sia nella query (lista, URL, azioni multiple: un evento altrui non esiste) sia nella policy (azioni e componenti singoli).
- Catalogo condiviso: modificare è innocuo e utile a tutti, eliminare no. Una voce usata da un evento senza organizzatore conta come "di altri".
- `GetOrganizerDashboardStatsAction::execute(user: null)` conta tutto il sito (console, test); il widget passa sempre l'utente.

### File principali

Meetup: `Models/Policies/{MeetupBasePolicy,EventPolicy,MeetupCatalogPolicy,PerformerPolicy,SponsorPolicy,VenuePolicy}`, `Contracts/EventCatalogItemContract`, `Models/Traits/IsEventCatalogItem`, `Models/{BaseModel,Event,Performer,Sponsor,Venue}`, `Filament/Tables/EventCatalogTable`, `Filament/Schemas/EventCatalogFormFields`, `Filament/Resources/Pages/{Create,Edit}EventCatalogRecord`, moduli, tabelle e pagine delle tre resource, `EventResource`, `EventForm`, `ListEvents`, `RegistrationsRelationManager`, widget della dashboard, `GetOrganizerDashboardStatsAction`, `ImportEventsFromJsonAction`, `lang/{it,en,de,fr,es,ru}`.

Docs: `laravel/Modules/Meetup/docs/back-office-catalog.md`, `back-office-authorization.md`, `back-office-panels.md`.

### Test

`Modules/Meetup/tests/Feature/Admin/BackOfficeAuthorizationTest.php`, `Modules/Meetup/tests/Feature/Admin/CatalogBackOfficeTest.php`; aggiornati `EventBackOfficeTest`, `EventLifecycleTest`, `OrganizerPanelTest` (gli eventi di prova ora hanno un organizzatore).
