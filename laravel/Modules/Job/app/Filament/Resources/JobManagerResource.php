<?php

declare(strict_types=1);
/**
 * @see https://github.com/mooxphp/jobs/tree/main
 */

namespace Modules\Job\Filament\Resources;

use Illuminate\Database\Eloquent\Model;
use Modules\Job\Filament\Resources\JobManagerResource\Pages\ListJobManagers;
use Modules\Job\Filament\Resources\JobManagerResource\Widgets\JobStatsOverview;
use Modules\Job\Models\JobManager;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

/**
 * Esecuzioni dei job registrate dal monitor: un registro, quindi solo elenco (con scheda in finestra) ed eliminazione.
 * Prima c'erano "Nuova esecuzione" e la modifica: un'esecuzione inventata a mano non ha senso.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobManagerResource extends XotBaseResource
{
    protected static ?string $model = JobManager::class;

    #[Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            'index' => ListJobManagers::route('/'),
        ];
    }

    /**
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public static function canEdit(Model $record): bool
    {
        return false;
    }

    #[Override]
    public static function getWidgets(): array
    {
        return [
            JobStatsOverview::class,
        ];
    }
}
