<?php

declare(strict_types=1);

namespace Modules\Activity\Filament\Support;

use JsonException;

use function Safe\json_encode;

/**
 * Valori registrati (proprietà di un'attività, dati di un evento, stato di uno snapshot) come JSON indentato e leggibile
 * in una scheda o in una cella: prima la colonna stampava `chiave=valore` e un valore annidato mandava la pagina in 500
 * (`htmlspecialchars(): array given`).
 *
 * @see Modules/Activity/docs/admin-panel-pages.md
 */
final class JsonPreview
{
    /**
     * JSON compatto su una riga, per le celle di tabella (accorciato da `->limit()`).
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public static function inline(mixed $value): string
    {
        if ($value === null || $value === [] || $value === '') {
            return '';
        }

        return self::encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * `<pre>` indentato ed escapato, per le schede.
     *
     * @see Modules/Activity/docs/admin-panel-pages.md
     */
    public static function html(mixed $value): string
    {
        if ($value === null || $value === [] || $value === '') {
            return '<span class="text-gray-400">—</span>';
        }

        $json = self::encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return '<pre class="max-h-96 overflow-auto whitespace-pre-wrap rounded-lg bg-gray-50 p-3 font-mono text-xs dark:bg-white/5">'.e($json).'</pre>';
    }

    private static function encode(mixed $value, int $flags): string
    {
        if (is_object($value) && method_exists($value, 'toArray')) {
            $value = $value->toArray();
        }
        try {
            return json_encode($value, $flags | JSON_PARTIAL_OUTPUT_ON_ERROR);
        } catch (JsonException) {
            return '';
        }
    }
}
