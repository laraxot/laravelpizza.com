---
title: "Notify: factory dei modelli"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#623
---
# Notify: factory dei modelli

Ogni factory crea un record che si rilegge dal database con le colonne delle migrazioni. Test di guardia:
`tests/Feature/Factories/NotificationFactoryTest.php`.

## `Notification` (`notifications` sulla connessione Notify)

- **Problema**: `Notification::factory()->create()` falliva con `Unknown column 'tenant_id'`.
- **Causa**: il modello e' quello del canale `database` di `SendNotificationAction::sendDatabase()`, che salva
  `message`, `user_id`, `channels`, `status`, `sent_at`; il trait `HasTenantNotifications` mette `tenant_id` in ogni
  insert (null senza tenant Filament). La create `2022_10_12_133532_create_notifications_table` ha solo lo schema
  delle database notification di Laravel (`type`, `notifiable_*`, `data`, `read_at`), con `notifiable_id` intero.
  Quindi non solo la factory: anche ogni notifica `database` inviata dall'action falliva.
- **Correzione**: la migrazione additiva `2026_12_27_000001_add_delivery_columns_to_notifications_table` aggiunge
  `tenant_id`, `user_id`, `message`, `subject_type`/`subject_id`, `channels` (json), `status`, `sent_at` e porta
  `notifiable_id` a stringa (36): i destinatari sono utenti con chiave UUID. Idempotente, `down()` vuoto.
- La factory scrive gli stessi valori dell'action (`channels = ['database']`, `status = sent`) e passa `data` come
  array: il cast `array` lo serializza (una stringa JSON veniva codificata due volte).

La tabella `notifications` della connessione `user` (database notification di Laravel, modello
`Modules\User\Models\Notification`, migrazione `2026_06_10_134000`) e' un'altra tabella e non cambia.
