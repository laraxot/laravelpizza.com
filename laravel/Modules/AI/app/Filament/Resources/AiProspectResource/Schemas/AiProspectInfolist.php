<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiProspectResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Scheda di un prospect (pagina ViewAiProspect): gli stessi campi del form (AiProspectForm). Senza, la pagina di
 * dettaglio non aveva uno schema proprio; `FilamentSchemasTablesStructureTest` la richiede a ogni Resource concreta.
 *
 * @see Modules/AI/docs/README.md
 */
class AiProspectInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'section' => Section::make()
                ->schema([
                    'name' => TextEntry::make('name'),
                    'status' => TextEntry::make('status')->badge(),
                    'domain' => TextEntry::make('domain'),
                    'website' => TextEntry::make('website')->url(static fn (?string $state): ?string => $state),
                    'source' => TextEntry::make('source')->badge(),
                    'source_url' => TextEntry::make('source_url')->url(static fn (?string $state): ?string => $state),
                    'source_at' => TextEntry::make('source_at')->dateTime(),
                    'city' => TextEntry::make('city'),
                    'region' => TextEntry::make('region'),
                    'country_code' => TextEntry::make('country_code'),
                    'industry' => TextEntry::make('industry'),
                    'phone' => TextEntry::make('phone'),
                    'summary' => TextEntry::make('summary')->columnSpanFull(),
                ])
                ->columns(2),
        ];
    }
}
