<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\SnapshotResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Activity\Filament\Support\JsonPreview;
use Modules\Activity\Models\Snapshot;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda di uno snapshot: aggregato, versione, data e stato salvato. Prima elencava campi che la tabella non ha
 * (`model_type`, `created_by_type`…).
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class SnapshotInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<int|string, Component>
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getInfolistSchema(): array
    {
        return [
            'aggregate_uuid' => TextEntry::make('aggregate_uuid')->copyable(),
            'aggregate_version' => TextEntry::make('aggregate_version')->numeric(),
            'created_at' => TextEntry::make('created_at')->dateTime()->placeholder('—'),
            'state' => TextEntry::make('state')
                ->state(static fn (Snapshot $record): string => JsonPreview::html($record->getAttribute('state')))
                ->html()
                ->columnSpanFull(),
        ];
    }
}
