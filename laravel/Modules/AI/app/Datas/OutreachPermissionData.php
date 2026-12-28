<?php

declare(strict_types=1);

namespace Modules\AI\Datas;

/** Answer of the outreach gate: whether one channel may reach a prospect now, and why. */
final readonly class OutreachPermissionData
{
    public function __construct(
        public bool $permitted,
        public string $reason,
        public ?string $basis = null,
    ) {}

    public static function deny(string $reason): self
    {
        return new self(false, $reason);
    }

    public static function allow(string $reason, ?string $basis = null): self
    {
        return new self(true, $reason, $basis);
    }
}
