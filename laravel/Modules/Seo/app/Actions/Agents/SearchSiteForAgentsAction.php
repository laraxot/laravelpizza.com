<?php

declare(strict_types=1);

namespace Modules\Seo\Actions\Agents;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Cms\Models\Page;
use Modules\Seo\Actions\Sitemap\BuildSitemapAction;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_decode;
use function Safe\parse_url;
use function Safe\preg_match_all;
use function Safe\preg_replace;
use function Safe\preg_split;

/**
 * `/.well-known/search`: ricerca nel sito per gli agenti AI, con la convenzione «Search for Agents» di Cloudflare
 * (risposta in Markdown, passaggi del contenuto con fonte e punteggio, nessuna risposta generata). Il sito non è dietro
 * Cloudflare: lo stesso contratto lo serve Laravel, sul contenuto delle pagine CMS.
 *
 * Cerca solo nelle URL della sitemap: stesse regole di `noindex`, alias e lingue scritte, una sola fonte.
 * Accetta `GET ?q=` e il metodo `QUERY` (RFC 10008) con corpo testo o JSON `{"q": "..."}`.
 *
 * @see https://developers.cloudflare.com/ai-search/how-to/search-for-agents/
 * @see ../../../docs/adr/0004-search-for-agents-endpoint.md
 *
 * @contract docs/contracts/search-site-for-agents-action.md
 */
final class SearchSiteForAgentsAction
{
    use QueueableAction;

    public const int LIMIT = 10;

    /** Chiavi dei blocchi che non sono testo per chi legge (viste, immagini, link, icone). */
    private const array SKIPPED_KEYS = ['view', 'image', 'images', 'url', 'href', 'icon', 'slug', 'type', 'color', 'video', 'link', 'primary_cta_url', 'secondary_cta_url', 'map_url', 'embed'];

    /** Parole troppo comuni per distinguere una pagina dall'altra (italiano e inglese). */
    private const array STOPWORDS = ['del', 'della', 'delle', 'dei', 'degli', 'dello', 'nel', 'nella', 'nelle', 'nei', 'per', 'con', 'che', 'chi', 'una', 'uno', 'gli', 'le', 'il', 'lo', 'la', 'di', 'da', 'in', 'su', 'tra', 'fra', 'come', 'cosa', 'quando', 'quanto', 'ogni', 'sono', 'serve', 'deve', 'devo', 'mio', 'mia', 'the', 'and', 'for', 'what', 'how', 'does', 'with', 'from'];

    public function __invoke(Request $request): Response
    {
        $query = $this->queryOf($request);
        if ($query === '') {
            return response("# Missing query\n\nUse `GET /.well-known/search?q=your+question` or the `QUERY` method with a text or `{\"q\": \"...\"}` body.\n", 400, $this->headers());
        }

        return response($this->execute($query), 200, $this->headers());
    }

    public function execute(string $query, int $limit = self::LIMIT): string
    {
        $query = trim(preg_replace('/\s+/u', ' ', $query));
        $terms = $this->terms($query);
        $markdown = '# Search results for: "'.str_replace('"', "'", $query).'"'."\n\n";

        $documents = $terms === [] ? [] : $this->documents();
        $weights = $this->weights($terms, $documents);

        $results = [];
        foreach ($documents as $document) {
            $best = ['score' => 0.0, 'index' => 0];
            foreach ($document['passages'] as $index => $passage) {
                $hits = $this->hits($weights, $passage);
                if ($hits > $best['score']) {
                    $best = ['score' => $hits, 'index' => $index];
                }
            }
            $score = $best['score'] + 2.0 * $this->hits($weights, $document['title']) + 0.25 * $this->hits($weights, implode(' ', $document['passages']));
            if ($score > 0.0) {
                $results[] = ['score' => $score, 'title' => $document['title'], 'url' => $document['url'], 'passage' => $this->context($document['passages'], $best['index'])];
            }
        }

        if ($results === []) {
            return $markdown."No results.\n";
        }

        usort($results, static fn (array $a, array $b): int => $b['score'] <=> $a['score'] ?: strcmp($a['url'], $b['url']));
        $results = array_slice($results, 0, max(1, $limit));
        $top = $results[0]['score'];

        $blocks = [];
        foreach ($results as $result) {
            $blocks[] = '## '.$result['title'].' (score: '.number_format($result['score'] / $top, 3, '.', '').")\n\n"
                .'Source: '.$result['url']."\n\n"
                .$result['passage']."\n";
        }

        return $markdown.implode("\n---\n\n", $blocks);
    }

    /**
     * Una voce per URL della sitemap che corrisponde a una pagina CMS: titolo e passaggi di testo nella lingua dell'URL.
     *
     * @return list<array{url: string, title: string, passages: list<string>}>
     */
    public function documents(): array
    {
        $pages = [];
        foreach (Page::query()->get() as $page) {
            $slug = $page->getAttribute('slug');
            if (is_string($slug)) {
                $path = preg_replace('/\.index$/', '', $slug);
                $pages[$path === 'home' ? '' : str_replace('.', '/', $path)] = $page;
            }
        }

        $matches = [];
        preg_match_all('#<loc>([^<]+)</loc>#', app(BuildSitemapAction::class)->execute(), $matches);

        $documents = [];
        foreach ($matches[1] as $loc) {
            $url = html_entity_decode($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $path = parse_url($url, PHP_URL_PATH);
            if (! is_string($path)) {
                continue;
            }
            $segments = explode('/', trim($path, '/'), 2);
            $page = $pages[$segments[1] ?? ''] ?? null;
            if (! $page instanceof Page) {
                continue;
            }
            $locale = $segments[0];
            $titles = $this->localeMap($page->getRawOriginal('title'));
            $blocks = $this->localeMap($page->getRawOriginal('content_blocks'));
            $title = $titles[$locale] ?? null;
            $passages = $this->passages($blocks[$locale] ?? []);
            if (is_string($title) && $passages !== []) {
                $documents[] = ['url' => $url, 'title' => $this->clean($title), 'passages' => $passages];
            }
        }

        return $documents;
    }

    private function queryOf(Request $request): string
    {
        $query = $request->query('q');
        if (! is_string($query) || trim($query) === '') {
            $body = $request->getContent();
            if (str_contains((string) $request->header('Content-Type'), 'json')) {
                try {
                    $decoded = json_decode($body, true);
                    $query = is_array($decoded) && is_string($decoded['q'] ?? null) ? $decoded['q'] : '';
                } catch (\Throwable) {
                    $query = '';
                }
            } else {
                $query = $body;
            }
        }

        return mb_substr(trim($query), 0, 300);
    }

    /** @return array<string, string> */
    private function headers(): array
    {
        return [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
            'Cache-Control' => 'public, max-age=3600',
            'Access-Control-Allow-Origin' => '*',
        ];
    }

    /** @return list<string> */
    private function split(string $pattern, string $text): array
    {
        $parts = preg_split($pattern, $text, -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_filter($parts, 'is_string'));
    }

    /** @return list<string> */
    private function terms(string $query): array
    {
        $words = $this->split('/[^\p{L}\p{N}]+/u', mb_strtolower($query));
        $terms = [];
        foreach ($words as $word) {
            if (mb_strlen($word) >= 3 && ! in_array($word, self::STOPWORDS, true)) {
                // Radice grezza: «radiologico» trova anche «radiologica», «verificare» trova «verifiche».
                $terms[] = mb_strlen($word) > 5 ? mb_substr($word, 0, max(5, mb_strlen($word) - 3)) : $word;
            } elseif (preg_match_all('/^\d+$/u', $word) === 1) {
                $terms[] = $word;
            }
        }

        return array_values(array_unique($terms));
    }

    /**
     * Peso di ogni termine: raro nel sito = distintivo (IDF), presente ovunque («studio») = quasi irrilevante.
     *
     * @param  list<string>  $terms
     * @param  list<array{url: string, title: string, passages: list<string>}>  $documents
     * @return array<string, float>
     */
    private function weights(array $terms, array $documents): array
    {
        $weights = [];
        foreach ($terms as $term) {
            $frequency = count(array_filter($documents, fn (array $document): bool => $this->count($term, $document['title'].' '.implode(' ', $document['passages'])) > 0));
            $weights[$term] = log(1 + count($documents) / max(1, $frequency));
        }

        return $weights;
    }

    /** @param  array<string, float>  $weights */
    private function hits(array $weights, string $text): float
    {
        $score = 0.0;
        foreach ($weights as $term => $weight) {
            $count = $this->count($term, $text);
            if ($count > 0) {
                $score += $weight * (1.0 + 0.1 * min($count - 1, 5));
            }
        }

        return $score;
    }

    private function count(string $term, string $text): int
    {
        $words = $this->split('/[^\p{L}\p{N}]+/u', mb_strtolower($text));

        return count(array_filter($words, static fn (string $word): bool => str_starts_with($word, $term)));
    }

    /**
     * Il passaggio migliore con quelli che lo seguono, fino a circa 600 caratteri: una domanda arriva con la sua risposta.
     *
     * @param  list<string>  $passages
     */
    private function context(array $passages, int $index): string
    {
        $text = $passages[$index] ?? '';
        for ($next = $index + 1; isset($passages[$next]) && mb_strlen($text) < 450; $next++) {
            $text .= ' '.$passages[$next];
        }

        return mb_strlen($text) > 700 ? rtrim(mb_substr($text, 0, 697)).'...' : $text;
    }

    /**
     * Testo dei blocchi diviso in passaggi (paragrafi, voci di elenco, domande e risposte), senza HTML né espressioni Blade.
     *
     * @return list<string>
     */
    private function passages(mixed $blocks): array
    {
        $strings = [];
        $walk = function (mixed $value, int|string $key) use (&$walk, &$strings): void {
            if (is_string($key) && in_array($key, self::SKIPPED_KEYS, true)) {
                return;
            }
            if (is_array($value)) {
                foreach ($value as $childKey => $child) {
                    $walk($child, $childKey);
                }
            } elseif (is_string($value) && ! str_starts_with(trim($value), '/') && ! str_starts_with(trim($value), 'http')) {
                $strings[] = $value;
            }
        };
        $walk($blocks, 0);

        $passages = [];
        foreach ($strings as $string) {
            foreach ($this->split('#</(?:p|li|h[1-6]|td|tr|blockquote)>|<br\s*/?>#i', $string) as $piece) {
                $text = $this->clean($piece);
                if (mb_strlen($text) >= 20) {
                    $passages[] = $text;
                }
            }
        }

        return array_values(array_unique($passages));
    }

    private function clean(string $text): string
    {
        $text = preg_replace('/\{\{.*?\}\}|\{!!.*?!!\}/s', '', $text);

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    /** @return array<string, mixed> mappa lingua => valore, vuota se il campo non è per lingua */
    private function localeMap(mixed $raw): array
    {
        if (is_string($raw)) {
            try {
                $raw = json_decode($raw, true);
            } catch (\Throwable) {
                return [];
            }
        }
        if (! is_array($raw) || array_is_list($raw)) {
            return [];
        }

        /** @var array<string, mixed> $raw */
        return $raw;
    }
}
