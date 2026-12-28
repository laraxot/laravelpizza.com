<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Pages;

use Modules\User\Actions\Audit\LogUserAdministrationAction;
use Modules\User\Filament\Resources\UserResource;
use Modules\User\Filament\Resources\UserResource\Concerns\AuditsUserRoles;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

/**
 * @see Modules/User/docs/user-administration-security.md
 */
class CreateUser extends XotBaseCreateRecord
{
    use AuditsUserRoles;

    protected static string $resource = UserResource::class;

    /**
     * A password set here by an admin is provisional: `is_otp = true` makes
     * `PasswordExpiryMiddleware` force a change on the new user's first login
     * (same mechanism `SendOtpByUserAction` uses for OTP mail).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (filled($data['password'] ?? null)) {
            $data['is_otp'] = true;
        }

        if (blank($data['name'] ?? null) && filled($data['email'] ?? null)) {
            $data['name'] = $data['email'];
        }

        return $data;
    }

    /**
     * Filament chiama l'hook dopo aver salvato anche i ruoli.
     *
     * @see Modules/User/docs/user-administration-security.md
     */
    protected function afterCreate(): void
    {
        $user = $this->getRecord();
        if ($user instanceof UserContract) {
            app(LogUserAdministrationAction::class)->execute($user, 'created', ['roles' => $this->roleNamesOf($user)]);
        }
    }
}
