<?php

declare(strict_types=1);

namespace Modules\AI\Contracts;

/**
 * Single HTTP GET pinned to an already validated IP address. Never follows redirects.
 */
interface HttpTransportContract
{
    /**
     * @return array{status: int, headers: array<string, string>, body: string, seconds: float} header keys lowercased
     */
    public function get(string $url, string $host, int $port, string $ip, int $maxBytes, int $timeout, string $userAgent): array;
}
