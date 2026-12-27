<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ScheduleResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Modules\Job\Enums\Status;
use Modules\Job\Models\Schedule;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Attività pianificate: comando, espressione cron e stato a vista; il resto attivabile dal selettore delle colonne.
 *
 * Prima mostrava solo id e date, e l'azione "storico" usava l'icona inesistente `history`: l'elenco andava in 500
 * appena c'era un record.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class SchedulesTable extends XotBaseResourceTable
{
    /**
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
            'command' => TextColumn::make('command')
                ->searchable()
                ->sortable()
                ->weight('medium')
                ->description(static fn (Schedule $record): ?string => $record->command_custom),
            'expression' => TextColumn::make('expression')
                ->badge()
                ->color('gray')
                ->fontFamily('mono')
                ->searchable(),
            'status' => TextColumn::make('status')
                ->badge()
                ->sortable(),
            'without_overlapping' => IconColumn::make('without_overlapping')
                ->boolean()
                ->toggleable(isToggledHiddenByDefault: true),
            'environments' => TextColumn::make('environments')
                ->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')->toggleable(isToggledHiddenByDefault: true)
                ->dateTime()
                ->sortable()
                ->toggleable(),
            'created_at' => TextColumn::make('created_at')->toggleable()
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableFilters(): array
    {
        return [
            'status' => SelectFilter::make('status')
                ->options(Status::class),
        ];
    }

    /**
     * Matita sulla riga; storico ed eliminazione nel menu "⋮". Niente ripristino né eliminazione definitiva: Schedule
     * non usa SoftDeletes.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableActions(): array
    {
        return static::groupSecondaryRecordActions([
            'edit' => EditAction::make()->iconButton(),
            'history' => ViewAction::make('history')
                ->icon('heroicon-o-clock'),
            'delete' => DeleteAction::make(),
        ]);
    }

    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }
}
