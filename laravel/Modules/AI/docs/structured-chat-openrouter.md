---
title: "AI — client agnostico per risposte JSON (OpenRouter, Groq) e proposte con conferma umana"
type: concept
module: AI
tags: [ai, openrouter, groq, structured-output, json-schema, web-search, human-in-the-loop, proposals]
created: 2026-11-17
updated: 2026-11-17
issues: [241]
related:
  - ../../Predict/docs/ai-daily-market.md
  - ../../Predict/docs/manuale/12-mercato-del-giorno-ai.md
---

# Client agnostico per risposte JSON + proposte con conferma umana

Il modulo AI è usato da più progetti: **non contiene logica di dominio**. Offre due mattoni:

1. `RequestStructuredChatAction` — chiede a un modello una risposta JSON conforme a uno schema.
2. `AiActionProposal` + `AiActionHandlerRegistry` — l'AI *propone* un'azione, un umano la *conferma*,
   un handler registrato dal modulo di dominio la *esegue*.

## 1. `RequestStructuredChatAction`

```php
$result = app(RequestStructuredChatAction::class)->execute(new StructuredChatRequestData(
    system: 'Rispondi solo in JSON.',
    user: 'Chi ha vinto la gara di ieri?',
    schemaName: 'race_result',
    schema: ['type' => 'object', 'additionalProperties' => false,
             'required' => ['winner'], 'properties' => ['winner' => ['type' => 'string']]],
    webSearch: true,          // fonti in $result->citations
    temperature: 0.1,
));
$result->data;       // array<string, mixed> già decodificato e validato (chiavi required presenti)
$result->model;      // modello che ha risposto davvero (con le riserve può non essere il primo)
$result->citations;  // list<array{url, title}> senza doppioni
$result->usage;      // token
```

Difese per la produzione (API OpenAI-compatibile, predefinita OpenRouter):

| Difesa | Come |
|---|---|
| Output aderente allo schema | `response_format: json_schema` con `strict: true` + `provider.require_parameters: true` |
| JSON rovinato | plugin `response-healing`; in più si tolgono i recinti ```json |
| Modello non disponibile | `models: [...]` = riserve provate in ordine da OpenRouter |
| Risposta inutilizzabile | *fail-closed*: oggetto obbligatorio e chiavi `required` presenti, altrimenti `AiRequestException` |
| Errori HTTP / rete / chiave mancante | `AiRequestException` con messaggio leggibile, log `warning` |

### Configurazione

I valori arrivano da `config/services.php` → `openrouter` (variabili d'ambiente) e sono letti in
`Modules/AI/config/ai.php`. **Attenzione al prefisso**: il file del modulo si carica come `ai.ai.*`
(es. `config('ai.ai.providers.openrouter.models')`), non `ai.*`.

| Variabile | Default | Note |
|---|---|---|
| `OPENROUTER_API_KEY` | — | obbligatoria; mai nel repository |
| `OPENROUTER_MODEL` | `openai/gpt-6.1-terra,anthropic/claude-sonnet-5.5,deepseek/deepseek-v4.1-flash` | lista separata da virgole; il primo è il preferito |
| `OPENROUTER_BASE_URL` | `https://openrouter.ai/api/v1` | |
| `OPENROUTER_APP_URL` / `OPENROUTER_APP_NAME` | `APP_URL` / `APP_NAME` | header `HTTP-Referer` / `X-Title` |
| `OPENROUTER_TIMEOUT` | 120 | secondi |
| `OPENROUTER_WEB_SEARCH_MODE` | `plugin` | `plugin` = `{id: web}`; `tool` = server tool `openrouter:web_search` |
| `OPENROUTER_WEB_SEARCH_MAX_RESULTS` | 5 | |

### Più provider: OpenRouter + Groq

| Provider | `flavor` | Ricerca web | Modelli predefiniti | Uso |
|---|---|---|---|---|
| `openrouter` | `openrouter` (estensioni: `models`, `provider.require_parameters`, `plugins`) | sì | `OPENROUTER_MODEL` | principale |
| `groq` | `openai` (solo campi standard, un modello per chiamata, riserve in ordine) | no | `openai/gpt-oss-120b,qwen/qwen3.8-27b` (structured outputs *strict*) | riserva, molto veloce |

- Ordine: `AI_PROVIDER` (default `openrouter`) poi `AI_FALLBACK_PROVIDERS` (default `groq`), separati da virgola.
- Se un provider fallisce (rete, HTTP, JSON non valido, chiave mancante) si prova il successivo; l'errore finale li elenca tutti.
- **Ricerca web**: con `webSearch: true` si usano solo i provider che la offrono (fail-closed sui fatti). Con
  `webSearchRequired: false` la ricerca è solo un aiuto e anche Groq può rispondere (es. articolo del risultato quando
  le fonti sono già verificate).
- Groq *strict*: ogni proprietà deve stare in `required` e ogni oggetto avere `additionalProperties: false`.
- `StructuredChatRequestData::$provider` forza un solo provider (nessuna riserva).
- `isAvailable($request)`: true se almeno un provider della catena ha la chiave. Serve al chiamante per scegliere
  un ripiego senza fare (e registrare) una chiamata destinata a fallire.

Variabili Groq: `GROQ_API_KEY`, `GROQ_MODEL`, `GROQ_BASE_URL` (default `https://api.groq.com/openai/v1`), `GROQ_TIMEOUT`.
Fonte: [Groq — Structured Outputs](https://console.groq.com/docs/structured-outputs) (i sistemi `groq/compound` con
ricerca web sono stati dismessi il 21/09/2026).

Un altro provider compatibile si aggiunge in `ai.ai.providers.<nome>` (con `flavor` e `web_search`).

### Riserva gratuita: estratti di Wikipedia (`ai.ai.grounding`)

Se la richiesta vuole la ricerca web ma nessun provider riesce a farla (nessuno la offre, credito finito = 402,
errore), `RequestStructuredChatAction` non si arrende subito:

1. un modello propone 2-4 ricerche (oppure si usano `StructuredChatRequestData::$searchQueries`);
2. `SearchWikipediaAction` prende le introduzioni delle pagine più pertinenti (it, en): **una chiamata per ricerca**
   (`generator=search` + `prop=extracts`), User-Agent con contatto, al 429 riprova al massimo 3 volte (`Retry-After`, max 3 s);
3. gli estratti finiscono nel prompt con l'istruzione di usare solo quelli; risponde **qualsiasi** provider (anche Groq);
4. il risultato ha `grounding = 'wikipedia'`, `citations` = pagine usate, `evidence` = estratti (per i controlli del chiamante).

Nessun estratto: `AiRequestException` (fail-closed). Con la ricerca web riuscita `grounding = 'web'`.
Variabili: `AI_GROUNDING` (default true), `AI_GROUNDING_LANGUAGES` (`it,en`), `AI_GROUNDING_USER_AGENT`
(nome/versione e un contatto, come chiede Wikimedia). Chi chiama decide quanto fidarsi: Predict crea il mercato del
giorno in **bozza** e controlla che i nomi della domanda compaiano negli estratti.

Nota sull'ambiente di sviluppo cloud: l'indirizzo in uscita è condiviso e Wikimedia risponde spesso 429; su un server
con indirizzo proprio non succede con poche ricerche al giorno.

### Modelli gratuiti

Provati con chiamate vere il 17/11/2026:

| Provider | Modelli | Schema JSON | Ricerca web |
|---|---|---|---|
| OpenRouter | `openrouter/free` (sceglie lui un modello gratuito), `baidu/ernie-5.5-flash-preview:free`, `nvidia/nemotron-3.5-super-vl:free` | sì | **no**: il plugin `web` costa anche con i modelli gratuiti (402 senza credito) |
| Groq | `openai/gpt-oss-120b`, `qwen/qwen3.8-27b` (piano gratuito, con limiti di richieste) | sì | no |

Senza ricerca web i modelli rispondono "a memoria" e sbagliano i fatti recenti (in prova un modello gratuito ha dato
Lucio Corsi come vincitore di Sanremo 2025, che invece ha vinto Olly). Per questo mercato del giorno e proposte di
risultato restano fail-closed: senza ricerca web non partono. Con i soli modelli gratuiti funziona l'articolo del
risultato quando le fonti sono già verificate (proposta confermata o fonte di risoluzione con URL).

## 2. Proposte con conferma umana

```
codice di dominio ──CreateAiActionProposalAction──► AiActionProposal (pending)
admin ──Conferma──► ConfirmAiActionProposalAction ──► handler registrato ──► executed | failed
admin ──Rifiuta──►  CancelAiActionProposalAction  ──► cancelled ("Rifiutata")
```

- `ai_thread_id` e `proposed_by_user_id` sono **nullable**: una proposta può nascere da un job di sistema.
- Gli id utente sono `string(36)`: valgono sia id numerici sia UUID.
- **Esecuzione una sola volta**: pending → confirmed è un `UPDATE … WHERE status = 'pending'`;
  doppio clic o due admin insieme → un'unica esecuzione. Il rifiuto tocca solo proposte in attesa.
- Pannello `/ai/admin` → *Da confermare → Proposte dell'AI*: niente creazione/modifica a mano
  (è il registro delle decisioni), badge con le proposte in attesa, pulsanti Conferma/Rifiuta in
  elenco e nel dettaglio. Ruolo: `ai::admin` (o `super-admin`).

### Registrare un handler (nel modulo di dominio)

```php
final class ResolveMarketProposalHandler implements AiActionHandlerContract, AiActionHandlerLabelContract
{
    public function type(): string { return 'predict.resolve_market'; }
    public function label(): string { return trans_string('predict::ai.proposal.type_resolve'); } // facoltativo
    public function handle(AiActionProposal $proposal): array { /* … */ return ['ok' => true]; }
}

// ServiceProvider::boot()
$this->callAfterResolving(AiActionHandlerRegistry::class,
    fn (AiActionHandlerRegistry $r) => $r->register(new ResolveMarketProposalHandler));
```

`AiActionHandlerLabelContract` è facoltativo: senza, il pannello mostra la chiave `type`.

### Convenzione del payload (mostrata nel dettaglio)

| Chiave | Tipo | Uso |
|---|---|---|
| `explanation` | string | "Spiegazione" (nascosta se già contenuta nell'anteprima) |
| `sources` | list<{url, title}> | "Fonti consultate", link `http(s)` aperti in nuova scheda; testo escapato |

## Test

- `tests/Unit/Actions/Chat/RequestStructuredChatActionTest.php` — richiesta, riserve, web search, fail-closed (Http::fake).
- `tests/Feature/AiActionProposalDecisionTest.php` — esecuzione unica, rifiuto, etichetta del tipo.

```bash
./vendor/bin/pest Modules/AI/tests/Unit/Actions/Chat Modules/AI/tests/Feature/AiActionProposalDecisionTest.php \
  --bootstrap=Modules/AI/tests/Pest.php
```

## Impostazioni delle chiamate dirette (legacy)

`MakeAIRequestAction`, `AIService` e `ContextCompressorAction` chiamano direttamente un'API compatibile OpenAI.
Modello, temperatura, endpoint, timeout e tentativi si leggono da `AIConfigData` (pannello AI → Impostazioni,
file del tenant): nessun nome di modello è scritto nel codice.

## Agnosticità (issue #242)

Il codice di previsioni che stava qui (`GeneratePredictionsAction`, `Actions/Predict/*`, `Actions/Prediction/*`,
`PredictionData`, `OpenAiPredictionMapper`) è stato spostato in Predict e i file sono rinominati `.bak`.
Resta specifico di un dominio solo il prompt "ticket per amministrazioni pubbliche" di `AIService`/`MakeAIRequestAction`
(usato da altri progetti): da spostare nel modulo che gestisce i ticket.
