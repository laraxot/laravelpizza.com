---
title: "Promozione senza spam con Seo + AI"
type: story
module: Seo
status: done
created: 2026-11-19
updated: 2026-11-19
related: [../promotion.md]
---

# Promozione senza spam con Seo + AI

**Richiesta:** il modulo Seo, con il modulo AI, pubblica in giro per il web articoli con backlink al progetto.
**Decisione:** la rete di articoli automatici su siti di terzi non si fa (link spam, rischio di sparire da Google,
pubblicazione su siti altrui senza consenso). Marco ha scelto le quattro alternative: tutte fatte.

- [x] SEO tecnico: noindex e hreflang solo nelle lingue tradotte, sitemap per lingua, IndexNow.
- [x] Report settimanale con dati citabili; numeri dal database, testo AI controllato; bozza da approvare.
- [x] Post per i canali ufficiali: bozze AI, Telegram dal sito, altri social dalla pagina di condivisione.
- [x] Outreach: contatti a mano, email AI, invio da persona, tracker dei link ottenuti.
- [x] Pannello `/seo/admin` (prima assente).
- [x] Test (13), manuale capitolo 14 con screenshot (md + pdf).

## Emerso durante il lavoro

- Le pagine de/es dei mercati non tradotti erano indicizzate con testo italiano sotto `lang="de"`.
- In ambiente locale il modulo Lang scrive nei file di traduzione le chiavi mancanti a ogni richiesta (`fix:`/segnaposto):
  utile per i traduttori, ma modifica file versionati mentre si naviga o si testa. Da valutare (issue).
- Ruoli: un utente con `super-admin` assegnato tramite `Modules\User\Models\User` non entra nei pannelli, perche' il
  login usa `Modules\Predict\Models\User` (morph diverso in `model_has_roles`). Da allineare (issue).
- La suite Cms e' rossa (448 test: helper non caricati, `uses()` mancanti): da sistemare come gli altri moduli.

## Da fare

- [ ] Report: grafico dei movimenti come immagine condivisibile.
- [ ] Mastodon/Bluesky: API gratuite, si possono pubblicare dal sito come Telegram.
- [ ] Search Console: verifica proprieta' e invio sitemap (manuale, da fare in produzione).
