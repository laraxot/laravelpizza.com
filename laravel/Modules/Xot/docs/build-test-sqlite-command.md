---
title: "xot:build-test-sqlite"
type: guide
tags: [testing, sqlite, migrazioni, ci]
updated: 2026-12-26
---

# `php artisan xot:build-test-sqlite`

Costruisce il database SQLite condiviso dalle suite che estendono `XotBaseTestCase`
(`Modules/Xot/app/Console/Commands/BuildTestSqliteCommand.php`).

```bash
php artisan xot:build-test-sqlite --path="$PWD/database/test_data.sqlite" --fresh
```

## Cosa fa

1. Punta **ogni** connessione su SQLite (quelle di `config/database.php` più quelle dei moduli). Le connessioni dei moduli
   si ricavano dalle cartelle `Modules/*` (nome in snake_case: `Activity` → `activity`, `UI` → `u_i`) più `user`, non da
   un elenco fisso: prima l'elenco era copiato da altri progetti (`ptv`, `incentivi`, `performance`…).
2. Migra un modulo alla volta; se un modulo fallisce, riprova file per file così una migrazione incompatibile non si porta
   dietro le successive.
3. **Esce con codice 1 se anche una sola migrazione non passa**, elencando modulo e motivo.

## Perché l'uscita con errore

Prima il comando usciva sempre con successo: in CI la migrazione `create_ai_agent_runs_table` falliva su SQLite
(`no such collation sequence: ascii_bin`) e nessuno se ne accorgeva. Una migrazione che non gira su SQLite va resa portabile
(es. charset/collation solo con `isMysqlFamilyDriver()`), non ignorata.

## Prova manuale (26/12/2026)

```bash
php artisan xot:build-test-sqlite --path=/tmp/x.sqlite --fresh   # prima della correzione AI: exit 1, "AI: parziale"
                                                                  # dopo: exit 0
```
