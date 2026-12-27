<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\StoredEventResource\Pages;

use Modules\Activity\Filament\Resources\StoredEventResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;

/**
 * Scheda in sola lettura: il registro non si modifica (vedi StoredEventResource::canEdit()).
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class ViewStoredEvent extends XotBaseViewRecord
{
    protected static string $resource = StoredEventResource::class;
}
