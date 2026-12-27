<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\EventResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Modules\Meetup\Actions\Event\ExportEventRegistrationsAction;
use Modules\Meetup\Actions\Event\UnregisterAttendeeFromEventAction;
use Modules\Meetup\Models\Event;
use Modules\Meetup\Models\EventUser;
use Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager;
use Override;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webmozart\Assert\Assert;

/**
 * PRD FR-4: l'organizzatore vede chi si e' iscritto, puo' annullare un'iscrizione e scaricare l'elenco in CSV.
 * Righe della pivot `event_user` con l'utente caricato a parte (vive su un altro database: niente join).
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class RegistrationsRelationManager extends XotBaseRelationManager
{
    protected static string $relationship = 'registrations';

    /**
     * Numero di iscritti nella tab "Iscritti (N)" della modifica evento; niente badge a zero.
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        $count = EventUser::query()->where('event_id', $ownerRecord->getKey())->where('status', 'attending')->count();

        return $count > 0 ? (string) $count : null;
    }

    /**
     * Gli iscritti di un evento li vede solo chi puo' modificarlo (il suo organizzatore o il super-admin): la pagina
     * di modifica e' gia' filtrata da EventResource::getEloquentQuery(), questo copre il componente da solo.
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    #[Override]
    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return Gate::allows('update', $ownerRecord);
    }

    #[Override]
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return (string) __('meetup::registration.plural_label');
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->heading((string) __('meetup::registration.plural_label'))
            ->modifyQueryUsing(static fn (Builder $query): Builder => $query->with('user'))
            ->defaultSort('created_at', 'desc');
    }

    /**
     * @return array<string, Column>
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    public function getTableColumns(): array
    {
        return [
            // Utente cancellato o di un altro tenant: la riga resta, con un trattino al posto del nome.
            'user.name' => TextColumn::make('user.name')->placeholder('—'),
            'user.email' => TextColumn::make('user.email')->copyable()->placeholder('—'),
            // Verde per chi partecipa, grigio per chi ha annullato: il rosso del marchio sembrava un errore.
            'status' => TextColumn::make('status')
                ->badge()
                ->formatStateUsing(static fn (string $state): string => (string) __('meetup::registration.fields.status.options.'.$state))
                ->color(static fn (string $state): string => $state === 'attending' ? 'success' : 'gray')
                ->icon(static fn (string $state): string => $state === 'attending' ? 'heroicon-m-check-circle' : 'heroicon-m-x-circle'),
            'created_at' => TextColumn::make('created_at')->dateTime('d/m/Y H:i')->sortable(),
        ];
    }

    /**
     * Filtro per stato (iscritti / annullate).
     *
     * @return array<string, SelectFilter>
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'status' => SelectFilter::make('status')
                ->options([
                    'attending' => __('meetup::registration.fields.status.options.attending'),
                    'cancelled' => __('meetup::registration.fields.status.options.cancelled'),
                ]),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[Override]
    public function getTableHeaderActions(): array
    {
        return [
            'export_csv' => Action::make('export_csv')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn (): StreamedResponse => app(ExportEventRegistrationsAction::class)->execute($this->getEvent())),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[Override]
    public function getTableActions(): array
    {
        return [
            'cancel_registration' => Action::make('cancel_registration')
                ->icon('heroicon-o-user-minus')
                ->color('danger')
                ->iconButton()
                ->requiresConfirmation()
                ->action(function (Model $record): void {
                    Assert::isInstanceOf($record, EventUser::class);
                    app(UnregisterAttendeeFromEventAction::class)->execute($this->getEvent(), (string) $record->user_id);
                    Notification::make()->success()->title(static::trans('actions.cancel_registration.notification'))->send();
                }),
        ];
    }

    /**
     * @return array<string, Action>
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [];
    }

    private function getEvent(): Event
    {
        $event = $this->getOwnerRecord();
        Assert::isInstanceOf($event, Event::class);

        return $event;
    }
}
