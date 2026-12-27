<?php

declare(strict_types=1);

namespace Modules\AI\Models\Policies;

use Modules\AI\Models\AiActionProposal;
use Modules\Xot\Contracts\UserContract;

/**
 * Proposte di azione AI: nessuna abilita' fuori da super-admin e `ai::admin`
 * (passano dal `before()` della base), laraxot/module_quaeris_fila5#104.
 *
 * Senza policy la risorsa consentiva tutto all'operatore del pannello,
 * modifica e cancellazione comprese, su proposte di qualunque utente
 * (`proposed_by_user_id`): anche la segregazione #163 ne usciva scoperta.
 * I deny sono espliciti: chi domani deve concedere una lettura la dichiara
 * qui, con la sua regola di proprieta'.
 */
class AiActionProposalPolicy extends AiBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, AiActionProposal $_record): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, AiActionProposal $_record): bool
    {
        return false;
    }

    public function delete(UserContract $_user, AiActionProposal $_record): bool
    {
        return false;
    }

    public function restore(UserContract $_user, AiActionProposal $_record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, AiActionProposal $_record): bool
    {
        return false;
    }
}
