<?php

declare(strict_types=1);

namespace Modules\AI\Models\Policies;

use Modules\AI\Models\AiKnowledgeEntry;
use Modules\Xot\Contracts\UserContract;

/**
 * Base di conoscenza AI: nessuna abilita' fuori da super-admin e
 * `ai::admin` (passano dal `before()` della base),
 * laraxot/module_quaeris_fila5#104.
 *
 * Senza policy la risorsa consentiva tutto all'operatore del pannello:
 * poteva riscrivere o cancellare le risposte che l'assistente da' a tutti.
 * I deny sono espliciti, come nelle altre policy chiuse al terzo giro.
 */
class AiKnowledgeEntryPolicy extends AiBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, AiKnowledgeEntry $_record): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, AiKnowledgeEntry $_record): bool
    {
        return false;
    }

    public function delete(UserContract $_user, AiKnowledgeEntry $_record): bool
    {
        return false;
    }

    public function restore(UserContract $_user, AiKnowledgeEntry $_record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, AiKnowledgeEntry $_record): bool
    {
        return false;
    }
}
