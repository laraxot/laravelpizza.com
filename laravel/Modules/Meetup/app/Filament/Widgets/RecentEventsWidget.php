<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Widgets;

use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Modules\Meetup\Filament\Resources\EventResource;
use Modules\Meetup\Models\Event;
use Modules\Xot\Filament\Widgets\XotBaseTableWidget;

class RecentEventsWidget extends XotBaseTableWidget
{
    /** Contenuto principale della dashboard: subito, senza caricamento differito. */
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    /**
     * PRD FR-3: i prossimi eventi con le iscrizioni rispetto ai posti, per capire subito dove serve promozione.
     * Riga intera cliccabile verso la modifica, niente ricerca su otto righe, stato vuoto con "Nuovo evento".
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    #[\Override]
    public function table(Table $table): Table
    {
        return $table
            ->query(
                // Solo gli eventi dell'utente (tutti per il super-admin): stessa query della lista eventi.
                EventResource::getEloquentQuery()
                    ->with(['venue'])
                    ->where('start_date', '>=', now())
                    ->orderBy('start_date')
                    ->limit(8)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')->placeholder('—')
                    ->weight('medium'),
                // Data e, sotto, fra quanto: "tra 2 settimane" dice subito cosa preparare questa settimana.
                Tables\Columns\TextColumn::make('start_date')->placeholder('—')
                    ->dateTime('d/m/Y H:i')
                    ->description(static fn (Event $record): string => $record->start_date?->diffForHumans(['parts' => 1]) ?? ''),
                Tables\Columns\TextColumn::make('location')->placeholder('—')
                    ->visibleFrom('md')
                    ->state(static fn (Event $record): string => $record->venue !== null ? $record->venue->name : $record->location),
                Tables\Columns\TextColumn::make('status')->placeholder('—')
                    ->badge()
                    ->formatStateUsing(static fn (string $state): string => (string) __('meetup::event_form.fields.status.options.'.$state))
                    ->color(static fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft', 'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('attendees_count')->placeholder('—')
                    ->formatStateUsing(static fn (int $state, Event $record): string => $state.' / '.$record->max_attendees)
                    ->badge()
                    // Soglie di capienza: pieno (rosso), quasi pieno dall'80% (arancio), a buon punto dal 50% (verde).
                    ->color(static fn (int $state, Event $record): string => match (true) {
                        $record->max_attendees > 0 && $state >= $record->max_attendees => 'danger',
                        $record->max_attendees > 0 && $state / $record->max_attendees >= 0.8 => 'warning',
                        $record->max_attendees > 0 && $state / $record->max_attendees >= 0.5 => 'success',
                        default => 'gray',
                    }),
            ])
            ->recordUrl(static fn (Event $record): string => EventResource::getUrl('edit', ['record' => $record]))
            ->paginated(false)
            ->emptyStateIcon('heroicon-o-calendar-days')
            ->emptyStateHeading((string) __('meetup::recent_events.empty'))
            ->emptyStateDescription((string) __('meetup::event.empty_state.description'))
            ->emptyStateActions([
                Action::make('create')
                    ->label((string) __('meetup::event.actions.create.label'))
                    ->icon('heroicon-o-plus')
                    ->url(EventResource::getUrl('create')),
            ])
            ->heading((string) __('meetup::recent_events.label'));
    }

    /**
     * Riepilogo in sola lettura: niente "Nuovo", cambio vista o selezione multipla (si agisce dalla pagina Eventi).
     *
     * @return array<string, never>
     */
    #[\Override]
    public function getTableHeaderActions(): array
    {
        return [];
    }

    /**
     * @return array<string, never>
     */
    #[\Override]
    public function getTableBulkActions(): array
    {
        return [];
    }

    /**
     * @return array<string, never>
     */
    #[\Override]
    public function getTableActions(): array
    {
        return [];
    }
}
