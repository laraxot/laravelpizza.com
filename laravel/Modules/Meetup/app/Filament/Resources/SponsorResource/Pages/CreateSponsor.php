<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\SponsorResource\Pages;

use Modules\Meetup\Filament\Resources\Pages\CreateEventCatalogRecord;
use Modules\Meetup\Filament\Resources\SponsorResource;

/**
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class CreateSponsor extends CreateEventCatalogRecord
{
    protected static string $resource = SponsorResource::class;
}
