<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature;

use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\User;

/*
 * Correzioni del front office dall'audit: Themes/Meetup/docs/front-office-audit-fixes.md
 */
uses(TestCase::class);

/**
 * Corpo HTML della risposta, come stringa.
 */
function frontOfficeHtml(string $uri, ?User $user = null): string
{
    $test = test();
    $response = $user instanceof User ? $test->actingAs($user)->get($uri) : $test->get($uri);
    $response->assertOk();

    return (string) $response->getContent();
}

test('footer has no dead links and links legal and community pages', function (string $locale): void {
    $html = frontOfficeHtml('/'.$locale);
    $footer = substr($html, (int) strpos($html, '<footer'));

    expect($footer)->not->toContain('href="#"');
    foreach (['/privacy', '/terms', '/cookie-policy', '/about', '/contact', '/events/past'] as $path) {
        expect($footer)->toContain('href="http://laravelpizza.local/'.$locale.$path.'"');
    }
    expect($html)->not->toContain('href="#"');
})->with(['it', 'en']);

test('footer legal pages and community pages exist', function (string $path): void {
    $this->get('/it'.$path)->assertOk();
})->with(['/privacy', '/terms', '/cookie-policy', '/about', '/contact', '/events/past']);

test('mobile menu of an authenticated user links only to existing pages', function (): void {
    $user = User::factory()->create();
    $html = frontOfficeHtml('/it', $user);
    $start = (int) strpos($html, 'id="mobile-menu"');
    $mobileMenu = substr($html, $start, (int) strpos($html, '</nav>', $start) - $start);

    expect($mobileMenu)
        ->not->toContain('/dashboard')
        ->not->toContain('/events-near-me')
        ->not->toContain('gravatar.com')
        ->toContain('/it/events/my')
        ->toContain('/it/profile/'.$user->getKey())
        ->toContain('/it/profile/edit');

    // I link del menu mobile portano a pagine vere
    $this->actingAs($user)->get('/it/events/my')->assertOk();
    $this->actingAs($user)->get('/it/profile/edit')->assertOk();
});

test('mobile menu button starts collapsed and has no stray Alpine state', function (): void {
    $html = frontOfficeHtml('/it');

    expect($html)->toMatch('/id="mobile-menu-button"[^>]*aria-expanded="false"/s')
        ->not->toContain('mobileMenuOpen');
});

// Story 7-10: le pagine interne hanno una testata con solo titolo e riga (blocks.hero.page), niente titolo spezzato
test('inner page hero shows the whole title in the h1', function (string $uri, string $title): void {
    $html = frontOfficeHtml($uri);

    expect($html)->toMatch('#<h1[^>]*>'.preg_quote($title, '#').'</h1>#')
        ->not->toContain('<span class="text-red-500">.</span>');
})->with([
    ['/it/about', 'Chi siamo'],
    ['/en/about', 'About us'],
    ['/it/contact', 'Contatti'],
    ['/en/contact', 'Contact'],
]);

test('home hero title is the concrete offer, not the old slogan', function (): void {
    expect(frontOfficeHtml('/it'))->toContain('Meetup Laravel gratuiti, con la pizza.')
        ->not->toContain('Pizza. Comunità.');
});

test('event attendees count uses the correct plural and no invented avatars', function (int $count, string $text): void {
    $event = Event::factory()->upcoming()->create(['attendees_count' => $count, 'max_attendees' => 50]);

    expect(frontOfficeHtml('/it/events/'.$event->slug))
        ->toContain($text)
        ->not->toContain('1 persone');
})->with([
    [1, '1 persona si è iscritta'],
    [3, '3 persone si sono iscritte'],
]);

test('event detail shows the attendee plural in english', function (): void {
    $event = Event::factory()->upcoming()->create(['attendees_count' => 1, 'max_attendees' => 50]);

    expect(frontOfficeHtml('/en/events/'.$event->slug))->toContain('1 person has joined');
});

test('event detail badge reflects upcoming, ongoing and past', function (array $dates, string $status, string $label): void {
    $event = Event::factory()->create(['status' => 'published'] + $dates);

    expect(frontOfficeHtml('/it/events/'.$event->slug))
        ->toContain('data-timing-status="'.$status.'"')
        ->toContain($label);
})->with([
    'upcoming' => [fn (): array => ['start_date' => Carbon::now()->addDays(3), 'end_date' => Carbon::now()->addDays(3)->addHours(2)], 'upcoming', 'In arrivo'],
    'ongoing' => [fn (): array => ['start_date' => Carbon::now()->subMinutes(10), 'end_date' => Carbon::now()->addHours(2)], 'ongoing', 'In corso'],
    'past' => [fn (): array => ['start_date' => Carbon::now()->subDays(3), 'end_date' => Carbon::now()->subDays(3)->addHours(2)], 'past', 'Evento concluso'],
]);

test('public pages show no raw translation keys', function (string $uri): void {
    $event = Event::factory()->upcoming()->create(['slug' => 'raw-keys-check']);
    $html = frontOfficeHtml(str_replace('{slug}', (string) $event->slug, $uri));
    $text = strip_tags(preg_replace('#<(script|style)\b[^>]*>.*?</\1>#si', '', $html) ?? '');

    expect($text)->not->toMatch('/\b(pub_theme|meetup|gdpr|user|cms)::[a-z_.]+/')
        ->not->toMatch('/\b(navigation|event|common)\.(footer|status|fields|messages|actions)\.[a-z_]+\.label\b/');
})->with(['/it', '/en', '/it/events', '/en/events', '/it/events/{slug}', '/en/events/{slug}', '/it/about', '/en/contact', '/it/auth/register', '/en/auth/register', '/it/events/past']);

test('my events empty state invites to browse events', function (): void {
    $user = User::factory()->create();

    expect(frontOfficeHtml('/it/events/my', $user))
        ->toContain('Non sei ancora iscritto a nessun evento')
        ->toContain('Scopri i prossimi meetup');
});

test('register show password button toggles the password field in the browser', function (): void {
    // Alpine, senza richiesta al server (#619): il pulsante cambia il tipo del campo e il suo aria-pressed.
    Livewire::test(RegisterWidget::class)
        ->assertSeeHtml('type="password"')
        ->assertSeeHtml('x-bind:type="show ? \'text\' : \'password\'"')
        ->assertSeeHtml('x-on:click="show = ! show"')
        ->assertSeeHtml('x-bind:aria-pressed="show ? \'true\' : \'false\'"')
        ->assertDontSeeHtml('wire:if');
});

test('russian native language name uses cyrillic letters only', function (): void {
    $native = config('laravellocalization.supportedLocales.ru.native');

    expect($native)->toBe('Русский')
        ->and(preg_match('/[A-Za-z]/', (string) $native))->toBe(0);
});

test('active front office views have no inline svg', function (string $view): void {
    $path = base_path('Themes/Meetup/resources/views/'.$view);

    expect(file_exists($path))->toBeTrue()
        ->and((string) file_get_contents($path))->not->toContain('<svg');
})->with([
    'components/sections/header/v1.blade.php',
    'components/sections/footer/v1.blade.php',
    'components/blocks/hero/main.blade.php',
    'components/blocks/cta/banner.blade.php',
    'components/blocks/events/detail.blade.php',
    'components/blocks/events/list.blade.php',
    'components/blocks/about/story.blade.php',
    'filament/widgets/auth/register.blade.php',
    'filament/widgets/auth/login.blade.php',
    'pages/auth/register.blade.php',
]);
