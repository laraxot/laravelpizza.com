<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Feature;

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ViewErrorBag;
use Livewire\Livewire;
use Modules\Gdpr\Datas\GdprConfigData;
use Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget;
use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\Tests\Support\FakeTenantGdprConfig;
use Modules\Gdpr\Tests\TestCase;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Registrazione corta per tenant (GdprConfigData::registration_*): il modulo resta completo di default e un sito puo'
 * chiedere solo email, password e una casella per privacy e termini.
 *
 * @see Modules/Gdpr/docs/registration-short-form.md
 */

const GDPR_SHORT_PASSWORD = 'Str0ng-Passw0rd!2026';

const GDPR_SHORT_CONFIG = [
    'registration_ask_name' => false,
    'registration_confirm_password' => false,
    'registration_single_consent' => true,
];

beforeEach(function (): void {
    RateLimiter::clear('register|127.0.0.1');
    Notification::fake();
});

it('keeps the full form by default', function (): void {
    FakeTenantGdprConfig::bind();
    $settings = GdprConfigData::make();

    Assert::assertTrue($settings->registration_ask_name);
    Assert::assertTrue($settings->registration_confirm_password);
    Assert::assertFalse($settings->registration_single_consent);

    Livewire::test(RegisterWidget::class)
        ->set('email', 'full.'.uniqid().'@example.test')
        ->set('password', GDPR_SHORT_PASSWORD)
        ->set('privacy_accepted', true)
        ->call('submit')
        ->assertHasErrors(['first_name', 'last_name', 'password_confirmation', 'terms_accepted']);
});

it('creates the account with only email, password and the single consent box', function (): void {
    FakeTenantGdprConfig::bind(GDPR_SHORT_CONFIG);
    $email = 'short.'.uniqid().'@example.test';

    Livewire::test(RegisterWidget::class)
        ->set('email', $email)
        ->set('password', GDPR_SHORT_PASSWORD)
        ->set('privacy_accepted', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect();

    $user = User::query()->where('email', $email)->first();
    Assert::assertInstanceOf(User::class, $user);
    // Il nome mostrato viene dall'email finche' non si completa il profilo.
    Assert::assertSame(strstr($email, '@', true), $user->name);
    Assert::assertNull($user->email_verified_at);

    $accepted = Consent::query()->where('user_id', $user->id)->whereNotNull('accepted_at')->pluck('type')->sort()->values()->all();
    Assert::assertSame(['privacy_policy', 'terms_conditions'], $accepted);
});

it('ignores name fields sent by hand when the form does not ask them', function (): void {
    FakeTenantGdprConfig::bind(GDPR_SHORT_CONFIG);
    $email = 'tamper.'.uniqid().'@example.test';

    Livewire::test(RegisterWidget::class)
        ->set('first_name', str_repeat('x', 1000))
        ->set('email', $email)
        ->set('password', GDPR_SHORT_PASSWORD)
        ->set('privacy_accepted', true)
        ->call('submit')
        ->assertHasNoErrors();

    $user = User::query()->where('email', $email)->firstOrFail();
    Assert::assertSame(strstr($email, '@', true), $user->name);
});

it('refuses the account without the single consent box, with its own message', function (): void {
    FakeTenantGdprConfig::bind(GDPR_SHORT_CONFIG);
    $email = 'noconsent.'.uniqid().'@example.test';

    Livewire::test(RegisterWidget::class)
        ->set('email', $email)
        ->set('password', GDPR_SHORT_PASSWORD)
        ->call('submit')
        ->assertHasErrors(['privacy_accepted'])
        ->assertSee(e((string) __('gdpr::register.consents.single_required')), false);

    Assert::assertFalse(User::query()->where('email', $email)->exists());
});

it('validates a field when the user leaves it, without revealing existing accounts', function (): void {
    FakeTenantGdprConfig::bind();
    $existing = User::factory()->create(['email' => 'exists.'.uniqid().'@example.test']);

    Livewire::test(RegisterWidget::class)
        ->set('first_name', 'A')
        ->assertHasErrors(['first_name'])
        ->set('first_name', 'Anna')
        ->assertHasNoErrors(['first_name'])
        ->set('email', 'wrong')
        ->assertHasErrors(['email'])
        ->set('email', $existing->email)
        ->assertHasNoErrors(['email'])
        ->set('password', 'short')
        ->assertHasNoErrors(['password']);
});

it('passes the form options and the password rules to the view', function (): void {
    FakeTenantGdprConfig::bind(GDPR_SHORT_CONFIG);
    app()->setLocale('en');

    Livewire::test(RegisterWidget::class)
        ->assertViewHas('askName', false)
        ->assertViewHas('confirmPassword', false)
        ->assertViewHas('singleConsent', true)
        ->assertViewHas('passwordRules', function (array $rules): bool {
            return array_key_exists('min', $rules) && str_contains((string) $rules['min'], 'characters');
        });
});

it('renders the short form in the module fallback view', function (string $locale): void {
    app()->setLocale($locale);

    $html = view('gdpr::filament.widgets.auth.register', [
        'show_password' => false,
        'errors' => new ViewErrorBag,
        'askName' => false,
        'confirmPassword' => false,
        'singleConsent' => true,
        'passwordRules' => ['min' => (string) __('gdpr::register.password_rules.min', ['min' => 12])],
    ])->render();

    Assert::assertStringNotContainsString('wire:model="first_name"', $html);
    Assert::assertStringNotContainsString('wire:model="password_confirmation"', $html);
    Assert::assertStringNotContainsString('wire:model="terms_accepted"', $html);
    Assert::assertStringContainsString(e((string) __('gdpr::register.consents.single_label')), $html);
    Assert::assertStringContainsString(e((string) __('gdpr::register.password_rules.title')), $html);
    Assert::assertStringContainsString("\$toggle('show_password')", $html);
    Assert::assertStringNotContainsString('gdpr::register.', $html);
})->with(['it', 'en', 'de', 'es', 'fr', 'ru']);
