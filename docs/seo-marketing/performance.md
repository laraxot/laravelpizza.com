---
issue: laraxot/laravelpizza.com#584
---

# Compressione, cache e sicurezza sul server

Core Web Vitals (LCP, CLS, INP) contano nel ranking. Il codice fa già la sua parte ([`laravel/Themes/Meetup/docs/seo.md`](../../laravel/Themes/Meetup/docs/seo.md)); il server deve comprimere i testi e tenere in cache gli asset.

## Apache: `public_html/.htaccess`

Già nel repository, attivo se ci sono i moduli (ogni blocco è dentro `IfModule`, senza i moduli non succede nulla):

- `mod_brotli` e `mod_deflate`: comprimono HTML, CSS, JS, JSON, XML, SVG e manifest. Il browser riceve brotli se lo accetta, altrimenti gzip.
- `mod_headers`:
  - CSS, JS e `woff2` sotto `/themes/<Tema>/assets/` hanno l'hash nel nome (Vite): `Cache-Control: public, max-age=31536000, immutable`, un anno;
  - CSS, JS e font di Filament (`/js`, `/css`, `/fonts`) con la versione nell'indirizzo (`?v=5.12.7.0`): un anno. Senza `v` nessuna cache lunga;
  - immagini: 30 giorni.

Apache serve i file `.js` come `text/javascript`: il tipo deve stare nell'elenco della compressione insieme ad `application/javascript`, altrimenti i 260 KB di JavaScript di Filament partono non compressi (era così fino a #626).

Attivare i moduli (Debian/Ubuntu): `a2enmod brotli deflate headers rewrite && systemctl reload apache2`. Su hosting condiviso di solito sono già attivi.

Verifica:

```bash
curl -sI -H 'Accept-Encoding: br,gzip' https://laravelpizza.com/it | grep -i content-encoding
curl -sI https://laravelpizza.com/themes/Meetup/assets/<file>.css | grep -i cache-control
```

## nginx: equivalente

nginx non legge `.htaccess`. Nel blocco `server`:

```nginx
# http e www -> https://laravelpizza.com (un solo indirizzo per Google e per i cookie)
server {
    listen 80;
    listen 443 ssl;
    server_name www.laravelpizza.com;
    # ssl_certificate ... (stesso certificato)
    return 301 https://laravelpizza.com$request_uri;
}
server {
    listen 80;
    server_name laravelpizza.com;
    return 301 https://laravelpizza.com$request_uri;
}

# server principale: listen 443 ssl http2; server_name laravelpizza.com; certificati...
root /percorso/progetto/public_html;
index index.php;

# Sicurezza, come public_html/.htaccess (issue #606)
add_header X-Content-Type-Options "nosniff" always;
add_header X-Frame-Options "SAMEORIGIN" always;
# solo direttive che non toccano gli script: Alpine e Livewire usano script inline (#626)
add_header Content-Security-Policy "frame-ancestors 'self'; base-uri 'self'; object-src 'none'" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Permissions-Policy "camera=(), microphone=(), geolocation=(), payment=()" always;
add_header Strict-Transport-Security "max-age=31536000" always;

gzip on;
gzip_vary on;
gzip_types text/plain text/css text/xml application/xml text/javascript application/javascript application/json image/svg+xml application/manifest+json;
# brotli solo se il modulo ngx_brotli è installato
# brotli on;
# brotli_types text/plain text/css text/xml application/xml text/javascript application/javascript application/json image/svg+xml application/manifest+json;

location ~ ^/themes/[^/]+/assets/.*\.(css|js|woff2)$ {
    # add_header in un location annulla quelli del server: vanno ripetuti, o messi in un file con include
    add_header Cache-Control "public, max-age=31536000, immutable";
    try_files $uri =404;
}

# Filament: la versione è nell'indirizzo (?v=), cambia a ogni aggiornamento
location ~ ^/(js|css|fonts)/.*\.(css|js|woff2)$ {
    set $filament_cache "";
    if ($arg_v) { set $filament_cache "public, max-age=31536000, immutable"; }
    add_header Cache-Control $filament_cache;
    try_files $uri =404;
}

location ~* \.(jpe?g|png|webp|avif|svg|ico)$ {
    add_header Cache-Control "public, max-age=2592000";
    try_files $uri =404;
}

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    fastcgi_pass unix:/run/php/php8.4-fpm.sock;
}
```

`public_html/themes/<Tema>` e `public_html/assets/<modulo>` sono symlink: con nginx serve `disable_symlinks off;`, che è il valore predefinito.

## Perché la cache lunga è sicura

`npm run build` genera nomi nuovi (`site-B6GRVg52.css`) a ogni modifica e il layout li prende dal manifest di Vite. Un file in cache per un anno non viene mai servito vecchio, perché la pagina punta già al nome nuovo. Non vale per le immagini senza hash, che quindi restano in cache 30 giorni.
