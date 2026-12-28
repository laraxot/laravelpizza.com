---
title: Dati di presentazione degli eventi per il front office
updated: 2026-12-28
story: docs/stories/7-10-ui-ux-front-office.md
---

# Dati di presentazione degli eventi

Il front office mostra date, posti e numeri **solo dal database**: nessuna cifra o data scritta a mano nelle viste.
Questa pagina elenca le fonti; l'aspetto è in [`Themes/Meetup/docs/design-system.md`](../../../Themes/Meetup/docs/design-system.md).

## `Event::toBlockArray()`

Oltre ai campi storici (`title`, `date`, `time`, `location`, `image`, `url`, `timing_status`…) restituisce:

| Chiave | Esempio (it) | Uso |
|---|---|---|
| `has_date` | `true` | senza `start_date` la copertina non mostra il giorno |
| `day` | `7` | giorno grande della copertina |
| `month_short` / `month` | `gen` / `gennaio` | copertina (mini / normale) |
| `weekday_short` | `gio` | copertina |
| `date_label` | `giovedì 7 gennaio` | card, hero della home, dettaglio |
| `start_time` | `19:00` | copertina, hero |
| `spots_left` | `57` | "57 posti liberi su 60" |
| `few_spots_left` | `false` | badge "Ultimi N posti" |
| `is_full` | `false` | "Posti esauriti" al posto della CTA |
| `is_free` | `true` | "Gratis" |
| `venue_name` | `Talent Garden Calabiana` | riga del luogo (relazione `venue`, caricata in anticipo da `SearchPublicEventsAction`) |
| `lang` | `null` / `it` | lingua dei testi scritti dall'organizzatore, solo se diversa da quella della pagina |

`lang` viene da `Event::foreignLanguage()` (colonna `in_language`). Le viste lo mettono come attributo `lang` su titolo e
descrizione: su `/de/events` un lettore di schermo legge "Livewire 4 in produzione" con la voce italiana e non tedesca
(WCAG 3.1.2). Quando la lingua è la stessa il valore è `null` e l'attributo non c'è.

Le parti della data seguono la lingua corrente (`isoFormat` con il locale dell'app), il punto finale delle abbreviazioni
(`gen.`, `Thu.`) viene tolto.

## `Event::spotsLeft()` e `Event::hasFewSpotsLeft()`

- `spotsLeft()`: `max_attendees - attendees_count`, mai negativo.
- `hasFewSpotsLeft()`: posti liberi > 0 e sotto il 15% della capienza o sotto 5. È l'unica soglia del messaggio di urgenza:
  sopra non si mostra nulla (prima c'erano tre righe ripetute: "Posti ancora disponibili 57", "Restano 57 posti",
  "Ci sono ancora molti posti disponibili").

## `GetNextPublicEventAction`

`execute()`: il prossimo evento pubblicato nel futuro, o `null`. `lastPast()`: l'ultimo concluso (stato vuoto della home).
Usata da tre punti della stessa pagina (prima schermata della home, fascia finale, pulsante dell'header): la query è
memoizzata per richiesta con `once()` in un metodo statico (senza oggetto, così vale per tutte le istanze dell'Action;
Laravel svuota la cache tra una richiesta e l'altra e tra un test e l'altro).

## `GetCommunityStatsAction`

`execute()` restituisce `['meetups' => incontri pubblicati già fatti, 'registrations' => somma di attendees_count degli
eventi pubblicati, 'cities' => città distinte]`. La vista nasconde le voci a zero.

## Test

`Modules/Meetup/tests/Feature/FrontOfficeDesignSystemTest.php` e `FrontOfficeLiveAuditTest.php`.
