---
title: "Audit del back office: permessi, utenti, registro, prestazioni"
type: audit
area: back-office
issue: 627
created: 2026-12-28
updated: 2026-12-28
---

# Audit del back office: permessi, utenti, registro, prestazioni

I due audit precedenti ([ui-ux-back-office.md](ui-ux-back-office.md), [pagine interne](ui-ux-back-office-pagine-interne.md)) guardavano aspetto e uso. Questo guarda **chi può fare che cosa**, cosa resta scritto e quanto regge con molti dati. Pannelli accesi (PHP 8.4, MySQL 8, 2.000 utenti, 125 eventi, uno con 400 iscritti). Story: [7-18](../stories/7-18-audit-back-office-sicurezza.md), issue #627.

## Quali audit e perché

| Audit | Fonte seguita | Come |
|---|---|---|
| Permessi di pannelli, risorse, azioni multiple, pagine e widget | [OWASP Top 10:2025](https://top10.owasp.org/2025/0x00_2025-Introduction/) A01, [sicurezza in Filament 5](https://filamentphp.com/docs/5.x/advanced/security) | elenco di tutte le risorse e delle policy; prove con ruoli `user::admin` e `{modulo}::operator` |
| Caricamenti, HTML non filtrato, dati esposti, dipendenze | [le 5 categorie di controllo per app Filament](https://filamentphp.com/insights/danharrin-audit-your-filament-apps-security-with-blueprint) | lettura del codice, `composer audit --locked` |
| Autenticazione e password | OWASP A07, [ASVS 5](https://github.com/OWASP/ASVS) | prove con Livewire su creazione, modifica e cambio password |
| Tracce delle azioni | OWASP A09 | cosa scrive il registro attività per ogni operazione |
| Riproducibilità delle dipendenze | OWASP A03 | `composer install` su una copia nuova |
| Accessibilità | WCAG 2.2 AA | axe-core su 82 pagine da super-admin |
| Prestazioni | query ripetute, tempi, memoria | conteggio delle query per pagina |

## Problemi trovati

| # | Gravità | Problema | Stato |
|---|---|---|---|
| 1 | Critica | `user::admin` poteva darsi il ruolo `super-admin`, dal modulo utente (provato) o modificando ruoli e permessi | **corretto** |
| 2 | Alta | `is_active` non era controllato da nessuna parte: un utente "non attivo" entrava ovunque (provato) | **corretto** |
| 3 | Alta | "Disattiva" cancellava l'utente per sempre, e il testo prometteva un cestino che non esiste | **corretto**: disattiva davvero, con "Riattiva" |
| 4 | Alta | Un amministratore poteva impostare una password di un carattere (provato) | **corretto** |
| 5 | Media | Ruoli `{modulo}::operator` senza limiti in Notify, Job e parti di User e Cms: policy vuote o assenti, che Filament legge come "consentito"; `deleteAny` mancante in sei moduli; errore 500 dove il permesso non esisteva | **corretto** |
| 6 | Media | Modulo Gdpr: amministratore chi aveva una certa email, non chi aveva il ruolo | **corretto** |
| 7 | Media | Metadati del sito, tema e widget che lanciano comandi sul server aperti a chiunque entrasse nel pannello | **corretto**: solo super-admin |
| 8 | Media | HTML non filtrato nell'indirizzo di Geo e nelle anteprime di Notify; allegati Cms di qualunque tipo, SVG negli allegati di Notify | **corretto** |
| 9 | Media | Nessuna traccia di ruoli, password, disattivazioni, eliminazione di utenti ed eventi | **corretto**: registro `user-administration` e `event` |
| 10 | Media | Su una copia nuova `composer install` ignorava il lockfile (34 pacchetti diversi): CI e produzione su versioni non dichiarate | **corretto** in CI, `composer setup` e [runbook](../deploy/runbook.md) |
| 11 | Bassa | Notifica in errore 500 quando l'id del destinatario sembra un numero enorme (`96e9…`): era anche un test instabile | **corretto** |
| 12 | Bassa | Menu "⋮" dentro il menu "⋮" sulla riga degli utenti; modulo utente in inglese | **corretto** |
| 13 | Media | Nessuna verifica in due passaggi. Quella di Filament copre solo il login dei pannelli, e il login del sito la aggirerebbe | **aperto**, decisione di prodotto |
| 14 | Media | Password scaduta e password temporanea non applicate: `PasswordExpiryMiddleware` non è registrato | **aperto** |
| 15 | Bassa | `user::admin` assegna i ruoli degli altri moduli e vede le schede collegate a un super-admin | **aperto**, da decidere |
| 16 | Bassa | `activity::admin` può eliminare righe del registro | **aperto**: meglio solo pulizia per età |
| 17 | Bassa | Pagine "Aspetto" di User e Cms senza salvataggio | **aperto**: finire o togliere |
| 18 | Bassa | Accessibilità: link vuoti nelle celle senza testo, contrasto del pulsante "bozza" (2,6:1), nome del pulsante filtri (Filament) | **aperto** |
| 19 | Bassa | `tecnickcom/tcpdf` con un avviso noto, bloccata da `html2pdf` | già mitigato (story [7-15](../stories/7-15-qualita-test-e-dipendenze.md)) |

Regole nate da qui: [autorizzazioni dei pannelli](../../laravel/Modules/Xot/docs/panel-authorization.md) e [gestione degli utenti](../../laravel/Modules/User/docs/user-administration-security.md).

## Verificato e a posto

- 82 pagine aperte da super-admin dopo le correzioni: tutte 200, nessun errore JavaScript.
- Prestazioni: al massimo 24 query per pagina (di solito 8-17), 150-350 ms, memoria sotto 30 MB, nessuna query ripetuta per riga. La modifica di un evento con 400 iscritti si apre in meno di un secondo.
- Organizzatori limitati ai propri eventi, anche con l'indirizzo scritto a mano (story [7-12](../stories/7-12-back-office-relatori-sponsor-sedi.md)).

## Come rifarlo

`cd laravel && vendor/bin/pest Modules/Meetup/tests/Feature/Admin/BackOfficeSecurityTest.php`: 32 prove, nella suite che blocca la CI. Una risorsa nuova senza policy completa la fa fallire.

## Prima di pubblicare in produzione

Gli utenti già segnati come non attivi resteranno fuori. Controllare: `SELECT email FROM users WHERE is_active = 0;`

I moduli sono condivisi con altri progetti: le correzioni vanno riportate nei repository `module_*_fila5` (#622), altrimenti la prossima sincronizzazione le cancella.

## Conoscenza e confidenza

| Area | Conoscenza | Confidenza |
|---|---:|---:|
| Permessi di pannelli e risorse | 90% | 90% |
| Gestione degli utenti | 90% | 90% |
| Schede collegate (relation manager) dei pannelli tecnici | 60% | 70% |
| HTML e caricamenti nei pannelli | 80% | 85% |
| Prestazioni | 80% | 85% |
| Accessibilità | 75% | 85% |
| **Complessiva** | **~80%** | **~85%** |

Non verificato: ruoli e configurazione reali di produzione, lettori di schermo veri.
