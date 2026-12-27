<?php

declare(strict_types=1);

namespace Modules\AI\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Fase commerciale di un prospect: dalla scoperta alla chiusura. probability() e' la probabilita' di chiusura di partenza (Closer), corretta dal forecast sullo storico del workspace.
 *
 * Label, colore e icona da `ai::prospect_stage_enum.values.<valore>.*` (EnumTrait).
 */
enum ProspectStageEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case DISCOVERED = 'discovered';
    case RESEARCHED = 'researched';
    case QUALIFIED = 'qualified';
    case CONTACTED = 'contacted';
    case REPLIED = 'replied';
    case MEETING = 'meeting';
    case PROPOSAL = 'proposal';
    case CONTRACT_SENT = 'contract_sent';
    case WON = 'won';
    case LOST = 'lost';
    case REJECTED = 'rejected';

    /** Probabilita' di chiusura di partenza per fase (Closer: lead 5%, contattato 10%, ... contratto 80%). */
    public function probability(): float
    {
        return match ($this) {
            self::DISCOVERED, self::RESEARCHED => 0.02,
            self::QUALIFIED => 0.05,
            self::CONTACTED => 0.10,
            self::REPLIED => 0.20,
            self::MEETING => 0.30,
            self::PROPOSAL => 0.50,
            self::CONTRACT_SENT => 0.80,
            self::WON => 1.0,
            self::LOST, self::REJECTED => 0.0,
        };
    }

    /** Posizione nel percorso: serve a impedire che un passaggio automatico torni indietro. */
    public function rank(): int
    {
        return match ($this) {
            self::DISCOVERED => 0,
            self::RESEARCHED => 1,
            self::QUALIFIED => 2,
            self::CONTACTED => 3,
            self::REPLIED => 4,
            self::MEETING => 5,
            self::PROPOSAL => 6,
            self::CONTRACT_SENT => 7,
            self::WON, self::LOST, self::REJECTED => 8,
        };
    }

    public function isOpen(): bool
    {
        return $this->rank() < 8;
    }

    /** Da qui in poi l'incontro c'e' stato: i solleciti si fermano. */
    public function isBooked(): bool
    {
        return in_array($this, [self::MEETING, self::PROPOSAL, self::CONTRACT_SENT, self::WON], true);
    }

    /** Fasi che solo una persona puo' impostare: nessuna automazione dichiara proposta, contratto o vittoria. */
    public function requiresHuman(): bool
    {
        return in_array($this, [self::QUALIFIED, self::PROPOSAL, self::CONTRACT_SENT, self::WON, self::REJECTED], true);
    }
}
