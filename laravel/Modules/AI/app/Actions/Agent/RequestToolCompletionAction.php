<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Agent;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\AI\Exceptions\AiRequestException;
use Safe\Exceptions\JsonException;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_decode;

/**
 * Una chiamata "chat completions" con tool (formato OpenAI) sui provider configurati in `ai.ai.providers`
 * (OpenRouter, Groq...), con la stessa catena di riserva di RequestStructuredChatAction.
 *
 * Restituisce il messaggio dell'assistente cosi' com'e': `content` e/o `tool_calls`.
 */
class RequestToolCompletionAction
{
    use QueueableAction;

    /**
     * @param  list<array<string, mixed>>  $messages
     * @param  list<array<string, mixed>>  $tools  definizioni OpenAI `{"type":"function","function":{...}}`
     * @return array{content: string|null, tool_calls: list<array{id: string, name: string, arguments: array<string, mixed>}>}
     */
    public function execute(array $messages, array $tools): array
    {
        $errors = [];
        foreach ($this->providers() as $provider) {
            try {
                return $this->call($provider, $messages, $tools);
            } catch (AiRequestException $e) {
                $errors[] = "[{$provider}] ".$e->getMessage();
                Log::warning('AI agent: provider non riuscito, si prova il successivo', ['provider' => $provider, 'error' => $e->getMessage()]);
            }
        }

        throw new AiRequestException($errors === [] ? 'Nessun provider AI configurato.' : implode(' | ', $errors));
    }

    public function isAvailable(): bool
    {
        foreach ($this->providers() as $provider) {
            $key = config('ai.ai.providers.'.$provider.'.api_key');
            if (is_string($key) && $key !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private function providers(): array
    {
        $default = config('ai.ai.default_provider', 'openrouter');
        $fallbacks = config('ai.ai.fallback_providers');

        return array_values(array_unique(array_filter(
            [$default, ...(is_array($fallbacks) ? $fallbacks : [])],
            static fn (mixed $p): bool => is_string($p) && $p !== '',
        )));
    }

    /**
     * @param  list<array<string, mixed>>  $messages
     * @param  list<array<string, mixed>>  $tools
     * @return array{content: string|null, tool_calls: list<array{id: string, name: string, arguments: array<string, mixed>}>}
     */
    private function call(string $provider, array $messages, array $tools): array
    {
        $config = config('ai.ai.providers.'.$provider);
        if (! is_array($config)) {
            throw new AiRequestException('provider non configurato');
        }
        $apiKey = $config['api_key'] ?? null;
        $baseUrl = $config['base_url'] ?? null;
        $models = is_array($config['models'] ?? null) ? array_values(array_filter($config['models'], 'is_string')) : [];
        if (! is_string($apiKey) || $apiKey === '' || ! is_string($baseUrl) || $models === []) {
            throw new AiRequestException('chiave, url o modello mancanti');
        }

        $payload = ['messages' => $messages, 'tools' => $tools, 'tool_choice' => 'auto', 'temperature' => 0.2];
        // OpenRouter prova da solo le riserve; un'API OpenAI "pura" vuole un modello solo
        if (($config['flavor'] ?? 'openrouter') === 'openrouter') {
            $payload['models'] = $models;
        } else {
            $payload['model'] = $models[0];
        }

        try {
            $response = Http::timeout(is_int($config['timeout'] ?? null) ? $config['timeout'] : 60)
                ->withToken($apiKey)
                ->withHeaders(array_filter([
                    'HTTP-Referer' => is_string($config['app_url'] ?? null) ? $config['app_url'] : null,
                    'X-Title' => is_string($config['app_name'] ?? null) ? $config['app_name'] : null,
                ]))
                ->post(rtrim($baseUrl, '/').'/chat/completions', $payload);
        } catch (ConnectionException $e) {
            throw new AiRequestException('connessione non riuscita: '.$e->getMessage());
        }

        if (! $response->successful()) {
            throw new AiRequestException('HTTP '.$response->status().': '.mb_substr($response->body(), 0, 300));
        }

        $message = $response->json('choices.0.message');
        if (! is_array($message)) {
            throw new AiRequestException('risposta senza messaggio');
        }

        $calls = [];
        foreach (is_array($message['tool_calls'] ?? null) ? $message['tool_calls'] : [] as $call) {
            if (! is_array($call) || ! is_array($call['function'] ?? null)) {
                continue;
            }
            $name = $call['function']['name'] ?? null;
            $rawArguments = $call['function']['arguments'] ?? '{}';
            try {
                $decoded = is_string($rawArguments) ? json_decode($rawArguments, true) : $rawArguments;
            } catch (JsonException) {
                // argomenti non validi: il tool rispondera' con l'errore di validazione e il modello riprova
                $decoded = [];
            }
            $arguments = [];
            foreach (is_array($decoded) ? $decoded : [] as $key => $value) {
                if (is_string($key)) {
                    $arguments[$key] = $value;
                }
            }
            $calls[] = [
                'id' => is_string($call['id'] ?? null) ? $call['id'] : 'call_'.bin2hex(random_bytes(6)),
                'name' => is_string($name) ? $name : '',
                'arguments' => $arguments,
            ];
        }

        $content = $message['content'] ?? null;

        return ['content' => is_string($content) && trim($content) !== '' ? $content : null, 'tool_calls' => $calls];
    }
}
