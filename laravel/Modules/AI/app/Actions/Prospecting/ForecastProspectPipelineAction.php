<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Modules\AI\Actions\Prospecting\Concerns\ReadsProspectTimeline;
use Modules\AI\Datas\ProspectForecastData;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspect;
use Spatie\QueueableAction\QueueableAction;

/**
 * Explainable month forecast (Closer forecaster). Each open deal closing in the month counts at its stage
 * probability; with at least 10 closed deals the probabilities are scaled by the real win rate over a 25% base,
 * capped at 95%. Opt-outs are not lost sales. Health flags deals with a past or missing close date and deals quiet
 * for 14 days. Values are what the user typed: nothing is estimated.
 */
final class ForecastProspectPipelineAction
{
    use QueueableAction;
    use ReadsProspectTimeline;

    /** @param iterable<AiProspect> $prospects with `activities` loaded when health should read the timeline */
    public function execute(iterable $prospects, Carbon $month, ?Carbon $today = null): ProspectForecastData
    {
        $today = ($today ?? Carbon::today())->copy()->startOfDay();
        $from = $month->copy()->startOfMonth();
        $to = $month->copy()->endOfMonth();

        $list = [];
        $won = 0;
        $lost = 0;
        foreach ($prospects as $prospect) {
            $list[] = $prospect;
            if ($prospect->stage === ProspectStageEnum::WON) {
                $won++;
            } elseif ($prospect->stage === ProspectStageEnum::LOST) {
                $lost++;
            }
        }

        $closed = $won + $lost;
        $winRate = $closed > 0 ? $won / $closed : null;
        $scale = $closed >= $this->configInt('forecast.min_history', 10) && $winRate !== null ? $winRate / 0.25 : null;

        $rows = [];
        $health = [];
        $commit = $likely = $best = $wonInMonth = 0;
        foreach ($list as $prospect) {
            $value = $prospect->deal_value ?? 0;
            $close = $prospect->expected_close_on;
            $inMonth = $close !== null && $close->betweenIncluded($from, $to);

            if ($prospect->stage === ProspectStageEnum::WON && $inMonth) {
                $wonInMonth += $value;
            }
            if (! $prospect->stage->isOpen()) {
                continue;
            }

            $issue = $this->issue($prospect, $today);
            if ($issue !== null) {
                $health[] = ['id' => $prospect->id, 'name' => $this->label($prospect), 'issue' => $issue];
            }
            if (! $inMonth) {
                continue;
            }

            $chance = $prospect->stage->probability();
            if ($scale !== null && $chance > 0 && $chance < 1) {
                $chance = min(0.95, $chance * $scale);
            }
            $weighted = (int) round($value * $chance);
            $best += $value;
            $likely += $weighted;
            $commit += $prospect->stage === ProspectStageEnum::CONTRACT_SENT ? $value : 0;
            $rows[] = ['id' => $prospect->id, 'name' => $this->label($prospect), 'stage' => $prospect->stage->value, 'value' => $value, 'chance' => round($chance, 2), 'weighted' => $weighted];
        }

        usort($rows, static fn (array $a, array $b): int => $b['weighted'] <=> $a['weighted']);

        return new ProspectForecastData($commit, $likely, $best, $wonInMonth, $closed, $winRate, $scale !== null, $rows, $health);
    }

    private function label(AiProspect $prospect): string
    {
        return $prospect->name ?? $prospect->domain ?? '#'.$prospect->id;
    }

    private function issue(AiProspect $prospect, Carbon $today): ?string
    {
        $close = $prospect->expected_close_on;
        if ($close === null && $prospect->stage->rank() >= ProspectStageEnum::MEETING->rank()) {
            return 'Manca la data di chiusura prevista.';
        }
        if ($close !== null && $close->lessThan($today)) {
            return 'Data di chiusura superata: aggiornala o chiudi.';
        }
        if ($prospect->stage->rank() <= ProspectStageEnum::QUALIFIED->rank()) {
            return null;
        }

        $touch = $prospect->relationLoaded('activities') ? $this->lastTouch($prospect->activities) : null;
        $touch ??= $prospect->stage_changed_at;
        $quiet = $this->configInt('forecast.quiet_days', 14);

        return $touch !== null && $touch->copy()->startOfDay()->diffInDays($today) >= $quiet
            ? 'Nessun contatto da almeno '.$quiet.' giorni.'
            : null;
    }
}
