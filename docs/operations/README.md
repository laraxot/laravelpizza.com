---
title: "Operatività, build e strumenti"
type: index
document_type: index
---

# Operatività, build e strumenti

Avvio del progetto, build degli asset (Vite, symlink del tema), configurazione MCP, Composer, git slimming. Il runbook di produzione è in [`../deploy/runbook.md`](../deploy/runbook.md).

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [🚀 Filament 5.x Installation Guide](01-filament-5-installation-guide.md) | This guide details the installation and configuration of Filament 5.x in the Meetup theme. |
| [Analisi Comando php artisan serve](artisan-serve-analysis.md) | Eseguire php artisan serve dalla cartella laravel e risolvere eventuali problemi che si presentano. |
| [Soluzione Problema php artisan serve](artisan-serve-solution.md) | Il comando php artisan serve ora funziona correttamente. Il server è attivo su http://127.0.0.1:8000 e risponde correttamente. |
| [Build e Copy Workflow - Tema Meetup](build-and-copy-workflow.md) | Il workflow di build e copy per il tema Meetup consiste in due passaggi: |
| [Build & Copy Workflow - Reminder Critico](build-copy-workflow-reminder.md) | cd /var/www/_bases/base_laravelpizza/laravel/Themes/Meetup |
| [Build Output Path Correction](build-output-path-correction.md) | User corrected my understanding about the copy command in package.json: |
| [Composer and Module Dependency Management in Laraxot](composer-module-dependency-management.md) | This document outlines the best practices and mandatory rules for managing Composer dependencies within the modular Laraxot framework. |
| [Composer Packages - Full Inventory Intelligence](composer-packages-full-inventory.md) | Fonte: composer show eseguito il 2026-03-02. |
| [Riferimento Pacchetti Composer - LaravelPizza](composer-packages-reference.md) | Mappatura completa dei pacchetti Composer per modulo. Il progetto usa wikimedia/composer-merge-plugin per unire laravel/composer.json con… |
| [Laravel Pizza Configuration & Environment Setup](configuration-environment.md) | The main environment configuration file contains essential settings for the application: |
| [Cursor MCP Configuration Guide](cursor-mcp-configuration.md) | Model Context Protocol (MCP) connects Cursor to external systems and data. Instead of explaining your project structure repeatedly, you can… |
| [Filament 5.x Installation & Configuration Guide](filament-5x-installation-comprehensive-guide.md) | Ho analizzato a fondo la documentazione Filament 5.x e creato una guida completa per implementare Filament nel progetto Laravel Pizza Meetups… |
| [Frontend Asset Management in Themes](frontend-asset-management.md) | To clearly document the process and rationale behind executing Node.js-related commands (npm install, npm run build) within specific theme… |
| [🚀 Guida Rapida - Getting Started](getting-started.md) | git clone git@github.com:laraxot/laravelpizza.com.git base_laravelpizza |
| [Git slim report — repo di gitmodules.ini](git-slim-report.md) | Obiettivo: ogni .git dei path in gitmodules.ini sotto 10.000 oggetti |
| [🍕 LaravelPizza - Versione HTML Statica con Tailwind + Vite](html-static-version.md) | È stata completata con successo la creazione della versione HTML statica di LaravelPizza.com utilizzando Tailwind CSS 4 e Vite come build tool. |
| [Asana MCP Server Configuration](mcp-asana-configuration.md) | Asana MCP Server provides Model Context Protocol integration for Asana Work Graph, enabling AI assistants to: |
| [Xot Module - Asana MCP Integration Guide](mcp-asana-integration.md) | L'integrazione di Asana MCP nel modulo Xot permette di: |
| [Asana MCP Server - Complete Setup Guide](mcp-asana-setup.md) | 1. What is MCP? |
| [ClickUp MCP Server Configuration](mcp-clickup-configuration.md) | ClickUp MCP Server provides Model Context Protocol integration for ClickUp Workspace, enabling AI assistants to: |
| [MCP Complete Setup Guide - LaravelPizza Project](mcp-complete-setup-guide.md) | 2. MCP Servers Configured |
| [MCP Server Configuration - Xot Module (Updated)](mcp-configuration-updated.md) | The Xot module's MCP configuration enables AI assistants to interact with: |
| [MCP Configuration for LaravelPizza](mcp-configuration.md) | This document describes the MCP (Model Context Protocol) configuration setup for the LaravelPizza project, enabling autonomous AI agent… |
| [Redmine MCP Server Configuration](mcp-redmine-configuration.md) | Redmine is a flexible project management web application built on Ruby on Rails. It's open source (GPL v2) and supports multiple projects, issue… |
| [MCP Servers - Complete Configuration Guide](mcp-servers-complete-guide.md) | 2. Currently Configured Servers |
| [Regola Generale: Esecuzione Comandi NPM in Temi e Moduli](npm-commands-execution-rule.md) | Ogni tema/modulo ha il suo vite.config.js che usa resolve(__dirname, ...) per risolvere i path: |
| [PWA (Progressive Web App) Implementation](pwa-implementation.md) | The service worker implements a smart caching strategy: |
| [Static HTML Deployment Workflow](static-html-deployment-workflow.md) | The Meetup theme supports dual deployment: |
| [Task: Responsive e Performance - Tema Meetup](task-responsive-performance.md) |  |
| [Theme Asset Build System](theme-asset-build-system.md) | The Meetup theme has a dual asset build system to support both static HTML prototyping and Laravel integration. |
| [Theme Asset Synchronization Plan](theme-asset-synchronization-plan.md) | To resolve the incorrect display of the Meetup theme by synchronizing its compiled CSS (Themes/Meetup/resources/css/app.css) and JavaScript… |
| [Theme Build System - Vite Configuration](theme-build-system.md) | @vite(['resources/css/app.css', 'resources/js/app.js'], 'themes/Meetup') |
| [Configurazione MCP per UI/UX e Tailwind CSS](ui-ux-mcp-configuration.md) | Questo documento descrive la configurazione dei server MCP specifici per migliorare lo sviluppo UI/UX e l'utilizzo di Tailwind CSS nel progetto… |
| [Vite Asset Loading - Best Practices per Temi](vite-asset-loading-best-practices.md) | Quando si lavora con temi personalizzati in Laravel, è fondamentale utilizzare correttamente la direttiva @vite per caricare gli asset CSS e… |
| [Vite Build Output Directory - Tema Meetup](vite-build-output-directory.md) | Il tema Meetup usa laravel-vite-plugin che compila gli asset nella directory ./public/ del tema, NON in resources/html/dist/. |
| [Vite Asset Loading per Temi - Guida Completa](vite-theme-asset-loading.md) | Quando si usa @vite() in un layout Blade di un tema, è necessario specificare il build name come secondo parametro per indicare a Vite dove… |
