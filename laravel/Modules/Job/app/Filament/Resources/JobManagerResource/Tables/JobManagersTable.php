<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobManagerResource\Tables;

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
use Illuminate\Support\Str;
use Modules\Job\Models\JobManager;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Esecuzioni dei job (`job_managers`): job, coda, esito, quando e quanto e' durato, errore.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobManagersTable extends XotBaseResourceTable
{
    /** Esito (attributo `status` di JobManager) => colore e icona del badge. */
    public const array STATUS_BADGES = [
        'running' => ['warning', 'heroicon-o-arrow-path'],
        'succeeded' => ['success', 'heroicon-o-check-circle'],
        'failed' => ['danger', 'heroicon-o-x-circle'],
    ];

    /**
     * Prima: solo il nome completo della classe e la data di creazione. Ora job (nome breve, classe nel tooltip), coda,
     * esito, partenza, durata ed errore; id del job, tentativi e avanzamento nel selettore delle colonne.
     *
     * @return array<string, Column>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')
                ->formatStateUsing(static fn (?string $state): string => class_basename((string) $state))
                ->tooltip(static fn (JobManager $record): ?string => $record->name)
                ->weight('medium')
                ->placeholder('—')
                ->searchable(),
            'queue' => TextColumn::make('queue')->badge()->color('gray')->placeholder('—')->sortable(),
            'status' => TextColumn::make('status')
                ->state(static fn (JobManager $record): string => $record->status)
                ->formatStateUsing(static fn (string $state): string => self::statusLabel($state))
                ->color(static fn (string $state): string => self::STATUS_BADGES[$state][0] ?? 'gray')
                ->icon(static fn (string $state): ?string => self::STATUS_BADGES[$state][1] ?? null)
                ->badge(),
            'started_at' => TextColumn::make('started_at')
                ->dateTime()
                ->description(static fn (JobManager $record): string => $record->started_at?->diffForHumans() ?? '')
                ->placeholder('—')
                ->sortable(),
            'duration' => TextColumn::make('duration')
                ->state(static fn (JobManager $record): ?string => self::formatDuration($record->getDurationInSeconds()))
                ->placeholder('—'),
            'exception_message' => TextColumn::make('exception_message')
                ->color('danger')
                ->limit(80)
                ->tooltip(static fn (JobManager $record): ?string => $record->exception_message)
                ->wrap()
                ->placeholder('—')
                ->toggleable(),
            'attempt' => TextColumn::make('attempt')->numeric()->toggleable(isToggledHiddenByDefault: true),
            'progress' => TextColumn::make('progress')->suffix('%')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'job_id' => TextColumn::make('job_id')->copyable()->searchable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Esito (stesse regole dell'attributo `status`: fallito, finito, in corso) e coda.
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
                    array_keys(self::STATUS_BADGES),
                    array_map(self::statusLabel(...), array_keys(self::STATUS_BADGES)),
                ))
                ->query(static fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                    'failed' => $query->where('failed', true),
                    'succeeded' => $query->where('failed', false)->whereNotNull('finished_at'),
                    'running' => $query->where('failed', false)->whereNull('finished_at'),
                    default => $query,
                }),
            'queue' => SelectFilter::make('queue')
                ->options(static fn (): array => JobManager::query()->whereNotNull('queue')->distinct()->orderBy('queue')->pluck('queue', 'queue')->all()),
        ];
    }

    /**
     * Registro in sola lettura: scheda in finestra ed eliminazione nel menu "⋮".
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
     * Piu' recenti in alto, per partenza.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    protected function getDefaultTableSortColumn(): ?string
    {
        return 'started_at';
    }

    /**
     * Stato vuoto che spiega chi scrive le esecuzioni.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateIcon('heroicon-o-play-circle')
            ->emptyStateHeading((string) __('job::job_manager.empty_state.heading'))
            ->emptyStateDescription((string) __('job::job_manager.empty_state.description'));
    }

    /**
     * Etichetta tradotta di un esito (`running`, `succeeded`, `failed`): usata anche dal Job Monitor.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public static function statusLabel(string $status): string
    {
        $label = __('job::job_manager.status_values.'.$status);

        return is_string($label) ? $label : Str::headline($status);
    }

    /**
     * «45 s», «3 min 5 s», «2 h 10 min»: usata anche dal Job Monitor.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public static function formatDuration(?int $seconds): ?string
    {
        if ($seconds === null) {
            return null;
        }

        return match (true) {
            $seconds < 60 => $seconds.' s',
            $seconds < 3600 => intdiv($seconds, 60).' min '.($seconds % 60).' s',
            default => intdiv($seconds, 3600).' h '.intdiv($seconds % 3600, 60).' min',
        };
    }
}
