<?php

declare(strict_types=1);

namespace Modules\Meetup\Providers\Filament;

use Modules\Xot\Providers\Filament\XotBasePanelProvider;

/**
 * Pannello organizzatori (`/meetup/admin`).
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class AdminPanelProvider extends XotBasePanelProvider
{
    protected string $module = 'Meetup';

    /**
     * Campanella delle notifiche (prima iscrizione, evento quasi pieno o pieno) sempre accesa in questo pannello,
     * per le versioni di Xot che la leggono dalla proprieta' `$databaseNotifications` (opt-in per pannello).
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    protected bool $databaseNotifications = true;

    /**
     * Stessa scelta per le versioni di Xot che la leggono da `hasDatabaseNotifications()` (default:
     * `xra.disable_database_notifications`): qui resta accesa qualunque sia la scelta per gli altri pannelli,
     * perche' le notifiche all'organizzatore stanno in questo pannello. Niente `#[\Override]`: con lo Xot che usa la
     * proprieta' il metodo non esiste nel padre e l'attributo farebbe fallire il caricamento della classe.
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    protected function hasDatabaseNotifications(): bool
    {
        return true;
    }
}
