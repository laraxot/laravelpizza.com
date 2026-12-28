<?php

declare(strict_types=1);

namespace Modules\AI\Contracts;

interface HostResolverContract
{
    /**
     * @return list<string> IPv4/IPv6 addresses
     */
    public function resolve(string $host): array;
}
