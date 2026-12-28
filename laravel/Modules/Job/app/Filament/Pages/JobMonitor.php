<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Pages;

use Modules\Job\Filament\Widgets\FailedJobsWidget;
use Modules\Job\Filament\Widgets\LatestJobRunsWidget;
use Modules\Job\Filament\Widgets\JobMonitorOverviewWidget;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Override;

/**
 * Job Monitor: colpo d'occhio sulle code (riepilogo con i conteggi), ultimi job falliti con "Riprova", ultime
 * esecuzioni con l'esito. Tutto da widget Filament che leggono il database.
 *
 * Prima mostrava l'output testuale di `queue:monitor` e `worker:check` (che a ogni visita avviava un `queue:listen`),
 * una tendina che riscriveva `.env` e un pulsante "1000 azioni di prova".
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobMonitor extends XotBasePage
{
    // Titolo, etichetta, gruppo, icona e ordine nel menu dal file di lingua della pagina (job_monitor.php).
    use NavigationLabelTrait;

    protected string $view = 'job::filament.pages.job-monitor';

    /**
     * @return array<class-string>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    protected function getHeaderWidgets(): array
    {
        return [
            JobMonitorOverviewWidget::class,
        ];
    }

    /**
     * @return array<class-string>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    protected function getFooterWidgets(): array
    {
        return [
            FailedJobsWidget::class,
            LatestJobRunsWidget::class,
        ];
    }

    /**
     * Una colonna: le due tabelle sono larghe e si leggono meglio una sotto l'altra.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public function getFooterWidgetsColumns(): int|array
    {
        return 1;
    }
}
