<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\ProfileResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class ProfilesTable extends XotBaseResourceTable
{
    /**
     * Profili privacy: nome, cognome, email; prima solo id e date.
     *
     * @return array<int|string, Column>
     *
     * @see Modules/Gdpr/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->searchable()->sortable(),
            'first_name' => TextColumn::make('first_name')->searchable()->sortable()->placeholder('—'),
            'last_name' => TextColumn::make('last_name')->searchable()->sortable()->placeholder('—'),
            'email' => TextColumn::make('email')->searchable()->copyable()->placeholder('—'),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
