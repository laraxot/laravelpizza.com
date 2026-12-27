---
title: "Modulo Gdpr"
type: readme
module: Gdpr
updated: 2026-12-27
---

# Modulo Gdpr

Prova dei consensi, cookie banner, registrazione con consensi e cancellazione dell'account (GDPR artt. 7, 17 e 13-14) per i
progetti Laraxot. Pacchetto Composer `laraxot/module_gdpr_fila5`, namespace `Modules\Gdpr`, provider `GdprServiceProvider` e
`Providers\Filament\AdminPanelProvider` (pannello `gdpr::admin`).

Il modulo e' condiviso tra progetti: possiede i **meccanismi** (tabelle, Action, banner, form di registrazione), non i testi
legali, i recapiti del titolare o le scelte di conservazione, che sono del progetto ospite (config del tenant, traduzioni, tema).

## Cosa fa oggi (verificato sul codice)

| Funzione | Dove | Pagina |
|---|---|---|
| Prova dei consensi: una riga `consents` per scelta, revoca con `revoked_at` | `Actions/SaveGdprConsentsAction`, `Actions/Consent/*`, trait `HasGdpr` | consents.md |
| Registrazione con tre consensi (privacy, termini, marketing) | `Filament/Widgets/Auth/RegisterWidget` (campi per tenant: nome, conferma password, privacy e termini in una casella) | registration.md, [register-widget-copy-ownership.md](register-widget-copy-ownership.md), [registration-short-form.md](registration-short-form.md) |
| Cancellazione dell'account (soft delete + revoca) | `Actions/Account/DeleteAccountAction`, rotta `account.delete` | account-deletion.md |
| Banner cookie e inventario dei cookie | `GdprServiceProvider`, `Http/Middleware/InjectCookieBanner`, `Actions/Cookie/GetCookieInventoryAction` | cookie-banner.md |
| Back office di trattamenti, consensi, eventi, profili | `Filament/Resources/*`, `Filament/Pages/SettingPage` | admin-panel.md |

Non c'e' ancora: export dei dati dell'interessato, registro delle richieste, job di purga, DPIA, procedura di violazione
(vedi data-subject-rights.md e roadmap.md).

## Dipendenze

- Pacchetto: `statikbe/laravel-cookie-consent` (il modulo ne sostituisce traduzioni e vista del banner).
- Moduli: `Xot` (base: `XotBaseServiceProvider`, `XotBaseResource`, `XotBaseMigration`), `Tenant` (config per tenant),
  `User` (utente, `CreateUserAction`, token), `UI`. `Activity` e' opzionale (cancellazione dell'account).

## Dove leggere

- Mappa di tutti i documenti: 00-index.md.
- Perche' il codice e' fatto cosi': [adr/README.md](adr/README.md). Cosa promettono le Action: [contracts/README.md](contracts/README.md).
- Regole per chi tocca il modulo: conventions.md. Debito noto: code-quality.md.

## Contenuto integrato da `readme.md`

## Overview

Il modulo **Gdpr** fa parte dell'ecosistema Laraxot PTVX.

## Scopo

Gestisce le funzionalità specifiche del dominio Gdpr.

## Struttura

```
Gdpr/
├── app/
│   ├── Models/
│   ├── Filament/
│   └── ...
├── docs/
├── lang/
└── resources/
```

- Xot Base
- User Module

## Collegamenti

- Documentazione Root

## Backlinks

- [Moduli correlati](../README.md)

## AI Workflows
- AI Methodologies

## Documentation

- Getting Started — Installazione e configurazione
- Architecture — Struttura e decisioni di design
- Contributing — Workflow di sviluppo e checklist
- Testing — Linee guida e comandi di test
- Link di ricerca (ex root): cloudflare, consents, cookie-consent, filament, google-analytics, [links](./links.md), [repo](./repo.md)
- On-Demand Pattern — Pattern per caricamento efficiente
- QMD Setup — Configurazione ricerca locale
- Performance — Metriche e best practice
- Project Structure — Directory layout
- Project Structure — Directory layout
