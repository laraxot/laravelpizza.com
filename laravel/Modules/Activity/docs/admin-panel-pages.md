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
