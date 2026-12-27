<?php

declare(strict_types=1);

namespace Modules\Seo\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Post per un canale ufficiale del sito. Ciclo: `draft` (scritto dall'AI o a mano) → `published` dopo
 * l'approvazione di una persona (Telegram: inviato dal sito; X, LinkedIn, Facebook: aperto nella pagina di
 * condivisione del social e segnato come pubblicato), oppure `failed` con l'errore.
 *
 * @property int $id
 * @property string $channel
 * @property string $text
 * @property string|null $url
 * @property string|null $image_url
 * @property string $status
 * @property string|null $source_type
 * @property int|null $source_id
 * @property Carbon|null $published_at
 * @property string|null $external_id
 * @property string|null $error
 */
class SocialPost extends BaseModel
{
    use SoftDeletes;

    public const string STATUS_DRAFT = 'draft';

    public const string STATUS_PUBLISHED = 'published';

    public const string STATUS_FAILED = 'failed';

    public const string CHANNEL_TELEGRAM = 'telegram';

    /** Canali gestiti: Telegram si pubblica dal sito, gli altri dalla pagina di condivisione del social. */
    public const array CHANNELS = ['telegram', 'x', 'linkedin', 'facebook'];

    /** @var list<string> */
    protected $fillable = ['channel', 'text', 'url', 'image_url', 'status', 'source_type', 'source_id', 'published_at', 'external_id', 'error'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), ['published_at' => 'datetime']);
    }

    /** @return MorphTo<Model, $this> */
    public function source(): MorphTo
    {
        return $this->morphTo();
    }

    /** Testo completo da pubblicare: il testo e, se manca, il link in fondo. */
    public function message(): string
    {
        $text = trim($this->text);
        if (is_string($this->url) && $this->url !== '' && ! str_contains($text, $this->url)) {
            $text .= "\n\n".$this->url;
        }

        return $text;
    }
}
