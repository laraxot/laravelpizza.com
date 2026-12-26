<?php

declare(strict_types=1);

use Modules\Meetup\Models\Event;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Indice composto `events (status, start_date)` per le liste pubbliche.
 *
 * SearchPublicEventsAction (home, /events, /events/past) filtra `status = 'published'` e un intervallo su `start_date`,
 * poi ordina per `start_date`; SendEventRemindersAction fa lo stesso con `whereBetween`. Prima l'uguaglianza, poi
 * l'intervallo: l'indice copre filtro e ordinamento. Idempotente (ensureIndexes), niente down().
 *
 * @see Modules/Meetup/docs/events-indexes.md
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Event::class;

    public function up(): void
    {
        $this->ensureIndexes([
            (new Event)->getTable() => [
                'events_status_start_date_index' => ['status', 'start_date'],
            ],
        ]);
    }
};
