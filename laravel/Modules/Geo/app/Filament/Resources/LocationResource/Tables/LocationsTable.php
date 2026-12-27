<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\LocationResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Geo\Models\Location;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Località: nome, indirizzo, città; coordinate dal selettore delle colonne (prima solo nome e data).
 *
 * @see Modules/Geo/docs/admin-panel-pages.md
 */
class LocationsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->sortable(),
            'name' => TextColumn::make('name')->searchable()->weight('medium'),
            'formatted_address' => TextColumn::make('formatted_address')->searchable()->wrap()->placeholder('—'),
            'city' => TextColumn::make('city')->searchable()->sortable()->placeholder('—'),
            'coordinates' => TextColumn::make('coordinates')
                ->state(static fn (Location $record): ?string => $record->lat !== null && $record->lng !== null ? $record->lat.', '.$record->lng : null)
                ->fontFamily('mono')
                ->placeholder('—')
                ->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
        ];
    }
}
