<?php

declare(strict_types=1);

namespace Modules\AI\Tests\Unit\Agent;

use Modules\AI\Neuron\Agents\XotBaseAgent;

final class TestXotAgent extends XotBaseAgent
{
    protected function instructions(): string
    {
        return 'test';
    }
}
