<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Agent;

use Illuminate\Support\Carbon;
use Laravel\Mcp\Server\Tool;
use Modules\AI\Actions\CreateAiActionProposalAction;
use Modules\AI\Adapters\Handlers\McpToolProposalHandler;
use Modules\AI\Enums\AiMessageRoleEnum;
use Modules\AI\Models\AiActionProposal;
use Modules\AI\Models\AiMessage;
use Modules\AI\Models\AiThread;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_encode;

/**
 * Un turno dell'agente in chat che usa i tool di un server MCP dentro il processo.
 *
 * Ciclo: il modello risponde con testo o con chiamate ai tool. I tool che leggono (o idempotenti) girano subito;
 * per quelli che cambiano dati (es. scommettere) si crea una AiActionProposal e il turno si ferma: l'utente
 * conferma o rifiuta (ConfirmAiActionProposalAction / CancelAiActionProposalAction) e poi `resume()` riprende.
 * E' lo stesso schema delle approvazioni AG-UI del talk LaravelDay 2026, sul sistema di proposte del modulo AI.
 *
 * La cronologia sta sul server (ai_messages), non nel browser: il client manda solo il nuovo messaggio.
 */
final class RunMcpAgentTurnAction
{
    use QueueableAction;

    /** Passi massimi per turno: un modello che chiama tool all'infinito si ferma qui. */
    public const int MAX_STEPS = 6;

    public function __construct(
        private readonly RequestToolCompletionAction $completion,
        private readonly InvokeMcpToolAction $invoke,
        private readonly CreateAiActionProposalAction $propose,
    ) {}

    /**
     * @param  list<class-string<Tool>>  $tools
     */
    public function execute(AiThread $thread, string $userId, array $tools, string $instructions, string $userText): ?AiActionProposal
    {
        $this->store($thread, $userId, AiMessageRoleEnum::USER, $userText);

        return $this->loop($thread, $userId, $tools, $instructions);
    }

    /**
     * Riprende dopo la decisione dell'utente su una proposta: il risultato (o il rifiuto) diventa la risposta
     * del tool che il modello aveva chiamato.
     *
     * @param  list<class-string<Tool>>  $tools
     */
    public function resume(AiThread $thread, string $userId, array $tools, string $instructions, AiActionProposal $proposal, bool $approved): ?AiActionProposal
    {
        $payload = is_array($proposal->payload) ? $proposal->payload : [];
        $callId = is_string($payload['tool_call_id'] ?? null) ? $payload['tool_call_id'] : '';
        $name = is_string($payload['tool_name'] ?? null) ? $payload['tool_name'] : '';
        $result = is_array($proposal->result) ? $proposal->result : [];
        $text = match (true) {
            ! $approved => 'L\'utente ha rifiutato questa azione: non e\' stata eseguita.',
            is_string($result['text'] ?? null) => (string) $result['text'],
            is_string($proposal->error) && $proposal->error !== '' => 'Errore: '.$proposal->error,
            default => 'Eseguito.',
        };
        $this->store($thread, $userId, AiMessageRoleEnum::TOOL, $text, ['tool_call_id' => $callId, 'name' => $name]);

        return $this->loop($thread, $userId, $tools, $instructions);
    }

    /**
     * @param  list<class-string<Tool>>  $tools
     */
    private function loop(AiThread $thread, string $userId, array $tools, string $instructions): ?AiActionProposal
    {
        /** @var array<string, Tool> $byName */
        $byName = [];
        $definitions = [];
        foreach ($tools as $class) {
            $tool = app($class);
            if (! $tool instanceof Tool) {
                continue;
            }
            $definition = $tool->toArray();
            $byName[$definition['name']] = $tool;
            $definitions[] = ['type' => 'function', 'function' => [
                'name' => $definition['name'],
                'description' => $definition['description'] ?? '',
                'parameters' => $definition['inputSchema'] ?? ['type' => 'object', 'properties' => new \stdClass],
            ]];
        }

        for ($step = 0; $step < self::MAX_STEPS; $step++) {
            $answer = $this->completion->execute($this->history($thread, $instructions), $definitions);

            if ($answer['tool_calls'] === []) {
                $this->store($thread, $userId, AiMessageRoleEnum::ASSISTANT, $answer['content'] ?? '');

                return null;
            }

            $this->store($thread, $userId, AiMessageRoleEnum::ASSISTANT, $answer['content'] ?? '', ['tool_calls' => $answer['tool_calls']]);

            foreach ($answer['tool_calls'] as $index => $call) {
                $tool = $byName[$call['name']] ?? null;
                if (! $tool instanceof Tool) {
                    $this->store($thread, $userId, AiMessageRoleEnum::TOOL, 'Tool sconosciuto: '.$call['name'], ['tool_call_id' => $call['id'], 'name' => $call['name']]);

                    continue;
                }

                if ($this->invoke->needsApproval($tool)) {
                    // le altre chiamate dello stesso passo non partono: il modello le ripropone dopo la decisione
                    foreach (array_slice($answer['tool_calls'], $index + 1) as $skipped) {
                        $this->store($thread, $userId, AiMessageRoleEnum::TOOL, 'Non eseguito: in attesa della conferma di un\'altra azione.', ['tool_call_id' => $skipped['id'], 'name' => $skipped['name']]);
                    }

                    return $this->propose->execute($thread, $userId, McpToolProposalHandler::TYPE, [
                        'tool' => $tool::class,
                        'tool_name' => $call['name'],
                        'tool_call_id' => $call['id'],
                        'arguments' => $call['arguments'],
                    ], $this->preview($tool, $call['arguments']));
                }

                $result = $this->invoke->execute($tool, $call['arguments']);
                $this->store($thread, $userId, AiMessageRoleEnum::TOOL, ($result['error'] ? 'Errore: ' : '').$result['text'], ['tool_call_id' => $call['id'], 'name' => $call['name']]);
            }
        }

        $this->store($thread, $userId, AiMessageRoleEnum::ASSISTANT, 'Mi fermo qui: troppi passaggi per una sola domanda. Prova a chiedere in modo piu\' preciso.');

        return null;
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    private function preview(Tool $tool, array $arguments): string
    {
        return $tool->description().' — '.json_encode($arguments, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Cronologia in formato OpenAI, dalle righe salvate.
     *
     * @return list<array<string, mixed>>
     */
    private function history(AiThread $thread, string $instructions): array
    {
        $messages = [['role' => 'system', 'content' => $instructions]];
        $rows = AiMessage::query()->where('ai_thread_id', $thread->getKey())->orderBy('id')->get();
        foreach ($rows as $row) {
            $payload = is_array($row->payload) ? $row->payload : [];
            $content = is_string($row->content) ? $row->content : '';
            $role = $row->role instanceof AiMessageRoleEnum ? $row->role : AiMessageRoleEnum::USER;
            if ($role === AiMessageRoleEnum::ASSISTANT && is_array($payload['tool_calls'] ?? null)) {
                $messages[] = [
                    'role' => 'assistant',
                    'content' => $content === '' ? null : $content,
                    'tool_calls' => $this->toolCallsForHistory($payload['tool_calls']),
                ];

                continue;
            }
            if ($role === AiMessageRoleEnum::TOOL) {
                $messages[] = ['role' => 'tool', 'tool_call_id' => $payload['tool_call_id'] ?? '', 'content' => $content];

                continue;
            }
            $messages[] = ['role' => $role->value, 'content' => $content];
        }

        return $messages;
    }

    /**
     * @param  array<mixed>  $calls
     * @return list<array{id: string, type: string, function: array{name: string, arguments: string}}>
     */
    private function toolCallsForHistory(array $calls): array
    {
        $out = [];
        foreach ($calls as $call) {
            if (! is_array($call)) {
                continue;
            }
            $arguments = is_array($call['arguments'] ?? null) && $call['arguments'] !== [] ? $call['arguments'] : new \stdClass;
            $out[] = [
                'id' => is_string($call['id'] ?? null) ? $call['id'] : '',
                'type' => 'function',
                'function' => [
                    'name' => is_string($call['name'] ?? null) ? $call['name'] : '',
                    'arguments' => json_encode($arguments),
                ],
            ];
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>|null  $payload
     */
    private function store(AiThread $thread, string $userId, AiMessageRoleEnum $role, string $content, ?array $payload = null): void
    {
        AiMessage::query()->create([
            'ai_thread_id' => $thread->getKey(),
            'user_id' => $userId,
            'role' => $role,
            'content' => $content,
            'payload' => $payload,
        ]);
        $thread->forceFill(['last_message_at' => Carbon::now()])->save();
    }
}
