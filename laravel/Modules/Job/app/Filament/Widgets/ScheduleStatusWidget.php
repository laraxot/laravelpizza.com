<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

/**
 * Gemello Filament del ritirato Http\Livewire\Schedule\Status.
 */
class ScheduleStatusWidget extends XotBaseWidget
{
    use SuperAdminOnlyTrait;

    public string $out = '';

    /** @var view-string */
    protected string $view = 'job::filament.widgets.schedule-status';

    protected int|string|array $columnSpan = 'full';

    /**
     * I metodi pubblici sono chiamabili dal client Livewire: il controllo sta qui, non solo nella vista.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function artisan(string $cmd): void
    {
        abort_unless(static::canAccess(), 403);

        if (! in_array($cmd, $this->getAllowedCommands(), true)) {
            return;
        }

        $this->out .= '<hr/>';
        Artisan::call($cmd);
        $this->out .= e(Artisan::output());
        $this->out .= '<hr/>';
    }

    /**
     * @return array<int, string>
     */
    public function getAllowedCommands(): array
    {
        return [
            'job:schedule-list',
            'schedule:clear-cache',
            'schedule:list',
            'schedule:run',
            'schedule:test',
            'schedule-monitor:sync',
            'schedule-monitor:list',
        ];
    }

    /**
     * Esegue comandi sul server: visibile al solo super-admin.
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[\Override]
    public static function canView(): bool
    {
        return static::canAccess();
    }
}
