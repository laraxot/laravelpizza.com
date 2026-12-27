<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobManagerResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Job\Filament\Resources\JobManagerResource\Tables\JobManagersTable;
use Modules\Job\Models\JobManager;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda di un'esecuzione: esito come badge (prima `failed` = 0/1), durata, errore per intero.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobManagerInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name')->columnSpanFull(),
            'status' => TextEntry::make('status')
                ->state(static fn (JobManager $record): string => $record->status)
                ->formatStateUsing(static fn (string $state): string => JobManagersTable::statusLabel($state))
                ->color(static fn (string $state): string => JobManagersTable::STATUS_BADGES[$state][0] ?? 'gray')
                ->badge(),
            'queue' => TextEntry::make('queue')->placeholder('—'),
            'started_at' => TextEntry::make('started_at')->dateTime()->placeholder('—'),
            'finished_at' => TextEntry::make('finished_at')->dateTime()->placeholder('—'),
            'duration' => TextEntry::make('duration')
                ->state(static fn (JobManager $record): ?string => JobManagersTable::formatDuration($record->getDurationInSeconds()))
                ->placeholder('—'),
            'attempt' => TextEntry::make('attempt'),
            'progress' => TextEntry::make('progress')->suffix('%')->placeholder('—'),
            'job_id' => TextEntry::make('job_id')->copyable(),
            'exception_message' => TextEntry::make('exception_message')->color('danger')->placeholder('—')->columnSpanFull(),
        ];
    }
}
