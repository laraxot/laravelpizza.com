<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Meetup\Actions\Dashboard\GetOrganizerDashboardStatsAction;
use Modules\Meetup\Filament\Resources\EventResource;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

/**
 * Dashboard organizzatori: iscrizioni degli ultimi 30 giorni con l'andamento, posti liberi nei prossimi eventi,
 * prossimo evento, bozze da pubblicare. Grigio per l'informazione; verde, arancio o rosso solo dove c'e' uno stato
 * (trend in crescita, bozze in attesa). Prima: tre conteggi ("Eventi totali — Da sempre" in rosso) senza storia.
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class MeetupStatsOverviewWidget extends XotBaseStatsOverviewWidget
{
    /** Contenuto principale della dashboard: subito, senza caricamento differito. */
    protected static bool $isLazy = false;

    /**
     * @return array<int, Stat>
     *
     * @see Modules/Meetup/docs/back-office-panels.md
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    protected function getStats(): array
    {
        $user = Filament::auth()->user();
        // Solo gli eventi dell'utente (tutti per il super-admin).
        $data = app(GetOrganizerDashboardStatsAction::class)->execute(user: $user instanceof UserContract ? $user : null);
        $delta = $data['registrations'] - $data['registrations_previous'];
        $next = $data['next_event'];

        return [
            Stat::make(self::text('registrations.label'), (string) $data['registrations'])
                ->description(self::text('registrations.'.($delta >= 0 ? 'more' : 'less'), ['count' => abs($delta)]))
                ->descriptionIcon($delta > 0 ? 'heroicon-m-arrow-trending-up' : ($delta < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus'))
                ->chart(array_map(floatval(...), $data['registrations_daily']))
                ->color($delta > 0 ? 'success' : 'gray'),
            Stat::make(self::text('free_seats.label'), (string) $data['free_seats'])
                ->description(trans_choice('meetup::meetup_stats_overview.stats.free_seats.description', $data['upcoming_published'], ['count' => $data['upcoming_published']]))
                ->descriptionIcon('heroicon-m-ticket')
                ->color('gray'),
            $next === null
                ? Stat::make(self::text('next_event.label'), self::text('next_event.none'))
                    ->description(self::text('next_event.create'))
                    ->descriptionIcon('heroicon-m-plus')
                    ->url(EventResource::getUrl('create'))
                    ->color('gray')
                : Stat::make(self::text('next_event.label'), $next->start_date?->diffForHumans(['parts' => 1]) ?? '—')
                    ->description((string) $next->title)
                    ->descriptionIcon('heroicon-m-calendar-days')
                    ->url(EventResource::getUrl('edit', ['record' => $next]))
                    ->color('gray'),
            Stat::make(self::text('drafts.label'), (string) $data['drafts'])
                ->description(self::text($data['drafts'] > 0 ? 'drafts.pending' : 'drafts.none'))
                ->descriptionIcon($data['drafts'] > 0 ? 'heroicon-m-pencil-square' : 'heroicon-m-check')
                ->url(EventResource::getUrl('index', ['tab' => 'drafts']))
                ->color($data['drafts'] > 0 ? 'warning' : 'gray'),
        ];
    }

    /**
     * @param  array<string, int|string>  $replace
     */
    private static function text(string $key, array $replace = []): string
    {
        return (string) __('meetup::meetup_stats_overview.stats.'.$key, $replace);
    }
}
