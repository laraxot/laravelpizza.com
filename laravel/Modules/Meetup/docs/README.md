---
title: "Documentazione del modulo Meetup"
type: index
document_type: index
---

# Documentazione del modulo Meetup

Dominio di LaravelPizza: eventi, sedi, relatori, sponsor, iscrizioni, pannello admin `/meetup/admin`, assistente AI e server MCP. Il front office è documentato nel tema ([`../../../Themes/Meetup/docs/`](../../../Themes/Meetup/docs/README.md)); il progetto in [`../../../../docs/`](../../../../docs/README.md). Molte pagine sono storiche: se contraddicono il codice, vale il codice.

## Da dove partire

- Manuale del pannello admin: [`manuals/manuale-utente.md`](manuals/manuale-utente.md)
- Back office: [`back-office-panels.md`](back-office-panels.md) (area organizzatori, eventi, dashboard, marchio), [`back-office-catalog.md`](back-office-catalog.md) (relatori, sponsor, sedi), [`back-office-authorization.md`](back-office-authorization.md) (chi vede e modifica cosa)
- Assistente AI in chat: [`assistant.md`](assistant.md); server MCP: [`mcp-server.md`](mcp-server.md)
- Stato temporale degli eventi: [`event-timing-status.md`](event-timing-status.md); cancellazione account: [`account-deletion.md`](account-deletion.md)
- Dati di presentazione dell'evento nel front office: [`event-presentation-data.md`](event-presentation-data.md)
- Indice storico dettagliato: [`documentation-index.md`](documentation-index.md)

Le pagine che prima stavano concatenate nel digest `digests/overflow-history.md` sono tornate pagine per argomento: 40 nelle sottocartelle qui sotto, le altre 85 esistevano già (identiche o quasi) in `docs/` di progetto o in questo modulo.

## Sottocartelle

- [Architettura (storico del modulo)](architecture/README.md)
- [Front office (storico del modulo)](frontoffice/README.md)
- [Progetto e task (storico del modulo)](project/README.md)
- [Qualità (storico del modulo)](quality/README.md)

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Cancellazione dell'account](account-deletion.md) | Un solo percorso, Modules\Meetup\Actions\Profile\DeleteOwnAccountAction, qualunque sia la via d'ingresso: |
| [Action Pattern Documentation](action-pattern.md) | The Laravel Pizza project extensively uses the action pattern for business logic implementation, following the "Action-Domain-Responder" (ADR)… |
| [API Endpoints - LaravelPizza Meetup Platform](api-endpoints.md) | LaravelPizza uses Folio + Volt + CMS-driven pages for the public frontend. There are NO traditional API controllers or routes in web.php/api.php… |
| [Laravel Pizza Meetups - Architectural Rules & Best Practices](architectural-rules.md) | Based on the Genesis starter kit (https://github.com/thedevdojo/genesis), implement: |
| [🏗️ Laravel Pizza Meetups - Architecture Reference](architecture-reference.md) | ├── pages/              # Folio routes (become URLs automatically) |
| [Architectural Rules & Guidelines (LaraXot)](architecture-rules.md) | This project follows a strict architectural approach designed for scalability, maintainability, and developer velocity. |
| [Assistente AI nel sito](assistant.md) | Un utente loggato apre "Chiedi all'assistente" (in basso a destra in tutte le pagine pubbliche) e scrive, per esempio, |
| [Back office: chi vede e modifica cosa](back-office-authorization.md) | Organizzatori solo sui propri eventi, super-admin su tutto, catalogo di relatori/sponsor/sedi condiviso: policy, query e test. |
| [Back office: relatori, sponsor e sedi](back-office-catalog.md) | Moduli a due colonne con foto e logo, liste con filtri e stato vuoto, traduzioni in sei lingue. |
| [Back office di LaravelPizza](back-office-panels.md) | Pannelli, area organizzatori, lista e modulo evento, dashboard, notifiche, marchio. |
| [Logica di Business e Funzionalità del Progetto Laravel Pizza](business-logic.md) | 1. Ricerca Pizze: Cliente naviga nel menu |
| [Piano Completo 2025 - Laravel Pizza Meetups](complete-roadmap.md) | 1. Stato Attuale |
| [Laravel Pizza Meetups - Project Completion Plan](completion-plan.md) | The Laravel Pizza Meetups project is a comprehensive Laravel-based community platform for Laravel developers to connect, share knowledge, and… |
| [Miglioramento Config Module Meetup](config-improvement.md) | Migliorare il file di configurazione del modulo Meetup seguendo il pattern standard degli altri moduli e le best practices documentate. |
| [🤝 Contributing to LaravelPizza](contributing.md) | Grazie per voler contribuire a LaravelPizza! Questa guida ti aiuterà a contribuire efficacemente al progetto. |
| [Code Coverage: Meetup](coverage.md) | This module contains meetup event management functionality for the application. |
| [🗄️ Database Schema - Modulo Meetup](database-schema.md) | Il database del modulo Meetup è progettato per gestire un sistema completo di ordinazione pizze online, con supporto per menu dinamico,… |
| [Dependencies (Module Meetup)](dependencies.md) | Canonical dependency map: |
| [Laravel Pizza Deployment & Operations Guide](deployment-operations.md) | The Laravel Pizza project follows modern deployment practices with support for multiple environments, zero-downtime deployments, and automated… |
| [Design System - LaravelPizza](design-system.md) | Design system for the LaravelPizza developer meetup platform. Colors verified from the actual laravelpizza.com site. |
| [Laravel Pizza Development Workflow & Best Practices](development-workflow.md) | git clone <repository-url> |
| [🛠️ Guida Sviluppo - Modulo Meetup](development.md) | Questa guida descrive il workflow di sviluppo completo per il modulo Meetup, dal setup dell'ambiente fino al deployment. |
| [Docs Health - Meetup](docs-health.md) | 1. Read order: 00-index.md -> README.md -> focused docs. |
| [📚 Indice Completo Documentazione - LaravelPizza Project](documentation-index.md) | Questo documento fornisce un indice completo di tutta la documentazione del progetto LaravelPizza, organizzata per area e priorità. |
| [LaravelPizza — Domain Analysis](domain-analysis.md) | LaravelPizza is a community platform for Laravel/PHP developers to organize and attend meetups ("pizzate"). It is NOT a pizza e-commerce or food… |
| [Dynamic Event Loading and SEO-Friendly URLs in Meetup Module](dynamic-event-loading.md) | This document outlines the mechanism for dynamically loading events and generating SEO-friendly URLs within the Meetup module, adhering to Laraxot… |
| [Event Seeding & Schema.org Documentation](event-seeding.md) | Originariamente, gli eventi erano gestiti come blocchi di contenuto statico dentro i file .json della directory content/pages/. Per un sistema… |
| [Stato temporale di un evento](event-timing-status.md) | Event::timingStatus() dice al front office in che momento si trova un evento rispetto a "adesso". |
| [Indici di events](events-indexes.md) | L'indice composto è in database/migrations/2026_12_26_000001_add_status_start_date_index_to_events_table.php |
| [🎉 Sistema Gestione Eventi - LaravelPizza](events-system.md) | Il Sistema di Gestione Eventi permette alla community LaravelPizza di organizzare e promuovere eventi speciali per sviluppatori Laravel come: |
| [Factory Implementation Plan - Meetup Module](factories-plan.md) | Create a robust set of factories for the Meetup module to support 100% test coverage and realistic data generation. All factories must follow… |
| [Meetup Module Factories](factories.md) | Documentazione completa delle factory per il modulo Meetup. |
| [🎯 Features e Requirements - LaravelPizza](features.md) | Questo documento descrive tutte le funzionalità e i requirements funzionali del progetto LaravelPizza, organizzati per priorità e area funzionale. |
| [Filament Integration Documentation](filament-integration.md) | The Laravel Pizza project uses Filament as its admin panel framework, with extensive customization to integrate with the modular architecture and… |
| [Folio Dynamic Routing with [container0]](folio-dynamic-routing.md) | Using [container0] is a dynamic, generic routing pattern that follows the same philosophy as the CMS catch-all [slug].blade.php. |
| [Piano Folio + Volt per il modulo Meetup](folio-routing-plan.md) | Questo documento serve a pianificare (non a implementare) come usare Folio+Volt nel modulo Meetup. |
| [Laravel Folio - Page Based Routing](folio-routing.md) | Laravel Folio is a page-based router for Laravel that simplifies routing by using Blade templates in the resources/views/pages directory. |
| [Gap Analysis - Modulo Meetup](gap-analysis.md) | Il modulo Meetup contiene la logica business richiesta per replicare laravelpizza.com, ma alcune aree risultano ancora incomplete o solo… |
| [GitHub Updates - Localization & UI Enhancements](github-updates.md) |  |
| [🍕 LaravelPizza - Versione HTML Statica con Tailwind + Vite](html-static-version.md) | È stata completata con successo la creazione della versione HTML statica di LaravelPizza.com utilizzando Tailwind CSS 4 e Vite come build tool. |
| [Implementation Guide - LaravelPizza Meetup Platform](implementation-guide.md) | This guide covers the implementation of the LaravelPizza developer meetup platform, built on Laravel 12 + Filament 5 + Laraxot modular architecture. |
| [Implementation Log: Logo Updates and Documentation](implementation-log.md) | This document captures the implementation of logo updates across all HTML pages to ensure consistency with the official laravelpizza.com logo. |
| [Meetup Module Implementation Plan](implementation-plan.md) | This document outlines the implementation steps for creating a Meetup module that replicates the functionality found in the laravelpizza.com… |
| [Riassunto Implementazione - Laravel Pizza Meetups](implementation-summary.md) | Queste differenze guidano l'implementazione Folio+Volt: la homepage del tenant Laravel Pizza deve usare header, hero e blocchi features/stats/cta… |
| [📦 Guida Installazione - Modulo Meetup](installation.md) | I seguenti moduli devono essere installati e attivati: |
| [Meetup Journey: Super Mucca Edition](journey.md) | This document tracks the implementation of the core user journey for meetups. |
| [Localization Standard (Modulo Meetup)](localization-standard.md) | Il modulo Meetup segue lo standard di localizzazione basato su mcamara/laravel-localization. Tutti gli URL pubblici e i link devono preservare il… |
| [MCP Server Configuration - Meetup Module](mcp-configuration.md) | The Meetup module's MCP configuration enables AI assistants to interact with: |
| [MCP (Model Context Protocol) Integration in Themes](mcp-integration.md) | The Laravel Pizza project includes MCP (Model Context Protocol) integration in the Themes/Meetup, providing AI-assisted development capabilities. |
| [Server MCP](mcp-server.md) | Con il server MCP (Model Context Protocol), Claude, Cursor e gli altri client compatibili usano Laravel Pizza Meetups |
| [MCP Servers Setup Guide](mcp-servers-setup.md) | This document describes the Model Context Protocol (MCP) servers configured for the Laravel Pizza Meetups project. MCP allows Claude Code to… |
| [Funzionalità Mancanti - Modulo Meetup](missing-features.md) | Questo documento descrive tutte le funzionalità pianificate ma non ancora implementate nel modulo Meetup del progetto Laravel Pizza. Il modulo è… |
| [Architettura Modelli - Modulo Meetup](models-architecture.md) | Questo documento descrive l'architettura dei modelli Eloquent per il modulo Meetup, seguendo le convenzioni Laraxot e i pattern del progetto. |
| [Modular Architecture Documentation](modular-architecture.md) | The Laravel Pizza project follows a modular architecture using nwidart/laravel-modules, enabling separation of concerns and scalable development. |
| [Laravel Pizza Meetups - Monetization Strategy](monetization-strategy.md) | This document outlines various monetization strategies for the Laravel Pizza Meetups platform. The strategies focus on creating sustainable… |
| [PHPStan Wave 2026-03-10](phpstan-wave.md) | Eseguito ./vendor/bin/phpstan analyse Modules (3317 file) con risultato 106 errors. |
| [PHPStan zero — sessione 2026-07-08](phpstan-zero.md) | Gate sessione (start.txt) ha segnalato 33 errori su phpstan analyse Modules. Obiettivo: zero errori forward-only, senza toccare phpstan.neon. |
| [PHPStan Configuration](phpstan.md) | This module adheres to PHPStan Level 10. |
| [Meetup - Product Requirements Document (PRD)](prd.md) | Il modulo Meetup gestisce eventi e meetup per sviluppatori Laravel. È il cuore del dominio LaravelPizza: eventi tech, iscrizioni, sedi, organizzatori. |
| [ProfileFactory - Meetup Module](profile-factory.md) | Factory per la creazione di profili nel contesto Meetup. Il profilo Meetup estende BaseProfile (User) ma usa la connessione meetup e uno schema… |
| [Filosofia del Progetto LaravelPizza.com](project-philosophy.md) | Questo progetto non è un "esempio giocattolo", ma la base per meetup veri, pagine reali, community reali. |
| [Laravel Pizza Meetups - Scopo del Progetto](project-purpose.md) | 1. Community di Sviluppatori: Piattaforma social per sviluppatori Laravel, Filament e Livewire |
| [🚀 QuickStart Guide - LaravelPizza](quickstart.md) | Questa guida ti permetterà di avere LaravelPizza funzionante in 5 minuti e creare il tuo primo ordine pizza! |
| [Analisi Reale LaravelPizza.com](real-website-analysis.md) | Dopo una ricerca approfondita, ho identificato che laravelpizza.com è un progetto demo/educativo che serve come piattaforma per la community di… |
| [Roadmap (Module Meetup)](roadmap.md) | Questo piano copre il module Meetup e le sue integrazioni principali. |
| [Indice Regole Critiche - Modulo Meetup](rules-index.md) | 1. Regole Critiche Consolidate |
| [Scopo del Progetto - Laravel Pizza Meetups](scopo-progetto.md) | Il progetto NON gestisce: |
| [Laravel Pizza Security Features & Best Practices](security-features.md) | The Laravel Pizza project implements comprehensive security measures across all layers of the application, following industry best practices and… |
| [Laravel Pizza Meetups - SEO & Marketing Strategy](seo-marketing-plan.md) | This document outlines the comprehensive SEO and marketing strategy for the Laravel Pizza Meetups project. The strategy focuses on building a… |
| [Guida Servizi - Modulo Meetup](services-guide.md) | Questo documento descrive i servizi del modulo Meetup, responsabili della logica di business complessa e delle operazioni che coinvolgono più modelli. |
| [Schema.org Research - Start Document](start.md) | The following Schema.org URLs were thoroughly studied: |
| [SVG: file .svg e icone Meetup (no inline nelle Blade)](svg-icons-no-hardcoded-blade.md) | Il logo ufficiale del modulo Meetup è il contenuto attuale di Modules/Meetup/resources/svg/logo.svg. Non sostituire questo file con altre… |
| [SVG Management Guide - Laravelpizza (Laravel 12.x)](svg-management-guide.md) | Questo documento definisce la gestione degli SVG per il progetto Laravel Pizza che segue la filosofia Laravel 12.x con multi-tenant support. |
| [Task: Implementare Profili Speaker - Meetup](task-profili-speaker.md) |  |
| [Task: Implement RSVP Actions (Join/Leave)](task-rsvp-actions.md) | Implement Schema.org compliant RSVP system using JoinAction and LeaveAction patterns for tracking event participation with proper structured data… |
| [Task: Implementare Sistema Eventi Completo - Meetup](task-sistema-eventi.md) | Completare il sistema gestione eventi con tutte le funzionalita' necessarie per la piattaforma LaravelPizza. |
| [Meetup Module: Test Strategy for 100% Coverage](test-strategy.md) | The Meetup module is the core business logic for LaravelPizza's event management platform. Achieving 100% coverage requires testing: |
| [Testing Documentation](testing.md) | This document provides testing guidelines and examples for the Meetup module in Laraxot. |
| [Meetup Theme Integration Guide](theme-integration.md) | This document outlines how to integrate the Meetup functionality with the existing Meetup theme in the /Themes/Meetup/ directory to create a… |
| [Theme Infrastructure & Knowledge Base](theme.md) | Questa documentazione definisce la struttura fondamentale e il workflow operativo per la gestione del tema nel progetto. |
| [TODO List - Meetup Module](todo.md) |  |
| [Regole per le Traduzioni nel Modulo Meetup](translation-rules.md) | 'about_this_event' => 'About This Event', |
| [LaravelPizza — Viral Marketing Plan](viral-marketing-plan.md) | Become the reference platform for Laravel meetups in Italy and Europe. |
