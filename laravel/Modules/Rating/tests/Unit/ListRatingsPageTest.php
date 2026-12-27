<?php

declare(strict_types=1);

use Modules\Rating\Filament\Resources\RatingResource;
use Modules\Rating\Filament\Resources\RatingResource\Pages\BaseListRatings;
use Modules\Rating\Filament\Resources\RatingResource\Pages\ListRatings;
use Modules\Rating\Filament\Resources\RatingResource\Tables\RatingsTable;
use Modules\Rating\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * I metodi pubblici di pagina Filament sono deprecati a favore di `table()`; qui
 * invochiamo via reflection solo per fissare il contratto attuale di BaseListRatings.
 */
test('page no longer owns the column set', function (): void {
    // Le colonne sono state spostate nelle classi sotto Tables/: qui resta solo
    // l'ereditarieta' da XotBaseListRecords, che non ne dichiara nessuna.
    $page = new ListRatings;
    $method = new ReflectionMethod(BaseListRatings::class, 'getTableColumns');
    /** @var array<string, mixed> $columns */
    $columns = $method->invoke($page);

    Assert::assertSame([], array_keys($columns));
});

test('the column set lives in RatingsTable', function (): void {
    $columns = (new RatingsTable)->getTableColumns();

    Assert::assertSame([
        'id',
        'title',
        'slug',
        'rule',
        'is_disabled',
        'is_readonly',
        'order_column',
        'created_at',
        'updated_at',
    ], array_keys($columns));
});

test('the list page offers create; the table class has no default filters', function (): void {
    // filtri, azioni e colonne stanno in RatingsTable (la pagina elenco li delega); la pagina ha solo «Nuovo»
    $headerMethod = new ReflectionMethod(ListRatings::class, 'getHeaderActions');
    /** @var array<string, mixed> $headerActions */
    $headerActions = $headerMethod->invoke(new ListRatings);

    Assert::assertSame(RatingsTable::class, RatingResource::getTableClass());
    Assert::assertSame([], (new RatingsTable)->getTableFilters());
    Assert::assertArrayHasKey('create', $headerActions);
});

test('RatingsTable defines view edit delete actions and bulk delete', function (): void {
    $table = new RatingsTable;

    $actions = $table->getTableActions();
    $bulk = $table->getTableBulkActions();

    Assert::assertArrayHasKey('view', $actions);
    Assert::assertArrayHasKey('edit', $actions);
    Assert::assertArrayHasKey('delete', $actions);
    Assert::assertArrayHasKey('delete', $bulk);
});
