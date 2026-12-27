<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Validation\ValidationException;
use Modules\AI\Actions\SuppressProspectAction;
use Modules\AI\Models\AiProspect;
use Spatie\QueueableAction\QueueableAction;

/**
 * The one gate every pipeline operation goes through: the prospect must belong to the workspace and must not be
 * suppressed, by its own flag or by an AiSuppression tombstone that survives re-imports.
 */
final class FindActiveProspectAction
{
    use QueueableAction;

    public function execute(string $workspaceId, int $id): AiProspect
    {
        $prospect = AiProspect::query()->where('workspace_id', $workspaceId)->whereKey($id)->first();

        if (! $prospect instanceof AiProspect || $this->isSuppressed($prospect)) {
            throw ValidationException::withMessages(['id' => 'Prospect non disponibile in questo workspace.']);
        }

        return $prospect;
    }

    public function isSuppressed(AiProspect $prospect): bool
    {
        return $prospect->is_suppressed || SuppressProspectAction::isSuppressed($prospect->workspace_id, $prospect->public_id);
    }
}
