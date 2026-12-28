<?php

declare(strict_types=1);

namespace Modules\AI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Intento di una risposta ricevuta. Le regole deterministiche vengono prima di qualsiasi modello: opt-out ed escalation non dipendono dall'AI.
 *
 * Label, colore e icona da `ai::prospect_reply_intent_enum.values.<valore>.*` (EnumTrait).
 */
enum ProspectReplyIntentEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case UNSUBSCRIBE = 'unsubscribe';
    case ESCALATE = 'escalate';
    case NOT_INTERESTED = 'not_interested';
    case OUT_OF_OFFICE = 'out_of_office';
    case INTERESTED = 'interested';
    case QUESTION = 'question';
    case UNKNOWN = 'unknown';

    /** L'intento chiude il dialogo: nessuna risposta automatica e nessun sollecito. */
    public function stopsOutreach(): bool
    {
        return in_array($this, [self::UNSUBSCRIBE, self::ESCALATE, self::NOT_INTERESTED], true);
    }
}
