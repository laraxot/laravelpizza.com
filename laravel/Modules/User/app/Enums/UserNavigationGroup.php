<?php

declare(strict_types=1);

namespace Modules\User\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Gruppi del menu del pannello Utenti. Filament ordina i gruppi enum nell'ordine dei casi e ne prende l'etichetta
 * tradotta: un solo posto per nome e ordine, invece di un gruppo scritto a mano nel file di lingua di ogni risorsa
 * (da li' venivano "Authentication" accanto ad "Autenticazione" e "Gestione Utenti" accanto a "Gestione accessi").
 *
 * @see Modules/User/docs/admin-panel-navigation.md
 */
enum UserNavigationGroup: string implements HasLabel
{
    case People = 'people';
    case Access = 'access';
    case Settings = 'settings';

    public function getLabel(): string
    {
        return (string) __('user::navigation_group.'.$this->value);
    }
}
