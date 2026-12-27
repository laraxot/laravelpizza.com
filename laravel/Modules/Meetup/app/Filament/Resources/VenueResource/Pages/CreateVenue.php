<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\VenueResource\Pages;

use Modules\Meetup\Filament\Resources\Pages\CreateEventCatalogRecord;
use Modules\Meetup\Filament\Resources\VenueResource;

/**
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class CreateVenue extends CreateEventCatalogRecord
{
    protected static string $resource = VenueResource::class;
}
