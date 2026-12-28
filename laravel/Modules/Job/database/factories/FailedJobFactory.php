<?php

declare(strict_types=1);

namespace Modules\Job\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Job\Models\FailedJob;

/**
 * Job fallito come lo scrive il queue worker di Laravel (`failed_jobs`): id auto-incrementale, uuid, payload JSON.
 *
 * @extends Factory<FailedJob>
 *
 * @see Modules/Job/docs/factories.md
 */
class FailedJobFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<FailedJob>
     */
    protected $model = FailedJob::class;

    /**
     * Niente `id`: lo assegna l'auto-increment (un numero a caso poteva collidere con una riga vera).
     *
     * @return array<string, mixed>
     *
     * @see Modules/Job/docs/factories.md
     */
    public function definition(): array
    {
        $uuid = fake()->uuid();
        $job = JobManagerFactory::DEMO_JOBS[array_rand(JobManagerFactory::DEMO_JOBS)];

        return [
            'uuid' => $uuid,
            'connection' => 'database',
            'queue' => 'default',
            'payload' => [
                'uuid' => $uuid,
                'displayName' => $job,
                'job' => 'Illuminate\\Queue\\CallQueuedHandler@call',
                'maxTries' => null,
                'attempts' => 1,
                'data' => ['commandName' => $job],
            ],
            'exception' => 'RuntimeException: '.fake()->sentence()."\n#0 {main}",
            'failed_at' => now(),
        ];
    }
}
