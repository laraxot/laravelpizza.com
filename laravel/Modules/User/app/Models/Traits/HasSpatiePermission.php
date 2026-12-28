<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits;

use BackedEnum;
use Modules\User\Models\Permission;
use Spatie\Permission\Contracts\Permission as PermissionContract;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Traits\HasRoles;

trait HasSpatiePermission
{
    use HasRoles {
        hasPermissionTo as private spatieHasPermissionTo;
    }

    /**
     * Un permesso mai creato vale "negato". Spatie lancia `PermissionDoesNotExist`: nelle policy dei pannelli diventava un
     * errore 500 per chiunque non fosse super-admin o `{modulo}::admin`.
     *
     * @see Modules/Xot/docs/panel-authorization.md
     */
    public function hasPermissionTo(string|int|PermissionContract|BackedEnum $permission, ?string $guardName = null): bool
    {
        try {
            return $this->spatieHasPermissionTo($permission, $guardName);
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    public function hasPermissionToOrCreate(
        string $permission,
        ?string $guardName = null,
    ): bool {
        $guardName ??= $this->getDefaultGuardName();

        Permission::findOrCreate($permission, $guardName);

        return $this->hasPermissionTo($permission, $guardName);
    }
}
