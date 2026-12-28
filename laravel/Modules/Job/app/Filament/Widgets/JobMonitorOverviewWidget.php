<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Job\Filament\Resources\FailedJobResource;
use Modules\Job\Filament\Resources\JobBatchResource;
use Modules\Job\Filament\Resources\JobManagerResource;
use Modules\Job\Filament\Resources\JobsWaitingResource;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Job;
use Modules\Job\Models\JobBatch;
use Modules\Job\Models\JobManager;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

/**
 * Riepilogo delle code per il Job Monitor (nome distinto dal `QueueOverviewWidget` della dashboard del modulo condiviso): job in coda (e in esecuzione), job falliti, esecuzioni delle ultime 24 ore
 * con l'esito, lotti in corso. Ogni riquadro porta all'elenco relativo; il colore dice se c'e' da intervenire.
 *
 * Solo letture sul database: nessun comando artisan (prima la pagina lanciava `queue:monitor` e `worker:check`, che
 * avviava un `queue:listen` a ogni visita).
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobMonitorOverviewWidget extends XotBaseStatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    protected int|string|array $columnSpan = 'full';

    /**
     * @return array<int, Stat>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    protected function getStats(): array
    {
        $waiting = Job::query()->whereNull('reserved_at')->count();
        $running = Job::query()->whereNotNull('reserved_at')->count();
        $failed = FailedJob::query()->count();
        $runs = JobManager::query()->where('started_at', '>=', now()->subDay());
        $runsTotal = (clone $runs)->count();
        $runsFailed = (clone $runs)->where('failed', true)->count();
        $batchesRunning = JobBatch::query()->whereNull('cancelled_at')->whereNull('finished_at')->count();
        $batchesFailing = JobBatch::query()->where('failed_jobs', '>', 0)->count();

        return [
            Stat::make($this->label('waiting.label'), $waiting)
                ->description($this->label('waiting.description', ['running' => $running]))
                ->icon('heroicon-o-queue-list')
                ->color($waiting > 0 ? 'warning' : 'gray')
                ->url(JobsWaitingResource::getUrl('index')),
            Stat::make($this->label('failed.label'), $failed)
                ->description($this->label($failed > 0 ? 'failed.some' : 'failed.none'))
                ->icon('heroicon-o-exclamation-triangle')
                ->color($failed > 0 ? 'danger' : 'success')
                ->url(FailedJobResource::getUrl('index')),
            Stat::make($this->label('runs.label'), $runsTotal)
                ->description($this->label('runs.description', ['succeeded' => $runsTotal - $runsFailed, 'failed' => $runsFailed]))
                ->icon('heroicon-o-play-circle')
                ->color($runsFailed > 0 ? 'danger' : 'success')
                ->url(JobManagerResource::getUrl('index')),
            Stat::make($this->label('batches.label'), $batchesRunning)
                ->description($this->label('batches.description', ['failing' => $batchesFailing]))
                ->icon('heroicon-o-rectangle-stack')
                ->color($batchesFailing > 0 ? 'danger' : 'gray')
                ->url(JobBatchResource::getUrl('index')),
        ];
    }

    /**
     * @param  array<string, int>  $replace
     */
    private function label(string $key, array $replace = []): string
    {
        $label = __('job::job_monitor.stats.'.$key, $replace);

        return is_string($label) ? $label : $key;
    }
}
