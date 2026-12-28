<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectActivity;
use Spatie\QueueableAction\QueueableAction;

/**
 * Moves a prospect along the pipeline and logs the move. Lost needs a reason, won fixes the close date. An automatic
 * move (from a reply, a booking) only goes forward and never sets a stage that only a person may decide.
 */
final class MoveProspectStageAction
{
    use QueueableAction;

    public function execute(AiProspect $prospect, ProspectStageEnum $stage, ?string $reason = null, ?string $by = null, bool $automatic = false): AiProspect
    {
        $from = $prospect->stage;
        if ($from === $stage) {
            return $prospect;
        }

        $reason = $reason === null ? null : trim($reason);
        if ($stage === ProspectStageEnum::LOST && ($reason === null || $reason === '')) {
            throw ValidationException::withMessages(['reason' => 'Indica perche\' il prospect e\' perso.']);
        }
        if ($automatic && ($stage->requiresHuman() || $stage->rank() <= $from->rank() || ! $from->isOpen())) {
            return $prospect;
        }

        $prospect->stage = $stage;
        $prospect->stage_changed_at = Carbon::now();
        $prospect->lost_reason = $stage === ProspectStageEnum::LOST ? $reason : null;
        if ($stage === ProspectStageEnum::WON) {
            $prospect->expected_close_on = Carbon::today();
        }
        if (! $stage->isOpen()) {
            $prospect->next_step = null;
        }
        $prospect->save();

        AiProspectActivity::query()->create([
            'workspace_id' => $prospect->workspace_id,
            'ai_prospect_id' => $prospect->id,
            'occurred_at' => Carbon::now(),
            'channel' => ProspectChannelEnum::NOTE,
            'type' => ProspectActivityTypeEnum::STAGE,
            'body' => $from->value.' -> '.$stage->value.($reason !== null && $reason !== '' ? ': '.$reason : ''),
            'approved_by' => $by,
            'meta' => ['from' => $from->value, 'to' => $stage->value, 'automatic' => $automatic],
        ]);

        return $prospect;
    }
}
