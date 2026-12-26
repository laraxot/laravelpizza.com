---
title: "Indici della tabella events"
type: reference
tags: [database, indici, eventi, performance]
updated: 2026-12-26
---

# Indici di `events`

| Indice | Colonne | Query che lo usa |
|---|---|---|
| `events_slug_unique` | `slug` | dettaglio evento `/events/{slug}` |
| `events_status_start_date_index` | `status`, `start_date` | liste pubbliche (`SearchPublicEventsAction`: `status = 'published'` + intervallo e ordinamento su `start_date`), promemoria (`SendEventRemindersAction`: `published` + `whereBetween('start_date')`) |
| indici singoli su `status`, `start_date`, `user_id`, `organizer_id`, `location_id` | | filtri del pannello, relazioni |

L'indice composto è in `database/migrations/2026_12_26_000001_add_status_start_date_index_to_events_table.php`
(`ensureIndexes`, idempotente: non lo ricrea se esiste già un indice sulle stesse colonne). Prima l'uguaglianza
(`status`), poi l'intervallo (`start_date`), così MySQL usa l'indice sia per il filtro sia per l'`ORDER BY`.

Con i volumi di un sito di meetup (centinaia di righe) il guadagno oggi è piccolo; l'indice evita che la lista pubblica
diventi una scansione completa con ordinamento in memoria quando lo storico cresce. Gli indici singoli non sono stati
tolti: eliminare indici in produzione è una decisione del proprietario.
