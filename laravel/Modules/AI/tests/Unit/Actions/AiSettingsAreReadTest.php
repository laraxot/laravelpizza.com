<?php

declare(strict_types=1);

namespace Modules\AI\Tests\Unit\Actions;

use Illuminate\Support\Facades\Http;
use Modules\AI\Actions\MakeAIRequestAction;
use Modules\AI\Tests\Support\FakeTenantAiConfig;
use Modules\AI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * I lettori delle impostazioni AI passano da AIConfigData::make() (file del tenant), non da config():
 * qui si pilota il file tenant finto e si guarda cosa parte verso le API.
 */

describe('MakeAIRequestAction reads the tenant settings', function (): void {
    test('_it_stops_after_the_number_of_attempts_saved_for_the_tenant', function (): void {
        FakeTenantAiConfig::bind(['retry_attempts' => 1]);
        Http::fake(['*' => Http::response('boom', 500)]);

        $message = null;
        try {
            (new MakeAIRequestAction)->execute('prompt', 'classification');
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        Assert::assertSame('AI API request failed after 1 attempts', $message);
        Http::assertSentCount(1);
    })->group('AI-REQUEST-INV-3');
});
