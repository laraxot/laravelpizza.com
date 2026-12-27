<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ImportResource\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Job\Models\Import;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class ImportsTable extends XotBaseResourceTable
{
    /**
     * Import di Filament: file, classe (importer), avanzamento righe e stato (completato o in corso).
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
            'importer' => TextColumn::make('importer')
                ->formatStateUsing(static fn (?string $state): string => class_basename((string) $state))
                ->tooltip(static fn (?string $state): ?string => $state)
                ->searchable(),
            'processed_rows' => TextColumn::make('processed_rows')
                ->state(static fn (Import $record): string => $record->processed_rows.' / '.$record->total_rows),
            'successful_rows' => TextColumn::make('successful_rows')->numeric(),
            'completed_at' => TextColumn::make('completed_at')->dateTime()->sortable()->placeholder('—'),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
        ];
    }

    public function getTableActions(): array
    {
        return [
            'edit' => EditAction::make(),
        ];
    }

    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }
}
