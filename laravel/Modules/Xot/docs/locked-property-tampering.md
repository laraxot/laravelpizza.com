---
title: "Proprieta' Livewire #[Locked] manomesse: 403, non 500"
type: decision
module: Xot
issue: "laraxot/laravelpizza.com#621"
---

# Proprieta' Livewire `#[Locked]` manomesse: 403, non 500

Livewire lancia `CannotUpdateLockedPropertyException` quando un update prova a cambiare una proprieta' `#[Locked]`
(es. `pageSlug` delle pagine CMS). Il client legittimo non lo fa mai: arriva solo da un payload manomesso.

- **Prima**: risposta 500 e una riga `ERROR` in `laravel.log` per ogni tentativo (decine al giorno da scanner).
- **Ora**: `XotServiceProvider::registerLockedPropertyTamperingAsForbidden()` mappa l'eccezione su
  `AccessDeniedHttpException` (risposta **403**) e la mette in `dontReport` (nessuna riga nel log).

Sta in Xot perche' vale per ogni progetto: prima la regola era attesa in `bootstrap/app.php` di ciascun host
(e in questo progetto mancava, quindi `LockedPropertyTamperingTest` falliva).

Guardia: `Modules/Xot/tests/Feature/LockedPropertyTamperingTest.php`.
