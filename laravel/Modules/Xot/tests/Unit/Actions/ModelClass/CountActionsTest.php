<?php

declare(strict_types=1);
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Tenant\Actions\Config\GetTenantFilePathAction;
use Modules\Xot\Actions\ModelClass\CountAction;
use Modules\Xot\Actions\ModelClass\UpdateCountAction;
use Modules\Xot\Tests\Fixtures\Models\TestConcreteXotBaseModel;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Il conteggio per i badge dei pannelli e' un dato di runtime in cache: CountAction conta una volta e poi legge la
 * cache, UpdateCountAction la sovrascrive, e nessuno scrive piu' information_schema_tables.json (file del tenant).
 *
 * @see Modules/Xot/docs/navigation-badge-counts.md
 */
beforeEach(function (): void {
    Cache::flush();
    Schema::dropIfExists('test_xot_table');
    Schema::create('test_xot_table', function (Blueprint $table): void {
        $table->id();
    });
});

afterEach(function (): void {
    Schema::dropIfExists('test_xot_table');
});

test('count action counts once and then serves the cached value', function (): void {
    $modelClass = TestConcreteXotBaseModel::class;

    Assert::assertSame(0, app(CountAction::class)->execute($modelClass));

    DB::table('test_xot_table')->insert([['id' => 1], ['id' => 2]]);
    // entro la scadenza il badge resta quello in cache: nessuna COUNT(*) a ogni render del menu
    Assert::assertSame(0, app(CountAction::class)->execute($modelClass));

    Cache::flush();
    Assert::assertSame(2, app(CountAction::class)->execute($modelClass));
});

test('update count action overwrites the cached value', function (): void {
    $modelClass = TestConcreteXotBaseModel::class;

    app(UpdateCountAction::class)->execute($modelClass, 10);

    Assert::assertSame(10, app(CountAction::class)->execute($modelClass));
});

test('counting never writes the tenant json file', function (): void {
    $json = app(GetTenantFilePathAction::class)->execute('database/content/information_schema_tables.json');
    $before = is_file($json) ? md5_file($json) : null;

    app(CountAction::class)->execute(TestConcreteXotBaseModel::class);
    app(UpdateCountAction::class)->execute(TestConcreteXotBaseModel::class, 3);

    Assert::assertSame($before, is_file($json) ? md5_file($json) : null);
});

test('a zero ttl recounts every time', function (): void {
    config(['xra.navigation_count_ttl' => 0]);
    $modelClass = TestConcreteXotBaseModel::class;

    Assert::assertSame(0, app(CountAction::class)->execute($modelClass));
    DB::table('test_xot_table')->insert([['id' => 1]]);

    Assert::assertSame(1, app(CountAction::class)->execute($modelClass));
});
