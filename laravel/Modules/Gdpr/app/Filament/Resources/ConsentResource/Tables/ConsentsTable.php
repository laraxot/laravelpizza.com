<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\ConsentResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Tabella della lista consensi: trattamento, soggetto e date.
 *
 * Le colonne vivono qui e non nella list page: Xot costruisce la tabella dalla classe *Table.
 *
 * @see Modules/Gdpr/docs/manuals/manuale-utente.md
 */
class ConsentsTable extends XotBaseResourceTable
{
    /**
     * Consensi: trattamento, soggetto, tipo, quando è stato dato ed eventualmente revocato.
     *
     * @return array<int|string, Column>
     *
     * @see Modules/Gdpr/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->searchable()->sortable(),
            'treatment.name' => TextColumn::make('treatment.name')->weight('medium')->searchable()->placeholder('—'),
            'subject_id' => TextColumn::make('subject_id')->limit(13)->copyable()->searchable(),
            'type' => TextColumn::make('type')->badge()->color('gray')->placeholder('—')->toggleable(),
            'accepted_at' => TextColumn::make('accepted_at')->dateTime()->sortable()->placeholder('—'),
            'revoked_at' => TextColumn::make('revoked_at')->dateTime()->sortable()->placeholder('—')->color('danger'),
            // Niente indirizzo IP nella lista: minimizzazione dei dati, l'IP resta nel record (scelta, non dimenticanza).
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
