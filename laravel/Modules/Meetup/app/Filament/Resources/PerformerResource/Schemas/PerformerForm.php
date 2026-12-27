<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\PerformerResource\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Modules\Meetup\Filament\Schemas\EventCatalogFormFields;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Modulo relatore come quello evento: a sinistra profilo (nome, ruolo, azienda, biografia) e link, a destra foto e
 * contatto riservato; in modifica il numero di eventi collegati. Usato anche dal form evento per creare un relatore
 * senza uscire dalla pagina (createOptionForm).
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class PerformerForm extends XotBaseResourceForm
{
    /** Foto: piccola e quadrata, basta per l'avatar in pagina. */
    public const int PHOTO_MAX_KB = 2048;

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
                'profile' => Section::make('profile')
                    ->schema([
                        'name' => TextInput::make('name')->required()->maxLength(191),
                        'type' => ToggleButtons::make('type')
                            ->options(self::typeOptions())
                            ->icons(['speaker' => 'heroicon-m-microphone', 'host' => 'heroicon-m-hand-raised', 'moderator' => 'heroicon-m-chat-bubble-left-right'])
                            ->default('speaker')
                            ->inline()
                            ->required(),
                        'company' => TextInput::make('company')->maxLength(191),
                        'bio' => Textarea::make('bio')->maxLength(2000)->rows(5)->autosize(),
                    ]),
                'links' => Section::make('links')
                    ->schema([
                        'website' => EventCatalogFormFields::url('website'),
                        'linkedin' => EventCatalogFormFields::url('linkedin'),
                        // Nome utente, senza @ ne' URL: il sito costruisce il link.
                        'github' => TextInput::make('github')->maxLength(39)->prefix('github.com/')->regex('/^[A-Za-z0-9-]+$/'),
                        'twitter' => TextInput::make('twitter')->maxLength(15)->prefix('@')->regex('/^[A-Za-z0-9_]+$/'),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ])->columnSpan(['lg' => 2]),

            'side' => Group::make([
                'photo_section' => Section::make('photo')
                    ->schema([
                        // Dentro SafeImageUpload la chiave automatica sarebbe del modulo UI: etichetta esplicita, nascosta a vista
                        // perche' la sezione ha lo stesso titolo.
                        'photo' => SafeImageUpload::make('photo', self::PHOTO_MAX_KB)
                            ->label(__('meetup::performer_form.fields.photo.label'))
                            ->hiddenLabel()
                            ->helperText(__('meetup::performer_form.fields.photo.helper_text'))
                            ->disk('public')
                            ->directory('performers')
                            ->visibility('public')
                            ->avatar()
                            ->imageEditor()
                            ->circleCropper()
                            ->alignCenter(),
                    ]),
                'contact' => Section::make('contact')
                    ->schema([
                        'email' => TextInput::make('email')->email()->maxLength(191),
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
    public static function typeOptions(): array
    {
        return [
            'speaker' => (string) __('meetup::performer_form.fields.type.options.speaker'),
            'host' => (string) __('meetup::performer_form.fields.type.options.host'),
            'moderator' => (string) __('meetup::performer_form.fields.type.options.moderator'),
        ];
    }
}
