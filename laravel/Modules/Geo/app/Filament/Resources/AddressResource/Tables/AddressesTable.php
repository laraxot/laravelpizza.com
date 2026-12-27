<?php

declare(strict_types=1);

namespace Modules\Geo\Filament\Resources\AddressResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Modules\Geo\Models\Address;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Indirizzi: nome, via con il civico sotto, località, provincia, tipo, principale (icona); comune dal selettore.
 *
 * @see Modules/Geo/docs/admin-panel-pages.md
 */
class AddressesTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->weight('medium')->placeholder('—'),
            'route' => TextColumn::make('route')->searchable()->description(static fn (Address $record): ?string => $record->street_number),
            'locality' => TextColumn::make('locality')->searchable(),
            'comune' => TextColumn::make('administrative_area_level_3')->toggleable(isToggledHiddenByDefault: true),
            'provincia' => TextColumn::make('administrative_area_level_2')->toggleable(),
            'postal_code' => TextColumn::make('postal_code'),
            'type' => TextColumn::make('type')->badge()->color('gray')->toggleable(),
            'is_primary' => IconColumn::make('is_primary')->boolean(),
        ];
    }
}
