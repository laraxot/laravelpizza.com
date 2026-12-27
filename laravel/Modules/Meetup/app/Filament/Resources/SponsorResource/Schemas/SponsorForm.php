<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\SponsorResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Modules\Meetup\Filament\Schemas\EventCatalogFormFields;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Modulo sponsor come quello evento: a sinistra chi e' (nome, sito, descrizione) e il referente, a destra il logo
 * caricato (prima un URL da incollare) e la visibilita' (livello, ordine). Usato anche dal form evento
 * (createOptionForm).
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class SponsorForm extends XotBaseResourceForm
{
    public const int LOGO_MAX_KB = 2048;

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
                        'name' => TextInput::make('name')->required()->maxLength(191),
                        'website' => EventCatalogFormFields::url('website'),
                        'description' => Textarea::make('description')->maxLength(1000)->rows(4)->autosize(),
                    ]),
                'contact' => Section::make('contact')
                    ->schema([
                        'contact_name' => TextInput::make('contact_name')->maxLength(191),
                        'contact_email' => TextInput::make('contact_email')->email()->maxLength(191),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ])->columnSpan(['lg' => 2]),

            'side' => Group::make([
                'logo_section' => Section::make('logo')
                    ->schema([
                        'logo' => SafeImageUpload::make('logo', self::LOGO_MAX_KB)
                            ->label(__('meetup::sponsor_form.fields.logo.label'))
                            ->hiddenLabel()
                            ->helperText(__('meetup::sponsor_form.fields.logo.helper_text'))
                            ->disk('public')
                            ->directory('sponsors')
                            ->visibility('public')
                            ->imageEditor()
                            ->imagePreviewHeight('120'),
                    ]),
                'visibility' => Section::make('visibility')
                    ->schema([
                        'level' => Select::make('level')
                            ->options(self::levelOptions())
                            ->default('community')
                            ->selectablePlaceholder(false)
                            ->required(),
                        'order' => TextInput::make('order')->numeric()->integer()->minValue(0)->maxValue(999)->default(0),
                        'events_count' => EventCatalogFormFields::eventsCount(),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ];
    }

    /**
     * @return array<string, string>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public static function levelOptions(): array
    {
        $options = [];
        foreach (['platinum', 'gold', 'silver', 'bronze', 'community'] as $level) {
            $options[$level] = (string) __('meetup::sponsor_form.fields.level.options.'.$level);
        }

        return $options;
    }
}
