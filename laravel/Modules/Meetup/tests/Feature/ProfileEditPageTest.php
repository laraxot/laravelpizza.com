<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Modules\Meetup\Actions\Event\RegisterAttendeeToEventAction;
use Modules\Meetup\Actions\Event\SendEventRemindersAction;
use Modules\Meetup\Http\Livewire\ProfileEditForm;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventUser;
use Modules\Meetup\Models\Profile;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\User;

uses(TestCase::class);

/*
 * Pagina "Modifica il profilo": CMS pages/profile/edit.json -> slug "profile.edit" -> /{lingua}/profile/edit.
 * Sotto-pagine nelle cartelle del contenitore: Modules/Cms/docs/cms-subpages-folders.md
 */

function profile_owner(): User
{
    return User::factory()->create([
        'first_name' => 'Giulia',
        'last_name' => 'Prova',
        'name' => 'Giulia Prova',
        'email' => 'profile-edit-'.uniqid().'@example.com',
        'password' => Hash::make('Password!2026'),
    ]);
}

test('the edit page is a CMS sub-page in pages/profile/edit.json and requires login', function (): void {
    $this->get('/it/profile/edit')->assertRedirect('/it/auth/login');

    $user = profile_owner();
    $this->actingAs($user)
        ->get('/it/profile/edit')
        ->assertOk()
        ->assertSee('<title>Modifica il profilo — Laravel Pizza Meetups</title>', false)
        ->assertSee('Il tuo profilo')
        ->assertSee($user->email);

    $this->actingAs($user)->get('/en/profile/edit')->assertOk()->assertSee('Edit profile');
});

test('the public profile still works next to the edit sub-page', function (): void {
    $user = profile_owner();

    $this->get('/it/profile/'.$user->getKey())->assertOk()->assertSee('Giulia Prova')->assertDontSee('Modifica il profilo');
    $this->actingAs($user)->get('/it/profile/'.$user->getKey())->assertOk()->assertSee('Modifica il profilo');
});

test('saving the details updates user and profile together', function (): void {
    $user = profile_owner();

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->assertSet('first_name', 'Giulia')
        ->set('first_name', 'Giulietta')
        ->set('last_name', 'Rossi')
        ->set('bio', '  Sviluppo con Laravel da cinque anni.  ')
        ->set('locale', 'en')
        ->call('saveProfile')
        ->assertHasNoErrors()
        ->assertSet('saved', 'profile')
        ->assertDispatched('profile-updated');

    $user->refresh();
    $profile = $user->profile()->firstOrFail();

    expect($user->name)->toBe('Giulietta Rossi')
        ->and($user->lang)->toBe('en')
        ->and($profile->first_name)->toBe('Giulietta')
        ->and($profile->getAttribute('bio'))->toBe('Sviluppo con Laravel da cinque anni.')
        ->and($profile->getAttribute('locale'))->toBe('en');

    $this->get('/it/profile/'.$user->getKey())->assertSee('Sviluppo con Laravel da cinque anni.');
});

test('details are validated', function (): void {
    Livewire::actingAs(profile_owner())->test(ProfileEditForm::class)
        ->set('first_name', '')
        ->set('bio', str_repeat('a', 501))
        ->set('locale', 'xx')
        ->call('saveProfile')
        ->assertHasErrors(['first_name' => 'required', 'bio' => 'max', 'locale' => 'in']);
});

test('a photo can be uploaded, replaced and removed', function (): void {
    Storage::fake('public');
    $user = profile_owner();

    $form = Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('photo', UploadedFile::fake()->image('me.jpg', 300, 300))
        ->call('savePhoto')
        ->assertHasNoErrors()
        ->assertSet('saved', 'photo');

    $profile = $user->profile()->firstOrFail();
    expect($profile->getMedia('avatar'))->toHaveCount(1)
        ->and($form->get('avatarUrl'))->not->toBe('')->not->toContain('gravatar');

    $form->set('photo', UploadedFile::fake()->image('new.png', 200, 200))->call('savePhoto');
    expect($profile->refresh()->getMedia('avatar'))->toHaveCount(1);

    $form->call('removePhoto')->assertSet('avatarUrl', '');
    expect($profile->refresh()->getMedia('avatar'))->toHaveCount(0);
});

test('only images up to 2 MB are accepted as photo', function (): void {
    Storage::fake('public');

    Livewire::actingAs(profile_owner())->test(ProfileEditForm::class)
        ->set('photo', UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'))
        ->call('savePhoto')
        ->assertHasErrors(['photo']);

    Livewire::actingAs(profile_owner())->test(ProfileEditForm::class)
        ->set('photo', UploadedFile::fake()->image('big.jpg')->size(3000))
        ->call('savePhoto')
        ->assertHasErrors(['photo' => 'max']);
});

test('the password changes only with the right current password', function (): void {
    $user = profile_owner();

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('current_password', 'sbagliata')
        ->set('password', 'NuovaPassword!2026')
        ->set('password_confirmation', 'NuovaPassword!2026')
        ->call('changePassword')
        ->assertHasErrors(['current_password']);

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('current_password', 'Password!2026')
        ->set('password', 'NuovaPassword!2026')
        ->set('password_confirmation', 'NuovaPassword!2026')
        ->call('changePassword')
        ->assertHasNoErrors()
        ->assertSet('saved', 'password')
        ->assertSet('password', '');

    expect(Hash::check('NuovaPassword!2026', (string) $user->fresh()?->password))->toBeTrue();
});

test('a password of 32 or more characters is stored hashed, never in clear', function (): void {
    $long = str_repeat('pizza-', 8);
    $user = User::factory()->create(['email' => 'long-pw-'.uniqid().'@example.com', 'password' => $long]);

    $stored = (string) $user->fresh()?->getAttributes()['password'];
    expect($stored)->not->toBe($long)
        ->and(Hash::check($long, $stored))->toBeTrue();
});

test('events sub-pages live in pages/events/*.json and old flat URLs redirect', function (): void {
    $this->get('/it/events/past')->assertOk()->assertSee('Eventi passati');
    $this->get('/it/events-past')->assertStatus(301)->assertRedirectContains('/it/events/past');
    $this->get('/it/events-my')->assertStatus(301)->assertRedirectContains('/it/events/my');

    $this->actingAs(profile_owner())->get('/it/events/my')->assertOk()->assertSee('I tuoi eventi');
});

test('an event never takes the slug of an events sub-page', function (): void {
    expect(Event::uniqueSlug('my'))->not->toBe('my')
        ->and(Event::uniqueSlug('past'))->not->toBe('past')
        ->and(Event::uniqueSlug('serata-laravel-'.uniqid()))->toStartWith('serata-laravel-');
});

test('a participant can delete the account: future seats freed, personal data erased, profile gone', function (): void {
    Storage::fake('public');
    $user = profile_owner();
    $email = $user->email;
    $userId = (string) $user->getKey();

    $future = Event::query()->create([
        'title' => 'Serata futura '.uniqid(), 'location' => 'Milano', 'status' => 'published',
        'start_date' => now()->addDays(5), 'end_date' => now()->addDays(5)->addHours(2), 'max_attendees' => 10,
    ]);
    app(RegisterAttendeeToEventAction::class)->execute($future, $userId);
    expect($future->refresh()->attendees_count)->toBe(1);

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('photo', UploadedFile::fake()->image('me.jpg'))
        ->call('savePhoto')
        ->set('delete_password', 'sbagliata')
        ->set('delete_confirmed', true)
        ->call('deleteAccount')
        ->assertHasErrors(['delete_password']);

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('delete_password', 'Password!2026')
        ->set('delete_confirmed', false)
        ->call('deleteAccount')
        ->assertHasErrors(['delete_confirmed' => 'accepted']);

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('delete_password', 'Password!2026')
        ->set('delete_confirmed', true)
        ->set('delete_reason', 'Mi trasferisco')
        ->call('deleteAccount')
        ->assertHasNoErrors()
        ->assertRedirect();

    $deleted = User::query()->find($userId);
    expect($deleted)->not->toBeNull()
        ->and($deleted->deleted_at)->not->toBeNull()
        ->and($deleted->email)->not->toBe($email)
        ->and($deleted->first_name)->toBeNull()
        ->and($future->refresh()->attendees_count)->toBe(0)
        ->and($deleted->profile()->first()?->getMedia('avatar'))->toHaveCount(0)
        ->and(User::query()->where('email', $email)->exists())->toBeFalse()
        ->and(auth()->check())->toBeFalse();

    $this->get('/it/profile/'.$userId)->assertNotFound();
});

test('the Gdpr /{lang}/account/delete route takes the same full path: seat freed, data erased, no reminder', function (): void {
    Notification::fake();
    $user = profile_owner();
    $email = $user->email;
    $userId = (string) $user->getKey();

    // Inizia tra 5 ore: senza la cancellazione completa riceverebbe il promemoria delle 24 ore.
    $soon = Event::query()->create([
        'title' => 'Serata imminente '.uniqid(), 'location' => 'Milano', 'status' => 'published',
        'start_date' => now()->addHours(5), 'end_date' => now()->addHours(7), 'max_attendees' => 10,
    ]);
    app(RegisterAttendeeToEventAction::class)->execute($soon, $userId);
    expect($soon->refresh()->attendees_count)->toBe(1);

    $this->actingAs($user)
        ->post('/it/account/delete', ['confirm' => 'cancella', 'reason' => 'Prova'])
        ->assertRedirect('/it');

    $deleted = User::query()->find($userId);
    expect($deleted?->deleted_at)->not->toBeNull()
        ->and($deleted?->email)->toBe('deleted-'.$userId.'@invalid.invalid')
        ->and($deleted?->first_name)->toBeNull()
        ->and(User::query()->where('email', $email)->exists())->toBeFalse()
        ->and($soon->refresh()->attendees_count)->toBe(0)
        ->and(EventUser::query()->where('event_id', $soon->id)->where('user_id', $userId)->exists())->toBeFalse()
        ->and(app(SendEventRemindersAction::class)->execute())->toBe(0);

    Notification::assertNothingSent();
});

test('reminders skip a deleted account even if a registration is left behind', function (): void {
    Notification::fake();
    $user = profile_owner();
    $soon = Event::query()->create([
        'title' => 'Serata residua '.uniqid(), 'location' => 'Milano', 'status' => 'published',
        'start_date' => now()->addHours(3), 'end_date' => now()->addHours(5), 'max_attendees' => 10,
    ]);
    app(RegisterAttendeeToEventAction::class)->execute($soon, (string) $user->getKey());
    $user->forceFill(['deleted_at' => now()])->save();

    expect(app(SendEventRemindersAction::class)->execute())->toBe(0)
        ->and(EventUser::query()->where('event_id', $soon->id)->value('reminder_sent_at'))->not->toBeNull();
    Notification::assertNothingSent();
});
