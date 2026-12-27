<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Event;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Modules\Meetup\Filament\Resources\EventResource;
use Modules\Meetup\Models\Event;
use Spatie\QueueableAction\QueueableAction;

/**
 * Avvisa l'organizzatore nella campanella del pannello (notifiche database di Filament) nei momenti in cui serve agire:
 * la prima iscrizione, l'evento quasi pieno (80% dei posti) e l'evento pieno. Una sola notifica per soglia: scatta solo
 * quando il contatore la raggiunge esattamente. Un errore qui non deve mai far fallire l'iscrizione.
 *
 * @see Modules/Meetup/docs/back-office-panels.md
 */
class NotifyOrganizerOfRegistrationAction
{
    use QueueableAction;

    /**
     * @return string|null la soglia notificata (`first`, `almost_full`, `full`), null se nessuna
     */
    public function execute(Event $event): ?string
    {
        $threshold = $this->threshold((int) $event->attendees_count, (int) $event->max_attendees);
        if ($threshold === null) {
            return null;
        }

        try {
            $organizer = $event->organizer;
            if (! $organizer instanceof Model || ! method_exists($organizer, 'notify')) {
                return null;
            }

            $replace = ['title' => (string) $event->title, 'count' => (int) $event->attendees_count, 'max' => (int) $event->max_attendees];

            Notification::make()
                ->title(__('meetup::registration.organizer_notifications.'.$threshold.'.title', $replace))
                ->body(__('meetup::registration.organizer_notifications.'.$threshold.'.body', $replace))
                ->icon($threshold === 'first' ? 'heroicon-o-sparkles' : 'heroicon-o-user-group')
                ->iconColor($threshold === 'full' ? 'danger' : ($threshold === 'almost_full' ? 'warning' : 'success'))
                ->actions([
                    Action::make('view')
                        ->label(__('meetup::registration.organizer_notifications.view'))
                        ->url(EventResource::getUrl('edit', ['record' => $event], panel: 'meetup::admin'))
                        ->markAsRead(),
                ])
                ->sendToDatabase($organizer);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }

        return $threshold;
    }

    public function threshold(int $count, int $max): ?string
    {
        return match (true) {
            $max > 0 && $count === $max => 'full',
            $max >= 5 && $count === (int) ceil($max * 0.8) => 'almost_full',
            $count === 1 => 'first',
            default => null,
        };
    }
}
