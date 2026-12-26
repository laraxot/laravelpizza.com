---
title: "Cancellazione dell'account (GDPR art. 17)"
type: guide
tags: [gdpr, account, profilo, iscrizioni, promemoria]
updated: 2026-12-26
---

# Cancellazione dell'account

Un solo percorso, `Modules\Meetup\Actions\Profile\DeleteOwnAccountAction`, qualunque sia la via d'ingresso:

| Ingresso | Come arriva all'Action |
|---|---|
| Pagina «Modifica il profilo» (`ProfileEditForm::deleteAccount`) | iniezione diretta, dopo password attuale e conferma |
| Rotta Gdpr `/{lingua}/account/delete` (POST, `confirm=cancella`) | `MeetupServiceProvider` lega `Modules\Gdpr\Contracts\DeletesOwnAccountContract` a questa Action |

## Cosa fa

1. Libera i posti degli eventi **futuri** (`UnregisterAttendeeFromEventAction`: riga `event_user` tolta, `attendees_count` scalato sotto lock).
2. Chiama la parte comune di Gdpr (`DeleteAccountAction::execute()`): consensi revocati, richiesta registrata, `deleted_at`, token revocati, logout.
3. Anonimizza utente e profilo (nome, email `deleted-<id>@invalid.invalid`, password casuale, foto, biografia, indirizzo, telefono).

Le iscrizioni agli eventi passati restano (storico) ma puntano a un utente anonimo.

## Perché

La rotta Gdpr, prima, faceva solo il soft delete: le iscrizioni future restavano, il posto restava occupato e
`SendEventRemindersAction` mandava il promemoria all'email reale di chi aveva cancellato l'account. Ora entrambe le vie
hanno lo stesso esito, e in più `SendEventRemindersAction` salta gli utenti con `deleted_at` (difesa in profondità) e li
carica con `with('user')` (una query per evento invece di una per iscrizione).

## Test

- `Modules/Meetup/tests/Feature/ProfileEditPageTest.php` — dalla pagina profilo e dalla rotta Gdpr.

Contratto Gdpr: `Modules/Gdpr/docs/contracts/delete-account-action.md`.
