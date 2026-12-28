<?php

declare(strict_types=1);

namespace Modules\Seo\Models;

use Modules\Xot\Models\XotBaseModel;

abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'seo';
}
