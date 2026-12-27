<?php

declare(strict_types=1);

namespace Modules\Meetup\Models\Policies;

use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Policies\XotBasePolicy;
use Override;

/**
 * Base delle policy del modulo Meetup.
 *
 * In Meetup il ruolo `meetup::admin` e' quello degli **organizzatori** (lo assegna `assignModule('meetup')`), non un
 * amministratore del modulo: per questo qui solo il super-admin salta i controlli. In `XotBasePolicy::before()` anche
 * `{modulo}::admin` passava sempre, e ogni organizzatore avrebbe visto e modificato gli eventi degli altri.
 *
 * @see Modules/Meetup/docs/back-office-authorization.md
 */
abstract class MeetupBasePolicy extends XotBasePolicy
{
    /**
     * Ruoli che entrano nell'area organizzatori: `meetup::admin`, `meetup::operator` (vedi `BaseUser::canAccessPanel()`)
     * e `admin`, che entra nel pannello del modulo principale del tenant.
     */
    public const array ORGANIZER_ROLES = ['meetup::admin', 'meetup::operator', 'admin'];

    /**
     * Solo il super-admin vede e modifica tutto; per gli altri decidono i metodi della policy.
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    #[Override]
    public function before(UserContract $user, string $_ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    /**
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    protected function isOrganizer(UserContract $user): bool
    {
        return $user->hasRole(self::ORGANIZER_ROLES);
    }
}
