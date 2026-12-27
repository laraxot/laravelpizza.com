<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Support;

use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;

/**
 * Fa leggere a `GdprConfigData::make()` un `config/{tenant}/gdpr.php` finto, senza scrivere file: il modulo e' condiviso
 * e i suoi test non devono dipendere dalle scelte del sito che li esegue (es. LaravelPizza spegne nome e conferma
 * password). Gli altri file del tenant (password, xra, ...) restano quelli veri.
 *
 * @see Modules/Gdpr/docs/registration-short-form.md
 */
final class FakeTenantGdprConfig
{
    /**
     * @param  array<string, mixed>  $config  contenuto di `config/{tenant}/gdpr.php` ([] = default del modulo)
     */
    public static function bind(array $config = []): void
    {
        app()->instance(GetTenantConfigArrayAction::class, new class($config) extends GetTenantConfigArrayAction
        {
            /**
             * @param  array<string, mixed>  $config
             */
            public function __construct(private readonly array $config) {}

            /**
             * @return array<string, mixed>
             */
            public function execute(string $name): array
            {
                return $name === 'gdpr' ? $this->config : parent::execute($name);
            }
        });
    }
}
