<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\QueryException;
use Modules\Rating\Datas\RatingData;
use Modules\Rating\Models\BaseRating;
use Modules\Rating\Models\Traits\HasRatingsTrait;
use Modules\Rating\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

uses(TestCase::class);

/*
 * Regola (ADR Rating 0003): l'Excel di una lista di schede valutate contiene tutto quello
 * che si vede in /compila — le valutazioni e i rating in sola lettura (totali, importi),
 * che il salvataggio scrive nel pivot.
 *
 * La guardia non conosce i moduli: scopre da sola ogni Resource con getXlsFields() il cui
 * modello usa HasRatingsTrait. Un modulo nuovo con schede valutate e' coperto senza
 * scrivere test. Caso sorgente: IndennitaResponsabilita 2026-11-25, la lista base filtrava
 * i rating per classToAlias(getModel()) = FQCN e l'Excel perdeva tutte le valutazioni.
 */

/**
 * @return list<class-string>
 */
function ratingHostResourcesWithXlsExport(): array
{
    $resources = [];
    $files = Finder::create()->files()->name('*Resource.php')->depth(0)->in(base_path('Modules/*/app/Filament/Resources'));

    foreach ($files as $file) {
        $module = basename(dirname($file->getPath(), 3));
        $class = 'Modules\\'.$module.'\\Filament\\Resources\\'.$file->getBasename('.php');
        if (! class_exists($class) || (new ReflectionClass($class))->isAbstract() || ! method_exists($class, 'getXlsFields')) {
            continue;
        }

        $model = $class::getModel();
        if (is_string($model) && in_array(HasRatingsTrait::class, class_uses_recursive($model), true)) {
            $resources[] = $class;
        }
    }

    return $resources;
}

it('exports every rating of the year, readonly totals included, from every rating host list', function (): void {
    $checked = 0;

    foreach (ratingHostResourcesWithXlsExport() as $resource) {
        $modelClass = $resource::getModel();
        Assert::assertIsString($modelClass);
        $host = new $modelClass;
        Assert::assertInstanceOf(Model::class, $host);
        Assert::assertTrue(method_exists($host, 'ratings'));
        $relation = $host->ratings();
        Assert::assertInstanceOf(Relation::class, $relation);
        $ratingClass = $relation->getRelated()::class;
        Assert::assertTrue(is_a($ratingClass, BaseRating::class, true));

        try {
            $readonly = $ratingClass::query()->where('is_readonly', true)->get();
        } catch (QueryException) {
            continue;
        }

        $anno = $readonly
            ->map(static fn (BaseRating $rating): mixed => $rating->extra_attributes?->get('anno'))
            ->filter(static fn (mixed $anno): bool => is_numeric($anno))
            ->max();
        if ($anno === null) {
            continue;
        }

        $alias = method_exists($host, 'classToAlias') ? $host->classToAlias($modelClass) : $modelClass;
        $type = $alias !== $modelClass ? $alias : null;

        $expected = $ratingClass::withExtraAttributes(['anno' => $anno])->get()
            ->reject(static fn (BaseRating $rating): bool => $rating->parent_id !== null)
            ->filter(static fn (BaseRating $rating): bool => $type === null || $rating->extra_attributes?->get('type') === $type)
            ->map(static fn (BaseRating $rating): string => RatingData::ratingXlsValuePath($rating))
            ->values()
            ->all();

        $xlsFields = $resource::getXlsFields([
            'anno_valutatore' => ['anno' => $anno],
            'stabi_repar_anno' => ['anno' => $anno],
        ]);
        Assert::assertIsArray($xlsFields);
        // Stesso contratto di CollectionExport: chiave stringa = path, chiave intera = path nel valore.
        $fields = [];
        foreach ($xlsFields as $key => $value) {
            $path = is_string($key) ? $key : $value;
            if (is_string($path)) {
                $fields[] = $path;
            }
        }

        Assert::assertSame([], array_values(array_diff($expected, $fields)), $resource.' non esporta tutti i rating '.$anno);
        $checked++;
    }

    if ($checked === 0) {
        $this->markTestSkipped('Nessun host con rating in sola lettura nel DB di test.');
    }
});
