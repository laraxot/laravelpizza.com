<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Modules\Job\Models\Export;
use Modules\Job\Models\FailedImportRow;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Import;
use Modules\Job\Models\Job;
use Modules\Job\Models\JobBatch;
use Modules\Job\Models\JobManager;
use Modules\Job\Tests\TestCase;

/*
 * Ogni factory del monitor job crea un record che si rilegge: le colonne sono quelle delle migrazioni.
 * Doc: Modules/Job/docs/factories.md
 */
uses(TestCase::class);

it('crea e rilegge un record con la factory', function (string $modelClass): void {
    /** @var class-string<Model> $modelClass */
    $record = $modelClass::factory()->create();

    $stored = $modelClass::query()->find($record->getKey());

    expect($stored)->toBeInstanceOf($modelClass)
        ->and((string) $stored?->getKey())->toBe((string) $record->getKey());
})->with([
    'job falliti' => [FailedJob::class],
    'esecuzioni dei job' => [JobManager::class],
    'esportazioni' => [Export::class],
    'importazioni' => [Import::class],
    'righe scartate' => [FailedImportRow::class],
    'lotti' => [JobBatch::class],
    'job in coda' => [Job::class],
]);

it('salva il job fallito con payload leggibile e senza timestamp di Eloquent', function (): void {
    $failed = FailedJob::factory()->create();
    $stored = FailedJob::query()->findOrFail($failed->getKey());

    expect($stored->payload)->toHaveKey('displayName')
        ->and($stored->failed_at)->not->toBeNull()
        ->and($stored->timestamps)->toBeFalse();
});

it('registra gli stati delle esecuzioni dei job', function (): void {
    expect(JobManager::factory()->create()->status)->toBe('succeeded')
        ->and(JobManager::factory()->failed()->create()->status)->toBe('failed')
        ->and(JobManager::factory()->running()->create()->status)->toBe('running');
});

it('salva le date dei lotti e dei job in coda come interi Unix', function (): void {
    $batch = JobBatch::factory()->failing()->create();
    $job = Job::factory()->reserved()->create();

    $batchRow = $batch->getConnection()->table($batch->getTable())->where('id', $batch->getKey())->first();
    $jobRow = $job->getConnection()->table($job->getTable())->where('id', $job->getKey())->first();

    expect(is_object($batchRow) && is_numeric($batchRow->created_at))->toBeTrue()
        ->and(is_object($jobRow) && is_numeric($jobRow->created_at))->toBeTrue()
        ->and(JobBatch::query()->findOrFail($batch->getKey())->hasFailures())->toBeTrue()
        ->and(Job::query()->findOrFail($job->getKey())->status)->toBe('running');
});
