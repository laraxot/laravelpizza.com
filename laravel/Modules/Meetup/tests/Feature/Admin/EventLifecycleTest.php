<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Meetup\Actions\Event\ExportEventRegistrationsAction;
use Modules\Meetup\Filament\Resources\EventResource\Pages\CreateEvent;
use Modules\Meetup\Filament\Resources\EventResource\Pages\EditEvent;
use Modules\Meetup\Filament\Resources\EventResource\RelationManagers\RegistrationsRelationManager;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventUser;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Symfony\Component\Process\Process;

use function Pest\Livewire\livewire;

uses(TestCase::class);

/*
 * Ciclo di vita di un evento dal pannello organizzatore e iscrizioni (PRD FR-1, FR-4, FR-11), test mancanti segnalati
 * dall'audit test/CI: conferma di eliminazione col numero di iscritti, CSV degli iscritti, bozza → pubblicato,
 * due iscrizioni contemporanee sull'ultimo posto.
 */
function lifecycle_organizer(): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::query()->firstOrCreate(['name' => 'meetup::admin', 'guard_name' => 'web']));

    return $user;
}

/**
 * @param  array<string, mixed>  $overrides
 */
function lifecycle_event(array $overrides = []): Event
{
    return Event::query()->create(array_merge([
        'title' => 'Ciclo di vita '.uniqid(),
        'location' => 'Padova',
        'start_date' => now()->addDays(7)->setTime(19, 0),
        'end_date' => now()->addDays(7)->setTime(22, 0),
        'status' => 'published',
        // Dell'utente autenticato: un organizzatore vede solo i suoi eventi (back-office-authorization.md).
        'organizer_id' => auth()->id() === null ? null : (string) auth()->id(),
        'max_attendees' => 20,
    ], $overrides));
}

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('meetup::admin'));
});

test('an event cannot be saved without a valid capacity', function (mixed $capacity): void {
    $this->actingAs(lifecycle_organizer());
    $title = 'Senza capienza '.uniqid();

    livewire(CreateEvent::class)
        ->fillForm([
            'title' => $title,
            'start_date' => now()->addWeek()->setTime(19, 0),
            'end_date' => now()->addWeek()->setTime(22, 0),
            'location' => 'Roma',
            'status' => 'published',
            'max_attendees' => $capacity,
        ])
        ->call('create')
        ->assertHasFormErrors(['max_attendees']);

    expect(Event::query()->where('title', $title)->exists())->toBeFalse();
})->with(['vuota' => [null], 'zero' => [0]]);

test('deleting an event with registrations states how many will be lost, then removes them', function (): void {
    $this->actingAs(lifecycle_organizer());
    $event = lifecycle_event(['attendees_count' => 3]);
    foreach (range(1, 3) as $ignored) {
        EventUser::query()->create(['event_id' => $event->getKey(), 'user_id' => (string) Str::uuid(), 'status' => 'attending']);
    }

    // Regressione: il conteggio passava da attendees() (join su un altro database) e restituiva 0.
    livewire(EditEvent::class, ['record' => $event->slug])
        ->mountAction('delete')
        ->assertMountedActionModalSee((string) __('meetup::event.delete_confirmation.with_attendees', ['count' => 3]))
        ->callMountedAction();

    expect(Event::query()->whereKey($event->getKey())->exists())->toBeFalse()
        ->and(EventUser::query()->where('event_id', $event->getKey())->count())->toBe(0);
});

test('an event without registrations asks a plain confirmation', function (): void {
    $this->actingAs(lifecycle_organizer());
    $event = lifecycle_event();

    livewire(EditEvent::class, ['record' => $event->slug])
        ->mountAction('delete')
        ->assertMountedActionModalSee((string) __('meetup::event.delete_confirmation.without_attendees'));
});

test('the organizer downloads the attendee CSV with name, email and registration date', function (): void {
    $this->actingAs(lifecycle_organizer());
    $event = lifecycle_event();
    $attendee = User::factory()->create(['name' => '=Formula Pericolosa', 'email' => 'csv-'.uniqid().'@example.com']);
    $registration = EventUser::query()->create(['event_id' => $event->getKey(), 'user_id' => (string) $attendee->getKey(), 'status' => 'attending']);

    livewire(RegistrationsRelationManager::class, ['ownerRecord' => $event, 'pageClass' => EditEvent::class])
        ->callTableAction('export_csv')
        ->assertFileDownloaded('iscritti-'.$event->slug.'.csv');

    $response = app(ExportEventRegistrationsAction::class)->execute($event);
    ob_start();
    $response->sendContent();
    $csv = (string) ob_get_clean();
    $lines = array_values(array_filter(explode("\n", str_replace("\xEF\xBB\xBF", '', $csv))));

    expect($response->headers->get('Content-Type'))->toContain('text/csv')
        ->and($lines)->toHaveCount(2)
        ->and(str_getcsv($lines[0], ';', '"', ''))->toBe(app(ExportEventRegistrationsAction::class)->header())
        ->and(str_getcsv($lines[1], ';', '"', ''))->toBe([
            "'=Formula Pericolosa",
            $attendee->email,
            'attending',
            (string) $registration->created_at?->format('Y-m-d H:i'),
        ]);
});

test('a draft edited to published from the panel appears in the public list', function (): void {
    $this->actingAs(lifecycle_organizer());
    $title = 'Bozza da pubblicare '.uniqid();
    $event = lifecycle_event(['title' => $title, 'status' => 'draft']);

    $this->get('/it/events')->assertOk()->assertDontSee($title);

    // La chiave di rotta di Event è lo slug (URL pubblici /events/{slug}), anche nel pannello.
    livewire(EditEvent::class, ['record' => $event->slug])
        ->fillForm(['status' => 'published'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($event->fresh()?->status)->toBe('published');
    $this->get('/it/events')->assertOk()->assertSee($title);
});

test('two simultaneous registrations for the last seat: exactly one succeeds', function (): void {
    // Serve un commit vero: i processi figli non vedono le righe della transazione del test. Connessione a parte,
    // non in $connectionsToTransact, e pulizia nel finally.
    config(['database.connections.meetup_race' => config('database.connections.'.(new Event)->getConnectionName())]);
    $event = new Event;
    $event->setConnection('meetup_race');
    $event->forceFill([
        'title' => 'Ultimo posto '.uniqid(), 'location' => 'Verona', 'status' => 'published',
        'start_date' => now()->addDays(2), 'end_date' => now()->addDays(2)->addHours(2),
        'max_attendees' => 1, 'attendees_count' => 0,
    ])->save();
    $eventId = $event->getKey();

    try {
        $at = microtime(true) + 2.0;
        $processes = [];
        foreach ([(string) Str::uuid(), (string) Str::uuid()] as $userId) {
            $code = sprintf(
                'if (microtime(true) < %F) { time_sleep_until(%F); } try { app(%s::class)->execute(%s::query()->findOrFail(%s), %s); echo "RESULT:OK"; } catch (\DomainException $e) { echo "RESULT:".$e->getMessage(); }',
                $at, $at,
                '\\Modules\\Meetup\\Actions\\Event\\RegisterAttendeeToEventAction',
                '\\Modules\\Meetup\\Models\\Event',
                var_export($eventId, true),
                var_export($userId, true),
            );
            $process = new Process([PHP_BINARY, base_path('artisan'), 'tinker', '--env=testing', '--execute='.$code], base_path(), null, null, 60);
            $process->start();
            $processes[] = $process;
        }

        $results = [];
        foreach ($processes as $process) {
            $process->wait();
            preg_match('/RESULT:(.+)/', $process->getOutput(), $match);
            $results[] = trim($match[1] ?? 'NO RESULT: '.$process->getErrorOutput());
        }
        sort($results);

        expect($results)->toBe(['Event is full', 'OK'])
            ->and(DB::connection('meetup_race')->table('event_user')->where('event_id', $eventId)->count())->toBe(1)
            ->and((int) DB::connection('meetup_race')->table('events')->where('id', $eventId)->value('attendees_count'))->toBe(1);
    } finally {
        DB::connection('meetup_race')->table('event_user')->where('event_id', $eventId)->delete();
        DB::connection('meetup_race')->table('events')->where('id', $eventId)->delete();
        DB::purge('meetup_race');
    }
})->group('concurrency');
