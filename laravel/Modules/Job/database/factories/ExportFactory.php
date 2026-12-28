<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\Export;

/**
 * Esportazione Filament completata (`exports`): file CSV, classe dell'exporter, righe elaborate e riuscite.
 *
 * @extends Factory<Export>
 *
 * @see Modules/Job/docs/factories.md
 */
class ExportFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Export>
     */
    protected $model = Export::class;

    /**
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/factories.md
     */
    public function definition(): array
    {
        $total = fake()->numberBetween(1, 500);

        return [
            'completed_at' => now(),
            'file_disk' => 'local',
            'file_name' => 'export-'.fake()->numberBetween(1, 9999).'-events',
            'exporter' => 'App\\Filament\\Exports\\EventExporter',
            'processed_rows' => $total,
            'total_rows' => $total,
            'successful_rows' => $total,
        ];
    }
}
