<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\MediaResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Number;
use Modules\Media\Filament\Resources\MediaResource;
use Modules\Media\Models\Media;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Webmozart\Assert\Assert;

use function is_string;

class MediaTable extends XotBaseResourceTable
{
    /**
     * Media: nome, tipo, collezione, dimensione leggibile («1,1 MB»), a chi appartiene; disco, ordine, id del modello
     * dal selettore delle colonne (prima 11 colonne a vista e la dimensione in byte).
     *
     * @see Modules/Media/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->sortable(),
            'name' => TextColumn::make('name')->searchable()->sortable()->weight('medium'),
            'file_name' => TextColumn::make('file_name')->searchable()->sortable()->toggleable(),
            'mime_type' => TextColumn::make('mime_type')->badge()->color('gray')->searchable()->sortable(),
            'collection_name' => TextColumn::make('collection_name')->searchable()->sortable(),
            'disk' => TextColumn::make('disk')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'size' => TextColumn::make('size')->formatStateUsing(static fn (mixed $state): string => is_numeric($state) ? Number::fileSize((int) $state, precision: 1) : '—')->sortable(),
            'order_column' => TextColumn::make('order_column')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'model_type' => TextColumn::make('model_type')->formatStateUsing(static fn (?string $state): string => class_basename((string) $state))->tooltip(static fn (?string $state): ?string => $state)->searchable()->sortable(),
            'model_id' => TextColumn::make('model_id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'collection_name' => SelectFilter::make('collection_name')->options(
                self::getDistinctOptions('collection_name'),
            ),
            'mime_type' => SelectFilter::make('mime_type')->options(
                self::getDistinctOptions('mime_type'),
            ),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function getDistinctOptions(string $column): array
    {
        $options = [];
        foreach (Media::query()->distinct()->pluck($column) as $value) {
            // mime_type e' nullable: i valori non stringa non sono opzioni valide del filtro
            if (is_string($value)) {
                $options[$value] = $value;
            }
        }

        return $options;
    }

    /**
     * @return array<string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make(),
            'view_attachment' => Action::make('view_attachment')
                ->icon('heroicon-s-eye')
                ->color('gray')
                ->url(static fn (Media $record): string => $record->getUrl())
                ->openUrlInNewTab(true),
            'delete' => DeleteAction::make()->requiresConfirmation(),
            'download' => Action::make('download_attachment')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->action(static function (Media $record): BinaryFileResponse {
                    $filePath = $record->getPath();
                    Assert::string($filePath, 'getPath must return string');
                    Assert::string($record->file_name, 'file_name must be string');

                    return response()->download($filePath, $record->file_name);
                }),
            'convert' => Action::make('convert')
                ->icon('media-convert')
                ->color('gray')
                ->url(static function (Media $record): string {
                    Assert::string($res = MediaResource::getUrl('convert', ['record' => $record]));

                    return $res;
                })
                ->openUrlInNewTab(true),
        ];
    }
}
