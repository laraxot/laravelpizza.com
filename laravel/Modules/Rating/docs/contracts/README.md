---
title: "Contratti — Rating"
type: index
owner: Rating
tags: [contracts, actions, rating, pivot]
created: 2026-11-18
updated: 2026-11-26
qmd: "Rating contract comportamentali valutazioni dati personali policy aggregazioni invarianti RATING-INV"
---

# Contratti — Rating

Un contratto descrive un'operazione di Rating che tocca valutazioni (dati personali di performance) o ne regola l'accesso. Documenta il comportamento **implementato**, difetti compresi (sezione «Limiti noti»).
Standard: [contract-authoring-standard](../../../Xot/docs/contracts/contract-authoring-standard.md); governance: [ADR 0012](../../../Xot/docs/adr/0012-behavioral-contract-governance.md); regola: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md).

Leggili prima di toccare le Action di aggregazione, la scrittura dei voti nel trait `HasRatingsTrait` o la convenzione `user_id` nullo = opzione dell'[ADR 0002](../adr/0002-rating-morph-options-and-votes-same-pivot.md).
Provare una promessa: `cd laravel && vendor/bin/pest Modules/Rating/tests --group=<ID>`. Registro dei file: [index.md](../index.md).

## Formato

Per le Action: frontmatter `type: contract` e `action: "Modules\\Rating\\Actions\\..."`, sezioni `## Input`, `## Output`, `## Invarianti`, `## Effetti collaterali`, `## Errori`, `## Non fa`. Per la policy: `type: policy-contract` e `contract: <FQCN>` (standard, sezione «Contratti non-Action»). Invarianti con ID `RATING-<AREA>-INV-<N>` e test Pest con `->group('<ID>')`. Registro: INDEX.md.

I contratti di **module_rating_fila5** restano accanto alle Action, interfacce o superfici di questo package; root e Xot definiscono lo standard, non copiano le promesse. Un contratto comportamentale esplicita **Input, Output, Invarianti, Effetti collaterali, Errori, Non fa**; ogni ID di invariante punta a un group Pest effettivo oppure segnala `non dimostrata`. Se esiste la classe, il docblock deve rimandare al file con `@contract` e `@see`; per temi senza classi PHP non inventare Action/contratti.

- [Standard Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md) · [runbook ECC/Second Brain](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md).
- **BMAD**: prima di cambiare una promessa, fissa nella story owner scope, esclusioni, evidenza e approvazioni richieste.
- **ECC**: i marker di merge rendono invalido l'indice; citare una suite non significa averla eseguita. Distingui `pass`, `fail`, `non eseguito` e registra il debito in [rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
