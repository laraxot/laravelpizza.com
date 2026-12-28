<?php

declare(strict_types=1);

namespace Modules\Notify\Models\Policies;

use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredCrudAbilities;

/**
 * Prima il modello non aveva policy e Filament, senza policy, consente tutto a chi apre il pannello.
 *
 * @see Modules/Xot/docs/panel-authorization.md
 */
class NotificationLogPolicy extends NotifyBasePolicy
{
    use DeniesUndeclaredCrudAbilities;
}
