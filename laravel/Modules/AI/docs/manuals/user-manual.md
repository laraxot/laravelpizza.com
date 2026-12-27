---
title: "Manuale utente AI"
type: user-manual
status: active
module: AI
updated: 2026-11-30
---

# Manuale utente AI

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../manuale-uso-attori.md).
AI è un modulo di supporto: le capacità reali dipendono dal modulo che lo invoca, dal provider configurato e dai permessi dell'attore.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Nessuno: la pagina Completion richiede un utente autenticato. |
| Utente autenticato/gruppo | Riceve risultati AI solo dentro un flusso owner autorizzato; con l'agent opera solo sul proprio prefisso thread. |
| Admin | Nessuna capacità AI aggiuntiva verificata oltre all'accesso al pannello `AI/admin`. |
| Super-admin | Governa impostazioni e provider del tenant. |

Non usare un risultato AI come autorizzazione o come dato definitivo senza revisione umana.

## Evidenza visuale

![Front office condiviso; non rappresenta una schermata autonoma del modulo AI](assets/front-office-home.png)

Front office condiviso; non rappresenta una schermata autonoma del modulo AI.
