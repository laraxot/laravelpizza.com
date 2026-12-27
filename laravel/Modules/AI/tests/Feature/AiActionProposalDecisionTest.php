<?php

declare(strict_types=1);

use Modules\AI\Actions\CancelAiActionProposalAction;
use Modules\AI\Actions\ConfirmAiActionProposalAction;
use Modules\AI\Actions\CreateAiActionProposalAction;
use Modules\AI\Adapters\AiActionHandlerRegistry;
use Modules\AI\Contracts\AiActionHandlerContract;
use Modules\AI\Contracts\AiActionHandlerLabelContract;
use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Models\AiActionProposal;
use Modules\AI\Tests\TestCase;

/*
 * Conferma e rifiuto di una proposta: si esegue una volta sola, e solo se era in attesa.
 */
uses(TestCase::class);

beforeEach(function (): void {
    $this->handler = new class implements AiActionHandlerContract, AiActionHandlerLabelContract
    {
        public int $runs = 0;

        public function type(): string
        {
            return 'test.count';
        }

        public function label(): string
        {
            return 'Conteggio di prova';
        }

        /** @return array<string, mixed> */
        public function handle(AiActionProposal $proposal): array
        {
            $this->runs++;

            return ['runs' => $this->runs];
        }
    };
    app(AiActionHandlerRegistry::class)->register($this->handler);
});

// il TestCase del modulo AI non avvolge la connessione delle proposte in una transazione
afterEach(fn () => AiActionProposal::query()->where('type', 'test.count')->delete());

function decisionProposal(): AiActionProposal
{
    return app(CreateAiActionProposalAction::class)->execute(null, null, 'test.count', ['explanation' => 'prova'], 'Anteprima');
}

it('executes a confirmed proposal exactly once, even if confirmed twice', function (): void {
    $proposal = decisionProposal();
    $stale = AiActionProposal::query()->whereKey($proposal->getKey())->firstOrFail(); // seconda scheda aperta

    app(ConfirmAiActionProposalAction::class)->execute($proposal, 'admin-uno');
    app(ConfirmAiActionProposalAction::class)->execute($stale, 'admin-due');

    expect($this->handler->runs)->toBe(1)
        ->and($proposal->fresh()?->status)->toBe(AiActionProposalStatusEnum::EXECUTED)
        ->and($proposal->fresh()?->confirmed_by_user_id)->toBe('admin-uno');
});

it('does not reject a proposal that was already executed', function (): void {
    $proposal = decisionProposal();
    $stale = AiActionProposal::query()->whereKey($proposal->getKey())->firstOrFail();
    app(ConfirmAiActionProposalAction::class)->execute($proposal, 'admin');

    app(CancelAiActionProposalAction::class)->execute($stale);

    expect($stale->status)->toBe(AiActionProposalStatusEnum::EXECUTED);
});

it('rejects a pending proposal without running it', function (): void {
    $proposal = decisionProposal();

    app(CancelAiActionProposalAction::class)->execute($proposal);
    app(ConfirmAiActionProposalAction::class)->execute($proposal, 'admin');

    expect($proposal->status)->toBe(AiActionProposalStatusEnum::CANCELLED)
        ->and($this->handler->runs)->toBe(0);
});

it('shows the readable name of the proposal type when the handler provides one', function (): void {
    expect(app(AiActionHandlerRegistry::class)->label('test.count'))->toBe('Conteggio di prova')
        ->and(app(AiActionHandlerRegistry::class)->label('sconosciuto.tipo'))->toBe('sconosciuto.tipo');
});
