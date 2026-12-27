<?php

declare(strict_types=1);

namespace Modules\AI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato dei solleciti di un prospect (cadenza Closer: 2, 2, 4 giorni lavorativi, al massimo 3).
 *
 * Label, colore e icona da `ai::prospect_follow_up_state_enum.values.<valore>.*` (EnumTrait).
 */
enum ProspectFollowUpStateEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case DUE = 'due';
    case YOUR_TURN = 'your_turn';
    case WAITING = 'waiting';
    case BOOKED = 'booked';
    case NOT_STARTED = 'not_started';
    case STOPPED = 'stopped';
}
