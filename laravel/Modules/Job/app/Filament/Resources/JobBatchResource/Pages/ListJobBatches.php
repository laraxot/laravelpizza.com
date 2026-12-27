<?php

declare(strict_types=1);
/**
 * @see https://gitlab.com/amvisor/filament-failed-jobs/-/blob/master/src/resources/JobBatchesResource/Pages/ListJobBatches.php?ref_type=heads
 */

namespace Modules\Job\Filament\Resources\JobBatchResource\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Artisan;
use Modules\Job\Filament\Resources\JobBatchResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Override;

class ListJobBatches extends XotBaseListRecords
{
    protected static string $resource = JobBatchResource::class;

    /**
     * "Elimina lotti vecchi" (`queue:prune-batches`: i lotti finiti da piu' di 24 ore), con conferma e messaggio tradotti.
     *
     * @return array<Action>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            Action::make('prune_batches')
                ->label((string) __('job::job_batch.actions.prune_batches.label'))
                ->modalDescription((string) __('job::job_batch.actions.prune_batches.description'))
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->color('danger')
                ->action(static function (): void {
                    Artisan::call('queue:prune-batches');
                    Notification::make()
                        ->title((string) __('job::job_batch.actions.prune_batches.success'))
                        ->success()
                        ->send();
                }),
        ];
    }
}
