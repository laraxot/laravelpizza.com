<?php

declare(strict_types=1);

use Modules\Tenant\Actions\Config\GetTenantFilePathAction;
use Modules\Tenant\Actions\Config\SaveTenantConfigAction;
use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Tenant\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Un test che salva una config del tenant non riscrive il file versionato in config/<tenant>/: scrive una copia sotto
 * storage, e la rilettura passa dalla copia. Prima la suite di Xot lasciava metatag.php modificato in git.
 *
 * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
 */
it('saves tenant config into an isolated copy and reads it back from there', function (): void {
    $tenant = app(GetTenantNameAction::class)->execute();
    $tracked = base_path('config/'.$tenant.'/metatag.php');
    $before = is_file($tracked) ? file_get_contents($tracked) : null;

    app(SaveTenantConfigAction::class)->execute('metatag', ['isolation_probe' => 'from-test']);

    $written = app(GetTenantFilePathAction::class)->execute('metatag.php');

    expect($written)->toStartWith(storage_path('framework/testing/tenant-config/'))
        ->and(require $written)->toHaveKey('isolation_probe', 'from-test')
        ->and(is_file($tracked) ? file_get_contents($tracked) : null)->toBe($before);

    if ($before !== null) {
        // il merge parte dal file reale: le chiavi versionate restano nella copia
        /** @var array<string, mixed> $real */
        $real = require $tracked;
        expect(array_keys(require $written))->toContain(...array_keys($real));
    }
});

it('returns the tracked file for writes outside tests', function (): void {
    $tenant = app(GetTenantNameAction::class)->execute();
    app()->detectEnvironment(static fn (): string => 'production');

    try {
        expect(app(GetTenantFilePathAction::class)->executeForWrite('metatag.php'))
            ->toBe(base_path('config/'.$tenant.'/metatag.php'));
    } finally {
        app()->detectEnvironment(static fn (): string => 'testing');
    }
});
