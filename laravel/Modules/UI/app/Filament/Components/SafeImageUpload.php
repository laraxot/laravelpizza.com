<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Components;

use Filament\Forms\Components\FileUpload;

/**
 * Immagini caricate dai pannelli: solo JPEG, PNG e WebP, con un limite di dimensione.
 *
 * `FileUpload::image()` di Filament accetta `image/*`, quindi anche `image/svg+xml`: un SVG con `<script>` salvato su un
 * disco servito dal web (es. `public`, `/storage/...`) esegue JavaScript nell'origine del sito quando qualcuno lo apre.
 * Qui la lista dei tipi è esplicita (regola `mimetypes`, controllata sul contenuto del file, e attributo `accept` del browser).
 * Una sola definizione per tutti i moduli: chi aggiunge un upload di immagini usa `make()` o `apply()`.
 *
 * @see Modules/UI/docs/media-upload.md
 */
final class SafeImageUpload
{
    /** Tipi MIME accettati: niente SVG (eseguibile), niente GIF/BMP/TIFF (inutili e pesanti per il web). */
    public const array MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /** Dimensione massima predefinita, in kilobyte (5 MB). */
    public const int MAX_SIZE_KB = 5120;

    /** @see Modules/UI/docs/media-upload.md */
    public static function make(string $name, int $maxSizeKb = self::MAX_SIZE_KB): FileUpload
    {
        return self::apply(FileUpload::make($name), $maxSizeKb);
    }

    /**
     * Applica la regola a un upload già creato (anche `SpatieMediaLibraryFileUpload`, che estende `FileUpload`).
     *
     * @template TUpload of FileUpload
     *
     * @param  TUpload  $upload
     * @return TUpload
     *
     * @see Modules/UI/docs/media-upload.md
     */
    public static function apply(FileUpload $upload, int $maxSizeKb = self::MAX_SIZE_KB): FileUpload
    {
        $upload->image()
            ->acceptedFileTypes(self::MIME_TYPES)
            ->maxSize($maxSizeKb);

        return $upload;
    }
}
