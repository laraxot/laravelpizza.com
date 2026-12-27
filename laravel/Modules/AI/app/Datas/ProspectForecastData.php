<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

/**
 * Month forecast in cents. commit = contracts out for signature, likely = values weighted by stage probability,
 * best = everything open closing this month, won = already signed this month.
 */
final readonly class ProspectForecastData
{
    /**
     * @param  list<array{id: int, name: string, stage: string, value: int, chance: float, weighted: int}>  $rows
     * @param  list<array{id: int, name: string, issue: string}>  $health
     */
    public function __construct(
        public int $commit,
        public int $likely,
        public int $best,
        public int $won,
        public int $closed,
        public ?float $winRate,
        public bool $scaled,
        public array $rows,
        public array $health,
    ) {}
}
