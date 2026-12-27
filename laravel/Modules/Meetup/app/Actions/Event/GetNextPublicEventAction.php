<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Event;

use Modules\Meetup\Models\Event;
use Spatie\QueueableAction\QueueableAction;

/**
 * Il prossimo meetup pubblicato (il piu' vicino nel futuro), o null se non ce ne sono.
 *
 * Lo usano la prima schermata della home, la fascia finale "Prenota il posto" e il pulsante dell'header:
 * tre punti della stessa pagina, una sola query per richiesta (memoizzata con once()).
 *
 * @see Modules/Meetup/docs/event-presentation-data.md
 */
class GetNextPublicEventAction
{
    use QueueableAction;

    public function execute(): ?Event
    {
        return self::first(SearchPublicEventsAction::UPCOMING);
    }

    /**
     * Ultimo meetup concluso: la home lo mostra ("Com'e' andato l'ultimo") quando non c'e' nessun evento in programma.
     */
    public function lastPast(): ?Event
    {
        return self::first(SearchPublicEventsAction::PAST);
    }

    /**
     * Chiamata statica: once() senza oggetto memoizza per tutta la richiesta (svuotato tra una richiesta e l'altra
     * e tra un test e l'altro), anche se ogni punto della pagina crea la sua istanza dell'Action.
     */
    private static function first(string $timing): ?Event
    {
        return once(static fn (): ?Event => app(SearchPublicEventsAction::class)->execute($timing, [], 1)->first());
    }
}
