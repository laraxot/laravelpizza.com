<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Unit\Models;

use Illuminate\Support\Carbon;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Tests\TestCase;

/*
 * Stato temporale a tre valori: Modules/Meetup/docs/event-timing-status.md
 */
uses(TestCase::class);

test('an event that has not started yet is upcoming', function (): void {
    $event = new Event(['start_date' => Carbon::now()->addHour(), 'end_date' => Carbon::now()->addHours(3)]);

    expect($event->timingStatus())->toBe('upcoming');
});

test('an event without a start date is not reported as concluded', function (): void {
    expect((new Event)->timingStatus())->toBe('upcoming');
});

test('an event that started ten minutes ago and ends later is ongoing', function (): void {
    $event = new Event(['start_date' => Carbon::now()->subMinutes(10), 'end_date' => Carbon::now()->addHours(2)]);

    expect($event->timingStatus())->toBe('ongoing')
        ->and($event->toBlockArray()['timing_status'])->toBe('ongoing');
});

test('an event without end date stays ongoing until the end of its start day', function (): void {
    $now = Carbon::parse('2026-12-26 20:00:00');
    $event = new Event(['start_date' => Carbon::parse('2026-12-26 19:00:00')]);

    expect($event->timingStatus($now))->toBe('ongoing')
        ->and($event->timingStatus(Carbon::parse('2026-12-27 00:30:00')))->toBe('past');
});

test('an event whose end date has passed is past', function (): void {
    $event = new Event(['start_date' => Carbon::now()->subDays(2), 'end_date' => Carbon::now()->subDays(2)->addHours(3)]);

    expect($event->timingStatus())->toBe('past');
});
