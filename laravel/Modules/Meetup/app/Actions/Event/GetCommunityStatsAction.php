<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Event;

use Modules\Meetup\Models\Event;
use Spatie\QueueableAction\QueueableAction;

/**
 * Numeri della community per la home, contati dal database: incontri gia' fatti, iscrizioni totali, citta'.
 * Niente cifre scritte a mano: un numero a zero non si mostra (la vista nasconde le voci vuote).
 *
 * @see Modules/Meetup/docs/event-presentation-data.md
 */
class GetCommunityStatsAction
{
    use QueueableAction;

    /**
     * @return array{meetups: int, registrations: int, cities: int}
     */
    public function execute(): array
    {
        $published = Event::query()->published();

        $cities = [];
        foreach ((clone $published)->distinct()->pluck('location') as $city) {
            if (is_string($city) && trim($city) !== '') {
                $cities[mb_strtolower(trim($city))] = true;
            }
        }

        return [
            'meetups' => (clone $published)->past()->count(),
            'registrations' => (int) (clone $published)->sum('attendees_count'),
            'cities' => count($cities),
        ];
    }
}
