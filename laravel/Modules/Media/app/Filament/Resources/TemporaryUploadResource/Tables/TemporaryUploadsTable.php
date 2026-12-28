<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\TemporaryUploadResource\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Number;
use Modules\Media\Models\TemporaryUpload;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Caricamenti temporanei: file (tipo sotto), dimensione leggibile, stato come badge tradotto, quando; sessione, utente
 * e id dal selettore delle colonne. Azioni di riga e filtri con i default di XotBase.
 *
 * @see Modules/Media/docs/admin-panel-pages.md
 */
class TemporaryUploadsTable extends XotBaseResourceTable
{
    /** Stato del caricamento => colore del badge. */
    private const array STATUS_COLORS = [
        'uploading' => 'warning',
        'completed' => 'success',
        'failed' => 'danger',
    ];

    /**
     * Prima: tipo MIME e byte grezzi come colonne a parte, stato `uploading` non tradotto.
     *
     * @return array<string, Column>
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'file_name' => TextColumn::make('file_name')
                ->description(static fn (TemporaryUpload $record): string => (string) $record->mime_type)
                ->weight('medium')
                ->searchable()
                ->placeholder('—'),
            'file_size' => TextColumn::make('file_size')
                ->formatStateUsing(static fn (?int $state): string => $state === null ? '—' : (string) Number::fileSize($state, 1))
                ->placeholder('—')
                ->sortable(),
            'status' => TextColumn::make('status')
                ->formatStateUsing(static fn (?string $state): string => self::statusLabel((string) $state))
                ->color(static fn (?string $state): string => self::STATUS_COLORS[(string) $state] ?? 'gray')
                ->badge(),
            'created_at' => TextColumn::make('created_at')
                ->dateTime()
                ->description(static fn (TemporaryUpload $record): string => $record->created_at?->diffForHumans() ?? '')
                ->sortable(),
            'mime_type' => TextColumn::make('mime_type')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            'session_id' => TextColumn::make('session_id')->limit(12)->copyable()->toggleable(isToggledHiddenByDefault: true),
            'user_id' => TextColumn::make('user_id')->placeholder('—')->limit(12)->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->searchable()->sortable(),
        ];
    }

    /**
     * @return array<string, SelectFilter>
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    public function getTableFilters(): array
    {
        return [
            // La tabella temporary_uploads non ha una colonna "folder" (il filtro precedente dava errore 500):
            // si filtra per stato dell'upload, con le etichette tradotte.
            'status' => SelectFilter::make('status')->options(
                static fn (): array => TemporaryUpload::query()->distinct()->whereNotNull('status')->pluck('status', 'status')
                    ->map(static fn (mixed $status): string => self::statusLabel(is_string($status) ? $status : ''))
                    ->all(),
            ),
        ];
    }

    /**
     * @return array<string, DeleteBulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /**
     * Stato vuoto: i caricamenti temporanei nascono dai campi di upload e si cancellano da soli.
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateIcon('heroicon-o-arrow-up-tray')
            ->emptyStateHeading((string) __('media::temporary_upload.empty_state.heading'))
            ->emptyStateDescription((string) __('media::temporary_upload.empty_state.description'));
    }

    private static function statusLabel(string $status): string
    {
        $label = __('media::temporary_upload.status_values.'.$status);

        return is_string($label) && $label !== 'media::temporary_upload.status_values.'.$status ? $label : $status;
    }
}
