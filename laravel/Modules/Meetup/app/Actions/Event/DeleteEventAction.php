<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Event;

use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventPerformer;
use Modules\Meetup\Models\EventSponsor;
use Modules\Meetup\Models\EventUser;
use Spatie\QueueableAction\QueueableAction;

/**
 * Elimina un evento con le righe collegate e ne lascia traccia nel registro attivita'.
 *
 * @see Modules/Meetup/docs/back-office-authorization.md
 */
class DeleteEventAction
{
    use QueueableAction;

    /** @see Modules/Meetup/docs/back-office-authorization.md */
    public function execute(Event $event): bool
    {
        $userId = app('auth')->id();

        return $event->getConnection()->transaction(function () use ($event, $userId): bool {
            if ($userId !== null) {
                $event->updated_by = (string) $userId;
            }
            // Le tabelle pivot non hanno foreign key con cascade: le righe collegate vanno rimosse qui,
            // altrimenti restano iscrizioni e associazioni orfane.
            $registrations = EventUser::query()->where('event_id', $event->getKey())->delete();
            EventPerformer::query()->where('event_id', $event->getKey())->delete();
            EventSponsor::query()->where('event_id', $event->getKey())->delete();

            // Chi ha eliminato quale evento, e quante iscrizioni sono andate perse: dopo non si ricostruisce piu'.
            activity('event')->performedOn($event)->event('deleted')
                ->withProperties(['title' => $event->title, 'organizer_id' => $event->organizer_id, 'registrations' => $registrations])
                ->log((string) __('meetup::event.activity.deleted'));

            $deleted = $event->delete();

            return $deleted ?? false;
        });
    }
}
