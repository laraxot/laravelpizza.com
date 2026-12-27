---
title: "Strategia SERP: schema.org, rich results e posizionamento"
type: guide
module: Seo
tags: [seo, serp, schema-org, rich-results, json-ld, e-e-a-t, core-web-vitals, search-console]
created: 2026-11-19
updated: 2026-11-19
related:
  - promotion.md
  - stories/structured-data-and-serp.story.md
  - ../../Predict/docs/manuale/15-google.md
issues: [253]
---

# Strategia SERP: schema.org, rich results e posizionamento

Studio fatto il 19/11/2026 sulla documentazione ufficiale di Google Search Central e sugli aggiornamenti 2025-2026,
poi applicato al sito Predict (prediction market a crediti virtuali). Fonti in fondo.

## 1. Le premesse che decidono tutto

1. **Il primo posto non si garantisce.** Google ordina i risultati con centinaia di segnali; la parte che dipende da
   noi è: contenuto utile e originale, pagine tecnicamente pulite, segnali di affidabilità, link spontanei.
   Promettere "primo su Google" è esattamente ciò che Google indica come segnale di SEO di bassa qualità.
2. **I dati strutturati non fanno salire di posizione.** Servono a far *capire* la pagina e, per i tipi supportati,
   a ottenere un risultato arricchito (che aumenta i clic, non la posizione). Markup che descrive cose non visibili
   o false è una violazione delle linee guida (azione manuale).
3. **Contenuti "people-first"** (Who / How / Why): autore chiaro, come è fatto il contenuto (anche l'uso dell'AI),
   perché esiste. L'AI va dichiarata dove il lettore se lo chiederebbe; testo prodotto in massa senza revisione
   per posizionarsi è *scaled content abuse*.
4. **E-E-A-T non è un fattore di ranking diretto**, ma i segnali che lo compongono (fiducia soprattutto) aiutano i
   sistemi a riconoscere contenuti utili. Un sito di previsioni su politica ed economia sfiora il territorio
   YMYL: fonti ufficiali e trasparenza contano più del solito.

## 2. Stato dei risultati arricchiti (novembre 2026)

| Tipo | Stato | Per Predict |
|---|---|---|
| Article / NewsArticle | supportato (immagine, autore, date) | **sì**: articoli dei risultati e report |
| Breadcrumb | supportato, solo desktop (da gennaio 2025) | **sì**: tutte le pagine interne, con la sezione |
| Organization (logo, sameAs) | supportato, nessuna proprietà obbligatoria | **sì**: home |
| WebSite (nome del sito) | supportato, solo in home | **sì** |
| Dataset | solo **Dataset Search**, non Google Search (chiarito il 5/11/2025) | **sì**: report settimanale + CSV |
| Discussion forum (DiscussionForumPosting) | supportato; da marzo 2026 `digitalSourceType`, `commentCount` | **no**: solo per contenuti degli utenti; i mercati sono del sito. Da usare se arriveranno discussioni pubbliche degli utenti, con `digitalSourceType` per le risposte dell'AI |
| ProfilePage | supportato per profili di creatori | **no**: oggi non ci sono profili pubblici |
| FAQ | rimosso (deprecato 7/5/2026, documentazione tolta 15/6/2026) | non usare |
| HowTo, practice problem, course info, estimated salary, learning video, special announcement, vehicle listing | rimossi nel 2025-2026 | non usare |
| Sitelinks search box (SearchAction) | rimosso (novembre 2024) | non usare |
| Event | supportato ma per eventi a cui si partecipa | **no**: un mercato non è l'evento |
| Immagini | dal 2/3/2026 schema e `og:image` informano le miniature | coerenza garantita: stessa immagine 1200×630 per og:image e `image` |

## 3. Audit del sito (prima → dopo)

| Problema trovato | Correzione |
|---|---|
| **Nessuna meta description** su home ed elenchi: il file di lingua del tenant aveva `description => ''` che cancellava quella della config | `MetatagData` ripiega sulla config; descrizioni del sito in `config/local/predict/lang/{it,en}/metatag.php`; descrizioni curate per le pagine principali |
| Titoli deboli («Home — Predict») e il brand spariva da «Prediction market…» (cercato come sottostringa) | campi `meta_title`/`meta_description` per lingua nelle pagine CMS, modificabili dal pannello; brand cercato a parola intera |
| Descrizione dei mercati = regolamento del mercato | descrizione con le **probabilità di adesso** (o la risposta vincente), ≤155 caratteri, elisione italiana («all'88%») |
| Organization senza descrizione; logo SVG | logo PNG 512×512 su bianco come `ImageObject` con `@id`, descrizione; `sameAs` solo da URL veri (i segnaposto «#», «aa» sono scartati) |
| Articoli senza autore, immagine e logo dell'editore | `BuildArticleSchemaAction`: autore/editore = il sito (con link a *Chi siamo*), immagine = la stessa di og:image, `mainEntityOfPage`, `isAccessibleForFree` |
| Report senza dati riutilizzabili | `Dataset` con licenza CC BY 4.0, periodo, variabili e `distribution` CSV (`/data/reports/{slug}.csv`); pulsante «Scarica i dati (CSV)» |
| Briciole Home › pagina (manca la sezione) | Home › sezione (es. Mercati) › pagina, nomi della sezione dalla pagina CMS |
| Tutte le pagine `WebPage` | `schema_type` della pagina CMS: CollectionPage per elenchi, AboutPage, ContactPage |
| Sitemap senza `lastmod` | `SitemapLastModifiedContract`: mercati (ultima modifica o ultima previsione), articoli e report |
| Footer con `/about` (redirect 301) e senza il report | link diretto a `/chi-siamo` e a `/reports` |
| *Chi siamo* senza «come» (metodo, AI) | sezioni su come nascono i mercati, come si stabilisce il risultato, come si usa l'AI |
| **Email dell'utente nel JSON-LD** dei profili (BuildPageSchemaAction) | rimossa: il markup è pubblico |
| CSS del tema 1,07 MB non compresso, nessuna cache per i file statici | `.htaccess`: mod_deflate (115 KB), cache 1 anno immutabile per gli asset di Vite, 7 giorni per le immagini (verificato con un Apache 2.4.58) |

Misure locali (Playwright, profilo Pixel 5): LCP ~0,35 s, CLS 0 su home, mercato e report.

## 4. Cosa resta da fare (in ordine di impatto)

1. **Search Console e Bing Webmaster Tools** sul dominio di produzione: sitemap, copertura, query reali.
   Senza dati di query ogni altra scelta è un'ipotesi.
2. **Contenuti che rispondono alle domande che la gente cerca**: un mercato per evento atteso («chi vincerà
   Sanremo 2027», «elezioni comunali X»), pubblicato *prima* del picco di ricerca, con la domanda come titolo
   (è già così). Il report settimanale e gli articoli dei risultati sono le pagine citabili.
3. **Link spontanei** (capitolo 14 del manuale): dati CC BY citabili, outreach verso giornalisti e blog di settore.
4. **CSS del tema**: `@source '../../../../Modules/**/*.php'` fa entrare in Tailwind classi da tutto il codice PHP;
   restringere le sorgenti richiede un controllo visivo di tutte le pagine (rischio regressioni).
5. **Profili ufficiali veri** (social, Wikidata quando ci saranno fonti terze) in `same_as`.
6. **Link social del footer** (`twitter.com/predictplatform`, `discord.gg/predict`): da verificare che siano
   davvero del sito, altrimenti toglierli.
7. **Discussioni pubbliche** degli utenti sui mercati → `DiscussionForumPosting` (con `digitalSourceType` per i
   messaggi dell'AI).
8. **AI Overviews / risposte generative**: contano le stesse cose (pagine chiare, fatti verificabili, fonti); i
   numeri del report in tabella HTML e CSV sono il formato più citabile.

## 5. Cosa non fare mai

- Markup per contenuti non visibili, recensioni o valutazioni inventate, FAQ per ottenere spazio (non funziona più).
- Autori inventati con foto e credenziali; date aggiornate senza cambiare il contenuto.
- Pagine generate in massa per parole chiave; testi AI pubblicati senza revisione per posizionarsi.
- Scambi o acquisti di link, reti di blog (vedi `promotion.md`).

## 6. Verifica

- `python3 -I` + script di controllo (story) su tutte le pagine: JSON-LD valido, proprietà raccomandate presenti.
- Pest: `Modules/Predict/tests/Feature/Seo/StructuredDataTest.php`, `Modules/Cms/tests/Unit/Actions/Head/*`,
  `Modules/Xot/tests/Unit/Datas/MetatagDataSameAsTest.php`.
- In produzione: Rich Results Test e Schema Markup Validator sugli URL pubblici; rapporto *Miglioramenti* in
  Search Console.

## Fonti

- [Google — Creating helpful, reliable, people-first content](https://developers.google.com/search/docs/fundamentals/creating-helpful-content)
- [Google — SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide)
- [Google — Article structured data](https://developers.google.com/search/docs/data-types/article)
- [Google — Organization structured data](https://developers.google.com/search/docs/data-types/logo)
- [Google — Provide a site name](https://developers.google.com/structured-data/site-name)
- [Google — Discussion forum structured data](https://developers.google.cn/search/docs/appearance/structured-data/discussion-forum?hl=en)
- [Google — Profile page structured data](https://developers.google.com/search/docs/appearance/structured-data/profile-page?authuser=1)
- [Search Engine Journal — Google adds AI/bot labels to forum and Q&A structured data (marzo 2026)](https://www.searchenginejournal.com/google-adds-ai-bot-labels-to-forum-qa-structured-data/570425/)
- [Search Engine Journal — Helpful content guidelines emphasize main content](https://www.searchenginejournal.com/google-changed-its-helpful-content-guidelines-to-emphasize-good-main-content/)
- Google Search Central — pagine "Search gallery" e "Latest documentation updates" (consultate il 19/11/2026)
