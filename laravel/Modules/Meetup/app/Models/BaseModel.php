<?php

declare(strict_types=1);

namespace Modules\Meetup\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Xot\Models\XotBaseModel;

/**
 * Class BaseModel.
 */
abstract class BaseModel extends XotBaseModel
{
    /** @var string */
    protected $connection = 'meetup';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'uuid' => 'string',
            'published_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
            'updated_by' => 'string',
            'created_by' => 'string',
            'deleted_by' => 'string',
        ];
    }

    /**
     * URL pubblico di un'immagine caricata dal pannello (copertina, foto del relatore, logo dello sponsor): i file stanno
     * sul disco `public` (serve `php artisan storage:link`); URL assoluti e percorsi gia' pubblici restano com'erano.
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    protected function publicImageUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
