---
title: "Tema, Folio, Volt e blocchi"
type: index
document_type: index
---

# Tema, Folio, Volt e blocchi

Struttura del tema Meetup, routing Folio, componenti Volt, blocchi CMS, metatag, SVG.

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Architettura Separazione Tema - Laravel Pizza Meetup](01-theme-separation-architecture.md) | Il progetto Laravel Pizza Meetup implementa un'architettura di tema separato che è fondamentale per il suo funzionamento. Questa architettura… |
| [Architettura Separazione Tema - Modulo Meetup](02-theme-separation-architecture.md) | Il modulo Meetup è strettamente legato all'architettura di tema separato del progetto Laravel Pizza. Questa documentazione spiega come il modulo… |
| [architecture debate: folio public pages json only](architecture-debate-folio-json-only.md) | the meetup theme uses folio + volt for frontoffice. laraxot governance explicitly forbids controllers for frontoffice and forbids page-per-blade… |
| [Laravel Pizza - Architecture: Folio + Volt + Filament](architecture-folio-volt-filament.md) | Per OGNI componente dinamico che necessita interazione server (form, dropdown, modali, ecc.): |
| [⚠️ REGOLA CRITICA: NO declare(strict_types=1); nei File Blade](blade-files-no-strict-types.md) | Questa è una regola CRITICA che deve essere sempre rispettata. |
| [Blade Logic Separation: Content Resolution](blade-logic-separation.md) | Previously, the content-resolver Blade component (Themes/Meetup/resources/views/components/blocks/content-resolver.blade.php) contained… |
| [Block Component Props Pattern - Critical Rule](block-component-props-pattern.md) | Gli eventi non venivano visualizzati nella pagina /it/events nonostante fossero presenti nel file JSON. |
| [block components structure - theme meetup](block-components-structure.md) | il tema Meetup usa un sistema di content blocks dinamici caricati da JSON per comporre le pagine. |
| [BlockData: Auto-Detection and Rendering](blockdata-implementation.md) | BlockData (Modules/Cms/app/Datas/BlockData.php) is the central class for CMS block rendering. It resolves view paths, validates existence, and —… |
| [Eccezione per Volt Inline nei Componenti CMS-Driven](cms-driven-volt-components-exception.md) | Come regola generale, nel progetto LaravelPizza non usiamo Livewire direttamente - usiamo solo Filament Widgets per interattività server-side.… |
| [Component Library - Meetup Theme](component-library.md) | Build a comprehensive component library for the Meetup theme with reusable, documented, and accessible UI components using Tailwind CSS and… |
| [Comprehensive Missing Documentation and Features List](comprehensive-missing-documentation.md) | This document provides a comprehensive analysis of missing documentation and features across the Laravel Pizza project, focusing on modules and… |
| [Dynamic Data Resolution in CMS Blocks](dynamic-data.md) | CMS blocks support dynamic data resolution from Eloquent models. This allows templates to display live data from the database instead of relying… |
| [Filament 5 – riferimento per il tema Meetup](filament-5-theme-reference.md) | Riferimento ufficiale: Filament 5 – Installation. |
| [Folio Container Routing Priority: index.blade.php vs [slug].blade.php](folio-container-routing-priority.md) | Per la URL /it/events/laravel-beginners-pizza-night, Folio usa [container0]/[container1]/index.blade.php invece di [container0]/[slug].blade.php. |
| [Folio Container Routing - Pattern Agnostic](folio-dynamic-container-model-binding.md) | [container0]/[slug0]/index.blade.php  → SOLO router (passa parametri) |
| [Folio + Filament Widgets Integration Guide](folio-filament-widgets-integration.md) | This document describes the proper integration between Laravel Folio (page-based routing), Blade components (static content), and Filament Widgets… |
| [Piano Folio + Volt per il tema Meetup](folio-implementation-plan.md) | Questo documento definisce un piano di implementazione per portare il tema HTML Meetup: |
| [Analisi Comando php artisan folio:list](folio-list-command-analysis.md) | Analizzare e risolvere l'errore del comando php artisan folio:list per verificare lo stato delle pagine Folio configurate nel progetto. |
| [Folio Route Analysis Plan](folio-route-analysis-plan.md) | To ascertain the current usage and configuration of Laravel Folio within the project. This is crucial given the new architectural directive to use… |
| [Folio Route Precedence - Why the Wrong Blade is Matched](folio-route-precedence.md) | When accessing /it/events/laravel-beginners-pizza-night, the wrong Blade file was being rendered. |
| [Folio routing e locale (mcamara/laravel-localization)](folio-routing-locale.md) | 1. Link: tutti i link verso pagine pubbliche (home, events, community, login, register, ecc.) devono usare… |
| [Sistema di Routing e Localizzazione con Laravel Folio + Volt](folio-routing-system.md) | Il modulo CMS utilizza Laravel Folio per gestire le rotte del frontoffice, incluse le rotte localizzate come /it, /en, ecc. Questo sistema… |
| [Laravel Folio - Page Based Routing](folio-routing.md) | Laravel Folio is a page-based router for Laravel that simplifies routing by using Blade templates in the resources/views/pages directory. |
| [Laravel Folio + Volt - Best Practices and Patterns Analysis](folio-volt-best-practices-and-patterns.md) | Based on research of multiple Laravel Folio + Volt repositories and official documentation, this document outlines the best practices and patterns… |
| [Analisi Siti Real-World con Laravel Folio + Volt](folio-volt-examples-analysis.md) | │   ├── index.blade.php          # /blog |
| [Guida Implementazione Folio + Volt - Laravel Pizza Meetups](folio-volt-implementation-guide.md) | Questa guida pratica fornisce istruzioni step-by-step per implementare pagine e componenti utilizzando Laravel Folio e Livewire Volt nel progetto… |
| [Folio + Volt Integration Guide](folio-volt-integration.md) | This document describes the proper integration between Laravel Folio (page-based routing) and Livewire Volt (functional API for Livewire). |
| [Sistema Completo Folio + Volt + JSON](folio-volt-json-system-complete.md) | Request → Folio (routing) → Blade Page → Volt Component → Action → Service/Model |
| [Folio + Volt Patterns - Meetup Theme](folio-volt-patterns.md) | Questo documento descrive i pattern comuni utilizzati nel tema Meetup per implementare pagine con Folio e componenti Volt. |
| [Analisi Progetti Folio + Volt - Tema Meetup](folio-volt-projects-analysis.md) | Analisi dettagliata di progetti reali che utilizzano Folio + Volt, con focus su pattern UI/UX, componenti e implementazioni frontend applicabili… |
| [Recensione Progetti Folio + Volt - Analisi e Best Practices](folio-volt-projects-review.md) | Questo documento recensisce progetti reali, tutorial e risorse che utilizzano Laravel Folio e Livewire Volt, analizzando pattern, best practices e… |
| [Folio + Volt Real-World Examples & Patterns](folio-volt-real-world-examples.md) | This document explores real-world implementations of Laravel Folio and Livewire Volt based on publicly available examples found in the Laravel… |
| [Folio + Volt Real-World Implementation Guide](folio-volt-real-world-implementation.md) | This document provides practical guidance for implementing Laravel Folio and Livewire Volt based on real-world examples and best practices. The… |
| [Laravel Folio & Volt Repository Study Plan](folio-volt-repo-study-plan.md) | To thoroughly investigate a provided list of GitHub repositories that utilize Laravel Folio and Volt, extracting architectural insights,… |
| [Analisi Repository Folio + Volt](folio-volt-repositories-analysis.md) | Analizzare repository GitHub che utilizzano Folio + Volt per estrarre pattern comuni, best practices e implementazioni applicabili al progetto… |
| [Recensioni siti/app Folio + Volt (Tema Meetup)](folio-volt-sites-review.md) | Questo documento raccoglie case study reali di applicazioni costruite con Laravel Folio + Livewire Volt e li guarda dal punto di vista UI/UX e… |
| [Folio + Volt Structure - Meetup Module](folio-volt-structure.md) | I file di pagina sono posizionati in: |
| [Laravel Folio + Volt Implementation Guide](laravel-folio-volt-guide.md) | Laravel Folio and Laravel Volt represent a modern approach to building Laravel applications, particularly for front office implementations. This… |
| [Laravel Folio + Volt Frontend Implementation Guide](laravel-folio-volt-theme.md) | This document provides specific guidance for implementing Laravel Folio and Volt within the Meetup theme for the Laravel Pizza project. The theme… |
| [Laravel Pizza Meetups Theme Implementation](laravel-pizza-theme-implementation.md) | Implement the Laravel Pizza Meetups design to match the original laravelpizza.com website, ensuring the site at http://127.0.0.1:8002/it appears… |
| [Analisi Tutorial: Livewire 3, Volt e Folio - Podcast Player](livewire-volt-folio-tutorial-analysis.md) | Questo documento analizza il tutorial pratico "Learn Livewire 3, Volt, and Folio by building a podcast player" pubblicato su Laravel News. Il… |
| [Analisi Struttura Componente Metatags](metatags-component-structure-analysis.md) | Il componente <x-metatags> già include il tag <head> completo nel suo template. Non è un componente da inserire dentro un <head>, ma sostituisce… |
| [Uso Componente Metatags - Regola Critica](metatags-component-usage.md) | Il componente <x-metatags> centralizza tutta la gestione dei metatag in un unico punto: |
| [View Caching Resolution - Missing Component Reference](missing-component-resolution.md) | The php artisan view:cache command was failing with the error: |
| [🎯 Analisi Componenti Mancanti - LaravelPizza Project - 2026-03-07](missing-components-analysis.md) | Questo documento fornisce un'analisi dettagliata dei componenti mancanti per elevare laravelpizza.com ad un ecosistema completo di meetup,… |
| [Missing Documentation and Features Analysis](missing-documentation-analysis.md) | This document analyzes the current state of the Laravel Pizza project and identifies missing documentation and features that should be addressed. |
| [SVG Icon System - Complete Implementation Guide](svg-icons-system-complete.md) | Ho analizzato a fondo il problema del logo e creato un sistema SVG professionale che rispetta tutti gli standard del progetto: |
| [Task: Implementare Block Components Mancanti - Tema Meetup](task-block-components.md) |  |
| [Task: Completare Sistema Blocks - Cms](task-completare-sistema-blocks.md) | Il sistema blocks e' funzionante con 7 tipi (Paragraph, Navigation, Newsletter, Logo, Actions, SocialLinks, Links) ma necessita estensione per… |
| [Dal nome tenant al tema pubblico (pub_theme)](tenant-name-to-pub-theme.md) | La risoluzione del tema dipende dal modulo Tenant: il nome tenant determina la cartella di config da cui si legge xra.php e quindi pub_theme. |
| [Theme Development Rules - Laravel Pizza Meetups](theme-development-rules.md) | 1.  Environment: Check .env for APP_URL (defines the tenant/site). |
| [Laravel Pizza Meetups - Theme Folio + Volt Implementation](theme-folio-volt-implementation.md) | This document details the implementation of Laravel Folio and Volt within the Meetup theme for the Laravel Pizza project. The theme leverages… |
| [🎯 Piano Miglioramento Theme Meetup](theme-improvement-roadmap.md) | 1. ❌ Logo generico - Non specifico per LaravelPizza |
| [Laravel Pizza HTML Theme - Improvements Documentation](theme-improvements.md) | This document details all the modern improvements and best practices implemented in the Laravel Pizza Meetup Theme HTML files. The theme… |
| [Guida Integrazione Tema Meetup con Laravel](theme-integration-guide.md) | Questa guida spiega come integrare il tema HTML statico Meetup con l'applicazione Laravel, convertendo i file HTML in Blade templates e integrando… |
| [Risoluzione del tema e workflow di build](theme-resolution-and-workflow.md) | La separazione del tema dal core è fondamentale: il tema pubblico (Meetup) è determinato dalla configurazione tenant, non hardcodato. |
| [Theme Styling Implementation - Laravel Pizza Meetups](theme-styling-implementation.md) | Portare gli stili e JavaScript dalla versione statica HTML ai file Laravel per replicare il design di laravelpizza.com. |
| [Volt Component Pattern - Meetup Theme](volt-component-pattern.md) | // ❌❌❌ MAI FARE QUESTO - COMPLETAMENTE SBAGLIATO ❌❌❌ |
| [Volt Components nel Tema Meetup](volt-components-usage.md) | Il tema Meetup utilizza Laravel Folio per il routing e Livewire Volt per i componenti interattivi. Questo documento descrive come utilizzare… |
| [Volt Component: public array $data = [] è INDISPENSABILE](volt-data-property-indispensable.md) | new class extends Component { |
