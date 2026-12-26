<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Blocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Modules\UI\Filament\Components\SafeImageUpload;

final class Hero
{
    /**
     * @see Modules/UI/docs/media-upload.md
     */
    public static function make(string $name = 'hero', string $context = 'form'): Block
    {
        // ---------------
        return Block::make($name)->schema([
            TextInput::make('title'),
            RichEditor::make('text'),
            SafeImageUpload::make('background')
                // niente ->preserveFilenames(): conservare il nome scelto dal client su un disco servito dal web permette di caricare un .php eseguibile (audit DCP-181, B-1)
                ->directory('blocks'),
            /*
             * RadioImage::make('view')
             * ->options($options),
             * // */
            /*
             * Select::make('_tpl')
             * ->options($views),
             * //*/
            Repeater::make('buttons')
                ->schema([
                    TextInput::make('label')->required(),
                    TextInput::make('class'),
                    TextInput::make('link'),
                ])
                ->columns(3),
        ]);
    }
}
