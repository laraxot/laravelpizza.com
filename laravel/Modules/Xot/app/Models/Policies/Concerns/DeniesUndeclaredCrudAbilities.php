<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Policies\Concerns;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Contracts\UserContract;

/**
 * Per le policy senza metodi propri: nega le abilità CRUD che Filament, se il metodo manca, considera consentite.
 *
 * Super-admin e `{modulo}::admin` passano da `before()`; gli altri ruoli che aprono il pannello (`{modulo}::operator`)
 * restano fuori finché la policy non concede qualcosa in modo esplicito. Si usa nella singola policy e non nella classe
 * base: le policy concrete tipizzano il record (`Page $page`) e non potrebbero ridefinire questi metodi se ereditati.
 *
 * @see Modules/Xot/docs/panel-authorization.md
 */
trait DeniesUndeclaredCrudAbilities
{
    /** @see Modules/Xot/docs/panel-authorization.md */
    public function viewAny(UserContract $user): bool
    {
        return false;
    }

    /** @see Modules/Xot/docs/panel-authorization.md */
    public function view(UserContract $user, Model $record): bool
    {
        return false;
    }

    /** @see Modules/Xot/docs/panel-authorization.md */
    public function create(UserContract $user): bool
    {
        return false;
    }

    /** @see Modules/Xot/docs/panel-authorization.md */
    public function update(UserContract $user, Model $record): bool
    {
        return false;
    }

    /** @see Modules/Xot/docs/panel-authorization.md */
    public function delete(UserContract $user, Model $record): bool
    {
        return false;
    }

    /** @see Modules/Xot/docs/panel-authorization.md */
    public function restore(UserContract $user, Model $record): bool
    {
        return false;
    }

    /** @see Modules/Xot/docs/panel-authorization.md */
    public function forceDelete(UserContract $user, Model $record): bool
    {
        return false;
    }
}
