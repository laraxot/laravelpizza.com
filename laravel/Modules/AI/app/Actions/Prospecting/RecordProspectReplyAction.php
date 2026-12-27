<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Modules\AI\Actions\SuppressProspectAction;
use Modules\AI\Enums\AiSuppressionReasonEnum;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\AI\Enums\ProspectReplyIntentEnum;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspectActivity;
use Spatie\QueueableAction\QueueableAction;

/**
 * Logs a reply received from a prospect and applies its effect at once: an opt-out suppresses the company and
 * revokes every consent (permanent), a clear no closes the deal as lost, anything else means it is our turn.
 * Nothing here answers: drafting a reply stays a human step.
 */
final class RecordProspectReplyAction
{
    use QueueableAction;

    public function __construct(
        private readonly FindActiveProspectAction $find,
        private readonly ClassifyProspectReplyAction $classify,
        private readonly MoveProspectStageAction $move,
        private readonly SuppressProspectAction $suppress,
    ) {}

    public function execute(string $workspace, int $id, ProspectChannelEnum $channel, string $text, ?string $subject = null, ?Carbon $receivedAt = null): AiProspectActivity
    {
        $prospect = $this->find->execute($workspace, $id);
        $intent = $this->classify->execute($text);

        $activity = AiProspectActivity::query()->create([
            'workspace_id' => $workspace,
            'ai_prospect_id' => $prospect->id,
            'occurred_at' => $receivedAt ?? Carbon::now(),
            'channel' => $channel,
            'type' => ProspectActivityTypeEnum::REPLY,
            'direction' => AiProspectActivity::IN,
            'subject' => $subject,
            'body' => mb_substr($text, 0, 20000),
            'intent' => $intent,
        ]);

        match ($intent) {
            ProspectReplyIntentEnum::UNSUBSCRIBE => $this->suppress->execute($workspace, $prospect->public_id, AiSuppressionReasonEnum::UNSUBSCRIBED, 'Ha chiesto di non essere piu\' contattato'),
            ProspectReplyIntentEnum::NOT_INTERESTED => $this->move->execute($prospect, ProspectStageEnum::LOST, 'Ha risposto di no'),
            ProspectReplyIntentEnum::OUT_OF_OFFICE => null,
            default => $this->move->execute($prospect, ProspectStageEnum::REPLIED, automatic: true),
        };

        return $activity;
    }
}
