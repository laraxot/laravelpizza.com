<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ExportBulkAction;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Modules\User\Actions\Audit\LogUserAdministrationAction;
use Modules\User\Actions\User\SetUserActiveAction;
use Modules\User\Filament\Actions\ChangePasswordAction;
use Modules\User\Filament\Resources\UserResource;
use Modules\Xot\Contracts\UserContract;

class UsersTable extends BaseUsersTable
{
    protected static ?string $resource = UserResource::class;

    /**
     * Azioni condivise: la verifica email viene dalla base, quelle di gestione
     * password/disattivazione appartengono alla tabella utenti concreta.
     * Sulla riga resta la matita; vedi, verifica email, password e disattiva vanno nel menu "⋮" (prima erano cinque
     * icone, con "Disattiva" come pulsante rosso pieno con l'icona del cestino).
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/User/docs/admin-panel-navigation.md
     * @see Modules/User/docs/user-administration-security.md
     */
    public function getTableActions(): array
    {
        $actions = static::groupSecondaryRecordActions([
            ...parent::getTableActions(),
            'change_password' => ChangePasswordAction::make(),
            'deactivate' => Action::make('deactivate')
                ->label((string) __('user::user_admin.deactivate'))
                ->tooltip((string) __('user::user_admin.deactivate_tooltip'))
                ->color('danger')
                ->icon('heroicon-o-no-symbol')
                ->authorize('delete')
                ->visible(static fn (UserContract $record): bool => $record->getAttribute('is_active') !== false)
                ->requiresConfirmation()
                ->modalHeading((string) __('user::user_admin.deactivate_heading'))
                ->modalDescription((string) __('user::user_admin.deactivate_description'))
                ->successNotificationTitle((string) __('user::user_admin.deactivated'))
                ->action(static function (UserContract $record, Action $action): void {
                    // Stessa regola dell'eliminazione: BaseUserPolicy::delete vieta se stessi e i super-admin.
                    Gate::authorize('delete', $record);
                    // Prima chiamava delete(): BaseUser non usa SoftDeletes, quindi "Disattiva" cancellava l'utente per sempre.
                    app(SetUserActiveAction::class)->execute($record, false);
                    $action->success();
                }),
            'reactivate' => Action::make('reactivate')
                ->label((string) __('user::user_admin.reactivate'))
                ->tooltip((string) __('user::user_admin.reactivate_tooltip'))
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->authorize('update')
                ->visible(static fn (UserContract $record): bool => $record->getAttribute('is_active') === false)
                ->requiresConfirmation()
                ->successNotificationTitle((string) __('user::user_admin.reactivated'))
                ->action(static function (UserContract $record, Action $action): void {
                    Gate::authorize('update', $record);
                    app(SetUserActiveAction::class)->execute($record, true);
                    $action->success();
                }),
        ]);

        // "Elimina" arriva dalla tabella base: qui si aggiunge solo la traccia nel registro attivita'.
        $more = $actions['more'] ?? null;
        foreach ($more instanceof ActionGroup ? $more->getActions() : [] as $action) {
            if ($action instanceof DeleteAction) {
                $action->before(static function (UserContract $record): void {
                    app(LogUserAdministrationAction::class)->execute($record, 'deleted');
                });
            }
        }

        return $actions;
    }

    /**
     * @return array<string, BulkAction>
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    public function getTableBulkActions(): array
    {
        return [
            // Eliminazione definitiva: ogni record passa da BaseUserPolicy::delete e finisce nel registro attivita'.
            'delete' => DeleteBulkAction::make()
                ->authorizeIndividualRecords('delete')
                ->using(static function (Collection $records): void {
                    foreach ($records as $record) {
                        if ($record instanceof UserContract) {
                            app(LogUserAdministrationAction::class)->execute($record, 'deleted');
                            $record->delete();
                        }
                    }
                }),
            'export' => ExportBulkAction::make(),
        ];
    }
}
