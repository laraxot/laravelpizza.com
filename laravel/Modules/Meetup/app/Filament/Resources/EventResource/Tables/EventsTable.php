<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\EventResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Meetup\Filament\Resources\EventResource;
use Modules\Meetup\Filament\TableFilters\EventStartDateFilter;
use Modules\Meetup\Models\Event;
use Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Tabella eventi del pannello organizzatori.
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class EventsTable extends XotBaseResourceTable
{
    /**
     * Get the table columns.
     *
     * @return array<string, Column>
     */
    #[Override]
    public function getTableColumns(): array
    {
        return [
            'title' => TextColumn::make('title')->placeholder('—')
                ->searchable()
                ->sortable()
                ->limit(50),
            'start_date' => TextColumn::make('start_date')->placeholder('—')
                ->dateTime('d/m/Y H:i')
                ->sortable(),
            'end_date' => TextColumn::make('end_date')->placeholder('—')
                ->dateTime('d/m/Y H:i')
                ->toggleable(isToggledHiddenByDefault: true),
            'location' => TextColumn::make('location')->placeholder('—')
                ->searchable()
                ->limit(30)
                ->toggleable()
                ->visibleFrom('md'),
            'venue.name' => TextColumn::make('venue.name')->placeholder('—')
                ->searchable()
                ->toggleable()
                ->visibleFrom('lg'),
            'status' => TextColumn::make('status')->placeholder('—')
                ->badge()
                ->formatStateUsing(static fn (string $state): string => (string) __('meetup::event_form.fields.status.options.'.$state))
                ->color(static fn (string $state): string => match ($state) {
                    'published' => 'success',
                    'draft', 'pending' => 'warning',
                    'cancelled' => 'danger',
                    default => 'gray',
                }),
            'event_status' => TextColumn::make('event_status')->placeholder('—')
                ->badge()
                ->toggleable(isToggledHiddenByDefault: true),
            'event_attendance_mode' => TextColumn::make('event_attendance_mode')->placeholder('—')
                ->badge()
                ->toggleable(isToggledHiddenByDefault: true),
            // "12 / 40": iscritti sui posti disponibili, a colpo d'occhio.
            'attendees_count' => TextColumn::make('attendees_count')->placeholder('—')
                ->formatStateUsing(static fn (int $state, Event $record): string => $state.' / '.$record->max_attendees)
                ->sortable(),
            'in_language' => TextColumn::make('in_language')->placeholder('—')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'it' => 'primary',
                    'en' => 'info',
                    default => 'gray',
                })
                ->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->placeholder('—')
                ->dateTime('d/m/Y')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Filtri in un menu a tendina (FiltersLayout::Dropdown): prima sette campi sempre aperti spingevano il primo evento a
     * circa 1.700 px su un telefono. "In arrivo / Bozze / Passati" sono tab (ListEvents::getTabs()); stato schema.org e
     * modalita' sono colonne attivabili.
     *
     * @return array<string, Filter|SelectFilter|TernaryFilter>
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            // I valori reali di `status` sono draft/pending/published/cancelled: il vecchio filtro offriva
            // "upcoming" e "completed", che non corrispondevano a nessun evento.
            'status' => SelectFilter::make('status')
                ->label((string) __('meetup::event.event.filters.status.label'))
                ->options([
                    'draft' => __('meetup::event_form.fields.status.options.draft'),
                    'pending' => __('meetup::event_form.fields.status.options.pending'),
                    'published' => __('meetup::event_form.fields.status.options.published'),
                    'cancelled' => __('meetup::event_form.fields.status.options.cancelled'),
                ])
                ->multiple(),

            'start_date' => EventStartDateFilter::make(),

            'has_capacity' => TernaryFilter::make('has_capacity')
                ->label((string) __('meetup::event.event.filters.has_capacity.label'))
                ->trueLabel((string) __('meetup::event.event.filters.has_capacity.yes'))
                ->falseLabel((string) __('meetup::event.event.filters.has_capacity.no'))
                ->queries(
                    true: static fn (Builder $query): Builder => $query->whereColumn('attendees_count', '<', 'max_attendees'),
                    false: static fn (Builder $query): Builder => $query->whereColumn('attendees_count', '>=', 'max_attendees'),
                ),
        ];
    }

    /**
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    protected function getTableFiltersLayout(): FiltersLayout
    {
        return FiltersLayout::Dropdown;
    }

    /**
     * Azioni dopo le colonne (standard Filament): ogni riga comincia con il titolo, non con matita e cestino.
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    protected function getTableRecordActionsPosition(): RecordActionsPosition
    {
        return RecordActionsPosition::AfterColumns;
    }

    /**
     * Stato vuoto con un'azione: "Nessun evento" e il pulsante per crearne uno (prima un generico "Nessun risultato").
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateIcon('heroicon-o-calendar-days')
            ->emptyStateHeading((string) __('meetup::event.empty_state.heading'))
            ->emptyStateDescription((string) __('meetup::event.empty_state.description'));
    }

    /**
     * @return array<string, CreateAction>
     */
    #[Override]
    protected function getTableEmptyStateActions(): array
    {
        return [
            'create' => CreateAction::make()
                ->label((string) __('meetup::event.actions.create.label'))
                ->icon('heroicon-o-plus')
                ->url(static fn (): string => EventResource::getUrl('create')),
        ];
    }

    /**
     * Sulla riga la matita grigia; "Vedi sul sito" ed "Elimina" nel menu "⋮" (prima il cestino rosso stava accanto alla
     * matita). L'eliminazione passa da DeleteEventAction (conferma con il numero di iscritti).
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[Override]
    public function getTableActions(): array
    {
        return static::groupSecondaryRecordActions([
            'edit' => EditAction::make()->iconButton(),
            'view_public' => Action::make('view_public')
                ->label((string) __('meetup::event.admin_actions.view_public.label'))
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(static fn (Event $record): string => LaravelLocalization::localizeUrl('/events/'.$record->slug))
                ->openUrlInNewTab()
                ->visible(static fn (Event $record): bool => $record->status === 'published'),
            'delete' => EventResource::configureDeleteAction(DeleteAction::make()),
        ]);
    }

    /**
     * @return array<string, DeleteBulkAction>
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [
            'delete' => EventResource::configureDeleteBulkAction(DeleteBulkAction::make()),
        ];
    }

    /**
     * Get the default sort column and direction.
     */
    public function getDefaultTableSortColumn(): ?string
    {
        return 'start_date';
    }

    public function getDefaultTableSortDirection(): ?string
    {
        return 'desc';
    }

    /**
     * Il pulsante "Nuovo" e' gia' nell'intestazione della pagina: qui resta solo il cambio vista (tabella o schede).
     *
     * @return array<string, TableLayoutToggleTableAction>
     */
    #[Override]
    public function getTableHeaderActions(): array
    {
        return [
            'layout' => TableLayoutToggleTableAction::make('layout'),
        ];
    }
}
