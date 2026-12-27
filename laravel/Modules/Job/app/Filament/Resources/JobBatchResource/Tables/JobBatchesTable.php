<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobBatchResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Artisan;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * JobBatchesTable Schema.
 */
class JobBatchesTable extends XotBaseResourceTable
{
    /**
     * Colonne con chiave (i hook dei figli le puntano per nome); id e data nascondibili come nelle altre pagine
     * interne del pannello Job. Assorbe JobBatchsTable, doppione con refuso mai usato (rimosso in #621).
     *
     * @return array<string, Column>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->sortable(),
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'total_jobs' => TextColumn::make('total_jobs')->sortable(),
            'pending_jobs' => TextColumn::make('pending_jobs')->sortable(),
            'failed_jobs' => TextColumn::make('failed_jobs')->sortable(),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
        ];
    }

    /**
     * @return array<string, Action>
     */
    public function getTableHeaderActions(): array
    {
        return [
            'prune_batches' => Action::make('prune_batches')
                ->requiresConfirmation()
                ->color('danger')
                ->action(static function (): void {
                    Artisan::call('queue:prune-batches');
                    Notification::make()
                        ->title('All batches have been pruned.')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }
}
