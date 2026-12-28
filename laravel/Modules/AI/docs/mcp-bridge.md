---
title: "MCP nei moduli"
type: concept
module: AI
status: active
created: 2026-11-19
updated: 2026-11-19
related: [../../Predict/docs/mcp-server.md]
---

# MCP nei moduli

Il modulo AI fornisce la base comune per esporre un modulo ai client MCP con `laravel/mcp`; il modulo resta
agnostico, i server e i tool di dominio stanno nei moduli che li usano.

- `Modules\AI\Mcp\Tools\XotBaseMcpTool`: base dei tool, con `user()` / `userId()` dall'utente del token.
- `routes/ai.php` di un modulo viene caricato da `XotBaseRouteServiceProvider::mapAiRoutes()` (solo se
  `laravel/mcp` e' installato). Ogni server dichiara i suoi middleware (`auth:api`, `throttle`).
- Regola: un tool valida, chiama la Action del modulo e formatta la risposta. Nessuna regola di business nel tool.

Esempio d'uso: [Predict](../../Predict/docs/mcp-server.md).

## Agente in chat sugli stessi tool

- `Actions\Agent\InvokeMcpToolAction`: esegue un tool MCP nel processo (stesso `handle()` e validazione);
  `needsApproval()` = ne' read-only ne' idempotente.
- `Actions\Agent\RequestToolCompletionAction`: "chat completions" con tool (formato OpenAI) sui provider di `ai.ai.providers`.
- `Actions\Agent\RunMcpAgentTurnAction`: il turno (max 6 passi); i tool che cambiano dati diventano una
  `AiActionProposal` di tipo `mcp_tool`; `resume()` riprende dopo Conferma/Annulla.
- `Adapters\Handlers\McpToolProposalHandler`: esegue la proposta confermata, solo per chi l'ha fatta.
