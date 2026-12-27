<?php

declare(strict_types=1);

namespace Modules\Meetup\Contracts;

use Illuminate\Database\Eloquent\Relations\Relation;
use Modules\Meetup\Models\Event;
use Modules\Xot\Contracts\UserContract;

/**
 * Voce del catalogo condiviso degli organizzatori (relatore, sponsor, sede); implementazione in IsEventCatalogItem.
 *
 * @see Modules/Meetup/docs/back-office-authorization.md
 */
interface EventCatalogItemContract
{
    /**
     * @return Relation<Event, *, *>
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function events(): Relation;

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function isUsedByOtherOrganizers(UserContract $user): bool;
}
