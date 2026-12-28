<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\JobManager;

/**
 * Esecuzione di un job registrata dal monitor (`job_managers`): avviata, finita o fallita.
 *
 * @extends Factory<JobManager>
 *
 * @see Modules/Job/docs/factories.md
 */
class JobManagerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<JobManager>
     */
    protected $model = JobManager::class;

    /**
     * Nomi di job plausibili per i dati demo (usati anche da FailedJobFactory).
     *
     * @var list<string>
     */
    public const array DEMO_JOBS = ['App\\Jobs\\SendNewsletterJob', 'App\\Jobs\\SyncEventsJob', 'App\\Jobs\\GenerateSitemapJob'];

    /**
     * Di default un'esecuzione riuscita; `failed()` e `running()` per gli altri stati.
     *
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/factories.md
     */
    public function definition(): array
    {
        $startedAt = now()->subMinutes(fake()->numberBetween(2, 600));

        return [
            'job_id' => (string) fake()->unique()->numberBetween(1, 1_000_000),
            'name' => self::DEMO_JOBS[array_rand(self::DEMO_JOBS)],
            'queue' => 'default',
            'started_at' => $startedAt,
            'finished_at' => $startedAt->copy()->addSeconds(fake()->numberBetween(1, 90)),
            'failed' => false,
            'attempt' => 1,
            'progress' => 100,
            'exception_message' => null,
        ];
    }

    /**
     * @see Modules/Job/docs/factories.md
     */
    public function failed(): static
    {
        return $this->state(fn (): array => [
            'failed' => true,
            'progress' => null,
            'exception_message' => 'RuntimeException: '.fake()->sentence(),
        ]);
    }

    /**
     * @see Modules/Job/docs/factories.md
     */
    public function running(): static
    {
        return $this->state(fn (): array => [
            'finished_at' => null,
            'progress' => fake()->numberBetween(5, 95),
        ]);
    }
}
