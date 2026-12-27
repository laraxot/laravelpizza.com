<?php

declare(strict_types=1);

namespace Modules\Rating\Tests\Unit;

use Illuminate\Support\Collection;
use Modules\Rating\Datas\RatingData;
use Modules\Rating\Models\Rating;
use Modules\Rating\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('esporta il criterio e la sua nota una volta sola, senza creare colonne per le opzioni', function (): void {
    $parent = (new Rating)->forceFill(['id' => 17, 'parent_id' => null, 'txt' => '<b>Capacità</b>']);
    $child = (new Rating)->forceFill(['id' => 18, 'parent_id' => 17, 'txt' => 'Alta']);
    $parent->setRelation('children', Collection::make([$child]));

    Assert::assertSame([
        'ratings_by_id.17.xls_export_value' => 'Capacità',
        'ratings_by_id.17.pivot.note' => __('rating::fields.note_for', ['label' => 'Capacità']),
    ], RatingData::criteriaToXlsFieldsByType([$child, $parent]));
});

it('fornisce una intestazione stabile anche per un criterio senza testo né titolo', function (): void {
    $rating = (new Rating)->forceFill(['id' => 19, 'parent_id' => null]);

    Assert::assertSame([
        'ratings_by_id.19.xls_export_value' => 'Rating 19',
    ], RatingData::criteriaToXlsFieldsByType([$rating]));
});
