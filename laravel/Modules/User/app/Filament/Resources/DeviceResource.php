<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Modules\User\Enums\UserNavigationGroup;
use Modules\User\Models\Device;
use Modules\Xot\Filament\Resources\XotBaseResource;

class DeviceResource extends XotBaseResource
{
    /**
     * @see Modules/User/docs/admin-panel-navigation.md
     */
    public static function getNavigationGroup(): UserNavigationGroup
    {
        return UserNavigationGroup::Access;
    }

    protected static ?string $model = Device::class;
}
