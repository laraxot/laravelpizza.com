<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Actions\ActionGroup;
use Filament\Facades\Filament;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\RecordActionsPosition;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Modules\Meetup\Filament\Resources\PerformerResource\Pages\CreatePerformer;
use Modules\Meetup\Filament\Resources\PerformerResource\Pages\EditPerformer;
use Modules\Meetup\Filament\Resources\PerformerResource\Pages\ListPerformers;
use Modules\Meetup\Filament\Resources\PerformerResource\Tables\PerformersTable;
use Modules\Meetup\Filament\Resources\SponsorResource\Pages\CreateSponsor;
use Modules\Meetup\Filament\Resources\SponsorResource\Pages\ListSponsors;
use Modules\Meetup\Filament\Resources\VenueResource\Pages\CreateVenue;
use Modules\Meetup\Filament\Resources\VenueResource\Pages\EditVenue;
use Modules\Meetup\Filament\Resources\VenueResource\Pages\ListVenues;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\Performer;
use Modules\Meetup\Models\Sponsor;
use Modules\Meetup\Models\Venue;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;

use function Pest\Livewire\livewire;

uses(TestCase::class);

/*
 * Story 7-12 (#618): moduli e liste di relatori, sponsor e sedi al livello del modulo evento (sezioni, upload con
 * limiti, validazione, testi d'aiuto, filtri, stato vuoto, azioni raggruppate) e regola del catalogo condiviso.
 * Doc: Modules/Meetup/docs/back-office-catalog.md, Modules/Meetup/docs/back-office-authorization.md
 */
function catalogOrganizer(): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::query()->firstOrCreate(['name' => 'meetup::admin', 'guard_name' => 'web']));

    return $user;
}

function catalogEventOf(?User $organizer): Event
{
    return Event::query()->create([
        'title' => 'Evento catalogo '.uniqid(), 'location' => 'Milano',
        'start_date' => now()->addWeek(), 'end_date' => now()->addWeek()->addHour(),
        'status' => 'published', 'max_attendees' => 10,
        'organizer_id' => $organizer === null ? null : (string) $organizer->getKey(),
    ]);
}

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('meetup::admin'));
    Storage::fake('public');
    $this->actingAs($this->organizer = catalogOrganizer());
});

test('a speaker is saved with photo, role and links, and the labels are translated', function (): void {
    $name = 'Chiara Test '.uniqid();

    livewire(CreatePerformer::class)
        ->assertSee((string) __('meetup::performer_form.sections.profile.heading'))
        ->assertSee((string) __('meetup::event_catalog_form_fields.fields.website.label'))
        ->assertSee((string) __('meetup::performer_form.fields.photo.helper_text'))
        ->fillForm([
            'name' => $name,
            'type' => 'host',
            'company' => 'Studio Test',
            'website' => 'https://example.com',
            'github' => 'chiara-test',
            'twitter' => 'chiara_test',
            'photo' => UploadedFile::fake()->image('chiara.jpg', 400, 400),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $performer = Performer::query()->where('name', $name)->firstOrFail();
    expect($performer->type)->toBe('host')
        ->and($performer->photo)->toStartWith('performers/')
        ->and($performer->photoUrl())->toContain('/storage/performers/');
    Storage::disk('public')->assertExists((string) $performer->photo);
});

test('the speaker form rejects bad handles, a bad link and an SVG photo', function (): void {
    livewire(CreatePerformer::class)
        ->fillForm([
            'name' => '',
            'type' => 'speaker',
            'website' => 'non-un-link',
            'github' => 'https://github.com/x',
            'twitter' => '@nome',
            'photo' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'),
        ])
        ->call('create')
        ->assertHasFormErrors(['name' => 'required', 'website', 'github', 'twitter', 'photo']);
});

test('a sponsor logo over 2 MB is refused, a valid one is saved with level and order', function (): void {
    livewire(CreateSponsor::class)
        ->fillForm(['name' => 'Troppo grande', 'level' => 'gold', 'logo' => UploadedFile::fake()->image('big.png')->size(3000)])
        ->call('create')
        ->assertHasFormErrors(['logo']);

    $name = 'Forno Test '.uniqid();
    livewire(CreateSponsor::class)
        ->fillForm(['name' => $name, 'level' => 'gold', 'order' => 2, 'contact_email' => 'ref@example.com', 'logo' => UploadedFile::fake()->image('logo.png', 600, 200)])
        ->call('create')
        ->assertHasNoFormErrors();

    $sponsor = Sponsor::query()->where('name', $name)->firstOrFail();
    expect($sponsor->level)->toBe('gold')
        ->and($sponsor->order)->toBe(2)
        ->and($sponsor->toSchemaOrg()['logo'])->toContain('/storage/sponsors/')
        ->and($sponsor->toSchemaOrg()['contactPoint']['email'] ?? null)->toBe('ref@example.com');
});

test('a venue needs a city, and latitude and longitude come together and in range', function (): void {
    livewire(CreateVenue::class)
        ->fillForm(['name' => 'Sala senza città', 'city' => '', 'latitude' => 45.46])
        ->call('create')
        ->assertHasFormErrors(['city' => 'required', 'longitude']);

    livewire(CreateVenue::class)
        ->fillForm(['name' => 'Fuori scala', 'city' => 'Milano', 'latitude' => 120, 'longitude' => 9.19])
        ->call('create')
        ->assertHasFormErrors(['latitude']);

    $name = 'Sala Test '.uniqid();
    livewire(CreateVenue::class)
        ->fillForm(['name' => $name, 'address' => 'Via Roma 1', 'city' => 'Milano', 'capacity' => 80, 'latitude' => 45.4642, 'longitude' => 9.19])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Venue::query()->where('name', $name)->value('capacity'))->toBe(80);
});

test('the edit form shows how many events use the item', function (): void {
    $venue = Venue::query()->create(['name' => 'Sala usata '.uniqid(), 'city' => 'Milano']);
    catalogEventOf($this->organizer)->forceFill(['location_id' => $venue->getKey()])->save();

    livewire(EditVenue::class, ['record' => $venue->getKey()])
        ->assertOk()
        ->assertSee((string) __('meetup::event_catalog_form_fields.fields.events_count.label'));
});

test('the catalog lists have filters in a dropdown, actions after the columns and only edit on the row', function (string $page): void {
    $table = livewire($page)->instance()->getTable();

    expect($table->getFiltersLayout())->toBe(FiltersLayout::Dropdown)
        ->and($table->getRecordActionsPosition())->toBe(RecordActionsPosition::AfterColumns)
        ->and($table->isSearchable())->toBeTrue()
        ->and(array_keys($table->getFilters()))->toContain('in_use');
})->with([ListPerformers::class, ListSponsors::class, ListVenues::class]);

test('only the edit action stays on the catalog row, delete is grouped', function (): void {
    $actions = app(PerformersTable::class)->getTableActions();

    expect(array_keys($actions))->toBe(['edit', 'more'])
        ->and($actions['more'])->toBeInstanceOf(ActionGroup::class);
});

test('an empty catalog list shows its own empty state', function (): void {
    Performer::query()->delete();

    livewire(ListPerformers::class)
        ->assertSee((string) __('meetup::performer.empty_state.heading'));
});

test('the speaker list filters by role and by use in events', function (): void {
    $speaker = Performer::query()->create(['name' => 'Speaker '.uniqid(), 'type' => 'speaker']);
    $host = Performer::query()->create(['name' => 'Host '.uniqid(), 'type' => 'host']);
    catalogEventOf($this->organizer)->performers()->attach($host->getKey());

    livewire(ListPerformers::class)
        ->filterTable('type', 'speaker')
        ->assertCanSeeTableRecords([$speaker])
        ->assertCanNotSeeTableRecords([$host])
        ->resetTableFilters()
        ->filterTable('in_use', true)
        ->assertCanSeeTableRecords([$host])
        ->assertCanNotSeeTableRecords([$speaker]);
});

test('organizers share the catalog: they edit any item but delete only what other organizers do not use', function (): void {
    $other = catalogOrganizer();
    $shared = Sponsor::query()->create(['name' => 'Condiviso '.uniqid(), 'level' => 'gold']);
    catalogEventOf($other)->sponsors()->attach($shared->getKey());
    $mine = Sponsor::query()->create(['name' => 'Mio '.uniqid(), 'level' => 'silver']);
    catalogEventOf($this->organizer)->sponsors()->attach($mine->getKey());
    $unused = Sponsor::query()->create(['name' => 'Libero '.uniqid(), 'level' => 'community']);

    expect(Gate::allows('update', $shared))->toBeTrue()
        ->and(Gate::allows('delete', $shared))->toBeFalse()
        ->and(Gate::allows('delete', $mine))->toBeTrue()
        ->and(Gate::allows('delete', $unused))->toBeTrue();

    livewire(ListSponsors::class)
        ->callTableBulkAction('delete', [$shared->getKey(), $unused->getKey()]);

    expect(Sponsor::query()->whereKey($shared->getKey())->exists())->toBeTrue()
        ->and(Sponsor::query()->whereKey($unused->getKey())->exists())->toBeFalse();

    $this->actingAs(User::factory()->create()->assignRole(Role::query()->firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web'])));
    expect(Gate::allows('delete', $shared))->toBeTrue();
});

test('an item used by an event without organizer counts as used by others', function (): void {
    $venue = Venue::query()->create(['name' => 'Sala importata '.uniqid(), 'city' => 'Roma']);
    catalogEventOf(null)->forceFill(['location_id' => $venue->getKey()])->save();

    expect(Gate::allows('delete', $venue))->toBeFalse();
});

test('the edit page of a speaker saves changes', function (): void {
    $performer = Performer::query()->create(['name' => 'Da modificare '.uniqid(), 'type' => 'speaker']);

    livewire(EditPerformer::class, ['record' => $performer->getKey()])
        ->fillForm(['company' => 'Nuova azienda', 'type' => 'moderator'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($performer->fresh()?->company)->toBe('Nuova azienda')
        ->and($performer->fresh()?->type)->toBe('moderator');
});

test('the catalog translations have the same keys in the six languages of the site', function (string $file): void {
    $keys = static function (string $locale) use ($file): array {
        /** @var array<string, mixed> $lines */
        $lines = require base_path('Modules/Meetup/lang/'.$locale.'/'.$file.'.php');

        return array_keys(Arr::dot($lines));
    };
    $reference = $keys('it');

    foreach (['en', 'de', 'fr', 'es', 'ru'] as $locale) {
        expect($keys($locale))->toEqualCanonicalizing($reference);
    }
})->with([
    'performer', 'performer_form', 'performers',
    'sponsor', 'sponsor_form', 'sponsors',
    'venue', 'venue_form', 'venues',
    'event_catalog_form_fields',
]);

test('on the edit page delete sits in the menu and is not offered for an item other organizers use', function (): void {
    $shared = Venue::query()->create(['name' => 'Sala di altri '.uniqid(), 'city' => 'Roma']);
    catalogEventOf(catalogOrganizer())->forceFill(['location_id' => $shared->getKey()])->save();
    $own = Venue::query()->create(['name' => 'Sala mia '.uniqid(), 'city' => 'Roma']);

    livewire(EditVenue::class, ['record' => $shared->getKey()])->assertActionHidden('delete');
    livewire(EditVenue::class, ['record' => $own->getKey()])
        ->assertActionVisible('delete')
        ->callAction('delete');

    expect(Venue::query()->whereKey($own->getKey())->exists())->toBeFalse();
});
