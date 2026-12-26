<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Blocks;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\Xot\Filament\Blocks\XotBaseBlock;

final class InfoBlock extends XotBaseBlock
{
    /**
     * @see Modules/UI/docs/media-upload.md
     */
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')->required()->label(\trans_string('cms::blocks.info.fields.title')),
            RichEditor::make('description')->required()->label(\trans_string('cms::blocks.info.fields.description')),
            SafeImageUpload::make('logo')
                ->required()
                ->label(\trans_string('cms::blocks.info.fields.logo')),
            TextInput::make('copyright')->required()->label(\trans_string('cms::blocks.info.fields.copyright')),
        ];
    }

    public static function getBlockLabel(): string
    {
        return \trans_string('cms::blocks.info.label') ?: 'Info Block';
    }
}
