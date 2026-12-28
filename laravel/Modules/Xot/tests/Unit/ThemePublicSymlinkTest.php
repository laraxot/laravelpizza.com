<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit;

use Modules\Xot\Tests\TestCase;
use Symfony\Component\Process\Process;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\json_decode;
use function Safe\readlink;

uses(TestCase::class);

/**
 * Asset di temi e moduli nella document root, solo tramite symlink RELATIVI (mai copie):
 *   public_html/themes/<Tema>   -> ../../laravel/Themes/<Tema>/public    (php artisan xot:theme-link)
 *   public_html/assets/<modulo> -> ../../laravel/Modules/<Modulo>/public (php artisan xot:module-link)
 * Due politiche ammesse, una per progetto: link creati in ogni installazione e ignorati (riga `<nome>` o `/<nome>` nel
 * .gitignore), oppure link versionati (nessuna riga per il link). In entrambe la riga `<nome>/` ignora la CARTELLA reale:
 * una copia al posto del link non finisce mai nel repository. Prima il test imponeva la prima politica anche ai progetti
 * che versionano i link per scelta (CLAUDE.md di laravelpizza, guardie in Modules/Meetup/tests), e falliva.
 * Un link non ancora creato (checkout nuovo, CI) fa saltare il test, non fallire.
 * SSoT: laravel/Modules/Xot/docs/wiki/rules/theme-public-symlink.md
 */
function themePublicSymlinkRepoRoot(): string
{
    return dirname(__DIR__, 5);
}

/**
 * @return array<string, array{0: string|null, 1: string|null}> nome nel docroot => [nome, cartella public sorgente]
 */
function publicAssetLinks(string $docrootDir, string $sourceGlob, bool $lowercase): array
{
    $links = [];
    foreach (glob(themePublicSymlinkRepoRoot().'/laravel/'.$sourceGlob, GLOB_ONLYDIR) as $dir) {
        if (! is_string($dir)) {
            continue;
        }
        $name = basename(dirname($dir));
        $linkName = $lowercase ? strtolower($name) : $name;
        $links[$docrootDir.'/'.$linkName] = [$linkName, $name];
    }

    // Pest non accetta dataset vuoti: senza temi o moduli con public/ (layout diverso da laravel/) si salta.
    return $links === [] ? ['nessuna cartella public trovata' => [null, null]] : $links;
}

it('ogni tema con build ha il symlink relativo in public_html/themes', function (?string $link, ?string $theme): void {
    if ($link === null || $theme === null) {
        $this->markTestSkipped('Nessun tema con public/ sotto laravel/Themes.');
    }
    $path = themePublicSymlinkRepoRoot().'/public_html/themes/'.$link;
    if (! file_exists($path) && ! is_link($path)) {
        $this->markTestSkipped('Link non ancora creato: php artisan xot:theme-link');
    }

    expect(is_link($path))->toBeTrue('public_html/themes/'.$link.' deve essere un symlink, non una copia')
        ->and(readlink($path))->toBe('../../laravel/Themes/'.$theme.'/public')
        ->and(is_file($path.'/manifest.json'))->toBeTrue('manifest Vite non raggiungibile da '.$path);
})->with(publicAssetLinks('themes', 'Themes/*/public', false));

it('ogni modulo con public/ ha il symlink relativo in public_html/assets', function (?string $link, ?string $module): void {
    if ($link === null || $module === null) {
        $this->markTestSkipped('Nessun modulo con public/ sotto laravel/Modules.');
    }
    $path = themePublicSymlinkRepoRoot().'/public_html/assets/'.$link;
    if (! file_exists($path) && ! is_link($path)) {
        $this->markTestSkipped('Link non ancora creato: php artisan xot:module-link');
    }

    expect(is_link($path))->toBeTrue('public_html/assets/'.$link.' deve essere un symlink, non una copia')
        ->and(readlink($path))->toBe('../../laravel/Modules/'.$module.'/public');
})->with(publicAssetLinks('assets', 'Modules/*/public', true));

it('i .gitignore del docroot escludono la cartella reale di ogni link', function (string $docrootDir, string $sourceGlob, bool $lowercase): void {
    $gitignore = themePublicSymlinkRepoRoot().'/public_html/'.$docrootDir.'/.gitignore';
    if (! is_file($gitignore)) {
        $this->markTestSkipped('public_html/'.$docrootDir.'/.gitignore assente (layout diverso dal repo base)');
    }
    $lines = array_map('trim', explode("\n", file_get_contents($gitignore)));

    foreach (publicAssetLinks($docrootDir, $sourceGlob, $lowercase) as [$link]) {
        if ($link === null) {
            continue;
        }
        expect($lines)->toContain($link.'/');
    }
})->with([
    'temi' => ['themes', 'Themes/*/public', false],
    'moduli' => ['assets', 'Modules/*/public', true],
]);

it('public_html non contiene file di sviluppo o diagnostica', function (string $file): void {
    expect(file_exists(themePublicSymlinkRepoRoot().'/public_html/'.$file))->toBeFalse();
})->with([
    'hot del dev server Vite' => ['hot'],
    'phpinfo esposto' => ['info.php'],
]);

it('nessun tema conserva uno script npm copy che copia', function (?string $link, ?string $theme): void {
    if ($theme === null) {
        $this->markTestSkipped('Nessun tema con public/ sotto laravel/Themes.');
    }
    $packageJson = themePublicSymlinkRepoRoot().'/laravel/Themes/'.$theme.'/package.json';
    if (! is_file($packageJson)) {
        $this->markTestSkipped('Il tema '.$theme.' non ha package.json.');
    }

    /** @var array{scripts?: array<string, string>} $package */
    $package = json_decode(file_get_contents($packageJson), true, flags: JSON_THROW_ON_ERROR);
    $copy = $package['scripts']['copy'] ?? null;

    // Ammesso solo come promemoria che non fa nulla (`echo ...`): chi digita `npm run copy` per abitudine legge che
    // non serve, invece di un errore. Qualsiasi altra cosa copierebbe la build al posto del symlink.
    expect($copy === null || str_starts_with(trim($copy), 'echo '))->toBeTrue('lo script copy del tema '.$theme.' copia: '.$copy);
})->with(publicAssetLinks('themes', 'Themes/*/public', false));

it('il repo base non versiona copie in public_html/assets e public_html/themes', function (): void {
    $repoRoot = themePublicSymlinkRepoRoot();
    if (! is_dir($repoRoot.'/.git') && ! is_file($repoRoot.'/.git')) {
        $this->markTestSkipped('Repository git non disponibile in questo ambiente.');
    }

    $process = new Process(['git', 'ls-files', '--', 'public_html/assets', 'public_html/themes'], $repoRoot);
    $process->run();
    if (! $process->isSuccessful()) {
        $this->markTestSkipped('git ls-files non eseguibile: '.$process->getErrorOutput());
    }

    $tracked = array_values(array_filter(explode("\n", trim($process->getOutput()))));

    // Issue #264: mai copie versionate. Nel repo base solo i .gitignore e, se il progetto li versiona, i symlink.
    foreach ($tracked as $path) {
        if (basename($path) === '.gitignore') {
            continue;
        }
        expect(is_link($repoRoot.'/'.$path))->toBeTrue($path.' e\' versionato ma non e\' un symlink (copia o file nel docroot)')
            ->and(substr_count($path, '/'))->toBe(2, $path.': nel docroot si versiona solo il link di primo livello');
    }
});
