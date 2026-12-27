<?php

declare(strict_types=1);

namespace Modules\Tenant\Actions\Config;

use Illuminate\Support\Facades\File;
use InvalidArgumentException;
use Modules\Tenant\Actions\GetTenantNameAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Percorso di un file del tenant (`config/<tenant>/...`). Nei test i file scritti a runtime vivono in una copia sotto
 * `storage/framework/testing`: nessun test riscrive un file versionato.
 *
 * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
 * @see docs/contracts/get-tenant-file-path-action.md
 *
 * @contract docs/contracts/get-tenant-file-path-action.md
 */
class GetTenantFilePathAction
{
    use QueueableAction;

    public function execute(string $filename): string
    {
        $normalizedFilename = str_replace('\\', '/', $filename);
        if (str_starts_with($normalizedFilename, '/') || str_contains($filename, "\0") || in_array('..', explode('/', $normalizedFilename), true)) {
            throw new InvalidArgumentException('Tenant filename must be a relative path without traversal segments.');
        }

        $tenantName = app(GetTenantNameAction::class)->execute();
        $path = base_path('config/'.$tenantName.'/'.$filename);

        if (app()->runningUnitTests()) {
            $path = str_starts_with($normalizedFilename, 'database/content/')
                ? self::testingContentPath($tenantName, $filename, $path)
                : self::readableTestingConfigPath($tenantName, $normalizedFilename, $path);
        }

        return self::nativeSeparators($path);
    }

    /**
     * Percorso su cui scrivere un file del tenant. In produzione e' il file versionato; nei test e' una copia sotto
     * storage, inizializzata con il contenuto reale, cosi' il merge di SaveTenantConfigAction parte dagli stessi dati.
     * Prima un test che salvava le impostazioni (metatag, morph_map) riscriveva `config/<tenant>/metatag.php` in git.
     *
     * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
     */
    public function executeForWrite(string $filename): string
    {
        $path = $this->execute($filename);
        $normalizedFilename = str_replace('\\', '/', $filename);

        if (! app()->runningUnitTests() || str_starts_with($normalizedFilename, 'database/content/')) {
            return $path;
        }

        $tenantName = app(GetTenantNameAction::class)->execute();
        $isolated = self::testingConfigPath($tenantName, $normalizedFilename);
        if (! is_file($isolated)) {
            File::ensureDirectoryExists(dirname($isolated));
            $source = base_path('config/'.$tenantName.'/'.$normalizedFilename);
            if (is_file($source)) {
                File::copy($source, $isolated);
            }
        }

        return self::nativeSeparators($isolated);
    }

    /**
     * I contenuti JSON (Sushi: pagine, sezioni, menu...) sono dati del sito, versionati in config/<tenant>. Durante i
     * test ogni Model::create() scriverebbe un file li' dentro e lo finirebbe in git: si usa una copia usa-e-getta
     * sotto storage, riempita con il contenuto versionato alla prima lettura.
     *
     * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
     */
    private static function testingContentPath(string $tenantName, string $filename, string $sourcePath): string
    {
        self::prepareTestingContent($tenantName);
        $path = storage_path('framework/testing/tenant-content/'.$tenantName.'/'.$filename);

        if (is_dir($sourcePath) && ! is_dir($path)) {
            File::copyDirectory($sourcePath, $path);
        } elseif (is_file($sourcePath) && ! is_file($path)) {
            File::ensureDirectoryExists(dirname($path));
            File::copy($sourcePath, $path);
        }

        return $path;
    }

    /**
     * Una config del tenant scritta da un test (executeForWrite) si rilegge dalla copia, come in produzione si
     * rileggerebbe il file appena salvato; altrimenti il file reale.
     *
     * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
     */
    private static function readableTestingConfigPath(string $tenantName, string $filename, string $realPath): string
    {
        $isolated = self::testingConfigPath($tenantName, $filename);

        return is_file($isolated) ? $isolated : $realPath;
    }

    /** @var array<string, true> tenant la cui copia delle config scritte e' gia' stata azzerata in questo processo */
    private static array $resetConfigTenants = [];

    /**
     * Copia di test di un file del tenant. Una volta per processo la cartella riparte vuota: le scritture di
     * un'esecuzione precedente non restano.
     *
     * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
     */
    private static function testingConfigPath(string $tenantName, string $filename): string
    {
        $root = storage_path('framework/testing/tenant-config/'.$tenantName);
        if (! isset(self::$resetConfigTenants[$tenantName])) {
            self::$resetConfigTenants[$tenantName] = true;
            File::deleteDirectory($root);
        }

        return $root.'/'.$filename;
    }

    private static function nativeSeparators(string $path): string
    {
        return str_replace(['/', '\\'], [\DIRECTORY_SEPARATOR, \DIRECTORY_SEPARATOR], $path);
    }

    /** @var array<string, true> tenant gia' copiati in questo processo di test */
    private static array $seededTenants = [];

    /**
     * La copia usa-e-getta dei contenuti va riempita: senza, nei test non esisteva nessuna pagina CMS (privacy, note legali,
     * area personale, conferma...) e 210 test Fixcity rispondevano 404. Una volta per processo si riparte dai JSON versionati,
     * cosi' le scritture di un'esecuzione precedente non restano.
     */
    private static function prepareTestingContent(string $tenantName): void
    {
        if (isset(self::$seededTenants[$tenantName])) {
            return;
        }
        self::$seededTenants[$tenantName] = true;

        $source = base_path('config/'.$tenantName.'/database/content');
        $target = storage_path('framework/testing/tenant-content/'.$tenantName.'/database/content');
        File::deleteDirectory($target);
        if (File::isDirectory($source)) {
            File::copyDirectory($source, $target);
        }
    }
}
