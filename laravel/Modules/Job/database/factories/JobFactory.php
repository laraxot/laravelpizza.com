<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\Job;

/**
 * Job in coda come lo scrive la coda database di Laravel (`jobs`): payload JSON, date Unix.
 *
 * @extends Factory<Job>
 *
 * @see Modules/Job/docs/factories.md
 */
class JobFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Job>
     */
    protected $model = Job::class;

    /**
     * Di default un job in attesa; `reserved()` per uno in esecuzione.
     *
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/factories.md
     */
    public function definition(): array
    {
        $job = JobManagerFactory::DEMO_JOBS[array_rand(JobManagerFactory::DEMO_JOBS)];

        return [
            'queue' => 'default',
            'payload' => [
                'uuid' => fake()->uuid(),
                'displayName' => $job,
                'job' => 'Illuminate\\Queue\\CallQueuedHandler@call',
                'maxTries' => null,
                'data' => ['commandName' => $job],
            ],
            'attempts' => 0,
            'reserved_at' => null,
            'available_at' => now()->addMinutes(fake()->numberBetween(0, 30))->getTimestamp(),
            'created_at' => now(),
        ];
    }

    /**
     * @see Modules/Job/docs/factories.md
     */
    public function reserved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'attempts' => 1,
            'reserved_at' => now()->getTimestamp(),
        ]);
    }
}
