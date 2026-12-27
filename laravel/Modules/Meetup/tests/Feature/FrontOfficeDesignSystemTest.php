<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature;

use Modules\Meetup\Actions\Event\GetCommunityStatsAction;
use Modules\Meetup\Actions\Event\GetNextPublicEventAction;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;

uses(TestCase::class);

/*
 * Story 7-10, design system "Forno e pomodoro" del front office:
 * prossimo evento nella prima schermata della home, stato vuoto, CTA "Prenota il posto", copertine generate,
 * barra di iscrizione su mobile, nessuna chiave di traduzione grezza.
 * @see Modules/Meetup/docs/event-presentation-data.md
 * @see Themes/Meetup/docs/design-system.md
 */

function designSystemEvent(array $attributes = []): Event
{
    return Event::query()->create(array_merge([
        'title' => 'Serata di prova '.uniqid(),
        'location' => 'Bologna',
        // Prima di qualunque altro evento del database di test: e' lui il "prossimo"
        'start_date' => now()->addMinutes(30),
        'end_date' => now()->addMinutes(30)->addHours(3),
        'status' => 'published',
        'max_attendees' => 40,
        'attendees_count' => 10,
        'is_accessible_for_free' => 1,
    ], $attributes));
}

/** Nessun evento futuro pubblicato (la transazione del test annulla tutto alla fine). */
function withoutUpcomingEvents(): void
{
    Event::query()->published()->upcoming()->update(['status' => 'draft']);
}

test('the home hero shows the real next meetup with date, city, seats and a save-your-seat cta', function (): void {
    $event = designSystemEvent();

    $html = (string) $this->get('/it')->assertOk()->getContent();

    expect($html)
        ->toContain('data-next-event="'.$event->slug.'"')
        ->toContain('Meetup Laravel gratuiti, con la pizza.')
        ->toContain('Prossimo incontro')
        ->toContain($event->title)
        ->toContain('Bologna')
        ->toContain('30 posti liberi su 40')
        ->toContain('/it/events/'.$event->slug.'#iscrizione')
        ->toContain('Prenota il posto')
        // Lo slogan generico e la CTA verso la registrazione non sono piu' la prima schermata
        ->not->toContain('Sviluppatori Laravel. Pizza. Comunità.')
        ->not->toContain('Registrati ora');
});

test('the english home uses the english copy for the same real event', function (): void {
    $event = designSystemEvent();

    $html = (string) $this->get('/en')->assertOk()->getContent();

    expect($html)
        ->toContain('Free Laravel meetups, with pizza.')
        ->toContain('Next meetup')
        ->toContain('Save your seat')
        ->toContain('30 seats left of 40')
        ->toContain('/en/events/'.$event->slug.'#iscrizione');
});

test('without upcoming events the home shows a curated empty state, not an invented event', function (): void {
    withoutUpcomingEvents();

    $html = (string) $this->get('/it')->assertOk()->getContent();

    expect($html)
        ->toContain('data-next-event="none"')
        ->toContain('Nessun incontro in programma, per ora')
        ->toContain('/it/events/past')
        ->toContain('/it/contact')
        ->not->toContain('data-cta="save-seat"');
});

test('a full next event offers its details instead of a booking cta', function (): void {
    designSystemEvent(['attendees_count' => 40]);

    $html = (string) $this->get('/it')->assertOk()->getContent();

    expect($html)->toContain('Posti esauriti')->toContain('Vedi i dettagli');
});

test('the header primary button points to the next open event', function (): void {
    $event = designSystemEvent();

    $html = (string) $this->get('/it/about')->assertOk()->getContent();

    expect($html)->toMatch('#<a href="[^"]*/it/events/'.preg_quote((string) $event->slug, '#').'\#iscrizione" class="btn-primary" data-header-cta>#');
});

test('the header has a theme toggle and the contact link', function (): void {
    $html = (string) $this->get('/it')->assertOk()->getContent();

    expect($html)
        ->toContain('data-theme-toggle')
        ->toContain('aria-label="Tema scuro"')
        ->toContain('/it/contact')
        // il tema iniziale segue il sistema quando non c'e' una scelta salvata
        ->toContain("matchMedia('(prefers-color-scheme: dark)')");
});

test('event cards without an image get a cover generated from real data', function (): void {
    $event = designSystemEvent(['start_date' => now()->addMinutes(30)]);
    $data = $event->toBlockArray();

    expect($data['day'])->toBe($event->start_date?->locale('it')->isoFormat('D'))
        ->and($data['spots_left'])->toBe(30)
        ->and($data['is_free'])->toBeTrue()
        ->and($data['few_spots_left'])->toBeFalse();

    $html = (string) $this->get('/it/events')->assertOk()->getContent();

    expect($html)->toContain('slice-cut')->not->toContain('meetup-icon-calendar w-16');
});

test('few seats left is the only urgency signal and never shows on roomy events', function (): void {
    expect(designSystemEvent(['max_attendees' => 60, 'attendees_count' => 3])->hasFewSpotsLeft())->toBeFalse()
        ->and(designSystemEvent(['max_attendees' => 60, 'attendees_count' => 56])->hasFewSpotsLeft())->toBeTrue()
        ->and(designSystemEvent(['max_attendees' => 3, 'attendees_count' => 3])->hasFewSpotsLeft())->toBeFalse()
        ->and(designSystemEvent(['max_attendees' => 3, 'attendees_count' => 5])->spotsLeft())->toBe(0);
});

test('the event detail has the booking box anchor and a mobile sticky cta, seats shown once', function (): void {
    $event = designSystemEvent();

    $html = (string) $this->get('/it/events/'.$event->slug)->assertOk()->getContent();

    expect($html)
        ->toContain('id="iscrizione"')
        ->toContain('data-sticky-cta')
        ->toContain('href="#iscrizione"')
        ->and(substr_count($html, '30 posti liberi su 40'))->toBe(1)
        ->and($html)->not->toContain('Ci sono ancora molti posti disponibili')
        ->not->toContain('particles');
});

test('community stats are counted from the database', function (): void {
    $before = app(GetCommunityStatsAction::class)->execute();
    designSystemEvent(['start_date' => now()->subDays(3), 'end_date' => now()->subDays(3)->addHours(2), 'attendees_count' => 7, 'location' => 'Citta '.uniqid()]);

    $after = app(GetCommunityStatsAction::class)->execute();

    expect($after['meetups'])->toBe($before['meetups'] + 1)
        ->and($after['registrations'])->toBe($before['registrations'] + 7)
        ->and($after['cities'])->toBe($before['cities'] + 1);
});

test('the next event query runs once per request even if three blocks ask for it', function (): void {
    designSystemEvent();
    $first = app(GetNextPublicEventAction::class)->execute();
    $second = app(GetNextPublicEventAction::class)->execute();

    expect($second)->toBe($first);
});

test('redesigned public pages show no raw translation keys', function (string $locale, string $path): void {
    designSystemEvent();

    $html = (string) $this->get('/'.$locale.$path)->assertOk()->getContent();
    $text = strip_tags((string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#si', '', $html));

    expect(preg_match_all('/\b(pub_theme|meetup|gdpr|user)::[a-z_.]+/', $text, $matches))->toBe(0, implode(', ', $matches[0] ?? []))
        ->and($text)->not->toContain('site.hero.')->not->toContain('site.next.');
})->with([
    ['it', ''], ['en', ''], ['de', ''], ['es', ''], ['fr', ''], ['ru', ''],
    ['it', '/events'], ['en', '/about'], ['it', '/contact'], ['ru', '/about'], ['de', '/contact'],
    ['it', '/auth/register'], ['en', '/auth/login'],
]);
