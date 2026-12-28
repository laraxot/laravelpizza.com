<?php

declare(strict_types=1);

namespace Modules\AI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Esito della valutazione di riattivazione: un solo tentativo, al momento giusto.
 *
 * Label, colore e icona da `ai::prospect_win_back_state_enum.values.<valore>.*` (EnumTrait).
 */
enum ProspectWinBackStateEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case READY = 'ready';
    case LATER = 'later';
    case NEVER = 'never';
    case SKIP = 'skip';
}
