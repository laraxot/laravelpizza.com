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
