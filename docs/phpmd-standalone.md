# PHPMD — Installazione Standalone

**Versione**: PHPMD 3.0 (in `laravel/tools/phpmd.phar`); PHPInsights 2.14 in `laravel/tools/phpinsights/` (fuori dal `composer.json` del progetto)
**Stato**: ✅ Installato

---

## Perché Standalone?

PHPMD (PHP Mess Detector) può avere dipendenze che confliggono con il core di Laravel o altri pacchetti. L'uso della versione `.phar` garantisce un ambiente di esecuzione pulito e privo di effetti collaterali sulle dipendenze del progetto.

---

## Utilizzo

```bash
# Versione
php tools/phpmd.phar --version

# Analisi di un modulo (usando il wrapper)
bash tools/phpmd.sh Modules/Rating/app text codesize,unusedcode,naming

# Analisi con ruleset specifico
bash tools/phpmd.sh Modules/Rating/app text phpmd.ruleset.xml
```

---

## PHPInsights standalone

PHPInsights non ha un `.phar`: si installa con le sue dipendenze in una cartella propria, esclusa da git, così le sue versioni di PHP_CodeSniffer e simili non entrano nel progetto.

```bash
cd laravel/tools && mkdir -p phpinsights && cd phpinsights && echo '{}' > composer.json
composer config --no-plugins allow-plugins.dealerdirect/phpcodesniffer-composer-installer true
composer require nunomaduro/phpinsights
# uso, da laravel/
php tools/phpinsights/vendor/bin/phpinsights analyse app/Providers --no-interaction
```

Se PHPInsights avvia processi PHP figli con un binario diverso da quello di sistema (per esempio un PHP portatile), passare la configurazione con `PHPRC=/percorso/php.ini`, altrimenti mancano estensioni come SimpleXML.

## Download di PHPMD

```bash
curl -fsSL -o laravel/tools/phpmd.phar https://github.com/phpmd/phpmd/releases/latest/download/phpmd.phar
```

## Struttura

```
laravel/
├── tools/
│   ├── phpmd.sh          # Wrapper script
│   └── phpmd.phar        # Eseguibile standalone
```

---

## Aggiornamento

```bash
curl -L https://phpmd.org/static/latest/phpmd.phar -o tools/phpmd.phar
chmod +x tools/phpmd.phar
```

---

## Per altri Agenti AI

> [!IMPORTANT]
> Quando devi eseguire PHPMD:
> - **Usa**: `bash tools/phpmd.sh` o `php tools/phpmd.phar`
> - **NON usare**: `./vendor/bin/phpmd`
> - **NON aggiungere**: `phpmd/phpmd` nel `composer.json` principale se vuoi evitare conflitti.

## Riferimenti

- [PHPMD Official Site](https://phpmd.org/)
- [PHPMD Rules](https://phpmd.org/rules/index.html)
