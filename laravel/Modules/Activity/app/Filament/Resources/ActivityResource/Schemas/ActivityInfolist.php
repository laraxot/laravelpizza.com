<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\ActivityResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Activity\Filament\Support\ActivityEventColor;
use Modules\Activity\Filament\Support\JsonPreview;
use Modules\Activity\Models\Activity;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda di una voce del registro attività: cosa è successo, su quale record, chi l'ha fatto e i valori registrati.
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class ActivityInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getInfolistSchema(): array
    {
        return [
            'event_section' => Section::make('event_section')
                ->schema([
                    TextEntry::make('description'),
                    TextEntry::make('event')->badge()->color(static fn (?string $state): string => ActivityEventColor::for($state)),
                    TextEntry::make('log_name')->badge()->color('gray'),
                    TextEntry::make('created_at')->dateTime(),
                ])
                ->columns(4)
                ->columnSpanFull(),
            'subject_section' => Section::make('subject_section')
                ->schema([
                    TextEntry::make('subject_type')->placeholder('—'),
                    TextEntry::make('subject_id')->placeholder('—')->copyable(),
                    TextEntry::make('causer_type')->placeholder('—'),
                    TextEntry::make('causer_id')->placeholder('—')->copyable(),
                    TextEntry::make('batch_uuid')->placeholder('—')->copyable(),
                ])
                ->columns(2)
                ->columnSpanFull(),
            'properties' => TextEntry::make('properties')
                ->state(static fn (Activity $record): string => JsonPreview::html($record->properties))
                ->html()
                ->columnSpanFull(),
        ];
    }
}
