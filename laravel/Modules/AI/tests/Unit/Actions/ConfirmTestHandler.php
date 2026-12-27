<?php

declare(strict_types=1);

namespace Modules\AI\Tests\Unit\Actions;

use Modules\AI\Actions\ConfirmAiActionProposalAction;
use Modules\AI\Contracts\AiActionHandlerContract;
use Modules\AI\Models\AiActionProposal;

/**
 * @see AiActionHandlerContract — il doppio conserva il contratto del registry
 * @see ConfirmAiActionProposalAction::execute() — il contatore verifica il rifiuto del replay
 */
final class ConfirmTestHandler implements AiActionHandlerContract
{
    public int $calls = 0;

    public function __construct(private readonly string $type, private readonly ?\Throwable $failure) {}

    public function type(): string
    {
        return $this->type;
    }

    public function handle(AiActionProposal $proposal): array
    {
        $this->calls++;

        if ($this->failure !== null) {
            throw $this->failure;
        }

        return ['done' => true];
    }
}
