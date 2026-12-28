<?php

declare(strict_types=1);

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Modules\AI\Actions\Chat\RequestStructuredChatAction;
use Modules\AI\Datas\StructuredChatRequestData;
use Modules\AI\Exceptions\AiRequestException;
use Modules\AI\Tests\TestCase;
use Modules\Xot\Actions\Cast\SafeArrayCastAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;

/*
 * Client agnostico per risposte JSON con schema (OpenRouter predefinito).
 * Nessuna chiamata vera: Http::fake.
 */
uses(TestCase::class);

beforeEach(function (): void {
    config([
        'ai.ai.default_provider' => 'openrouter',
        'ai.ai.providers.openrouter' => [
            'base_url' => 'https://openrouter.test/api/v1',
            'api_key' => 'chiave-di-prova',
            'models' => ['vendor/principale', 'vendor/riserva'],
            'app_url' => 'https://predict.example',
            'app_name' => 'Predict',
            'timeout' => 30,
            'web_search_mode' => 'plugin',
            'web_search_max_results' => 3,
        ],
        // riserva gratuita (Wikipedia) spenta: la accendono solo i test che la provano
        'ai.ai.grounding.enabled' => false,
        'ai.ai.grounding.languages' => ['it'],
    ]);
    Http::preventStrayRequests();
});

function structuredRequest(bool $web = false): StructuredChatRequestData
{
    return new StructuredChatRequestData(
        system: 'Rispondi solo in JSON.',
        user: 'Dammi un colore.',
        schemaName: 'colore',
        schema: ['type' => 'object', 'properties' => ['colore' => ['type' => 'string']], 'required' => ['colore'], 'additionalProperties' => false],
        webSearch: $web,
    );
}

/** @param  array<string, mixed>  $extra */
function fakeAnswer(string $content, array $extra = []): void
{
    Http::fake(['openrouter.test/*' => Http::response([
        'model' => 'vendor/principale',
        'choices' => [['message' => ['content' => $content] + $extra]],
        'usage' => ['prompt_tokens' => 10, 'completion_tokens' => 5],
    ])]);
}

it('sends a strict json schema request with fallback models and returns the decoded object', function (): void {
    fakeAnswer('{"colore":"blu"}');

    $result = app(RequestStructuredChatAction::class)->execute(structuredRequest());

    expect($result->data)->toBe(['colore' => 'blu'])
        ->and($result->model)->toBe('vendor/principale')
        ->and($result->usage['prompt_tokens'] ?? null)->toBe(10);

    Http::assertSent(function (Request $request): bool {
        return $request->url() === 'https://openrouter.test/api/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer chiave-di-prova')
            && $request->hasHeader('X-Title', 'Predict')
            && data_get($request->data(), 'models') === ['vendor/principale', 'vendor/riserva']
            && data_get($request->data(), 'response_format.type') === 'json_schema'
            && data_get($request->data(), 'response_format.json_schema.strict') === true
            && data_get($request->data(), 'provider.require_parameters') === true
            && ! collect(SafeArrayCastAction::cast(data_get($request->data(), 'plugins')))->contains('id', 'web');
    });
});

it('asks for web search and returns the cited pages once each', function (): void {
    $citation = fn (string $url): array => ['type' => 'url_citation', 'url_citation' => ['url' => $url, 'title' => 'Fonte']];
    fakeAnswer('{"colore":"rosso"}', ['annotations' => [$citation('https://a.example'), $citation('https://a.example'), $citation('https://b.example')]]);

    $result = app(RequestStructuredChatAction::class)->execute(structuredRequest(web: true));

    expect(array_column($result->citations, 'url'))->toBe(['https://a.example', 'https://b.example']);
    Http::assertSent(fn (Request $request): bool => collect(SafeArrayCastAction::cast(data_get($request->data(), 'plugins')))
        ->contains(fn (mixed $p): bool => data_get($p, 'id') === 'web' && data_get($p, 'max_results') === 3));
});

it('uses the web search server tool when configured', function (): void {
    config(['ai.ai.providers.openrouter.web_search_mode' => 'tool']);
    fakeAnswer('{"colore":"verde"}');

    app(RequestStructuredChatAction::class)->execute(structuredRequest(web: true));

    Http::assertSent(fn (Request $request): bool => data_get($request->data(), 'tools.0.type') === 'openrouter:web_search');
});

it('accepts json wrapped in a code fence', function (): void {
    fakeAnswer("```json\n{\"colore\":\"giallo\"}\n```");

    expect(app(RequestStructuredChatAction::class)->execute(structuredRequest())->data['colore'])->toBe('giallo');
});

it('fails closed on missing keys, invalid json, http errors and missing api key', function (string $case): void {
    match ($case) {
        'chiave mancante' => fakeAnswer('{"altro":"x"}'),
        'json non valido' => fakeAnswer('non sono json'),
        'errore http' => Http::fake(['openrouter.test/*' => Http::response(['error' => ['message' => 'No endpoints found']], 404)]),
        'senza api key' => config(['ai.ai.providers.openrouter.api_key' => null]),
        default => throw new InvalidArgumentException($case),
    };

    expect(fn () => app(RequestStructuredChatAction::class)->execute(structuredRequest()))
        ->toThrow(AiRequestException::class);
})->with(['chiave mancante', 'json non valido', 'errore http', 'senza api key']);

/*
 * Provider di riserva (es. Groq): API compatibile OpenAI "pura", senza ricerca web.
 */
function withGroqFallback(): void
{
    config([
        'ai.ai.fallback_providers' => ['groq'],
        'ai.ai.providers.groq' => [
            'base_url' => 'https://groq.test/openai/v1',
            'api_key' => 'chiave-groq',
            'models' => ['openai/gpt-oss-120b', 'qwen/qwen3.8-27b'],
            'timeout' => 30,
            'flavor' => 'openai',
            'web_search' => false,
        ],
    ]);
}

it('falls back to groq, sending only standard fields and one model at a time', function (): void {
    withGroqFallback();
    Http::fake([
        'openrouter.test/*' => Http::response(['error' => ['message' => 'Servizio non disponibile']], 503),
        'groq.test/*' => Http::sequence()
            ->push(['error' => ['message' => 'model overloaded']], 503)
            ->push(['model' => 'qwen/qwen3.8-27b', 'choices' => [['message' => ['content' => '{"colore":"viola"}']]]]),
    ]);

    $result = app(RequestStructuredChatAction::class)->execute(structuredRequest());

    expect($result->data)->toBe(['colore' => 'viola'])->and($result->model)->toBe('qwen/qwen3.8-27b');
    Http::assertSent(fn (Request $r): bool => str_starts_with($r->url(), 'https://groq.test/')
        && data_get($r->data(), 'model') === 'openai/gpt-oss-120b'
        && data_get($r->data(), 'plugins') === null
        && data_get($r->data(), 'provider') === null
        && data_get($r->data(), 'models') === null
        && data_get($r->data(), 'response_format.json_schema.strict') === true
        && $r->hasHeader('Authorization', 'Bearer chiave-groq'));
    Http::assertSent(fn (Request $r): bool => str_starts_with($r->url(), 'https://groq.test/') && data_get($r->data(), 'model') === 'qwen/qwen3.8-27b');
});

it('never answers a web search request with a provider that cannot search (free grounding off)', function (): void {
    withGroqFallback();
    Http::fake(['openrouter.test/*' => Http::response([], 500), 'groq.test/*' => Http::response(['choices' => [['message' => ['content' => '{"colore":"x"}']]]])]);

    expect(fn () => app(RequestStructuredChatAction::class)->execute(structuredRequest(web: true)))->toThrow(AiRequestException::class);
    Http::assertNotSent(fn (Request $r): bool => str_starts_with($r->url(), 'https://groq.test/'));
});

it('lets a provider without web search answer when the search is only a help', function (): void {
    withGroqFallback();
    Http::fake(['openrouter.test/*' => Http::response([], 500), 'groq.test/*' => Http::response(['choices' => [['message' => ['content' => '{"colore":"blu"}']]]])]);

    $request = new StructuredChatRequestData(system: 's', user: 'u', schemaName: 'colore', schema: ['type' => 'object', 'properties' => ['colore' => ['type' => 'string']], 'required' => ['colore'], 'additionalProperties' => false], webSearch: true, webSearchRequired: false);

    expect(app(RequestStructuredChatAction::class)->execute($request)->data['colore'])->toBe('blu');
});

/**
 * Wikipedia finta: una pagina (o nessuna) per qualsiasi ricerca, in una sola chiamata.
 *
 * @return array<string, PromiseInterface>
 */
function fakeWikipedia(bool $found = true): array
{
    return ['it.wikipedia.org/*' => Http::response($found
        ? ['query' => ['pages' => ['1' => ['index' => 1, 'title' => 'Festival di Sanremo 2025', 'extract' => 'Il Festival di Sanremo 2025 è stato vinto da Olly con Balorda nostalgia.']]]]
        : ['batchcomplete' => '']),
    ];
}

it('falls back to free Wikipedia grounding when no provider can search (e.g. no credit) and cites the pages', function (): void {
    withGroqFallback();
    config(['ai.ai.grounding.enabled' => true]);
    Http::fake([
        'openrouter.test/*' => Http::response(['error' => ['message' => 'Insufficient credits']], 402),
        ...fakeWikipedia(),
        'groq.test/*' => Http::sequence()
            ->push(['model' => 'openai/gpt-oss-120b', 'choices' => [['message' => ['content' => '{"queries":["Festival di Sanremo 2025"]}']]]])
            ->push(['model' => 'openai/gpt-oss-120b', 'choices' => [['message' => ['content' => '{"colore":"Olly"}']]]]),
    ]);

    $result = app(RequestStructuredChatAction::class)->execute(structuredRequest(web: true));

    expect($result->data)->toBe(['colore' => 'Olly'])
        ->and($result->grounding)->toBe('wikipedia')
        ->and($result->citations)->toBe([['url' => 'https://it.wikipedia.org/wiki/Festival_di_Sanremo_2025', 'title' => 'Festival di Sanremo 2025 — Wikipedia']]);
    // la risposta vincolata agli estratti: niente ricerca web, estratto nel prompt
    Http::assertSent(fn (Request $r): bool => str_starts_with($r->url(), 'https://groq.test/')
        && str_contains(SafeStringCastAction::cast(data_get($r->data(), 'messages.1.content')), 'vinto da Olly')
        && data_get($r->data(), 'plugins') === null);
});

it('uses the caller search queries and fails closed when Wikipedia has nothing', function (): void {
    withGroqFallback();
    config(['ai.ai.grounding.enabled' => true]);
    Http::fake(['openrouter.test/*' => Http::response([], 402), ...fakeWikipedia(found: false), 'groq.test/*' => Http::response(['choices' => [['message' => ['content' => '{"colore":"x"}']]]])]);

    $request = new StructuredChatRequestData(system: 's', user: 'u', schemaName: 'colore', schema: ['type' => 'object', 'properties' => ['colore' => ['type' => 'string']], 'required' => ['colore'], 'additionalProperties' => false], webSearch: true, searchQueries: ['evento inesistente']);

    expect(fn () => app(RequestStructuredChatAction::class)->execute($request))->toThrow(AiRequestException::class, 'Nessun estratto');
    Http::assertNotSent(fn (Request $r): bool => str_starts_with($r->url(), 'https://groq.test/'));
});

it('marks answers that used the provider web search', function (): void {
    fakeAnswer('{"colore":"blu"}', ['annotations' => [['type' => 'url_citation', 'url_citation' => ['url' => 'https://fonte.example', 'title' => 'Fonte']]]]);

    expect(app(RequestStructuredChatAction::class)->execute(structuredRequest(web: true))->grounding)->toBe('web')
        ->and(app(RequestStructuredChatAction::class)->execute(structuredRequest())->grounding)->toBeNull();
});

it('is available for web search requests with any key when free grounding is on', function (): void {
    withGroqFallback();
    config(['ai.ai.providers.openrouter.api_key' => null]);

    expect(app(RequestStructuredChatAction::class)->isAvailable(structuredRequest(web: true)))->toBeFalse();
    config(['ai.ai.grounding.enabled' => true]);
    expect(app(RequestStructuredChatAction::class)->isAvailable(structuredRequest(web: true)))->toBeTrue();
});
