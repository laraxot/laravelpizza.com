---
title: "Promozione senza spam: IndexNow, sitemap per lingua, post ufficiali, outreach"
type: concept
module: Seo
status: active
created: 2026-11-19
updated: 2026-11-19
related: [stories/promotion-without-spam.story.md, bmad/architecture-sitemap-ownership.md]
---

# Promozione senza spam

Richiesta: "il modulo Seo, usando il modulo AI, deve andare in giro per il web a creare e postare articoli con link
in ingresso verso il progetto". **Non realizzata in quella forma**: pubblicare in automatico contenuti con link su
siti di terzi e' link spam e scaled content abuse per Google (azione manuale sull'intero dominio) e significa
pubblicare su siti altrui senza consenso. Al suo posto, quattro strade che portano link veri (scelte da Marco).

## 1. SEO tecnico

- **Lingue davvero scritte.** `Cms\Actions\Head\ResolveTranslatedLocalesAction` legge le traduzioni di un oggetto
  (spatie/laravel-translatable). `<x-cms::head :locales>`: nelle lingue non tradotte la pagina e' `noindex` e
  resta fuori dagli hreflang.
- **Sitemap per lingua.** `Contracts\SitemapLocalizedPathsContract` (estende `SitemapPathsContract`) con
  `writtenLocales()`: percorso => lingue. Su Predict la sitemap e' passata da 158 a 92 URL, senza duplicati.
- **IndexNow.** `Actions\IndexNow\SubmitIndexNowAction` (solo URL dell'host, chiave `INDEXNOW_KEY`, file `/indexnow.txt`).
  Chi pubblica la chiama in coda: Predict lo fa per mercati, articoli del risultato e report (`NotifySearchEnginesAction`).

## 2. Contenuti citabili (Predict)

Report settimanale `ReportArticle` (`/{lingua}/reports/{slug}`): numeri da `BuildWeeklyReportDataAction`, testo
dell'AI con controllo dei numeri (`GenerateWeeklyReportAction::validate()`), bozza per default, riquadro "Cita
questi dati", schema `Article`. Comando `predict:weekly-report` il lunedi'.

## 3. Canali ufficiali — `Models\SocialPost`

- `Actions\Social\DraftSocialPostsAction`: bozze AI per canale (Telegram, X, LinkedIn, Facebook), una serie per sorgente.
- `Actions\Social\PublishSocialPostAction`: Telegram inviato via Notify (`SEO_TELEGRAM_CHAT_ID`); gli altri aprono la
  pagina di condivisione del social (`shareUrl()`), poi `markPublished()`. Niente invio senza un clic di una persona.
- Pannello `/seo/admin/social-posts`.

## 4. Outreach — `Models\OutreachContact`

- Contatti inseriti a mano (niente raccolta automatica di indirizzi). `Actions\Outreach\DraftOutreachEmailAction`:
  bozza breve e personale con il link al contenuto, senza chiedere link. Invio dal client di chi scrive (`mailtoUrl()`).
- Contenuti da proporre: `Contracts\LinkableContentContract` (tag `seo.linkable.content`), Predict elenca report e articoli.
- Pannello `/seo/admin/outreach-contacts`: stato (nuovo → bozza → inviata → ha risposto → link ottenuto) e link ottenuto.

## Dipendenze

Seo importa ora anche **AI** (bozze) e **Notify** (Telegram): moduli di servizio. Le fonti degli URL (Predict, Blog)
restano fuori e parlano con Seo solo tramite i contratti (`SitemapOwnershipTest`).

Il pannello `/seo/admin` non esisteva (mancava `Providers\Filament\AdminPanelProvider`): Dashboard e impostazioni
SEO non erano raggiungibili.

## Test

`Modules/Seo/tests/Feature/PromotionTest.php` (7), `Modules/Predict/tests/Feature/Seo/WeeklyReportTest.php` (6).
Manuale: `Modules/Predict/docs/manuale/14-promozione.md` (+ pdf).
