<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobBatchResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Job\Filament\Resources\JobBatchResource\Tables\JobBatchesTable;
use Modules\Job\Models\JobBatch;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda di un lotto: stato come badge, avanzamento, date (vuote = «—»), id dei job falliti.
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class JobBatchInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<int|string, Component>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name'),
            'status' => TextEntry::make('status')
                ->state(static fn (JobBatch $record): string => $record->getStatus())
                ->formatStateUsing(static fn (string $state): string => JobBatchesTable::statusLabel($state))
                ->color(static fn (string $state): string => JobBatchesTable::STATUS_COLORS[$state] ?? 'gray')
                ->badge(),
            'progress' => TextEntry::make('progress')
                ->state(static fn (JobBatch $record): string => $record->processedJobs().' / '.$record->total_jobs.' ('.$record->progress().'%)'),
            'failed_jobs' => TextEntry::make('failed_jobs'),
            'created_at' => TextEntry::make('created_at')->dateTime(),
            'finished_at' => TextEntry::make('finished_at')->dateTime()->placeholder('—'),
            'cancelled_at' => TextEntry::make('cancelled_at')->dateTime()->placeholder('—'),
            'id' => TextEntry::make('id')->copyable(),
            'failed_job_ids' => TextEntry::make('failed_job_ids')->placeholder('—')->columnSpanFull(),
        ];
    }
}
