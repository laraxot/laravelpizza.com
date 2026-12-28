<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

/**
 * Configurazione delle code per la pagina Job Status, in sola lettura dalla config: connessione e driver (con cosa
 * comporta: "sync" = nessun worker), dove finiscono i job falliti e i lotti, dopo quanto un job bloccato riparte.
 *
 * Prima la pagina mostrava una tendina che riscriveva `QUEUE_CONNECTION` nel file `.env` dal browser: la configurazione
 * si cambia nel deploy, non dal pannello.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class QueueConfigurationWidget extends XotBaseStatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    /**
     * @return array<int, Stat>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    protected function getStats(): array
    {
        $connection = $this->configString('queue.default', 'sync');
        $driver = $this->configString('queue.connections.'.$connection.'.driver', $connection);
        $retryAfter = config('queue.connections.'.$connection.'.retry_after');
        $failedDriver = $this->configString('queue.failed.driver', 'null');
        $failedTable = $this->configString('queue.failed.table', '—');
        $batchTable = $this->configString('queue.batching.table', '—');

        $driverHint = __('job::job_status.config.driver_hints.'.$driver);

        return [
            Stat::make($this->label('connection'), $connection)
                ->description(is_string($driverHint) && $driverHint !== 'job::job_status.config.driver_hints.'.$driver ? $driverHint : $driver)
                ->icon('heroicon-o-server-stack')
                ->color($driver === 'sync' ? 'warning' : 'success'),
            Stat::make($this->label('failed'), $failedTable)
                ->description($failedDriver)
                ->icon('heroicon-o-exclamation-triangle'),
            Stat::make($this->label('batches'), $batchTable)
                ->icon('heroicon-o-rectangle-stack'),
            Stat::make($this->label('retry_after'), is_numeric($retryAfter) ? $retryAfter.' s' : '—')
                ->description($this->label('retry_after_hint'))
                ->icon('heroicon-o-clock'),
        ];
    }

    private function configString(string $key, string $default): string
    {
        $value = config($key);

        return is_string($value) && $value !== '' ? $value : $default;
    }

    private function label(string $key): string
    {
        $label = __('job::job_status.config.'.$key);

        return is_string($label) ? $label : $key;
    }
}
