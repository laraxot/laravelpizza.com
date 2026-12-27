<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\PerformerResource\Pages;

use Modules\Meetup\Filament\Resources\Pages\CreateEventCatalogRecord;
use Modules\Meetup\Filament\Resources\PerformerResource;

/**
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class CreatePerformer extends CreateEventCatalogRecord
{
    protected static string $resource = PerformerResource::class;
}
