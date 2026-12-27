<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\VenueResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Modules\Meetup\Filament\Tables\EventCatalogTable;
use Modules\Meetup\Models\Venue;
use Override;

/**
 * Sedi: nome con l'indirizzo sotto, citta', capienza, eventi; filtro per citta' tra quelle gia' usate.
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class VenuesTable extends EventCatalogTable
{
    /**
     * @return array<string, Column>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')
                ->searchable(['name', 'address'])
                ->sortable()
                ->weight('medium')
                ->description(static fn (Venue $record): string => (string) $record->address),
            'city' => TextColumn::make('city')->placeholder('—')
                ->searchable()
                ->sortable(),
            'capacity' => TextColumn::make('capacity')->placeholder('—')
                ->numeric()
                ->sortable()
                ->toggleable()
                ->visibleFrom('md'),
            'events_count' => TextColumn::make('events_count')
                ->counts('events')
                ->sortable()
                ->alignEnd(),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'city' => SelectFilter::make('city')
                ->options(static fn (): array => Venue::query()->whereNotNull('city')->orderBy('city')->distinct()->pluck('city', 'city')->all())
                ->searchable(),
            'in_use' => $this->inUseFilter(),
        ];
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    protected function getEmptyStateIcon(): string
    {
        return 'heroicon-o-map-pin';
    }
}
