---
title: "Regole e skill degli agenti (storiche)"
type: index
document_type: index
---

# Regole e skill degli agenti (storiche)

Regole e skill scritte dagli agenti in passato. Le regole vigenti sono in `CLAUDE.md`; qui restano come contesto del perché di alcune scelte.

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Skill Operativa: belongsToManyX](belongstomanyx-relationship-skill.md) | Usare questa skill quando il task tocca: |
| [Regole Critiche - CMS Theme Chaos Monkey](cms-theme-chaos-monkey-rules.md) | Regole operative per debug e recovery del frontoffice quando il caos introduce regressioni su template, tema e blocchi CMS. |
| [CMS Theme Chaos Monkey Skills](cms-theme-chaos-monkey-skills.md) | 1. Configuration (xra.php, config files) |
| [Composer Packages Study Rules](composer-packages-study-rules.md) | 1. Eseguire composer show prima di ogni sessione chaos monkey. |
| [Creator Profile Contract Rule](creator-profile-contract-rule.md) | Per i model PHPDoc del progetto, le proprieta' di audit (creator, updater, deleter) devono usare il contratto: |
| [Skill: Creator ProfileContract Typing](creator-profile-contract-skill.md) | Quando compaiono annotazioni model con creator tipizzato su un modello concreto (es. Modules\\Meetup\\Models\\Profile). |
| [Memory Rule: belongsToManyX Mandatory](critical-relationships-memory.md) | use Illuminate\Database\Eloquent\Relations\BelongsToMany; |
| [Critical Rules and Patterns - Laravel Pizza Meetups](critical-rules-and-patterns.md) | Riferimento Filament 5 e uso nel tema: filament-5-theme-reference. |
| [Regole Critiche Consolidate - Tema Meetup](critical-rules-consolidated.md) | 'register_pub_theme' => true, |
| [Database Configuration - Critical Rules](database-configuration-critical-rules.md) | ⚠️ Vedi anche TestCase Setup Rules |
| [existing-modules-first-skill.md](existing-modules-first-skill.md) | 1. Cercare nei moduli esistenti (Modules//) |
| [existing-modules-only-rule.md](existing-modules-only-rule.md) | 1. Cercare nei moduli esistenti (Modules//) |
| [issue belongstomanyx rule](issue-belongstomanyx-rule.md) | Project rule update: in LaravelPizza application models, many-to-many relations must use belongsToManyX(...) (not belongsToMany(...)). |
| [Laravel Folio Governance Rule](laravel-folio-governance-rule.md) | Nel progetto le pagine frontoffice file-based devono seguire il runtime reale di laravel/folio, non pattern generici inventati. |
| [Regole di Governance per Laravel Localization](laravel-localization-governance-rule.md) | Queste regole governano l'uso del pacchetto mcamara/laravel-localization nel progetto LaravelPizza. Il pacchetto fornisce funzionalità di… |
| [laravel-localization-operational-skill.md](laravel-localization-operational-skill.md) | Applicare correttamente mcamara/laravel-localization in LaravelPizza senza regressioni su routing, redirect e form. |
| [Laravel Relationships Critical Rule](laravel-relationships-critical.md) | Nel progetto Laraxot/LaravelPizza le relazioni many-to-many applicative devono usare belongsToManyX(), non belongsToMany(). |
| [Regole Fondamentali Relazioni LaravelPizza](laravel-relationships-fundamental.md) | Per relazioni many-to-many nel progetto LaravelPizza: |
| [Livewire Volt Filament 5 Rule](livewire-volt-filament5-rule.md) | Nel progetto Volt, Livewire 4 e Filament 5 vanno usati secondo il loro ruolo reale, senza mescolare pattern incompatibili. |
| [Meetup Foundation Migrations Reconciliation Rule](meetup-foundation-migrations-reconciliation-rule.md) | Applies to laravel/Modules/Meetup/database/migrations when working on foundation schema for events, entities, and registration pivots. |
| [Skill: Meetup Foundation Migrations Reconciliation](meetup-foundation-migrations-reconciliation.md) | 1. Read plan + module docs + migration directory inventory. |
| [Meetup GDPR Profile Pest E2E Skill](meetup-gdpr-profile-pest-e2e-skill.md) | Usare questa skill quando si lavora su journey utente completo meetup + gdpr + profilo. |
| [Meetup Lifecycle + GDPR Integration Rule](meetup-lifecycle-gdpr-integration-rule.md) | Le funzionalita' di proposta/approvazione meetup, RSVP, commenti, GDPR e profilo utente devono essere implementate come flusso integrato su moduli… |
| [Meetup Schema.org Audit Skill](meetup-schema-org-audit-skill.md) | Usare questa skill quando una richiesta riguarda: |
| [Meetup Schema.org Completeness Rule](meetup-schema-org-completeness-rule.md) | Il progetto non deve interpretare schema.org come "ogni modello deve avere tutte le proprieta' possibili del tipo". |
| [Multi-Agent AI Collaboration Rule](multi-agent-collaboration-rule.md) | Questo progetto utilizza multipli agenti AI che lavorano in parallelo sullo stesso codebase. |
| [Multi-Agent AI Collaboration - Skill Operativa](multi-agent-collaboration-skill.md) | Sempre. Questa skill e' attiva permanentemente per ogni agente AI che lavora su questo progetto. |
| [No Hardcoded Theme Strings Rule](no-hardcoded-theme-strings-rule.md) | Nei temi di LaravelPizza non si hardcodano stringhe UI. |
| [no-new-modules-use-existing-rule.md](no-new-modules-use-existing-rule.md) | 1. Cercare nei moduli esistenti (Modules//) |
| [No /tmp Usage Rule](no-tmp-usage-rule.md) | Nel progetto LaravelPizza non usare la cartella /tmp per file di appoggio, note, body per comandi, report o output intermedi. |
| [Profile Contract DocBlock Rule](profile-contract-docblock-rule.md) | Quando un model espone relazioni trasversali come creator, updater o deleter, il PHPDoc deve usare il contratto: |
| [Root Directory Cleanliness - Regola Critica](root-directory-cleanliness.md) | File di vario tipo (report, script, discussion drafts, PRD) sono stati creati direttamente |
| [🎓 Regole Fondamentali per SVG Icone in LaravelPizza](svg-icons-no-hardcoded-blade.md) | // ❌ SBAGLIATO - SVG hardcoded nella Blade |
| [theme-i18n-no-hardcoded-strings-skill.md](theme-i18n-no-hardcoded-strings-skill.md) | Impedire regressioni i18n nei temi eliminando stringhe UI hardcoded. |
| [🚨 PROBLEMA CRITICO: Traduzioni Hardcoded nelle Blade](translation-critical-rules.md) | Ho analizzato l'utilizzo delle funzioni trans() nel modulo Meetup e trovato GRAVISSIMI ERRORI che violano le regole fondamentali di LaravelPizza: |
