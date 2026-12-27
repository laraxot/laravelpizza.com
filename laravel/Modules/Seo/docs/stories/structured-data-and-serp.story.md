---
title: "Dati strutturati e SERP: schema.org, rich results, meta per pagina"
type: story
module: Seo
status: done
created: 2026-11-19
updated: 2026-11-19
related: [../serp-strategy.md, ../promotion.md]
issues: [253]
---

# Dati strutturati e SERP

**Richiesta:** studiare schema.org e i rich snippet e fare tutto il necessario per salire nella SERP di Google.
**Premessa scritta nella strategia:** il primo posto non si garantisce; si fa tutto quello che dipende dal sito.

## Criteri di accettazione

- [x] Ricerca su Google Search Central 2025-2026 (tipi supportati e rimossi, linee guida contenuti) → `serp-strategy.md`.
- [x] Audit di tutte le pagine pubbliche (title, description, canonical, h1, JSON-LD, velocità).
- [x] Meta description presente ovunque (bug: il file di lingua del tenant la cancellava).
- [x] `meta_title`, `meta_description` per lingua e `schema_type` nelle pagine CMS, modificabili nel pannello Cms.
- [x] Descrizione dei mercati con le probabilità attuali o la risposta vincente (≤155 caratteri).
- [x] Organization (logo PNG ImageObject, descrizione, sameAs solo veri) + WebSite con publisher.
- [x] NewsArticle/Article con autore, editore, immagine, date; report con Dataset CC BY 4.0 + CSV.
- [x] Briciole con la sezione; CollectionPage/AboutPage/ContactPage.
- [x] Sitemap con `lastmod` per mercati (anche ultima previsione), articoli e report.
- [x] Chi siamo: metodo, risoluzione dei mercati, uso dell'AI; footer senza redirect e con il report.
- [x] Compressione e cache in `.htaccess` (verificate con Apache 2.4.58).
- [x] Privacy: tolta l'email dal JSON-LD dei profili.
- [x] Test Pest (Predict 6, Cms 4 nuovi + aggiornati, Xot 2), manuale capitolo 15 con screenshot (md + pdf).

## Emerso durante il lavoro

- La factory `Modules\Rating\Database\Factories\RatingMorphFactory` scrive una colonna `name` che `rating_morph` non ha
  (i test usano quella di Predict). Possibile causa di test rossi nel modulo Rating.
- Il CSS del tema pesa ~1 MB: le sorgenti Tailwind includono tutto il PHP dei moduli.
- Link social del footer (`twitter.com/predictplatform`, `discord.gg/predict`) da verificare.
- `HeadSeoPolicyTest` «page schema accepts the canonical URL…» fallisce già prima (test unitario senza applicazione).
