<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources\OutreachContactResource\Pages;

use Modules\Seo\Filament\Resources\OutreachContactResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;

class EditOutreachContact extends XotBaseEditRecord
{
    protected static string $resource = OutreachContactResource::class;
}
