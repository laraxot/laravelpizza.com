<?php

declare(strict_types=1);

namespace Modules\Job\Actions\Queue;

use Illuminate\Support\Facades\Artisan;
use Spatie\QueueableAction\QueueableAction;

/**
 * Rimette in coda i job falliti con `queue:retry`: uno (per uuid) o tutti.
 *
 * Unico punto usato dall'elenco dei job falliti e dal riquadro del Job Monitor, cosi' il comando e i suoi argomenti
 * non sono ripetuti in ogni pulsante.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class RetryFailedJobsAction
{
    use QueueableAction;

    /**
     * @param  string|null  $uuid  uuid del job fallito; `null` = tutti
     */
    public function execute(?string $uuid = null): void
    {
        Artisan::call('queue:retry', ['id' => [$uuid ?? 'all']]);
    }
}
