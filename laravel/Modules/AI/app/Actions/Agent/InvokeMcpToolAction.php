<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Agent;

use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_encode;

/**
 * Esegue un tool MCP (laravel/mcp) dentro il processo, senza passare da HTTP: stesso `handle()`, stessa
 * validazione. Serve all'agente in chat per riusare i tool del server MCP (idea del talk LaravelDay 2026,
 * classe McpTool di datomatic/laravelday-2026).
 *
 * L'utente e' quello autenticato nella richiesta corrente: `Request::user()` di laravel/mcp legge il guard.
 */
final class InvokeMcpToolAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $arguments
     * @return array{error: bool, text: string}
     */
    public function execute(Tool $tool, array $arguments): array
    {
        app()->instance(Request::class, new Request(array_filter($arguments, static fn (mixed $value): bool => $value !== null)));

        $handle = [$tool, 'handle'];
        if (! is_callable($handle)) {
            app()->forgetInstance(Request::class);

            return ['error' => true, 'text' => 'Tool senza metodo handle().'];
        }

        try {
            $response = app()->call($handle);
        } catch (ValidationException $exception) {
            return ['error' => true, 'text' => $exception->getMessage()];
        } finally {
            app()->forgetInstance(Request::class);
        }

        if ($response instanceof ResponseFactory) {
            $structured = $response->getStructuredContent();
            if ($structured !== null) {
                return ['error' => false, 'text' => json_encode($structured, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)];
            }
            $texts = $response->responses()
                ->map(static fn (mixed $item): string => $item instanceof Response ? (string) $item->content() : '')
                ->implode("\n");

            return ['error' => false, 'text' => $texts];
        }

        if ($response instanceof Response) {
            return ['error' => $response->isError(), 'text' => (string) $response->content()];
        }

        return ['error' => true, 'text' => 'Risposta del tool non riconosciuta.'];
    }

    /**
     * Il tool cambia dati e l'effetto non si ripete uguale: serve la conferma dell'utente prima di eseguirlo.
     * Read-only e idempotenti (es. bonus giornaliero) vanno senza conferma.
     */
    public function needsApproval(Tool $tool): bool
    {
        $annotations = $tool->toArray()['annotations'] ?? [];
        $readOnly = ($annotations['readOnlyHint'] ?? false) === true;
        $idempotent = ($annotations['idempotentHint'] ?? false) === true;

        return ! $readOnly && ! $idempotent;
    }
}
