<?php

declare(strict_types=1);

use Modules\Meetup\Actions\Event\SeedEventsFromJsonAction;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\json_decode;

uses(TestCase::class);

/*
 * Seeding degli eventi di esempio del modulo (database/json/events.json) e loro JSON-LD schema.org.
 * Gira dentro DatabaseTransactions del TestCase del modulo: niente truncate (su MySQL fa commit implicito) e nessun evento
 * lasciato nel database di test. I valori attesi si leggono dal file, non da date fisse: cambiare il JSON non rompe il test.
 */
test('events are seeded correctly from the module json and expose schema.org data', function (): void {
    /** @var list<array<string, mixed>> $entries */
    $entries = json_decode(file_get_contents(base_path('Modules/Meetup/database/json/events.json')), true);
    $first = $entries[0];
    expect($first['title'] ?? null)->toBeString();

    // Il seeder e' idempotente (updateOrCreate per titolo): eventi con gli stessi titoli rimasti da run precedenti
    // falserebbero il conteggio. Si tolgono dentro la transazione del test, che li rimette a fine test.
    Event::query()->whereIn('title', array_column($entries, 'title'))->forceDelete();

    $before = Event::query()->count();
    app(SeedEventsFromJsonAction::class)->execute();

    expect(Event::query()->count() - $before)->toBe(count($entries));

    $event = Event::query()->where('title', $first['title'])->latest('id')->firstOrFail();
    expect($event->location)->toBe($first['location'] ?? null)
        ->and($event->start_date)->not->toBeNull();

    $schema = $event->toSchemaOrg();
    expect($schema['@context'])->toBe('https://schema.org')
        ->and($schema['@type'])->toBe('Event')
        ->and($schema['name'])->toBe($first['title'])
        ->and((string) $schema['startDate'])->toContain($event->start_date?->format('Y-m-d\TH:i'));
});
