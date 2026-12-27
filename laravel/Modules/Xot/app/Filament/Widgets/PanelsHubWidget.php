<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Illuminate\Support\Facades\Auth;
use Modules\Xot\Actions\Panel\GetAccessiblePanelsAction;

/**
 * Hub di `/admin`: una scheda per ogni pannello in cui l'utente puo' entrare (titolo, descrizione, link), nell'ordine
 * di `xra.admin_hub`. Sostituisce il redirect alla home pubblica che lasciava il super-admin senza punto d'ingresso.
 *
 * @see Modules/Xot/docs/panels-per-tenant.md
 */
class PanelsHubWidget extends XotBaseWidget
{
    protected string $view = 'xot::filament.widgets.panels-hub';

    protected int|string|array $columnSpan = 'full';

    /** Contenuto della pagina, non un riquadro accessorio: disegnato subito, senza il caricamento differito. */
    protected static bool $isLazy = false;

    /**
     * @return list<array{id: string, title: string, description: string, icon: string, url: string}>
     */
    public function getPanels(): array
    {
        return app(GetAccessiblePanelsAction::class)->execute(Auth::user());
    }
}
