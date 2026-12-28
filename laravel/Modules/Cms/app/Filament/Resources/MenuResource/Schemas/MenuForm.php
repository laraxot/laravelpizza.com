<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\MenuResource\Schemas;

use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Grid;
use Modules\UI\Filament\Forms\Components\IconPicker;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class MenuForm extends XotBaseResourceForm
{
    /**
     * Icona come nome (`IconPicker`, come nel modulo condiviso): `Menu` e' un modello Sushi su file JSON, non `HasMedia`,
     * e il `SpatieMediaLibraryFileUpload` di prima mandava in 500 la modifica di ogni menu.
     *
     * @return array<int|string, SchemaComponent>
     *
     * @see Modules/Cms/docs/factories.md
     */
    public function getFormSchema(): array
    {
        return [
            TextInput::make('title')->required()->maxLength(2048),
            Repeater::make('items')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('title')->required()->columnSpan(1),
                        TextInput::make('url')
                            ->required()
                            ->columnSpan(1),
                    ]),
                ]),
            Radio::make('target')
                ->options([
                    '_self' => 'Stessa pagina',
                    '_blank' => 'New window',
                ])
                ->default('_self'),
            // Menu non ha media (e' un file JSON del tenant): il caricamento file dava 500 su Modifica. Icona = nome.
            IconPicker::make('icon'),
        ];
    }
}
