<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord as FilamentEditRecord;
use Filament\Resources\Resource;
use Filament\Support\Components\Component;
use Filament\Support\Facades\FilamentView;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Js;
use Modules\Xot\Filament\Links\RecordAnchor;
use Modules\Xot\Filament\Traits\TransTrait;

abstract class XotBaseEditRecord extends FilamentEditRecord
{
    use TransTrait;

    protected function getRecordReturnUrl(string $fallback): string
    {
        $returnTo = request()->query(RecordAnchor::RETURN_TO_PARAMETER);
        $returnTo = is_string($returnTo) ? $returnTo : RecordAnchor::previousWithinResource($this->previousUrl, static::getResource()::getUrl('index'));
        $record = $this->getRecord();
        $key = $record->getKey();

        if (! is_int($key) && ! is_string($key)) {
            return $fallback;
        }

        $returnTo = RecordAnchor::resolveReturnTo($returnTo, $key);

        return $returnTo ?? $fallback;
    }

    protected function getRedirectUrl(): ?string
    {
        $fallback = parent::getRedirectUrl();

        return $fallback === null ? null : $this->getRecordReturnUrl($fallback);
    }

    /**
     * Annulla riporta alla riga di partenza dell'elenco (`#record-N`), come il salvataggio.
     *
     * Filament usa `history.back()`, che riapre la lista senza ancora: senza un ritorno valido
     * (accesso diretto) il comportamento resta quello di Filament.
     */
    protected function getCancelFormAction(): Action
    {
        $action = parent::getCancelFormAction();
        $fallback = $this->previousUrl ?? $this->getResourceUrl();
        $url = $this->getRecordReturnUrl($fallback);

        if ($url === $fallback) {
            return $action;
        }

        return $action->alpineClickHandler(
            FilamentView::hasSpaMode($url)
                ? 'Livewire.navigate('.Js::from($url).')'
                : 'window.location.href = '.Js::from($url),
        );
    }

    public static function getNavigationLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function getNavigationIcon(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function canDelete(Model $record): bool
    {
        $resource = static::getResource();

        $result = $resource::canDelete($record);

        return is_bool($result) ? $result : false;
    }

    public static function canForceDelete(Model $record): bool
    {
        $resource = static::getResource();

        $result = $resource::canForceDelete($record);

        return is_bool($result) ? $result : false;
    }

    public static function canRestore(Model $record): bool
    {
        $resource = static::getResource();

        $result = $resource::canRestore($record);

        return is_bool($result) ? $result : false;
    }

    /**
     * Get the form schema.
     *
     * @return array<int, Component>
     */
    protected function getFormSchema(): array
    {
        return [];
    }

    /**
     * "Visualizza" se la risorsa ha la scheda; "Elimina" nel menu "⋮" invece del pulsante rosso in cima alla pagina,
     * dove era l'azione più evidente del modulo di modifica.
     *
     * @return array<string, Action|ActionGroup>
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    protected function getHeaderActions(): array
    {
        $view = static::resourceHasPage('view')
            ? ['view' => ViewAction::make()->color('gray')->icon('heroicon-o-eye')]
            : [];

        return [
            ...$view,
            'more' => ActionGroup::make([
                DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->visible(fn (Model $record) => static::canDelete($record)),
            ])
                ->icon('heroicon-m-ellipsis-vertical')
                ->label((string) __('xot::actions.more'))
                ->tooltip((string) __('xot::actions.more'))
                ->color('gray')
                ->iconButton(),
            /*
            'forceDelete' => Actions\ForceDeleteAction::make()
                ->icon('heroicon-o-trash')
                ->visible(fn(Model $record) => static::canForceDelete($record)),
            'restore' => Actions\RestoreAction::make()
                ->icon('heroicon-o-trash')
                ->visible(fn(Model $record) => static::canRestore($record)),
            // ...
            */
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
