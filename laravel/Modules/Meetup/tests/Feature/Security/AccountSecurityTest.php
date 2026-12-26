<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Security;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use Modules\Meetup\Actions\Event\SignUpAndJoinEventAction;
use Modules\Meetup\Actions\Profile\CreateOwnAssistantTokenAction;
use Modules\Meetup\Http\Livewire\AssistantTokens;
use Modules\Meetup\Http\Livewire\ProfileEditForm;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventUser;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Enums\AuthThrottleScope;
use Modules\User\Models\User;

uses(TestCase::class);

/*
 * Audit di sicurezza (issue #608): presa dell'account prima del titolare, sessioni e token che sopravvivono al cambio
 * password, email senza limite dalle azioni Livewire, politica password aggirabile, iscrizione rapida di account cancellati.
 * Docs: Modules/Meetup/docs/account-security.md, Modules/User/docs/auth-security.md
 */

beforeEach(function (): void {
    Notification::fake();
    // Password::defaults() controlla la password su Have I Been Pwned: nei test niente rete.
    Http::fake(['api.pwnedpasswords.com/*' => Http::response('', 200)]);
    if (! is_file(storage_path('oauth-private.key'))) {
        $this->artisan('passport:keys', ['--no-interaction' => true])->assertSuccessful();
    }
});

function securityUser(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'email' => 'sec-'.uniqid().'@example.test',
        'password' => 'Password!2026',
    ], $attributes));
}

function activeTokens(User $user): int
{
    return $user->tokens()->where('revoked', false)->count();
}

const STRONG_PASSWORD = 'Nuova-Pizza-Password!2026';

test('an account with an unverified email cannot create assistant tokens', function (): void {
    $user = securityUser(['email_verified_at' => null]);

    expect(fn () => app(CreateOwnAssistantTokenAction::class)->execute($user, 'Claude'))
        ->toThrow(\DomainException::class, CreateOwnAssistantTokenAction::EMAIL_NOT_VERIFIED);

    Livewire::actingAs($user)->test(AssistantTokens::class)
        ->assertSee(__('meetup::assistant_tokens.create.unverified'))
        ->set('name', 'Claude')
        ->call('create')
        ->assertHasErrors(['name'])
        ->assertSet('plainToken', '');

    expect(activeTokens($user))->toBe(0);
});

test('the MCP endpoint refuses a token of an account whose email is not verified', function (): void {
    // Token creato quando l'email risultava verificata, poi l'email torna da verificare (es. cambio indirizzo).
    $user = securityUser();
    $plain = app(CreateOwnAssistantTokenAction::class)->execute($user, 'legacy')['token'];
    $user->forceFill(['email_verified_at' => null])->save();

    $this->withHeader('Authorization', 'Bearer '.$plain)->postJson('/api/mcp', [])->assertForbidden();
});

test('resetting the password revokes every Passport token of the user', function (): void {
    $user = securityUser();
    app(CreateOwnAssistantTokenAction::class)->execute($user, 'Token dell\'attaccante');
    app(CreateOwnAssistantTokenAction::class)->execute($user, 'Secondo token');
    expect(activeTokens($user))->toBe(2);

    $token = Password::broker()->createToken($user);
    Volt::test('auth.password.token', ['token' => $token])
        ->set('email', $user->email)
        ->set('password', STRONG_PASSWORD)
        ->set('passwordConfirmation', STRONG_PASSWORD)
        ->call('resetPassword')
        ->assertHasNoErrors();

    expect(Hash::check(STRONG_PASSWORD, (string) $user->fresh()?->password))->toBeTrue()
        ->and(activeTokens($user))->toBe(0);
});

test('changing the password from the profile revokes every Passport token of the user', function (): void {
    $user = securityUser();
    app(CreateOwnAssistantTokenAction::class)->execute($user, 'Cursor');

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('current_password', 'Password!2026')
        ->set('password', STRONG_PASSWORD)
        ->set('password_confirmation', STRONG_PASSWORD)
        ->call('changePassword')
        ->assertHasNoErrors();

    expect(activeTokens($user))->toBe(0);
});

test('a web session opened with the old password is closed after the password changes', function (): void {
    $user = securityUser();
    $oldHash = (string) $user->getAuthPassword();

    // Sessione con l'hash attuale: resta valida (AuthenticateSession è nel gruppo web).
    $this->actingAs($user)->withSession(['password_hash_web' => $oldHash])->get('/it/profile/edit')->assertOk();

    // La password cambia (reset o "cambia password" da un altro dispositivo): la vecchia sessione cade.
    $user->forceFill(['password' => Hash::make(STRONG_PASSWORD)])->save();

    $this->actingAs($user)->withSession(['password_hash_web' => $oldHash])->get('/it/profile/edit')
        ->assertRedirectContains('/auth/login');
});

test('reset and profile change use the same password policy as the registration', function (): void {
    $user = securityUser();

    Livewire::actingAs($user)->test(ProfileEditForm::class)
        ->set('current_password', 'Password!2026')
        ->set('password', 'password1')
        ->set('password_confirmation', 'password1')
        ->call('changePassword')
        ->assertHasErrors(['password']);

    $token = Password::broker()->createToken($user);
    Volt::test('auth.password.token', ['token' => $token])
        ->set('email', $user->email)
        ->set('password', 'password1')
        ->set('passwordConfirmation', 'password1')
        ->call('resetPassword')
        ->assertHasErrors(['password']);

    expect(Hash::check('Password!2026', (string) $user->fresh()?->password))->toBeTrue();
});

test('"resend verification email" via Livewire is rate limited per user', function (): void {
    $user = securityUser(['email_verified_at' => null]);
    $max = AuthThrottleScope::VerifyEmail->maxPerEmail();

    $component = Volt::actingAs($user)->test('meetup.auth.verify');
    for ($i = 0; $i < $max; $i++) {
        $component->call('resend')->assertHasNoErrors()->assertSet('resent', true);
    }

    $component->call('resend')->assertHasErrors(['resend'])->assertSet('resent', false);
    Notification::assertSentToTimes($user, VerifyEmail::class, $max);
});

test('"forgot password" via Livewire is rate limited per email', function (): void {
    $user = securityUser();
    $max = AuthThrottleScope::ForgotPassword->maxPerEmail();

    // Il broker ne manda una ogni 60 secondi; gli invii contano comunque.
    for ($i = 0; $i < $max; $i++) {
        Volt::test('auth.password.reset')->set('email', $user->email)->call('sendResetPasswordLink');
    }

    // Passato il limite del broker, senza il freno partirebbe un'altra email: il freno la blocca (finestra di 10 minuti).
    $this->travel(2)->minutes();
    $errors = Volt::test('auth.password.reset')->set('email', $user->email)->call('sendResetPasswordLink')
        ->assertHasErrors(['email'])
        ->errors();

    $prefix = trim(explode(':seconds', (string) __('user::throttle.auth_form.retry.message'))[0]);
    expect((string) $errors->first('email'))->toStartWith($prefix);
    Notification::assertSentToTimes($user, ResetPassword::class, 1);
});

test('the quick event sign-up does not accept an account deleted by its owner', function (): void {
    $user = securityUser(['deleted_at' => now()]);
    $event = Event::query()->create([
        'title' => 'Security meetup '.uniqid(),
        'slug' => 'security-'.uniqid(),
        'status' => 'published',
        'max_attendees' => 10,
        'attendees_count' => 0,
        'start_date' => now()->addDays(10),
        'end_date' => now()->addDays(10)->addHours(2),
    ]);

    expect(fn () => app(SignUpAndJoinEventAction::class)->execute($event, $user->email, 'Password!2026', true, 'it'))
        ->toThrow(\DomainException::class, 'email_taken');

    expect(EventUser::query()->where('event_id', $event->getKey())->exists())->toBeFalse()
        ->and(User::query()->where('email', $user->email)->count())->toBe(1);
});
