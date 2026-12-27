---
title: "Gdpr: factory dei modelli"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#623
---
# Gdpr: factory dei modelli

Test di guardia: `tests/Feature/Factories/ProfileFactoryTest.php` (gira in una transazione sulla connessione del
profilo: il `TestCase` del modulo riporta indietro solo `sqlite`).

## `Profile` (`profiles`)

- **Problema**: la factory aveva la definizione vuota. Con `profiles.id` stringa (UUID, come in questo progetto)
  l'insert partiva senza chiave: con MySQL non stretto nasceva una riga con id `''`, che rompeva l'elenco dei
  profili (link con chiave vuota); con MySQL stretto falliva con `Field 'id' doesn't have a default value`.
- **Causa**: `Modules\Gdpr\Models\Profile` estende `BaseProfile` (User), che legge il tipo della chiave dallo schema
  ma non genera l'UUID (lo fa il profilo del progetto con `HasUuids`).
- **Correzione (factory)**: se la chiave non e' auto-incrementale la factory da' un UUID; con `id` intero (altri
  progetti) lascia fare al database. Piu' nome, cognome, email e telefono.
- **Aperto**: anche creare un `Gdpr\Models\Profile` fuori dalla factory (es. dal pannello) non genera la chiave;
  la correzione giusta e' nel modello (`HasUuids` quando la chiave e' stringa), fuori dal perimetro di #623.
