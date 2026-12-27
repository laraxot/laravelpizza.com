<?php

declare(strict_types=1);

namespace Modules\Media\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Media\Models\TemporaryUpload;

/**
 * Caricamento temporaneo (`temporary_uploads`): sessione, file, dimensione, tipo e stato.
 *
 * @extends Factory<TemporaryUpload>
 *
 * @see Modules/Media/docs/admin-panel-pages.md
 */
class TemporaryUploadFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<TemporaryUpload>
     */
    protected $model = TemporaryUpload::class;

    /**
     * `file_name` e' obbligatorio nella tabella: con la sola sessione l'insert falliva
     * («Field 'file_name' doesn't have a default value»).
     *
     * @return array<string, mixed>
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    public function definition(): array
    {
        $types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];
        $extension = array_rand($types);
        $mime = $types[$extension];

        return [
            'session_id' => $this->faker->uuid(),
            'file_name' => $this->faker->slug(2).'.'.$extension,
            'file_size' => $this->faker->numberBetween(20_000, 4_000_000),
            'mime_type' => $mime,
            'status' => 'uploading',
        ];
    }

    /**
     * Create temporary upload for a specific session.
     */
    public function forSession(string $sessionId): static
    {
        return $this->state(fn (array $_attributes): array => [
            'session_id' => $sessionId,
        ]);
    }

    /**
     * Create temporary upload for current session.
     */
    public function currentSession(): static
    {
        return $this->state(fn (array $_attributes): array => [
            'session_id' => session()->getId(),
        ]);
    }
}
