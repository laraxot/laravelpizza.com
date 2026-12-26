# Story 7.8: Prontezza al rilascio in produzione

Status: review

## Story

As a Amministratore di LaravelPizza,
I want installare il sito su un server nuovo seguendo il runbook e averlo funzionante su https,
so that laravelpizza.com può sostituire la pagina Hostinger attuale (prerequisito della SEO, #584).

Issue: laraxot/laravelpizza.com#606. Runbook: `docs/deploy/runbook.md` (§12 problemi trovati).

## Acceptance Criteria

1. Clone pulito + `composer install --no-dev` + `.env` di produzione + database vuoti: `migrate`, `optimize` e tutti i comandi del runbook riescono.
2. Con `APP_URL=https://laravelpizza.com` il sito carica la configurazione `local/laravelpizza` (anche da `www.`).
3. Dietro un proxy https nessun link o asset `http://`; cookie `Secure`; redirect http/www → https; intestazioni di sicurezza.
4. Registrazione, iscrizione, email (verifica, conferma con .ics, promemoria, contatti, reset), pannelli, MCP (401), scheduler, manutenzione, health:list funzionano sul clone di produzione.
5. Nessuna chiave di traduzione grezza nelle pagine pubbliche.

## Tasks / Subtasks

- [x] Prova di rilascio da zero (Apache 443 con certificato autofirmato davanti al PHP del clone, SMTP di prova)
- [x] `config/com/laravelpizza` symlink; `config/data.php` cache su file; `HttpsServiceProvider` + `asset_url` + `TRUSTED_PROXIES`; cookie Secure
- [x] `.htaccess` redirect e intestazioni; equivalente nginx in `docs/seo-marketing/performance.md`
- [x] Testi della registrazione nel tema; selettore lingua https; home senza colonna laterale vuota
- [x] Runbook: primo amministratore, Passport, worker da cron, verifica MCP, SPF/DKIM, §12
- [x] `ProductionReadinessTest`, test della home; tema e modulo Meetup aggiornati nei loro repository
- [ ] Per Marco: hosting, DNS, certificato, credenziali SMTP e record SPF/DKIM/DMARC, primo deploy vero, backup fuori dal server

## Dev Agent Record

Pest Project 482 passati, PHPStan Modules + app/Providers 0 errori, PHPInsights sui provider 100/100/100/98.7, PHPMD solo StaticAccess sull'API `TrustProxies::at()`.
Non toccati: `app/Providers/FolioServiceProvider.php` e `VoltServiceProvider.php` (non registrati, Folio/Volt li monta il modulo Cms): da eliminare se nessuno li usa.
