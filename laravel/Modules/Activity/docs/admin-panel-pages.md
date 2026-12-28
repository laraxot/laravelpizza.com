---
title: "Pannello Activity: registri in sola lettura"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Activity: pagine interne

Registro attività, eventi archiviati e snapshot sono **registri**: nascono dall'applicazione e non si creano né si
modificano dal pannello (un registro modificabile non prova più cosa è successo).

- `ActivityResource`, `StoredEventResource`, `SnapshotResource`: solo elenco e scheda (`index`, `view`), `canCreate()`
  e `canEdit()` a `false`. Le pagine `Create…`/`Edit…` sono state tolte (prima "Modifica attività" andava in 500 su
  un `subject_id` UUID dentro un campo numerico). Eliminare resta possibile, dal menu "⋮".
- `ActivitiesTable`: descrizione, evento (badge: verde creato, blu aggiornato, rosso eliminato), record e autore
  leggibili («Event #12»), registro, data; tipi e id grezzi, proprietà e batch dal selettore delle colonne; filtri
  per evento e registro; più recenti in cima.
- `StoredEventsTable`: nome breve dell'evento (classe completa nel tooltip), aggregato, versione, data. Tolta la vista
  `event-properties.blade.php`, che andava in 500 con un valore annidato.
- Schede: sezioni "evento" e "soggetto", JSON indentato per proprietà, dati dell'evento, metadati e stato
  (`Modules\Activity\Filament\Support\JsonPreview`); `SnapshotInfolist` non elenca più campi inesistenti.
- Colori degli eventi: `Modules\Activity\Filament\Support\ActivityEventColor`.

Default generali (azioni, filtri, date, etichette): `Modules/Xot/docs/back-office-internal-pages.md`.

## Log di sistema (`Filament/Pages/LogViewer`, laraxot/laravelpizza.com#625)

- Titolo e voce di menu dal file di lingua (`NavigationLabelTrait`: «Log di sistema», «Log»); prima «Log Viewer» dal
  nome della classe. «Scarica il file» tradotto anche in italiano.
- Riepilogo per livello della parte letta (`LogViewerStateData::$levelCounts`, calcolato da
  `BuildLogViewerStateAction` prima di filtro e ricerca): badge colorati cliccabili che filtrano per quel livello
  (secondo click = tutti).
- Voci a blocchi di 50 (`LogViewer::PAGE_SIZE`) con "Mostra altre"; si riparte dal primo blocco cambiando file, livello,
  ricerca o finestra. Prima 200 voci tutte in pagina: oltre 20 000 px di altezza.
- Data delle voci nel formato del tenant (`app.date_format` + ora), livello con l'etichetta dell'enum, anteprima del
  messaggio a 200 caratteri (il testo intero resta nel dettaglio).

Test: `tests/Feature/Filament/LogViewerPageTest.php`.

## Cosa arriva nel registro dal back office (laraxot/laravelpizza.com#627)

- `user-administration`: operazioni sugli utenti (`Modules/User/docs/user-administration-security.md`).
- `event`, evento `deleted`: titolo, organizzatore e numero di iscrizioni dell'evento eliminato.

Log di sistema: etichette collegate a ricerca e tendine, testo secondario con contrasto da WCAG AA.
