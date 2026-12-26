---
title: "Architettura (storico del modulo)"
type: index
document_type: index
---

# Architettura (storico del modulo)

Pagine ripristinate dal digest: regole architetturali, contratti, migrazioni, relazioni, provider.

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Attendee Registration Domain Rules](attendee-registration-domain-rules.md) | Define deterministic business rules for registering a user to a meetup event. |
| [Architectural Rule: Always Use belongsToManyX() Instead of belongsToMany()](belongs-to-many-x-rule.md) | The Laraxot framework provides a belongsToManyX() method via the RelationX trait (used by XotBaseModel). This method must always be used in place… |
| [belongsToManyX Governance](belongstomanyx-governance.md) | Nel modulo Meetup, e piu' in generale nel progetto, le relazioni many-to-many devono usare belongsToManyX(). |
| [Meetup belongsToManyX Relationship Rule](belongstomanyx-relationship-rule.md) | Nel modulo Meetup le relazioni many-to-many devono usare belongsToManyX(). |
| [Creating Filament Pages in Modules](creating-filament-pages.md) | This document outlines the correct base classes to use when creating new Filament pages within a module in this project. Adhering to these… |
| [Creator ProfileContract Governance](creator-profile-contract-governance.md) | Nel modulo Meetup, le annotazioni PHPDoc di audit (creator, updater, deleter) devono usare: |
| [Regole Critiche Consolidate - Modulo Meetup](critical-rules-consolidated.md) | cd /var/www/_bases/base_laravelpizza/laravel/Themes/Meetup |
| [Filament 5 Ecosystem Benchmark (Meetup) - 2026-03-02](filament-5-ecosystem-benchmark.md) | Il modulo Meetup dipende direttamente da Filament 5, Livewire 4, Folio/Volt e routing localizzato: il confronto con altri base Fila5 riduce… |
| [⚠️ REGOLA CRITICA: Filament Widgets, NON Livewire Diretto](filament-widgets-not-livewire-critical-rule.md) | Questa è una regola ASSOLUTA e CRITICA che deve essere sempre rispettata. |
| [Meetup Lifecycle + GDPR + Profile Gap Analysis](meetup-lifecycle-gdpr-profile-gap-analysis.md) | Coprire end-to-end il flusso utente: |
| [Meetup Migration Rule: No Outer tableExists() Guard](migration-tablecreate-no-outer-guard.md) | When a migration extends Modules\Xot\Database\Migrations\XotBaseMigration, do not wrap tableCreate() with an additional outer guard like: |
