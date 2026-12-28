<?php

declare(strict_types=1);

use Modules\Meetup\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Installazione da zero di chi contribuisce: `.env.example` cosi' com'e' deve bastare, senza un server MySQL.
 * Prima `connections.user` era fissa su MySQL (audit P-01) e `php artisan migrate` si fermava alla prima tabella utenti.
 * Doc: Modules/Tenant/docs/database-config-standard.md
 */

/** @return array<string, mixed> `connections` di config/database.php letto con quel DB_CONNECTION */
function databaseConnectionsFor(string $driver): array
{
    $previous = [$_SERVER['DB_CONNECTION'] ?? null, $_ENV['DB_CONNECTION'] ?? null];
    $_SERVER['DB_CONNECTION'] = $_ENV['DB_CONNECTION'] = $driver;

    try {
        /** @var array{connections: array<string, mixed>} $config */
        $config = require base_path('config/database.php');

        return $config['connections'];
    } finally {
        [$server, $env] = $previous;
        if ($server === null) {
            unset($_SERVER['DB_CONNECTION']);
        } else {
            $_SERVER['DB_CONNECTION'] = $server;
        }
        if ($env === null) {
            unset($_ENV['DB_CONNECTION']);
        } else {
            $_ENV['DB_CONNECTION'] = $env;
        }
    }
}

test('with sqlite the user connection comes from the tenant and never points to mysql', function (): void {
    expect(databaseConnectionsFor('sqlite'))->not->toHaveKey('user')
        ->and(databaseConnectionsFor('mysql'))->toHaveKey('user');

    /** @var array{connections: array<string, array<string, mixed>>} $tenant */
    $tenant = require base_path('config/local/laravelpizza/database.php');
    expect($tenant['connections']['user_sqlite']['driver'])->toBe('sqlite');
});

test('the example environment selects the laravelpizza tenant on sqlite', function (): void {
    $example = file_get_contents(base_path('.env.example'));

    expect($example)->toContain("\nAPP_URL=http://laravelpizza.local\n")
        ->and($example)->toContain("\nDB_CONNECTION=sqlite\n");
});
