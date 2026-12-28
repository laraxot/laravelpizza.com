<?php

declare(strict_types=1);

namespace Modules\AI\Adapters;

use Modules\AI\Contracts\AiActionHandlerContract;
use Modules\AI\Contracts\AiActionHandlerLabelContract;

/**
 * Singleton registry mapping AiActionProposal::type → AiActionHandlerContract.
 * Adapter (ex app/Support / faux Action): multi-metodo di binding, non use-case.
 */
final class AiActionHandlerRegistry
{
    /**
     * @var array<string, AiActionHandlerContract>
     */
    protected array $handlers = [];

    public function register(AiActionHandlerContract $handler): static
    {
        $this->handlers[$handler->type()] = $handler;

        return $this;
    }

    public function has(string $type): bool
    {
        return isset($this->handlers[$type]);
    }

    public function get(string $type): ?AiActionHandlerContract
    {
        return $this->handlers[$type] ?? null;
    }

    /**
     * Nome leggibile del tipo: quello dell'handler se lo fornisce, altrimenti la chiave.
     */
    public function label(string $type): string
    {
        $handler = $this->get($type);

        return $handler instanceof AiActionHandlerLabelContract ? $handler->label() : $type;
    }

    /**
     * @return array<string, AiActionHandlerContract>
     */
    public function all(): array
    {
        return $this->handlers;
    }
}
