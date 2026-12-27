---
title: "Architettura"
type: index
document_type: index
---

# Architettura

Architettura di LaravelPizza: Laraxot, moduli, service provider minimali, configurazione tenant e tema, pagine CMS in JSON, database. Le regole vincolanti sono riassunte in `CLAUDE.md`; per ogni modulo la fonte è `laravel/Modules/<Modulo>/docs/`.

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [modules/](modules/README.md) | Note trasversali ai moduli (prima in `laravel/Modules/docs`, spostate qui in #621: in `Modules/` ogni cartella deve essere un modulo con `module.json`) |
| [🛠️ Filament 5.x Core Migration Guide](01-filament-5-migration-guide.md) | This guide outlines the mandatory steps for upgrading Laraxot modules to Filament 5.x. |
| [Creazione Risorse Filament 5.x - Laravel Pizza Meetup](02-filament-5-resource-creation.md) | La creazione di risorse Filament 5.x è il processo attraverso cui definisci le tabelle di database, le form di modifica e le interfacce di… |
| [Architettura Avanzata del Framework Xot basata sui Principi Filament](advanced-framework-architecture.md) | Basandoci sui principi architetturali osservati nel pacchetto filament-spatie-laravel-database-mail-templates, questo documento illustra come… |
| [Routing Dinamico Agnostico - Meetup Theme](agnostic-routing.md) | Il tema Meetup utilizza un routing dinamico agnostico basato su Folio, dove il file [container0]/[slug0]/index.blade.php funge esclusivamente da… |
| [Laravel Pizza Meetups - Architectural Rules & Best Practices](architectural-rules.md) | Based on the Genesis starter kit (https://github.com/thedevdojo/genesis), implement: |
| [Architectural Zen: Content and Workflow](architectural-zen.md) | This document codifies the "crystal clear" architectural rules for the Laravel Pizza project, ensuring a deep understanding of the system's… |
| [Miglioramenti Architettura Tema Meetup](architecture-improvements.md) | Non è stato possibile accedere al repository GitHub specificato (aurmich/theme_sixteen_fila4/tree/develop/Main_files/five), ma ho analizzato la… |
| [Task: Cms Docs Consolidation & Cleanup](cleanup-cms-docs.md) | Sfoltire l'enorme documentazione del modulo Cms (320+ file), eliminando duplicati (es. file con suffisso -1.md o _1.md), file di report temporanei… |
| [Miglioramento Config Module Meetup](config-improvement.md) | Migliorare il file di configurazione del modulo Meetup seguendo il pattern standard degli altri moduli e le best practices documentate. |
| [Configuration System Architecture - Tenant Module](configuration-logic-analysis.md) | Il sistema di configurazione multi-tenant utilizza percorsi specifici per ogni tenant. L'utente ha identificato che i file di configurazione non… |
| [Filosofia Architetturale: Pattern [container0] Generico](container0-pattern-philosophy.md) | Il pattern [container0] rappresenta la filosofia architetturale di LaravelPizza: un sistema generico, scalabile e CMS-driven che evita la… |
| [Pattern [container0]/[slug0] - Agnostic CMS-Driven](container0-slug0-agnostic-pattern.md) | Il file [container0]/[slug0]/index.blade.php deve essere completamente agnostico e CMS-driven. Non deve contenere logica specifica per alcun tipo… |
| [Database config standard (Laravel 12.x)](database-config-standard.md) | Il file config/database.php deve essere allineato allo standard di Laravel 12.x per garantire compatibilita' e manutenibilita'. |
| [Database Configuration Rule - Laraxot Architecture](database-configuration-rule.md) | // ❌ ERRATO - Questo file non deve contenere connessioni manuali |
| [REGOLA CRITICA: config/database.php](database-php-connection-rule.md) | I file config//database.php NON devono contenere connessioni hardcoded per i moduli (notify, geo, media, job, xot, activity, cms, gdpr, lang,… |
| [🗄️ Database Schema - Modulo Meetup](database-schema.md) | Il database del modulo Meetup è progettato per gestire un sistema completo di ordinazione pizze online, con supporto per menu dinamico,… |
| [EnumTrait Pattern - Standard Architetturale per Enums](enum-trait-pattern.md) | EnumTrait è il trait standard di Laraxot per tutti gli enum PHP backed che necessitano di integrazione con Filament UI. Centralizza etichette,… |
| [Meetup Module Factories](factories.md) | Documentazione completa delle factory per il modulo Meetup. |
| [Filament 5 + Laraxot Rules - Xot Module](filament-5-laraxot-rules.md) | Definire le regole globali Laraxot per l’upgrade e l’utilizzo di Filament 5.x in tutti i moduli, mantenendo: |
| [Guida Completa: Upgrade Filament 5 + Livewire 4 - Modulo Xot](filament-5-livewire-4-complete-guide.md) | Questa guida documenta l'upgrade da Filament 4.x + Livewire 3.x a Filament 5.x + Livewire 4.x per il progetto Laraxot, con particolare focus sul… |
| [Guida upgrade Filament 5 - Modulo Xot](filament-5-upgrade-guide.md) | Per una guida completa e dettagliata su tutti i breaking changes e le procedure di upgrade, vedi: |
| [Applicazione dei Principi di Architettura Filament ai Moduli](filament-architecture-principles.md) | Dopo aver studiato il pacchetto filament-spatie-laravel-database-mail-templates, possiamo applicare i suoi principi architetturali ad altri moduli… |
| [Filament v5 Upgrade Guide](filament-v5-upgrade-guide.md) | Filament v5 was released on January 16, 2026. The main change is support for Livewire v4, which requires Laravel v11.28+ and PHP 8.2+. |
| [⚠️ REGOLA CRITICA: Filament Widgets, NON Livewire Diretto](filament-widgets-not-livewire-critical-rule.md) | Questa è una regola ASSOLUTA e CRITICA che deve essere sempre rispettata. |
| [Sintesi: Applicazione dei Principi Architetturali ai Moduli LaravelPizza](framework-architecture-synthesis.md) | Dopo aver studiato il pacchetto filament-spatie-laravel-database-mail-templates di Olivier Guerriat, abbiamo analizzato come applicare i suoi… |
| [Pattern Helper Class per Componenti Blade](helper-class-pattern.md) | Quando un componente Blade viene incluso tramite @include() (non montato come Livewire), non può essere un Volt Component completo. In questo caso… |
| [JSON Content System Architecture - CMS Module](json-content-system-architecture.md) | Il sistema di contenuti JSON utilizza percorsi specifici per memorizzare e caricare contenuti dinamici per le pagine. I percorsi sono… |
| [Laravel-FFMpeg – Pattern Laraxot nel Modulo Media](laravel-ffmpeg-patterns-laraxot.md) | Questa guida descrive come usare protonemedia/laravel-ffmpeg seguendo i pattern architetturali |
| [⚠️ REGOLA CRITICA - Namespace Laravel Modules OBBLIGATORIA](laravel-modules-namespace-critical-rule.md) | // ❌ GRAVEMENTE ERRATO - NON FARE MAI! |
| [Compatibilità Architetturale Laraxot - Modulo Meetup](laraxot-architectural-compliance.md) |  |
| [Laraxot Coding Standards](laraxot-coding-standards.md) | This document outlines key coding standards and best practices specific to the Laraxot methodology. Adhering to these conventions is mandatory to… |
| [Laraxot MeetupServiceProvider Refactor - [DATE]](laraxot-meetup-service-provider-refactor.md) | class MeetupServiceProvider extends ServiceProvider |
| [MeetupServiceProvider - Conformità Filosofia Laraxot](meetup-service-provider-laraxot-compliance.md) | Il MeetupServiceProvider non rispetta la filosofia Laraxot per i ServiceProvider: |
| [Migration UUID Conversion - Meetup Module](migration-uuid-conversion.md) | Il modulo Meetup utilizza UUID per le chiavi primarie. Le migrazioni devono gestire correttamente la conversione. |
| [Pattern Architetturali Moderni - Sintesi Finale](modern-architecture-patterns.md) | // resources/views/pages/events/index.blade.php |
| [Guida Implementazione Modulo Meetup](module-implementation-guide.md) | Questa guida descrive come implementare completamente il modulo Meetup per gestire il sistema di ordinazione pizze, integrandolo con… |
| [Integrazioni Mancanti tra Moduli](module-integrations-missing.md) | Questo documento descrive tutte le integrazioni pianificate ma non ancora implementate tra i diversi moduli del progetto Laravel Pizza. Il sistema… |
| [LaravelPizza.com - Module Roadmaps Summary](module-roadmaps-summary.md) | /var/www/_bases/base_laravelpizza/ |
| [🚨 Configurazione Multi-Tenant Completata](multi-tenant-configurazione-completata.md) | Configurare LaravelPizza secondo l'architettura multi-tenant moderna dove ogni tenant ha il suo database separato, seguendo le best practice di… |
| [Filosofia, Religione, Politica e Zen del Progetto Laravel Pizza](project-philosophy-religion-politics-zen.md) | Il progetto Laravel Pizza è una conversione e miglioramento di https://laravelpizza.com/, costruito sull'architettura Laraxot. È un ecosistema… |
| [Filosofia, Religione, Politica e Zen del Progetto Laravel Pizza](project-religion-politics-zen.md) | Il progetto Laravel Pizza è una conversione e miglioramento di https://laravelpizza.com/, costruito sull'architettura Laraxot. È un ecosistema… |
| [Provider Common Mistakes - Comprehensive Guide](provider-common-mistakes.md) | // Extending Laravel base classes directly |
| [Routing File: NO Business Logic - Critical Rule](routing-no-business-logic.md) | Il file [container0]/[slug0]/index.blade.php NON DEVE MAI contenere logica di business, query al database, o decisioni su quale componente… |
| [Violazione Architetturale: MeetupServiceProvider](service-provider-architectural-violation.md) | Il MeetupServiceProvider viola la filosofia Laraxot perché: |
| [Service Provider: Best Practices in Laraxot](service-provider-best-practices.md) | Questo documento definisce le linee guida ufficiali e le best practices per l'implementazione dei Service Provider all'interno del framework Laraxot. |
| [ServiceProvider Common Errors - Lessons Learned](serviceprovider-commons.md) | class MeetupServiceProvider extends XotBaseServiceProvider |
| [ServiceProvider Minimal Structure - Laraxot](serviceprovider-minimal-structure.md) | XotBaseServiceProvider e XotBaseEventServiceProvider gestiscono automaticamente tutto il necessario se si forniscono solo le proprietà richieste. |
| [Architettura Completa Sistema LaravelPizza.com](system-architecture-complete.md) | Questo progetto è la conversione fedele del sito originale laravelpizza.com nella nuova architettura modulare Laraxot. |
| [Tenant Config Path Philosophy - THE FURIOUS DEBATE](tenant-config-path-philosophy-debate.md) | Esistono DUE strutture directory per config tenant: |
| [Tenant Config Path - Practical Guide](tenant-config-path-practical-guide.md) | /var/www/_bases/base_laravelpizza/laravel/config/local/laravelpizza/ |
| [La Litigata: Comprensione Percorso Config Tenant](tenant-config-path-understanding-debate.md) | L'utente ha corretto: i file di configurazione del tenant non sono in /var/www/_bases/base_laravelpizza/laravel/config/laravelpizza.local/ ma in… |
| [Verifica Percorso Config Tenant - Reverse Domain Notation](tenant-config-path-verification.md) | Il sistema usa Reverse Domain Notation (standard industry usato da Java, Android, iOS): |
| [Tenant Configuration Resolution Logic](tenant-config-resolution.md) | The GetTenantNameAction resolves the tenant name through a series of logical steps designed to be robust across environments. |
| [Filament 5.x Upgrade Analysis & Implementation](upgrade-analysis.md) | The Meetup theme has been upgraded to Filament 5.1. This upgrade brings significant changes to the way assets are managed (Tailwind CSS 4… |
| [The Zen of Multi-Tenancy: Laraxot Philosophy](zen-of-multi-tenancy.md) | In the Laraxot methodology, a Tenant is not merely a database record; it is a contextual state that governs every aspect of the application's… |
