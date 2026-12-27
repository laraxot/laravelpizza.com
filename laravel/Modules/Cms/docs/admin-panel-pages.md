---
title: "Pannello Cms: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Cms: pagine interne

- Aspetto → Header (`Clusters/Appearance/Pages/Headernav`): tolto `InteractsWithForms` di Filament 3, che sostituiva
  lo schema della pagina con un form senza `statePath('data')` e scriveva nella proprietà protetta `$view` (500).
  Ora è come Footer.

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.
