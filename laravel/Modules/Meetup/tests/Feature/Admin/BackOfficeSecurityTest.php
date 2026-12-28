<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Modules\Activity\Models\Activity;
use Modules\Cms\Filament\Resources\AttachmentResource\Pages\CreateAttachment;
use Modules\Job\Filament\Widgets\QueueListenWidget;
use Modules\Job\Filament\Widgets\ScheduleCrudWidget;
use Modules\Job\Filament\Widgets\ScheduleStatusWidget;
use Modules\Meetup\Actions\Event\DeleteEventAction;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;
use Modules\Notify\Models\Notification;
use Modules\User\Filament\Resources\UserResource\Pages\CreateUser;
use Modules\User\Filament\Resources\UserResource\Pages\EditUser;
use Modules\User\Filament\Resources\UserResource\Pages\ListUsers;
use Modules\User\Models\OauthToken;
use Modules\User\Models\Permission;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\Xot\Filament\Pages\MetatagPage;
use Symfony\Component\HttpKernel\Exception\HttpException;

use function Pest\Livewire\livewire;

uses(TestCase::class);

/*
 * Audit del back office (story 7-17): autorizzazioni dei pannelli, gestione degli utenti, tracce nel registro attività.
 * Docs: Modules/User/docs/user-administration-security.md, Modules/Xot/docs/panel-authorization.md
 */
function secRole(string $name): Role
{
    /** @var Role */
    return Role::query()->firstOrCreate(['name' => $name, 'guard_name' => 'web']);
}

function secUser(?string $role = null, array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    if ($role !== null) {
        $user->assignRole(secRole($role));
    }

    return $user;
}

beforeEach(function (): void {
    // Password::uncompromised() interroga haveibeenpwned: nei test risponde "mai vista".
    Http::fake(['api.pwnedpasswords.com/*' => Http::response('')]);
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
});

test('a user administrator cannot create a super-admin', function (): void {
    $this->actingAs(secUser('user::admin'));
    $email = uniqid('esc', true).'@example.test';

    livewire(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => $email, 'password' => 'Forno&Pomodoro-2026', 'roles' => [secRole('super-admin')->getKey()]])
        ->call('create')
        ->assertHasFormErrors(['roles.0']);

    expect(User::query()->where('email', $email)->exists())->toBeFalse();
});

test('a user administrator cannot promote themselves to super-admin', function (): void {
    $me = secUser('user::admin');
    $this->actingAs($me);

    livewire(EditUser::class, ['record' => $me->getKey()])
        ->fillForm(['roles' => [secRole('user::admin')->getKey(), secRole('super-admin')->getKey()]])
        ->call('save')
        ->assertHasFormErrors();

    expect(User::query()->findOrFail($me->getKey())->hasRole('super-admin'))->toBeFalse();
});

test('roles and permissions are managed only by the super-admin', function (string $model): void {
    $admin = secUser('user::admin');
    $super = secUser('super-admin');
    $record = $model === Role::class ? secRole('meetup::admin') : Permission::findOrCreate('test.permission', 'web');

    foreach (['viewAny', 'create'] as $ability) {
        expect(Gate::forUser($admin)->allows($ability, $model))->toBeFalse()
            ->and(Gate::forUser($super)->allows($ability, $model))->toBeTrue();
    }
    foreach (['update', 'delete'] as $ability) {
        expect(Gate::forUser($admin)->allows($ability, $record))->toBeFalse()
            ->and(Gate::forUser($super)->allows($ability, $record))->toBeTrue();
    }
})->with([Role::class, Permission::class]);

test('the super-admin still assigns the super-admin role, and the change is logged', function (): void {
    $super = secUser('super-admin');
    $target = secUser('meetup::admin');
    $this->actingAs($super);

    livewire(EditUser::class, ['record' => $target->getKey()])
        ->fillForm(['roles' => [secRole('super-admin')->getKey()]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(User::query()->findOrFail($target->getKey())->hasRole('super-admin'))->toBeTrue();
    $log = Activity::query()->where('log_name', 'user-administration')->where('event', 'roles_changed')->where('subject_id', $target->getKey())->sole();
    expect($log->causer_id)->toBe((string) $super->getKey())
        ->and($log->properties['added'] ?? null)->toBe(['super-admin'])
        ->and($log->properties['removed'] ?? null)->toBe(['meetup::admin']);
});

test('an administrator cannot set a weak password, on creation, edit or from the row action', function (): void {
    $this->actingAs(secUser('user::admin'));
    $target = secUser();
    $hash = $target->password;

    livewire(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => uniqid('weak', true).'@example.test', 'password' => 'a'])
        ->call('create')
        ->assertHasFormErrors(['password']);
    livewire(EditUser::class, ['record' => $target->getKey()])
        ->fillForm(['password' => 'a'])
        ->call('save')
        ->assertHasFormErrors(['password']);
    livewire(ListUsers::class)
        ->callTableAction('changePassword', $target, ['new_password' => 'a', 'new_password_confirmation' => 'a'])
        ->assertHasTableActionErrors(['new_password']);

    expect($target->refresh()->password)->toBe($hash);
});

test('saving a user without a new password keeps the current one', function (): void {
    $this->actingAs(secUser('user::admin'));
    $target = secUser();
    $hash = $target->password;

    livewire(EditUser::class, ['record' => $target->getKey()])->fillForm(['last_name' => 'Rossi'])->call('save')->assertHasNoFormErrors();

    expect($target->refresh()->password)->toBe($hash)->and($target->last_name)->toBe('Rossi');
});

test('a password changed by an administrator revokes tokens and is logged without the value', function (): void {
    $this->actingAs(secUser('user::admin'));
    $target = secUser();
    $token = OauthToken::query()->forceCreate(['id' => bin2hex(random_bytes(20)), 'user_id' => $target->getKey(), 'client_id' => '1', 'revoked' => false]);

    livewire(ListUsers::class)
        ->callTableAction('changePassword', $target, ['new_password' => 'Forno&Pomodoro-2026', 'new_password_confirmation' => 'Forno&Pomodoro-2026'])
        ->assertHasNoTableActionErrors();

    expect(Hash::check('Forno&Pomodoro-2026', (string) $target->refresh()->password))->toBeTrue()
        ->and((bool) $token->refresh()->revoked)->toBeTrue();
    $log = Activity::query()->where('event', 'password_changed')->where('subject_id', $target->getKey())->sole();
    expect(json_encode($log->properties))->not->toContain('Pomodoro');
});

test('an inactive account cannot sign in, and an open session ends', function (): void {
    $user = secUser('user::admin', ['password' => Hash::make('Password!2026')]);
    $credentials = ['email' => $user->email, 'password' => 'Password!2026'];
    expect(Auth::guard('web')->attempt($credentials))->toBeTrue();
    $this->get('/user/admin')->assertOk();

    $user->update(['is_active' => false]);
    Auth::forgetGuards();

    $this->get('/user/admin')->assertRedirect();
    expect(Auth::guard('web')->attempt($credentials))->toBeFalse();
});

test('deactivate keeps the user and reactivate gives access back', function (): void {
    $this->actingAs(secUser('user::admin'));
    $target = secUser();

    livewire(ListUsers::class)->callTableAction('deactivate', $target);
    expect($target->refresh()->is_active)->toBeFalse();

    livewire(ListUsers::class)->assertTableActionHidden('deactivate', $target)->callTableAction('reactivate', $target);
    expect($target->refresh()->is_active)->toBeTrue()
        ->and(Activity::query()->where('subject_id', $target->getKey())->pluck('event')->all())->toBe(['deactivated', 'reactivated']);
});

test('deleting users is logged from the row, in bulk and from the edit page', function (string $from): void {
    $this->actingAs(secUser('user::admin'));
    $target = secUser();
    $key = $target->getKey();

    match ($from) {
        'row' => livewire(ListUsers::class)->callTableAction('delete', $target),
        'bulk' => livewire(ListUsers::class)->callTableBulkAction('delete', [$target]),
        default => livewire(EditUser::class, ['record' => $key])->callAction('delete'),
    };

    expect(User::query()->whereKey($key)->exists())->toBeFalse()
        ->and(Activity::query()->where('subject_id', $key)->where('event', 'deleted')->where('log_name', 'user-administration')->count())->toBe(1);
})->with(['row', 'bulk', 'page']);

test('every resource of the enabled panels has a policy that declares the abilities Filament asks for', function (): void {
    $gaps = [];
    foreach (Filament::getPanels() as $panel) {
        foreach ($panel->getResources() as $resource) {
            $policy = Gate::getPolicyFor($resource::getModel());
            foreach (['viewAny', 'view', 'create', 'update', 'delete', 'deleteAny', 'forceDeleteAny', 'restoreAny', 'reorder'] as $ability) {
                if ($policy === null || ! method_exists($policy, $ability)) {
                    $gaps[] = $resource.'::'.$ability;
                }
            }
        }
    }

    expect($gaps)->toBe([]);
});

test('an operator without permissions gets no abilities and no server errors in the technical panels', function (string $module): void {
    $this->actingAs(secUser($module.'::operator'));
    $panel = Filament::getPanel($module.'::admin');
    Filament::setCurrentPanel($panel);

    $allowed = [];
    foreach ($panel->getResources() as $resource) {
        $record = new ($resource::getModel());
        foreach (['viewAny', 'create', 'deleteAny'] as $ability) {
            if ($resource::can($ability)) {
                $allowed[] = $resource.'::'.$ability;
            }
        }
        foreach (['view', 'update', 'delete'] as $ability) {
            // Ruoli e permessi: view() resta true, ma senza viewAny() la risorsa non si apre.
            if ($resource::can($ability, $record) && $module !== 'user') {
                $allowed[] = $resource.'::'.$ability;
            }
        }
    }

    expect($allowed)->toBe([]);
    $this->get('/'.$panel->getPath())->assertOk();
})->with(['cms', 'notify', 'job', 'activity', 'gdpr', 'lang', 'media', 'geo', 'user', 'xot']);

test('widgets that run commands on the server refuse anyone but the super-admin', function (string $widget, string $method, array $arguments): void {
    $this->actingAs(secUser('job::admin'));

    expect($widget::canView())->toBeFalse();
    livewire($widget)->assertForbidden();
    // Il metodo si protegge anche da solo, se un domani il widget cambiasse regola di visibilità.
    expect(fn (): mixed => app($widget)->{$method}(...$arguments))->toThrow(HttpException::class);
})->with([
    [ScheduleCrudWidget::class, 'executeTask', ['1']],
    [ScheduleStatusWidget::class, 'artisan', ['schedule:list']],
    [QueueListenWidget::class, 'begin', []],
]);

test('site metadata are edited only by the super-admin', function (): void {
    $this->actingAs(secUser('xot::operator'));
    expect(MetatagPage::canAccess())->toBeFalse();

    $this->actingAs(secUser('super-admin'));
    expect(MetatagPage::canAccess())->toBeTrue();
});

test('a CMS attachment cannot be an HTML page or an SVG', function (string $name, string $content): void {
    Storage::fake('public');
    Filament::setCurrentPanel(Filament::getPanel('cms::admin'));
    $this->actingAs(secUser('super-admin'));

    livewire(CreateAttachment::class)
        ->fillForm(['title' => ['it' => 'x'], 'slug' => 'x', 'attachment' => [UploadedFile::fake()->createWithContent($name, $content)]])
        ->call('create')
        ->assertHasFormErrors(['attachment']);
})->with([
    ['x.html', '<!DOCTYPE html><html><body><script>alert(1)</script></body></html>'],
    ['x.svg', '<?xml version="1.0"?><svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'],
]);

test('a notification whose recipient id looks like a huge number opens', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('notify::admin'));
    $this->actingAs(secUser('super-admin'));
    $notification = Notification::factory()->create(['notifiable_id' => '96e9468e-dcdb-380c-9dd5-66b7c2679cc5']);

    $this->get('/notify/admin/notifications/'.$notification->getKey().'/edit')->assertOk();
});

test('deleting an event leaves a trace with who, what and how many registrations', function (): void {
    $organizer = secUser('meetup::admin');
    $this->actingAs($organizer);
    $event = Event::query()->create([
        'title' => 'Da eliminare', 'location' => 'Milano', 'start_date' => now()->addWeek(), 'end_date' => now()->addWeek()->addHour(),
        'status' => 'draft', 'max_attendees' => 5, 'organizer_id' => (string) $organizer->getKey(),
    ]);

    app(DeleteEventAction::class)->execute($event);

    $log = Activity::query()->where('log_name', 'event')->where('event', 'deleted')->where('subject_id', (string) $event->getKey())->latest('id')->firstOrFail();
    expect($log->causer_id)->toBe((string) $organizer->getKey())
        ->and($log->properties['title'] ?? null)->toBe('Da eliminare')
        ->and($log->properties['registrations'] ?? null)->toBe(0);
});
