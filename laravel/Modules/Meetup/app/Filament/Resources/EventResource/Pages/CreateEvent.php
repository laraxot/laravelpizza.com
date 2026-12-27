<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\EventResource\Pages;

use Illuminate\Database\Eloquent\Model;
use Modules\Meetup\Actions\Event\CreateEventAction;
use Modules\Meetup\Filament\Resources\EventResource as EventResourceClass;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

/**
 * Nuovo evento: stesso modulo a due colonne della modifica, "Salva" fisso in basso.
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class CreateEvent extends XotBaseCreateRecord
{
    protected static string $resource = EventResourceClass::class;

    /** "Salva" sempre in vista: il modulo e' lungo, soprattutto su un telefono. */
    public static bool $formActionsAreSticky = true;

    /**
     * La creazione passa da CreateEventAction (autore e organizzatore = utente corrente, transazione):
     * stessa logica per pannello, import e test. Relatori e sponsor li salva poi Filament.
     *
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        return app(CreateEventAction::class)->execute($data);
    }

    /**
     * "Nuova sede", "Nuovo evento": il titolo predefinito di Filament ("Nuovo :label") sbaglia il genere.
     */
    #[\Override]
    public function getTitle(): string
    {
        return (string) __('meetup::event.create_title');
    }
}
