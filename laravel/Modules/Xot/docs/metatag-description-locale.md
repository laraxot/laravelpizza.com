---
name: metatag-description-locale
description: Perché MetatagData rilegge la descrizione quando cambia la lingua
---

# MetatagData: la descrizione segue la lingua

`MetatagData::make()` restituisce un'istanza unica per processo. Nasce spesso al boot, **prima** che il middleware imposti la
lingua dell'URL: la descrizione tradotta (`config/local/<tenant>/lang/<lingua>/metatag.php`) restava quella predefinita e
`/en`, `/de`, `/fr`... pubblicavano la meta description italiana.

`make()` ora ricorda la lingua con cui ha letto la descrizione (`$descriptionLocale`) e la rilegge quando la lingua
dell'applicazione è un'altra. Gli altri valori non dipendono dalla lingua e restano in memoria.

- Vale anche nei test e nei worker di lunga durata, dove più lingue passano dallo stesso processo.
- Chi mostra la descrizione non deve ritradurla: basta `MetatagData::make()->description`.

Test: `Modules/Meetup/tests/Feature/FrontOfficeLiveAuditTest.php` (sei lingue, sei descrizioni diverse).
Audit: `docs/audit/front-office-verifica-dal-vivo.md` (#626).
