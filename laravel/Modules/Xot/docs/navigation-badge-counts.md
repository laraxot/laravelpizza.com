---
title: "Conteggi dei badge di navigazione: cache, non un file versionato"
type: decision
module: Xot
issue: "laraxot/laravelpizza.com#621"
---

# Conteggi dei badge di navigazione: cache, non un file versionato

`XotBaseResource::getNavigationBadge()` mostra il numero di record accanto a ogni voce di menu dei pannelli. Il
numero lo dà `Actions\ModelClass\CountAction` (e `UpdateCountAction` lo può impostare), tramite
`Models\Traits\InformationSchemaTableCounters` del modello `InformationSchemaTable`.

## Prima

`InformationSchemaTable` è un modello Sushi su `config/<tenant>/database/content/information_schema_tables.json`,
cioè un file **versionato** fra i contenuti del sito. `getModelCount()` faceva `firstOrCreate` + `update`: aprire il
pannello scriveva righe nel file (con `table_schema` = percorso o nome del database della macchina, nel repository
c'erano perfino i percorsi di un altro progetto) e lasciava git sporco. In più il numero, salvato la prima volta,
non veniva più aggiornato (nessuno chiamava `UpdateCountAction`): il badge restava fermo.

## Ora (#621)

- `getModelCount()` = `Cache::remember('xot:model-count:<connessione>:<database>:<tabella>', 300 s, COUNT(*))`;
  `updateModelCount()` = `Cache::put` sulla stessa chiave. Il badge è indietro al massimo di 5 minuti
  (`COUNT_TTL_SECONDS`) e ogni render del menu non fa una `COUNT(*)` per voce.
- Nessuna scrittura nel file del tenant. Nel progetto `information_schema_tables.json` è stato tolto dal repository e
  messo in `config/local/laravelpizza/database/content/.gitignore`: il seeder demo di `InformationSchemaTable`
  (regola "un seeder per modello") può ancora crearlo, ma non entra in git.
- API invariata (`CountAction`, `UpdateCountAction`, `InformationSchemaTable::getModelCount/updateModelCount`).

Guardia: `Modules/Xot/tests/Unit/Actions/ModelClass/CountActionsTest.php`.
