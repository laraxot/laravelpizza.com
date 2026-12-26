---
aggiornato: 2026-12-03
autore: Claude
issue: laraxot/laravelpizza.com#584, laraxot/laravelpizza.com#606, laraxot/bashscripts_fila5#54
---

# Riepilogo da incollare in una nuova chat

Da copiare per intero come primo messaggio di una nuova sessione su questo progetto. Va aggiornato a fine sessione.

## 1. Obiettivo

Portare LaravelPizza (repo `laraxot/laravelpizza.com`, branch `dev`) al livello di un prodotto pubblicabile e primo su Google per "laravel pizza" e "meetup laravel" in Italia, alzando la qualità del codice (PHPStan Modules a zero, test verdi) e la qualità di docs e prompt condivisi (`laraxot/bashscripts_fila5`).

## 2. Contesto e vincoli

- Stack: Laravel 13, PHP 8.4, Filament 5, Livewire 4, Folio + Volt, pagine CMS in JSON (`laravel/config/local/laravelpizza/database/content/pages/`), moduli nwidart in `laravel/Modules/*` (ognuno è un repo `laraxot/module_<nome>_fila5`, condiviso tra progetti: deve restare agnostico), tema `laravel/Themes/Meetup` (`laraxot/theme_meetup_fila5`). Regole di architettura in `CLAUDE.md` (XotBase, belongsToManyX, niente SVG inline, URL con LaravelLocalization, `@see` verso `docs/` su ogni classe/metodo toccato).
- Lavoro: sempre su `dev`, commit e push senza chiedere; **ogni commit di Claude cita una issue** (`Refs #N`, o `Refs owner/repo#N` per un altro repo). Niente hook git: i controlli sono GitHub Actions. Conflitti risolti capendo i due lati, mai con script. Verifica: PHPStan + PHPMD + PHPInsights + Pest (PHPMD e PHPInsights da `tools/`). `mixed` solo come ultima spiaggia; nomi .md minuscoli senza date. Metodo BMAD + second brain + ECC + ponytail; issue e discussion su tutto; lingua italiana.
- Trappola locale: navigare il sito in locale scrive chiavi nei file `lang` (AutoLabel). Prima di committare: `git checkout -- ':(glob)laravel/Modules/*/lang/**'` (solo dopo aver salvato le modifiche volute).
- GitHub Actions dei repo **privati** ferme per la fatturazione dell'account ("recent account payments have failed or your spending limit needs to be increased"): la deve sistemare Marco. `laravelpizza.com` è pubblico e la sua CI gira.

## 3. Decisioni e risultati

- **SEO (#584, story 7-7)**: head del CMS con titoli/hreflang/JSON-LD, `Event` completo per Google, eventi in sitemap, robots dinamico, immagine social, `site.css` senza Filament per i visitatori, brotli/gzip e cache in `.htaccess`, **lista eventi generata dal server** (prima nessun link agli eventi nell'HTML), bandiere lazy (`/it/events` da 180 a 80 KB). Lighthouse mobile: prestazioni 56-61 → 94-98, SEO e accessibilità 100. Report: `docs/seo-marketing/seo-overview.md`; server: `docs/seo-marketing/performance.md`; tema: `laravel/Themes/Meetup/docs/seo.md`.
- **Blocco principale fuori dal codice**: laravelpizza.com in produzione è una pagina Hostinger Horizons in JavaScript, quasi vuota per Google. Serve il deploy di questo progetto, poi Search Console e gli elenchi della community (laravel.com/community, dev.events dove l'Italia non ha meetup Laravel, meetup.com, Luma). Bozza discussion: `docs/agents/github-discussions/seo-primo-risultato-su-google.md`.
- **Pannelli nella lingua dell'utente (#583)**, manuale utente in inglese (`laravel/Themes/Meetup/docs/manuale-utente/en/`, md + pdf), assistente AI in chat e server MCP (story 7-4, 7-5).
- **Milestone** riorganizzate: v1.0.0 Lancio pubblico, v1.1.0 Esperienza e community, v2.0.0 Ecosistema, Qualità continua; 206 issue duplicate o generate da bot chiuse con rimando all'issue canonica.
- **Flotta (bashscripts #54)**: Actions `commit-issue-check` e `conflict-markers-fix` con i loro script distribuite ai 16 repo di moduli e tema con `bashscripts/templates/sync-github-workflows.sh`; corretto lo script perché in 7 repo `.github/scripts` era in `.gitignore`. Hook git deprecati nei prompt (`docs/prompts/agent-workflow.md`, vincolo "Niente hook git").
- **Prontezza alla produzione (#606, story 7-8)**: prova di rilascio da zero riuscita dopo 4 correzioni che in sviluppo non si vedevano (tenant del dominio `config/com/laravelpizza`, cache di laravel-data su file, https dietro proxy, chiavi di traduzione tolte dal modulo Gdpr). Runbook `docs/deploy/runbook.md` (§3 primo rilascio, §12 problemi trovati).
- **Qualità**: `phpstan analyse Modules` a 0 errori; suite `Project` di Pest verde.

## 4. Dati e codice chiave

| Cosa | Dove |
|---|---|
| Head SEO | `laravel/Modules/Cms/app/View/Components/Head.php`, `.../resources/views/components/head.blade.php` |
| Layout e scelta CSS | `laravel/Themes/Meetup/resources/views/components/layouts/main.blade.php` (`$needsFilament`) |
| JSON-LD evento | `Modules/Meetup/app/Models/Event.php::toSchemaOrg()`, `Modules/Cms/app/Actions/BuildPageSchemaAction.php` |
| Eventi in sitemap | `Modules/Meetup/app/Actions/Seo/ListEventSitemapPathsAction.php` (tag `SitemapPathsContract::TAG` in `MeetupServiceProvider`) |
| Lista eventi | `Themes/Meetup/resources/views/components/blocks/events/list.blade.php` |
| Test SEO | `Modules/Meetup/tests/Feature/SeoTechnicalTest.php` |
| Story e sprint | `docs/stories/sprint-status.yaml` (epic 7, story 7-1…7-7 in `review`) |
| Sync Actions | `bashscripts_fila5/templates/sync-github-workflows.sh --commit owner/repo#N` (con `FLEET_DIRS` e `COMMIT_TRAILERS`) |

Comandi:

```bash
cd laravel
./vendor/bin/phpstan analyse Modules          # deve dire [OK] No errors
./vendor/bin/pest --testsuite=Project          # suite che blocca la CI
npx lighthouse http://laravelpizza.local/it/events --quiet --output=json --output-path=/tmp/lh.json
```

## 5. Prossimo passo

1. Marco: sistemare la fatturazione GitHub (Actions dei repo privati) e fare il **deploy** su laravelpizza.com seguendo `docs/deploy/runbook.md` §3: il codice è pronto (#606); servono hosting, DNS, certificato, SMTP con SPF/DKIM/DMARC.
2. Dopo il deploy: Search Console (sitemap, rapporto Eventi), PageSpeed Insights sul dominio vero, registrazione su laravel.com/community, dev.events, Luma, meetup.com.
3. Pubblicare le bozze in `docs/github-discussions/` (GraphQL non è raggiungibile dalle sessioni di Claude).
4. Code review BMAD delle story 7-1…7-7 con un agente diverso.
5. Possibili sviluppi SEO nel codice: pagine per città ("Meetup Laravel a Bologna") e resoconti dei meetup passati.
