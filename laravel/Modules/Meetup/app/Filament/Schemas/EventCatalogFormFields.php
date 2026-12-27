<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Database\Eloquent\Model;
use Modules\Meetup\Contracts\EventCatalogItemContract;

/**
 * Campi ripetuti nei moduli di relatori, sponsor e sedi (DRY): link esterno e numero di eventi collegati.
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
final class EventCatalogFormFields
{
    /**
     * Link esterno: solo http(s), icona del link.
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public static function url(string $name): TextInput
    {
        return TextInput::make($name)
            ->url()
            ->maxLength(191)
            ->placeholder('https://')
            ->prefixIcon('heroicon-m-link');
    }

    /**
     * "Usato in N eventi", in sola lettura e solo in modifica: dice cosa cambia salvando o eliminando.
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public static function eventsCount(): TextEntry
    {
        return TextEntry::make('events_count')
            ->state(static fn (?Model $record): int => $record instanceof EventCatalogItemContract ? $record->events()->count() : 0)
            ->badge()
            ->color('gray')
            ->hiddenOn('create');
    }
}
