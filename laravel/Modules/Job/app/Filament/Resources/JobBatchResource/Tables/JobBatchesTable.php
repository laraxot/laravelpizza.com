<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobBatchResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\Job\Models\JobBatch;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Lotti di job (`job_batches`): nome, avanzamento, falliti, stato come badge, quando e' partito e finito.
 * Unica tabella dei lotti: assorbe JobBatchsTable, doppione con refuso mai usato (rimosso in #621).
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobBatchesTable extends XotBaseResourceTable
{
    /** Stati del lotto (vedi JobBatch::getStatus()) => colore del badge. */
    public const array STATUS_COLORS = [
        'running' => 'warning',
        'with_failures' => 'danger',
        'completed' => 'success',
        'cancelled' => 'gray',
    ];

    /**
     * Prima: id UUID come prima colonna e solo contatori grezzi. Ora il compito ("e' finito? ci sono errori?") si legge
     * a colpo d'occhio; id, totale e in attesa sono nel selettore delle colonne.
     *
     * @return array<string, Column>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->weight('medium')->searchable()->sortable(),
            'status' => TextColumn::make('status')
                ->state(static fn (JobBatch $record): string => $record->getStatus())
                ->formatStateUsing(static fn (string $state): string => self::statusLabel($state))
                ->color(static fn (string $state): string => self::STATUS_COLORS[$state] ?? 'gray')
                ->badge(),
            'progress' => TextColumn::make('progress')
                ->state(static fn (JobBatch $record): string => $record->processedJobs().' / '.$record->total_jobs)
                ->description(static fn (JobBatch $record): string => $record->progress().'%'),
            'failed_jobs' => TextColumn::make('failed_jobs')
                ->badge()
                ->color(static fn (int $state): string => $state > 0 ? 'danger' : 'gray')
                ->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            'finished_at' => TextColumn::make('finished_at')->dateTime()->placeholder('—')->sortable()->toggleable(),
            'total_jobs' => TextColumn::make('total_jobs')->numeric()->toggleable(isToggledHiddenByDefault: true),
            'pending_jobs' => TextColumn::make('pending_jobs')->numeric()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->copyable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Filtro per stato con le stesse regole di JobBatch::getStatus().
     *
     * @return array<string, SelectFilter>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableFilters(): array
    {
        return [
            'status' => SelectFilter::make('status')
                ->options(array_combine(
                    array_keys(self::STATUS_COLORS),
                    array_map(self::statusLabel(...), array_keys(self::STATUS_COLORS)),
                ))
                ->query(static fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                    'cancelled' => $query->whereNotNull('cancelled_at'),
                    'running' => $query->whereNull('cancelled_at')->whereNull('finished_at'),
                    'with_failures' => $query->whereNull('cancelled_at')->whereNotNull('finished_at')->where('failed_jobs', '>', 0),
                    'completed' => $query->whereNull('cancelled_at')->whereNotNull('finished_at')->where('failed_jobs', 0),
                    default => $query,
                }),
        ];
    }

    /**
     * Un lotto e' un registro del Bus: si guarda (scheda in finestra) o si elimina, non si modifica.
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public function getTableActions(): array
    {
        return static::groupSecondaryRecordActions([
            'view' => ViewAction::make()->iconButton(),
            'delete' => DeleteAction::make(),
        ], ['view']);
    }

    /**
     * "Elimina lotti vecchi" sta solo nell'intestazione della pagina (prima era ripetuto sopra la tabella).
     *
     * @return array<string, Action>
     */
    #[Override]
    public function getTableHeaderActions(): array
    {
        return [];
    }

    /**
     * @return array<string, DeleteBulkAction>
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /**
     * Piu' recenti in alto: `created_at` e' l'unico ordine sensato (l'id e' un UUID).
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    protected function getDefaultTableSortColumn(): ?string
    {
        return 'created_at';
    }

    /**
     * Stato vuoto che spiega da dove arrivano i lotti.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateIcon('heroicon-o-rectangle-stack')
            ->emptyStateHeading((string) __('job::job_batch.empty_state.heading'))
            ->emptyStateDescription((string) __('job::job_batch.empty_state.description'));
    }

    /**
     * Etichetta tradotta di uno stato del lotto: usata anche dalla scheda e dal Job Monitor.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public static function statusLabel(string $status): string
    {
        $label = __('job::job_batch.status_values.'.$status);

        return is_string($label) ? $label : $status;
    }
}
