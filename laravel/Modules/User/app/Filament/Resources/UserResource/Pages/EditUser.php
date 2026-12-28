<?php

declare(strict_types=1);
/**
 * @see https://github.com/ryangjchandler/filament-user-resource/blob/main/src/resources/UserResource/Pages/EditUser.php
 * Pagina di modifica utente per Filament.
 */

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Filament\Actions\DeleteAction;
use Illuminate\Support\Facades\Hash;
use Modules\User\Actions\Audit\LogUserAdministrationAction;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\User\Filament\Resources\UserResource;
use Modules\User\Filament\Resources\UserResource\Actions\VerifyEmailAction;
use Modules\User\Filament\Resources\UserResource\Concerns\AuditsUserRoles;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Webmozart\Assert\Assert;

/**
 * Pagina per la modifica degli utenti con particolare gestione della password.
 *
 * @see Modules/User/docs/user-administration-security.md
 */
class EditUser extends XotBaseEditRecord
{
    use AuditsUserRoles;

    protected static string $resource = UserResource::class;

    /** @var list<string> ruoli prima del salvataggio, solo per la richiesta in corso */
    private array $rolesBeforeSave = [];

    /**
     * Prima della validazione: subito dopo Filament salva le relazioni, e i ruoli di partenza sarebbero persi.
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    protected function beforeValidate(): void
    {
        $user = $this->getRecord();
        $this->rolesBeforeSave = $user instanceof UserContract ? $this->roleNamesOf($user) : [];
    }

    /**
     * Registra campi e ruoli cambiati; con una password nuova o l'account disattivato chiude anche token e "ricordami".
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    protected function afterSave(): void
    {
        $user = $this->getRecord();
        if (! $user instanceof UserContract) {
            return;
        }

        $fields = array_values(array_diff(array_keys($user->getChanges()), ['updated_at', 'updated_by', 'remember_token']));
        $log = app(LogUserAdministrationAction::class);
        if (in_array('password', $fields, true)) {
            $log->execute($user, 'password_changed');
        }
        if (in_array('is_active', $fields, true)) {
            $log->execute($user, $user->getAttribute('is_active') ? 'reactivated' : 'deactivated');
        }
        $others = array_values(array_diff($fields, ['password', 'is_active']));
        if ($others !== []) {
            $log->execute($user, 'updated', ['fields' => $others]);
        }
        $this->logRoleChanges($user, $this->rolesBeforeSave);

        if (in_array('password', $fields, true) || (in_array('is_active', $fields, true) && ! $user->getAttribute('is_active'))) {
            app(RevokeUserAccessAction::class)->execute($user);
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // PHPStan Level 10: $data is already typed as array, no need for assertion
        if (! array_key_exists('new_password', $data) || ! filled($data['new_password'])) {
            return $data;
        }

        // Verifichiamo che record sia un'istanza valida di User
        Assert::notNull($this->record);
        Assert::isInstanceOf($this->record, UserContract::class);

        // Gestione sicura del tipo di password per evitare errori di cast
        $newPassword = $data['new_password'];

        // Verifichiamo il tipo e convertiamo in modo sicuro
        if (! is_string($newPassword)) {
            if (! is_scalar($newPassword)) {
                throw new \InvalidArgumentException('La password deve essere una stringa');
            }
            $newPassword = (string) $newPassword;
        }

        $this->record->update(['password' => Hash::make($newPassword)]);

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            'verify_email' => VerifyEmailAction::make(),
            'delete' => DeleteAction::make()->before(static function (UserContract $record): void {
                app(LogUserAdministrationAction::class)->execute($record, 'deleted');
            }),
        ];
    }
}
