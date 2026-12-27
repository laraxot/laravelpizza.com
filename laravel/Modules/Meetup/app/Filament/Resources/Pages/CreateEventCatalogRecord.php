<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\Pages;

use Modules\Meetup\Filament\Tables\EventCatalogTable;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Override;

/**
 * Nuovo relatore, sponsor o sede: "Nuova sede", "Nuovo relatore" (il titolo di Filament, "Nuovo :label", sbaglia il
 * genere) e "Salva" fisso in basso, come il nuovo evento.
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
abstract class CreateEventCatalogRecord extends XotBaseCreateRecord
{
    public static bool $formActionsAreSticky = true;

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    public function getTitle(): string
    {
        return (string) __('meetup::'.EventCatalogTable::translationFileFor($this->getModel()).'.create_title');
    }
}
