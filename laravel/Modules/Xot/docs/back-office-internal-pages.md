---
title: "Pagine interne dei pannelli: default di XotBase"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pagine interne dei pannelli: default di XotBase

Default generali per elenchi, moduli e schede di tutte le risorse Filament che estendono le classi XotBase. Nati
dall'audit delle pagine interne dei pannelli tecnici (story 7-14 di LaravelPizza): ogni punto correggeva lo stesso
difetto in decine di risorse, per questo sta nello strato condiviso e non nei moduli.

## Elenchi (`HasXotTable`)

| Default | Prima | Perché |
|---|---|---|
| Azioni di riga **dopo** le colonne (`getTableRecordActionsPosition()`) | prima delle colonne | ogni riga comincia con i dati; è lo standard di Filament |
| Sulla riga solo "Visualizza" e "Modifica" (grigi); elimina, duplica, scollega nel menu "⋮" (`groupSecondaryRecordActions($actions, ['view', 'edit'])`) | matita e cestino rossi affiancati | meno icone, l'azione distruttiva non sta accanto a quella frequente |
| Filtri nella **tendina** con contatore (`getTableFiltersLayout()`), al massimo 2 colonne | sempre aperti sopra la tabella con "Applica filtri" | i dati restano sopra la piega; chi vuole i filtri a vista sovrascrive il metodo |
| Nessun "Nuovo" nell'intestazione della tabella quando la tabella è su una pagina elenco (`ListRecords`) | due pulsanti "Nuovo" (pagina e tabella) | il pulsante resta nei relation manager, nei widget e nelle pagine custom |

## Date

`XotServiceProvider::registerDefaultDateFormats()` imposta per `Table` e `Schema` il formato del tenant
(`app.date_format`, es. `d/m/Y`; con l'ora `d/m/Y H:i`). Vale per ogni `->date()` / `->dateTime()` senza formato.
Prima Filament mostrava `dic 27, 2026 18:30:00`.

## Etichette della risorsa (`XotBaseResource`)

Chiavi facoltative nel file di lingua della risorsa (es. `notify::contact`):

```php
'model' => [
    'label' => 'contatto',         // getModelLabel(): «Modifica contatto», conferme di eliminazione
    'plural' => 'Contatti',        // getPluralModelLabel(): titolo dell'elenco e briciole
    'create' => 'Nuovo contatto',  // getCreateLabel(): pulsante "Nuovo" e titolo della pagina di creazione
],
```

Con `model.plural` tradotto le maiuscole le decide il file di lingua (`hasTitleCaseModelLabel()` falso): Filament
altrimenti scriverebbe «Job In Attesa». Senza chiavi il comportamento resta quello di prima (nome della classe del modello, voce di menu, testo di Filament).
`getCreateLabel()` usa anche `actions.create.label`, ma scarta i valori grezzi (`create`, `Crea`, `New`, `Nuovo`):
il pulsante mostrava «create». `model.create` serve per il genere: Filament direbbe «Nuovo Pagina».

## Pagine

- `XotBaseResource::getPages()`: le pagine per convenzione (`Create…`, `Edit…`, `View…`) si registrano solo se la
  classe esiste. Una risorsa in sola lettura (registri) cancella le classi di creazione e modifica e non ha né rotta
  né pulsante; aggiunga anche `canEdit(): false`, altrimenti l'azione di modifica si apre in una finestra.
- `XotBaseEditRecord`: "Visualizza" se c'è la scheda, "Elimina" nel menu "⋮" (prima era il pulsante rosso in cima).
- `XotBaseViewRecord`: "Indietro" (grigio) e "Modifica" se c'è la pagina di modifica.

## Enum

`EnumTrait::getIcon()` restituisce `null` se l'icona non è tradotta: prima restituiva `fix:<chiave>`, che Filament
cercava come SVG mandando in 500 la pagina che mostrava il badge (es. stato `1` degli Schedule di Job).

## Test

`Modules/Meetup/tests/Feature/Admin/TechnicalPanelsSmokeTest.php` (LaravelPizza) apre elenco, creazione, modifica,
scheda e pagine custom di ogni pannello tecnico come super-admin: 200 e nessuna chiave di traduzione grezza.
