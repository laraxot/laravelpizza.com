<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Dashboard;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventUser;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Numeri della dashboard organizzatori, per rispondere a "cosa devo fare questa settimana?":
 * iscrizioni degli ultimi N giorni (serie giornaliera e confronto con i N giorni prima), posti liberi nei prossimi
 * eventi pubblicati, prossimo evento, bozze da pubblicare. Conteggi in PHP sulle date, cosi' vale su MySQL e SQLite.
 * Con un utente conta solo gli eventi che gestisce (Event::scopeManagedBy); senza, tutto il sito (console, test).
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 * @see Modules/Meetup/docs/back-office-authorization.md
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
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    public function execute(int $days = 30, ?UserContract $user = null): array
    {
        $events = static fn (): Builder => $user === null ? Event::query() : Event::query()->managedBy($user);

        $now = Carbon::now();
        $from = $now->copy()->subDays($days)->startOfDay();
        $previousFrom = $from->copy()->subDays($days);

        $dates = EventUser::query()
            ->when($user !== null, static fn (Builder $query): Builder => $query->whereIn('event_id', $events()->select('id')))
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

        $upcoming = $events()->where('status', 'published')->where('start_date', '>=', $now);
        $freeSeats = (int) (clone $upcoming)->get(['max_attendees', 'attendees_count'])
            ->sum(static fn (Event $event): int => max(0, (int) $event->max_attendees - (int) $event->attendees_count));

        return [
            'registrations' => $current,
            'registrations_previous' => $previous,
            'registrations_daily' => array_values($daily),
            'free_seats' => $freeSeats,
            'upcoming_published' => (clone $upcoming)->count(),
            'next_event' => (clone $upcoming)->orderBy('start_date')->first(),
            'drafts' => $events()->where('status', 'draft')->count(),
        ];
    }
}
