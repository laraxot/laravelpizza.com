<?php

declare(strict_types=1);

namespace Modules\Job\Models\Policies;

use Modules\Xot\Models\Policies\Concerns\DeniesUndeclaredCrudAbilities;

/**
 * @see Modules/Xot/docs/panel-authorization.md
 */
class FailedImportRowPolicy extends JobBasePolicy
{
    use DeniesUndeclaredCrudAbilities;
}
