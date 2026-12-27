<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\EventResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Modules\Meetup\Filament\Actions\ImportEventsAction;
use Modules\Meetup\Filament\Resources\EventResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

/**
 * Lista eventi: tab "In arrivo / Bozze / Passati / Tutti" con il conteggio, il modo in cui un organizzatore pensa ai
 * suoi eventi. Niente riquadri di statistiche sopra la tabella: stanno nella dashboard (una sola fonte), e su un telefono
 * spingevano il primo evento fuori dallo schermo.
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class ListEvents extends XotBaseListRecords
{
    protected static string $resource = EventResource::class;

    /**
     * @return array<string, Action|ActionGroup>
     */
    protected function getHeaderActions(): array
    {
        return [
            ...parent::getHeaderActions(),
            'import_events' => ImportEventsAction::make(),
        ];
    }

    /**
     * I conteggi delle tab partono dalla query della resource: un organizzatore conta solo i suoi eventi.
     *
     * @return array<string, Tab>
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     * @see Modules/Meetup/docs/back-office-panels.md
     */
    public function getTabs(): array
    {
        $upcoming = static fn (Builder $query): Builder => $query->where('start_date', '>=', now())->where('status', '!=', 'draft')->orderBy('start_date');
        $drafts = static fn (Builder $query): Builder => $query->where('status', 'draft');
        $past = static fn (Builder $query): Builder => $query->where('start_date', '<', now())->where('status', '!=', 'draft');

        return [
            'upcoming' => Tab::make(__('meetup::event.tabs.upcoming'))
                ->icon('heroicon-m-calendar-days')
                ->modifyQueryUsing($upcoming)
                ->badge(static fn (): int => $upcoming(EventResource::getEloquentQuery())->count()),
            'drafts' => Tab::make(__('meetup::event.tabs.drafts'))
                ->icon('heroicon-m-pencil')
                ->modifyQueryUsing($drafts)
                ->badge(static fn (): ?int => ($count = $drafts(EventResource::getEloquentQuery())->count()) > 0 ? $count : null)
                ->badgeColor('warning'),
            'past' => Tab::make(__('meetup::event.tabs.past'))
                ->icon('heroicon-m-archive-box')
                ->modifyQueryUsing($past),
            'all' => Tab::make(__('meetup::event.tabs.all')),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'upcoming';
    }
}
