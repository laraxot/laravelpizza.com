<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\Import;

/**
 * Importazione Filament completata (`imports`): file caricato, classe dell'importer, righe elaborate e riuscite.
 *
 * @extends Factory<Import>
 *
 * @see Modules/Job/docs/factories.md
 */
class ImportFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Import>
     */
    protected $model = Import::class;

    /**
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/factories.md
     */
    public function definition(): array
    {
        $total = fake()->numberBetween(1, 500);
        $fileName = 'venues-'.fake()->numberBetween(1, 9999).'.csv';

        return [
            'completed_at' => now(),
            'file_name' => $fileName,
            'file_path' => 'filament_imports/'.$fileName,
            'importer' => 'App\\Filament\\Imports\\VenueImporter',
            'processed_rows' => $total,
            'total_rows' => $total,
            'successful_rows' => $total,
        ];
    }
}
