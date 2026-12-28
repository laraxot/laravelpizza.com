<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Modules\AI\Actions\Prospecting\Concerns\ReadsProspectTimeline;
use Modules\AI\Datas\ProspectWinBackData;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectReplyIntentEnum;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Enums\ProspectWinBackStateEnum as State;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectActivity;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * One reactivation attempt, at the right moment (Closer win-back): 60 days after a loss, 180 if they chose someone
 * else, from the revisit date when one was agreed, or after 30 quiet days once the follow-ups are over. Never after
 * a no or an opt-out, and only once: a second try needs a reply to the first and 90 days.
 */
final class AssessProspectWinBackAction
{
    use QueueableAction;
    use ReadsProspectTimeline;

    /** @var array<'timing'|'budget'|'competitor'|'undecided', string> */
    private const array KINDS = [
        'timing' => 'timing|busy|season|later|next (?:year|quarter|month)|not the right time|tempo|periodo|momento|piu avanti|prossimo anno|in futuro|stagione|autunno|inverno|primavera|estate|occupati',
        'budget' => 'budget|price|expensive|afford|cost|prezzo|costo|costa|caro|budget|soldi|spesa',
        'competitor' => 'went with|another (?:agency|vendor|company|supplier)|someone else|competitor|in-house|altro fornitore|concorrente|interno|gia (?:un|una) (?:fornitore|consulente)|scelto (?:un altro|altri)',
        'undecided' => 'think|undecided|no decision|went quiet|ghost|no reply|stalled|ci pensiamo|indecisi|nessuna risposta|sparit',
    ];

    private const string NEVER = 'unsubscribe|said no|not interested|do not contact|remove|ha risposto di no|non interessat|non contattare|non piu contattato|cancellat|rimoss';

    /** @param iterable<AiProspectActivity> $activities */
    public function execute(AiProspect $prospect, iterable $activities, ?Carbon $today = null): ProspectWinBackData
    {
        $today = ($today ?? Carbon::today())->copy()->startOfDay();

        if ($prospect->is_suppressed || $prospect->stage === ProspectStageEnum::REJECTED) {
            return new ProspectWinBackData(State::NEVER, 'Da non contattare.');
        }
        $refusal = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->isInbound()
            && in_array($a->intent, [ProspectReplyIntentEnum::UNSUBSCRIBE, ProspectReplyIntentEnum::ESCALATE, ProspectReplyIntentEnum::NOT_INTERESTED], true));
        if ($refusal !== null) {
            return new ProspectWinBackData(State::NEVER, 'Ha detto di no: un no basta.');
        }
        if ($prospect->stage === ProspectStageEnum::WON) {
            return new ProspectWinBackData(State::SKIP, 'E\' gia\' cliente.');
        }

        $winBack = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->type === ProspectActivityTypeEnum::WIN_BACK && $a->isOutbound());
        if ($winBack !== null) {
            $answer = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->isInbound() && $a->occurred_at->greaterThan($winBack->occurred_at));
            if ($answer === null) {
                return new ProspectWinBackData(State::NEVER, 'Riattivazione gia\' tentata senza risposta: uno e\' il limite.');
            }
            $cooldown = $answer->occurred_at->copy()->startOfDay()->addDays($this->configInt('win_back.cooldown_days', 90));
            if ($today->lessThan($cooldown)) {
                return new ProspectWinBackData(State::LATER, 'Ultima riattivazione troppo recente.', readyOn: $cooldown);
            }
        }

        if ($prospect->stage === ProspectStageEnum::LOST) {
            return $this->assessLost($prospect, $activities, $today);
        }

        $quietDays = $this->configInt('win_back.quiet_days', 30);
        $touch = $this->lastTouch($activities);
        if ($prospect->stage->isOpen() && $touch !== null && $touch->copy()->startOfDay()->diffInDays($today) >= $quietDays
            && $this->count($activities, ProspectActivityTypeEnum::FOLLOW_UP) >= 3) {
            return new ProspectWinBackData(State::READY, 'Silenzio da '.$quietDays.' giorni dopo tutti i solleciti.', 'undecided', $today);
        }

        return new ProspectWinBackData(State::SKIP, 'Trattativa ancora in corso.');
    }

    /** @param iterable<AiProspectActivity> $activities */
    private function assessLost(AiProspect $prospect, iterable $activities, Carbon $today): ProspectWinBackData
    {
        $reason = $this->fold($prospect->lost_reason ?? '');
        if (preg_match('/\b(?:'.self::NEVER.')/u', $reason) === 1) {
            return new ProspectWinBackData(State::NEVER, 'Il motivo della perdita esclude un nuovo contatto.');
        }
        $kind = $this->kind($reason);

        if ($prospect->revisit_on !== null) {
            $ready = $prospect->revisit_on->copy()->startOfDay();
        } else {
            $wait = $kind === 'competitor' ? $this->configInt('win_back.competitor_wait_days', 180) : $this->configInt('win_back.lost_wait_days', 60);
            $lostAt = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->type === ProspectActivityTypeEnum::STAGE
                && ($a->meta['to'] ?? null) === ProspectStageEnum::LOST->value)->occurred_at
                ?? $prospect->stage_changed_at ?? $this->lastTouch($activities) ?? $today;
            $ready = $lostAt->copy()->startOfDay()->addDays($wait);
        }

        return $today->greaterThanOrEqualTo($ready)
            ? new ProspectWinBackData(State::READY, 'E\' il momento di un unico tentativo.', $kind, $ready)
            : new ProspectWinBackData(State::LATER, 'Da riprovare dal '.$ready->format('d/m/Y').'.', $kind, $ready);
    }

    /** @return 'timing'|'budget'|'competitor'|'undecided' */
    private function kind(string $reason): string
    {
        foreach (self::KINDS as $kind => $pattern) {
            if (preg_match('/\b(?:'.$pattern.')/u', $reason) === 1) {
                return $kind;
            }
        }

        return 'undecided';
    }

    private function fold(string $text): string
    {
        return strtr(mb_strtolower($text), ['à' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u']);
    }
}
