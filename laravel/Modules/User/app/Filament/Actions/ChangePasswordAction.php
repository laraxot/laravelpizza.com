<?php

declare(strict_types=1);
/**
 * @see https://coderflex.com/blog/create-advanced-filters-with-filament
 */

namespace Modules\User\Filament\Actions;

use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Modules\User\Actions\Audit\LogUserAdministrationAction;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\User\Datas\PasswordData;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Actions\XotBaseAction;

/**
 * Cambio password di un altro utente dal back office.
 *
 * @see Modules/User/docs/user-administration-security.md
 */
final class ChangePasswordAction extends XotBaseAction
{
    protected function setUp(): void
    {
        parent::setUp();
        // Etichetta esplicita: translateLabel() ricavava "Change password" dal nome tecnico, anche in italiano.
        $this->label(static fn (): string => (string) __('user::user.actions.change_password'))
            ->tooltip(static fn (): string => (string) __('user::user.actions.change_password'))
            ->icon('heroicon-o-key')
            ->authorize('update')
            ->requiresConfirmation()
            ->modalHeading(__('user::password.actions.change_password.modal.heading'))
            ->modalDescription(__('user::password.actions.change_password.modal.description'))
            ->action(function (UserContract $record, array $data): void {
                // Le Action non autorizzano da sole: BaseUserPolicy::update nega il super-admin a chi non lo e'.
                Gate::authorize('update', $record);

                $newPassword = is_string($data['new_password'] ?? null) ? $data['new_password'] : '';

                $record->update([
                    'password' => Hash::make($newPassword),
                ]);
                // Come dopo un reset: chi era entrato con la password vecchia resta fuori.
                app(RevokeUserAccessAction::class)->execute($record);
                app(LogUserAdministrationAction::class)->execute($record, 'password_changed');
                Notification::make()
                    ->success()
                    ->title(__('user::notifications.password_changed_successfully.title'))
                    ->body(__('user::notifications.password_changed_successfully.message'))
                    ->send();
            })
            ->schema(function (): array {
                return [
                    PasswordData::make()->getPasswordFormComponent('new_password'),
                    TextInput::make('new_password_confirmation')
                        ->password()
                        ->placeholder(__('user::fields.confirm_password.placeholder'))
                        ->rule(
                            'required',
                            static fn (Get $get): bool => (bool) $get('new_password')
                        )
                        ->same('new_password'),
                ];
            });
    }

    public static function getDefaultName(): string
    {
        return 'changePassword';
    }
}
