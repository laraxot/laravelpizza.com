<?php

/**
 * Activity Resource Class.
 *
 * Orchestrator Filament per il modello Activity: form/table via Schema/Table XotBase auto-discovery.
 */

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources;

use Illuminate\Database\Eloquent\Model;
use Modules\Activity\Models\Activity;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Resource audit log: solo modello; form in Schemas/ActivityForm, colonne in Tables/ActivitiesTable.
 */
class ActivityResource extends XotBaseResource
{
    protected static ?string $model = Activity::class;

    /**
     * Registro in sola lettura (registro delle attività): niente creazione, i record nascono dall'applicazione.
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
