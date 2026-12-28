<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\FailedImportRow;
use Modules\Job\Models\Import;

/**
 * Riga scartata da un'importazione (`failed_import_rows`): dati della riga ed errore di validazione.
 *
 * @extends Factory<FailedImportRow>
 *
 * @see Modules/Job/docs/factories.md
 */
class FailedImportRowFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<FailedImportRow>
     */
    protected $model = FailedImportRow::class;

    /**
     * `import_id` ha la chiave esterna verso `imports`: senza importazione la riga non si inserisce.
     *
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/factories.md
     */
    public function definition(): array
    {
        return [
            'import_id' => Import::factory(),
            'data' => ['name' => fake()->company(), 'city' => fake()->city()],
            'validation_error' => 'Il campo email non è un indirizzo valido.',
        ];
    }
}
