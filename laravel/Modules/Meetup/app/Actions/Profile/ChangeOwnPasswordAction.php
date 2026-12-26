<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\User\Models\User;
use Spatie\QueueableAction\QueueableAction;

/**
 * Nuova password scelta dal partecipante (la password attuale è già stata verificata dal form).
 * Come dopo un reset: si revocano token Passport (assistenti MCP compresi), refresh token e "ricordami";
 * le altre sessioni web cadono per AuthenticateSession (hash cambiato), quella corrente resta valida.
 *
 * @see Modules/Meetup/docs/account-security.md
 */
final class ChangeOwnPasswordAction
{
    use QueueableAction;

    public function __construct(private readonly RevokeUserAccessAction $revokeAccess) {}

    /** @see Modules/Meetup/docs/account-security.md */
    public function execute(User $user, string $newPassword): void
    {
        $user->forceFill(['password' => Hash::make($newPassword)])->save();
        // Ruota anche il token "ricordami": il cookie degli altri dispositivi non vale più.
        $this->revokeAccess->execute($user);

        // Sul dispositivo corrente il cookie "ricordami" viene rigenerato con il nuovo token e l'evento OtherDeviceLogout
        // chiude le altre voci del registro accessi.
        if (Auth::guard('web')->id() === $user->getKey()) {
            Auth::guard('web')->logoutOtherDevices($newPassword);
        }
    }
}
