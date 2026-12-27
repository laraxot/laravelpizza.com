---
title: "Pannello Geo: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Geo: pagine interne

- `AddressesTable`: nome, via con il civico sotto, località, provincia, tipo (badge), principale come icona; comune
  (`administrative_area_level_3`) dal selettore delle colonne. Prima «principale» era un badge con `1`/`0`.
- `LocationsTable`: nome, indirizzo formattato, città; coordinate dal selettore (prima solo nome e data).
- Pagine di mappe di prova: nascoste per tenant con `xra.hidden_panel_components` (`Modules/Xot/docs/panels-per-tenant.md`).

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.
