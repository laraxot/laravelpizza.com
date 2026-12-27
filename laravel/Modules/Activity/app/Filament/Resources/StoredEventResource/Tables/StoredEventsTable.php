<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\StoredEventResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Activity\Filament\Support\JsonPreview;
use Modules\Activity\Models\StoredEvent;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Eventi archiviati: nome breve dell'evento (classe completa nel tooltip), aggregato, versione e data; i dati
 * dell'evento in JSON compatto si attivano dal selettore delle colonne e si leggono per intero nella scheda.
 *
 * Prima i dati passavano da una vista `chiave=valore` che andava in 500 con un valore annidato.
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class StoredEventsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<StoredEvent>
     */
    protected static string $model = StoredEvent::class;

    /**
     * @return array<string, Column>
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
            'event_class' => TextColumn::make('event_class')
                ->formatStateUsing(static fn (?string $state): string => class_basename((string) $state))
                ->tooltip(static fn (?string $state): ?string => $state)
                ->weight('medium')
                ->searchable()
                ->sortable(),
            'aggregate_uuid' => TextColumn::make('aggregate_uuid')->limit(13)->copyable()->searchable()->placeholder('—'),
            'aggregate_version' => TextColumn::make('aggregate_version')->numeric()->sortable(),
            'event_version' => TextColumn::make('event_version')->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'event_properties' => TextColumn::make('event_properties')
                ->state(static fn (StoredEvent $record): string => JsonPreview::inline($record->getAttribute('event_properties')))
                ->limit(80)
                ->wrap()
                ->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
        ];
    }
}
