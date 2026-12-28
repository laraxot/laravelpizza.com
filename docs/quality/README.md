---
title: "Qualità: test, PHPStan, CI, chaos monkey"
type: index
document_type: index
---

# Qualità: test, PHPStan, CI, chaos monkey

Strategia di test, PHPStan, copertura, GitHub Actions, playbook di recupero ed errori risolti. Gli strumenti PHPMD e PHPInsights sono standalone in `laravel/tools/` (vedi [`phpmd-standalone.md`](phpmd-standalone.md)). Niente hook git: i controlli automatici sono solo GitHub Actions.

## Sottocartelle

- [Test](testing/README.md)

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Alpine.js JSON Escaping Fix](alpinejs-json-escaping-fix.md) | When passing PHP data to Alpine.js via x-data attribute, using {{ Js::from() }} directly in the HTML attribute causes double escaping, making the… |
| [Asset Build System Fix - November 30, 2025](asset-build-system-fix.md) | The Laravel Pizza Meetups application was not rendering correctly because: |
| [Blade Syntax Fix: Unclosed Directive in main.blade.php](blade-syntax-fix-main-layout.md) | To resolve the ParseError - Internal Server Error: syntax error, unexpected end of file, expecting "elseif" or "else" or "endif" occurring in… |
| [Bug Injection Recovery Playbook](bug-injection-recovery-playbook.md) | Playbook per risolvere bug e file infetti introdotti deliberatamente. Seguire sempre l'ordine indicato. |
| [Chaos monkey checklist (meetup theme)](chaos-monkey-checklist.md) | Checklist operativa lato tema per ripristinare velocemente la UI quando il chaos monkey rompe: |
| [Chaos Monkey Debugging Skills](chaos-monkey-debug-skills.md) | This document provides debugging skills and patterns for fixing the LaravelPizza project when "chaos monkey" scenarios occur. These skills are… |
| [Chaos Monkey Event Rendering Playbook (Meetup Module)](chaos-monkey-event-rendering-playbook.md) | This playbook covers failures in events listing and event detail rendering across CMS blocks and Folio routes. |
| [Chaos Monkey Incident Playbook (Meetup Theme)](chaos-monkey-incident-playbook.md) | Ridurre i tempi di diagnosi/ripristino per rotture casuali su rendering tema, blocchi CMS e asset. |
| [Chaos Monkey Readiness (Meetup Module)](chaos-monkey-readiness.md) | Preparare il modulo Meetup a fault randomizzati su pagine eventi, URL localizzati e integrazione CMS. |
| [Chaos Monkey Simulation Results](chaos-monkey-simulation-results.md) | Total scenarios simulated: 7 |
| [Chaos Monkey Recovery Playbook (Meetup Theme)](chaos-monkey-theme-recovery-playbook.md) | Recover UI rendering and navigation behavior in the active frontoffice theme after randomized breakages. |
| [Chaos Monkey Translation Fallbacks (Lang)](chaos-monkey-translation-fallbacks.md) | Evitare degrado funzionale quando Chaos Monkey altera file traduzione, chiavi o namespace. |
| [Chaos Readiness Toolkit](chaos-readiness-toolkit.md) | Toolkit operativo per preparare il progetto a file infetti, regressioni random e bug injection. |
| [Fix: Console Errors - Event Detail Page](console-errors-fix.md) | {{-- Prima di </body> --}} |
| [Coverage Plan - Updated 2026-03-06 12:00 UTC](coverage-plan.md) | 1. ⏳ Geo Module: residui su test infra/event-sourcing in full-run esteso (subset critici stabilizzati). |
| [🎉 Laravel Pizza - Coverage & PHPStan Compliance Progress Report](coverage-progress.md) | 1. ViewCopyAction Classe - /laravel/Modules/Xot/app/Actions/File/ViewCopyAction.php |
| [Coverage Roadmap - LaravelPizza](coverage-roadmap.md) | 1. Xot - Actions, Services, Traits (base framework) |
| [Database Testing Configuration for Meetup Theme](database-testing-configuration.md) | 1. MAI forzare le connessioni con config() in CreatesApplication |
| [Dependency Intelligence - Theme Meetup](dependency-intelligence.md) | Aggiornato il 2026-03-02 da dipendenze package.json tema + runtime PHP da composer show. |
| [Errore "Target class [env] does not exist" - Analisi Completa](env-class-resolution-error.md) | L'errore "Target class [env] does not exist" si verifica quando si esegue qualsiasi comando artisan, impedendo l'esecuzione di php artisan serve e… |
| [Regole Environment Development vs Testing in Laraxot](environment-development-vs-testing-rules.md) | In Laraxot è fondamentale comprendere la differenza tra le configurazioni di ambiente di sviluppo e di test, specialmente riguardo all'uso dei… |
| [Error Analysis and Solution - Laravel Pizza Meetups Theme](error-analysis-and-solution.md) | I analyzed the HTML files and saw: |
| [error analysis: pub_theme namespace not found](error-analysis-pub-theme-namespace.md) | il component <x-page> (probabilmente in Modules/Cms) carica i content blocks dal JSON associato allo slug. |
| [Events Page Fixes - Implementation Summary](events-page-fixes-summary.md) | Blade::component('pub_theme::components.layouts.main', 'pub_theme::components.layouts.main'); |
| [Folio Configuration Troubleshooting](folio-configuration-troubleshooting.md) | When attempting to run php artisan folio:list or other Artisan commands, the following error occurs: |
| [GitHub Actions - Advanced Security & Artifact Attestations](github-actions-advanced-security.md) | 1. Architettura Tecnica Completa |
| [GitHub Actions - Artifact Attestations](github-actions-artifact-attestations.md) | 1. Cos' sono le Artifact Attestations |
| [GitHub Workflows Standard - base_laravelpizza](github-workflows-standard.md) | Tutti i moduli e temi devono avere un workflow quality.yml standardizzato con: |
| [Analisi Problema Visualizzazione Hero Section](hero-section-display-issue-analysis.md) | La hero section non viene visualizzata correttamente. Confrontando l'immagine attuale (Image #1) con quella desiderata (Image #2) e con la… |
| [IDE Helper Best Practices - LaravelPizza](ide-helper-best-practices.md) | Documentazione completa sull'utilizzo di barryvdh/laravel-ide-helper nel progetto LaravelPizza. |
| [Problema: index.html Continua a Essere Ripristinato](index-html-revert-problem.md) | 1. Modifico resources/html/index.html da tema "delivery" a tema "meetup" |
| [🚨 CRITICAL BUG FIX: Language Switcher Refresh Issue](language-switcher-bug-fix-critical.md) | Ho trovato il bug CRITICO che hai menzionato! Il language switcher fa il refresh della pagina ma non aggiorna correttamente la lingua, mostrando… |
| [LoginWidget Filament Schema JavaScript Errors - Roadmap](login-widget-filament-schema-errors-roadmap.md) | Uncaught ReferenceError: filamentSchema is not defined |
| [Error Analysis: Accessing laravelpizza.com](logo-access.md) | Attempted to fetch the logo from https://laravelpizza.com to use in the AppHeader component. However, the request returned a default "Hostinger… |
| [Errore Implementazione Logo - Analisi e Correzione](logo-implementation-error.md) | Il logo su laravelpizza.com è uno spicchio di pizza stilizzato con: |
| [Metatags Blade Syntax Error Fix](metatags-blade-error-fix.md) | To resolve the ParseError - Internal Server Error: syntax error, unexpected end of file, expecting "elseif" or "else" or "endif" occurring in… |
| [Missing Layout Section Fix Plan: view not found: pub_theme::components.sections.header.v1](missing-layout-section-fix-plan.md) | To resolve the view not found exception by identifying the missing Blade file (pub_theme::components.sections.header.v1) and creating it with… |
| [Missing View Fix Plan: view not found: pub_theme::components.blocks.hero.main](missing-view-fix-plan.md) | To resolve the view not found exception by identifying the missing Blade file (pub_theme::components.blocks.hero.main) and creating it with… |
| [Package Dependency Chaos Map (Meetup Theme)](package-dependency-chaos-map.md) | 1. View namespace non risolto (pub_theme::). |
| [Pest PHP Coverage & GitHub Actions Badge](pest-coverage-badge.md) | Implementazione completa del badge di coverage per Pest PHP con GitHub Actions. |
| [PHPMD — Installazione Standalone](phpmd-standalone.md) | PHPMD (PHP Mess Detector) può avere dipendenze che confliggono con il core di Laravel o altri pacchetti. L'uso della versione .phar garantisce un… |
| [PHPStan Level 10 - Roadmap Completa per tutti i Moduli](phpstan-completo.md) | 1. Rimozione commenti PHPDoc invalidi |
| [PHPStan Errors Summary - Level 10](phpstan-errors-summary.md) | This document summarizes the current state of PHPStan errors across all modules as of 2026-02-16. |
| [PHPStan Level 10 - Completamento Totale ✅](phpstan-level-10-complete.md) | / @var Type $variable / |
| [PHPStan Fix - MeetupServiceProvider - [DATE]](phpstan-meetup-service-provider.md) | Modules/Meetup/app/Providers/MeetupServiceProvider.php |
| [PHPStan Level 10 - Scripts Utility Roadmap](phpstan-scripts-roadmap.md) | PHPStan Level 10 ha identificato 32 errori in 2 script di utilità del modulo Cms: |
| [PHPStan Syntax Errors Resolution - Theme Meetup](phpstan-syntax-errors-resolution.md) | Durante l'analisi PHPStan Level 10 sui moduli, sono stati risolti errori di sintassi bloccanti che impedivano l'analisi completa. |
| [🎉 PHPStan Level 10 - Zero Errors Achievement](phpstan-zero-errors-achievement.md) | Il progetto Laravel Pizza Meetups ha raggiunto un traguardo eccezionale nella qualità del codice: |
| [Analisi Errore Namespace Componente pub_theme](pub-theme-component-namespace-error-analysis.md) | Il componente <x-pub_theme::components.layouts.main> viene usato in index.blade.php, ma Laravel non riesce a risolverlo. |
| [Pub Theme Namespace Resolution](pub-theme-namespace-fix.md) | The pub_theme namespace was not resolving correctly, causing InvalidArgumentException when trying to load components like… |
| [Errore Design Pagina Register - Analisi e Correzione](register-page-design-error.md) | 1. Mancanza di analisi diretta: Non ho analizzato laravelpizza.com/register prima di implementare |
| [RegisterWidget Fix - 13 Febbraio 2026](register-widget-fix.md) | La pagina di registrazione /it/auth/register non funzionava correttamente: |
| [Security and Error Handling Implementation](security-error-handling-implementation.md) |  |
| [Server Startup Fix Plan: "Target class [env] does not exist" Error](server-startup-fix-plan.md) | To successfully start the Laravel development server using php artisan serve and resolve the critical "Target class [env] does not exist" error… |
| [🚨 CRITICAL: SVG HARDCODED IN HEADER COMPONENT](svg-hardcoded-header-critical-issue.md) | Ho identificato il problema che hai segnato! Il file header/v1.blade.php contiene MOLTI SVG hardcoded violando tutte le regole del progetto: |
| [Sicurezza della filiera](supply-chain-security.md) | Permessi e action dei workflow, CodeQL, vulnerabilità delle dipendenze, punti Scorecard aperti. |
| [Tailwind Error: Cannot apply unknown utility class px-6](tailwind-error-unknown-utility-px6.md) | In console Vite, durante npm run dev: |
| [Tailwind CSS v4 - Errore Primary Colors](tailwind-v4-primary-colors-error.md) | [plugin:@tailwindcss/vite:generate:serve] Cannot apply unknown utility class focus:ring-primary-500 |
| [Test Corrections Complete - 2026-01-09](test-corrections-complete.md) | Questo documento riassume TUTTE le correzioni applicate ai test del progetto LaravelPizza, seguendo rigorosamente le indicazioni dell'utente:… |
| [Test Fixes Summary - 2026-01-09](test-fixes-summary.md) | This document summarizes the test fixes applied to resolve the 1343 failing tests identified in the initial analysis. |
| [Test Infrastructure Fix - 2026-01-09](test-infrastructure-fix.md) | DB_DATABASE=laravelpizza_data_test |
| [TestCase Migration Rule - VERSIONE CORRETTA](testcase-migrate-rule.md) | I TestCase del progetto Laraxot NON devono contenere logica di migrazione nel codice. Le migrazioni vengono eseguite MANUALMENTE una volta prima… |
| [TestCase Migration Fix Plan](testcase-migration-fix-plan.md) | This document outlines the necessary changes to TestCase.php files across the project to align with the correct test migration strategy, as per… |
| [TestCase Philosophy Analysis - Job Module](testcase-philosophy-analysis.md) | Il TestCase.php del modulo Job è COMPLETAMENTE SBAGLIATO e viola tutte le regole del progetto. |
| [TestCase setUp() Database Configuration Rule](testcase-setup-database-configuration-rule.md) | The CreatesApplication trait automatically configures ALL module database connections. DO NOT duplicate this logic in your TestCase's setUp() method. |
| [Laraxot Testing Religion: La Via della Super Mucca 🐄✨](testing-guidelines.md) | In Laraxot, il testing non è un accessorio, è il Cuore della Robustezza. Seguiamo lo Zen: codice semplice, test potenti, verità assoluta. Se il… |
| [Fix: IndividualFolioRoutesTest - Path Corrections](testing-individual-folio-routes-fix.md) | $homepageJsonPath = config_path('local/<nome progetto>/database/content/pages/home.json'); |
| [Job Module Testing Refactor - The Journey to Zen](testing-philosophy-refactor.md) | The original Modules/Job/tests/TestCase.php was a masterclass in what NOT to do: |
| [Laraxot Testing Philosophy: The Unified Approach](testing-philosophy-unified.md) | Our testing infrastructure had a FUNDAMENTAL CONTRADICTION: |
| [Laravel Pizza Testing Strategy & Quality Assurance](testing-quality-assurance.md) | The Laravel Pizza project follows a comprehensive testing strategy based on the testing pyramid approach with emphasis on quality, reliability,… |
| [Testing Refactor Summary - 2026-01-09](testing-refactor.md) | 1. .env.testing was configured with MySQL for all connections |
| [Testing ServiceProvider Fix - Lang Module](testing-serviceprovider-fix.md) | The LangServiceProviderTest.php file attempts to test the ServiceProvider in isolation without a full Laravel Application, causing failures like: |
| [Testing ServiceProvider Fix - Lang Module](testing-serviceprovider.md) | The LangServiceProviderTest.php file attempts to test the ServiceProvider in isolation without a full Laravel Application, causing failures like: |
| [Laravel Pest Testing Strategy](testing-strategy.md) | This document outlines the testing methodology for the Laravel modular project. |
| [Fix: Notify TestCase - Database Connection Configuration](testing-testcase-database-connection-fix.md) | protected function setUp(): void |
| [Fix: Notify TestCase - Database Connection Configuration](testing-testcase-database-connection.md) | protected function setUp(): void |
| [Fix view:cache - Errore pub_theme::ui.logo](view-cache-fix-pub-theme-namespace.md) | Esecuzione di php artisan view:cache falliva con errore: |
| [Metatags Component Usage: Standardizing HTML <head> Content](vite-theme-asset-loading-fix.md) | To centralize and standardize the management of HTML <head> content across the application by consistently utilizing the <x-metatags> Blade… |
