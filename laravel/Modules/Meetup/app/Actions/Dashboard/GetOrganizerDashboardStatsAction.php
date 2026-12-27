<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Dashboard;

use Illuminate\Support\Carbon;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventUser;
use Spatie\QueueableAction\QueueableAction;

/**
 * Numeri della dashboard organizzatori, per rispondere a "cosa devo fare questa settimana?":
 * iscrizioni degli ultimi N giorni (serie giornaliera e confronto con i N giorni prima), posti liberi nei prossimi
 * eventi pubblicati, prossimo evento, bozze da pubblicare. Conteggi in PHP sulle date, cosi' vale su MySQL e SQLite.
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class GetOrganizerDashboardStatsAction
{
    use QueueableAction;

    /**
     * @return array{
     *     registrations: int,
     *     registrations_previous: int,
     *     registrations_daily: list<int>,
     *     free_seats: int,
     *     upcoming_published: int,
     *     next_event: ?Event,
     *     drafts: int
     * }
     */
    public function execute(int $days = 30): array
    {
        $now = Carbon::now();
        $from = $now->copy()->subDays($days)->startOfDay();
        $previousFrom = $from->copy()->subDays($days);

        $dates = EventUser::query()
            ->where('status', 'attending')
            ->where('created_at', '>=', $previousFrom)
            ->pluck('created_at')
            ->map(static fn (mixed $date): ?Carbon => $date instanceof \DateTimeInterface ? Carbon::instance($date) : (\is_string($date) ? Carbon::parse($date) : null))
            ->filter();

        $daily = array_fill(0, $days, 0);
        $current = 0;
        $previous = 0;
        foreach ($dates as $date) {
            if ($date->lt($from)) {
                $previous++;

                continue;
            }
            $current++;
            $index = min($days - 1, (int) $from->diffInDays($date->copy()->startOfDay()));
            $daily[$index]++;
        }

        $upcoming = Event::query()->where('status', 'published')->where('start_date', '>=', $now);
        $freeSeats = (int) (clone $upcoming)->get(['max_attendees', 'attendees_count'])
            ->sum(static fn (Event $event): int => max(0, (int) $event->max_attendees - (int) $event->attendees_count));

        return [
            'registrations' => $current,
            'registrations_previous' => $previous,
            'registrations_daily' => array_values($daily),
            'free_seats' => $freeSeats,
            'upcoming_published' => (clone $upcoming)->count(),
            'next_event' => (clone $upcoming)->orderBy('start_date')->first(),
            'drafts' => Event::query()->where('status', 'draft')->count(),
        ];
    }
}
