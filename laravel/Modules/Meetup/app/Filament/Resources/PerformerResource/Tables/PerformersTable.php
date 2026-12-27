<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\PerformerResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Modules\Meetup\Filament\Resources\PerformerResource\Schemas\PerformerForm;
use Modules\Meetup\Filament\Tables\EventCatalogTable;
use Modules\Meetup\Models\Performer;
use Override;

/**
 * Relatori: foto, nome con l'azienda sotto, ruolo colorato, eventi; email nascosta di default.
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class PerformersTable extends EventCatalogTable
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
            'photo' => ImageColumn::make('photo')
                ->disk('public')
                ->circular()
                ->imageSize(40)
                // Segnaposto neutro (file del modulo, non un servizio esterno) per chi non ha ancora una foto.
                ->defaultImageUrl(asset('assets/meetup/img/placeholder-person.svg'))
                ->grow(false),
            'name' => TextColumn::make('name')
                ->searchable(['name', 'company'])
                ->sortable()
                ->weight('medium')
                ->description(static fn (Performer $record): string => (string) $record->company),
            'type' => TextColumn::make('type')->placeholder('—')
                ->badge()
                ->formatStateUsing(static fn (string $state): string => PerformerForm::typeOptions()[$state] ?? $state)
                ->color(static fn (string $state): string => match ($state) {
                    // Niente rosso del marchio: sembrava un errore.
                    'speaker' => 'info',
                    'host' => 'success',
                    default => 'gray',
                }),
            'email' => TextColumn::make('email')->placeholder('—')
                ->searchable()
                ->copyable()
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
            'type' => SelectFilter::make('type')->options(PerformerForm::typeOptions()),
            'in_use' => $this->inUseFilter(),
        ];
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    protected function getEmptyStateIcon(): string
    {
        return 'heroicon-o-microphone';
    }
}
