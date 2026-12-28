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

use function Safe\preg_match;

/**
 * Logs a message the host has really sent (or a call that happened). The module never sends: this records that a
 * person approved one message ("yes" to that message only), that the legal gate allowed the channel, and moves the
 * prospect to "contacted" after a first message.
 */
final class RecordProspectActivityAction
{
    use QueueableAction;

    public function __construct(
        private readonly FindActiveProspectAction $find,
        private readonly ParseExplicitApprovalAction $approval,
        private readonly CheckProspectOutreachPermissionAction $permission,
        private readonly MoveProspectStageAction $move,
    ) {}

    /**
     * @param  array<string, mixed>  $meta
     */
    public function execute(
        string $workspace,
        int $id,
        ProspectChannelEnum $channel,
        ProspectActivityTypeEnum $type,
        ?string $subject,
        ?string $body,
        string $approvalReply,
        string $approvedBy,
        ?Carbon $occurredAt = null,
        array $meta = [],
    ): AiProspectActivity {
        $prospect = $this->find->execute($workspace, $id);

        if (! $this->approval->execute($approvalReply)) {
            throw ValidationException::withMessages(['approval' => 'Serve un «sì» esplicito per questo solo messaggio.']);
        }
        if (trim($approvedBy) === '') {
            throw ValidationException::withMessages(['approved_by' => 'Chi approva va registrato.']);
        }
        if (preg_match('/\[(?:fill|da completare):[^\]]*\]/iu', ($subject ?? '').' '.($body ?? '')) === 1) {
            throw ValidationException::withMessages(['body' => 'Il messaggio contiene ancora campi da completare.']);
        }
        if ($type === ProspectActivityTypeEnum::OPENING && $this->hasOpening($prospect)) {
            throw ValidationException::withMessages(['type' => 'Il primo contatto e\' gia\' registrato: usa un sollecito.']);
        }

        $gate = $this->permission->execute($prospect, $channel, 'marketing', $occurredAt);
        if (! $gate->permitted) {
            throw ValidationException::withMessages(['channel' => $gate->reason]);
        }

        $activity = AiProspectActivity::query()->create([
            'workspace_id' => $workspace,
            'ai_prospect_id' => $prospect->id,
            'occurred_at' => $occurredAt ?? Carbon::now(),
            'channel' => $channel,
            'type' => $type,
            'direction' => AiProspectActivity::OUT,
            'subject' => $subject,
            'body' => $body,
            'approved_by' => trim($approvedBy),
            'approved_at' => Carbon::now(),
            'meta' => [...$meta, 'basis' => $gate->basis],
        ]);

        if ($type === ProspectActivityTypeEnum::OPENING) {
            $this->move->execute($prospect, ProspectStageEnum::CONTACTED, by: $approvedBy, automatic: true);
        }

        return $activity;
    }

    private function hasOpening(AiProspect $prospect): bool
    {
        return AiProspectActivity::query()
            ->where('ai_prospect_id', $prospect->id)
            ->where('type', ProspectActivityTypeEnum::OPENING->value)
            ->exists();
    }
}
