<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Concerns;

use Modules\User\Actions\Audit\LogUserAdministrationAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Contracts\UserContract;

/**
 * Ruoli prima e dopo un salvataggio, per il registro attivita'.
 *
 * @see Modules/User/docs/user-administration-security.md
 */
trait AuditsUserRoles
{
    /**
     * @return list<string>
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    protected function roleNamesOf(UserContract $user): array
    {
        $names = [];
        foreach ($user->roles()->pluck('name') as $name) {
            $names[] = SafeStringCastAction::cast($name);
        }
        sort($names);

        return $names;
    }

    /**
     * @param  list<string>  $before
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    protected function logRoleChanges(UserContract $user, array $before): void
    {
        $after = $this->roleNamesOf($user);
        if ($after === $before) {
            return;
        }

        app(LogUserAdministrationAction::class)->execute($user, 'roles_changed', [
            'added' => array_values(array_diff($after, $before)),
            'removed' => array_values(array_diff($before, $after)),
        ]);
    }
}
