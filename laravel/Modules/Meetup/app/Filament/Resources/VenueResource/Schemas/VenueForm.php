<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\VenueResource\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Modules\Meetup\Filament\Schemas\EventCatalogFormFields;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Modulo sede come quello evento: a sinistra la sede (nome, descrizione, capienza, contatti) e l'indirizzo, a destra
 * le coordinate per la mappa e il JSON-LD (entrambe o nessuna). Usato anche dal form evento (createOptionForm).
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class VenueForm extends XotBaseResourceForm
{
    /**
     * Tre colonne da `lg` in su (contenuto 2, laterale 1); sotto, una colonna sola.
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public function getFormColumns(): int
    {
        return 3;
    }

    /**
     * @return array<int|string, Component>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public function getFormSchema(): array
    {
        return [
            'main' => Group::make([
                'details' => Section::make('details')
                    ->schema([
                        'name' => TextInput::make('name')->required()->maxLength(191)->columnSpanFull(),
                        'capacity' => TextInput::make('capacity')->numeric()->integer()->minValue(1)->maxValue(100000)->suffixIcon('heroicon-m-users'),
                        'phone' => TextInput::make('phone')->tel()->maxLength(191),
                        'website' => EventCatalogFormFields::url('website')->columnSpanFull(),
                        'description' => Textarea::make('description')->maxLength(2000)->rows(4)->autosize()->columnSpanFull(),
                    ])
                    ->columns(2),
                'address_section' => Section::make('address')
                    ->schema([
                        'address' => TextInput::make('address')->maxLength(191)->columnSpanFull(),
                        'city' => TextInput::make('city')->required()->maxLength(191),
                        'country' => TextInput::make('country')->maxLength(191)->default('Italia'),
                    ])
                    ->columns(2),
            ])->columnSpan(['lg' => 2]),

            'side' => Group::make([
                'map' => Section::make('map')
                    ->description(__('meetup::venue_form.sections.map.description'))
                    ->schema([
                        'latitude' => TextInput::make('latitude')->numeric()->minValue(-90)->maxValue(90)->requiredWith('longitude'),
                        'longitude' => TextInput::make('longitude')->numeric()->minValue(-180)->maxValue(180)->requiredWith('latitude'),
                        'events_count' => EventCatalogFormFields::eventsCount(),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ];
    }
}
