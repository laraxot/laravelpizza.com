<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Actions\ActionGroup;
use Filament\Facades\Filament;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\RecordActionsPosition;
use Modules\Meetup\Actions\Dashboard\GetOrganizerDashboardStatsAction;
use Modules\Meetup\Actions\Event\NotifyOrganizerOfRegistrationAction;
use Modules\Meetup\Actions\Event\RegisterAttendeeToEventAction;
use Modules\Meetup\Enums\EventAttendanceMode;
use Modules\Meetup\Filament\Resources\EventResource\Pages\CreateEvent;
use Modules\Meetup\Filament\Resources\EventResource\Pages\EditEvent;
use Modules\Meetup\Filament\Resources\EventResource\Pages\ListEvents;
use Modules\Meetup\Filament\Resources\EventResource\Tables\EventsTable;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;

use function Pest\Livewire\livewire;

uses(TestCase::class);

/*
 * Back office eventi (story 7-11): tab della lista, filtri a tendina, azioni raggruppate, modulo con campi condizionali,
 * "Duplica", notifiche all'organizzatore, numeri della dashboard. Doc: Modules/Meetup/docs/back-office-panels.md
 */
function backOfficeOrganizer(): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::query()->firstOrCreate(['name' => 'meetup::admin', 'guard_name' => 'web']));

    return $user;
}

/**
 * @param  array<string, mixed>  $attributes
 */
function backOfficeEvent(array $attributes = []): Event
{
    return Event::query()->create([
        'title' => 'Evento '.uniqid(),
        'location' => 'Milano',
        'start_date' => now()->addWeek(),
        'end_date' => now()->addWeek()->addHours(2),
        'status' => 'published',
        // Dell'utente autenticato: un organizzatore vede solo i suoi eventi (back-office-authorization.md).
        'organizer_id' => auth()->id() === null ? null : (string) auth()->id(),
        'max_attendees' => 10,
        ...$attributes,
    ]);
}

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('meetup::admin'));
});

test('the event list opens on the upcoming tab and the tabs split the events', function (): void {
    $this->actingAs(backOfficeOrganizer());
    $upcoming = backOfficeEvent();
    $draft = backOfficeEvent(['status' => 'draft']);
    $past = backOfficeEvent(['start_date' => now()->subWeek(), 'end_date' => now()->subWeek()->addHours(2)]);

    livewire(ListEvents::class)
        ->assertSet('activeTab', 'upcoming')
        ->assertCanSeeTableRecords([$upcoming])
        ->assertCanNotSeeTableRecords([$draft, $past])
        ->set('activeTab', 'drafts')
        ->assertCanSeeTableRecords([$draft])
        ->assertCanNotSeeTableRecords([$upcoming, $past])
        ->set('activeTab', 'past')
        ->assertCanSeeTableRecords([$past])
        ->assertCanNotSeeTableRecords([$upcoming, $draft]);
});

test('the list has tab badges, search, filters in a dropdown and actions after the columns', function (): void {
    $this->actingAs(backOfficeOrganizer());
    backOfficeEvent(['status' => 'draft']);

    $page = livewire(ListEvents::class);
    $tabs = $page->instance()->getTabs();

    expect(array_keys($tabs))->toBe(['upcoming', 'drafts', 'past', 'all'])
        ->and($tabs['drafts']->getBadge())->toBeGreaterThan(0);

    $table = $page->instance()->getTable();
    expect($table->getFiltersLayout())->toBe(FiltersLayout::Dropdown)
        ->and($table->getRecordActionsPosition())->toBe(RecordActionsPosition::AfterColumns)
        ->and($table->isSearchable())->toBeTrue()
        ->and(array_keys($table->getFilters()))->not->toContain('timing');
});

test('only the edit action stays on the row, the rest is grouped', function (): void {
    $actions = app(EventsTable::class)->getTableActions();

    expect(array_keys($actions))->toBe(['edit', 'more'])
        ->and($actions['more'])->toBeInstanceOf(ActionGroup::class);
});

test('an empty list shows a create action', function (): void {
    $this->actingAs(backOfficeOrganizer());
    Event::query()->delete();

    livewire(ListEvents::class)
        ->set('activeTab', 'all')
        ->assertSee((string) __('meetup::event.empty_state.heading'));
});

test('an online event needs the link and not the city', function (): void {
    $this->actingAs(backOfficeOrganizer());

    livewire(CreateEvent::class)
        ->fillForm([
            'title' => 'Online '.uniqid(),
            'start_date' => now()->addWeek()->setTime(19, 0),
            'end_date' => now()->addWeek()->setTime(21, 0),
            'event_attendance_mode' => EventAttendanceMode::ONLINE->value,
            'status' => 'draft',
            'max_attendees' => 50,
        ])
        ->assertFormFieldIsHidden('location_id')
        ->call('create')
        ->assertHasFormErrors(['url' => 'required'])
        ->assertHasNoFormErrors(['location']);
});

test('an in person event needs the city when no venue is picked, and hides the online link', function (): void {
    $this->actingAs(backOfficeOrganizer());

    livewire(CreateEvent::class)
        ->fillForm([
            'title' => 'In presenza '.uniqid(),
            'start_date' => now()->addWeek()->setTime(19, 0),
            'end_date' => now()->addWeek()->setTime(21, 0),
            'event_attendance_mode' => EventAttendanceMode::OFFLINE->value,
            'status' => 'draft',
            'max_attendees' => 50,
        ])
        ->assertFormFieldIsHidden('url')
        ->call('create')
        ->assertHasFormErrors(['location' => 'required']);
});

test('the edit page has the view on site and duplicate actions, and duplicate makes a draft copy', function (): void {
    $this->actingAs(backOfficeOrganizer());
    $event = backOfficeEvent(['attendees_count' => 4]);

    livewire(EditEvent::class, ['record' => $event->getRouteKey()])
        ->assertActionVisible('view_public')
        ->assertActionVisible('replicate')
        ->callAction('replicate');

    $copy = Event::query()->where('title', 'like', '%'.$event->title)->whereKeyNot($event->getKey())->latest('id')->firstOrFail();

    expect($copy->status)->toBe('draft')
        ->and($copy->attendees_count)->toBe(0)
        ->and($copy->slug)->not->toBe($event->slug);
});

test('the organizer is notified at the first sign-up, when the event is almost full and when it is full', function (): void {
    $notify = app(NotifyOrganizerOfRegistrationAction::class);

    expect($notify->threshold(1, 10))->toBe('first')
        ->and($notify->threshold(2, 10))->toBeNull()
        ->and($notify->threshold(8, 10))->toBe('almost_full')
        ->and($notify->threshold(10, 10))->toBe('full')
        ->and($notify->threshold(1, 1))->toBe('full');

    $organizer = backOfficeOrganizer();
    $event = backOfficeEvent(['organizer_id' => (string) $organizer->getKey(), 'max_attendees' => 10]);

    app(RegisterAttendeeToEventAction::class)->execute($event, (string) User::factory()->create()->getKey());

    expect($organizer->fresh()?->notifications()->count())->toBe(1);
});

test('the dashboard numbers count sign-ups, free seats, the next event and drafts', function (): void {
    backOfficeEvent(['max_attendees' => 30, 'attendees_count' => 10, 'start_date' => now()->addDays(2), 'end_date' => now()->addDays(2)->addHour()]);
    backOfficeEvent(['status' => 'draft']);

    $stats = app(GetOrganizerDashboardStatsAction::class)->execute();

    expect($stats['registrations_daily'])->toHaveCount(30)
        ->and($stats['free_seats'])->toBeGreaterThanOrEqual(20)
        ->and($stats['next_event'])->toBeInstanceOf(Event::class)
        ->and($stats['drafts'])->toBeGreaterThanOrEqual(1);
});
