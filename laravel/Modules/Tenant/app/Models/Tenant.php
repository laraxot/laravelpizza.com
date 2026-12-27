<?php

declare(strict_types=1);

namespace Modules\Tenant\Models;

// use Modules\Patient\Models\Patient; // Module not available
// use Modules\Dental\Models\Appointment; // Module not available
use Closure;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Modules\Tenant\Database\Factories\TenantFactory;
use Modules\Xot\Contracts\ProfileContract;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

/**
 * Modello Tenant per la gestione multi-tenant dell'applicazione.
 *
 * @property string $name
 * @property string $domain
 * @property string $database
 * @property string $slug
 * @property array<string, mixed>|null $settings
 * @property bool $is_active
 * @property string|null $logo
 * @property \Carbon\Carbon|null $last_activity_at
 * @property-read string $url
 * @property-read EloquentCollection<int, UserContract&Model> $users
 * @property-read int|null $users_count
 *
 * @method static TenantFactory factory($count = null, $state = [])
 * @method static Builder<static>|Tenant newModelQuery()
 * @method static Builder<static>|Tenant newQuery()
 * @method static Builder<static>|Tenant query()
 * @method static Tenant|null first()
 * @method static EloquentCollection<int, Tenant> get()
 * @method static Tenant create(array<string, mixed> $attributes = [])
 * @method static Tenant firstOrCreate(array<string, mixed> $attributes = [], array<string, mixed> $values = [])
 * @method static Builder<static>|Tenant where((string|Closure) $column, mixed $operator = null, mixed $value = null, string $boolean = 'and')
 * @method static Builder<static>|Tenant whereNotNull((string|Expression) $columns)
 * @method static int count(string $columns = '*')
 *
 * @property string $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property ProfileContract|null $creator
 * @property ProfileContract|null $updater
 * @property ProfileContract|null $deleter
 *
 * @method static Builder<static>|Tenant whereCreatedAt($value)
 * @method static Builder<static>|Tenant whereDatabase($value)
 * @method static Builder<static>|Tenant whereDeletedAt($value)
 * @method static Builder<static>|Tenant whereDomain($value)
 * @method static Builder<static>|Tenant whereId($value)
 * @method static Builder<static>|Tenant whereIsActive($value)
 * @method static Builder<static>|Tenant whereName($value)
 * @method static Builder<static>|Tenant whereSlug($value)
 * @method static Builder<static>|Tenant whereUpdatedAt($value)
 * @method static Builder<static>|Tenant whereSettings($value)
 *
 * @mixin \Eloquent
 */
class Tenant extends BaseModel
{
    /*
     * La tabella `tenants` e' del modulo User (Modules\User\Models\Tenant) e ha id UUID: senza HasUuids ogni
     * insert da questo modello falliva con "NOT NULL constraint failed: tenants.id".
     */
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Gli attributi che sono mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'domain',
        'database',
        'slug',
        'settings',
        'is_active',
        'logo',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'province',
        'country',
        'tax_code',
        'vat_number',
        'last_activity_at',
    ];

    /**
     * Utenti del tenant: molti-a-molti sulla pivot `tenant_user` (tenant_id, user_id), come la relazione
     * inversa `HasTenants::tenants()` del modulo User. Era un HasMany su `users.tenant_id`, colonna che non
     * esiste (ogni lettura falliva), e importava `Modules\User\Models\User`: ciclo di dipendenze Tenant<->User.
     *
     * @see Modules/Tenant/docs/tenant-users-relation.md
     *
     * @return BelongsToMany<Model, $this, Pivot, 'pivot'>
     */
    public function users(): BelongsToMany
    {
        // La classe utente del progetto (XotData) e la pivot indovinata da RelationX: Tenant non dipende dal modulo User
        /** @var BelongsToMany<Model, $this, Pivot, 'pivot'> $relation */
        $relation = $this->belongsToManyX(XotData::make()->getUserClass());

        return $relation;
    }

    // Commented out - Patient and Dental modules not available
    // /**
    //  * Relazione con i pazienti associati al tenant.
    //  */
    // public function patients(): HasMany
    // {
    //     return $this->hasMany(Patient::class);
    // }

    // /**
    //  * Relazione con gli appuntamenti associati al tenant.
    //  */
    // public function appointments(): HasMany
    // {
    //     return $this->hasMany(Appointment::class);
    // }

    /**
     * Verifica se il tenant è attivo.
     */
    public function isActive(): bool
    {
        $isActive = $this->attributes['is_active'] ?? false;

        return (bool) $isActive;
    }

    /**
     * Genera lo slug dal nome se non fornito.
     */
    public function setNameAttribute(string $value): void
    {
        $this->attributes['name'] = $value;

        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    /**
     * Restituisce l'URL del tenant.
     */
    public function getUrlAttribute(): string
    {
        $url = $this->domain ?? config('app.url');

        return is_string($url) ? $url : 'http://localhost';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'is_active' => 'boolean',
            'last_activity_at' => 'datetime',
        ];
    }
}
