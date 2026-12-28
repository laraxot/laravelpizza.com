<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

final readonly class PublicPageData
{
    public function __construct(
        public string $requestedUrl,
        public string $finalUrl,
        public int $status,
        public string $contentType,
        public string $html,
        public float $seconds,
        public int $bytes,
    ) {}
}
