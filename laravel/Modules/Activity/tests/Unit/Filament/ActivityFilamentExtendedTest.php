<?php

declare(strict_types=1);

namespace Modules\Activity\Tests\Unit\Filament;

use Filament\Tables\Columns\Column;
use Mockery;
use Modules\Activity\Filament\Resources\ActivityResource;
use Modules\Activity\Filament\Resources\ActivityResource\Schemas\ActivityInfolist;
use Modules\Activity\Filament\Resources\ActivityResource\Tables\ActivitiesTable;
use Modules\Activity\Filament\Resources\SnapshotResource;
use Modules\Activity\Filament\Resources\SnapshotResource\Schemas\SnapshotForm;
use Modules\Activity\Filament\Resources\SnapshotResource\Schemas\SnapshotInfolist;
use Modules\Activity\Filament\Resources\SnapshotResource\Tables\SnapshotsTable;
use Modules\Activity\Filament\Resources\StoredEventResource;
use Modules\Activity\Filament\Resources\StoredEventResource\Schemas\StoredEventForm;
use Modules\Activity\Filament\Resources\StoredEventResource\Schemas\StoredEventInfolist;
use Modules\Activity\Filament\Resources\StoredEventResource\Tables\StoredEventsTable;
use Modules\Activity\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

afterEach(function (): void {
    Mockery::close();
});

test('i registri di Activity sono in sola lettura: elenco e scheda, niente creazione né modifica', function (string $resource): void {
    /** @var class-string<ActivityResource|SnapshotResource|StoredEventResource> $resource */
    Assert::assertSame(['index', 'view'], array_keys($resource::getPages()));
    Assert::assertFalse($resource::canCreate());
})->with([ActivityResource::class, SnapshotResource::class, StoredEventResource::class]);

test('ActivitiesTable espone colonne complete', function (): void {
    $tabella = new ActivitiesTable;

    Assert::assertSame(
        [
            'id', 'description', 'event', 'subject', 'causer', 'log_name', 'created_at',
            'subject_type', 'subject_id', 'causer_type', 'causer_id', 'properties', 'batch_uuid',
        ],
        array_keys($tabella->getTableColumns()),
    );
    Assert::assertContainsOnlyInstancesOf(Column::class, $tabella->getTableColumns());
});

test('ActivityInfolist espone schema infolist', function (): void {
    $instance = app(ActivityInfolist::class);
    $schema = $instance->getInfolistSchema();

    Assert::assertSame(
        ['event_section', 'subject_section', 'properties'],
        array_keys($schema),
    );
});

test('SnapshotsTable espone colonne attese', function (): void {
    $tabella = new SnapshotsTable;

    Assert::assertSame(
        ['aggregate_uuid', 'aggregate_version', 'state', 'created_at', 'updated_at', 'id'],
        array_keys($tabella->getTableColumns()),
    );
});

test('SnapshotForm e SnapshotInfolist espongono schema', function (): void {
    Assert::assertSame(['aggregate_uuid', 'aggregate_version', 'state'], array_keys(app(SnapshotForm::class)->getFormSchema()));
    Assert::assertSame(
        ['aggregate_uuid', 'aggregate_version', 'created_at', 'state'],
        array_keys(app(SnapshotInfolist::class)->getInfolistSchema()),
    );
});

test('StoredEventsTable StoredEventForm StoredEventInfolist espongono schema', function (): void {
    $tabella = new StoredEventsTable;
    Assert::assertSame(
        [
            'id',
            'event_class',
            'aggregate_uuid',
            'aggregate_version',
            'event_version',
            'event_properties',
            'created_at',
        ],
        array_keys($tabella->getTableColumns()),
    );

    Assert::assertSame(
        ['event_class', 'event_properties', 'aggregate_uuid', 'aggregate_version', 'meta_data', 'created_at'],
        array_keys(app(StoredEventForm::class)->getFormSchema()),
    );

    Assert::assertSame(
        ['event_section', 'event_properties', 'meta_data'],
        array_keys(app(StoredEventInfolist::class)->getInfolistSchema()),
    );
});
