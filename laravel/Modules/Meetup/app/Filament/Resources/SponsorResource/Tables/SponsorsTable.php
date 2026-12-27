<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\SponsorResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Str;
use Modules\Meetup\Filament\Resources\SponsorResource\Schemas\SponsorForm;
use Modules\Meetup\Filament\Tables\EventCatalogTable;
use Modules\Meetup\Models\Sponsor;
use Override;

/**
 * Sponsor: logo, nome con il sito sotto, livello colorato, ordine, eventi.
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class SponsorsTable extends EventCatalogTable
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
            'logo' => ImageColumn::make('logo')
                ->disk('public')
                ->imageHeight(32)
                ->defaultImageUrl(asset('assets/meetup/img/placeholder-logo.svg'))
                ->grow(false),
            'name' => TextColumn::make('name')
                ->searchable()
                ->sortable()
                ->weight('medium')
                ->description(static fn (Sponsor $record): string => Str::of((string) $record->website)->after('://')->replaceStart('www.', '')->rtrim('/')->toString()),
            'level' => TextColumn::make('level')->placeholder('—')
                ->badge()
                ->formatStateUsing(static fn (string $state): string => SponsorForm::levelOptions()[$state] ?? $state)
                ->color(static fn (string $state): string => match ($state) {
                    'platinum' => 'info',
                    'gold' => 'warning',
                    'silver', 'bronze' => 'gray',
                    default => 'success',
                }),
            'order' => TextColumn::make('order')->placeholder('—')
                ->numeric()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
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
            'level' => SelectFilter::make('level')->options(SponsorForm::levelOptions())->multiple(),
            'in_use' => $this->inUseFilter(),
        ];
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    protected function getEmptyStateIcon(): string
    {
        return 'heroicon-o-building-storefront';
    }
}
