# Runbook di rilascio e operatività — LaravelPizza

Procedura per mettere in produzione `laraxot/laravelpizza.com` e tenerlo in salute.

**Provata da zero il 3/12/2026** (issue #606): clone pulito, `composer install --no-dev`, `.env` di produzione con `APP_URL=https://laravelpizza.com`, database MySQL vuoti, HTTPS davanti con un proxy. Registrazione, iscrizione a un evento, email (verifica, conferma con `.ics`, promemoria, contatti, reset password), pannelli, MCP, scheduler, manutenzione e controlli di salute funzionano. La prova ha trovato e fatto correggere quattro problemi che in sviluppo non si vedevano (§12). I punti marcati **da verificare in produzione** dipendono dal server reale.

## 1. Requisiti del server

| Componente | Versione / nota |
|---|---|
| PHP | 8.4 con `pdo_mysql`, `mbstring`, `intl`, `gd`, `zip`, `bcmath`, `opcache` |
| MySQL / MariaDB | MySQL 8.0+ — **due database**: dati (`DB_DATABASE`) e utenti (`DB_DATABASE_USER`) |
| Node | 22 (solo se si ricompila il tema sul server; gli asset compilati sono già nel repository) |
| Web server | document root = **`public_html/`** (non `laravel/public`); deve seguire i symlink (`public_html/themes/<Tema>`, `public_html/assets/<modulo>`). Apache: `mod_rewrite`, `mod_headers`, `mod_deflate` (o `mod_brotli`); nginx: regole in `docs/seo-marketing/performance.md` |
| HTTPS | obbligatorio: `public_html/.htaccess` porta `http://` e `www.` su `https://laravelpizza.com` (301) e manda le intestazioni di sicurezza (HSTS, nosniff, frame, referrer) |
| Cron | `* * * * * cd /percorso/laravel && php artisan schedule:run >> /dev/null 2>&1` |
| Coda | un worker permanente (supervisor o systemd), vedi §5 |

## 2. Configurazione (`laravel/.env`)

Partire da `laravel/.env.example`. Valori obbligatori in produzione:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://laravelpizza.com        # determina il tenant: config/com/laravelpizza -> local/laravelpizza (symlink)
# APP_URL decide anche i nomi ammessi: un Host diverso (o l'IP) riceve 400, quindi health check con il nome del sito
APP_KEY=                                # php artisan key:generate --force (una volta sola)

DB_CONNECTION=mysql
DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
DB_DATABASE_USER=...  DB_USERNAME_USER=...  DB_PASSWORD_USER=...

CACHE_STORE=database          # o redis
SESSION_DRIVER=database
QUEUE_CONNECTION=database     # le email partono in coda: senza worker non arrivano

MAIL_MAILER=smtp              # credenziali del provider reale; nel DNS del dominio SPF, DKIM e DMARC del provider,
                              # altrimenti conferme e promemoria finiscono nello spam (da verificare in produzione)
MAIL_FROM_ADDRESS=...  MAIL_FROM_NAME="Laravel Pizza Meetups"
CONTACT_EMAIL=...             # riceve i messaggi della pagina Contatti
HEALTH_NOTIFY_EMAIL=...       # riceve gli avvisi dei controlli di salute

# Assistente AI nel sito (facoltativo): basta una chiave; senza chiavi il pulsante non compare.
GROQ_API_KEY=                 # primo fornitore provato (modelli gratuiti)
OPENROUTER_API_KEY=           # alternativa, modelli ":free"
```

Valori da considerare in produzione:

```dotenv
LOG_LEVEL=warning             # debug riempie il disco
LOG_STACK=daily               # un file al giorno, ruotato (già il default di .env.example)
LOG_DAILY_DAYS=14             # giorni di log conservati
TRUSTED_PROXIES=              # solo se HTTPS termina su un proxy (Cloudflare, bilanciatore): i suoi IP, separati da virgola,
                              # oppure * se l'app è raggiungibile solo dal proxy. Serve per l'IP reale dei visitatori
                              # (limite ai tentativi di accesso). Vuoto = nessun proxy.
```

Automatici con `APP_URL` in `https`, senza altre variabili: link e asset sempre `https` (anche dietro un proxy che parla http), cookie di sessione `Secure`. `ASSET_URL` e `SESSION_SECURE_COOKIE` servono solo per forzare un valore diverso.

**Il dominio decide la configurazione** (modulo Tenant): `laravelpizza.com` e `www.laravelpizza.com` leggono `laravel/config/com/laravelpizza`, che è un symlink (tracciato da git) a `local/laravelpizza`. Un dominio nuovo, per esempio uno staging `staging.laravelpizza.com`, funziona da solo (ricade su `com/laravelpizza`); un dominio diverso richiede il suo symlink, altrimenti il sito usa la configurazione `localhost` e tutte le pagine CMS rispondono 404.

Mai committare `.env`. I file `.env.*` presenti nel repository sono solo per sviluppo e test: la chiave di `.env.latest` è stata tolta; se in passato è stata usata su un server, **rigenerarla** (`php artisan key:generate --force`) invalida sessioni e dati cifrati con la vecchia.

## 3. Primo rilascio

```bash
git clone git@github.com:laraxot/laravelpizza.com.git && cd laravelpizza.com/laravel
git checkout dev            # o il ramo di rilascio
cp .env.example .env        # poi completare .env (§2) PRIMA di composer: i suoi script avviano l'app
composer install --no-dev --no-plugins --no-scripts --no-autoloader   # solo al primo install: vedi sotto
composer install --no-dev --optimize-autoloader   # esegue anche package:discover e filament:upgrade (asset Filament in public_html)
php artisan key:generate --force
php artisan migrate --force # database vuoti: crea tutte le tabelle (223 migrazioni il 3/12/2026)
php artisan storage:link    # public_html/storage -> storage/app/public (copertine degli eventi)
php artisan passport:keys   # chiavi OAuth per API e server MCP: senza, /api/mcp risponde 500
php artisan passport:client --personal --name="Laravel Pizza MCP" --provider=users --no-interaction
php artisan optimize        # config, route, view, eventi in cache
```

**Perché due `composer install`.** Quando `vendor/` è vuota, `composer-merge-plugin` si installa insieme al resto e subito dopo ricalcola le dipendenze: riscrive `composer.lock` e installa versioni diverse da quelle provate (34 pacchetti il 28/12/2026). Il primo passaggio senza plugin installa le versioni del lockfile, il secondo completa autoloader e script. Controllo: `git status --short composer.lock` non deve mostrare nulla. Nei rilasci successivi basta un solo install.

**Primo amministratore.** Registrarsi dal sito (`/it/auth/register`), poi:

```bash
php artisan user:super-admin email@dell.amministratore
```

Assegna `super-admin` (pannello `/admin`) e il ruolo di amministratore di ogni modulo, compreso `meetup::admin` (pannello `/meetup/admin`). Gli organizzatori successivi li nomina l'amministratore dal pannello (manuale utente, capitolo 4).

**Da verificare in produzione prima del primo `migrate` su un database esistente** (audit D-10b):
`SHOW COLUMNS FROM profiles;` sui due database. La migrazione `2026_10_16_000001_fix_profiles_id_autoincrement` converte `profiles.id` in auto-increment **solo se la tabella è vuota**; con dati presenti non tocca nulla e va valutata a mano.

## 4. Rilasci successivi

```bash
php artisan down --render="errors::503" --retry=60
git pull --ff-only
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
php artisan queue:restart     # i worker ricaricano il codice nuovo
php artisan up
```

Il tema compilato (`laravel/Themes/Meetup/public`) è nel repository; `public_html/themes/Meetup` è un **symlink** a quella cartella (tracciato da git). Se si modifica CSS/JS: `cd laravel/Themes/Meetup && npm ci && npm run build`, poi commit dei file generati. Non serve alcuna copia.

## 5. Processi in background

**Worker della coda** (email di conferma, promemoria, contatti, avvisi). Esempio supervisor:

```ini
[program:laravelpizza-worker]
command=php /percorso/laravel/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
stopwaitsecs=3600
stdout_logfile=/percorso/laravel/storage/logs/worker.log
```

**Hosting condiviso senza supervisor** (Hostinger e simili): il worker si avvia dal cron ogni minuto e si ferma da solo quando la coda è vuota:

```cron
* * * * * cd /percorso/laravel && php artisan queue:work --stop-when-empty --tries=3 --max-time=55 >> /dev/null 2>&1
```

Le email arrivano con al massimo un minuto di ritardo. Senza worker né cron il sito risponde "Messaggio inviato" ma il messaggio resta in coda (verificato il 3/12/2026 con il modulo contatti).

**Scheduler** (cron del §1). Pianificati in `laravel/routes/console.php`:

| Comando | Frequenza | Scopo |
|---|---|---|
| `meetup:send-reminders` | ogni ora | promemoria agli iscritti degli eventi nelle 24 ore successive (una sola volta per iscrizione) |
| `health:check` | ogni minuto | controlli di salute, mail a `HEALTH_NOTIFY_EMAIL` se qualcosa fallisce (max una ogni ora) |
| `health:schedule-check-heartbeat` | ogni minuto | segnala che lo scheduler gira |
| `health:queue-check-heartbeat` | ogni minuto | mette in coda un job di prova: se il worker è fermo da più di 5 minuti `health:check` fallisce (coda ferma) |
| `queue:prune-failed --hours=168` | ogni giorno | toglie i job falliti più vecchi di una settimana (`failed_jobs`) |
| `queue:prune-batches --hours=168` | ogni giorno | toglie i batch conclusi più vecchi di una settimana (`job_batches`) |
| `passport:purge` | ogni giorno | toglie token e codici Passport revocati o scaduti da più di una settimana |
| `activitylog:clean --force` | ogni giorno | toglie il registro attività più vecchio di `delete_records_older_than_days` (365 giorni) |
| `model:prune --model=…AuthenticationLog` | ogni giorno | toglie i log di accesso più vecchi di `user.retention.authentication_log_days` (365 giorni) |

Le sessioni (`SESSION_DRIVER=database`) le pulisce già Laravel (lotteria del session handler). I risultati dei controlli di
salute stanno in cache, non in una tabella: niente da pulire. `auth:clear-resets` non è pianificato perché la tabella
`password_reset_tokens` che legge non esiste in questo progetto (il modulo User usa `password_resets`).

## 6. Monitoraggio

- `GET /up` → 200 se l'applicazione si avvia: per il load balancer o un monitor esterno (UptimeRobot, Better Stack…).
- `php artisan health:list` → ultimo esito di database principale e database utenti (`UserDatabase`), cache, spazio disco (avviso all'80%, errore al 90%), scheduler, coda (`Queue`: job di prova eseguito entro 5 minuti), `APP_DEBUG` spento e ambiente `production`.
- Errori applicativi: `storage/logs/laravel-AAAA-MM-GG.log`, un file al giorno (`LOG_STACK=daily`), conservati `LOG_DAILY_DAYS` giorni (default 14): il disco non si riempie di log. Consigliato collegare un servizio di error tracking (Sentry, Flare) tramite `LOG_STACK` (es. `daily,flare`).

## 7. Backup e ripristino

Ogni notte, conservando almeno 14 giorni, **fuori dal server**:

```bash
mysqldump --single-transaction --routines "$DB_DATABASE"      | gzip > "dati-$(date +%F).sql.gz"
mysqldump --single-transaction --routines "$DB_DATABASE_USER" | gzip > "utenti-$(date +%F).sql.gz"
tar czf "storage-$(date +%F).tgz" -C /percorso/laravel storage/app/public
```

Ripristino (provarlo almeno una volta su uno staging prima di andare in produzione):

```bash
php artisan down
gunzip -c dati-AAAA-MM-GG.sql.gz   | mysql "$DB_DATABASE"
gunzip -c utenti-AAAA-MM-GG.sql.gz | mysql "$DB_DATABASE_USER"
tar xzf storage-AAAA-MM-GG.tgz -C /percorso/laravel
php artisan optimize:clear && php artisan optimize && php artisan up
```

## 8. Rollback

1. `php artisan down`
2. `git checkout <commit precedente>` e `composer install --no-dev --optimize-autoloader`
3. Le migrazioni di questo progetto aggiungono colonne e tabelle senza toglierne: di norma il codice precedente funziona con lo schema nuovo e **non** serve `migrate:rollback`. Se una migrazione ha trasformato dati, ripristinare il backup del §7.
4. `php artisan optimize && php artisan queue:restart && php artisan up`

## 9. Controllo dopo ogni rilascio (5 minuti)

- [ ] `/it` e `/en` si aprono; menu e footer senza link rotti
- [ ] `/it/events` mostra i prossimi eventi, il filtro per città funziona, `/it/events/past` si apre
- [ ] registrazione di un account di prova, iscrizione a un evento, arriva l'email con il file `.ics`
- [ ] `/it/contact`: il messaggio arriva a `CONTACT_EMAIL`
- [ ] `/it/auth/password/reset` con l'email dell'account di prova: arriva il link, la nuova password funziona
- [ ] `/meetup/admin`: elenco eventi, modifica di un evento, scheda Iscritti con "Scarica CSV"
- [ ] `php artisan health:list` tutto OK; `php artisan schedule:list` mostra i comandi della tabella del §5
- [ ] DevTools → Rete: nessuna richiesta a domini terzi al primo caricamento (niente Google Fonts)
- [ ] `curl -s https://laravelpizza.com/.well-known/security.txt`: contatto giusto e `Expires` nel futuro (scade il 27/12/2027, da rinnovare ogni anno in `public_html/.well-known/security.txt`)
- [ ] `curl -s -o /dev/null -w '%{http_code}' -H 'Host: esempio.test' https://laravelpizza.com/it` → non 200 (il sito risponde solo al suo nome)
- [ ] Accessibilità: `cd laravel/Themes/Meetup && BASE_URL=https://laravelpizza.com npm run a11y` → 0 violazioni WCAG 2.2 AA
- [ ] Audit del front office (ospite e loggato, desktop e mobile): `BASE_URL=https://laravelpizza.com USER_EMAIL=... USER_PASSWORD=... npm run audit:fo` → "Nessun problema trovato" (`laravel/Themes/Meetup/docs/front-office-audit.md`)
- [ ] Passport (API e server MCP `/api/mcp`): `php artisan passport:keys` (oppure `PASSPORT_PRIVATE_KEY`/`PASSPORT_PUBLIC_KEY` nell'ambiente) e, una volta, `php artisan passport:client --personal --name="Laravel Pizza MCP" --provider=users`. Senza chiavi ogni richiesta con `auth:api` risponde 500 invece di 401. Verifica: `curl -X POST -H 'Accept: application/json' https://<dominio>/api/mcp` → 401 con `WWW-Authenticate: Bearer` (senza l'intestazione `Accept` risponde 302 verso la pagina di accesso, che è normale per un browser)
- [ ] Assistente AI (solo se è impostata `GROQ_API_KEY` o `OPENROUTER_API_KEY`): il modulo `AI` è attivo in `modules_statuses.json`, `php artisan migrate --force` ha creato `ai_agent_messages` e `ai_agent_runs`; da loggato compare "Chiedi all'assistente" in basso a destra, la domanda "Che meetup ci sono a Bologna?" mostra le schede, "Iscrivimi" chiede conferma prima di iscrivere (`laravel/Modules/Meetup/docs/assistant.md`)
- [ ] Audit del back office (tutte le pagine dei pannelli Filament come super-admin): `PHP_BIN=php ADMIN_EMAIL=... ADMIN_PASSWORD=... npm run audit:bo` → "0 con problemi". In locale, dopo l'audit, ripristinare i file lang (vedi l'intestazione di `scripts/back-office-audit.cjs`)

## 10. Test e CI

- Bloccanti: `vendor/bin/pest --testsuite=Project` (modulo Meetup, che contiene anche i test di app e tema: ogni modulo tiene i suoi test, niente `laravel/tests`), PHPStan livello 10 su `Modules`, Pint, build del tema.
- Informativi: le suite dei moduli Laraxot condivisi (Xot, User, Cms, …), pubblicate nel riepilogo del job CI. Contengono test scritti per altri progetti; vanno sistemate nei rispettivi repository dei moduli.
- Attenzione: in locale alcune suite di Xot eseguono comandi composer sul progetto reale (`storage/framework/composer-home`) e possono riscrivere `vendor/composer/autoload_*`. Lanciarle solo in CI o su una copia; se succede, `composer dump-autoload` ripristina.

## 11. Dopo un sync dei moduli Laraxot condivisi

1. `git grep -nE '^(<<<<<<< |>>>>>>> )'` deve essere vuoto (lo controlla anche `NoMergeConflictMarkersTest`).
2. `composer validate && composer install`, poi PHPStan livello 10 su `Modules` e Pint.
3. Migrare un **database vuoto**, non solo quello locale: un database già migrato nasconde l'ordine sbagliato delle
   migrazioni (è successo con `users` il 18/11/2026).
4. Suite `Project`, `npm run build`, `npm run audit:fo` e `npm run audit:bo`.
5. Le pagine Folio dei moduli non devono usare nomi `@volt(...)` del tema (`UniqueVoltFragmentNamesTest`).

Storia dei problemi trovati: `laravel/Modules/Xot/docs/lessons/module-sync-merge-conflicts.md`.

## 12. Problemi trovati dalla prova di rilascio da zero (3/12/2026)

In sviluppo nessuno si vedeva: il database era già migrato, `APP_URL` era `laravelpizza.local` e non c'era un proxy HTTPS.

| Problema | Effetto in produzione | Correzione |
|---|---|---|
| Nessuna configurazione per il dominio `laravelpizza.com` | tenant `localhost`: **tutte le pagine tranne la home 404** | symlink `config/com/laravelpizza` → `local/laravelpizza` |
| laravel-data leggeva la sua cache dal database all'avvio | su database vuoto **nessun comando artisan partiva**, nemmeno `migrate` | `config/data.php`: cache delle strutture su `file` |
| URL calcolati prima di sapere che il sito è https | dietro un proxy https: CSS/JS dei pannelli e link `http://`, bloccati dal browser | `asset_url` e `URL::forceScheme('https')` da `APP_URL`; `TRUSTED_PROXIES` |
| Chiavi `gdpr::register.benefits.*` tolte dal modulo condiviso | la pagina di registrazione mostrava chiavi grezze | testi nel tema (`pub_theme::auth.register.benefits`) |

Più cookie `Secure` e intestazioni di sicurezza. Test di guardia: `laravel/Modules/Meetup/tests/Feature/App/ProductionReadinessTest.php`.

Per ripetere la prova: clone pulito in una cartella nuova, `.env` di produzione con due database vuoti, i comandi del §3, poi il §9.
