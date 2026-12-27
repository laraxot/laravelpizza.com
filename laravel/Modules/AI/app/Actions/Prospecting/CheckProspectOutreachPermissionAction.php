<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Modules\AI\Datas\OutreachPermissionData;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectActivity;
use Modules\AI\Models\AiProspectConsent;
use Spatie\QueueableAction\QueueableAction;

/**
 * Deterministic legal gate, separate from any AI. Default is deny: a channel that reaches a person opens only with a
 * documented basis (an AiProspectConsent row) or with a workspace policy that the host configures per country after
 * legal review (`ai.prospecting.outreach.open_channels`). In Italy a published business address is not consent to
 * promotional messages (art. 130 Codice Privacy, Garante): the shipped policy opens nothing.
 */
final class CheckProspectOutreachPermissionAction
{
    use QueueableAction;

    public function __construct(private readonly FindActiveProspectAction $find) {}

    public function execute(AiProspect $prospect, ProspectChannelEnum $channel, string $purpose = 'marketing', ?Carbon $at = null): OutreachPermissionData
    {
        $at ??= Carbon::now();

        if (config('ai.prospecting.enabled', false) !== true) {
            return OutreachPermissionData::deny('Prospecting disattivato per questo progetto.');
        }
        if ($this->find->isSuppressed($prospect)) {
            return OutreachPermissionData::deny('Azienda nella lista da non contattare.');
        }
        if (! $channel->contactsPerson()) {
            return OutreachPermissionData::allow('Il canale non raggiunge nessuno.');
        }
        // The cap limits cold first contacts; answering someone who wrote to us is not one.
        if (! $this->hasReplied($prospect) && $this->dailyCapReached($prospect->workspace_id, $at)) {
            return OutreachPermissionData::deny('Raggiunto il limite giornaliero di primi contatti del workspace.');
        }

        $consent = AiProspectConsent::query()
            ->where('workspace_id', $prospect->workspace_id)
            ->where('public_id', $prospect->public_id)
            ->where('channel', $channel->value)
            ->where('purpose', $purpose)
            ->whereNull('revoked_at')
            ->orderByDesc('granted_at')
            ->get()
            ->first(static fn (AiProspectConsent $row): bool => $row->isValidAt($at));
        if ($consent instanceof AiProspectConsent) {
            return OutreachPermissionData::allow('Base giuridica registrata il '.$consent->granted_at->format('d/m/Y').'.', $consent->basis);
        }

        if (in_array($channel->value, $this->openChannels($prospect->country), true)) {
            return OutreachPermissionData::allow('Canale aperto dalla policy del workspace per '.($prospect->country ?? 'paese non indicato').'.', 'workspace_policy');
        }

        return OutreachPermissionData::deny(
            'Nessuna base giuridica per '.$channel->getLabel().': un indirizzo pubblicato non e\' consenso a messaggi promozionali. '
            .'Registra il consenso o la base documentata prima di contattare.'
        );
    }

    /** @return list<string> */
    private function openChannels(?string $country): array
    {
        $policy = config('ai.prospecting.outreach.open_channels', []);
        if (! is_array($policy)) {
            return [];
        }
        $channels = $policy[$country ?? ''] ?? $policy['*'] ?? [];

        return is_array($channels) ? array_values(array_filter($channels, is_string(...))) : [];
    }

    private function hasReplied(AiProspect $prospect): bool
    {
        return AiProspectActivity::query()
            ->where('workspace_id', $prospect->workspace_id)
            ->where('ai_prospect_id', $prospect->id)
            ->where('direction', AiProspectActivity::IN)
            ->exists();
    }

    private function dailyCapReached(string $workspaceId, Carbon $at): bool
    {
        $cap = config('ai.prospecting.outreach.daily_cap', 50);
        if (! is_int($cap) || $cap <= 0) {
            return true;
        }

        return AiProspectActivity::query()
            ->where('workspace_id', $workspaceId)
            ->where('type', ProspectActivityTypeEnum::OPENING->value)
            ->where('direction', AiProspectActivity::OUT)
            ->whereBetween('occurred_at', [$at->copy()->startOfDay(), $at->copy()->endOfDay()])
            ->count() >= $cap;
    }
}
