<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Modules\Job\Filament\Widgets\ScheduleStatusWidget;
use Modules\Job\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('ScheduleStatusWidget espone solo comandi schedule in whitelist', function (): void {
    $kernel = Mockery::mock(Kernel::class);
    $kernel->shouldReceive('call')->never();
    app()->instance(Kernel::class, $kernel);

    // Il widget è riservato al super-admin: senza, il metodo risponde 403 prima di guardare il comando.
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole(Role::query()->firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));
    test()->actingAs($superAdmin);

    $widget = new ScheduleStatusWidget;
    Assert::assertContains('schedule:list', $widget->getAllowedCommands());
    $widget->artisan('migrate:fresh');
    Assert::assertSame('', $widget->out);
});
