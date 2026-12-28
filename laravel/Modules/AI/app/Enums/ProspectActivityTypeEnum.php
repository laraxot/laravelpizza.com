<?php

declare(strict_types=1);

namespace Modules\AI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Tipo di attivita' nel registro di un prospect (append-only).
 *
 * Label, colore e icona da `ai::prospect_activity_type_enum.values.<valore>.*` (EnumTrait).
 */
enum ProspectActivityTypeEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case OPENING = 'opening';
    case FOLLOW_UP = 'follow_up';
    case REPLY = 'reply';
    case CALL = 'call';
    case MEETING = 'meeting';
    case PROPOSAL = 'proposal';
    case WIN_BACK = 'win_back';
    case STAGE = 'stage';
    case NOTE = 'note';

    /** Messaggi della sequenza di primo contatto. */
    public function isOutreach(): bool
    {
        return in_array($this, [self::OPENING, self::FOLLOW_UP, self::WIN_BACK], true);
    }
}
