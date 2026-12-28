---
title: "Audit dal vivo del front office"
type: audit
area: front-office
issue: 626
created: 2026-12-28
updated: 2026-12-28
---

# Audit dal vivo del front office

Seguito di [front-office.md](front-office.md), che era un'analisi del codice senza il sito acceso. Qui il sito gira davvero (PHP 8.4, MySQL 8.4, Apache 2.4 con `public_html/.htaccess`, dati demo) e si misura quello che riceve chi lo visita. Story: [7-17](../stories/7-17-audit-dal-vivo-front-office.md), issue #626.

## Quali audit e perché

La scelta viene dalle fonti, non dall'abitudine:

| Audit | Fonte seguita | Strumento |
|---|---|---|
| Accessibilità WCAG 2.2 AA | [WCAG-EM 2.0, W3C, luglio 2026](https://www.w3.org/TR/2026/NOTE-wcag-em-2-20260723/): perimetro, campione di pagine, prova, rapporto | axe-core (chiaro, scuro, 320 px), prove a tastiera, spaziatura del testo, contrasto dei bordi |
| Prestazioni | [Core Web Vitals](https://corewebvitals.io/core-web-vitals): LCP fino a 2,5 s, INP fino a 200 ms, CLS fino a 0,1 | Lighthouse mobile e desktop, `PerformanceObserver` |
| Sicurezza HTTP | [OWASP Secure Headers](https://owasp.org/www-project-secure-headers-project/), RFC 9116 | `curl` con Host, parametri e metodi falsi |
| Privacy e cookie | [FAQ del Garante sui cookie](https://www.garanteprivacy.it/faq/Cookie) | cookie, localStorage e richieste a terzi prima di ogni scelta |
| SEO, lingue, link | [checklist di audit completo](https://frontendchecklist.io/checklists/comprehensive-audit) | visita di tutte le pagine (96), confronto con la sitemap, chiavi di traduzione nelle 6 lingue |
| Percorsi d'uso | requisiti del [PRD](../../_bmad-output/planning-artifacts/) | Playwright: iscrizione da ospite, errori, contatti, accesso, senza JavaScript |
| Sostenibilità | [Web Sustainability Guidelines, W3C, ottobre 2026](https://www.w3.org/TR/2026/DNOTE-web-sustainability-guidelines-20261016/) | peso delle pagine, cache, compressione |

Campione: home nelle 6 lingue, eventi, passati, dettaglio (aperto, pieno, passato), chi siamo, contatti, pagine legali, accesso, registrazione, password dimenticata, 404, e da utente i miei eventi, profilo, modifica, assistenti AI.

## Prima e dopo

| Misura | Prima | Dopo |
|---|---:|---:|
| Lighthouse mobile, prestazioni: home | 95 | 100 |
| dettaglio evento | 95 | 100 |
| lista eventi | 98 | 100 |
| registrazione | 86 | 100 |
| accesso | 84 | 100 |
| LCP mobile, accesso e registrazione | 4,5 s e 4,2 s | 0,9 s e 0,9 s |
| CLS mobile, home e dettaglio | 0,132 | 0 |
| Peso di accesso e registrazione | 540 KiB | 368 KiB |
| Contrasto dei bordi dei campi (minimo 3:1) | 1,2-1,3:1 | 4,1:1 |
| Violazioni axe WCAG 2.2 AA | avatar (15 pagine), `/profile/assistants` | 0 |
| Home, chi siamo, contatti, eventi in de/es/fr/ru | `noindex`, titolo inglese | indicizzabili, tradotti |

Sono misure di laboratorio, una per pagina, sul server locale: i valori reali vanno letti dai visitatori dopo il rilascio. "Best practices" resta a 78 solo perché in locale non c'è HTTPS; l'indice SEO 63 di accesso e registrazione è voluto (`noindex`).

## Problemi trovati

| # | Impatto | Problema | Stato |
|---|---|---|---|
| V1 | Alto | Con un'intestazione `Host` falsa canonical e redirect puntavano al sito dell'attaccante (il link di reset password usa lo stesso indirizzo) | corretto: `trustHosts()`, risposta 400 |
| V2 | Alto | 260 KB di JavaScript di Filament senza compressione e senza cache su accesso e registrazione: Apache li serve come `text/javascript`, `.htaccess` elencava solo `application/javascript` | corretto |
| V3 | Alto | Home, chi siamo, contatti ed eventi tradotti nel tema ma `noindex` e con titolo inglese in quattro lingue, perché il JSON della pagina aveva solo it/en | corretto |
| V4 | Alto | Meta description italiana su tutte le lingue; chi siamo e contatti con quella della home | corretto |
| V5 | Alto | "Posti esauriti" su "I miei eventi" a chi il posto ce l'ha | corretto: "Sei iscritto" |
| V6 | Medio | Moduli di iscrizione, contatti, token e assistente in inglese su de/es/fr/ru; in fr/ru anche registrazione, pagine legali, skip link | corretto: 48 file di lingua creati o completati, test di parità |
| V7 | Medio | La barra dei cookie spostava la pagina (CLS 0,132) e per i soli cookie tecnici non serve | spenta, reversibile con una riga in `config/local/laravelpizza/gdpr.php` |
| V8 | Medio | Bordi dei campi quasi invisibili (WCAG 1.4.11) | corretto: token `control` |
| V9 | Medio | Focus nascosto dall'header fisso e dalla barra "Prenota il posto" (2.4.11) | corretto: `scroll-padding` |
| V10 | Medio | Dopo un invio con errori il focus si perdeva; contatti senza `aria-invalid` (3.3.1) | corretto: focus sul primo errore |
| V11 | Medio | Contrasto dell'avatar 3,2:1; pagina degli assistenti illeggibile nel tema chiaro (1,4:1) | corretto |
| V12 | Medio | A 320 px con testo più spaziato header, pulsanti e dettaglio uscivano dallo schermo (1.4.10, 1.4.12) | corretto |
| V13 | Medio | Menu del telefono più alto dello schermo in orizzontale, senza scorrimento | corretto |
| V14 | Medio | Cookie policy sbagliata: durata di `cookie_consent`, memoria locale del tema non dichiarata, nome e foto detti obbligatori | corretto |
| V15 | Basso | Testi italiani letti con la voce di un'altra lingua (3.1.2) | corretto: attributo `lang` |
| V16 | Basso | Apostrofi codificati due volte nella meta description francese (`d&#039;une`) | corretto |
| V17 | Basso | Vecchia copia statica della home pubblica su `/themes/Meetup/`, con Google Fonts | tolta |
| V18 | Basso | Nessun `security.txt`, nessuna Content-Security-Policy | aggiunti; la CSP copre solo cornici, `<base>` e plugin |
| V19 | Basso | `aria-hidden` doppio sulle icone (6 per pagina), link dei consensi senza avviso di nuova scheda | corretto |

## Aperti

| # | Cosa | Chi decide |
|---|---|---|
| O1 | L'informativa privacy non nomina il fornitore dell'assistente AI (Groq o OpenRouter, secondo la chiave configurata) | titolare |
| O2 | Privacy, termini e cookie policy esistono solo in it/en: le altre lingue mostrano l'inglese, dichiarato con `lang` e `noindex` | titolare (testi legali) |
| O3 | Livewire (87 KB compressi) anche sulle pagine statiche: piano in [front-office.md](front-office.md#livewire-sulle-pagine-statiche-621-misurato-il-27122026) | story dedicata |
| O4 | CSP `script-src`: richiede i nonce su Alpine e Livewire | story dedicata |
| O5 | Pagine con `no-store`: tornare indietro ricarica dal server invece di usare la memoria del browser | tecnico |
| O6 | Senza JavaScript i moduli si vedono ma non inviano | tecnico, bassa |
| O7 | `composer install` riscrive `composer.lock` (merge plugin): l'installazione dal lock non è identica | tecnico |
| O8 | Dichiarazione di accessibilità: non obbligatoria per il progetto, utile per la candidatura | titolare |

## Verificato e a posto

- 96 pagine visitate, nessun link o ancora rotta, sitemap coerente con quello che è indicizzabile.
- Prima di ogni scelta solo cookie di sessione e CSRF, nessuna richiesta a terzi.
- Testo dei filtri con escape, nessun redirect aperto, CSRF 419, bozze 404, `.env` e `.git` non serviti, nessuna email nei profili pubblici.
- Nessuna trappola da tastiera, skip link per primo, menu con Invio ed Esc.
- Iscrizione da ospite, password debole, accesso errato e contatti si comportano come nel PRD.

## Rifare le misure

```bash
cd laravel && sh Themes/Meetup/docs/manuale-utente/tools/reset-demo.sh   # dati demo, solo su un database di prova
cd Themes/Meetup && npm run audit:fo                                      # tutte le pagine, chiaro, scuro, 320 px
npx lighthouse http://laravelpizza.local/it/auth/login                    # con Apache, non con artisan serve
cd ../.. && vendor/bin/pest Modules/Meetup/tests/Feature/FrontOfficeLiveAuditTest.php
```

`artisan serve` non applica `.htaccess`: compressione, cache e intestazioni si vedono solo con Apache o nginx.

## Conoscenza e confidenza

| Aspetto | Valore |
|---|---:|
| Conoscenza del front office | 90% |
| Confidenza sui problemi corretti (rimisurati) | 95% |
| Confidenza sulle prestazioni reali (solo laboratorio) | 70% |
| Copertura con lettori di schermo veri (non provati: servono NVDA e VoiceOver) | 30% |
| Traduzioni de/es/fr/ru (scritte da un modello, non riviste da madrelingua) | 75% |
