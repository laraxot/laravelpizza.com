<?php

declare(strict_types=1);

namespace Modules\Tenant\Actions\Config;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Modules\Xot\Actions\Arr\SaveArrayAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Salva (con merge) un file di config del tenant. Nei test scrive sulla copia isolata di GetTenantFilePathAction.
 *
 * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
 * @see docs/contracts/save-tenant-config-action.md
 *
 * @contract docs/contracts/save-tenant-config-action.md
 */
class SaveTenantConfigAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $data
     *
     * @see Modules/Tenant/docs/tenant-files-isolated-in-tests.md
     */
    public function execute(string $name, array $data): void
    {
        $path = app(GetTenantFilePathAction::class)->executeForWrite($name.'.php');

        $configData = [];
        if (File::exists($path)) {
            $existing = File::getRequire($path);
            if (\is_array($existing)) {
                /** @var array<string, mixed> $existingArray */
                $existingArray = $existing;
                $configData = $existingArray;
            }
        }

        /** @var array<string, mixed> $dataToMerge */
        $dataToMerge = $data;

        $configData = $this->arrayMergeRecursiveDistinct($configData, $dataToMerge);
        $configData = Arr::sortRecursive($configData);

        app(SaveArrayAction::class)->execute(
            data: $configData,
            filename: $path,
        );
    }

    /**
     * @param  array<string, mixed>  $array1
     * @param  array<string, mixed>  $array2
     * @return array<string, mixed>
     */
    private function arrayMergeRecursiveDistinct(array $array1, array $array2): array
    {
        $merged = $array1;

        foreach ($array2 as $key => $value) {
            // Una lista (TagsInput, CheckboxList, ...) e' sempre lo stato completo inviato dal form:
            // fonderla per indice con la vecchia farebbe ricomparire gli elementi rimossi.
            if (array_key_exists($key, $merged) && is_array($merged[$key]) && is_array($value) && ! array_is_list($value)) {
                /** @var array<string, mixed> $left */
                $left = $merged[$key];
                /** @var array<string, mixed> $right */
                $right = $value;

                $merged[$key] = $this->arrayMergeRecursiveDistinct($left, $right);

                continue;
            }

            $merged[$key] = $value;
        }

        return $merged;
    }
}
