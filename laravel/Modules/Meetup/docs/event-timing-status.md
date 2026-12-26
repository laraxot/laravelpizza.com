---
title: Stato temporale di un evento (in arrivo, in corso, concluso)
---

# Stato temporale di un evento

`Event::timingStatus()` dice al front office in che momento si trova un evento rispetto a "adesso".
È l'unica fonte per i badge di stato: la usano `toBlockArray()` (card degli elenchi, chiave `timing_status`)
e il blocco del dettaglio evento (`Themes/Meetup/resources/views/components/blocks/events/detail.blade.php`).

| Valore | Quando | Etichetta (`pub_theme::event.status.*`) |
|---|---|---|
| `upcoming` | `start_date` nel futuro, oppure data non ancora fissata | In arrivo / Upcoming |
| `ongoing` | iniziato e non ancora finito (`start_date` ≤ adesso ≤ fine) | In corso / Happening now |
| `past` | finito | Evento concluso / Past event |

## Perché tre stati

Prima lo stato era solo `start_date->isFuture()`: un meetup iniziato da dieci minuti risultava
"Evento concluso". È un'informazione falsa per chi apre la pagina durante l'evento.

## La fine dell'evento

- Se c'è `end_date`, l'evento è in corso fino a quell'ora.
- Se manca, resta in corso fino alla fine del giorno di inizio: meglio "In corso" per qualche ora in più
  che "Concluso" un minuto dopo l'inizio.

## Cosa non cambia

- L'iscrizione resta chiusa appena l'evento inizia (`RegisterAttendeeToEventAction` rifiuta gli eventi con
  `start_date` passata): per questo il riquadro "Partecipa ora" si mostra solo per gli eventi `upcoming`.
- Gli scope `upcoming()`/`past()` della query (elenco `/events` e `/events/past`) continuano a dividere su
  `start_date`: un evento in corso compare negli eventi passati, con il badge "In corso".
- Senza `start_date` il dettaglio mostra "Data da definire" (`pub_theme::event.messages.date_tba.label`),
  non la data di oggi.

## Test

`Modules/Meetup/tests/Unit/Models/EventTimingStatusTest.php` e
`Modules/Meetup/tests/Feature/FrontOfficeAuditFixesTest.php`.
