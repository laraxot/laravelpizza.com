---
title: "Rating Module - PHPStan Type Compliance"
type: concept
tags: [rating, phpstan, types, compliance, quality, static-analysis]
created: 2026-06-10
updated: 2026-08-24
qmd: "rating module phpstan level max zero errors HasRatingsTrait trait.unused isolation"
related:
  - ../../../../Themes/Sixteen/docs/wiki/concepts/phpstan-compliance.md
  - ../../../../../docs/wiki/concepts/phpstan-level-max-compliance.md
---

# Rating Module — PHPStan Type Compliance

## Contratti attivi

- `HasRating` gestisce i voti, `HasRatingsTrait` collega i criteri ai modelli valutati.
- La ricerca dei consumer PHP, Blade, config e test in Predict non ha rilevato usi di `RatingTrait`. È stato conservato come `RatingTrait.php.bak` perché richiama `morphRelated()` assente e usa la vecchia struttura con `post_id`. La dismissione è reversibile. Prima di distribuirla in altri progetti verificare i rispettivi consumer.
- Per le intestazioni XLS conta il testo del form, anche quando due tipi hanno lo stesso titolo. Il percorso contiene l’ID che li distingue. Vedi [ADR 0003](../../adr/0003-rating-host-export-includes-everything-compila-shows.md).

## Verifica

Da `laravel/` eseguire `./vendor/bin/phpstan analyse Modules` e la suite `Modules/Rating/tests`. Una verifica circoscritta al modulo non certifica le integrazioni. I risultati della sessione sono nel [checkpoint Predict](../../../../Predict/docs/wiki/how-to/phpstan-remediation-session.md).
