<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Panel;
use Illuminate\Support\Facades\Auth;
use Modules\Xot\Actions\Panel\GetAccessiblePanelsAction;
use Modules\Xot\Filament\Widgets\PanelsHubWidget;
use Webmozart\Assert\Assert;

/**
 * Pagina iniziale del pannello principale `/admin`: hub dei pannelli dei moduli.
 *
 * @see Modules/Xot/docs/panels-per-tenant.md
 */
class MainDashboard extends XotBaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected string $view = 'xot::filament.pages.dashboard';

    // protected static string $routePath = 'main';

    protected static ?int $navigationSort = 1;

    /** Solo nel pannello principale (`XotBaseMainPanelProvider` la aggiunge a mano): nel pannello Xot era un doppione di Dashboard. */
    protected static bool $isDiscovered = false;

    /**
     * Use the canonical slug so Filament resolves the home link to this page
     * at route name `filament.{panel}.pages.dashboard`.
     */
    public static function getSlug(?Panel $panel = null): string
    {
        unset($panel);

        return 'dashboard';
    }

    /**
     * Nessun pannello: la home pubblica. Un solo pannello: dritti li' (l'organizzatore entra nel suo). Due o piu'
     * (il super-admin, chi amministra piu' moduli): l'hub con una scheda per pannello. Prima il conteggio usava i soli
     * ruoli `{modulo}::admin`, e il super-admin, che non ne ha, finiva sulla home pubblica.
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public function mount(): void
    {
        $user = Auth::user();
        Assert::notNull($user, '['.__LINE__.']['.class_basename($this).']');

        $panels = app(GetAccessiblePanelsAction::class)->execute($user);

        if ($panels === []) {
            $this->redirect('/'.app()->getLocale());

            return;
        }

        if (count($panels) === 1) {
            $this->redirect($panels[0]['url']);
        }
    }

    public function getTitle(): string
    {
        return (string) __('xot::panel.hub.heading');
    }

    public static function getNavigationLabel(): string
    {
        return (string) __('xot::panel.hub.heading');
    }

    /**
     * @return array<string, mixed>
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    public function getWidgets(): array
    {
        return ['panels_hub' => PanelsHubWidget::class];
    }

    /**
     * Ottiene il numero di colonne per i widget.
     *
     * @return int|array<string, int|string|null>
     */
    public function getColumns(): int|array
    {
        return 1;
    }
}
