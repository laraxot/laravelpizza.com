<?php

declare(strict_types=1);

namespace Modules\Notify\Models\Policies;

use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredCrudAbilities;

/**
 * @see Modules/Xot/docs/panel-authorization.md
 */
class NotificationTemplateVersionPolicy extends NotifyBasePolicy
{
    use DeniesUndeclaredCrudAbilities;
}
