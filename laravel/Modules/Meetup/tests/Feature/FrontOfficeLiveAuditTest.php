<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Middleware\TrustHosts;
use Illuminate\Support\Arr;
use Livewire\Livewire;
use Modules\Meetup\Actions\Event\RegisterAttendeeToEventAction;
use Modules\Meetup\Http\Livewire\ContactForm;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\User;

/*
 * Correzioni dell'audit dal vivo del front office: docs/audit/front-office-verifica-dal-vivo.md
 */
uses(TestCase::class);

/**
 * HTML di una pagina pubblica.
 */
function liveAuditHtml(string $uri, ?User $user = null): string
{
    $test = test();
    $response = $user instanceof User ? $test->actingAs($user)->get($uri) : $test->get($uri);
    $response->assertOk();

    return (string) $response->getContent();
}

/**
 * Contenuto di un <meta name="...">, decodificato una volta sola come fa il browser.
 */
function liveAuditMeta(string $html, string $name): string
{
    expect(preg_match('/<meta name="'.preg_quote($name, '/').'" content="([^"]*)"/', $html, $match))->toBe(1);

    return html_entity_decode($match[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

test('home, about and contact are indexable and described in every language of the site', function (string $locale): void {
    $descriptions = [];
    foreach (['' => null, '/about' => 'about', '/contact' => 'contact'] as $path => $section) {
        $html = liveAuditHtml('/'.$locale.$path);
        $descriptions[] = $description = liveAuditMeta($html, 'description');

        expect(liveAuditMeta($html, 'robots'))->toStartWith('index')
            ->and($description)->not->toContain('&#')->not->toContain('::');
        if ($section !== null) {
            expect($description)->toBe(trans('pub_theme::site.'.$section.'.hero_lead', [], $locale));
        }
    }

    expect(array_unique($descriptions))->toHaveCount(3);
})->with(['it', 'en', 'de', 'es', 'fr', 'ru']);

test('the site description follows the language of the page', function (): void {
    $descriptions = array_map(fn (string $locale): string => liveAuditMeta(liveAuditHtml('/'.$locale), 'description'), ['it', 'en', 'de', 'es', 'fr', 'ru']);

    expect(array_unique($descriptions))->toHaveCount(6);
});

test('every text of the public forms is translated in every language of the site', function (string $locale, string $group): void {
    $keys = array_keys(Arr::dot((array) trans($group, [], 'it')));

    expect($keys)->not->toBeEmpty();
    foreach ($keys as $key) {
        expect(app('translator')->hasForLocale($group.'.'.$key, $locale))->toBeTrue("{$group}.{$key} manca in {$locale}");
    }
})->with(['en', 'de', 'es', 'fr', 'ru'])->with([
    'meetup::contact_form', 'meetup::event_registration', 'meetup::assistant_tokens', 'meetup::event_attendance_mode',
    'pub_theme::assistant', 'pub_theme::legal.article', 'gdpr::register.form',
]);

test('legal pages declare the language of the text when it is not the one of the page', function (): void {
    expect(liveAuditHtml('/de/privacy'))->toMatch('/<html lang="de"/')->toMatch('/<(article|div|section)[^>]* lang="en"/')
        ->and(liveAuditHtml('/it/privacy'))->not->toMatch('/<(article|div|section)[^>]* lang="en"/');
});

test('italian event texts carry their language on the pages in other languages', function (): void {
    $event = Event::factory()->upcoming()->create(['in_language' => 'it']);

    app()->setLocale('de');
    expect($event->foreignLanguage())->toBe('it');
    app()->setLocale('it');
    expect($event->foreignLanguage())->toBeNull();
});

test('my events says "registered" and not "sold out" when the last seat is mine', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->upcoming()->create(['max_attendees' => 1, 'attendees_count' => 0]);
    app(RegisterAttendeeToEventAction::class)->execute($event, (string) $user->getKey());

    $html = liveAuditHtml('/it/events/my', $user);

    expect($html)->toContain('Sei iscritto')->not->toContain('Posti esauriti');
});

test('the contact form tells assistive technologies which fields are wrong', function (): void {
    app()->setLocale('it');

    Livewire::test(ContactForm::class)
        ->assertDontSeeHtml('aria-invalid="true"')
        ->call('submit')
        ->assertHasErrors(['name', 'email', 'message', 'privacy_accepted'])
        ->assertSeeHtml('aria-invalid="true"')
        ->assertSeeHtml('aria-describedby="contact-email-error"')
        ->assertSeeHtml('id="contact-email-error"');
});

test('no cookie bar while the site only uses technical cookies', function (): void {
    expect(liveAuditHtml('/it'))->not->toContain('gdpr-cookiebar');
});

test('the application only answers to its own host names', function (): void {
    $kernel = app(Kernel::class);

    expect($kernel->hasMiddleware(TrustHosts::class))->toBeTrue();
});
