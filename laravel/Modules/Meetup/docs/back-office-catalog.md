---
title: "Back office: relatori, sponsor e sedi (moduli, liste, immagini)"
type: reference
module: Meetup
updated: 2026-12-27
issue: 618
qmd: "relatori sponsor sedi PerformerForm SponsorForm VenueForm EventCatalogTable EventCatalogFormFields EditEventCatalogRecord CreateEventCatalogRecord SafeImageUpload foto logo photoUrl logoUrl publicImageUrl placeholder stato vuoto filtri"
related:
  - back-office-panels.md
  - back-office-authorization.md
  - ../../UI/docs/media-upload.md
  - ../../../../docs/stories/7-12-back-office-relatori-sponsor-sedi.md
---
# Relatori, sponsor e sedi nel back office

Story [7-12](../../../../docs/stories/7-12-back-office-relatori-sponsor-sedi.md) (#618): stesse scelte del modulo e
della lista eventi (story 7-11, [back-office-panels.md](back-office-panels.md)). Chi può modificare o eliminare:
[back-office-authorization.md](back-office-authorization.md).

## Moduli (tre colonne da `lg`: contenuto 2, laterale 1)

| Modulo | Colonna principale | Colonna laterale |
|---|---|---|
| `PerformerForm` | Profilo (nome, ruolo a pulsanti, azienda, biografia max 2.000); Link (sito, LinkedIn, GitHub e X solo nome utente, con regex) | Foto (avatar rotondo con ritaglio, max 2 MB); Contatto riservato (email), "Usato in eventi" |
| `SponsorForm` | Sponsor (nome, sito, descrizione max 1.000); Referente (nome, email) | Logo (upload al posto dell'URL da incollare, max 2 MB); Visibilità (livello, ordine 0-999), "Usato in eventi" |
| `VenueForm` | Sede (nome, capienza, telefono, sito, come arrivare); Indirizzo (via, città obbligatoria, paese) | Mappa (latitudine e longitudine: entrambe o nessuna, nei limiti), "Usato in eventi" |

- Immagini con `UI\Filament\Components\SafeImageUpload` (solo JPEG, PNG, WebP: niente SVG eseguibili) sul disco
  `public`, cartelle `performers/` e `sponsors/`. L'etichetta è nascosta a vista (la sezione ha lo stesso titolo) ma resta
  per i lettori di schermo.
- Campi comuni in `Filament/Schemas/EventCatalogFormFields`: link esterno (`url()`) e "Usato in eventi"
  (`eventsCount()`, solo in modifica). Le loro etichette stanno in `lang/*/event_catalog_form_fields.php`, perché le
  etichette automatiche prendono il file dalla classe che crea il campo.
- Gli stessi moduli servono a "crea nuovo" dentro il modulo evento (`createOptionForm`): nel riquadro le colonne
  diventano una.
- Pagine: `Resources/Pages/CreateEventCatalogRecord` e `EditEventCatalogRecord` (titolo dal file di lingua del modello,
  "Salva" fisso, "Elimina" nel menu "⋮" con la conferma che conta gli eventi). Le pagine delle tre resource le estendono
  e basta.

## Liste (`Filament/Tables/EventCatalogTable`)

Base comune: filtri in un menu a tendina, filtro "Usato in eventi", azioni dopo le colonne con la matita sulla riga e
"Elimina" nel menu "⋮" (visibile solo se la policy lo consente), eliminazione multipla autorizzata record per record,
stato vuoto con icona, testo e "Nuovo …", ordinamento per nome. Il file di lingua viene dal nome del modello
(`translationFileFor()`).

| Tabella | Colonne | Filtri |
|---|---|---|
| `PerformersTable` | foto (segnaposto se manca), nome con azienda sotto, ruolo colorato, email (nascosta), eventi | ruolo, usato in eventi |
| `SponsorsTable` | logo (segnaposto), nome con il dominio del sito sotto, livello colorato, ordine (nascosto), eventi | livello (multiplo), usato in eventi |
| `VenuesTable` | nome con indirizzo sotto, città, capienza (da `md`), eventi | città (tra quelle usate), usato in eventi |

Segnaposti: `public/img/placeholder-person.svg` e `placeholder-logo.svg` (file del modulo, nessun servizio esterno).
Colori dei badge senza il rosso del marchio, che sembrava un errore.

## Modelli

- `BaseModel::publicImageUrl()`: URL pubblico di un file del disco `public`; URL assoluti e percorsi già pubblici restano
  com'erano (i vecchi loghi salvati come URL funzionano ancora nella lista e nel JSON-LD). La usano
  `Event::coverImageUrl()`, `Performer::photoUrl()`, `Sponsor::logoUrl()`.
- `Sponsor::toSchemaOrg()` leggeva `email` e `contact_person`, colonne che non esistono: ora `contact_email` e
  `contact_name` in `contactPoint`; il logo usa `logoUrl()` (prima `asset()` su un percorso del disco, URL sbagliato).

## Traduzioni

Sei lingue del sito (it, en, de, fr, es, ru) per `performer`, `performer_form`, `performers`, `sponsor`,
`sponsor_form`, `sponsors`, `venue`, `venue_form`, `venues`, `event_catalog_form_fields`; un test controlla che abbiano
le stesse chiavi. Il file della resource (`performer.php`…) ha menu, titoli, stato vuoto e conferma di eliminazione
(`trans_choice`); `*_form.php` sezioni e campi del modulo; il plurale (`performers.php`…) colonne, filtri e azioni della
tabella.

## Test

`tests/Feature/Admin/CatalogBackOfficeTest.php`: salvataggio con foto e logo, validazione (nome, link, nomi utente,
SVG rifiutato, logo oltre 2 MB, coordinate a coppie e nei limiti, città), "Usato in eventi", filtri, stato vuoto,
azioni raggruppate, eliminazione nel catalogo condiviso (riga, multipla, pagina di modifica), parità delle traduzioni.

## Aperto

Il front office non mostra ancora foto dei relatori e loghi degli sponsor nella pagina dell'evento (oggi solo nome,
azienda e biografia): ora che si caricano dal pannello, è il passo successivo.
