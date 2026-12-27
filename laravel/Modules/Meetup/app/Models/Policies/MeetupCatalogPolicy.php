<?php

declare(strict_types=1);

namespace Modules\Meetup\Models\Policies;

use Illuminate\Database\Eloquent\Model;
use Modules\Meetup\Contracts\EventCatalogItemContract;
use Modules\Xot\Contracts\UserContract;
use Override;

/**
 * Relatori, sponsor e sedi sono un catalogo condiviso: ogni organizzatore li vede, li crea e li modifica (la stessa sede
 * o lo stesso sponsor torna in eventi di organizzatori diversi). Eliminare, invece, solo se la voce non e' usata da
 * eventi di altri organizzatori: altrimenti sparirebbe da pagine che non gestisce. Il super-admin puo' tutto.
 *
 * @see Modules/Meetup/docs/back-office-authorization.md
 */
abstract class MeetupCatalogPolicy extends MeetupBasePolicy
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
    public function view(UserContract $user, Model $_record): bool
    {
        return $this->isOrganizer($user);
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
    public function update(UserContract $user, Model $_record): bool
    {
        return $this->isOrganizer($user);
    }

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function delete(UserContract $user, Model $record): bool
    {
        if (! $this->isOrganizer($user)) {
            return false;
        }

        return ! $record instanceof EventCatalogItemContract || ! $record->isUsedByOtherOrganizers($user);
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
}
