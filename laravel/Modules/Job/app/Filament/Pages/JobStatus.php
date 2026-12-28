<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Pages;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Artisan;
use InvalidArgumentException;
use Modules\Job\Actions\Console\AssertAllowedArtisanCommandAction;
use Modules\Job\Filament\Widgets\QueueConfigurationWidget;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Override;

/**
 * Job Status: configurazione delle code (widget in sola lettura) e comandi di manutenzione delle code, ognuno con la
 * sua descrizione in italiano; chi cancella dati chiede conferma. L'output dell'ultimo comando compare sotto, con escape.
 *
 * Prima: pulsanti rossi con il solo nome del comando, un pulsante "zibibbo" che chiamava un metodo inesistente,
 * l'output stampato senza escape e il widget orologio, che lanciava `queue:listen` dentro la richiesta web.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobStatus extends XotBasePage
{
    // Titolo, etichetta, gruppo, icona e ordine nel menu dal file di lingua della pagina (job_status.php).
    use NavigationLabelTrait;
    use SuperAdminOnlyTrait;

    /**
     * Comando => cancella dati (chiede conferma). Esclusi perche' non utilizzabili da un pulsante: `queue:forget` e
     * `queue:retry-batch` (vogliono un ID), `queue:listen`/`queue:work` (restano appesi), `queue:monitor` (vuole le code).
     *
     * @var array<string, bool>
     */
    private const array COMMANDS = [
        'queue:retry all' => false,
        'queue:failed' => false,
        'queue:restart' => false,
        'worker:check' => false,
        'route:list' => false,
        'queue:prune-batches' => true,
        'queue:prune-failed' => true,
        'queue:flush' => true,
        'queue:clear' => true,
    ];

    public string $out = '';

    protected string $view = 'job::filament.pages.job-status';

    /**
     * @return array<class-string>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public function getHeaderWidgets(): array
    {
        return [
            QueueConfigurationWidget::class,
        ];
    }

    /**
     * Esegue solo i comandi esposti dai pulsanti (match esatto, nessun argomento libero).
     *
     * canAccess() protegge l'apertura della pagina, non le chiamate Livewire gia' montate:
     * l'autorizzazione va quindi ripetuta qui.
     *
     * @throws AuthorizationException se l'utente non e' super-admin
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function artisan(string $cmd): void
    {
        if (! static::canAccess()) {
            throw new AuthorizationException;
        }

        $this->out = '';

        try {
            app(AssertAllowedArtisanCommandAction::class)->execute($cmd, $this->getAllowedCommands());
        } catch (InvalidArgumentException) {
            return;
        }

        Artisan::call($cmd);
        $this->out .= Artisan::output();
    }

    /**
     * Allowlist a match esatto: i comandi dei pulsanti, senza passare dalle traduzioni.
     *
     * @return list<string>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getAllowedCommands(): array
    {
        return array_keys(self::COMMANDS);
    }

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function getViewData(): array
    {
        return [
            'acts' => $this->getActs(),
        ];
    }

    /**
     * Pulsanti della pagina: comando, descrizione tradotta e se cancella dati (`danger`, chiede conferma).
     *
     * @return list<object{name: string, label: string, danger: bool}>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getActs(): array
    {
        $acts = [];
        foreach (self::COMMANDS as $name => $danger) {
            $label = __('job::job_status.commands.'.str_replace([':', ' ', '-'], '_', $name));
            $acts[] = (object) ['name' => $name, 'label' => is_string($label) ? $label : $name, 'danger' => $danger];
        }

        return $acts;
    }
}
