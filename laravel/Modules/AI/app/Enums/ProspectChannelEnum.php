<?php

declare(strict_types=1);

namespace Modules\AI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Canale di un'attivita'. contactsPerson(): canali che raggiungono una persona e richiedono approvazione e base giuridica.
 *
 * Label, colore e icona da `ai::prospect_channel_enum.values.<valore>.*` (EnumTrait).
 */
enum ProspectChannelEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case EMAIL = 'email';
    case PHONE = 'phone';
    case SMS = 'sms';
    case LINKEDIN = 'linkedin';
    case MEETING = 'meeting';
    case NOTE = 'note';

    /** Il messaggio raggiunge una persona: servono approvazione esplicita e base giuridica valida. */
    public function contactsPerson(): bool
    {
        return in_array($this, [self::EMAIL, self::PHONE, self::SMS, self::LINKEDIN], true);
    }
}
