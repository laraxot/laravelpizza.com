<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Support;

/**
 * Colore del badge dell'evento di un'attività: verde creazione, blu modifica, rosso eliminazione, grigio il resto.
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
final class ActivityEventColor
{
    /**
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public static function for(?string $event): string
    {
        return match ($event) {
            'created', 'restored' => 'success',
            'updated' => 'info',
            'deleted', 'forceDeleted' => 'danger',
            default => 'gray',
        };
    }
}
