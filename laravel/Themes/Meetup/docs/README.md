---
title: "Documentazione del tema Meetup"
type: index
document_type: index
---

# Documentazione del tema Meetup

Il tema Meetup è il front office pubblico di LaravelPizza (Folio + Volt + blocchi CMS in JSON, Tailwind 4, Alpine). Qui stanno le regole e le scelte del front office; il dominio (eventi, iscrizioni, pannello admin) è documentato in [`../../../Modules/Meetup/docs/`](../../../Modules/Meetup/docs/README.md), il progetto nel suo insieme in [`../../../../docs/`](../../../../docs/README.md).

## Da dove partire

- Manuale utente (IT/EN, con screenshot e PDF): [`manuale-utente/README.md`](manuale-utente/README.md)
- Regole del tema: [`theme-rules.md`](theme-rules.md), [`rules-index.md`](rules-index.md)
- Correzioni dall'audit del front office: [`front-office-audit-fixes.md`](front-office-audit-fixes.md)

## Cartelle

| Cartella | File .md |
|---|---:|
| [`adr/`](adr/README.md) | 3 |
| [`contracts/`](contracts/README.md) | 1 |
| [`events-comparison/`](events-comparison/README.md) | 1 |
| `llm-wiki/` | 1 |
| [`manuale-utente/`](manuale-utente/README.md) | 10 |
| `manuals/` | 1 |
| `prompts/` | 1 |
| [`roadmap/`](roadmap/README.md) | 8 |
| `stories/` | 3 |
| `visual-analysis/` | 1 |
| [`wiki/`](wiki/README.md) | 29 |

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Accessibilita' (WCAG) del tema](accessibility.md) | L'accessibilita' non e' una fase finale: i criteri sotto valgono per ogni blocco, layout e pagina del tema (la registrazione e le pagine auth sono… |
| [Routing Dinamico Agnostico - Meetup Theme](agnostic-routing.md) | Il tema Meetup utilizza un routing dinamico agnostico basato su Folio, dove il file [container0]/[slug0]/index.blade.php funge esclusivamente da… |
| [Animation Usage Guidelines - Meetup Theme](animation-usage.md) |  |
| [Animations System for Meetup Theme](animations.md) | Animation system for the Laravel Pizza Meetup theme providing smooth, performant, and accessible micro-interactions. |
| [Architettura del front office del tema Meetup](architecture.md) | Spiega come una richiesta diventa una pagina del sito pubblico, chi possiede ogni pezzo (tema, Cms, Tenant, Xot, moduli di |
| [Pagine di autenticazione](authentication-ui-ux.md) | Questa pagina e' la fonte unica per le pagine auth/ del tema: dove stanno, chi contiene la logica, come devono comportarsi e quali errori sono… |
| [Blocchi e componenti del tema](blocks-and-components.md) | I blocchi sono i mattoni con cui i JSON del CMS compongono le pagine: Themes/Meetup/resources/views/components/blocks/. |
| [bmad method nel tema meetup](bmad-method.md) | Applicare il BMAD Method al tema Meetup per mantenere: |
| [Pagine pubbliche da JSON del CMS](cms-json-pages.md) | Ogni pagina pubblica del sito e' un file JSON in config/local/laravelpizza/database/content/pages/, resa da <x-page> |
| [codex error fix](codex-error-fix.md) | See canonical documentation: ../../docs/shared-components/codex-error-fix.md |
| [Color Palette for Meetup Theme](color-palette.md) | Complete color system for the Laravel Pizza Meetup theme designed for brand consistency, accessibility, and visual hierarchy. |
| [🚀 Piano di Completamento - Laravel Pizza](completion-plan.md) | Piano completo per trasformare il tema Meetup in una piattaforma dual-purpose funzionante con: |
| [Dashboard, area personale e profili](dashboard-and-profile.md) | Dove vive cosa per un utente autenticato e per i profili pubblici: nessun controller, nessuna Blade per pagina, solo JSON del CMS, un'unica pagina… |
| [Dependencies (Theme Meetup)](dependencies.md) | Canonical dependency map: |
| [Sintesi Design - Laravel Pizza](design-synthesis.md) | Creare un sistema di ordinazione pizze con design elegante ispirato a laravelpizza.com (community meetup), adattando contenuti e funzionalità per… |
| [Design system del tema Meetup](design-system.md) | Il tema vuole essere piu' moderno e piu' coinvolgente di laravelpizza.com senza perdere il suo marchio: rosso su superfici slate scure, tipografia… |
| [Workflow Sviluppo - Modifiche CSS/JS](development-workflow-css-js-changes.md) | I file CSS e JS sono source files che devono essere compilati da Vite: |
| [Docs Health - Meetup](docs-health.md) | 1. Read order: 00-index.md -> README.md -> focused docs. |
| [Pagine eventi: elenco e dettaglio](events-pages.md) | Gli eventi sono il cuore del sito. Questa pagina spiega come arrivano da JSON del CMS e dal modello Modules\Meetup\Models\Event fino alle view del… |
| [Routing Folio del tema Meetup](folio-routing.md) | Il front office non ha controller ne' routes/web.php: ogni URL pubblico e' un file in |
| [Correzioni del front office (audit UX, accessibilità, i18n)](front-office-audit-fixes.md) | Cosa è stato cambiato nel tema Meetup e perché. Ogni punto dice dove guardare. |
| [Header, footer e logo](header-footer-logo.md) | Header e footer sono la parte del sito che ogni pagina mostra: devono avere lo stesso logo, link sempre localizzati, testi tradotti e nessuna… |
| [heretic llm e tema meetup](heretic-llm.md) | Heretic (https://github.com/p-e-w/heretic) è un tool Python per modificare modelli LLM (directional ablation) con l’obiettivo di ridurre i refusal… |
| [Layout della home](home-layout.md) | resources/views/pages/index.blade.php mostra i blocchi di config/local/laravelpizza/database/content/pages/home.json. |
| [Root Cause Analysis - Homepage Layout Issue](homepage-layout-root-cause.md) | The homepage at /it is rendering with the WRONG LAYOUT. |
| [Laravel Pizza HTML Notes](html-notes.md) | 3. Componenti riutilizzabili |
| [Selettore lingua](language-switcher.md) | Chi legge il sito in una lingua deve poterla cambiare restando sulla stessa pagina, con un controllo comprensibile, accessibile da tastiera e che… |
| [Layout System for Meetup Theme](layout-system.md) | Comprehensive layout system for the Meetup theme following modern design principles and Laraxot architecture. |
| [Layout del tema Meetup](layouts.md) | Le pagine pubbliche del sito non scelgono da sole struttura, <head>, header e footer: li prendono da due componenti Blade del tema. Questa pagina… |
| [Localizzazione e traduzioni del tema Meetup](localization-standard.md) | Il prefisso lingua dell'URL (/it, /en, /de, ...) deve comandare tutto: la lingua del documento, i link che l'utente segue, le azioni dei form e… |
| [Logo and Component Refactor - [DATE]](logo-refactor.md) | This document details the refactoring process for the site logo and the componentization of shared elements like the navigation and footer. |
| [MCP Server Configuration - Meetup Theme](mcp-configuration.md) | The Meetup theme's MCP configuration enables AI assistants to interact with: |
| [Parse Error Fix - Blade Comment with @foreach](parse-error-fix.md) | ParseError - syntax error, unexpected end of file, expecting "elseif" or "else" or "endif" |
| [Particle System - Zero Gravity Background Animation](particle-system.md) | The LaravelPizza Meetup theme includes an interactive particle system that creates a zero-gravity background effect with mouse interaction,… |
| [PHPStan Configuration](../../../Modules/Meetup/docs/phpstan.md) | This module adheres to PHPStan Level 10. |
| [Pixel parity homepage (/it) vs laravelpizza.com](pixel-parity-home.md) | Rendere la homepage locale http://127.0.0.1:8002/it visivamente equivalente a https://laravelpizza.com/. |
| [Meetup Theme - Product Requirements Document (PRD)](prd.md) | Il tema Meetup è il tema frontend per LaravelPizza — conversione e miglioramento di laravelpizza.com. Design moderno, UX coinvolgente,… |
| [Documentazione Corretta - Tema Meetup](project-purpose.md) | Il progetto è una piattaforma di community/meetup per sviluppatori che: |
| [QMD Setup — stub](qmd-setup.md) | Copia scaffold rimossa. Fonte canonica (wiki temi condivisa): |
| [Meetup redundancy audit](redundancy-audit.md) | Audit eseguito il 2026-05-21 (ex redundancy-audit.md, la data sta nel frontmatter). |
| [Pagina di registrazione](register-page.md) | La registrazione e' la pagina a piu' alta conversione del sito: deve essere accattivante ma accessibile, tradotta e conforme al GDPR. Questa… |
| [Roadmap (Theme Meetup)](roadmap.md) |  |
| [Indice Regole Critiche - Tema Meetup](rules-index.md) | 1. Regole Critiche Consolidate |
| [SEO, meta tag e dati strutturati](seo-structured-data.md) | Il SEO del sito e' fatto dal modulo Cms (<head>, schema delle pagine), dal modulo Seo (sitemap, robots, alias) e dal modulo Meetup (JSON-LD… |
| [SEO del tema Meetup](seo.md) | Come il tema produce pagine che Google capisce e mostra bene. Report completo, numeri Lighthouse e strategia fuori dal codice: docs/seo/ nella… |
| [Social Share Component - Meetup Theme](social-share.md) | This document describes the Social Share Component implementation in the Meetup theme, following the Laraxot architectural principles. |
| [SVG nel tema Meetup: file .svg, no inline](svg-icons-no-hardcoded-blade.md) | Nel tema Meetup non usare SVG inline nelle Blade. Usare sempre file .svg nel modulo Meetup (Modules/Meetup/resources/svg/) e richiamarli con… |
| [Tenant, configurazione e risoluzione del tema pubblico](tenant-theme-resolution.md) | Il tema pubblico non e' scritto nel codice: si ricava dal tenant, cioe' dal dominio. Chi non conosce la catena cerca i JSON |
| [Testing del tema Meetup](testing.md) | Il tema non ha logica di dominio: i test che lo riguardano stanno in tre posti (ogni modulo ha la sua cartella tests/; non si aggiungono test in… |
| [Regole del tema Meetup](theme-rules.md) | Raccoglie in un posto le regole che valgono per ogni modifica a laravel/Themes/Meetup, ciascuna con il suo motivo, e i test |
| [Regole per le Traduzioni — Meetup Theme (pub_theme)](translation-rules.md) | Le traduzioni del tema pubblico usano il namespace pub_theme:: che mappa a Themes/Meetup/lang/{locale}/. |
| [Traduzioni nel Tema Meetup](translations.md) | Le traduzioni nel tema Meetup seguono la filosofia Laraxot: |
| [Typography System for Meetup Theme](typography.md) | Comprehensive typography system for the Laravel Pizza Meetup theme ensuring readability, accessibility, and brand consistency. |
| [User vs Profile: Frontend & UX Optimization](user-vs-profile.md) | Nell'architettura del tema Meetup, la velocità è prioritaria. La separazione tra User e Profile non è solo una scelta strutturale, ma una… |
| [Allineamento visivo con laravelpizza.com](visual-parity.md) | Il tema Meetup nasce come conversione di laravelpizza.com e ne e' la versione migliorata. L'allineamento visivo e' il metodo per non perdere… |
| [Volt nel tema Meetup](volt-components.md) | Livewire Volt e' usato nel tema in un posto solo: le pagine Folio, dove una classe anonima porta lo stato di rotta e il |
| [WCAG 2.2 AA Accessibility Compliance Guide - LaravelPizza Meetup Theme](wcag.md) | This document outlines the Web Content Accessibility Guidelines (WCAG) 2.2 Level AA compliance strategy for the Meetup Theme. |
