<?php

declare(strict_types=1);

namespace Modules\Meetup\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Modules\Meetup\Models\Event;
use Modules\Xot\Contracts\UserContract;

/**
 * Relatori, sponsor e sedi: un catalogo condiviso tra gli organizzatori, collegato agli eventi.
 *
 * @see Modules/Meetup/docs/back-office-authorization.md
 */
trait IsEventCatalogItem
{
    // events() lo dichiara EventCatalogItemContract e lo implementa il modello (BelongsToMany o HasMany).

    /**
     * Vero se la voce e' usata da un evento di un altro organizzatore (o di nessuno): eliminarla toglierebbe il
     * relatore, lo sponsor o la sede da pagine che l'utente non gestisce.
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function isUsedByOtherOrganizers(UserContract $user): bool
    {
        $column = (new Event)->qualifyColumn('organizer_id');

        return $this->events()
            ->where(static fn (Builder $query): Builder => $query->whereNull($column)->orWhere($column, '!=', (string) $user->id))
            ->exists();
    }
}
