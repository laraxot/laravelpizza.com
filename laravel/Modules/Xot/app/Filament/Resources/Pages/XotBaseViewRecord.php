<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Resources\Pages\ViewRecord as FilamentViewRecord;
use Filament\Resources\Resource;
use Modules\Xot\Filament\Links\RecordAnchor;

abstract class XotBaseViewRecord extends FilamentViewRecord
{
    use HasFiltersForm;

    /**
     * "Indietro" verso la riga dell'elenco e "Modifica" se la risorsa ha la pagina di modifica (prima dalla scheda non
     * si poteva passare alla modifica senza tornare all'elenco).
     *
     * @return array<string, Action|ActionGroup>
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    protected function getHeaderActions(): array
    {
        $edit = static::resourceHasPage('edit')
            ? ['edit' => EditAction::make()->icon('heroicon-o-pencil-square')]
            : [];

        return [
            'back' => Action::make('back')
                // Filament non ha una traduzione per il ritorno all'elenco: la chiave filament-panels::...back.label
                // compariva grezza sulla pagina. `xot::buttons.back` e' tradotta in it/en/de.
                ->label(__('xot::buttons.back'))
                ->color('gray')
                ->icon('heroicon-o-arrow-left')
                ->url(function (): string {
                    $record = $this->getRecord();
                    $returnTo = request()->query(RecordAnchor::RETURN_TO_PARAMETER);
                    $key = $record->getKey();

                    if (! is_string($returnTo) || (! is_int($key) && ! is_string($key))) {
                        return $this->getResourceUrl();
                    }

                    $returnTo = RecordAnchor::resolveReturnTo($returnTo, $key);

                    return $returnTo ?? $this->getResourceUrl();
                }),
            ...$edit,
        ];
    }

    /**
     * Se la risorsa registra la pagina `$name` (view, edit…): il pulsante relativo compare solo se porta da qualche parte.
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    protected static function resourceHasPage(string $name): bool
    {
        $resource = static::getResource();

        return is_subclass_of($resource, Resource::class) && array_key_exists($name, $resource::getPages());
    }
}
