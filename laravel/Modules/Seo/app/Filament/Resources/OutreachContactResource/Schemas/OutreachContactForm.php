<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources\OutreachContactResource\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Modules\Seo\Models\OutreachContact;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class OutreachContactForm extends XotBaseResourceForm
{
    /** @return array<string, Field> */
    public function getFormSchema(): array
    {
        return [
            'name' => TextInput::make('name')->required()->maxLength(191),
            'email' => TextInput::make('email')->email()->maxLength(191),
            'website' => TextInput::make('website')->url()->maxLength(500),
            'topic' => TextInput::make('topic')->maxLength(100),
            'notes' => Textarea::make('notes')->rows(3)->columnSpanFull(),
            'status' => Select::make('status')
                ->options(array_combine(OutreachContact::STATUSES, array_map(static fn (string $s): string => \trans_string('seo::outreach.status.'.$s), OutreachContact::STATUSES)))
                ->default('new')
                ->required(),
            'draft_subject' => TextInput::make('draft_subject')->maxLength(250)->columnSpanFull(),
            'draft_body' => Textarea::make('draft_body')->rows(10)->columnSpanFull(),
            'pitch_url' => TextInput::make('pitch_url')->url()->maxLength(500),
            'earned_link' => TextInput::make('earned_link')->url()->maxLength(500),
        ];
    }
}
