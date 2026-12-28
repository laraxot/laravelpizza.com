<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

use Illuminate\Support\Carbon;
use Modules\AI\Enums\ProspectFollowUpStateEnum;

final readonly class ProspectFollowUpData
{
    public function __construct(
        public ProspectFollowUpStateEnum $state,
        public string $reason,
        public int $sent = 0,
        public ?Carbon $dueOn = null,
    ) {}
}
