<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Filament\Resources\ExtraResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ExtraResource;

/** Pagina di test: XotBaseResource::getPages() la deduce dal nome della resource. */
class CreateExtra extends CreateRecord
{
    protected static string $resource = ExtraResource::class;
}
