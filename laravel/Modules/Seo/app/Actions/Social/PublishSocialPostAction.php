<?php

declare(strict_types=1);

namespace Modules\Seo\Actions\Social;

use Illuminate\Support\Carbon;
use Modules\Notify\Actions\Telegram\SendOfficialTelegramAction;
use Modules\Notify\Datas\TelegramData;
use Modules\Seo\Models\SocialPost;
use Spatie\QueueableAction\QueueableAction;

/**
 * Pubblica un post approvato da una persona sul canale ufficiale.
 *
 * - Telegram: lo invia il sito al canale (`seo.config.social.telegram_chat_id`, bot di Notify `TELEGRAM_BOT_TOKEN`).
 * - X, LinkedIn, Facebook: niente invio automatico (le API di X sono a pagamento e postare a nome di un profilo
 *   richiede l'app approvata): `shareUrl()` apre la pagina di condivisione del social con il testo pronto, chi approva
 *   preme "Pubblica" li' e poi segna il post come pubblicato.
 */
final class PublishSocialPostAction
{
    use QueueableAction;

    public function execute(SocialPost $post): SocialPost
    {
        if ($post->status === SocialPost::STATUS_PUBLISHED) {
            return $post;
        }
        if ($post->channel !== SocialPost::CHANNEL_TELEGRAM) {
            throw new \RuntimeException('Il canale '.$post->channel.' si pubblica dalla pagina di condivisione: usa shareUrl() e poi markPublished().');
        }

        $chatId = config('seo.config.social.telegram_chat_id');
        if (! is_string($chatId) || $chatId === '' || ! class_exists(SendOfficialTelegramAction::class)) {
            $post->forceFill(['status' => SocialPost::STATUS_FAILED, 'error' => 'Canale Telegram non configurato (SEO_TELEGRAM_CHAT_ID, TELEGRAM_BOT_TOKEN).'])->save();

            return $post;
        }

        try {
            $response = app(SendOfficialTelegramAction::class)->execute(new TelegramData(chatId: $chatId, text: $post->message()));
        } catch (\Throwable $e) {
            report($e);
            $post->forceFill(['status' => SocialPost::STATUS_FAILED, 'error' => mb_substr($e->getMessage(), 0, 500)])->save();

            return $post;
        }

        if (($response['success'] ?? false) !== true) {
            $error = $response['error'] ?? 'Telegram ha rifiutato il messaggio.';
            $post->forceFill(['status' => SocialPost::STATUS_FAILED, 'error' => is_string($error) ? $error : 'Telegram ha rifiutato il messaggio.'])->save();

            return $post;
        }
        $messageId = $response['message_id'] ?? null;

        return $this->markPublished($post, is_scalar($messageId) ? (string) $messageId : null);
    }

    public function markPublished(SocialPost $post, ?string $externalId = null): SocialPost
    {
        $post->forceFill([
            'status' => SocialPost::STATUS_PUBLISHED,
            'published_at' => Carbon::now(),
            'external_id' => $externalId,
            'error' => null,
        ])->save();

        return $post;
    }

    /** Pagina di condivisione del social con testo e link gia' compilati (null per Telegram: lo invia il sito). */
    public function shareUrl(SocialPost $post): ?string
    {
        $url = (string) $post->url;
        $text = trim(str_replace($url, '', $post->text));

        return match ($post->channel) {
            'x' => 'https://twitter.com/intent/tweet?'.http_build_query(['text' => $text, 'url' => $url], '', '&', PHP_QUERY_RFC3986),
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?'.http_build_query(['url' => $url], '', '&', PHP_QUERY_RFC3986),
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?'.http_build_query(['u' => $url, 'quote' => $text], '', '&', PHP_QUERY_RFC3986),
            default => null,
        };
    }
}
