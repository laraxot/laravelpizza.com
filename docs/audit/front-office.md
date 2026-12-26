---
title: "Audit del front office (UX/UI, accessibilità, i18n)"
type: audit
area: front-office
issue: 608
created: 2026-12-26
updated: 2026-12-26
---

# Audit del front office

Ambito: `laravel/Themes/Meetup`, pagine CMS in `laravel/config/local/laravelpizza/database/content`, componenti Livewire pubblici di Meetup, User e Gdpr. Metodo: analisi statica (chiavi di traduzione confrontate con script, mappa dei componenti usati, href confrontati con pagine e alias, contrasti WCAG calcolati, manuale confrontato col codice). Il sito non era servito in locale.

Quasi tutte le correzioni di impatto alto e medio sono nel commit `defb11d26` (merge `b5e7dfb34`).

## Problemi e stato

| # | Impatto | Problema | Stato |
|---|---|---|---|
| A1 | Alto | Header e footer senza "Chi Siamo", "Contatti", "Eventi passati": il manuale descriveva un'interfaccia che non c'era più | corretto |
| A2 | Alto | Footer con 5 `href="#"` (che con lo smooth scroll di `app.js` facevano comparire un errore in italiano) e senza link legali | corretto (riga legale Privacy/Termini/Cookie, GitHub vero) |
| A3 | Alto | Menu mobile dell'utente: `/dashboard` in 404, "Eventi vicini" fittizio, voci diverse dal desktop | corretto |
| A4 | Alto | `app.js` con carrello pizze, validazione globale dei form e toast in italiano anche su `/en` | corretto |
| A5 | Alto | Titolo hero di una sola frase con un "." rosso isolato | corretto |
| A6 | Alto | "Mostra password" della registrazione senza effetto e con due icone | corretto |
| B1 | Medio | `aria-expanded` del menu mobile al contrario | corretto |
| B2-B3 | Medio | Contrasto insufficiente del pulsante Registrati e del banner CTA | corretto (4,8:1) |
| B4 | Medio | Badge "Evento concluso" su un evento in corso; data di oggi se manca la data | corretto (`Event::timingStatus()`, "Data da definire") |
| B5 | Medio | Avatar con lettere inventate, plurale sbagliato | corretto (`trans_choice`) |
| B6 | Medio | Colonna laterale sticky sotto l'header | corretto |
| B7 | Medio | Particelle animate che ignorano "riduci movimento" | corretto |
| B8 | Medio | "I miei eventi" vuoto senza invito agli eventi | corretto |
| B9 | Medio | Lista eventi senza badge "Posti esauriti" | aperto |
| B10 | Medio | Informativa privacy che non nomina l'assistente AI e Gravatar | Gravatar tolto; testo sull'assistente aperto (serve il nome del fornitore) |
| B11 | Medio | Due pulsanti uguali nell'hero da collegati | corretto |
| B12 | Medio | Copy della home vago o contraddittorio ("di tutto il mondo" vs "in Italia") | aperto (scelta di copy) |
| B13 | Medio | Blocchi chiari dentro un sito scuro ("Chi siamo") | corretto |
| B14 | Medio | de/es/fr/ru ripiegano sull'italiano; "Pусский" con P latina | "Русский" corretto; traduzioni ampliate; `fallback_locale` aperto |
| C1-C26 | Basso | Pulizia e coerenza: marchio scritto in tre modi, JSON di header/footer morti, viste mai usate, service worker rotto, `<script>` prima di `<head>`, SVG inline, ARIA incompleta, alt duplicati, pagine d'errore 401/402/405 non a tema, capitoli del manuale cancellati | viste morte, service worker e SVG della registrazione corretti in `defb11d26`; capitoli del manuale ripristinati in `9d9f13776`; resto aperto |

## Verificato e a posto

- Tutte le chiavi di traduzione letterali usate nel tema e nei JSON esistono in `it` ed `en`; pagine indicizzate con contenuti `it`/`en`.
- `<html lang>` corretto, skip link tradotto, un solo `h1` per pagina, ricerca eventi accessibile e funzionante senza JS.
- Form di iscrizione, contatti e modifica profilo con label, `aria-invalid`, conferme `role="status"`.
- Pagine d'errore 403/404/419/429 a tema e tradotte; 500/503 autonome; 404 veri per pagine ed eventi non visibili.
- Banner cookie, condivisione social e dialogo dell'assistente accessibili; contrasti del tema scuro a norma.

## Conoscenza e confidenza

| Aspetto | Valore |
|---|---:|
| Conoscenza del front office | 75% |
| Confidenza sui problemi segnalati | 85% |
| Confidenza su "verificato e a posto" (statico, senza rendering) | 80% |
| Copertura mobile/responsive (dalle classi Tailwind, senza viewport reali) | 55% |

Per superare il 90%: sito su database demo (`laravel/Themes/Meetup/docs/manuale-utente/tools/reset-demo.sh`), axe-core e screenshot a 360/768/1280 px su home, eventi, dettaglio (pieno, in corso, passato), chi siamo, contatti, login, registrazione, i miei eventi e 404.
