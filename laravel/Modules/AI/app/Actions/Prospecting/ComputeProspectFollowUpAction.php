<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Modules\AI\Actions\Prospecting\Concerns\ReadsProspectTimeline;
use Modules\AI\Datas\ProspectFollowUpData;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectFollowUpStateEnum as State;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectActivity;
use Spatie\QueueableAction\QueueableAction;

/**
 * Where a prospect stands in the follow-up sequence (Closer): follow-ups after 2, 2 and 4 days from the previous
 * message, a due date on a weekend moves to Monday, at most 3, and nothing after 30 days of silence. A reply hands
 * the turn to us; a booked meeting, a no or an opt-out stop the sequence. It only says what is due: it never sends.
 */
final class ComputeProspectFollowUpAction
{
    use QueueableAction;
    use ReadsProspectTimeline;

    /** @param iterable<AiProspectActivity> $activities the prospect's timeline */
    public function execute(AiProspect $prospect, iterable $activities, ?Carbon $today = null): ProspectFollowUpData
    {
        $today = ($today ?? Carbon::today())->copy()->startOfDay();

        if ($prospect->is_suppressed || $prospect->stage === ProspectStageEnum::REJECTED) {
            return new ProspectFollowUpData(State::STOPPED, 'Da non contattare.');
        }
        $refusal = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->isInbound() && $a->intent?->stopsOutreach() === true);
        if ($refusal !== null || $prospect->stage === ProspectStageEnum::LOST) {
            return new ProspectFollowUpData(State::STOPPED, 'Ha detto di no o il prospect e\' perso: vedi riattivazione.');
        }
        if ($prospect->stage->isBooked() || $this->last($activities, static fn (AiProspectActivity $a): bool => $a->type === ProspectActivityTypeEnum::MEETING) !== null) {
            return new ProspectFollowUpData(State::BOOKED, 'Incontro fissato: i solleciti si fermano.');
        }

        $opening = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->type === ProspectActivityTypeEnum::OPENING && $a->isOutbound());
        if ($opening === null) {
            return new ProspectFollowUpData(State::NOT_STARTED, 'Nessun primo messaggio registrato.');
        }

        $lastIn = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->isInbound());
        $lastOut = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->isOutbound());
        if ($lastIn !== null && ($lastOut === null || $lastIn->occurred_at->greaterThan($lastOut->occurred_at))) {
            return new ProspectFollowUpData(State::YOUR_TURN, 'Ha risposto: tocca a noi.');
        }

        $sent = $this->count($activities, ProspectActivityTypeEnum::FOLLOW_UP);
        $gaps = $this->gaps();
        if ($sent >= count($gaps)) {
            return new ProspectFollowUpData(State::STOPPED, 'Inviati tutti i solleciti previsti.', $sent);
        }

        $previous = $this->last($activities, static fn (AiProspectActivity $a): bool => $a->isOutbound() && $a->type->isOutreach()) ?? $opening;
        $due = $this->workday($previous->occurred_at->copy()->startOfDay()->addDays($gaps[$sent]));
        $opened = $opening->occurred_at->copy()->startOfDay();
        $silence = $this->configInt('follow_up.silence_days', 30);
        if ($opened->diffInDays($due) > $silence || $opened->diffInDays($today) > $silence) {
            return new ProspectFollowUpData(State::STOPPED, 'Nessuna risposta da oltre '.$silence.' giorni.', $sent);
        }

        return $today->greaterThanOrEqualTo($due)
            ? new ProspectFollowUpData(State::DUE, 'Sollecito '.($sent + 1).' di '.count($gaps).' da fare.', $sent, $due)
            : new ProspectFollowUpData(State::WAITING, 'Prossimo sollecito il '.$due->format('d/m/Y').'.', $sent, $due);
    }

    /** @return non-empty-list<int> */
    private function gaps(): array
    {
        $gaps = config('ai.prospecting.follow_up.gaps', [2, 2, 4]);
        $clean = is_array($gaps) ? array_values(array_filter($gaps, static fn (mixed $gap): bool => is_int($gap) && $gap > 0)) : [];

        return $clean === [] ? [2, 2, 4] : $clean;
    }

    private function workday(Carbon $day): Carbon
    {
        while ($day->isWeekend()) {
            $day->addDay();
        }

        return $day;
    }
}
