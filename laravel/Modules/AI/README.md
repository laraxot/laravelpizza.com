---
title: "AI"
type: module-readme
status: active
created: 2026-12-05
updated: 2026-12-05
tags: [ai, llm, mcp, actions, agents]
---

# AI

**Integrazioni LLM, MCP e automazioni assistite per Laravel**

[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

<img src="https://raw.githubusercontent.com/laraxot/module_ai_fila5/dev/docs/manuals/assets/ai-dashboard.webp" alt="Dashboard del modulo AI" width="880">

Modulo Laravel per funzionalità di intelligenza artificiale: **thread e messaggi di chat**, **base di conoscenza**, **proposte di azione con log degli strumenti** e integrazione MCP con modelli di linguaggio.

È un package standalone: l'applicazione ospite decide branding, ruoli, permessi, provider LLM e configurazione. Il modulo dichiara le proprie dipendenze in `module.json` (`Xot`, `UI`).

## Cosa fa

- **Chat AI multi-utente** con thread, messaggi e gestione del contesto
- **Server MCP** (Model Context Protocol) per esporre strumenti e connettori all'applicazione
- **Base di conoscenza** per il retrieval dei contenuti
- **Proposte di azione** con log degli strumenti invocati
- **Fine-tuning e completions** documentati in `docs/manuals/`
- Logica di dominio nelle Action (`app/Actions/`); interfaccia Filament sulle basi `XotBase`

## Documentazione

| Risorsa | Link |
|---|---|
| Mappa tecnica | [docs/index.md](docs/index.md) |
| Panoramica del modulo | [docs/README.md](docs/README.md) |
| Governance MCP | [docs/wiki/concepts/ai-mcp-governance.md](docs/wiki/concepts/ai-mcp-governance.md) |
| Manuale utente | [docs/manuals/manuale-utente.md](docs/manuals/manuale-utente.md) |
| Decisioni architetturali (ADR) | [docs/adr/](docs/adr/) |
| Contratti | [docs/contracts/](docs/contracts/) |
| Changelog | [CHANGELOG.md](CHANGELOG.md) |
| Leggi del repository | [.github/README.md](.github/README.md) |

## Sviluppo

- Branch di lavoro: `dev` (mai creare branch aggiuntivi)
- Stack: PHP ^8.3, Laravel 13, `openai-php/laravel`, `neuron-core/neuron-ai`, `laravel/mcp`
- PHPStan con la configurazione dell'applicazione ospite; i test girano nel contesto Laravel host
- Documentazione in `docs/`: massimo 100 file `.md`, nomi in kebab-case senza date nel filename

## Contribuire

1. Apri una issue su [GitHub](https://github.com/laraxot/module_ai_fila5/issues) per proporre modifiche
2. Commit con [Conventional Commits](https://www.conventionalcommits.org/) citando l'issue: `docs(readme): ... (#N)`
3. I test vengono eseguiti nell'applicazione Laravel ospite
4. Le decisioni architetturali vanno registrate in `docs/adr/`; i contratti in `docs/contracts/`

---

**Modulo** `ai` · **Laraxot ecosystem** · MIT
