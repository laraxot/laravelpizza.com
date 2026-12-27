<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources\OutreachContactResource\Pages;

use Modules\Seo\Filament\Resources\OutreachContactResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

class CreateOutreachContact extends XotBaseCreateRecord
{
    protected static string $resource = OutreachContactResource::class;
}
