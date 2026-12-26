<?php

declare(strict_types=1);

namespace Modules\User\Listeners;

use Illuminate\Auth\Events\PasswordReset;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\Xot\Contracts\UserContract;

/**
 * Dopo un reset della password chiude ogni accesso concesso prima: token Passport (anche quelli degli assistenti MCP),
 * refresh token e cookie "ricordami". Chi aveva preso l'account (o una sua sessione) prima del titolare resta fuori.
 *
 * Ascolta l'evento standard di Laravel, che ogni pagina di reset (tema, Cms, widget Filament) emette: una sola regola per
 * tutti i flussi invece di una chiamata in ogni callback. Le sessioni web aperte altrove le chiude `AuthenticateSession`
 * (gruppo `web`), perché l'hash della password è cambiato.
 *
 * @see Modules/User/docs/auth-security.md
 */
final class RevokeAccessOnPasswordResetListener
{
    /** @see Modules/User/docs/auth-security.md */
    public function handle(PasswordReset $event): void
    {
        if ($event->user instanceof UserContract) {
            app(RevokeUserAccessAction::class)->execute($event->user);
        }
    }
}
