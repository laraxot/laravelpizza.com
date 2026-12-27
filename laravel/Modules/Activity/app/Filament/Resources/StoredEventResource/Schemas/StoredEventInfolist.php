<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\StoredEventResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Activity\Filament\Support\JsonPreview;
use Modules\Activity\Models\StoredEvent;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda di un evento archiviato: classe, aggregato e versione, poi i dati dell'evento e i metadati in JSON leggibile.
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class StoredEventInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<int|string, Component>
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getInfolistSchema(): array
    {
        return [
            'event_section' => Section::make('event_section')
                ->schema([
                    TextEntry::make('event_class')->copyable()->columnSpan(2),
                    TextEntry::make('aggregate_uuid')->copyable()->placeholder('—'),
                    TextEntry::make('aggregate_version')->numeric(),
                    TextEntry::make('event_version')->numeric(),
                    TextEntry::make('created_at')->dateTime()->placeholder('—'),
                ])
                ->columns(3)
                ->columnSpanFull(),
            'event_properties' => TextEntry::make('event_properties')
                ->state(static fn (StoredEvent $record): string => JsonPreview::html($record->getAttribute('event_properties')))
                ->html()
                ->columnSpanFull(),
            'meta_data' => TextEntry::make('meta_data')
                ->state(static fn (StoredEvent $record): string => JsonPreview::html($record->getAttribute('meta_data')))
                ->html()
                ->columnSpanFull(),
        ];
    }
}
