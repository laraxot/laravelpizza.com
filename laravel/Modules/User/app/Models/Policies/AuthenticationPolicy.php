<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredCrudAbilities;

/**
 * @see Modules/Xot/docs/panel-authorization.md
 */
class AuthenticationPolicy extends UserBasePolicy
{
    use DeniesUndeclaredCrudAbilities;
}
