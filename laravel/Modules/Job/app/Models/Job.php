<?php

declare(strict_types=1);
/**
 * ---.
 */

namespace Modules\Job\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;
use Modules\Job\Database\Factories\JobFactory;
use Modules\Job\Models\Traits\JobMutators;
use Modules\Xot\Contracts\ProfileContract;
use Override;
use Webmozart\Assert\Assert;

/**
 * Modules\Job\Models\Job.
 *
 * @property int $id
 * @property string $queue
 * @property array<array-key, mixed> $payload
 * @property int $attempts
 * @property int|null $reserved_at
 * @property int $available_at
 * @property Carbon $created_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property Carbon|null $updated_at
 * @property-read ProfileContract|null $creator
 * @property-read string|null $display_name
 * @property-read string $status
 * @property-read ProfileContract|null $updater
 *
 * @method static JobFactory factory($count = null, $state = [])
 * @method static Builder<static>|Job newModelQuery()
 * @method static Builder<static>|Job newQuery()
 * @method static Builder<static>|Job query()
 * @method static Builder<static>|Job whereAttempts($value)
 * @method static Builder<static>|Job whereAvailableAt($value)
 * @method static Builder<static>|Job whereCreatedAt($value)
 * @method static Builder<static>|Job whereCreatedBy($value)
 * @method static Builder<static>|Job whereId($value)
 * @method static Builder<static>|Job wherePayload($value)
 * @method static Builder<static>|Job whereQueue($value)
 * @method static Builder<static>|Job whereReservedAt($value)
 * @method static Builder<static>|Job whereUpdatedAt($value)
 * @method static Builder<static>|Job whereUpdatedBy($value)
 *
 * @property-read ProfileContract|null $deleter
 *
 * @mixin \Eloquent
 *
 * @see Modules/Job/docs/factories.md
 */
class Job extends BaseModel
{
    use JobMutators;

    /** Il queue worker scrive solo `created_at` (intero): Eloquent non deve toccare `updated_at`. */
    public const ?string UPDATED_AT = null;

    /**
     * `jobs` e' la tabella della coda database di Laravel: `created_at` e' un intero (Unix), come `available_at`.
     * Con il formato di default il cast `datetime` scriveva «2026-12-27 18:30:00»: "Data truncated".
     */
    protected $dateFormat = 'U';

    protected $fillable = [
        'id',
        'queue',
        'payload',
        'attempts',
        'reserved_at',
        'available_at',
        'created_at',
    ];

    public function getTable(): string
    {
        Assert::string(
            $res = config('queue.connections.database.table'),
            '['.__LINE__.']['.class_basename($this).']',
        );

        return $res;
    }

    /**
     * @return Attribute<string, never>
     */
    public function status(): Attribute
    {
        return Attribute::make(get: function (): string {
            $reservedAt = $this->attributes['reserved_at'] ?? null;
            if ($reservedAt !== null && $reservedAt > 0) {
                return 'running';
            }

            return 'waiting';
        });
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'queue' => 'string',
            'payload' => 'array',
            'attempts' => 'integer',
            'reserved_at' => 'integer',
            'available_at' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'created_by' => 'string',
            'updated_by' => 'string',
        ];
    }
}
