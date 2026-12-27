<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Filament\Resources\ExtraResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ExtraResource;

/** Pagina di test: XotBaseResource::getPages() la deduce dal nome della resource. */
class ViewExtra extends ViewRecord
{
    protected static string $resource = ExtraResource::class;
}
