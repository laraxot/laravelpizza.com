<?php

declare(strict_types=1);

use Modules\Seo\Actions\Agents\SearchSiteForAgentsAction;
use Modules\Seo\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\preg_match_all;
use function Safe\preg_split;

uses(TestCase::class);

/*
 * `/.well-known/search` (convenzione «Search for Agents» di Cloudflare, ADR Seo 0004): Markdown, passaggi con fonte e
 * punteggio, solo URL della sitemap, GET e QUERY, niente sessione. Contratto: docs/contracts/search-site-for-agents-action.md.
 */

/**
 * Prima pagina indicizzabile con testo: la parola più lunga del suo titolo è una query che deve trovarla.
 *
 * @return array{url: string, title: string, passages: list<string>}
 */
function seoAgentsSampleDocument(): array
{
    $documents = app(SearchSiteForAgentsAction::class)->documents();
    if ($documents === []) {
        Assert::markTestSkipped('Nessuna pagina CMS indicizzabile con testo in questo ambiente.');
    }

    return $documents[0];
}

test('SEO-AGENTS-INV-1: a query returns Markdown passages with source and score, best first, as text/markdown without cookies', function (): void {
    $document = seoAgentsSampleDocument();
    $words = preg_split('/[^\p{L}\p{N}]+/u', $document['title'], -1, PREG_SPLIT_NO_EMPTY);
    $words = array_values(array_filter($words, 'is_string'));
    Assert::assertNotEmpty($words);
    usort($words, static fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));

    $response = $this->get('/.well-known/search?q='.urlencode($words[0]));

    $sessionCookie = config('session.cookie');
    Assert::assertIsString($sessionCookie);
    $response->assertOk()->assertHeader('X-Robots-Tag', 'noindex')->assertCookieMissing($sessionCookie);
    expect((string) $response->headers->get('Content-Type'))->toStartWith('text/markdown');
    $body = (string) $response->getContent();
    expect($body)->toStartWith('# Search results for: "'.$words[0].'"')
        ->toContain('(score: 1.000)')
        ->toContain('Source: ');
})->group('SEO-AGENTS-INV-1');

test('SEO-AGENTS-INV-2: every source is a URL listed in the sitemap', function (): void {
    seoAgentsSampleDocument();
    $sitemap = (string) $this->get('/sitemap.xml')->getContent();
    $sources = [];
    preg_match_all('#^Source: (\S+)$#m', app(SearchSiteForAgentsAction::class)->execute('radioprotezione studio servizi', 50), $sources);

    foreach ($sources[1] as $url) {
        Assert::assertStringContainsString('<loc>'.htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>', $sitemap, $url);
    }
})->group('SEO-AGENTS-INV-2');

test('SEO-AGENTS-INV-3: the QUERY method accepts a plain-text or JSON body, like GET', function (): void {
    $document = seoAgentsSampleDocument();
    $query = $document['title'];

    $text = $this->call('QUERY', '/.well-known/search', [], [], [], ['CONTENT_TYPE' => 'text/plain'], $query);
    $json = $this->call('QUERY', '/.well-known/search', [], [], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['q' => $query], JSON_THROW_ON_ERROR));

    $text->assertOk();
    $json->assertOk();
    expect($text->getContent())->toBe($json->getContent())->toContain('Source: '.$document['url']);
})->group('SEO-AGENTS-INV-3');

test('SEO-AGENTS-INV-4: an empty query is a 400 that explains how to ask, and a query with no match says so', function (): void {
    $this->get('/.well-known/search')->assertStatus(400)->assertSee('?q=', false);
    expect(app(SearchSiteForAgentsAction::class)->execute('zzqxw kkjhv'))->toContain('No results.');
})->group('SEO-AGENTS-INV-4');

test('SEO-AGENTS-INV-5: passages carry no HTML and no Blade expressions', function (): void {
    foreach (app(SearchSiteForAgentsAction::class)->documents() as $document) {
        foreach ($document['passages'] as $passage) {
            expect($passage)->not->toContain('{{')->not->toMatch('/<[a-z][^>]*>/i');
        }
    }
})->group('SEO-AGENTS-INV-5');

test('SEO-AGENTS-INV-6: every HTML page announces the endpoint to agents with the four agent:* meta tags', function (): void {
    $html = (string) $this->get('/it')->getContent();

    expect($html)->toContain('<meta name="agent:endpoint" content="'.route('seo.agents.search').'?q={query}">')
        ->toContain('<meta name="agent:method" content="GET">')
        ->toContain('name="agent:instructions"')
        ->toContain('name="agent:documentation"');
})->group('SEO-AGENTS-INV-6');
