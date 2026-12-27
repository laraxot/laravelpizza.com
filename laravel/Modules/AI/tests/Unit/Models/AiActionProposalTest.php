<?php

declare(strict_types=1);

namespace Modules\AI\Tests\Unit\Models;

use Modules\AI\Enums\AiActionProposalStatusEnum;
use Modules\AI\Models\AiActionProposal;
use Modules\AI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('ai action proposal casts attributes', function (): void {
    $casts = (new AiActionProposal)->getCasts();

    Assert::assertSame('array', $casts['payload']);
    Assert::assertSame('array', $casts['result']);
    Assert::assertSame('datetime', $casts['confirmed_at']);
    Assert::assertSame('datetime', $casts['executed_at']);
    Assert::assertSame(AiActionProposalStatusEnum::class, $casts['status']);
});

test('ai action proposal status values stored in the database never change', function (): void {
    // I valori sono salvati in ai_action_proposals.status: aggiungerne si puo', cambiarli rompe i dati.
    Assert::assertSame(
        ['pending', 'cancelled', 'confirmed', 'executed', 'failed'],
        array_map(static fn (AiActionProposalStatusEnum $status): string => $status->value, AiActionProposalStatusEnum::cases()),
    );
});
