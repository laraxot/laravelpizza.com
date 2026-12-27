<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

use Illuminate\Support\Carbon;
use Modules\AI\Enums\ProspectWinBackStateEnum;

final readonly class ProspectWinBackData
{
    /** @param 'timing'|'budget'|'competitor'|'undecided'|null $kind */
    public function __construct(
        public ProspectWinBackStateEnum $state,
        public string $reason,
        public ?string $kind = null,
        public ?Carbon $readyOn = null,
    ) {}
}
