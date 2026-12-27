<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\Meetup\Contracts\EventCatalogItemContract;
use Modules\UI\Filament\Actions\Table\TableLayoutToggleTableAction;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

/**
 * Tabella comune di relatori, sponsor e sedi (il catalogo degli organizzatori), allineata alla lista eventi: filtri in
 * un menu a tendina, azioni dopo le colonne con la matita sulla riga e "Elimina" nel menu "⋮", conferma che dice da
 * quanti eventi sparira' la voce, eliminazione multipla autorizzata record per record, stato vuoto con "Nuovo".
 * Le sottoclassi dichiarano colonne, filtri propri e icona dello stato vuoto.
 *
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
abstract class EventCatalogTable extends XotBaseResourceTable
{
    /**
     * File di lingua della resource, dal nome del modello (`performer`, `sponsor`, `venue`): menu, titoli, stato vuoto,
     * pulsante "Nuovo", conferma di eliminazione. Lo usano anche le pagine di creazione e modifica.
     *
     * @param  class-string  $modelClass
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public static function translationFileFor(string $modelClass): string
    {
        return Str::snake(class_basename($modelClass));
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    protected function getTranslationFile(): string
    {
        return self::translationFileFor(static::getModelClass());
    }

    abstract protected function getEmptyStateIcon(): string;

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    public function table(Table $table): Table
    {
        $file = $this->getTranslationFile();

        return parent::table($table)
            ->emptyStateIcon($this->getEmptyStateIcon())
            ->emptyStateHeading((string) __('meetup::'.$file.'.empty_state.heading'))
            ->emptyStateDescription((string) __('meetup::'.$file.'.empty_state.description'));
    }

    /**
     * "Usato in eventi": per trovare le voci da riusare o quelle mai collegate.
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    protected function inUseFilter(): TernaryFilter
    {
        return TernaryFilter::make('in_use')
            ->queries(
                true: static fn (Builder $query): Builder => $query->has('events'),
                false: static fn (Builder $query): Builder => $query->doesntHave('events'),
            );
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    protected function getTableFiltersLayout(): FiltersLayout
    {
        return FiltersLayout::Dropdown;
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    protected function getTableRecordActionsPosition(): RecordActionsPosition
    {
        return RecordActionsPosition::AfterColumns;
    }

    /**
     * @return array<string, CreateAction>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    protected function getTableEmptyStateActions(): array
    {
        $resource = static::getResource();

        return [
            'create' => CreateAction::make()
                ->label((string) __('meetup::'.$this->getTranslationFile().'.actions.create.label'))
                ->icon('heroicon-o-plus')
                ->url(static fn (): string => $resource::getUrl('create')),
        ];
    }

    /**
     * Matita grigia sulla riga, "Elimina" nel menu "⋮". "Elimina" compare solo se EventPolicy/MeetupCatalogPolicy lo
     * consente (non per una voce usata da eventi di altri organizzatori).
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    #[Override]
    public function getTableActions(): array
    {
        $file = $this->getTranslationFile();

        return static::groupSecondaryRecordActions([
            'edit' => EditAction::make()->iconButton(),
            'delete' => self::configureDeleteAction(DeleteAction::make(), $file),
        ]);
    }

    /**
     * "Elimina" (riga e pagina di modifica): la conferma dice da quanti eventi sparira' la voce.
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public static function configureDeleteAction(DeleteAction $action, string $file): DeleteAction
    {
        return $action->modalDescription(static function (Model $record) use ($file): string {
            $count = self::eventsCount($record);

            return (string) trans_choice('meetup::'.$file.'.delete_confirmation', $count, ['count' => $count]);
        });
    }

    /**
     * @return array<string, DeleteBulkAction>
     *
     * @see Modules/Meetup/docs/back-office-authorization.md
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make()
                ->requiresConfirmation()
                ->authorizeIndividualRecords('delete'),
        ];
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public function getDefaultTableSortColumn(): ?string
    {
        return 'name';
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    public function getDefaultTableSortDirection(): ?string
    {
        return 'asc';
    }

    /**
     * Il pulsante "Nuovo" e' gia' nell'intestazione della pagina: qui resta solo il cambio vista (tabella o schede).
     *
     * @return array<string, TableLayoutToggleTableAction>
     *
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    #[Override]
    public function getTableHeaderActions(): array
    {
        return [
            'layout' => TableLayoutToggleTableAction::make('layout'),
        ];
    }

    /**
     * @see Modules/Meetup/docs/back-office-catalog.md
     */
    private static function eventsCount(Model $record): int
    {
        return $record instanceof EventCatalogItemContract ? $record->events()->count() : 0;
    }
}
