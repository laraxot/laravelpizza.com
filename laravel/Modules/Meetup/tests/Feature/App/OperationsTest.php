<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\App;

use Illuminate\Console\Scheduling\Event as ScheduledEvent;
use Illuminate\Console\Scheduling\Schedule;
use Modules\Meetup\Tests\TestCase as MeetupTestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\QueueCheck;
use Spatie\Health\Facades\Health;

uses(MeetupTestCase::class);

/*
 * Operatività (docs/deploy/runbook.md §5-6): controlli di salute e comandi pianificati che il runbook promette.
 */

/**
 * @return array<string, string> comando => espressione cron
 */
function scheduled_commands(): array
{
    $commands = [];
    foreach (app(Schedule::class)->events() as $event) {
        if ($event instanceof ScheduledEvent && is_string($event->command)) {
            $command = preg_replace('/^.*artisan[\'"]?\s+/', '', $event->command) ?? $event->command;
            $commands[$command] = $event->expression;
        }
    }

    return $commands;
}

test('health checks cover both databases and the queue', function (): void {
    $checks = Health::registeredChecks();
    $names = $checks->map(static fn (Check $check): string => $check->getName())->all();

    expect($names)->toContain('Database', 'UserDatabase', 'Queue', 'Cache', 'Schedule')
        ->and($checks->first(static fn (Check $check): bool => $check instanceof QueueCheck))->toBeInstanceOf(QueueCheck::class)
        ->and($checks->filter(static fn (Check $check): bool => $check instanceof DatabaseCheck))->toHaveCount(2);
});

test('the scheduler runs reminders, health heartbeats and the daily pruning', function (): void {
    $commands = scheduled_commands();

    expect($commands)->toHaveKey('meetup:send-reminders')
        ->and($commands['meetup:send-reminders'])->toBe('0 * * * *')
        ->and($commands['health:check'] ?? null)->toBe('* * * * *')
        ->and($commands['health:schedule-check-heartbeat'] ?? null)->toBe('* * * * *')
        ->and($commands['health:queue-check-heartbeat'] ?? null)->toBe('* * * * *')
        ->and($commands['queue:prune-failed --hours=168'] ?? null)->toBe('0 0 * * *')
        ->and($commands['passport:purge'] ?? null)->toBe('0 0 * * *')
        ->and($commands['activitylog:clean --force'] ?? null)->toBe('0 0 * * *');

    $prune = array_filter(array_keys($commands), static fn (string $command): bool => str_starts_with($command, 'model:prune'));
    expect(implode(' ', $prune))->toContain('AuthenticationLog');
});

test('logs rotate daily for a limited number of days', function (): void {
    expect(config('logging.channels.daily.driver'))->toBe('daily')
        ->and(config('logging.channels.daily.days'))->not->toBeNull()
        ->and(file_get_contents(base_path('.env.example')))->toContain("LOG_STACK=daily\n");
});
