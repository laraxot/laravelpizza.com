<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Search;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Ricerca gratuita su Wikipedia (API MediaWiki, nessuna chiave): per ogni domanda le pagine più pertinenti
 * con l'introduzione in testo semplice e l'indirizzo. È la "ricerca web" di riserva quando quella del
 * provider AI non è disponibile (es. credito OpenRouter finito): vedi RequestStructuredChatAction.
 *
 * Una sola chiamata per ricerca e lingua (`generator=search` + `prop=extracts`) e User-Agent con contatto,
 * come chiede Wikimedia: altrimenti si riceve 429. Con 429 la ricerca si ferma e si usa quello che c'è.
 *
 * Agnostica: non sa nulla del dominio. Gli errori di rete non fermano nulla.
 */
final class SearchWikipediaAction
{
    use QueueableAction;

    private const int ATTEMPTS = 3;

    /**
     * @param  list<string>  $queries
     * @param  list<string>|null  $languages  edizioni di Wikipedia (default ai.ai.grounding.languages)
     * @return list<array{url: string, title: string, text: string}>
     */
    public function execute(array $queries, ?array $languages = null, int $perQuery = 2, int $maxChars = 1800): array
    {
        $languages ??= $this->configList('ai.ai.grounding.languages', ['it', 'en']);
        $pages = [];
        foreach (array_slice(array_values(array_unique(array_filter(array_map('trim', $queries)))), 0, 4) as $query) {
            foreach ($languages as $lang) {
                $json = $this->get($lang, [
                    'action' => 'query', 'generator' => 'search', 'gsrsearch' => $query, 'gsrlimit' => $perQuery,
                    'prop' => 'extracts', 'exintro' => 1, 'explaintext' => 1, 'exlimit' => $perQuery,
                    'redirects' => 1, 'format' => 'json',
                ]);
                if ($json === null) {
                    return array_slice(array_values($pages), 0, 8);
                }
                foreach ($this->pagesOf($json) as $page) {
                    $key = $lang.':'.$page['title'];
                    if (isset($pages[$key]) || $page['extract'] === '') {
                        continue;
                    }
                    $pages[$key] = [
                        'url' => 'https://'.$lang.'.wikipedia.org/wiki/'.rawurlencode(str_replace(' ', '_', $page['title'])),
                        'title' => $page['title'].' — Wikipedia',
                        'text' => Str::limit($page['extract'], $maxChars),
                    ];
                }
            }
        }

        return array_slice(array_values($pages), 0, 8);
    }

    /**
     * Pagine della risposta, nell'ordine di pertinenza della ricerca.
     *
     * @param  array<mixed>  $json
     * @return list<array{title: string, extract: string}>
     */
    private function pagesOf(array $json): array
    {
        $query = is_array($json['query'] ?? null) ? $json['query'] : [];
        $pages = is_array($query['pages'] ?? null) ? $query['pages'] : [];
        $out = [];
        foreach ($pages as $page) {
            if (is_array($page) && is_string($page['title'] ?? null)) {
                $out[] = [
                    'index' => is_int($page['index'] ?? null) ? $page['index'] : 99,
                    'title' => $page['title'],
                    'extract' => is_string($page['extract'] ?? null) ? trim($page['extract']) : '',
                ];
            }
        }
        usort($out, static fn (array $a, array $b): int => $a['index'] <=> $b['index']);

        return array_map(static fn (array $p): array => ['title' => $p['title'], 'extract' => $p['extract']], $out);
    }

    /**
     * @param  array<string, string|int>  $params
     * @return array<mixed>|null null = limite di richieste raggiunto (429): meglio fermarsi
     */
    private function get(string $lang, array $params): ?array
    {
        if (\Safe\preg_match('/^[a-z]{2,3}$/', $lang) !== 1) {
            return [];
        }
        for ($attempt = 1; ; $attempt++) {
            try {
                $response = Http::timeout(15)
                    ->withHeaders(['User-Agent' => $this->userAgent()])
                    ->get('https://'.$lang.'.wikipedia.org/w/api.php', $params);
            } catch (ConnectionException $e) {
                Log::warning('Ricerca Wikipedia non riuscita', ['lang' => $lang, 'error' => $e->getMessage()]);

                return [];
            }
            // 429: si riprova dopo Retry-After (max 3 s), al massimo 3 volte
            if ($response->status() !== 429 || $attempt >= self::ATTEMPTS) {
                break;
            }
            $wait = is_numeric($response->header('Retry-After')) ? (int) $response->header('Retry-After') : $attempt;
            Sleep::for(min(3, max(1, $wait)))->seconds();
        }
        if ($response->status() === 429) {
            Log::warning('Wikipedia: troppe richieste (429), ricerca interrotta', ['lang' => $lang]);

            return null;
        }
        $json = $response->successful() ? $response->json() : null;

        return is_array($json) ? $json : [];
    }

    /**
     * Regola Wikimedia: nome/versione e un contatto (sito o email); gli User-Agent generici vengono limitati.
     * Configurabile con AI_GROUNDING_USER_AGENT.
     */
    private function userAgent(): string
    {
        $configured = config('ai.ai.grounding.user_agent');
        if (is_string($configured) && trim($configured) !== '') {
            return trim($configured);
        }
        $name = config('app.name');
        $url = config('app.url');

        return (is_string($name) && $name !== '' ? $name : 'Laravel').'/1.0 ('.(is_string($url) && $url !== '' ? $url : 'https://github.com/laraxot').')';
    }

    /**
     * @param  list<string>  $default
     * @return list<string>
     */
    private function configList(string $key, array $default): array
    {
        $value = config($key);
        if (! is_array($value)) {
            return $default;
        }
        $out = array_values(array_filter($value, static fn (mixed $v): bool => is_string($v) && $v !== ''));

        return $out === [] ? $default : $out;
    }
}
