<?php

declare(strict_types=1);

namespace Modules\Meetup\Actions\Event;

use Carbon\Carbon;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Modules\Meetup\Enums\EventAttendanceMode;
use Modules\Meetup\Enums\EventStatus;
use Modules\Meetup\Models\Event;
use Psr\Log\LoggerInterface;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_split;

/**
 * @see Modules/Meetup/docs/event-seeding.md
 */
class ImportEventsFromJsonAction
{
    use QueueableAction;

    /**
     * Import events from JSON files.
     *
     * Supports two formats:
     * 1. Single file: database/json/events.json with {"events": [...]} structure
     * 2. Individual files: database/json/events/*.json (one file per event)
     *
     * Events are Schema.org/Event aligned.
     *
     * @see https://schema.org/Event
     */
    public function execute(?string $path = null, string $locale = 'it'): int
    {
        $modulePath = module_path('Meetup', 'database/json');
        $singleFile = $path ?? $modulePath.'/events.json';
        $directory = $modulePath.'/events';

        $files = app('files'); // Resolve the filesystem instance
        $log = app('log'); // Resolve the logger instance

        // Try single file first, then directory
        if ($files->exists($singleFile)) {
            return $this->importFromSingleFile($singleFile, $locale, $files);
        }

        if ($files->exists($directory)) {
            return $this->importFromDirectory($directory, $locale, $files, $log);
        }

        $log->warning('ImportEventsFromJsonAction: no events file found', [
            'single_file' => $singleFile,
            'directory' => $directory,
        ]);

        return 0;
    }

    /**
     * Import from single events.json file.
     */
    protected function importFromSingleFile(string $path, string $locale, Filesystem $files): int
    {
        /** @var array<string, mixed> $payload */
        $payload = json_decode($files->get($path), true, 512, JSON_THROW_ON_ERROR);

        $events = [];
        // Handle both {"events": [...]} and [...] formats
        if (isset($payload['events']) && is_array($payload['events'])) {
            $events = $payload['events'];
        }
        if (empty($events) && is_array($payload) && ! empty($payload)) {
            // Plain array format: [{...}, {...}]
            $events = $payload;
        }

        /** @var array<array<string, mixed>> $events */
        return $this->processEvents($events, $locale);
    }

    /**
     * Import from individual JSON files in events directory.
     */
    protected function importFromDirectory(string $directory, string $locale, Filesystem $files, LoggerInterface $log): int
    {
        $filesList = $files->files($directory);
        $count = 0;

        foreach ($filesList as $file) {
            if ($file->getExtension() !== 'json') {
                continue;
            }

            try {
                /** @var array<string, mixed> $data */
                $data = json_decode($files->get($file->getPathname()), true, 512, JSON_THROW_ON_ERROR);
                $this->processSingleEvent($data, $locale);
                $count++;
            } catch (\Exception $e) {
                $log->warning('ImportEventsFromJsonAction: failed to import file', [
                    'file' => $file->getFilename(),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $count;
    }

    /**
     * Process multiple events.
     *
     * @param  array<array<string, mixed>>  $events
     */
    protected function processEvents(array $events, string $locale): int
    {
        $count = 0;
        foreach ($events as $item) {
            if (is_array($item)) {
                /** @var array<string, mixed> $item */
                $this->processSingleEvent($item, $locale);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Process a single event from array data.
     *
     * Crea l'evento se manca (match su titolo + inizio + luogo); se c'è già aggiorna solo i campi descrittivi.
     * Su un evento esistente non tocca mai `attendees_count` (lo tengono allineato le iscrizioni reali), `slug` (URL già
     * condivisi) né `status` (la pubblicazione la decide l'organizzatore). Lo stato del JSON (`upcoming`, `completed`…)
     * descrive l'evento (`event_status`), non la pubblicazione: un evento nuovo diventa `published`, o `draft`/`pending` se
     * il JSON lo dice esplicitamente.
     *
     * @param  array<string, mixed>  $item
     *
     * @see Modules/Meetup/docs/event-seeding.md
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    protected function processSingleEvent(array $item, string $locale): Event
    {
        $start = $this->parseStart($item);
        $end = $this->parseEnd($item, $start);

        $statusValue = $item['status'] ?? 'upcoming';
        $status = is_string($statusValue) ? strtolower($statusValue) : 'upcoming';
        $eventStatus = match ($status) {
            'completed' => EventStatus::COMPLETED,
            'cancelled' => EventStatus::CANCELLED,
            'postponed' => EventStatus::POSTPONED,
            'rescheduled' => EventStatus::RESCHEDULED,
            default => EventStatus::SCHEDULED,
        };

        $event = Event::query()->firstOrNew([
            'title' => $item['title'] ?? null,
            'start_date' => $start,
            'location' => $item['location'] ?? null,
        ]);

        $event->fill([
            'description' => $item['description'] ?? null,
            'in_language' => $item['in_language'] ?? $locale,
            'end_date' => $end,
            'duration' => $this->duration($start, $end),
            'event_status' => $eventStatus,
            'event_attendance_mode' => $this->parseAttendanceMode(is_string($item['event_attendance_mode'] ?? null) ? $item['event_attendance_mode'] : null),
            'max_attendees' => $this->integerValue($item['max_attendees'] ?? $item['attendees_max'] ?? 0) ?: 30,
            'url' => $item['url'] ?? null,
            'cover_image' => $item['image'] ?? null,
            'offers' => $this->parseOffers($this->normalizeOffers($item['offers'] ?? null)),
            'meta_data' => [
                'organizer' => $item['organizer'] ?? null,
                'schema_original' => $item,
            ],
        ]);

        if (! $event->exists) {
            $event->fill([
                // Il booted() del modello rende lo slug unico (Event::uniqueSlug).
                'slug' => Str::slug($this->stringValue($item['title'] ?? null, 'event')),
                'status' => in_array($status, ['draft', 'pending'], true) ? $status : 'published',
                'attendees_count' => $this->integerValue($item['attendees_count'] ?? $item['attendees_current'] ?? 0),
            ]);
            // Importato dal pannello: l'evento e' di chi lo importa, altrimenti non lo vedrebbe nella sua lista.
            $userId = app('auth')->id();
            if (\is_string($userId) || \is_int($userId)) {
                $event->organizer_id = (string) $userId;
            }
        }

        $event->save();

        return $event;
    }

    /**
     * Parse start date from item array.
     *
     * @param  array<string, mixed>  $item
     */
    private function parseStart(array $item): Carbon
    {
        // ISO 8601 format (Schema.org)
        $startDateVal = $item['start_date'] ?? null;
        if (! empty($startDateVal) && is_string($startDateVal)) {
            return $this->parseIsoDate($startDateVal);
        }

        // Legacy format: separate date and time
        $date = $this->stringValue($item['date'] ?? null, date('Y-m-d'));
        $timeRange = $this->stringValue($item['time'] ?? null, '00:00');
        $splitParts = preg_split('/\s*-\s*/', $timeRange);
        [$startTime] = array_pad($splitParts, 1, '00:00');
        $startTime = is_string($startTime) ? $startTime : '00:00';

        return Carbon::parse(trim($date.' '.$startTime));
    }

    /**
     * Parse end date from item array.
     *
     * @param  array<string, mixed>  $item
     */
    private function parseEnd(array $item, Carbon $start): Carbon
    {
        // ISO 8601 format (Schema.org)
        $endDateVal = $item['end_date'] ?? null;
        if (! empty($endDateVal) && is_string($endDateVal)) {
            return $this->parseIsoDate($endDateVal);
        }

        // Legacy format: separate date and time
        $date = $this->stringValue($item['date'] ?? null, date('Y-m-d'));
        $timeRange = $this->stringValue($item['time'] ?? null, '');
        $parts = preg_split('/\s*-\s*/', $timeRange);
        $endTime = $parts[1] ?? null;
        $endTime = is_string($endTime) ? $endTime : null;

        return $endTime ? Carbon::parse(trim($date.' '.$endTime)) : $start;
    }

    /**
     * Parse ISO 8601 date string.
     */
    private function parseIsoDate(string $date): Carbon
    {
        try {
            return Carbon::parse($date);
        } catch (\Exception $e) {
            return Carbon::now();
        }
    }

    private function stringValue(mixed $value, string $default): string
    {
        return is_string($value) ? $value : $default;
    }

    private function integerValue(mixed $value): int
    {
        if (is_int($value)) {
            return $value;
        }

        return is_string($value) && is_numeric($value) ? (int) $value : 0;
    }

    /**
     * Calculate duration in ISO 8601 format.
     */
    private function duration(Carbon $start, Carbon $end): ?string
    {
        if ($end->lessThanOrEqualTo($start)) {
            return null;
        }

        $minutes = $start->diffInMinutes($end);

        return sprintf('PT%dM', $minutes);
    }

    /**
     * Parse attendance mode to enum.
     */
    private function parseAttendanceMode(?string $mode): EventAttendanceMode
    {
        return match (strtolower($mode ?? '')) {
            'online' => EventAttendanceMode::ONLINE,
            'mixed' => EventAttendanceMode::MIXED,
            default => EventAttendanceMode::OFFLINE,
        };
    }

    /**
     * Normalize offers from mixed to array.
     *
     *
     * @return array<string, mixed>|null
     */
    private function normalizeOffers(mixed $offers): ?array
    {
        if (! is_array($offers)) {
            return null;
        }

        /** @var array<string, mixed> $offers */
        return $offers;
    }

    /**
     * Parse offers array for Schema.org Event.
     *
     * @param  array<string, mixed>|null  $offers
     * @return array<string, mixed>|null
     */
    private function parseOffers(?array $offers): ?array
    {
        if (empty($offers)) {
            return null;
        }

        return [
            'price' => $offers['price'] ?? '0',
            'priceCurrency' => $offers['priceCurrency'] ?? 'EUR',
            'availability' => $offers['availability'] ?? null,
        ];
    }
}
