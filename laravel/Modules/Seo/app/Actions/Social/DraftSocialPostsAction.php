<?php

declare(strict_types=1);

namespace Modules\Seo\Actions\Social;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\AI\Actions\Chat\RequestStructuredChatAction;
use Modules\AI\Datas\StructuredChatRequestData;
use Modules\AI\Exceptions\AiRequestException;
use Modules\Seo\Models\SocialPost;
use Spatie\QueueableAction\QueueableAction;

/**
 * Bozze dei post per i canali ufficiali quando esce un contenuto del sito (report, articolo...), scritte dall'AI.
 *
 * Generica: il modulo che pubblica passa titolo, sommario, URL e il modello sorgente. Una bozza per canale e per
 * sorgente (non si duplica). Niente si pubblica da solo: le bozze aspettano l'approvazione nel pannello Seo.
 * Senza AI raggiungibile la bozza e' il titolo con il link, da sistemare a mano.
 */
final class DraftSocialPostsAction
{
    use QueueableAction;

    /** Lunghezza massima per canale (X: 280 con il link accorciato a 23). */
    private const array LIMITS = ['x' => 250, 'telegram' => 900, 'linkedin' => 1200, 'facebook' => 900];

    /**
     * @param  list<string>|null  $channels  null = quelli di `seo.config.social.channels`
     * @return list<SocialPost> bozze create (vuoto se esistevano gia')
     */
    public function execute(string $title, string $summary, string $url, ?Model $source = null, ?array $channels = null, string $locale = 'it'): array
    {
        $configured = config('seo.config.social.channels');
        $channels ??= is_array($configured) ? array_values(array_filter($configured, 'is_string')) : [];
        $channels = array_values(array_intersect($channels, SocialPost::CHANNELS));
        if ($source !== null) {
            $existing = array_values(array_filter(SocialPost::query()->withTrashed()->where('source_type', $source->getMorphClass())->where('source_id', $source->getKey())->pluck('channel')->all(), 'is_string'));
            $channels = array_values(array_diff($channels, $existing));
        }
        if ($channels === []) {
            return [];
        }

        $texts = $this->write($title, $summary, $channels, $locale);
        $posts = [];
        foreach ($channels as $channel) {
            $posts[] = SocialPost::query()->create([
                'channel' => $channel,
                'text' => Str::limit($texts[$channel] ?? $title, self::LIMITS[$channel] ?? 900, '…'),
                'url' => $url,
                'status' => SocialPost::STATUS_DRAFT,
                'source_type' => $source?->getMorphClass(),
                'source_id' => $source?->getKey(),
            ]);
        }

        return $posts;
    }

    /**
     * @param  list<string>  $channels
     * @return array<string, string>
     */
    private function write(string $title, string $summary, array $channels, string $locale): array
    {
        $properties = [];
        foreach ($channels as $channel) {
            $properties[$channel] = ['type' => 'string'];
        }
        $limits = implode(', ', array_map(static fn (string $c): string => $c.' max '.(self::LIMITS[$c] ?? 900).' caratteri', $channels));

        try {
            $result = app(RequestStructuredChatAction::class)->execute(new StructuredChatRequestData(
                system: "Scrivi i post per i canali ufficiali di un sito, nella lingua '{$locale}'. Regole: solo fatti presenti nel testo dato, "
                    .'nessun numero inventato, tono sobrio e informativo, niente clickbait ne\' promesse di guadagno, al massimo 2 hashtag pertinenti, '
                    ."niente link (lo aggiunge il sito), niente markdown. Limiti: {$limits}.",
                user: "Titolo: {$title}\nSommario: {$summary}",
                schemaName: 'seo_social_posts',
                schema: ['type' => 'object', 'additionalProperties' => false, 'required' => $channels, 'properties' => $properties],
                webSearch: false,
                temperature: 0.5,
                maxTokens: 1500,
                webSearchRequired: false,
            ));
        } catch (AiRequestException $e) {
            report($e);

            return [];
        }

        $texts = [];
        foreach ($channels as $channel) {
            $text = $result->data[$channel] ?? null;
            if (is_string($text) && trim($text) !== '') {
                $texts[$channel] = trim($text);
            }
        }

        return $texts;
    }
}
