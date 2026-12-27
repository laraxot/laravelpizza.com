<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\VenueResource\Pages;

use Modules\Meetup\Filament\Resources\Pages\EditEventCatalogRecord;
use Modules\Meetup\Filament\Resources\VenueResource;

/**
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class EditVenue extends EditEventCatalogRecord
{
    protected static string $resource = VenueResource::class;
}
