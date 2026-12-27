---
title: "Niente chiamate di debug nel codice dei moduli"
type: rule
module: Xot
issue: "laraxot/laravelpizza.com#621"
---

# Niente chiamate di debug nel codice dei moduli

`dd()`, `dump()`, `dddx()`, `ray()` e simili in `Modules/*/app` fermano la richiesta in produzione e mostrano dati
interni a chi visita il sito. La guardia e' `Modules/Xot/tests/Unit/NoDebugCallsInModuleAppCodeTest.php`.

Cosa fare al loro posto:

| Caso | Sostituto |
|------|-----------|
| Risposta inattesa di un servizio esterno | `Log::warning(...)` con il contesto, poi il ritorno previsto dal contratto (es. `null`) |
| Componente demo/diagnostico che "arriva fin qui" | niente: il messaggio flash o l'evento gia' presenti bastano |
| Indagine locale | Xdebug, Telescope o un test, mai una riga lasciata nel codice |

## Bonifica #621

- `Modules/Geo/app/Services/HereService.php::getDurationAndLength()`: `dddx($json)` quando HERE non restituisce
  percorsi → `Log::warning` e `null` (la firma prevedeva gia' `null`).
- `Modules/Job/app/Http/Livewire/Broad.php::notifyEvent()`: `dd('fine')` dopo il flash → rimosso, il flash arriva
  alla pagina.
