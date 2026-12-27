<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class)->group('architecture', 'issue-93');

/**
 * Guardia per il percorso canonico delle viste Blade Xot.
 *
 * Le viste vivono solo in `resources/views` (namespace `xot::`). Il vecchio `app/Resources/views` conteneva quattro
 * copie identiche di file gia' presenti nel percorso canonico e nessuno lo registrava: rimosso in #621, non torna.
 *
 * @see Modules/Xot/docs/architecture/canonical-blade-view-path.md
 */
it('tiene le viste solo in resources/views', function (): void {
    $moduleRoot = base_path('Modules/Xot');

    Assert::assertDirectoryExists($moduleRoot.'/resources/views');
    Assert::assertFileExists($moduleRoot.'/resources/views/index.blade.php');
    Assert::assertDirectoryDoesNotExist($moduleRoot.'/app/Resources/views');
});
