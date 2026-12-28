<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\AttachmentResource\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Utilities\Get;
use Modules\Cms\Enums\AttachmentDiskEnum;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

/**
 * @see Modules/Xot/docs/panel-authorization.md
 */
class AttachmentForm extends XotBaseResourceForm
{
    /** Documenti e immagini che il browser non esegue. */
    public const array ACCEPTED_TYPES = [
        ...SafeImageUpload::MIME_TYPES,
        'application/pdf',
        'application/zip',
        'text/plain',
        'text/csv',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.oasis.opendocument.spreadsheet',
    ];

    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'title' => TextInput::make('title')->required(),
            'slug' => TextInput::make('slug')->required(),
            'description' => Textarea::make('description'),
            'disk' => Select::make('disk')->options(AttachmentDiskEnum::class),
            'attachment' => FileUpload::make('attachment')
                ->directory('attachments')
                // niente ->preserveFilenames(): il nome scelto dal client su un disco servito dal web permette di caricare un .php eseguibile (audit DCP-181, B-1)
                // Niente HTML ne' SVG: aperti da /storage eseguirebbero JavaScript nell'origine del sito.
                ->acceptedFileTypes(self::ACCEPTED_TYPES)
                ->maxSize(10240)
                ->multiple(false)
                ->downloadable()
                ->openable()
                ->disk(fn (Get $get) => $get('disk')),
        ];
    }
}
