<?php

declare(strict_types=1);

namespace Modules\Meetup\Filament\Resources\PerformerResource\Pages;

use Modules\Meetup\Filament\Resources\Pages\EditEventCatalogRecord;
use Modules\Meetup\Filament\Resources\PerformerResource;

/**
 * @see Modules/Meetup/docs/back-office-catalog.md
 */
class EditPerformer extends EditEventCatalogRecord
{
    protected static string $resource = PerformerResource::class;
}
