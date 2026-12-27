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
