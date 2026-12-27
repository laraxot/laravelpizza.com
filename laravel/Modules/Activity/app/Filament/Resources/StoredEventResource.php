<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources;

use Illuminate\Database\Eloquent\Model;
use Modules\Activity\Models\StoredEvent;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Resource stored events: form/table/pages via XotBase auto-discovery.
 */
class StoredEventResource extends XotBaseResource
{
    protected static ?string $model = StoredEvent::class;

    /**
     * Registro in sola lettura (eventi archiviati (event sourcing)): niente creazione, i record nascono dall'applicazione.
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    #[\Override]
    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * Niente modifica, neanche in finestra: un registro modificabile non è più una prova di cosa è successo.
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    #[\Override]
    public static function canEdit(Model $record): bool
    {
        return false;
    }
}
