<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\MediaConvertResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Modules\Media\Actions\Video\ConvertVideoByMediaConvertAction;
use Modules\Media\Datas\ConvertData;
use Modules\Media\Models\MediaConvert;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Spatie\QueueableAction\ActionJob;

use function app;
use function dispatch;

/**
 * Conversioni video: formato, codec, risoluzione e avanzamento a vista; "Converti" nel menu "⋮".
 *
 * Prima mostrava solo id e date e i filtri elencavano anche i valori vuoti: un'opzione con etichetta `null` mandava
 * l'elenco in 500 (`Select::isOptionDisabled(): null given`).
 *
 * @see Modules/Media/docs/admin-panel-pages.md
 */
class MediaConvertsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
            'media_id' => TextColumn::make('media_id')->numeric()->sortable(),
            'format' => TextColumn::make('format')->badge()->color('gray')->placeholder('—')->sortable(),
            'codec_video' => TextColumn::make('codec_video')->placeholder('—'),
            'codec_audio' => TextColumn::make('codec_audio')->placeholder('—'),
            'resolution' => TextColumn::make('resolution')
                ->state(static fn (MediaConvert $record): ?string => $record->width !== null && $record->height !== null ? $record->width.'×'.$record->height : null)
                ->placeholder('—'),
            'percentage' => TextColumn::make('percentage')
                ->numeric(decimalPlaces: 0)
                ->suffix(' %')
                ->placeholder('—')
                ->sortable(),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * Filtri sui valori presenti, senza i vuoti.
     *
     * @return array<string, BaseFilter>
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    public function getTableFilters(): array
    {
        return [
            'format' => SelectFilter::make('format')->options(static fn (): array => self::distinctValues('format')),
            'codec_video' => SelectFilter::make('codec_video')->options(static fn (): array => self::distinctValues('codec_video')),
            'codec_audio' => SelectFilter::make('codec_audio')->options(static fn (): array => self::distinctValues('codec_audio')),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function distinctValues(string $column): array
    {
        /** @var array<string, string> $values */
        $values = MediaConvert::query()
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column, $column)
            ->all();

        return $values;
    }

    /**
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    public function getTableActions(): array
    {
        return static::groupSecondaryRecordActions([
            'view' => ViewAction::make()->iconButton(),
            'edit' => EditAction::make()->iconButton(),
            'convert' => Action::make('convert')->icon('heroicon-o-arrow-path')->action(function (MediaConvert $record): void {
                $record->update(['percentage' => 0]);
                $data = ConvertData::from([
                    'file' => $record->file,
                    'disk' => $record->disk,
                ]);
                // `QueueableAction::onQueue()` restituisce una classe anonima non tipizzata:
                // PHPStan la vede `mixed` e ogni chiamata su di essa e' un errore. Il job
                // che quel proxy costruisce e' pubblico, quindi lo si accoda direttamente.
                dispatch(new ActionJob(app(ConvertVideoByMediaConvertAction::class), [$data, $record]));
            }),
        ], ['view', 'edit']);
    }

    /**
     * @return array<string, BulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }
}
