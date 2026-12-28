---
title: "Pannello Job: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Job: pagine interne

- `SchedulesTable`: comando (con il comando personalizzato sotto), espressione cron, stato come badge, ultima
  modifica; id, ambienti, "senza sovrapposizioni" e creazione dal selettore delle colonne; filtro per stato.
  Prima mostrava solo id e date e l'azione storico usava l'icona inesistente `history`: elenco in 500 con un record.
  Niente ripristino né eliminazione definitiva: `Schedule` non usa SoftDeletes.
- Enum `Status`: etichette, colori e icone in `lang/*/status.php` (`values.<caso>`), compreso il valore legacy `1`
  (= attivo).

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.

## Altri elenchi

- Job in coda e job in attesa: nome del job dal payload (`Filament\Support\JobPayload`, classe nel tooltip), coda,
  tentativi, quando parte. Tolto il filtro "stato" su una colonna che `jobs` non ha; tolta la tabella doppia
  `JobsWaitingResource/Tables/JobsTable.php` (vinceva sulla `JobsWaitingsTable` e mostrava una colonna `name`
  inesistente).
- Job falliti: job, coda, prima riga dell'errore (rossa), quando; "Riprova" per riga (`queue:retry <uuid>`),
  "Riprova tutti" ed "Elimina tutti" con messaggi tradotti.
- Esportazioni e importazioni: file, classe, righe elaborate / totali, riuscite, completato il.
- Righe d'importazione scartate: importazione, errore di validazione, dati.

Batch (`JobBatchResource`): una sola tabella, `JobBatchesTable`, con colonne con chiave e id/data nascondibili. Il doppione con refuso `JobBatchsTable` (mai risolto da `getTableClass()`) e' stato tolto in #621.
