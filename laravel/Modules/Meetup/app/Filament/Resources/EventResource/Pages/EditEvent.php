<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\EventResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ReplicateAction;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Meetup\Actions\Event\UpdateEventAction;
use Modules\Meetup\Filament\Resources\EventResource as EventResourceClass;
use Modules\Meetup\Models\Event;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Webmozart\Assert\Assert;

/**
 * Modifica evento: "Dettagli" e "Iscritti (N)" come due tab in cima (il giorno dell'evento l'organizzatrice guarda prima
 * gli iscritti), azioni "Vedi sul sito" e "Duplica" (il meetup ricorrente in pochi secondi), "Elimina" nel menu "⋮".
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class EditEvent extends XotBaseEditRecord
{
    protected static string $resource = EventResourceClass::class;

    /** "Salva" sempre in vista: il modulo e' lungo, soprattutto su un telefono. */
    public static bool $formActionsAreSticky = true;

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    public function getContentTabLabel(): ?string
    {
        return (string) __('meetup::event.tabs.details');
    }

    public function getContentTabIcon(): ?string
    {
        return 'heroicon-o-pencil-square';
    }

    /**
     * @return array<string, Action|ActionGroup>
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    protected function getHeaderActions(): array
    {
        return [
            'view_public' => Action::make('view_public')
                ->label(__('meetup::event.admin_actions.view_public.label'))
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(static fn (Event $record): string => LaravelLocalization::localizeUrl('/events/'.$record->slug))
                ->openUrlInNewTab()
                ->visible(static fn (Event $record): bool => $record->status === 'published'),
            'replicate' => ReplicateAction::make()
                ->label(__('meetup::event.admin_actions.replicate.label'))
                ->icon('heroicon-o-document-duplicate')
                ->color('gray')
                ->modalHeading(__('meetup::event.admin_actions.replicate.modal_heading'))
                ->modalDescription(__('meetup::event.admin_actions.replicate.modal_description'))
                ->excludeAttributes(['slug', 'attendees_count', 'created_at', 'updated_at'])
                ->beforeReplicaSaved(static function (Event $replica): void {
                    // Una copia nasce bozza e senza iscritti: si pubblica dopo aver aggiornato data e dettagli.
                    $replica->status = 'draft';
                    $replica->attendees_count = 0;
                    $replica->title = (string) __('meetup::event.admin_actions.replicate.title_prefix').' '.$replica->title;
                })
                ->after(static function (Event $replica, Event $record): void {
                    $replica->performers()->sync($record->performers()->pluck('performers.id')->all());
                    $replica->sponsors()->sync($record->sponsors()->pluck('sponsors.id')->all());
                })
                ->successRedirectUrl(static fn (Event $replica): string => EventResourceClass::getUrl('edit', ['record' => $replica])),
            'more' => ActionGroup::make([
                EventResourceClass::configureDeleteAction(DeleteAction::make()),
            ])
                ->icon('heroicon-m-ellipsis-vertical')
                ->label(__('xot::actions.more'))
                ->tooltip(__('xot::actions.more'))
                ->color('gray')
                ->iconButton(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        Assert::isInstanceOf($record, Event::class);

        return app(UpdateEventAction::class)->execute($record, $data);
    }

    /**
     * "Modifica evento" e non "Modifica Evento": il titolo predefinito di Filament usa l'etichetta del modello con
     * l'iniziale maiuscola.
     */
    #[\Override]
    public function getTitle(): string
    {
        return (string) __('meetup::event.edit_title');
    }
}
