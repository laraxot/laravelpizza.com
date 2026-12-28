<?php

declare(strict_types=1);

namespace Modules\User\Actions\User;

use Modules\User\Actions\Audit\LogUserAdministrationAction;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Disattiva o riattiva un account senza toccarne i dati. Disattivare revoca token e "ricordami"; le sessioni aperte
 * cadono alla richiesta successiva, perche' il provider utenti esclude gli account non attivi.
 *
 * @see Modules/User/docs/user-administration-security.md
 */
final class SetUserActiveAction
{
    use QueueableAction;

    /** @see Modules/User/docs/user-administration-security.md */
    public function execute(UserContract $user, bool $active): void
    {
        $user->update(['is_active' => $active]);

        if (! $active) {
            app(RevokeUserAccessAction::class)->execute($user);
        }

        app(LogUserAdministrationAction::class)->execute($user, $active ? 'reactivated' : 'deactivated');
    }
}
