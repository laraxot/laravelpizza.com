<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources\SocialPostResource\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Modules\Seo\Models\SocialPost;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class SocialPostForm extends XotBaseResourceForm
{
    /** @return array<string, Component|Field> */
    public function getFormSchema(): array
    {
        return [
            'channel' => Select::make('channel')
                ->options(array_combine(SocialPost::CHANNELS, SocialPost::CHANNELS))
                ->required(),
            'text' => Textarea::make('text')
                ->required()
                ->rows(6)
                ->maxLength(2000)
                ->columnSpanFull(),
            'url' => TextInput::make('url')
                ->url()
                ->maxLength(500),
        ];
    }
}
