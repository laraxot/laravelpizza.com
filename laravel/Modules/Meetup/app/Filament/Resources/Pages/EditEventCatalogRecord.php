<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Modules\Meetup\Filament\Tables\EventCatalogTable;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Override;

/**
 * Modifica di relatore, sponsor o sede come la modifica evento: titolo "Modifica relatore" (non "Modifica Relatore"),
 * "Salva" fisso in basso, "Elimina" nel menu "⋮" invece del pulsante rosso, con la conferma che dice da quanti eventi
 * sparira' la voce. Il pulsante compare solo se MeetupCatalogPolicy::delete() lo consente.
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
abstract class EditEventCatalogRecord extends XotBaseEditRecord
{
    public static bool $formActionsAreSticky = true;

    /**
     * @return array<string, Action|ActionGroup>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    protected function getHeaderActions(): array
    {
        return [
            'more' => ActionGroup::make([
                EventCatalogTable::configureDeleteAction(DeleteAction::make(), $this->translationFile()),
            ])
                ->icon('heroicon-m-ellipsis-vertical')
                ->label(__('xot::actions.more'))
                ->tooltip(__('xot::actions.more'))
                ->color('gray')
                ->iconButton(),
        ];
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    public function getTitle(): string
    {
        return (string) __('meetup::'.$this->translationFile().'.edit_title');
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    private function translationFile(): string
    {
        return EventCatalogTable::translationFileFor($this->getModel());
    }
}
