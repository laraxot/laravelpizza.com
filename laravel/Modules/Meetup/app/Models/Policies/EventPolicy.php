<?php

declare(strict_types=1);

namespace Modules\Meetup\Models\Policies;

use Illuminate\Database\Eloquent\Model;
use Modules\Meetup\Models\Event;
use Modules\Xot\Contracts\UserContract;
use Override;

/**
 * Eventi nel back office: un organizzatore vede, modifica, duplica ed elimina solo gli eventi che organizza
 * (`events.organizer_id`); il super-admin tutto (`MeetupBasePolicy::before()`). La lista e' filtrata anche nella query
 * (`EventResource::getEloquentQuery()`), cosi' un evento altrui non compare e il suo URL di modifica da' 404.
 *
 * @see Modules/Meetup/docs/back-office-authorization.md
 */
class EventPolicy extends MeetupBasePolicy
{
    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    #[Override]
    public function viewAny(UserContract $user): bool
    {
        return $this->isOrganizer($user);
    }

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function view(UserContract $user, Event $event): bool
    {
        return $this->organizes($user, $event);
    }

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function create(UserContract $user): bool
    {
        return $this->isOrganizer($user);
    }

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function update(UserContract $user, Event $event): bool
    {
        return $this->organizes($user, $event);
    }

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function delete(UserContract $user, Event $event): bool
    {
        return $this->organizes($user, $event);
    }

    /**
     * Eliminazione multipla: l'azione autorizza poi ogni record con `delete()`.
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    #[Override]
    public function deleteAny(UserContract $user): bool
    {
        return $this->isOrganizer($user);
    }

    /**
     * "Duplica" dalla modifica evento: solo sui propri eventi.
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    #[Override]
    public function replicate(UserContract $user, Model $record): bool
    {
        return $record instanceof Event && $this->organizes($user, $record);
    }

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    private function organizes(UserContract $user, Event $event): bool
    {
        return $this->isOrganizer($user) && $event->isOrganizedBy($user);
    }
}
