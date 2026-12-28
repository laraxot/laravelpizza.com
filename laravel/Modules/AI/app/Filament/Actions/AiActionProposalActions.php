<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Modules\AI\Actions\CancelAiActionProposalAction;
use Modules\AI\Actions\ConfirmAiActionProposalAction;
use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Models\AiActionProposal;
use Modules\Xot\Actions\Cast\SafeStringCastAction;

/**
 * Pulsanti "Conferma" e "Rifiuta" di una proposta dell'AI, uguali nella tabella e nella pagina
 * di dettaglio. Conferma = esegue subito l'azione (irreversibile): finestra di conferma con
 * avviso, poi messaggio con l'esito (eseguita / non eseguita con il motivo).
 */
final class AiActionProposalActions
{
    public static function confirm(): Action
    {
        return Action::make('confirm')
            ->label(\trans_string('ai::action_proposal.actions.confirm'))
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading(\trans_string('ai::action_proposal.actions.confirm_heading'))
            ->modalDescription(\trans_string('ai::action_proposal.actions.confirm_description'))
            ->visible(static fn (AiActionProposal $record): bool => $record->status->canBeConfirmed())
            ->action(static function (AiActionProposal $record): void {
                // id numerico o UUID
                $proposal = app(ConfirmAiActionProposalAction::class)->execute($record, SafeStringCastAction::cast(Auth::id()));
                if ($proposal->status === AiActionProposalStatusEnum::EXECUTED) {
                    Notification::make()->success()->title(\trans_string('ai::action_proposal.actions.confirmed'))->send();

                    return;
                }
                Notification::make()->danger()
                    ->title(\trans_string('ai::action_proposal.actions.failed'))
                    ->body($proposal->error)
                    ->send();
            });
    }

    public static function reject(): Action
    {
        return Action::make('cancel')
            ->label(\trans_string('ai::action_proposal.actions.cancel'))
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading(\trans_string('ai::action_proposal.actions.cancel_heading'))
            ->modalDescription(\trans_string('ai::action_proposal.actions.cancel_description'))
            ->visible(static fn (AiActionProposal $record): bool => $record->status->canBeCancelled())
            ->action(static function (AiActionProposal $record): void {
                app(CancelAiActionProposalAction::class)->execute($record);
                Notification::make()->success()->title(\trans_string('ai::action_proposal.actions.rejected'))->send();
            });
    }
}
