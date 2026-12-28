<?php

declare(strict_types=1);

namespace Modules\Rating\Tests\Unit;

use Illuminate\Support\Collection;
use Modules\Rating\Datas\RatingData;
use Modules\Rating\Models\Rating;
use Modules\Rating\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * Catalogo rating di piu' `type` in un unico export.
 *
 * Caso sorgente: lista parent STI (dip/polizia/... insieme). I path restano
 * distinti per rating.id; le label sono i titoli Compila **senza** prefisso tipo
 * (il type e' colonna della riga host). Prefissare era un errore di modello.
 */
function ratingWithType(int $id, string $txt, ?string $type): Rating
{
    $rating = new Rating;
    $rating->forceFill([
        'id' => $id,
        'txt' => $txt,
        'parent_id' => null,
    ]);
    if ($type !== null) {
        $rating->extra_attributes->set('type', $type);
    }
    $rating->setRelation('children', Collection::make());

    return $rating;
}

describe('RatingData::criteriaToXlsFieldsByType', function (): void {
    test('un solo type: intestazioni pulite, nessun prefisso', function (): void {
        $fields = RatingData::criteriaToXlsFieldsByType(Collection::make([
            ratingWithType(39, 'Totale Punti', 'dip'),
            ratingWithType(40, 'Importo mensile calcolato', 'dip'),
        ]));

        Assert::assertSame(
            [
                'ratings_by_id.39.xls_export_value' => 'Totale Punti',
                'ratings_by_id.40.xls_export_value' => 'Importo mensile calcolato',
            ],
            $fields,
        );
    });

    test('piu\' type: titoli invariati e percorsi distinti come richiesto da ADR 0003', function (): void {
        $fields = RatingData::criteriaToXlsFieldsByType(Collection::make([
            ratingWithType(39, 'Totale Punti', 'dip'),
            ratingWithType(48, 'Totale Punti', 'polizia'),
        ]));

        Assert::assertSame(
            [
                'ratings_by_id.39.xls_export_value' => 'Totale Punti',
                'ratings_by_id.48.xls_export_value' => 'Totale Punti',
            ],
            $fields,
        );
    });

    test('type omonimi non collassano le colonne: i path restano distinti per id', function (): void {
        $fields = RatingData::criteriaToXlsFieldsByType(Collection::make([
            ratingWithType(39, 'Totale Punti', 'dip'),
            ratingWithType(48, 'Totale Punti', 'polizia'),
        ]));

        Assert::assertCount(2, $fields);
    });

    test('criterio senza type: gruppo con chiave vuota, colonna comunque esportata', function (): void {
        $fields = RatingData::criteriaToXlsFieldsByType(Collection::make([
            ratingWithType(7, 'Criterio legacy', null),
        ]));

        Assert::assertSame(
            [
                'ratings_by_id.7.xls_export_value' => 'Criterio legacy',
            ],
            $fields,
        );
    });

    test('catalogo vuoto: nessuna colonna, nessun errore', function (): void {
        Assert::assertSame([], RatingData::criteriaToXlsFieldsByType(Collection::make()));
    });
});
