---
title: "Audit di sicurezza"
type: audit
area: sicurezza
issue: 608
created: 2026-12-26
updated: 2026-12-26
---

# Audit di sicurezza

Metodo: lettura del codice e di `vendor`, `route:list` e `tinker` su una copia con `APP_ENV=production`, `composer audit`, `npm audit`. Nessun test contro sistemi in esecuzione. Stack: Laravel 13.49, Filament 5.12.0, Livewire 4.4, Passport 13.14, PHP 8.4. Superficie in produzione: 462 rotte; i 16 pannelli Filament richiedono un ruolo.

## Dipendenze (#621, 27/12/2026)

- `fruitcake/laravel-debugbar` 4.4.6 (advisory sulle richieste salvate dietro un reverse proxy): risolto.
- `tecnickcom/tcpdf` < 7 (SSRF via redirect, GHSA-w76r-cf73-c2vx): TCPDF 7 non installabile, lo blocca
  `spipu/html2pdf` (unico motore PDF di Xot, `^6.11` in ogni versione; con alias si rompe su `TCPDF_COLORS`).
  Mitigato con `K_CURLOPTS` (nessun redirect, solo HTTP/HTTPS) in `XotServiceProvider`. Dettagli e strade per
  chiuderlo: `laravel/Modules/Xot/docs/tcpdf-security.md`. `composer audit` segnala solo questo.

## Problemi e stato

| # | Gravità | Problema | Stato |
|---|---|---|---|
| 1 | **Alta** | Presa di un account prima del titolare: email mai verificata, token MCP di 6 mesi creabili subito (`/profile/assistants` solo `auth`, `api/mcp` senza `verified`), il reset password non revoca token né sessioni | aperto. Correzione: `verified` su `assistants.json`, `AssistantTokens::create` e `Mcp::web`; `RevokeUserAccessAction` nel reset |
| 2 | **Alta** | Dipendenze con advisory: Filament 5.12.0 (bypass dell'autorizzazione delle azioni montate), symfony/http-foundation 8.1.12 (FileBag), spatie/laravel-medialibrary 11.23.14, eloquent-power-joins, guzzle | aperto (`composer update` mirato + `composer audit --locked` in CI) |
| 3 | Media | Copertina evento: `FileUpload::image()` accetta SVG → XSS memorizzato su `/storage/events/*.svg` | aperto (`acceptedFileTypes([jpeg, png, webp])`, CSP sandbox per `.svg`) |
| 4 | Media | Nessuna policy per i modelli Meetup: ogni `meetup::admin`/`operator` modifica tutto ed esporta le email degli iscritti di qualsiasi evento | aperto (decisione: organizzatori fidati o policy per proprietario) |
| 5 | Media | Azioni Livewire che mandano email senza limite ("rimanda verifica", "password dimenticata": `throttle` della pagina non vale per `/livewire/update`) | aperto |
| 6 | Bassa | Manca `AuthenticateSession` nel gruppo `web`: "esci dagli altri dispositivi" non funziona nel front office | aperto |
| 7 | Bassa | Reset e cambio password accettano 8 caratteri (`[token].blade.php:34`, `ProfileEditForm.php:127`), la registrazione ne chiede 12 con regole complete | aperto (`Password::defaults()` in entrambi) |
| 8 | Bassa | Iscrizione rapida accetta account cancellati e rivela le email registrate | aperto |
| 9 | Bassa (probabile) | Password grant Passport attivo: `/oauth/token` 60 tentativi/minuto | **corretto** (#619): nessun client lo usava (MCP con token personali), spento per tenant (`config/local/laravelpizza/user.php`), `grant_type=password` risponde 400; `Modules/User/docs/passport-password-grant.md` |
| 10 | Bassa | Segreti: `APP_KEY` reale in `.env.testing`; `DB_PASSWORD` di sviluppo; id_token Google nei docs | `.env.latest` tolto in `289523503`; i docs con id_token tolti nella pulizia di `docs/` (`c2e8c8e62`); `.env.testing` aperto |
| 11 | Bassa | Nessuna CSP; `-Indexes` dentro `<IfModule mod_negotiation.c>`; debugbar e Boost si accendono con `APP_DEBUG=true` | aperto |
| 12 | Bassa | `User::create($request->all())` in un controller API senza rotta | aperto (da eliminare) |
| 13 | Bassa | Assistente AI senza limite di lunghezza dei messaggi | aperto |
| 14 | Bassa | `npm audit`: 15 vulnerabilità solo in devDependencies; produzione 0 | aperto |

## Verificato e a posto

- Login web: 5 tentativi/minuto per email+IP e 20 per IP, `session()->regenerate()`, account cancellati esclusi.
- Registrazione: limite per IP, `Password::defaults()`, consensi obbligatori, nessun campo sensibile dal client.
- Contatti: 3 invii ogni 10 minuti, honeypot; iscrizione rapida 5/minuto, `eventId` `#[Locked]`.
- Assistente: `auth` + `throttle:20,1`, thread legato all'utente, conferma prima di iscrivere; markdown con escape.
- MCP: `auth:api` + `throttle:60,1`, utente sempre dal server; token revocabili solo dal proprietario.
- Profilo: azioni su `Auth::user()`, avatar `image|mimes:jpg,jpeg,png,webp|max:2048`; email visibile solo al titolare.
- Bozze visibili solo al proprietario (`visibleTo`), JSON-LD con `JSON_HEX_*`, nessun `{!! !!}` con dati utente nei blocchi usati.
- Redirect aperti, CSRF, cookie (`http_only`, `same_site=lax`, `secure` con https), `TrustProxies` solo da config, header di sicurezza e HSTS, pannelli con ruolo, Pulse solo super-admin, `storage/{path}` firmato, webhook con `hash_equals`, proxy Geo senza SSRF, CSV con protezione da formula injection, nessun SQL raw con input utente, document root pulita.

## Audit precedente (5/11/2026)

Corretti allora: bozze pubbliche (S-01), JSON-LD con `JSON_HEX_TAG` (S-03), sovra-iscrizione in concorrenza (S-04), login senza limite (S-05), logout con `dd()` (S-11). Ancora aperti da quell'audit: resolver CMS che ignora scope e soft delete (S-02, modulo Cms condiviso), `PageSlugMiddleware` fail-open (S-08), `Blade::render` su dati di blocco (S-09), 77 `dd`/`dump` nel codice dei moduli (S-12).

## Conoscenza e confidenza

| Area | Conoscenza | Confidenza |
|---|---:|---:|
| Rotte e superficie esposta | 90% | 95% |
| Autenticazione e sessioni | 85% | 90% |
| Autorizzazioni front office (Livewire, Volt, MCP) | 85% | 85% |
| Autorizzazioni Filament ([audit del back office](back-office-sicurezza.md)) | 90% | 90% |
| XSS e upload | 80% | 85% |
| Segreti e configurazione | 85% | 90% |
| Dipendenze | 90% | 70% |
| **Complessiva** | **~80%** | **~85%** |

Non verificato: configurazione reale di produzione (moduli Apache, `.env`, client Passport "password", ruoli assegnati) e sfruttabilità dei singoli advisory.
