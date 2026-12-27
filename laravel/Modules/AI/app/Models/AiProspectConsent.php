<?php

declare(strict_types=1);

namespace Modules\AI\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\Xot\Models\XotBaseModel;

/**
 * Documented legal basis to contact a prospect on one channel for one purpose. Revoking keeps the row (proof of
 * the revocation); a new grant is a new row.
 *
 * @property int $id
 * @property string $workspace_id
 * @property string $public_id
 * @property ProspectChannelEnum $channel
 * @property string $purpose
 * @property string $basis
 * @property string $evidence
 * @property string|null $recorded_by
 * @property Carbon $granted_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $revoked_at
 * @property string|null $revoked_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static Builder<static> query()
 */
class AiProspectConsent extends XotBaseModel
{
    protected $table = 'ai_prospect_consents';

    /** @var list<string> */
    protected $fillable = [
        'workspace_id', 'public_id', 'channel', 'purpose', 'basis', 'evidence', 'recorded_by',
        'granted_at', 'expires_at', 'revoked_at', 'revoked_reason',
    ];

    public function isValidAt(Carbon $moment): bool
    {
        return $this->revoked_at === null
            && $this->granted_at->lessThanOrEqualTo($moment)
            && ($this->expires_at === null || $this->expires_at->greaterThan($moment));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'channel' => ProspectChannelEnum::class,
            'granted_at' => 'datetime',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }
}
