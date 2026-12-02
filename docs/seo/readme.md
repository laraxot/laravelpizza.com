---
issue: laraxot/laravelpizza.com#584
aggiornato: 2026-12-02
---

# SEO: come portare laravelpizza.com in cima a Google

Obiettivo: primo risultato per le ricerche di marca ("laravel pizza", "laravelpizza") e tra i primi per i meetup Laravel in Italia ("meetup laravel", "laravel meetup milano/roma/torino/bologna").

Dettagli tecnici del tema: [`laravel/Themes/Meetup/docs/seo.md`](../../laravel/Themes/Meetup/docs/seo.md). Compressione e cache sul server: [`performance.md`](performance.md).

## 1. Il blocco principale non è nel codice

**Il sito pubblicato su laravelpizza.com non è questo progetto.** Al 19/11/2026 il dominio serviva una pagina Hostinger Horizons generata in JavaScript: `<title>Hostinger Horizons</title>`, nessuna descrizione, nessun testo nell'HTML. Per Google è una pagina quasi vuota. Il 2/12/2026 una ricerca di "laravelpizza.com" non restituiva il dominio, ma repository GitHub di altri progetti "pizza".

Finché in produzione c'è quella pagina, nessuna delle correzioni sotto conta. **Il primo passo è mettere in produzione questo progetto** (Apache con `public_html/` come document root, oppure nginx con le regole di [`performance.md`](performance.md)), su HTTPS.

## 2. Cosa è stato fatto nel codice

| Area | Prima | Dopo |
|---|---|---|
| Titoli | uguali su tutte le pagine | `Pagina — Laravel Pizza Meetups`; home "Meetup Laravel gratuiti in Italia" |
| hreflang | 6 lingue, anche quelle non tradotte | solo it/en (lingue scritte), le altre `noindex`; coerente con la sitemap |
| Dati strutturati | JSON-LD Event mai stampato (stack `meta` non reso) | `Event` completo secondo Google: `@id`, indirizzo, `offers` a prezzo 0 con disponibilità, organizzatore, immagine; Organization e WebSite in home; BreadcrumbList |
| Sitemap | senza pagine evento | eventi pubblicati inclusi (`ListEventSitemapPathsAction`) |
| robots.txt | file statico che oscurava quello dinamico | dinamico dal modulo Seo, con `Sitemap:` |
| Immagine social | assente | 1200×630, anche come riserva per gli eventi senza copertina |
| Lista eventi | card generate da Alpine: **nessun link agli eventi nell'HTML** | card generate dal server, link e titoli leggibili senza JavaScript |
| Peso HTML `/it/events` | 180 KB (bandiere SVG inline, 50 KB solo la spagnola, due volte) | 80 KB (bandiere come immagini lazy) |
| CSS per i visitatori | Filament completo su ogni pagina | `site.css` leggero; Filament solo per utenti autenticati e pagine `auth` |
| Server | nessuna compressione, nessuna cache | brotli/gzip, cache di un anno per gli asset con hash |
| Accessibilità | titoli fuori ordine, `role` non valido | ordine dei titoli corretto, liste vere |

Test: `laravel/Modules/Meetup/tests/Feature/SeoTechnicalTest.php` (9 test) più i test di accettazione PRD (FR-16, FR-20).

## 3. Misure Lighthouse

Locale, Apache con `.htaccess` del progetto, dati demo. Mobile con il throttling standard di Lighthouse.

| Pagina | Prima: prestazioni / LCP | Dopo, mobile | Dopo, desktop | SEO | Accessibilità |
|---|---|---|---|---|---|
| `/it` | 57 / 6,3 s | 98 / 2,0 s | 100 / 0,4 s | 100 (era 100) | 100 (era 98) |
| `/it/events` | 56 / 9,6 s | 97 / 2,0 s | 99 / 0,7 s | 100 (era 100) | 100 (era 98) |
| `/it/events/{evento}` | 61 / 6,5 s | 94 / 2,0 s | 97 / 0,5 s | 100 (era 100) | 100 (era 100) |

"Best practices" resta a 79 in locale solo perché non c'è HTTPS: in produzione con certificato sale a 100. CLS ≤ 0,08 ovunque (sotto la soglia "buono" di 0,1).

## 4. Cosa fare fuori dal codice (in ordine)

1. **Deploy di questo progetto** su laravelpizza.com, con HTTPS e redirect da `http://` e da `www.` a un solo indirizzo.
2. **Google Search Console**: verifica del dominio (record DNS), invio di `https://laravelpizza.com/sitemap.xml`, poi "Controllo URL" su home ed eventi e il rapporto "Eventi" per i risultati arricchiti. Stessa cosa su Bing Webmaster Tools, che importa da Search Console.
3. **Eventi veri e frequenti.** Google premia le pagine evento aggiornate: ogni meetup con data, luogo e indirizzo completi, una copertina e almeno un paragrafo di descrizione. Gli eventi passati restano online (pagina `/events/past`) e portano link e ricerche nel tempo.
4. **Elenchi della community**, ognuno con link al sito:
   - laravel.com/community: registrare il meetup (modulo "register a meetup") e pubblicare gli eventi sul calendario Luma ufficiale di Laravel;
   - dev.events: la pagina "Laravel meetups in Italy" oggi non elenca nessun meetup Laravel (solo phpday 2027), quindi c'è spazio libero;
   - meetup.com (topic Laravel) e Luma, con la pagina evento che rimanda al sito come fonte principale.
5. **Link da fonti affidabili**: README del repository GitHub e profilo laraxot, LinkedIn, community italiane (Laravel Italia, GrUSP/phpday, laravelday), blog o slide dei relatori che linkano la pagina del loro talk.
6. **Contenuti che rispondono alle ricerche**: una pagina per città dove si tengono i meetup ("Meetup Laravel a Bologna") con gli eventi di quella città; resoconti dei meetup passati con slide e video.

## 5. Come rimisurare

```bash
# servizi locali avviati, sito su http://laravelpizza.local
npx lighthouse http://laravelpizza.local/it/events --quiet --output=json --output-path=/tmp/lh.json
cd laravel && vendor/bin/pest Modules/Meetup/tests/Feature/SeoTechnicalTest.php
```

In produzione: PageSpeed Insights (pagespeed.web.dev) mostra anche i dati reali degli utenti (Core Web Vitals) dopo qualche settimana di traffico.

## Fonti

- [Google Search Central: dati strutturati Event](https://developers.google.com/search/docs/appearance/structured-data/event)
- [dev.events: Laravel meetups in Italy](https://dev.events/meetups/EU/IT/laravel)
- [laravel.com/community](https://laravel.com/community/phpxadl)
- [meetup.com: topic Laravel](https://www.meetup.com/topics/laravel/at/)
