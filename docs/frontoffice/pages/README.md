---
title: "Pagine del front office"
type: index
document_type: index
---

# Pagine del front office

Eventi, dettaglio evento, dashboard, registrazione, login, profilo: analisi, piani e stato di implementazione.

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Implementazione Pagine About e Contact - Documentazione Completa](about-contact-pages-implementation.md) | Implementare le pagine About e Contact come pagine pubbliche essenziali (Phase 1 - Essential Public Pages) seguendo rigorosamente la regola… |
| [Auth Pages - UI/UX Guidelines](auth-pages-design.md) | This document describes the design patterns and best practices for authentication pages (login, register, password reset) in the Meetup theme. |
| [Auth Pages UI/UX Guidelines](auth-pages-uiux.md) | This document defines the design standards for authentication pages (login, register, password reset). |
| [Authentication UI/UX Best Practices](authentication-ui-ux.md) | This document outlines the UI/UX standards for authentication pages (login, register, password reset) in the Meetup theme. |
| [Sistema Eventi e Calendario - Documentazione Mancante](calendar-events-missing.md) | Il sistema di eventi e calendario rappresenta una componente fondamentale del modulo Meetup che è stata pianificata ma non ancora implementata.… |
| [CMS-Driven Pages System](cms-driven-pages-system.md) | The CMS-driven pages system allows content management through JSON files stored in config/local/{tenant}/database/content/pages/. Each JSON file… |
| [Critical Rules for MeetupDashboard Implementation](critical-dashboard-rules.md) | When enhancing the MeetupDashboard (Modules/Meetup/app/Filament/Pages/MeetupDashboard.php), always include the following specific widgets: |
| [Architettura Dashboard - Modulo Meetup](dashboard-architecture.md) | Il dashboard del modulo Meetup (MeetupDashboard.php) rappresenta il centro nevralgico dell'esperienza admin per la gestione degli eventi e delle… |
| [Dashboard.php Implementation Summary](dashboard-implementation-summary.md) | Modules/Meetup/app/Filament/Pages/Dashboard.php |
| [Integrazione Dashboard - Tema Meetup](dashboard-integration.md) | Questo documento spiega come il dashboard del modulo Meetup si integra con il tema Meetup, creando un'esperienza coerente tra l'area admin e… |
| [Completamento Dashboard.php - Modulo Meetup](dashboard-page-completion.md) | 1. Dashboard.php - Esiste ma è vuoto (solo commenti) |
| [Dashboard Page Design - Laravel Pizza Meetups](dashboard-page-design.md) | Questo documento descrive il design e l'implementazione della pagina dashboard per Laravel Pizza Meetups, basato sul design di… |
| [Piano di Implementazione - Event Detail Alignment](event-detail-implementation-plan.md) | Completare l'allineamento della pagina evento locale con la versione produzione di laravelpizza.com. |
| [Event Detail Page - Current State](event-detail-page-status.md) | The original laravelpizza.com site is currently showing a "Hostinger Horizons" error page, making it impossible to compare with the original… |
| [Event Detail Page - Theme Implementation](event-detail-page-theme.md) | The event detail page at http://127.0.0.1:8000/it/events/laravel-11-release-pizza-party is fully functional. |
| [Event Detail Page - February 2026](event-detail-page.md) |  |
| [Event Detail Page - Technical Requirements](event-detail-technical.md) | Pagina di riferimento: https://laravelpizza.com/events/1 |
| [Meetup Module - Enterprise Event Management System](event-management-roadmap.md) | The Meetup module provides comprehensive event management capabilities including event creation, registration management, scheduling, venue… |
| [Event Rendering Flow in Meetup Theme](event-rendering-flow.md) | This document details how events are rendered in the Meetup theme, focusing on the interplay between the events.json configuration, the Folio… |
| [Event Seeding & Schema.org Documentation](event-seeding.md) | Originariamente, gli eventi erano gestiti come blocchi di contenuto statico dentro i file .json della directory content/pages/. Per un sistema… |
| [Event Sourcing Integration](event-sourcing-integration.md) | The Laravel Pizza project implements event sourcing using the spatie/laravel-event-sourcing package, primarily through the Activity module. |
| [Events System - CMS-Driven Pages](events-cms-driven-pages.md) | The events system uses CMS-driven pages with JSON files and Plain Blade components to display event lists and event details. |
| [Events Detail Component - Slug0 Model Loading](events-detail-slug0-loading.md) | Il componente events/detail.blade.php è un Plain Blade Component (NON Volt, NON Livewire) che carica automaticamente l'evento dallo slug nell'URL. |
| [Architettura Eventi Dinamici - Modulo Meetup](events-dynamic-architecture.md) | Il sistema eventi del modulo Meetup utilizza un'architettura dinamica e configurabile via JSON che permette di: |
| [Events Page Analysis](events-page-analysis.md) | La pagina /it/events attualmente: |
| [Events Page Implementation Plan](events-page-implementation-plan.md) | To make the local route http://127.0.0.1:8000/it/events visually and functionally identical to https://laravelpizza.com/events. This involves… |
| [Events Page Implementation](events-page-implementation.md) | The events page at /it/events is dynamically generated using a Block component and configured via JSON. |
| [Events Page - Implementation Status](events-page-status.md) | URL: http://127.0.0.1:8000/it/events |
| [Events Page - Theme Implementation](events-page-theme.md) | The events page at http://127.0.0.1:8000/it/events is now displaying events from the database. |
| [Events Page Analysis](events-page.md) | Trasformare /it/events in un vero hub di eventi, replicando il design e le funzionalità di laravelpizza.com/events. |
| [Regola Critica: Pagine Folio = Solo JSON, NO Blade Files](folio-pages-json-only-rule.md) | {{-- File: Themes/Meetup/resources/views/pages/contact.blade.php --}} |
| [GDPR Compliance - Meetup Theme](gdpr-compliance-theme.md) | Questo documento definisce i requisiti GDPR (General Data Protection Regulation - Regolamento UE 2016/679) per il tema Meetup di LaravelPizza.com,… |
| [GDPR Compliance - User Registration Module](gdpr-compliance.md) | Questo documento definisce i requisiti GDPR (General Data Protection Regulation - Regolamento UE 2016/679) per il sistema di registrazione utenti… |
| [Homepage Block Implementation Plan](homepage-block-implementation-plan.md) | To fully implement the http://127.0.0.1:8000/it route (rendered by Themes/Meetup/resources/views/pages/index.blade.php) by creating all necessary… |
| [Homepage Content Analysis Report](homepage-content-analysis.md) | {{ trans('pub_theme::home.title') }} |
| [LoginWidget Filament Schema JavaScript Errors - Roadmap](login-widget-filament-schemas.md) | Uncaught ReferenceError: filamentSchema is not defined |
| [MeetupDashboard Implementation in Laravel Pizza Meetups](meetup-dashboard-implementation.md) | The MeetupDashboard (located at Modules/Meetup/app/Filament/Pages/MeetupDashboard.php) has been enhanced to provide specific insights for the… |
| [MeetupDashboard Philosophy and Implementation](meetup-dashboard-philosophy.md) | The MeetupDashboard (located at Modules/Meetup/app/Filament/Pages/MeetupDashboard.php) serves as the administrative dashboard for the Meetup… |
| [Missing Pages Analysis - Laravel Pizza Meetups](missing-pages-analysis.md) | Analizzare tutte le pagine presenti nel prototipo HTML statico e implementarle nel sistema Laravel con Folio + JSON content. |
| [Page Creation Strategy: JSON-Driven Content Blocks](page-creation-strategy.md) | To define and document the correct, "Laraxot"-aligned strategy for creating new content pages within the application, ensuring consistency,… |
| [PasswordData Implementation Summary - LaravelPizza Project](passworddata-implementation-summary.md) | This document provides a comprehensive overview of the PasswordData integration across the LaravelPizza project, including User module, GDPR… |
| [PasswordData Integration in Meetup Theme](passworddata-integration.md) | This document describes the integration of PasswordData class across all registration forms in the Meetup theme, ensuring consistent, secure, and… |
| [Profile Page Design - Laravel Pizza Meetups](profile-page-design.md) | Questo documento descrive il design e l'implementazione della pagina profilo utente per Laravel Pizza Meetups, basato sul design di… |
| [🎯 Piano di Miglioramento Register Clickbait](register-improvement-roadmap.md) | Ora implemento le migliorie nel RegisterWidget seguendo i principi studiati: |
| [Register Page Color System](register-page-color-system.md) | Color palette for the registration page following LaravelPizza brand guidelines with WCAG AA compliance. |
| [Register Page Design Research 2026](register-page-design-research.md) | This document compiles the latest design patterns, UX best practices, and modern trends for registration/signup pages based on comprehensive… |
| [Register Page Enhancements: Theme-Specific Updates](register-page-enhancements.md) | This document details the theme-specific changes made to the Meetup theme's registration page to align with the "super clickbait" strategy and… |
| [Register Page Implementation Plan 2026](register-page-implementation-plan.md) | Based on comprehensive research from 8 top design resources, this document outlines the enhanced implementation plan for LaravelPizza Meetup… |
| [Register Page UI/UX Improvements](register-page-improvements.md) | Complete overhaul of the registration page at /auth/register with enhanced UI/UX, WCAG 2.2 AAA compliance, SEO optimization, and clickbait… |
| [Register Page WCAG Compliance](register-page-wcag.md) | WCAG 2.1 compliance for the registration page ensuring accessibility for all users. |
| [RegisterWidget — GDPR-Compliant Registration](register-widget.md) | The RegisterWidget uses custom Livewire public properties for consents instead of Filament's Checkbox components to allow full HTML flexibility in… |
| [Registration Page UI/UX, WCAG, and GDPR Best Practices](registration-ui-ux-wcag-gdpr.md) | This document summarizes best practices for designing and implementing user registration pages, with a focus on UI/UX, Web Content Accessibility… |
| [Task: Implement Education Events](task-education-events.md) | Support EducationEvent type for workshops, training sessions, and hackathons with proper Schema.org structured data. |
| [Task: Implement Event Reservation System](task-event-reservations.md) | Implement a complete reservation and ticketing system for events using Schema.org EventReservation and Offer patterns. |
| [Task: Implement Event Scheduling System](task-event-scheduling.md) | Implement recurring event support using Schema.org eventSchedule pattern to allow meetups to recur weekly, monthly, or on custom schedules. |
| [Task: Implement Event Series Model](task-event-series.md) | Create an EventSeries model to group recurring meetups (e.g., "Monthly Laravel Pizza Milan") with proper Schema.org structured data support. |
| [Task: Integrazione Calendario - Meetup](task-integrazione-calendario.md) |  |
| [User vs Profile: Guida Completa alla Progettazione](user-profile.md) | 1. Introduzione |
| [Analisi Errore: view not found: pub_theme::components.blocks.hero.main](view-not-found-pub-theme-hero-analysis.md) | view not found: pub_theme::components.blocks.hero.main |
| [Soluzione: view not found: pub_theme::components.blocks.hero.main](view-not-found-pub-theme-hero-solution.md) | view not found: pub_theme::components.blocks.hero.main |
| [Volt Component per Block CMS - Pattern Corretto](volt-event-detail-component.md) | Themes/Meetup/resources/views/livewire/blocks/events/ |
