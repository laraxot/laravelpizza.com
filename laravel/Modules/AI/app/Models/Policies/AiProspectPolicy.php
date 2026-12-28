<?php

declare(strict_types=1);

namespace Modules\AI\Models\Policies;

use Modules\AI\Models\AiProspect;
use Modules\Xot\Contracts\UserContract;

/**
 * Prospect AI: nessuna abilita' fuori da super-admin e `ai::admin`
 * (passano dal `before()` della base), laraxot/module_quaeris_fila5#104.
 *
 * La risorsa si dichiara coda di sola lettura con outreach approvato da un
 * umano, ma senza policy consentiva creazione, modifica e cancellazione
 * all'operatore del pannello, su dati di contatto di terzi. Ora la
 * dichiarazione e il comportamento coincidono.
 */
class AiProspectPolicy extends AiBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, AiProspect $_record): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, AiProspect $_record): bool
    {
        return false;
    }

    public function delete(UserContract $_user, AiProspect $_record): bool
    {
        return false;
    }

    public function restore(UserContract $_user, AiProspect $_record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, AiProspect $_record): bool
    {
        return false;
    }
}
