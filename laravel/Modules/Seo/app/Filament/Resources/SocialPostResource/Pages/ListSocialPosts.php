<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources\SocialPostResource\Pages;

use Modules\Seo\Filament\Resources\SocialPostResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListSocialPosts extends XotBaseListRecords
{
    protected static string $resource = SocialPostResource::class;
}
