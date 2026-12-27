<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\EventResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Tabella del registro eventi privacy.
 *
 * Mostra solo identificativi, azione e date: IP e payload restano fuori dalla lista
 * (minimizzazione dei dati; il dettaglio resta nel record).
 *
 * @see Modules/Gdpr/docs/manuals/manuale-utente.md
 */
class EventsTable extends XotBaseResourceTable
{
    /**
     * Eventi privacy: azione (badge), trattamento, soggetto, quando; consenso e IP dal selettore delle colonne.
     *
     * @return array<int|string, Column>
     *
     * @see Modules/Gdpr/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->searchable()->sortable(),
            'action' => TextColumn::make('action')->badge()->color('gray')->searchable()->sortable(),
            'treatment_id' => TextColumn::make('treatment_id')->limit(13)->toggleable(),
            'subject_id' => TextColumn::make('subject_id')->limit(13)->copyable()->searchable(),
            'consent_id' => TextColumn::make('consent_id')->limit(13)->toggleable(isToggledHiddenByDefault: true),
            // Niente indirizzo IP nella lista: minimizzazione dei dati, l'IP resta nel record (scelta, non dimenticanza).
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
