<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Gate;
use Modules\Meetup\Actions\Dashboard\GetOrganizerDashboardStatsAction;
use Modules\Meetup\Filament\Resources\EventResource;
use Modules\Meetup\Filament\Resources\EventResource\Pages\CreateEvent;
use Modules\Meetup\Filament\Resources\EventResource\Pages\EditEvent;
use Modules\Meetup\Filament\Resources\EventResource\Pages\ListEvents;
use Modules\Meetup\Filament\Resources\EventResource\RelationManagers\RegistrationsRelationManager;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;

use function Pest\Livewire\livewire;

uses(TestCase::class);

/*
 * Story 7-12 (#618): un organizzatore vede e modifica solo gli eventi che organizza (lista, tab, URL di modifica,
 * azioni multiple, iscritti, dashboard); il super-admin vede tutto e sceglie l'organizzatore.
 * Doc: Modules/Meetup/docs/back-office-authorization.md
 */
function authzUser(string $role): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::query()->firstOrCreate(['name' => $role, 'guard_name' => 'web']));

    return $user;
}

function authzEvent(User $organizer, array $attributes = []): Event
{
    return Event::query()->create([
        'title' => 'Evento di '.$organizer->getKey().' '.uniqid(),
        'location' => 'Milano',
        'start_date' => now()->addWeek(),
        'end_date' => now()->addWeek()->addHours(2),
        'status' => 'published',
        'max_attendees' => 10,
        'organizer_id' => (string) $organizer->getKey(),
        ...$attributes,
    ]);
}

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('meetup::admin'));
    $this->marta = authzUser('meetup::admin');
    $this->luca = authzUser('meetup::admin');
    $this->mine = authzEvent($this->marta);
    $this->theirs = authzEvent($this->luca);
    $this->orphan = Event::query()->create([
        'title' => 'Evento importato senza organizzatore '.uniqid(), 'location' => 'Roma',
        'start_date' => now()->addWeek(), 'end_date' => now()->addWeek()->addHour(), 'status' => 'published', 'max_attendees' => 5,
    ]);
});

test('an organizer lists only the events they organize', function (): void {
    $this->actingAs($this->marta);

    livewire(ListEvents::class)
        ->set('activeTab', 'all')
        ->assertCanSeeTableRecords([$this->mine])
        ->assertCanNotSeeTableRecords([$this->theirs, $this->orphan]);
});

test('tab and menu badges count only the organizer events', function (): void {
    $this->actingAs($this->marta);
    authzEvent($this->luca, ['status' => 'draft']);

    $tabs = livewire(ListEvents::class)->instance()->getTabs();

    expect((string) $tabs['upcoming']->getBadge())->toBe('1')
        ->and($tabs['drafts']->getBadge())->toBeNull()
        ->and(EventResource::getNavigationBadge())->toBe('1');
});

test('the edit page of another organizer event is not found, the own one opens', function (): void {
    $this->actingAs($this->marta);

    $this->get(EventResource::getUrl('edit', ['record' => $this->theirs]))->assertNotFound();
    $this->get(EventResource::getUrl('edit', ['record' => $this->mine]))->assertOk();
});

test('the policy denies view, update, delete and duplicate on events organized by others', function (string $ability): void {
    $this->actingAs($this->marta);

    expect(Gate::allows($ability, $this->mine))->toBeTrue()
        ->and(Gate::allows($ability, $this->theirs))->toBeFalse()
        ->and(Gate::allows($ability, $this->orphan))->toBeFalse();
})->with(['view', 'update', 'delete', 'replicate']);

test('bulk delete cannot reach events organized by others', function (): void {
    $this->actingAs($this->marta);

    livewire(ListEvents::class)
        ->set('activeTab', 'all')
        ->callTableBulkAction('delete', [$this->mine->getKey(), $this->theirs->getKey()]);

    expect(Event::query()->whereKey($this->mine->getKey())->exists())->toBeFalse()
        ->and(Event::query()->whereKey($this->theirs->getKey())->exists())->toBeTrue();
});

test('the attendee list of another organizer event is not shown', function (): void {
    $this->actingAs($this->marta);

    expect(RegistrationsRelationManager::canViewForRecord($this->theirs, EditEvent::class))->toBeFalse()
        ->and(RegistrationsRelationManager::canViewForRecord($this->mine, EditEvent::class))->toBeTrue();
});

test('the dashboard numbers count only the organizer events', function (): void {
    authzEvent($this->luca, ['status' => 'draft']);
    authzEvent($this->marta, ['status' => 'draft']);

    $stats = app(GetOrganizerDashboardStatsAction::class)->execute(user: $this->marta);

    expect($stats['drafts'])->toBe(1)
        ->and($stats['upcoming_published'])->toBe(1)
        ->and($stats['next_event']?->getKey())->toBe($this->mine->getKey());
});

test('a user without an organizer role cannot list or create events', function (): void {
    $giulia = User::factory()->create();

    expect(Gate::forUser($giulia)->allows('viewAny', Event::class))->toBeFalse()
        ->and(Gate::forUser($giulia)->allows('create', Event::class))->toBeFalse();
});

test('the super-admin sees every event and opens any edit page', function (): void {
    $this->actingAs(authzUser('super-admin'));

    livewire(ListEvents::class)
        ->set('activeTab', 'all')
        ->assertCanSeeTableRecords([$this->mine, $this->theirs, $this->orphan]);

    $this->get(EventResource::getUrl('edit', ['record' => $this->theirs]))->assertOk();
    expect(Gate::allows('delete', $this->theirs))->toBeTrue();
});

test('only the super-admin chooses the organizer, and the event goes to that organizer', function (): void {
    $this->actingAs($this->marta);
    livewire(CreateEvent::class)->assertFormFieldIsHidden('organizer_id');

    $this->actingAs(authzUser('super-admin'));
    livewire(CreateEvent::class)
        ->assertFormFieldIsVisible('organizer_id')
        ->fillForm([
            'title' => 'Assegnato a Luca '.uniqid(),
            'start_date' => now()->addWeeks(2)->setTime(19, 0),
            'end_date' => now()->addWeeks(2)->setTime(22, 0),
            'location' => 'Torino',
            'status' => 'draft',
            'max_attendees' => 30,
            'organizer_id' => (string) $this->luca->getKey(),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $event = Event::query()->where('location', 'Torino')->latest('id')->firstOrFail();
    expect($event->organizer_id)->toBe((string) $this->luca->getKey());
});
