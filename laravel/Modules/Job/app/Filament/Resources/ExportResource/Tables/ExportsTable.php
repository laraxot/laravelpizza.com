<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ExportResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Job\Models\Export;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class ExportsTable extends XotBaseResourceTable
{
    /**
     * Export di Filament: file, classe (exporter), avanzamento righe e stato (completato o in corso).
     *
     * @return array<string, Column>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->sortable(),
            'file_name' => TextColumn::make('file_name')->searchable()->weight('medium')->placeholder('—'),
            'exporter' => TextColumn::make('exporter')
                ->formatStateUsing(static fn (?string $state): string => class_basename((string) $state))
                ->tooltip(static fn (?string $state): ?string => $state)
                ->searchable(),
            'processed_rows' => TextColumn::make('processed_rows')
                ->state(static fn (Export $record): string => $record->processed_rows.' / '.$record->total_rows),
            'successful_rows' => TextColumn::make('successful_rows')->numeric(),
            'completed_at' => TextColumn::make('completed_at')->dateTime()->sortable()->placeholder('—'),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
        ];
    }
}
