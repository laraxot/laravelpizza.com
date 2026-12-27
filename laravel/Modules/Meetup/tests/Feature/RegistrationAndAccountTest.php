<?php

declare(strict_types=1);

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Gdpr\Datas\GdprConfigData;
use Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget;
use Modules\Gdpr\Models\Consent;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Datas\UserConfigData;
use Modules\User\Models\User;

uses(TestCase::class);

/*
 * Registrazione corta, indirizzi dell'area personale e password grant di Passport (#619, story 7-13).
 * Configurazione di LaravelPizza: config/local/laravelpizza/{gdpr,user,seo,auth}.php.
 * @see Modules/Gdpr/docs/registration-short-form.md
 * @see Themes/Meetup/docs/register-page.md
 * @see Modules/User/docs/passport-password-grant.md
 */

beforeEach(function (): void {
    RateLimiter::clear('register|127.0.0.1');
});

function registrationEmail(): string
{
    return 'short-'.uniqid().'@example.test';
}

test('laravelpizza asks only email, password and one box for privacy and terms', function (): void {
    $settings = GdprConfigData::make();

    expect($settings->registration_ask_name)->toBeFalse()
        ->and($settings->registration_confirm_password)->toBeFalse()
        ->and($settings->registration_single_consent)->toBeTrue();
});

test('the register form has only the necessary fields with good autocomplete', function (string $locale): void {
    app()->setLocale($locale);
    $html = Livewire::test(RegisterWidget::class)->html();

    expect($html)
        ->toContain('wire:model.blur="email"')
        ->toContain('autocomplete="email"')
        ->toContain('wire:model="password"')
        ->toContain('autocomplete="new-password"')
        ->toContain('wire:model.live="privacy_accepted"')
        ->toContain('wire:model.live="marketing_consent"')
        ->not->toContain('id="first_name"')
        ->not->toContain('id="last_name"')
        ->not->toContain('id="password_confirmation"')
        ->not->toContain('id="terms_accepted"')
        ->toContain(e((string) __('gdpr::register.consents.single_label')))
        ->toContain(LaravelLocalization::localizeUrl('/privacy', $locale))
        ->toContain(LaravelLocalization::localizeUrl('/terms', $locale))
        ->toContain(e((string) __('gdpr::register.form.profile_later')))
        ->not->toContain('gdpr::register.')
        ->and(substr_count($html, 'type="submit"'))->toBe(1);
})->with(['it', 'en', 'de', 'fr', 'es', 'ru']);

test('the register form lists the password rules of the tenant policy', function (): void {
    app()->setLocale('it');

    Livewire::test(RegisterWidget::class)
        ->assertSeeHtml('id="password-rules"')
        ->assertSeeHtml('aria-describedby="password-rules"')
        ->assertSee('almeno 12 caratteri')
        ->assertSee('una lettera maiuscola e una minuscola')
        ->assertSee('almeno un numero')
        ->assertSee('almeno un simbolo')
        ->assertSeeHtml('data-password-rule="uncompromised"');
});

test('marketing consent starts unchecked and stays optional', function (): void {
    Notification::fake();
    $email = registrationEmail();

    Livewire::test(RegisterWidget::class)
        ->assertSet('marketing_consent', false)
        ->set('email', $email)
        ->set('password', 'Pizza!Margherita26')
        ->set('privacy_accepted', true)
        ->call('submit')
        ->assertHasNoErrors();

    $user = User::query()->where('email', $email)->firstOrFail();
    $consents = Consent::query()->where('user_id', $user->id)->get()->keyBy('type');

    expect($consents->keys()->sort()->values()->all())->toBe(['marketing_consent', 'privacy_policy', 'terms_conditions'])
        ->and($consents['privacy_policy']->accepted_at)->not->toBeNull()
        ->and($consents['terms_conditions']->accepted_at)->not->toBeNull()
        ->and($consents['marketing_consent']->accepted_at)->toBeNull();
});

test('a new account gets the verification email and lands on the profile to complete it', function (): void {
    Notification::fake();
    $email = registrationEmail();

    Livewire::test(RegisterWidget::class)
        ->set('email', $email)
        ->set('password', 'Pizza!Margherita26')
        ->set('privacy_accepted', true)
        ->set('marketing_consent', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(LaravelLocalization::localizeUrl('/profile/edit', 'it'));

    $user = User::query()->where('email', $email)->firstOrFail();
    expect($user->hasVerifiedEmail())->toBeFalse();
    Notification::assertSentTo($user, VerifyEmail::class);

    $this->actingAs($user)->get('/it/profile/edit')->assertOk();
});

test('a guest who came from a protected page goes back there after signing up', function (): void {
    Notification::fake();
    session()->put('url.intended', url('/it/events/my'));

    Livewire::test(RegisterWidget::class)
        ->set('email', registrationEmail())
        ->set('password', 'Pizza!Margherita26')
        ->set('privacy_accepted', true)
        ->call('submit')
        ->assertRedirect(url('/it/events/my'));
});

test('errors appear inline when leaving a field', function (): void {
    Livewire::test(RegisterWidget::class)
        ->set('email', 'not-an-email')
        ->assertHasErrors(['email'])
        ->set('email', 'ok-'.uniqid().'@example.test')
        ->assertHasNoErrors(['email']);
});

test('leaving the email field does not reveal whether an account exists', function (): void {
    $existing = User::factory()->create(['email' => registrationEmail()]);

    // Il controllo "gia' registrata" arriva solo all'invio, limitato per IP.
    Livewire::test(RegisterWidget::class)
        ->set('email', $existing->email)
        ->assertHasNoErrors(['email'])
        ->set('password', 'Pizza!Margherita26')
        ->set('privacy_accepted', true)
        ->call('submit')
        ->assertHasErrors(['email']);
});

test('the consent box shows its own message when left unchecked', function (): void {
    app()->setLocale('it');

    Livewire::test(RegisterWidget::class)
        ->set('email', registrationEmail())
        ->set('password', 'Pizza!Margherita26')
        ->call('submit')
        ->assertHasErrors(['privacy_accepted' => 'accepted'])
        ->assertSee(__('gdpr::register.consents.single_required'));

    $this->assertGuest();
});

test('old personal area addresses lead to the real pages', function (string $from, string $to): void {
    $this->get($from)->assertStatus(301)->assertRedirect($to);
})->with([
    ['/it/my-events', '/it/events/my'],
    ['/en/my-events', '/en/events/my'],
    ['/ru/my-events', '/ru/events/my'],
    ['/it/profile', '/it/profile/edit'],
    ['/de/profile', '/de/profile/edit'],
    ['/it/profile?tab=password', '/it/profile/edit?tab=password'],
]);

test('addresses without a language get the visitor language first', function (string $from, string $to): void {
    $this->get($from, ['Accept-Language' => 'it-IT,it;q=0.9'])->assertRedirect($to);
})->with([
    ['/my-events', '/it/my-events'],
    ['/profile', '/it/profile'],
]);

test('a guest is sent to login and remembered where to go back', function (string $page): void {
    $this->get($page)->assertRedirect();

    expect(session('url.intended'))->toBe(url($page));
})->with(['/it/events/my', '/it/profile/edit']);

test('a signed-in user reaches the personal pages through the old addresses', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/it/profile')->assertRedirect('/it/profile/edit');
    $this->actingAs($user)->get('/it/profile/edit')->assertOk();
    $this->actingAs($user)->get('/it/my-events')->assertRedirect('/it/events/my');
    $this->actingAs($user)->get('/it/events/my')->assertOk();
});

test('public profiles under profile/{id} are not caught by the alias', function (): void {
    $user = User::factory()->create();

    $this->get('/it/profile/'.$user->id)->assertOk();
});

test('the theme links the personal pages directly', function (string $view): void {
    $content = (string) file_get_contents(base_path('Themes/Meetup/resources/views/'.$view));

    expect($content)
        ->not->toContain("localizeUrl('/profile')")
        ->not->toContain("localizeUrl('/my-events')")
        ->not->toContain("localizeUrl('/events/mine')")
        ->not->toContain('url(app()->getLocale()');
})->with([
    'components/sections/header/v1.blade.php',
    'components/sections/footer/v1.blade.php',
    'components/blocks/navigation/v1.blade.php',
]);

test('the passport password grant is off on laravelpizza', function (): void {
    expect(UserConfigData::make()->passport_enable_password_grant)->toBeFalse();

    $this->postJson('/oauth/token', [
        'grant_type' => 'password',
        'client_id' => 'any',
        'username' => 'giulia@laravelpizza.test',
        'password' => 'Password!2026',
    ])->assertStatus(400)->assertJson(['error' => 'unsupported_grant_type']);
});
