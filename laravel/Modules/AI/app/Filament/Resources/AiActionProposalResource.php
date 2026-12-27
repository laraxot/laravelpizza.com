<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources;

use Filament\Widgets\Widget;
use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Filament\Resources\AiActionProposalResource\Pages;
use Modules\AI\Models\AiActionProposal;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Resource for human review of proposed AI actions before execution.
 *
 * @see Modules/AI/docs/contracts/confirm-ai-action-proposal-action.md
 */
class AiActionProposalResource extends XotBaseResource
{
    protected static ?string $model = AiActionProposal::class;

    /** "Proposte dell'AI", non "Proposte Dell'AI": in italiano i titoli non vanno in maiuscolo parola per parola. */
    protected static bool $hasTitleCaseModelLabel = false;

    /**
     * @return array<class-string<Widget>>
     */
    public static function getHeaderWidgets(): array
    {
        return [];
    }

    /**
     * Solo elenco e dettaglio: le proposte le crea l'AI (o il codice che la usa) e un admin le
     * conferma o le rifiuta. Crearle o modificarle a mano falserebbe il registro delle decisioni.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAiActionProposals::route('/'),
            'view' => Pages\ViewAiActionProposal::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /** Badge nel menu: quante proposte aspettano una decisione. */
    public static function getNavigationBadge(): ?string
    {
        $pending = AiActionProposal::query()->where('status', AiActionProposalStatusEnum::PENDING->value)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }
}
