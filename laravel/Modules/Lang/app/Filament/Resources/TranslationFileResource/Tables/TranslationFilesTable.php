<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Resources\TranslationFileResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Modules\Lang\Filament\Actions\LocaleSwitcherRefresh;
use Modules\Lang\Models\TranslationFile;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class TranslationFilesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<TranslationFile>
     */
    protected static string $model = TranslationFile::class;

    /**
     * @return array<string, Action|ActionGroup>
     */
    public function getTableHeaderActions(): array
    {
        $parentActions = parent::getTableHeaderActions();

        // Assicurarsi che tutte le azioni abbiano chiavi stringa
        /** @var array<string, Action|ActionGroup> $actions */
        $actions = [
            'locale_switcher' => LocaleSwitcherRefresh::make('lang'),
        ];

        // Aggiungere le azioni parent con chiavi stringa
        foreach ($parentActions as $key => $action) {
            $actions['parent_'.(is_string($key) ? $key : ((string) $key))] = $action;
        }

        return $actions;
    }

    /**
     * Modulo (badge) e nome del file al posto della chiave grezza `xot::yes_no_enum`, che resta dal selettore delle
     * colonne insieme al percorso; filtro per modulo.
     *
     * @return array<string, Column>
     *
     * @see Modules/Lang/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'module' => TextColumn::make('module')
                ->state(static fn (TranslationFile $record): string => Str::before($record->key ?? '', '::'))
                ->badge()
                ->color('gray'),
            'name' => TextColumn::make('name')->searchable()->sortable()->weight('medium'),
            'key' => TextColumn::make('key')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'path' => TextColumn::make('path')->searchable()->sortable()->wrap()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     *
     * @see Modules/Lang/docs/admin-panel-pages.md
     */
    public function getTableFilters(): array
    {
        return [
            'module' => SelectFilter::make('module')
                ->options(static fn (): array => self::moduleOptions())
                ->query(static fn (Builder $query, array $data): Builder => is_string($data['value'] ?? null) && $data['value'] !== ''
                    ? $query->where('key', 'like', $data['value'].'::%')
                    : $query),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function moduleOptions(): array
    {
        $modules = [];
        foreach (TranslationFile::query()->pluck('key') as $key) {
            if (! is_string($key)) {
                continue;
            }
            $module = Str::before($key, '::');
            $modules[$module] = $module;
        }
        ksort($modules);

        return $modules;
    }
}
