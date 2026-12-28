<?php

declare(strict_types=1);

use Modules\Job\Filament\Pages\JobMonitor;
use Modules\Job\Filament\Pages\JobStatus;
use Modules\Job\Filament\Resources\JobBatchResource\Tables\JobBatchesTable;
use Modules\Job\Filament\Resources\JobManagerResource;
use Modules\Job\Filament\Resources\JobManagerResource\Tables\JobManagersTable;
use Modules\Job\Filament\Widgets\FailedJobsWidget;
use Modules\Job\Filament\Widgets\JobMonitorOverviewWidget;
use Modules\Job\Filament\Widgets\LatestJobRunsWidget;
use Modules\Job\Models\JobBatch;
use Modules\Job\Models\JobManager;
use Modules\Job\Tests\TestCase;

/*
 * Pagine del pannello Job riviste (issue laraxot/laravelpizza.com#625): Job Monitor fatto di widget, Job Status con
 * comandi descritti, stati dei lotti e delle esecuzioni, registro delle esecuzioni in sola lettura.
 * Doc: Modules/Job/docs/admin-panel-pages.md
 */
uses(TestCase::class);

it('builds the job monitor from widgets, without artisan commands', function (): void {
    $page = new JobMonitor;
    $header = (new ReflectionMethod($page, 'getHeaderWidgets'))->invoke($page);
    $footer = (new ReflectionMethod($page, 'getFooterWidgets'))->invoke($page);

    expect($header)->toBe([JobMonitorOverviewWidget::class])
        ->and($footer)->toBe([FailedJobsWidget::class, LatestJobRunsWidget::class]);
});

it('derives the batch status from cancellation, end and failures', function (): void {
    expect(JobBatch::factory()->make()->getStatus())->toBe('completed')
        ->and(JobBatch::factory()->failing()->make()->getStatus())->toBe('with_failures')
        ->and(JobBatch::factory()->pending()->make()->getStatus())->toBe('running')
        ->and(JobBatch::factory()->make(['cancelled_at' => now()])->getStatus())->toBe('cancelled');
});

it('filters the batches by status with the same rules as the model', function (): void {
    $completed = JobBatch::factory()->create();
    $failing = JobBatch::factory()->failing()->create();
    $running = JobBatch::factory()->pending()->create();

    $filter = (new JobBatchesTable)->getTableFilters()['status'];
    $ids = static fn (string $status): array => $filter->apply(JobBatch::query(), ['value' => $status])->pluck('id')->all();

    expect($ids('completed'))->toContain($completed->id)->not->toContain($failing->id)->not->toContain($running->id)
        ->and($ids('with_failures'))->toContain($failing->id)->not->toContain($completed->id)
        ->and($ids('running'))->toContain($running->id)->not->toContain($completed->id);
});

it('computes and formats the duration of a run', function (): void {
    $run = JobManager::factory()->make(['started_at' => now()->subSeconds(185), 'finished_at' => now()]);

    expect($run->getDurationInSeconds())->toBe(185)
        ->and(JobManagersTable::formatDuration(185))->toBe('3 min 5 s')
        ->and(JobManagersTable::formatDuration(45))->toBe('45 s')
        ->and(JobManagersTable::formatDuration(7260))->toBe('2 h 1 min')
        ->and(JobManagersTable::formatDuration(null))->toBeNull()
        ->and(JobManager::factory()->running()->make()->getDurationInSeconds())->toBeNull();
});

it('translates the run statuses', function (string $status): void {
    expect(JobManagersTable::statusLabel($status))->toBe(__('job::job_manager.status_values.'.$status))
        ->not->toContain('job::');
})->with(['running', 'succeeded', 'failed']);

it('keeps the job runs read-only: list only, no create or edit', function (): void {
    expect(array_keys(JobManagerResource::getPages()))->toBe(['index'])
        ->and(JobManagerResource::canCreate())->toBeFalse()
        ->and(JobManagerResource::canEdit(JobManager::factory()->make()))->toBeFalse();
});

it('describes every job status command in the language file and asks confirmation only for destructive ones', function (): void {
    $acts = (new JobStatus)->getActs();

    foreach ($acts as $act) {
        expect($act->label)->not->toContain('job::')->not->toBe($act->name);
    }

    $dangerous = array_values(array_map(
        static fn (object $act): string => $act->name,
        array_filter($acts, static fn (object $act): bool => $act->danger),
    ));
    expect($dangerous)->toBe(['queue:prune-batches', 'queue:prune-failed', 'queue:flush', 'queue:clear']);
});
