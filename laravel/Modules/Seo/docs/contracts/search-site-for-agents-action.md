---
title: "Contratto — SearchSiteForAgentsAction"
type: contract
action: "Modules\\Seo\\Actions\\Agents\\SearchSiteForAgentsAction"
module: Seo
status: active
tags: [contract, action, agenti-ai, route, well-known]
created: 2026-12-14
updated: 2026-12-14
related:
  - ../adr/0004-search-for-agents-endpoint.md
  - ../../app/Actions/Agents/SearchSiteForAgentsAction.php
  - ../../routes/web.php
  - ../../tests/Feature/Agents/SearchSiteForAgentsTest.php
---

# SearchSiteForAgentsAction

Ricerca del sito per gli agenti AI: `GET /.well-known/search?q=…` o `QUERY /.well-known/search` (corpo testo o JSON
`{"q": "…"}`). Rotta `seo.agents.search`, alla radice, senza middleware `web`. Convenzione «Search for Agents» di Cloudflare.

Test: `cd laravel && vendor/bin/pest Modules/Seo/tests/Feature/Agents/SearchSiteForAgentsTest.php`.

## Input

- `q` (query string) oppure il corpo della richiesta `QUERY`; massimo 300 caratteri.
- Le URL di `BuildSitemapAction::execute()` e le pagine CMS (`title`, `content_blocks` per lingua).

## Output

- 200 `text/markdown; charset=UTF-8`, `X-Robots-Tag: noindex`, `Cache-Control: public, max-age=3600`: `# Search results for: "q"`,
  poi fino a 10 risultati `## Titolo (score: 1.000)` / `Source: URL` / passaggio, separati da `---`; `No results.` se nessuno.
- 400 Markdown che spiega come chiedere, se la query è vuota.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SEO-AGENTS-INV-1 | Markdown con fonte e punteggio, il primo a 1.000, senza cookie di sessione. | `SEO-AGENTS-INV-1` |
| SEO-AGENTS-INV-2 | Ogni `Source` è una `<loc>` della sitemap: niente pagine `noindex`, alias o lingue non scritte. | `SEO-AGENTS-INV-2` |
| SEO-AGENTS-INV-3 | `QUERY` con corpo testo o JSON dà lo stesso risultato. | `SEO-AGENTS-INV-3` |
| SEO-AGENTS-INV-4 | Query vuota → 400 con istruzioni; nessuna corrispondenza → `No results.` | `SEO-AGENTS-INV-4` |
| SEO-AGENTS-INV-5 | Nessun HTML né espressione Blade nei passaggi. | `SEO-AGENTS-INV-5` |
| SEO-AGENTS-INV-6 | Ogni pagina HTML ha i quattro meta `agent:*` (Cms `Head`). | `SEO-AGENTS-INV-6` |

## Effetti collaterali

Nessuno: sola lettura, nessuna sessione né cookie.

## Errori

Corpo JSON non valido → trattato come query vuota (400).
