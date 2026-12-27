---
title: "Topic ai-prospect"
type: digest
status: active
qmd: "digest ceiling 100 ai-prospect"
---

# Topic ai-prospect

Sintesi automatica di 3 documenti (chiave `ai-prospect`).

## AiProspect Pipeline — Client Research & Acquisition

_Fonte: `wiki/concepts/ai-prospect-pipeline.md`_

# AiProspect Pipeline — Client Research & Acquisition

Pipeline end-to-end per ricerca e acquisizione nuovi clienti B2B nel modulo AI,
ispirata a **closer-skill** (11 skills: prospector, researcher, follow-up, sales-coach,
contract-writer, pipeline, scheduler, proposal-writer, win-back, forecaster, record-keeper)
e **Sellbird** (discover → signals → enrich → verify → send → handle replies).

## Obiettivo

Realizzare nel modulo AI riusabile la pipeline:
**discover/import → normalize/dedupe → evidence & signals → score → brief/draft → revisione umana → suppression**

## Principi architetturali (da closer-skill + Sellbird)

| Principio | Implementazione |
|---|---|
| **Deterministic identity** | `public_id = sha256(domain)` — stesso prospect, stesso ID, ovunque |
| **Workspace isolation** | `workspace_id` separa prospect di ogni cliente/tenant |
| **Idempotent import** | Re-import CSV/OSM non duplica, aggiorna source/timestamp |
| **No auto-send** | Bozze create, mai inviate: approvazione umana per ogni messaggio |
| **Suppression persists** | Do-not-contact sopravvive a re-import |
| **Evidence-based signals** | Ogni segnale ha `source`, `quality_source`, `confidence`, `score`, `breakdown` |
| **Lawful basis required** | `lawful_basis` obbligatorio su ogni bozza (legitimate_interest/consent) |

## Modelli

### AiProspect
Core entity. Campi chiave:
- `public_id` (uuid deterministico = `sha256(domain)`)

## AiProspectDraft Entity

_Fonte: `wiki/entities/ai-prospect-draft.md`_

# AiProspectDraft Entity

**Namespace:** `Modules\AI\Models\AiProspectDraft`

## Descrizione

Brief e bozza di primo contatto per una prospect.
**MAI invio automatico**: approvazione umana obbligatoria per ogni messaggio.

## Stati (AiProspectDraftStatusEnum)

| Stato | Transizione da | Descrizione |
|---|---|---|
| `draft` | — | Bozza generata automaticamente, in attesa revisione |
| `pending_review` | `draft` | Inoltrata per revisione umana |
| `reviewed` | `pending_review` | Revisionata, lawful_basis verificato |
| `sent` | `reviewed` | Inviata dopo approvazione umana |
| `suppressed` | qualsiasi | Soppressa (do-not-contact) |

## Campi chiave

| Campo | Tipo | Descrizione |
|---|---|---|
| `subject` | string | Oggetto email |
| `body` | longtext | Corpo messaggio |
| `channel` | string | email, linkedin, etc. |
| `status` | `AiProspectDraftStatusEnum` | Stato bozza |
| `lawful_basis` | json | `{basis: "legitimate_interest", "evidence": "..."}` **obbligatorio** |
| `personalization` | json | `{icebreaker, hooks, company_data}` per merge tags |

## AiProspectSignal Entity

_Fonte: `wiki/entities/ai-prospect-signal.md`_

# AiProspectSignal Entity

**Namespace:** `Modules\AI\Models\AiProspectSignal`

## Descrizione

Prove puntuali per una prospect, generate automaticamente da `ComputeProspectSignalsAction`.
Nessuna deduzione da pagine non esaminate — ogni prova è puntuale.

## Campi

| Campo | Tipo | Descrizione |
|---|---|---|
| `source` | string (csv, osm, public_listing, website_signals, email_verification) | Fonte della raccolta dati |
| `source_url` | string | URL del business/OSM pagina esaminata |
| `source_at` | datetime | Timestamp della raccolta dati |
| `quality_source` | string (high|medium|low) | Qualità fonte (verificabile) |
| `confidence` | integer (0-100) | Confidenza nella fonte |
| `score` | integer (0-100) | Score spiegabile per ICP fit |
| `breakdown` | array<string,mixed> | Dettaglio per campo (value, score, reason) |
| `note` | longtext | Nota manuale |

## Esempi

```php
new AiProspectSignal([
    'ai_prospect_id' => 'prospect_abc',
    'source' => 'osm',
    'source_url' => 'https://www.example.com',
