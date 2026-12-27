---
title: "ADR — Ricerca per gli agenti AI su /.well-known/search, servita da Laravel"
type: decision
status: accepted
decision-makers: [team Laraxot]
module: Seo
tags: [adr, seo, agenti-ai, well-known, query, cloudflare, motori-ai]
created: 2026-12-14
updated: 2026-12-14
supersedes: "0002, punto 5 (solo per la ricerca per agenti; llms.txt resta escluso)"
related:
  - ./0002-search-engine-presence.md
  - ../contracts/search-site-for-agents-action.md
  - ../../app/Actions/Agents/SearchSiteForAgentsAction.php
  - ../../tests/Feature/Agents/SearchSiteForAgentsTest.php
  - ../stories/0009-search-for-agents.story.md
---

# ADR: ricerca per gli agenti AI su `/.well-known/search`, servita da Laravel

## Contesto

L'ADR [0002](0002-search-engine-presence.md) escludeva i file «per l'AI» (`llms.txt`) perché nessun motore li aveva
adottati, con l'impegno di rivalutare se uno lo avesse fatto. Nel 2026 Cloudflare ha pubblicato «Search for Agents»: un
endpoint `/.well-known/search` che restituisce passaggi del sito in Markdown (non risposte generate), annunciato agli
agenti con quattro meta (`agent:instructions`, `agent:endpoint`, `agent:method`, `agent:documentation`), interrogabile in
`GET ?q=` o con il metodo HTTP `QUERY` (RFC 10008). Il percorso e i meta sono una convenzione di Cloudflare, non uno
standard IETF; `QUERY` lo è. Il servizio Cloudflare richiede che il dominio passi da Cloudflare; i siti dei tenant
(sottana.com: DNS Hetzner, nginx) non ci passano.

## Driver della decisione

- Gli assistenti e gli agenti AI (ChatGPT, Claude, Perplexity, agenti di ricerca) leggono il sito per rispondere a chi
  chiede «chi fa la radioprotezione a Treviso?»: un accesso rapido e pulito al contenuto aumenta la probabilità di essere
  citati come fonte.
- Una convenzione pubblicata da un'infrastruttura che serve una grande parte del web è un'adozione concreta, diversa da
  `llms.txt`.
- Nessun contenuto nuovo da mantenere: si cerca nelle stesse pagine CMS indicizzabili.
- Nessuna dipendenza dal DNS o da un account esterno.

## Decisione

Seo serve `/.well-known/search` con `SearchSiteForAgentsAction`, alla radice del sito, senza middleware `web` (niente
sessione, cookie, CSRF). Cerca **solo nelle URL della sitemap** (stessa fonte di verità per `noindex`, alias, lingue),
ritorna Markdown nel formato di Cloudflare (`# Search results for: "…"`, una `##` per risultato con `(score: x.xxx)`,
`Source: <URL assoluto>`, passaggio con il contesto, `---` fra i risultati), `X-Robots-Tag: noindex`. Ranking lessicale:
radici delle parole, peso IDF, bonus del titolo; nessun modello. Cms annuncia l'endpoint con i quattro meta `agent:*` in
ogni pagina, solo se la rotta `seo.agents.search` esiste. `llms.txt` resta escluso.

## Alternative scartate

- **Spostare il DNS su Cloudflare e attivare il servizio**: indice vettoriale migliore, ma decisione e account del
  titolare del dominio, costo a consumo, e una dipendenza in più. Resta possibile: basta togliere la rotta e lasciare che
  Cloudflare inietti i meta.
- **Ricerca semantica con embedding**: per 30 pagine il ranking lessicale con IDF basta; un modello aggiunge costo e
  latenza senza dati per dimostrare il guadagno.
- **`llms.txt`**: resta senza adozione dichiarata dai motori.

## Conseguenze

- Google non usa questo endpoint: non cambia il ranking su Google. Serve agli agenti AI che lo scoprono dai meta.
- Il risultato è buono quanto il contenuto delle pagine: pagine chiare con domande e risposte rendono passaggi utili.
- Ogni richiesta costruisce la sitemap e legge le pagine (circa il costo di avvio dell'app); con molte più pagine servirà
  una cache.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Seo/tests/Feature/Agents/SearchSiteForAgentsTest.php` (group `SEO-AGENTS-INV-1..6`).
- Dal vivo: `curl --get https://sottana.com/.well-known/search --data-urlencode "q=strims veterinari"`.
