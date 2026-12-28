<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\JobBatch;

use function Safe\json_encode;

/**
 * Lotto di job come lo scrive il Bus di Laravel (`job_batches`): id UUID, contatori, date Unix.
 *
 * @extends Factory<JobBatch>
 *
 * @see Modules/Job/docs/factories.md
 */
class JobBatchFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<JobBatch>
     */
    protected $model = JobBatch::class;

    /**
     * Di default un lotto finito senza errori; `failing()` e `pending()` per gli altri stati.
     *
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/factories.md
     */
    public function definition(): array
    {
        $total = fake()->numberBetween(5, 200);
        $createdAt = now()->subMinutes(fake()->numberBetween(5, 2000));

        return [
            'id' => fake()->uuid(),
            'name' => fake()->randomElement(['Invio newsletter', 'Promemoria eventi', 'Import sedi']),
            'total_jobs' => $total,
            'pending_jobs' => 0,
            'failed_jobs' => 0,
            'failed_job_ids' => '[]',
            'options' => [],
            'cancelled_at' => null,
            'created_at' => $createdAt,
            'finished_at' => $createdAt->copy()->addMinutes(fake()->numberBetween(1, 30)),
        ];
    }

    /**
     * @see Modules/Job/docs/factories.md
     */
    public function failing(int $failed = 3): static
    {
        return $this->state(fn (array $attributes): array => [
            'failed_jobs' => $failed,
            'failed_job_ids' => json_encode(array_map(static fn (): string => fake()->uuid(), range(1, $failed))),
        ]);
    }

    /**
     * @see Modules/Job/docs/factories.md
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'pending_jobs' => fake()->numberBetween(1, 20),
            'finished_at' => null,
        ]);
    }
}
