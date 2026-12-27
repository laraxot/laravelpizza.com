<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\FailedImportRowResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Job\Models\FailedImportRow;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

use function Safe\json_encode;

class FailedImportRowsTable extends XotBaseResourceTable
{
    /**
     * Righe d'importazione scartate: importazione, errore di validazione, dati della riga.
     *
     * @return array<string, Column>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->sortable(),
            'import_id' => TextColumn::make('import_id')->numeric()->sortable(),
            'validation_error' => TextColumn::make('validation_error')->wrap()->limit(120)->placeholder('—'),
            'data' => TextColumn::make('data')
                ->state(static fn (FailedImportRow $record): string => json_encode($record->data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->limit(80)
                ->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
        ];
    }
}
