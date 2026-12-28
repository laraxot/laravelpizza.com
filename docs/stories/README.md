---
title: "Story BMAD di LaravelPizza"
type: index
document_type: index
---

# Story BMAD di LaravelPizza

**Registro ufficiale delle story** del progetto (decisione dell'issue #608). Prima stavano in `_bmad-output/implementation-artifacts/`; sono state spostate qui con `git mv` (la storia di ogni file resta). BMAD scrive qui perché `implementation_artifacts` in `_bmad/config.toml`, `_bmad/bmm/config.yaml` e `_bmad/gds/config.yaml` punta a `{project-root}/docs/stories`.

- Stato di epiche e story: [`sprint-status.yaml`](sprint-status.yaml) (`story_location: docs/stories`).
- PRD, architettura, brief e UX restano in `_bmad-output/planning-artifacts/` (artefatti di pianificazione generati da BMAD, non story).
- Le story di un singolo modulo o del tema stanno in `laravel/Modules/<Modulo>/docs/stories/` e `laravel/Themes/Meetup/docs/stories/`.
- Formato: `Story`, `Acceptance Criteria`, `Tasks / Subtasks`, `Dev Agent Record`. Nome: `<epica>-<numero>-<titolo-kebab>.md`, senza date.

| Story | Stato |
|---|---|
| [Story 1.1: Creazione e gestione Evento](1-1-creazione-e-gestione-evento.md) | review |
| [Story 7.1: Audit completo del front office (ospite e utente loggato)](7-1-audit-front-office-ospite-e-loggato.md) | review |
| [Story 7.2: Modifica del profilo dal sito e sotto-pagine CMS nelle cartelle](7-2-modifica-profilo-e-sottopagine-cms.md) | review |
| [Story 7.3: Riparazione del sync dei moduli e back office senza errori](7-3-riparazione-sync-moduli-e-back-office.md) | review |
| [Story 7.4: Server MCP per agenti AI](7-4-server-mcp-per-agenti-ai.md) | review |
| [Story 7.5: Assistente AI nel sito (AG-UI, A2UI) e WebMCP](7-5-assistente-ai-in-chat-e-webmcp.md) | review |
| [Story 7.6: Iscrizione con email e password dalla pagina evento e test di accettazione del PRD](7-6-iscrizione-con-email-e-password-e-accettazione-prd.md) | review |
| [Story 7.7: SEO tecnico per arrivare primi su Google](7-7-seo-primo-risultato-su-google.md) | review |
| [Story 7.8: Prontezza al rilascio in produzione](7-8-prontezza-al-rilascio-in-produzione.md) | review |
| [Story 7.9: Audit completo del progetto e correzioni](7-9-audit-completo-e-correzioni.md) | in-progress |
| [Story 7.10: Redesign UI/UX del front office ("Forno e pomodoro")](7-10-ui-ux-front-office.md) | review |
| [Story 7.11: Back office Filament al massimo](7-11-filament-back-office.md) | review |
| [Story 7.12: Back office di relatori, sponsor e sedi; organizzatori solo sui propri eventi](7-12-back-office-relatori-sponsor-sedi.md) | review |
| [Story 7.13: Registrazione corta, indirizzi dell'area personale e Passport senza password grant](7-13-registrazione-e-account.md) | review |
| [Story 7.14: Pagine interne dei pannelli tecnici](7-14-pannelli-tecnici-pagine-interne.md) | review |
| [Story 7.15: Suite Xot verde, test senza effetti collaterali e dipendenze sicure](7-15-qualita-test-e-dipendenze.md) | review |
| [Story 7.16: Factory dei moduli e pagine del pannello Job](7-16-factory-e-pagine-job.md) | review |
| [Story 7.17: Audit dal vivo del front office](7-17-audit-dal-vivo-front-office.md) | review |
| [Story 7.18: Audit del back office, permessi e gestione utenti](7-18-audit-back-office-sicurezza.md) | review |
| [Story 8.1: Repository pronto per la candidatura a Claude for Open Source](8-1-candidatura-claude-for-open-source.md) | review |
