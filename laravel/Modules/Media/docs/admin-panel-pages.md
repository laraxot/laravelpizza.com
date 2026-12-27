---
title: "Pannello Media: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Media: pagine interne

- `MediaConvertsTable`: media, formato, codec video e audio, risoluzione, avanzamento in %, data; "Converti" nel menu
  "⋮". I filtri elencano solo i valori presenti, senza i vuoti: un'opzione con etichetta `null` mandava l'elenco in
  500 (`Select::isOptionDisabled(): null given`).

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.
- `MediaTable`: nome, tipo (badge), collezione, dimensione leggibile (`Number::fileSize`), proprietario (nome breve
  della classe); disco, ordine e id del proprietario dal selettore delle colonne.
- Altri elenchi: id nascosto e date nel formato del tenant.

## Caricamenti temporanei (`temporary_uploads`)

- `TemporaryUploadFactory` (laraxot/laravelpizza.com#623): con la sola `session_id` l'insert falliva perché
  `file_name` è obbligatorio nella tabella; ora nome file, dimensione, tipo MIME e stato `uploading`.
- **Aperto**: `TemporaryUpload::createForFile()` crea il record con la sola `session_id` (come il pacchetto Spatie
  originale, che non ha quelle colonne): con `file_name` NOT NULL fallirebbe allo stesso modo. Da decidere se rendere
  `file_name` nullable con una migrazione `update` o valorizzarlo in `createForFile()`.
