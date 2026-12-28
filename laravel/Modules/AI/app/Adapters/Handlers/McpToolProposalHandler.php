<?php

declare(strict_types=1);

namespace Modules\AI\Adapters\Handlers;

use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Server\Tool;
use Modules\AI\Actions\Agent\InvokeMcpToolAction;
use Modules\AI\Contracts\AiActionHandlerContract;
use Modules\AI\Models\AiActionProposal;

/**
 * Esegue, dopo la conferma, il tool MCP che l'agente aveva proposto (es. scommettere).
 *
 * Il tool gira come l'utente autenticato, che deve essere chi ha fatto la proposta: nessuno puo' confermare
 * l'azione di un altro e farla eseguire a proprio nome.
 */
final class McpToolProposalHandler implements AiActionHandlerContract
{
    public const string TYPE = 'mcp_tool';

    public function type(): string
    {
        return self::TYPE;
    }

    /**
     * @return array{error: bool, text: string}
     */
    public function handle(AiActionProposal $proposal): array
    {
        $userId = Auth::id();
        if (! is_scalar($userId) || (string) $userId !== (string) $proposal->proposed_by_user_id) {
            throw new \RuntimeException('Solo chi ha avviato la conversazione puo\' confermare questa azione.');
        }

        $payload = is_array($proposal->payload) ? $proposal->payload : [];
        $class = $payload['tool'] ?? null;
        if (! is_string($class) || ! is_subclass_of($class, Tool::class)) {
            throw new \RuntimeException('Tool non valido nella proposta.');
        }
        $arguments = is_array($payload['arguments'] ?? null) ? $payload['arguments'] : [];

        $tool = app($class);
        if (! $tool instanceof Tool) {
            throw new \RuntimeException('Tool non valido nella proposta.');
        }
        $named = [];
        foreach ($arguments as $key => $value) {
            if (is_string($key)) {
                $named[$key] = $value;
            }
        }

        return app(InvokeMcpToolAction::class)->execute($tool, $named);
    }
}
