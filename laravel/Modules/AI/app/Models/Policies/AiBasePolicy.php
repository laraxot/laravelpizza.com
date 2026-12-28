<?php

declare(strict_types=1);

namespace Modules\AI\Models\Policies;

use Modules\User\Models\Policies\UserBasePolicy;

/**
 * Base delle policy AI (laraxot/module_quaeris_fila5#104, quinto giro).
 *
 * Il modulo non aveva nessuna policy: le sue tre risorse Filament
 * consentivano ogni abilita' a chi apre il pannello (`ai::operator`
 * compreso), perche' senza policy Filament consente. Da qui in poi decide
 * la policy: `super-admin` e `ai::admin` passano dal `before()` di
 * `XotBasePolicy` (il ruolo admin si ricava dal namespace), le abilita' di
 * massa/export sono negate dal trait della base, il CRUD lo dichiara ogni
 * policy concreta.
 */
abstract class AiBasePolicy extends UserBasePolicy {}
