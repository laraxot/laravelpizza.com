<?php

declare(strict_types=1);

namespace Modules\User\Actions\Audit;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Registra nel registro attivita' chi ha cambiato che cosa su un utente dal back office (ruoli, stato, password, eliminazione).
 *
 * Nelle proprieta' vanno solo nomi di campi e di ruoli: mai valori personali, password o hash. L'autore e' l'utente
 * collegato (default di spatie/laravel-activitylog).
 *
 * @see Modules/User/docs/user-administration-security.md
 */
final class LogUserAdministrationAction
{
    use QueueableAction;

    public const string LOG_NAME = 'user-administration';

    /**
     * @param  array<string, mixed>  $properties
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    public function execute(UserContract $user, string $event, array $properties = []): void
    {
        $logger = activity(self::LOG_NAME)->event($event)->withProperties($properties);
        if ($user instanceof Model) {
            $logger->performedOn($user);
        }

        $logger->log((string) __('user::user_admin_log.'.$event));
    }
}
