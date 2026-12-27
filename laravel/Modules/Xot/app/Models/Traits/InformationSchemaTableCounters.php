<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Modules\Xot\Models\InformationSchemaTable;
use Webmozart\Assert\Assert;

/**
 * Conteggio dei record di un modello per i badge di navigazione (XotBaseResource::getNavigationBadge()).
 *
 * E' un dato di runtime: sta nella cache di Laravel con una scadenza breve. Prima si scriveva come riga Sushi in
 * `config/<tenant>/database/content/information_schema_tables.json`, file versionato: aprire il pannello lo
 * modificava in git (con il percorso del database della macchina) e il numero, salvato la prima volta, non si
 * aggiornava piu'.
 *
 * @see Modules/Xot/docs/navigation-badge-counts.md
 *
 * @phpstan-require-extends InformationSchemaTable
 */
trait InformationSchemaTableCounters
{
    /** Secondi di validita' del conteggio: un badge puo' essere indietro al massimo di tanto. */
    public const int COUNT_TTL_SECONDS = 300;

    /**
     * Memorizza il numero di record di un modello (es. dopo un'operazione di massa che lo conosce gia').
     *
     * @param  class-string<Model>  $modelClass
     *
     * @see Modules/Xot/docs/navigation-badge-counts.md
     */
    public static function updateModelCount(string $modelClass, int $total): void
    {
        Cache::put(self::countCacheKey(self::resolveModelInstance($modelClass)), $total, self::COUNT_TTL_SECONDS);
    }

    /**
     * Numero di record di un modello, dalla cache o contato e messo in cache.
     *
     * @param  class-string<Model>  $modelClass
     *
     * @see Modules/Xot/docs/navigation-badge-counts.md
     */
    public static function getModelCount(string $modelClass): int
    {
        $model = self::resolveModelInstance($modelClass);

        $count = Cache::remember(self::countCacheKey($model), self::COUNT_TTL_SECONDS, static fn (): int => $model->newQuery()->count());

        Assert::integer($count);

        return $count;
    }

    private static function countCacheKey(Model $model): string
    {
        return 'xot:model-count:'.$model->getConnectionName().':'.$model->getConnection()->getDatabaseName().':'.$model->getTable();
    }

    private static function resolveModelInstance(string $modelClass): Model
    {
        if (! class_exists($modelClass)) {
            throw new \InvalidArgumentException("Model class [{$modelClass}] does not exist");
        }

        $model = app($modelClass);
        if (! $model instanceof Model) {
            throw new \InvalidArgumentException("Class [{$modelClass}] must be an instance of ".Model::class);
        }

        return $model;
    }
}
