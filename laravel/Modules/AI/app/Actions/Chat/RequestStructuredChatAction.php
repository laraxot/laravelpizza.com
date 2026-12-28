<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Chat;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\AI\Actions\Search\SearchWikipediaAction;
use Modules\AI\Datas\StructuredChatRequestData;
use Modules\AI\Datas\StructuredChatResultData;
use Modules\AI\Exceptions\AiRequestException;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_decode;
use function Safe\preg_replace;

/**
 * Chiede a un modello una risposta JSON conforme a uno schema, tramite un'API compatibile con
 * OpenAI Chat Completions (predefinita: OpenRouter). Agnostica: nessuna conoscenza del dominio.
 *
 * Difese per la produzione (documentazione OpenRouter "structured outputs"):
 * - response_format json_schema con strict = true, e provider.require_parameters = true perche'
 *   rispondano solo i fornitori che rispettano lo schema;
 * - plugin "response-healing" (ripara JSON con recinti di codice o parentesi mancanti);
 * - modelli di riserva provati in ordine da OpenRouter (parametro "models");
 * - decodifica "fail-closed": recinti ``` tolti, oggetto obbligatorio, chiavi "required" della radice
 *   presenti; altrimenti AiRequestException.
 * Ricerca web facoltativa (eventi reali, verifica di un risultato): fonti restituite come citazioni.
 *
 * Piu' provider: il predefinito (ai.ai.default_provider) e le riserve (ai.ai.fallback_providers), provati in
 * ordine se uno fallisce. "flavor" openrouter usa le estensioni OpenRouter; "openai" (es. Groq) manda solo i
 * campi standard, un modello per chiamata. Con la ricerca web si usano solo i provider che la offrono.
 *
 * Riserva gratuita (ai.ai.grounding): se la ricerca web serve ma nessun provider riesce a farla, si cercano
 * estratti su Wikipedia (domande proposte dal modello o date da chi chiama), li si mette nel prompt con
 * l'istruzione di usare solo quelli, e risponde qualsiasi provider. Citazioni = pagine usate,
 * grounding = "wikipedia". Nessun estratto trovato: AiRequestException (fail-closed).
 */
final class RequestStructuredChatAction
{
    use QueueableAction;

    public function execute(StructuredChatRequestData $request): StructuredChatResultData
    {
        $errors = [];
        foreach ($this->providerChain($request) as $provider) {
            try {
                $result = $this->callProvider($provider, $request);
                if ($request->webSearch) {
                    $result->grounding = 'web';
                }

                return $result;
            } catch (AiRequestException $e) {
                $errors[] = "[{$provider}] ".$e->getMessage();
                Log::warning('AI structured chat: provider non riuscito, si prova il successivo', ['provider' => $provider, 'error' => $e->getMessage()]);
            }
        }

        if ($this->canGround($request)) {
            try {
                return $this->grounded($request);
            } catch (AiRequestException $e) {
                $errors[] = '[wikipedia] '.$e->getMessage();
            }
        }

        throw new AiRequestException($errors === [] ? 'Nessun provider AI adatto alla richiesta.' : implode(' | ', $errors));
    }

    /** Riserva gratuita possibile: serviva la ricerca web, non e' stato forzato un provider, riserva accesa. */
    private function canGround(StructuredChatRequestData $request): bool
    {
        return $request->webSearch && $request->provider === null && (bool) config('ai.ai.grounding.enabled', true);
    }

    /**
     * Ricerca gratuita su Wikipedia + risposta di un provider qualsiasi, vincolata agli estratti.
     */
    private function grounded(StructuredChatRequestData $request): StructuredChatResultData
    {
        $queries = $request->searchQueries ?? $this->proposeQueries($request);
        $pages = app(SearchWikipediaAction::class)->execute($queries);
        if ($pages === []) {
            throw new AiRequestException('Nessun estratto trovato su Wikipedia per: '.implode(' | ', $queries));
        }

        $context = "\n\nESTRATTI DA FONTI VERIFICABILI (Wikipedia). Usa SOLO questi per date, nomi, risultati e fatti:\n"
            ."se un fatto non è negli estratti non darlo per certo.\n";
        foreach ($pages as $i => $page) {
            $context .= "\n[".($i + 1).'] '.$page['title'].' — '.$page['url']."\n".$page['text']."\n";
        }

        $result = $this->viaAnyProvider(new StructuredChatRequestData(
            system: $request->system,
            user: $request->user.$context,
            schemaName: $request->schemaName,
            schema: $request->schema,
            webSearch: false,
            temperature: $request->temperature,
            maxTokens: $request->maxTokens,
            models: $request->models,
        ));
        $result->citations = array_map(static fn (array $p): array => ['url' => $p['url'], 'title' => $p['title']], $pages);
        $result->grounding = 'wikipedia';
        $result->evidence = $pages;

        return $result;
    }

    /** @return list<string> */
    private function proposeQueries(StructuredChatRequestData $request): array
    {
        $result = $this->viaAnyProvider(new StructuredChatRequestData(
            system: 'Prepari le ricerche su Wikipedia che servono per rispondere alla richiesta. Rispondi solo in JSON.',
            user: "Richiesta:\n".$request->user."\n\nScrivi da 2 a 4 ricerche brevi (nomi propri, eventi, anno), nella lingua più adatta.",
            schemaName: 'search_queries',
            schema: ['type' => 'object', 'additionalProperties' => false, 'required' => ['queries'], 'properties' => [
                'queries' => ['type' => 'array', 'items' => ['type' => 'string']],
            ]],
            temperature: 0.2,
            maxTokens: 400,
        ));
        $queries = [];
        foreach (is_array($result->data['queries'] ?? null) ? $result->data['queries'] : [] as $query) {
            if (is_string($query) && trim($query) !== '') {
                $queries[] = trim($query);
            }
        }
        if ($queries === []) {
            throw new AiRequestException('Il modello non ha proposto ricerche.');
        }

        return array_slice($queries, 0, 4);
    }

    /** Prima risposta valida tra i provider della catena (nessuna ricerca web). */
    private function viaAnyProvider(StructuredChatRequestData $request): StructuredChatResultData
    {
        $errors = [];
        foreach ($this->providerChain($request) as $provider) {
            try {
                return $this->callProvider($provider, $request);
            } catch (AiRequestException $e) {
                $errors[] = "[{$provider}] ".$e->getMessage();
            }
        }

        throw new AiRequestException(implode(' | ', $errors) ?: 'Nessun provider AI configurato.');
    }

    /**
     * Provider da provare in ordine: quello chiesto esplicitamente (solo lui), altrimenti il predefinito e
     * le riserve. Con la ricerca web si saltano i provider che non la offrono (fail-closed sui fatti).
     *
     * @return list<string>
     */
    public function providerChain(StructuredChatRequestData $request): array
    {
        if ($request->provider !== null) {
            return [$request->provider];
        }
        $fallbacks = config('ai.ai.fallback_providers');
        $chain = array_values(array_unique(array_filter(
            [$this->configString('ai.ai.default_provider', 'openrouter'), ...(is_array($fallbacks) ? $fallbacks : [])],
            static fn (mixed $p): bool => is_string($p) && $p !== '',
        )));
        if (! $request->webSearch || ! $request->webSearchRequired) {
            return $chain;
        }

        // web_search non indicato: lo offre solo il flavor openrouter (predefinito)
        return array_values(array_filter($chain, static fn (string $p): bool => (bool) config(
            'ai.ai.providers.'.$p.'.web_search',
            config('ai.ai.providers.'.$p.'.flavor', 'openrouter') === 'openrouter',
        )));
    }

    /**
     * True se almeno un provider della catena ha una chiave API: serve a chi chiama per scegliere un
     * ripiego senza provare (e registrare) una chiamata destinata a fallire.
     */
    public function isAvailable(StructuredChatRequestData $request): bool
    {
        // con la riserva gratuita basta un provider qualsiasi (anche senza ricerca web)
        $chainFor = $this->canGround($request)
            ? new StructuredChatRequestData(system: '', user: '', schemaName: $request->schemaName, schema: [])
            : $request;
        foreach ($this->providerChain($chainFor) as $provider) {
            $key = config('ai.ai.providers.'.$provider.'.api_key');
            if (is_string($key) && $key !== '') {
                return true;
            }
        }

        return false;
    }

    private function callProvider(string $provider, StructuredChatRequestData $request): StructuredChatResultData
    {
        $config = config('ai.ai.providers.'.$provider);
        if (! is_array($config)) {
            throw new AiRequestException("Provider AI [{$provider}] non configurato (config ai.ai.providers).");
        }

        $apiKey = $config['api_key'] ?? null;
        if (! is_string($apiKey) || $apiKey === '') {
            throw new AiRequestException("Chiave API mancante per il provider AI [{$provider}].");
        }

        $models = $request->models ?? (is_array($config['models'] ?? null) ? $config['models'] : []);
        $models = array_values(array_filter($models, static fn (mixed $m): bool => is_string($m) && $m !== ''));
        if ($models === []) {
            throw new AiRequestException("Nessun modello configurato per il provider AI [{$provider}].");
        }

        // OpenRouter prova da solo le riserve ("models"); un'API OpenAI "pura" vuole un modello per chiamata.
        if (($config['flavor'] ?? 'openrouter') === 'openrouter') {
            return $this->send($provider, $config, $apiKey, $request, $models);
        }
        $errors = [];
        foreach ($models as $model) {
            try {
                return $this->send($provider, $config, $apiKey, $request, [$model]);
            } catch (AiRequestException $e) {
                $errors[] = "{$model}: ".$e->getMessage();
            }
        }

        throw new AiRequestException(implode(' | ', $errors));
    }

    /**
     * @param  array<mixed>  $config
     * @param  list<string>  $models
     */
    private function send(string $provider, array $config, string $apiKey, StructuredChatRequestData $request, array $models): StructuredChatResultData
    {
        $baseUrl = rtrim(is_string($config['base_url'] ?? null) ? $config['base_url'] : '', '/');
        $timeout = is_int($config['timeout'] ?? null) ? $config['timeout'] : 120;

        try {
            $response = Http::timeout($timeout)
                ->withToken($apiKey)
                ->withHeaders(array_filter([
                    'HTTP-Referer' => is_string($config['app_url'] ?? null) ? $config['app_url'] : null,
                    'X-Title' => is_string($config['app_name'] ?? null) ? $config['app_name'] : null,
                ]))
                ->acceptJson()
                ->post($baseUrl.'/chat/completions', $this->payload($request, $models, $config));
        } catch (ConnectionException $e) {
            throw new AiRequestException('Provider AI non raggiungibile: '.$e->getMessage(), 0, $e);
        }

        if (! $response->successful()) {
            $error = $response->json('error.message');
            Log::warning('AI structured chat: errore HTTP', ['provider' => $provider, 'status' => $response->status(), 'error' => $error]);
            throw new AiRequestException('Il provider AI ha risposto '.$response->status().(is_string($error) ? ': '.$error : ''));
        }

        $content = $response->json('choices.0.message.content');
        if (! is_string($content) || trim($content) === '') {
            throw new AiRequestException('Risposta AI vuota.');
        }

        $data = $this->decode($content);
        $missing = array_diff($this->requiredKeys($request->schema), array_keys($data));
        if ($missing !== []) {
            throw new AiRequestException('Risposta AI senza le chiavi obbligatorie: '.implode(', ', $missing));
        }

        $model = $response->json('model');
        $usage = $response->json('usage');

        return new StructuredChatResultData(
            data: $data,
            model: is_string($model) ? $model : $models[0],
            citations: $this->citations($response->json('choices.0.message.annotations')),
            usage: is_array($usage) ? $this->stringKeyed($usage) : [],
        );
    }

    /**
     * @param  list<string>  $models
     * @param  array<mixed>  $config
     * @return array<string, mixed>
     */
    private function payload(StructuredChatRequestData $request, array $models, array $config): array
    {
        $payload = [
            'messages' => [
                ['role' => 'system', 'content' => $request->system],
                ['role' => 'user', 'content' => $request->user],
            ],
            'response_format' => [
                'type' => 'json_schema',
                'json_schema' => ['name' => $request->schemaName, 'strict' => true, 'schema' => $request->schema],
            ],
            'temperature' => $request->temperature,
            'max_tokens' => $request->maxTokens,
        ];
        if (($config['flavor'] ?? 'openrouter') !== 'openrouter') {
            // API OpenAI "pura" (es. Groq): niente estensioni OpenRouter, che verrebbero rifiutate
            $payload['model'] = $models[0];

            return $payload;
        }
        $payload['provider'] = ['require_parameters' => true];
        $payload['plugins'] = [['id' => 'response-healing']];
        // un modello: "model"; piu' modelli: "models" (riserve in ordine)
        if (count($models) === 1) {
            $payload['model'] = $models[0];
        } else {
            $payload['models'] = $models;
        }

        if ($request->webSearch) {
            $maxResults = is_int($config['web_search_max_results'] ?? null) ? $config['web_search_max_results'] : 5;
            if (($config['web_search_mode'] ?? 'plugin') === 'tool') {
                $payload['tools'] = [['type' => 'openrouter:web_search', 'parameters' => ['max_results' => $maxResults]]];
            } else {
                $payload['plugins'][] = ['id' => 'web', 'max_results' => $maxResults];
            }
        }

        return $payload;
    }

    /** @return array<string, mixed> */
    private function decode(string $content): array
    {
        $json = trim($content);
        // recinti di codice ```json … ``` intorno all'oggetto
        $json = trim(preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $json));

        try {
            $data = json_decode($json, true);
        } catch (\JsonException $e) {
            throw new AiRequestException('La risposta AI non e\' JSON valido: '.$e->getMessage(), 0, $e);
        }
        if (! is_array($data) || array_is_list($data)) {
            throw new AiRequestException('La risposta AI non e\' un oggetto JSON.');
        }

        /** @var array<string, mixed> $data */
        return $data;
    }

    /**
     * @param  array<string, mixed>  $schema
     * @return list<string>
     */
    private function requiredKeys(array $schema): array
    {
        $required = $schema['required'] ?? [];

        return is_array($required) ? array_values(array_filter($required, 'is_string')) : [];
    }

    /** @return list<array{url: string, title: string}> */
    private function citations(mixed $annotations): array
    {
        if (! is_array($annotations)) {
            return [];
        }
        $out = [];
        foreach ($annotations as $annotation) {
            $citation = is_array($annotation) ? ($annotation['url_citation'] ?? null) : null;
            $url = is_array($citation) ? ($citation['url'] ?? null) : null;
            if (is_string($url) && $url !== '' && ! in_array($url, array_column($out, 'url'), true)) {
                $title = $citation['title'] ?? null;
                $out[] = ['url' => $url, 'title' => is_string($title) ? $title : $url];
            }
        }

        return $out;
    }

    /**
     * @param  array<mixed>  $values
     * @return array<string, mixed>
     */
    private function stringKeyed(array $values): array
    {
        $out = [];
        foreach ($values as $key => $value) {
            $out[(string) $key] = $value;
        }

        return $out;
    }

    private function configString(string $key, string $default): string
    {
        $value = config($key);

        return is_string($value) && $value !== '' ? $value : $default;
    }
}
