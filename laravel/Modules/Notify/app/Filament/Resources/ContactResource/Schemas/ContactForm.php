<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\ContactResource\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Modules\Notify\Enums\ContactTypeEnum;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * Modulo del contatto sui campi veri della tabella `contacts` (tipo, valore, nome, cognome, verifica): prima chiedeva
 * `name`, `email`, `phone`, colonne che non esistono, e la modifica partiva vuota e non salvava niente.
 *
 * @see Modules/Notify/docs/admin-panel-pages.md
 */
class ContactForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     *
     * @see Modules/Notify/docs/admin-panel-pages.md
     */
    public function getFormSchema(): array
    {
        return [
            'recipient' => Section::make('recipient')
                ->schema([
                    Select::make('contact_type')->options(ContactTypeEnum::class)->required(),
                    TextInput::make('value')->required()->maxLength(255),
                    TextInput::make('first_name')->maxLength(255),
                    TextInput::make('last_name')->maxLength(255),
                    DateTimePicker::make('verified_at')->native(false)->displayFormat('d/m/Y H:i'),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ];
    }
}
