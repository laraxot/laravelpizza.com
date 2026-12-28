---
title: "STORY — Ricerca per gli agenti AI (/.well-known/search) su sottana.com"
type: story
status: done
date: 2026-12-14
owner: Seo
issue: 63
related:
  - ../adr/0004-search-for-agents-endpoint.md
  - ../contracts/search-site-for-agents-action.md
---

# Ricerca per gli agenti AI (/.well-known/search)

## Context and Problem Statement

Marco chiede di applicare https://developers.cloudflare.com/ai-search/how-to/search-for-agents/ a sottana.com per farsi
trovare meglio. Il sito non è dietro Cloudflare (DNS Hetzner): il servizio non si può attivare senza spostare il DNS.

## Decision Drivers

- Visibilità negli assistenti AI che citano le fonti; nessun contenuto nuovo da mantenere; nessuna dipendenza esterna.

## Considered Options

- Spostare il DNS su Cloudflare e attivare il servizio ([ATTESA-UMANO]: account e DNS del titolare).
- Servire la stessa convenzione da Laravel (scelta).

## Decision Outcome

Endpoint `GET|QUERY /.well-known/search` in Seo e meta `agent:*` nel head di Cms. ADR [0004](../adr/0004-search-for-agents-endpoint.md).

### Consequences

- Nessun effetto diretto su Google; utile agli agenti AI. Qualità = qualità delle pagine.

### Confirmation

- [x] `Modules/Seo/tests/Feature/Agents/SearchSiteForAgentsTest.php` 6 verdi; PHPStan 0 sui file toccati.
- [x] Dal vivo: GET, QUERY testo/JSON, 400 a query vuota, meta presenti in tutte le pagine.
