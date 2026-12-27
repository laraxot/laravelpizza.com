<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Trans;

use Illuminate\Support\Facades\Config;
use Spatie\QueueableAction\QueueableAction;

/**
 * Decide se una chiave di traduzione mancante puo' essere scritta su file a runtime
 * (etichette automatiche di Filament, ordinamento e gruppi della navigazione).
 *
 * Ordine delle regole, dalla piu' forte:
 * 1. mai in produzione e mai sotto test (`runningUnitTests()`), qualunque cosa dica la config;
 * 2. `xot.auto_label.write` (bool) se impostata, di norma nella config del tenant (`config/local/<tenant>/xot.php`);
 * 3. `lang.save_missing_translations` (bool), la chiave storica, se impostata;
 * 4. altrimenti solo in ambiente `local`.
 *
 * @see Modules/Xot/docs/auto-label-write.md
 */
class ShouldWriteMissingTranslationsAction
{
    use QueueableAction;

    public function execute(): bool
    {
        if (app()->isProduction() || app()->runningUnitTests()) {
            return false;
        }

        foreach (['xot.auto_label.write', 'lang.save_missing_translations'] as $key) {
            $value = Config::get($key);
            if (is_bool($value)) {
                return $value;
            }
        }

        return app()->isLocal();
    }
}
