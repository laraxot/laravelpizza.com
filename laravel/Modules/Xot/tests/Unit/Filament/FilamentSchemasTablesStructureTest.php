<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Filament;

use Filament\Resources\Resource;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Modules\Xot\Tests\Support\GovernanceBaseline;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;

uses(TestCase::class);

/**
 * @return list<array{0: class-string<resource>, 1: string}>
 */
function filamentConcreteResourceClasses(): array
{
    /** @var list<string> $skip */
    $skip = [
        'BaseSchedaResource',
        'BaseStabiDirigenteResource',
        'LangBaseResource',
    ];

    $cases = [];
    $modulesRoot = base_path('Modules');

    foreach (glob($modulesRoot.'/*/app/Filament/Resources/*Resource.php') as $file) {
        Assert::assertIsString($file);

        $resourceName = basename($file, '.php');
        if (in_array($resourceName, $skip, true)) {
            continue;
        }

        $moduleName = basename(dirname(dirname(dirname(dirname($file)))));
        $class = "Modules\\{$moduleName}\\Filament\\Resources\\{$resourceName}";

        // is_subclass_of carica la classe: false anche se non esiste
        if (! is_subclass_of($class, Resource::class)) {
            continue;
        }

        $ref = new \ReflectionClass($class);
        if ($ref->isAbstract()) {
            continue;
        }

        $cases[] = [$class, $file];
    }

    return $cases;
}

function filamentResolveModelBasename(string $resourceFile, string $resourceName): string
{
    $content = file_get_contents($resourceFile);

    foreach (explode("\n", $content) as $line) {
        $trimmed = ltrim($line);
        if (str_starts_with($trimmed, '//') || str_starts_with($trimmed, '*')) {
            continue;
        }

        if (! preg_match('/protected\s+static\s+\?string\s+\$model\s*=\s*([^;]+);/', $line, $m)) {
            continue;
        }

        $expr = trim($m[1]);
        if (preg_match('/^((?:\\\\)?[\w\\\\]+)::class$/', $expr, $m2)) {
            return class_basename(ltrim($m2[1], '\\'));
        }
    }

    return str_replace('Resource', '', $resourceName);
}

function filamentSchemaIsPopulated(string $path, string $method): bool
{
    if (! is_file($path)) {
        return false;
    }

    $content = file_get_contents($path);
    if (preg_match('/function\s+'.preg_quote($method, '/').'\s*\([^)]*\)[^{]*\{([^}]*)\}/s', $content, $m)) {
        $body = trim($m[1]);

        return $body !== '' && $body !== 'return [];' && $body !== "return [\n        ];";
    }

    // `class BannerForm extends BlogBannerForm {}`: lo schema e' quello della classe genitore
    if (preg_match('/^namespace\s+([^;]+);/m', $content, $ns) && preg_match('/^(?:final\s+)?class\s+(\w+)\s+extends\s+\w+/m', $content, $cls)) {
        $class = $ns[1].'\\'.$cls[1];
        $parent = class_exists($class) ? get_parent_class($class) : false;
        $parentFile = is_string($parent) ? (new \ReflectionClass($parent))->getFileName() : false;
        if (is_string($parentFile) && ! str_contains($parentFile, '/Modules/Xot/')) {
            return filamentSchemaIsPopulated($parentFile, $method);
        }
    }

    return false;
}

test('every concrete filament resource has populated schemas and table classes', function (): void {
    $unkeyed = [];
    $tableCount = [];
    foreach (filamentConcreteResourceClasses() as [$resourceClass, $resourceFile]) {
        $resourceName = class_basename($resourceClass);
        $moduleName = explode('\\', $resourceClass)[1];
        $modelBasename = filamentResolveModelBasename($resourceFile, $resourceName);

        $baseDir = dirname($resourceFile).'/'.$resourceName;
        $formPath = $baseDir.'/Schemas/'.$modelBasename.'Form.php';
        $infolistPath = $baseDir.'/Schemas/'.$modelBasename.'Infolist.php';
        $tablesDir = $baseDir.'/Tables';

        // Il form serve se la Resource crea o modifica record, l'infolist se ha la pagina di dettaglio
        $pages = array_keys($resourceClass::getPages());
        if (array_intersect(['create', 'edit'], $pages) !== []) {
            Assert::assertTrue(
                filamentSchemaIsPopulated($formPath, 'getFormSchema'),
                "Missing or empty form schema: {$formPath}",
            );
        }

        if (in_array('view', $pages, true)) {
            Assert::assertTrue(
                filamentSchemaIsPopulated($infolistPath, 'getInfolistSchema'),
                "Missing or empty infolist schema: {$infolistPath}",
            );
        }

        // Le basi astratte (BaseUsersTable, BaseRatingsTable) sono condivise: si conta la tabella concreta
        $tableFiles = array_values(array_filter(
            glob($tablesDir.'/*Table.php'),
            static fn (mixed $file): bool => is_string($file) && preg_match('/^abstract\s+class\s/m', file_get_contents($file)) !== 1,
        ));
        if (count($tableFiles) !== 1) {
            $tableCount[] = str_replace(base_path().'/', '', $tablesDir).': '.count($tableFiles).' tabelle concrete';

            continue;
        }

        $tableFile = $tableFiles[0];
        Assert::assertIsString($tableFile);
        $tableClass = "Modules\\{$moduleName}\\Filament\\Resources\\{$resourceName}\\Tables\\".basename($tableFile, '.php');
        Assert::assertTrue(class_exists($tableClass));

        $table = app($tableClass);
        Assert::assertInstanceOf(XotBaseResourceTable::class, $table);

        $columns = $table->getTableColumns();
        Assert::assertNotEmpty($columns);

        // Chiavi stringa: i hook dei figli (pushColumns, override) puntano le colonne per nome
        if (array_filter(array_keys($columns), is_int(...)) !== []) {
            $unkeyed[] = $tableClass;
        }
    }

    GovernanceBaseline::assertWithin('table-columns-keyed', $unkeyed, 'Tabelle con colonne senza chiave stringa');
    GovernanceBaseline::assertWithin('one-table-per-resource', $tableCount, 'Ogni Resource ha esattamente una classe Table concreta');
});
