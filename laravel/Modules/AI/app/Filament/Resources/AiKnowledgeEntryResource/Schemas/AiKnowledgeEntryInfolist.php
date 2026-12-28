<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiKnowledgeEntryResource\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda in sola lettura di una voce della base di conoscenza: gli stessi campi del form (AiKnowledgeEntryForm).
 * Mancava, e `FilamentSchemasTablesStructureTest` la richiede a ogni Resource concreta.
 *
 * @see Modules/AI/docs/README.md
 */
class AiKnowledgeEntryInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'collection' => TextEntry::make('collection'),
            'is_active' => IconEntry::make('is_active')->boolean(),
            'question' => TextEntry::make('question')->columnSpanFull(),
            'answer' => TextEntry::make('answer')->columnSpanFull(),
            'tags' => TextEntry::make('tags')->badge()->columnSpanFull(),
            'created_at' => TextEntry::make('created_at')->dateTime(),
            'updated_at' => TextEntry::make('updated_at')->dateTime(),
        ];
    }
}
