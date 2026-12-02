---
issue: laraxot/laravelpizza.com#584
---

# Compressione e cache sul server

Core Web Vitals (LCP, CLS, INP) contano nel ranking. Il codice fa già la sua parte ([`laravel/Themes/Meetup/docs/seo.md`](../../laravel/Themes/Meetup/docs/seo.md)); il server deve comprimere i testi e tenere in cache gli asset.

## Apache: `public_html/.htaccess`

Già nel repository, attivo se ci sono i moduli (ogni blocco è dentro `IfModule`, senza i moduli non succede nulla):

- `mod_brotli` e `mod_deflate`: comprimono HTML, CSS, JS, JSON, XML, SVG e manifest. Il browser riceve brotli se lo accetta, altrimenti gzip.
- `mod_headers`:
  - CSS, JS e `woff2` sotto `/themes/<Tema>/assets/` hanno l'hash nel nome (Vite): `Cache-Control: public, max-age=31536000, immutable`, un anno;
  - immagini: 30 giorni.

Attivare i moduli (Debian/Ubuntu): `a2enmod brotli deflate headers rewrite && systemctl reload apache2`. Su hosting condiviso di solito sono già attivi.

Verifica:

```bash
curl -sI -H 'Accept-Encoding: br,gzip' https://laravelpizza.com/it | grep -i content-encoding
curl -sI https://laravelpizza.com/themes/Meetup/assets/<file>.css | grep -i cache-control
```

## nginx: equivalente

nginx non legge `.htaccess`. Nel blocco `server`:

```nginx
root /percorso/progetto/public_html;
index index.php;

gzip on;
gzip_vary on;
gzip_types text/plain text/css text/xml application/xml application/javascript application/json image/svg+xml application/manifest+json;
# brotli solo se il modulo ngx_brotli è installato
# brotli on;
# brotli_types text/plain text/css text/xml application/xml application/javascript application/json image/svg+xml application/manifest+json;

location ~ ^/themes/[^/]+/assets/.*\.(css|js|woff2)$ {
    add_header Cache-Control "public, max-age=31536000, immutable";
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
