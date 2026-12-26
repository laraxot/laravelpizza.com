---
title: "Memorie degli agenti"
type: index
document_type: index
---

# Memorie degli agenti

Note di memoria scritte dagli agenti durante il lavoro (regole scoperte, decisioni, cause radice). Storiche: verificare sempre contro il codice.

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [🚨 CRITICAL MEMORY - belongsToManyX Pattern](belongstomanyx-critical.md) | 1. Auto-Pivot Management: Gestisce automaticamente tabella pivot |
| [belongsToManyX Governance Memory](belongstomanyx-governance-memory.md) | In LaravelPizza non si usa belongsToMany() come default applicativo. |
| [Memory: belongsToManyX Mandatory](belongstomanyx-mandatory-memory.md) | Nel progetto LaravelPizza le relazioni many-to-many devono usare belongsToManyX(...). |
| [BelongsToManyX Relationship Memory](belongstomanyx-relationship-memory.md) |  |
| [CMS Theme Chaos Monkey Memory](cms-theme-chaos-monkey-memory.md) | 1. Check config('xra.pub_theme') value |
| [CMS Theme Runtime Memory](cms-theme-runtime-memory.md) | The entire theme system is configuration-driven through xra.php: |
| [Coverage 100% Full-Project Memory](coverage-100-full-project-memory.md) | 1. Nessun skip nuovo nei test .php attivi. |
| [2026-03-05 Coverage DB Schema Bootstrap](coverage-db-schema-bootstrap.md) | Durante l'estensione della copertura test, diversi test Unit di Modules/Meetup e Modules/User falliscono in ambienti dove le tabelle… |
| [CRITICAL ANALYSIS - Database Configuration Issue](database-config-critical.md) | Hai violato la regola FONDAMENTALE del progetto: NESSUNA connessione per-modulo nel database config! |
| [existing-modules-only-memory.md](existing-modules-only-memory.md) | 1. Cercare nei moduli esistenti (Modules//) |
| [🔧 MEMORIES AGGIORNATE](fundamental-rules-updated.md) | ✅ docs/schema-org-implementation-summary.md |
| [Memory: GitHub-Based Agent Coordination](github-agent-coordination.md) | Multiple AI agents work in parallel on the same LaravelPizza codebase. Previous coordination via coverage-plan.md alone was insufficient because: |
| [GitHub Coordination Fallback Log](github-coordination-fallback-log.md) |  |
| [Memory: mcamara/laravel-localization Deep Study](laravel-localization-deep-study-memory.md) |  |
| [Livewire Volt Filament 5 Memory](livewire-volt-filament5-memory.md) | Il progetto usa uno stack stratificato: |
| [Meetup attendee registration domain memory](meetup-attendee-registration-domain-memory.md) | Registration to meetup events is now treated as a guarded domain operation with three invariants: |
| [Analisi Completa Sistema Meetup/Pizza - 08-03-2026](meetup-complete-flow-analysis.md) | 1. ProposeEventAction |
| [Meetup Foundation Event Relations](meetup-foundation-event-relations.md) | Contesto: esecuzione piano .planning/phases/01-foundation/01-01-PLAN.md. |
| [Meetup Foundation Migrations Reconciliation Memory](meetup-foundation-migrations-reconciliation-memory.md) |  |
| [Meetup GDPR Profile E2E Memory](meetup-gdpr-profile-e2e-memory.md) | Il progetto richiede un journey completo stile social/community: |
| [Meetup Schema.org Rich Snippets Memory](meetup-schema-org-rich-snippets-memory.md) | Il modulo Meetup contiene gia' un primo toSchemaOrg() su Event, ma il progetto non ha ancora una convenzione uniforme per gli altri modelli pubblici. |
| [Memory: migrate --env=testing Root Cause Chain (2026-03-06)](migrate-testing-root-cause-chain-memory.md) | cd laravel && php artisan migrate --env=testing -vvv |
| [Multi-Agent AI Collaboration - Memory](multi-agent-collaboration-memory.md) | Questo progetto utilizza multipli agenti AI in parallelo (Cascade, Cursor, Claude, etc.). |
| [Multi-Agent Coordination Memory](multi-agent-coordination.md) | ❌ NON lavorare in isolamento |
| [no-new-modules-use-existing-memory.md](no-new-modules-use-existing-memory.md) | 1. Cercare nei moduli esistenti (Modules//) |
| [Passport Oauth Wrapper Memory](passport-oauth-wrapper-memory.md) | Nel progetto LaravelPizza i model Passport Eloquent del vendor hanno un wrapper locale nel modulo User con prefisso Oauth. |
| [Memory: PHPStan Modules Wave 2026-03-10](phpstan-modules-wave-memory.md) |  |
| [Profile Contract DocBlock Memory](profile-contract-docblock-memory.md) |  |
| [Ralph Loop - Guida per LaravelPizza](ralph-loop-memory.md) | Ralph Loop e' una tecnica di sviluppo AI che fa lavorare l'agente in loop fino al completamento. Nome derivato da Ralph Wiggum Simpsons (" deiI'm… |
| [Root Directory Cleanliness Memory](root-directory-cleanliness-memory.md) | 12 file di vario tipo (report, script, discussion drafts, PRD) erano stati creati |
| [SVG: NO HARDCODED IN BLADE - REGOLA CRITICA ANALIZZATA](svg-no-hardcoded-blade-critical.md) | Il logo che ho creato precedentemente era SBAGLIATO! Era hardcoded direttamente nel Blade invece di usare il sistema SVG corretto. |
| [100% Pest Coverage: Learnings & Patterns](test-coverage-learnings.md) | // Test attach with pivot data |
| [Memory: TestCase Transactions Centralization (2026-03-06)](testcase-transactions-centralization-memory.md) | Durante il riallineamento dei test del modulo Activity è emersa duplicazione tra i TestCase modulo e Modules/Xot/tests/XotBaseTestCase: |
| [Theme Registration and Namespace Standardization](theme-registration-namespace.md) | In this project, frontend themes (located in Themes/) are NOT registered using their lowercase directory names as namespaces. Instead, they are… |
| [Theme Resolution Critical Memory](theme-resolution-critical.md) | Il tema pubblico non è hardcodat: si ricava dalla configurazione tenant. |
| [Viral Growth 2026 Memory](viral-growth-2026-memory.md) | La crescita virale di LaravelPizza verra' guidata da 4 loop: |
