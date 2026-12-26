<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Event;

use Illuminate\Support\Carbon;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventUser;
use Modules\Meetup\Notifications\EventReminderNotification;
use Modules\User\Models\User;
use Spatie\QueueableAction\QueueableAction;

/**
 * I-03: un promemoria a ogni iscritto degli eventi pubblicati che iniziano nelle prossime 24 ore.
 * Idempotente: `reminder_sent_at` evita doppioni anche se il comando gira ogni ora o viene rilanciato a mano.
 * Un account cancellato (`deleted_at`) non riceve nulla: la sua email non deve più essere usata.
 *
 * @see Modules/Meetup/docs/account-deletion.md
 */
class SendEventRemindersAction
{
    use QueueableAction;

    /**
     * Utenti caricati con una sola query per evento (`with('user')`, anche su un altro database), non una per iscrizione.
     *
     * @return int promemoria inviati
     *
     * @see Modules/Meetup/docs/account-deletion.md
     */
    public function execute(?Carbon $now = null): int
    {
        $now ??= Carbon::now();
        $sent = 0;

        $events = Event::query()
            ->published()
            ->whereBetween('start_date', [$now, $now->copy()->addDay()])
            ->with('venue')
            ->get();

        foreach ($events as $event) {
            $pending = EventUser::query()
                ->where('event_id', $event->getKey())
                ->where('status', 'attending')
                ->whereNull('reminder_sent_at')
                ->with('user')
                ->get();

            foreach ($pending as $registration) {
                $user = $registration->user;
                if ($user instanceof User && $user->deleted_at === null) {
                    $appLocale = config('app.locale');
                    $locale = is_string($user->lang ?? null) && $user->lang !== '' ? $user->lang : (is_string($appLocale) ? $appLocale : 'it');
                    $user->notify(new EventReminderNotification($event, $locale));
                    $sent++;
                }

                // Anche senza utente o con account cancellato: non riprovare a ogni giro.
                $registration->forceFill(['reminder_sent_at' => $now])->save();
            }
        }

        return $sent;
    }
}
