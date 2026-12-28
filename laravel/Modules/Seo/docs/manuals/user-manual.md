---
title: "Manuale utente Seo"
type: user-manual
status: active
module: Seo
updated: 2026-11-30
---

# Manuale utente Seo

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../manuale-uso-attori.md).
Seo genera metadati, canonical, sitemap e robots dal contenuto owner.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite/utente | Legge le pagine e gli endpoint pubblici `/sitemap.xml`, `/robots.txt` e `/{chiave}.txt` (IndexNow). |
| Gruppo/ruolo | Nessuna capacità dedicata: non esiste una policy Seo con ruoli intermedi. |
| Admin | Nessun ruolo generico; il widget del pannello rigenera `public_html/sitemap.xml`. |
| Super-admin | Imposta chiave IndexNow e alias di percorso. |

Verificare sempre locale, canonical, stato di pubblicazione e crawler.

## Evidenza visuale

![Front office condiviso che riceve i metadati Seo](assets/front-office-home.png)

Front office condiviso che riceve i metadati Seo.
