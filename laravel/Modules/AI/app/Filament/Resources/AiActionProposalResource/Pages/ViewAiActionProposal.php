<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiActionProposalResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Modules\AI\Filament\Actions\AiActionProposalActions;
use Modules\AI\Filament\Resources\AiActionProposalResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;

/**
 * Dettaglio di una proposta: anteprima, spiegazione, fonti e i pulsanti Conferma / Rifiuta
 * (prima si poteva decidere solo dall'elenco, senza leggere le fonti).
 */
class ViewAiActionProposal extends XotBaseViewRecord
{
    protected static string $resource = AiActionProposalResource::class;

    /**
     * @return array<string, Action|ActionGroup>
     */
    protected function getHeaderActions(): array
    {
        return [
            'confirm' => AiActionProposalActions::confirm(),
            'cancel' => AiActionProposalActions::reject(),
            ...parent::getHeaderActions(),
        ];
    }
}
