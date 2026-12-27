---
title: "ADR del modulo AI"
type: index
tags: [adr, decisioni, ai]
created: 2026-11-18
updated: 2026-12-08
qmd: "AI ADR governance PHPStan gate"
issues:
  - "https://github.com/laraxot/module_ai_fila5/issues/32"
discussions:
  - "https://github.com/laraxot/module_ai_fila5/discussions/24"
---

# ADR del modulo AI

Il **perche'** delle scelte di questo pacchetto: una decisione per file, con le alternative scartate.
Il nome del file e' `NNNN-argomento.md` (numero di decisione, niente date: la data sta nella frontmatter).

## Formato

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: accepted | proposed | rejected | deprecated | superseded   # se superseded: superseded_by
created: AAAA-MM-GG
updated: AAAA-MM-GG
module: AI
decision-makers: <chi decide>
issues: []
---

# ADR: <decisione>

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (2-3 frasi) e la domanda a cui risponde.

## Driver della decisione
Le forze che pesano: norme, misure, vincoli tecnici, incidenti.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non e' stata scelta.

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.

## Conferma
Come si controlla che il codice rispetti la decisione: un test (percorso), un comando eseguibile da `laravel/` o una regola
di review. Se oggi non esiste nulla di automatico: «Nessuna conferma automatica oggi; proposta: ...».
```

Se il codice di oggi contraddice la decisione, si aggiunge `## Stato attuale` con cio' che fa davvero (file e riga). Il test
`Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` impone le intestazioni in italiano.

## Gate PHPStan

Per il modulo AI vale anche [0005 — Gate PHPStan immutabile e obbligatorio](0005-phpstan-gate-immutabile.md): al livello configurato
il report deve avere zero errori prima di chiudere il lavoro. L'agente non modifica baseline, ignore o `phpstan.neon` per ottenere un
report verde; corregge invece le cause nel codice oppure lascia il lavoro aperto.

## Decisioni

- [0001 — L'AI propone, una persona conferma, un handler del dominio esegue](0001-ai-proposes-human-confirms.md) — `accepted`: l'AI crea una `AiActionProposal`, la esegue solo `ConfirmAiActionProposalAction` tramite il registry di handler del dominio.
- [0002 — L'assistente chiede la risposta a piu' fornitori in cascata, solo modelli gratuiti](0002-assistant-provider-cascade.md) — `accepted`: Groq, poi OpenRouter, poi OpenAI; l'ultimo tentativo ignora `free_models_only` (`## Stato attuale`).
- [0003 — Gli id utente nelle tabelle AI sono stringhe da 36 caratteri](0003-user-ids-are-strings.md) — `accepted`: cinque colonne `string(36)` al posto di interi, per non troncare gli UUID a 0.
- [0004 — PHPStan a zero errori: mai saltare le segnalazioni](0004-phpstan-zero-errori.md) — `accepted`: le segnalazioni PHPStan non si saltano né si zittiscono con ignore, baseline o `@var` aggiunti solo per il report.
- [0005 — Gate PHPStan immutabile e obbligatorio](0005-phpstan-gate-immutabile.md) — `accepted`: zero errori al livello configurato, nessuna soppressione o modifica della configurazione per eludere il gate.
- [Scope modulo AI](0006-module-scope.md) — `accepted` (2026-11-27): solo Action di dominio AI; nessun effetto sul prezzo degli ordini del ristorante senza un contratto di Restaurant.

## Stato di copertura (2026-11-26)

- 3 decisioni (0001, 0002, 0003; il conteggio non include 0004, 0005 e `0006-module-scope.md`), tutte con le sei sezioni in italiano, `decision-makers` e `Conferma`; 0001 e 0002 hanno anche `## Stato attuale`.
- Conferma con un test indicato: 0001 (group `AI-CONFIRM-INV-3`/`INV-4`, registry), 0002 (`RequestAssistantCompletionActionTest`, 4 test, solo
  per l'ordine e i passaggi di mano), 0003 (`UserIdColumnsAcceptUuidTest`, schema). Non rieseguiti in questa revisione.
- Senza conferma automatica: lo stato di partenza `pending` (0001), `free_models_only` per modelli a pagamento (0002), `(int)` sugli
  id utente nelle Action (0003).
- Il codice contraddice due volte la lettera degli ADR: nessun controllo di stato nelle Action di conferma/annullamento (0001) e
  l'ultimo tentativo OpenAI a pagamento (0002). Decisioni umane aperte, vedi gli ADR.
- Il documento `docs/deferred-operator-assistant-agent.md`, citato da 0001, e' stato cancellato dal commit `2471438` del repository del modulo.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/AI** (repository Git `module_ai_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. I contratti AI esistenti documentano Action con provider esterni, dati personali e invarianti ancora non dimostrate; non inferire che la prospezione clienti sia implementata solo perché la documentazione esiste.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [Architecture Decision Records — AI](index.md) — active
