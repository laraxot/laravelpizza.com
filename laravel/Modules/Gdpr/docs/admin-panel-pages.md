---
title: "Pannello Gdpr: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Gdpr: pagine interne (back office)

Solo il pannello `/gdpr/admin`; registrazione e consensi del front office sono altrove.

- `ConsentsTable`: trattamento, soggetto (copiabile), tipo, accettato il, revocato il (rosso), creato il; modifica dal
  selettore delle colonne. L'indirizzo IP non entra nelle liste (minimizzazione dei dati, resta nel record).
- `EventsTable`: azione (badge), trattamento, soggetto, creato il; consenso dal selettore.
- `ProfilesTable`: nome, cognome, email (prima solo id e date). Nel modulo condiviso la tabella ha già più colonne
  (tipo, nome completo, attivo, utente): il port non la tocca.
- Il cluster `Clusters/Profile` ripete Consensi e Profili privacy sugli stessi modelli: LaravelPizza lo nasconde con
  `xra.hidden_panel_components` (`'gdpr::admin' => ['Modules\Gdpr\Filament\Clusters\Profile*']`).
- Nomi delle risorse e delle colonne nei file di lingua (`model.*`, `fields.*`).

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.
