<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources;

use Illuminate\Database\Eloquent\Model;
use Modules\Activity\Models\Snapshot;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Resource snapshot event-sourcing: form/table/pages via XotBase auto-discovery.
 */
class SnapshotResource extends XotBaseResource
{
    protected static ?string $model = Snapshot::class;

    /**
     * Registro in sola lettura (snapshot degli aggregati): niente creazione, i record nascono dall'applicazione.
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
