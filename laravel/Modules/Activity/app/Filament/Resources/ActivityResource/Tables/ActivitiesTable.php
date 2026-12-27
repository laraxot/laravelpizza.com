<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\ActivityResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Str;
use Modules\Activity\Filament\Support\ActivityEventColor;
use Modules\Activity\Filament\Support\JsonPreview;
use Modules\Activity\Models\Activity;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Registro attività: cosa (descrizione ed evento colorato), su cosa (record), chi e quando. Il resto (tipi e id
 * grezzi, proprietà, batch) si attiva dal selettore delle colonne; filtri per registro ed evento.
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class ActivitiesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Activity>
     */
    protected static string $model = Activity::class;

    /**
     * @return array<string, Column>
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
            'description' => TextColumn::make('description')->searchable()->wrap()->limit(80)->weight('medium'),
            'event' => TextColumn::make('event')
                ->badge()
                ->color(static fn (?string $state): string => ActivityEventColor::for($state))
                ->sortable(),
            'subject' => TextColumn::make('subject')
                ->state(static fn (Activity $record): ?string => self::morphLabel($record->subject_type, $record->subject_id))
                ->placeholder('—'),
            'causer' => TextColumn::make('causer')
                ->state(static fn (Activity $record): ?string => self::morphLabel($record->causer_type, $record->causer_id))
                ->placeholder('—'),
            'log_name' => TextColumn::make('log_name')->badge()->color('gray')->searchable()->sortable(),
            'created_at' => TextColumn::make('created_at')->toggleable()->dateTime()->sortable(),
            'subject_type' => TextColumn::make('subject_type')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'subject_id' => TextColumn::make('subject_id')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'causer_type' => TextColumn::make('causer_type')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'causer_id' => TextColumn::make('causer_id')->searchable()->toggleable(isToggledHiddenByDefault: true),
            'properties' => TextColumn::make('properties')
                ->state(static fn (Activity $record): string => JsonPreview::inline($record->properties))
                ->limit(100)
                ->wrap()
                ->toggleable(isToggledHiddenByDefault: true),
            'batch_uuid' => TextColumn::make('batch_uuid')->limit(30)->copyable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getTableFilters(): array
    {
        return [
            'event' => SelectFilter::make('event')
                ->options(static fn (): array => self::distinctValues('event')),
            'log_name' => SelectFilter::make('log_name')
                ->options(static fn (): array => self::distinctValues('log_name')),
        ];
    }

    /**
     * Più recenti in cima.
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public function getDefaultTableSortColumn(): ?string
    {
        return 'created_at';
    }

    /**
     * «Event #12» al posto di `Modules\Meetup\Models\Event` + `12` in due colonne.
     */
    private static function morphLabel(?string $type, int|string|null $id): ?string
    {
        if ($type === null || $type === '') {
            return null;
        }

        return Str::headline(class_basename($type)).($id === null || $id === '' ? '' : ' #'.$id);
    }

    /**
     * @return array<string, string>
     */
    private static function distinctValues(string $column): array
    {
        /** @var array<string, string> $values */
        $values = Activity::query()
            ->whereNotNull($column)
            ->distinct()
            ->orderBy($column)
            ->limit(100)
            ->pluck($column, $column)
            ->all();

        return $values;
    }
}
