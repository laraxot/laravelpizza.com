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

    /** Campanella delle notifiche (prima iscrizione, evento quasi pieno o pieno): Modules/Meetup/docs/back-office-panels.md */
    protected bool $databaseNotifications = true;
}
