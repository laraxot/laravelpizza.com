<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting\Concerns;

use Illuminate\Support\Carbon;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Models\AiProspectActivity;

/**
 * Small readers over an already loaded timeline, shared by follow-up, win-back and forecast so the three agree on
 * what "last touch" and "follow-ups sent" mean.
 */
trait ReadsProspectTimeline
{
    /** @param iterable<AiProspectActivity> $activities */
    private function last(iterable $activities, callable $filter): ?AiProspectActivity
    {
        $found = null;
        foreach ($activities as $activity) {
            if ($filter($activity) && ($found === null || $activity->occurred_at->greaterThanOrEqualTo($found->occurred_at))) {
                $found = $activity;
            }
        }

        return $found;
    }

    /** @param iterable<AiProspectActivity> $activities */
    private function count(iterable $activities, ProspectActivityTypeEnum $type): int
    {
        $total = 0;
        foreach ($activities as $activity) {
            $total += $activity->type === $type && $activity->isOutbound() ? 1 : 0;
        }

        return $total;
    }

    /** @param iterable<AiProspectActivity> $activities */
    private function lastTouch(iterable $activities): ?Carbon
    {
        return $this->last($activities, static fn (AiProspectActivity $a): bool => $a->type !== ProspectActivityTypeEnum::STAGE)?->occurred_at;
    }

    private function configInt(string $key, int $default): int
    {
        $value = config('ai.prospecting.'.$key, $default);

        return is_int($value) ? $value : $default;
    }
}
