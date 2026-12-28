# 🍕 LaravelPizza.com – Il side‑project Laravel che vorrai mostrare al prossimo meetup

![Laravel 13.x](https://img.shields.io/badge/Laravel-13.x-red.svg)
![Filament 5.x](https://img.shields.io/badge/Filament-5.x-blue.svg)
![Livewire 4.x](https://img.shields.io/badge/Livewire-4.x-orange.svg)
[![CI](https://github.com/laraxot/laravelpizza.com/actions/workflows/ci.yml/badge.svg?branch=dev)](https://github.com/laraxot/laravelpizza.com/actions/workflows/ci.yml)
![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![Good first issues](https://img.shields.io/github/issues/laraxot/laravelpizza.com/good%20first%20issue)](https://github.com/laraxot/laravelpizza.com/labels/good%20first%20issue)
[![OpenSSF Scorecard](https://api.securityscorecards.dev/projects/github.com/laraxot/laravelpizza.com/badge)](https://securityscorecards.dev/viewer/?uri=github.com/laraxot/laravelpizza.com)

> **In English.** LaravelPizza is an open-source (MIT) platform for running Laravel meetups: events with seats and registrations, speakers, venues and sponsors, a multilingual public site, organiser and admin panels, email reminders, an MCP server for AI agents. It is built on Laravel 13, Filament 5, Livewire 4 and Folio + Volt, in 16 reusable modules checked with PHPStan level 10. It is not a pizza shop.
>
> **Run it locally** (PHP 8.4, Composer, Node 22, no database server):
>
> ```bash
> git clone https://github.com/laraxot/laravelpizza.com.git && cd laravelpizza.com/laravel
> composer setup && php artisan module:seed Meetup && php artisan serve   # http://127.0.0.1:8000/en
> ```
>
> **Contribute:** [guide](docs/contributing.md) · [good first issues](https://github.com/laraxot/laravelpizza.com/labels/good%20first%20issue) · [discussions](https://github.com/laraxot/laravelpizza.com/discussions) · [user guide with screenshots](laravel/Themes/Meetup/docs/manuale-utente/en/)

## 🎯 Missione del Progetto

**Questa è una CONVERSIONE e MIGLIORAMENTO di https://laravelpizza.com/**

Non stiamo solo replicando - stiamo **ELEVANDO** il sito originale per renderlo:
- ✨ **PIÙ COOL** - Design premium e moderno che cattura l'attenzione
- 🚀 **PIÙ CLICKBAIT** - Headlines e CTA irresistibili che convertono
- 💥 **PIÙ ENGAGING** - Animazioni fluide e interazioni wow-factor
- 🔥 **PIÙ VIRALE** - Progettato per essere condiviso e diventare virale

**Obiettivo**: Prendere laravelpizza.com e renderlo **straordinario** - il genere di sito che fa dire "WOW!" e che viene condiviso spontaneamente attraverso i social.

---

Benvenuto nella base ufficiale di **LaravelPizza.com**: qui costruiamo un ecosistema completo di **meetup**, **community**,
**tema frontend super curato (Meetup Theme)** e **architettura Laraxot** spinta al massimo.

> Stai cercando un progetto open‑source dove impari **Laravel moderno** (Folio + Volt + Filament) su un caso reale?
> Allora prenditi 2 minuti: questo repo può diventare il tuo **biglietto da visita** al prossimo Laravel meetup.
>
> **Obiettivo dichiarato:** diventare il riferimento per chi vuole lanciare un Laravel Meetup "chiavi in mano", con codice riusabile ovunque.

---

## 🚀 Stack Tecnologico

### Backend
- **PHP**: 8.4
- **Framework**: Laravel 13.x
- **Admin Panel**: Filament 5.x
- **Frontend Components**: Livewire 4.x
- **Modularità**: nwidart/laravel-modules 13.x
- **Database**: MySQL / SQLite
- **Queue**: Redis
- **Testing**: Pest

### Frontend
- **Routing**: Laravel Folio (file-based, NO controllers)
- **Components**: Laravel Volt (declarative, NO class components)
- **Styling**: Tailwind CSS 4.x
- **JavaScript**: Alpine.js
- **Build**: Vite

### Quality Tools
- **Static Analysis**: PHPStan Level 10 (0 errors su tutti i 16 moduli)
- **Code Formatting**: Laravel Pint
- **Quality Metrics**: PHP Insights
- **Type Safety**: Strict types, generics, PHPDoc

---

## 🚀 Perché questo repo vale il tuo tempo (e le tue PR)

- **Tema frontoffice enhanced**: stiamo prendendo `laravelpizza.com` e lo stiamo **migliorando** dentro il **Meetup Theme**
  (home, events, menu, pagina contatti, auth, ecc.), con **Folio + Volt** come architettura obbligatoria.
  **Non è una copia** - è una versione premium, più cool, più coinvolgente.
- **Architettura Laraxot**: un vero "framework nel framework":
  - Moduli indipendenti (`Modules/*`)
  - Temi separati (`Themes/*`)
  - Regole rigide su migrazioni, layout, traduzioni, docs.
- **Qualità maniacale**:
  - PHPStan livello **10** obbligatorio (0 errori su tutti i 16 moduli)
  - Niente controller/routing classico per il frontoffice (solo Folio + Volt)
  - Docs curate dentro ogni modulo/tema, niente conoscenza "nascosta".
- **Obiettivo reale**: questo codice non è un "esempio giocattolo", ma la base per meetup veri,
  pagine reali, community reali.

Se ti piace imparare **architettura Laravel avanzata** mentre costruisci qualcosa di *tangibile*,
questo è un repo perfetto per te.

---

## 🧱 Cosa c'è dentro

- **Root progetto**: `/var/www/_bases/base_laravelpizza/`
- **Laravel app**: `laravel/`
- **Moduli** (business logic, servizi, integrazioni): `laravel/Modules/*`
- **Temi** (UI/UX, frontend, layout): `laravel/Themes/*`
- **Tema principale**: `Themes/Meetup` (replica di `laravelpizza.com`)
- **Docs per modulo/tema**:
  - `Modules/{ModuleName}/docs/`
  - `Themes/{ThemeName}/docs/`

Ogni cartella `docs` è pensata come **memoria viva del sistema**:
regole, bugfix, decisioni architetturali, analisi delle pagine, tutto passa da lì.

---

## 📦 Moduli del Progetto (16 Moduli - Tutti PHPStan Level 10 Compliant ✅)

### 🎯 Core Framework
- **Xot** - Fondazione e cuore architetturale di Laraxot (0 errori)
- **User** - Autenticazione, autorizzazione, RBAC, OAuth (0 errori)

### 🌍 Internazionalizzazione & UI
- **Lang** - Sistema centralizzato di traduzione e localizzazione (0 errori)
- **UI** - Componenti Blade condivisi e widget Filament (0 errori)

### 📊 Content & Features
- **Cms** - Content management dinamico con sistema blocks (0 errori)
- **Activity** - Tracking attività e audit logging (0 errori)
- **Geo** - Gestione avanzata dati geografici e indirizzi (0 errori)
- **Media** - Sistema avanzato upload e processing media (0 errori)
- **Job** - Sistema avanzato code e job scheduling (0 errori)
- **Notify** - Sistema notifiche multi-canale (0 errori)

### 🏢 Business Logic
- **Meetup** - Core business logic per piattaforma meetup (0 errori)
- **Tenant** - Supporto multi-tenancy e isolamento dati (0 errori)
- **Gdpr** - Compliance GDPR e privacy dati (0 errori)
- **Seo** - SEO optimization e gestione metadata (0 errori)
- **AI** - Assistente AI del sito e integrazione con i modelli (0 errori)
- **Rating** - Valutazioni e feedback (0 errori)

**Totale**: 16 moduli, 0 errori PHPStan Level 10 ✅

---

## 🧠 Filosofia del progetto

- **DRY + KISS estremi**: niente complicazioni inutili, ma anche niente "scorciatoie sporche".
- **Una tabella = una migrazione** (Laraxot Migration Philosophy).
- **Frontoffice = Folio + Volt**:
  - niente controller per le pagine pubbliche
  - niente `Route::get()` per le pagine del tema
  - pattern: `Request → Folio → Blade Page → Volt Component → Action → Service/Model`.
- **Layout chiari**:
  - `x-layouts.main` → shell HTML base (no header/footer)
  - `x-layouts.app` → layout completo con header nav + footer (pagina pubblica)
  - `x-layouts.guest` → layout per login/registrazione/password (auth frontoffice).
- **Docs prima del codice**: prima si aggiorna/legge `docs/`, poi si scrive codice.

Se ti riconosci in questa filosofia, ti troverai a casa.

---

## 🔥 Come iniziare in 3 passi

> Non serve essere "guru": serve voglia di imparare e rispetto per le regole del progetto.

- **1. Leggi le regole critiche**
  - `laravel/Modules/Xot/docs/`
  - [Regole del modulo Meetup](laravel/Modules/Meetup/docs/rules-index.md)
  - [Regole del tema Meetup](laravel/Themes/Meetup/docs/theme-rules.md)
- **2. Avvia l'ambiente** (PHP 8.4, Composer, Node 22; SQLite, nessun server di database)
  - `cd laravel && composer setup`
  - `php artisan module:seed Meetup` per gli eventi di esempio, poi `php artisan serve`
  - dopo ogni modifica a CSS o JS: `npm --prefix Themes/Meetup run build`
- **3. Visita il frontoffice**
  - `http://127.0.0.1:8000/it`
  - `http://127.0.0.1:8000/it/events`
  - confronta con `https://laravelpizza.com` e prova a trovare differenze da colmare.

---

## 🤝 Come puoi contribuire (anche se è la tua prima volta)

Leggi [CONTRIBUTING.md](CONTRIBUTING.md), il [Code of Conduct](CODE_OF_CONDUCT.md) e scegli un issue con label [`good first issue`](https://github.com/laraxot/laravelpizza.com/labels/good%20first%20issue). **Apri una PR da fork** (è così che contiamo i contributor esterni).

- **Se ami il frontend**:
  - Aiuta a rifinire il tema Meetup (`resources/css/app.css`, `resources/js/app.js`)
  - Porta nuove idee di sezioni/animazioni, ma sempre nel rispetto di Folio + Volt.
- **Se ami il backend/architettura**:
  - Migliora i moduli (`Modules/*`) seguendo PHPStan livello 10
  - Rafforza services, actions, DTO, code quality, pattern Laraxot.
- **Se ami la documentazione**:
  - Migliora/aggiorna i file in `docs/` (senza maiuscole nei nomi, tranne `README.md`)
  - Scrivi analisi di pagine, bugfix log, regole e decisioni architetturali.

Ogni contributo che:
- rispetta le regole,
- migliora la qualità,
- rende più facile per altri capire il progetto,
è il benvenuto.

Maintainer: playbook candidatura Claude Ultra OSS in [docs/claude-for-open-source-eligibility.md](docs/claude-for-open-source-eligibility.md).

---

## 🍕 Perché il nome "LaravelPizza"?

Perché l'idea è semplice: **mettere insieme le tre cose che rendono felice il 90% degli sviluppatori**:

- scrivere buon codice Laravel,
- mangiare una pizza in compagnia,
- condividere esperienze, problemi, soluzioni.

Questo repo è il passo successivo:
**standardizzare un setup di meetup Laravel "replicabile" ovunque nel mondo.**

Se vuoi far parte di questa cosa, **forka il repo, apri una PR e raccontaci cosa hai fatto nelle docs.**

Ci vediamo al prossimo meetup. 🍕

## Confini
Starter meetup Laravel Pizza: moduli Meetup/Cms composti su Laraxot, tema Meetup per il frontend.

## Documentazione
Manuale utente con screenshot (IT/EN, anche in PDF): [`laravel/Themes/Meetup/docs/manuale-utente/`](laravel/Themes/Meetup/docs/manuale-utente/README.md). Indice della documentazione di progetto: [`docs/README.md`](docs/README.md).
