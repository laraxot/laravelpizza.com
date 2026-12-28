<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Filament\Resources\ExtraResource\Pages;

use Filament\Resources\Pages\EditRecord;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ExtraResource;

/** Pagina di test: XotBaseResource::getPages() la deduce dal nome della resource. */
class EditExtra extends EditRecord
{
    protected static string $resource = ExtraResource::class;
}
