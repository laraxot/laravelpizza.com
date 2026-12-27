---
title: "Pannello Notify: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Notify: pagine interne

- Anteprima dei template di notifica (`PreviewNotificationTemplate`, `/{record}/preview`): aggiunto `mount()`, senza
  il quale la pagina non caricava il record e rispondeva 404.

Default generali (azioni, filtri, date, etichette): `Modules/Xot/docs/back-office-internal-pages.md`.

## Elenchi e moduli

- `ContactsTable`: recapito, tipo (badge), nome, cognome, verificato il; filtri per tipo e verifica. I vecchi filtri
  "attivi/inattivi" interrogavano una colonna `active` inesistente (errore SQL).
- `ContactForm`: sui campi veri di `contacts` (tipo, recapito, nome, cognome, verifica) in una sezione a due colonne;
  prima chiedeva `name`, `email`, `phone`, che la tabella non ha.
- Template email, template e temi delle notifiche, notifiche, log: id nascosto, date `d/m/Y H:i`, etichette
  tradotte (prima `Contact type`, `Is active`, `From email`).
