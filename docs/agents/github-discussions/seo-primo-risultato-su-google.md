---
date: 2026-12-02
pubblicata: no
---

Categoria: Ideas · Titolo: **Come portiamo LaravelPizza al primo posto su Google? Il codice è pronto, serve la community**

Lavoro tecnico fatto (issue #584, report in `docs/seo-marketing/seo-overview.md`): titoli e descrizioni per pagina, dati strutturati `Event` secondo Google, eventi in sitemap, lista eventi leggibile senza JavaScript, pagine 4-5 volte più veloci su mobile (Lighthouse prestazioni da 56-61 a 94-98, SEO e accessibilità 100).

Il limite vero oggi: **laravelpizza.com non serve ancora questo progetto** ma una pagina generata in JavaScript, che Google vede quasi vuota. Cercando "laravelpizza.com" il dominio non compare.

Domande:
1. **Deploy**: chi ha accesso al dominio e all'hosting? Bastano Apache (o nginx, regole in `docs/seo-marketing/performance.md`), PHP 8.4 e HTTPS.
2. **Elenchi della community**: su dev.events la pagina "Laravel meetups in Italy" non ha nessun meetup Laravel. Registriamo LaravelPizza lì, su laravel.com/community e su Luma? Chi se ne occupa?
3. **Pagine per città**: "Meetup Laravel a Bologna", "a Torino"… con gli eventi di quella città. Vi sembrano utili o preferite tenere solo la lista con il filtro?
4. **Resoconti**: chi ha parlato a un meetup può linkare la pagina del suo talk dalle slide o dal blog? Sono i link che contano di più.
