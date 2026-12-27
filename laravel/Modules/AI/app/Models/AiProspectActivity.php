<?php

declare(strict_types=1);

namespace Modules\AI\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use LogicException;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\AI\Enums\ProspectReplyIntentEnum;
use Modules\Xot\Models\XotBaseModel;

/**
 * Append-only timeline entry. A correction is a new note, never an edit: the log is the evidence of what was
 * approved and sent, so updates and deletes are refused at model level.
 *
 * @property int $id
 * @property string $workspace_id
 * @property int $ai_prospect_id
 * @property Carbon $occurred_at
 * @property ProspectChannelEnum $channel
 * @property ProspectActivityTypeEnum $type
 * @property string|null $direction 'out' | 'in' | null
 * @property string|null $subject
 * @property string|null $body
 * @property ProspectReplyIntentEnum|null $intent
 * @property string|null $approved_by
 * @property Carbon|null $approved_at
 * @property array<string, mixed>|null $meta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read AiProspect $prospect
 *
 * @method static Builder<static> query()
 */
class AiProspectActivity extends XotBaseModel
{
    public const string OUT = 'out';

    public const string IN = 'in';

    protected $table = 'ai_prospect_activities';

    /** @var list<string> */
    protected $fillable = [
        'workspace_id', 'ai_prospect_id', 'occurred_at', 'channel', 'type', 'direction',
        'subject', 'body', 'intent', 'approved_by', 'approved_at', 'meta',
    ];

    /** @return BelongsTo<AiProspect, $this> */
    public function prospect(): BelongsTo
    {
        return $this->belongsTo(AiProspect::class, 'ai_prospect_id');
    }

    public function isOutbound(): bool
    {
        return $this->direction === self::OUT;
    }

    public function isInbound(): bool
    {
        return $this->direction === self::IN;
    }

    protected static function booted(): void
    {
        static::updating(static function (): never {
            throw new LogicException('Il registro attivita\' e\' append-only: aggiungi una nota invece di modificare.');
        });
        static::deleting(static function (): never {
            throw new LogicException('Il registro attivita\' e\' append-only: le righe non si cancellano.');
        });
        static::creating(static function (self $activity): void {
            if ($activity->isOutbound() && $activity->channel->contactsPerson() && $activity->approved_at === null) {
                throw new LogicException('Un messaggio in uscita verso una persona richiede un\'approvazione registrata.');
            }
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'channel' => ProspectChannelEnum::class,
            'type' => ProspectActivityTypeEnum::class,
            'intent' => ProspectReplyIntentEnum::class,
            'approved_at' => 'datetime',
            'meta' => 'array',
        ];
    }
}
