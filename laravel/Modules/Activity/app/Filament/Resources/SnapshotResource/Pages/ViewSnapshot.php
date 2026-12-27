<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Resources\SnapshotResource\Pages;

use Modules\Activity\Filament\Resources\SnapshotResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;

/**
 * Scheda in sola lettura: il registro non si modifica (vedi SnapshotResource::canEdit()).
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
class ViewSnapshot extends XotBaseViewRecord
{
    protected static string $resource = SnapshotResource::class;
}
