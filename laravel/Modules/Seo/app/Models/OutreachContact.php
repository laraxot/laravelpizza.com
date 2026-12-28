<?php

declare(strict_types=1);

namespace Modules\Seo\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Persona o testata da contattare (inserita a mano: niente raccolta automatica di indirizzi). L'AI prepara
 * oggetto e testo dell'email; chi invia e' una persona, dal proprio client di posta. Poi si segna l'esito e,
 * se arriva, il link ottenuto.
 *
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string|null $website
 * @property string|null $topic
 * @property string|null $notes
 * @property string $status
 * @property string|null $draft_subject
 * @property string|null $draft_body
 * @property string|null $pitch_url
 * @property string|null $earned_link
 * @property Carbon|null $contacted_at
 */
class OutreachContact extends BaseModel
{
    use SoftDeletes;

    /** Stati in ordine di avanzamento. */
    public const array STATUSES = ['new', 'drafted', 'sent', 'replied', 'linked', 'declined'];

    /** @var list<string> */
    protected $fillable = ['name', 'email', 'website', 'topic', 'notes', 'status', 'draft_subject', 'draft_body', 'pitch_url', 'earned_link', 'contacted_at'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), ['contacted_at' => 'datetime']);
    }

    /** Link `mailto:` con oggetto e testo della bozza: l'email parte dal client di chi la manda. */
    public function mailtoUrl(): ?string
    {
        if (! is_string($this->email) || ! filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        return 'mailto:'.rawurlencode($this->email).'?'.http_build_query([
            'subject' => (string) $this->draft_subject,
            'body' => (string) $this->draft_body,
        ], '', '&', PHP_QUERY_RFC3986);
    }
}
