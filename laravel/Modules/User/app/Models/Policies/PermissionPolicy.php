<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Modules\User\Models\Permission;
use Modules\Xot\Contracts\UserContract;

/**
 * Permessi: gestione riservata al super-admin, come i ruoli.
 *
 * @see Modules/User/docs/user-administration-security.md
 */
class PermissionPolicy extends UserBasePolicy
{
    /**
     * Solo il super-admin. `XotBasePolicy::before()` fa passare anche `user::admin`, che da qui potrebbe aggiungersi al
     * ruolo super-admin o cambiare i permessi di un ruolo: per ruoli e permessi quel bypass non vale.
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    #[\Override]
    public function before(UserContract $user, string $_ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(UserContract $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserContract $_user, Permission $_permission): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(UserContract $_user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(UserContract $_user, Permission $_permission): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(UserContract $_user, Permission $_permission): bool
    {
        return false;
    }
}
