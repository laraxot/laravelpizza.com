<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Modules\Xot\Actions\File\SvgExistsAction;

trait NavigationLabelTrait
{
    use TransFuncTrait;

    // public function getModelLabel(): string
    // {
    //     return static::transFunc(__FUNCTION__);
    // }
    // Rimosso per compatibilità Filament v4 - il metodo è già definito nella classe Resource

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();

        // return static::transFunc(__FUNCTION__);
    }

    public static function getNavigationLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function getPluralLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public static function getLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    public function getTitle(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    /**
     * Ordine della voce nel menu: il valore tradotto `<chiave>.navigation.sort` se e' un intero diverso da zero,
     * altrimenti `null` (Filament ordina allora per gruppo e per ordine di registrazione, sempre uguale).
     *
     * Prima, senza traduzione, si salvava nel file di lingua un numero casuale da 1 a 100: il menu cambiava ordine da
     * un'installazione all'altra e ogni visita al pannello scriveva file nel repository.
     *
     * @see Modules/Xot/docs/auto-label-write.md
     */
    public static function getNavigationSort(): ?int
    {
        // resolveTransFuncValue() e non transFunc(): quest'ultimo, a chiave mancante, scriverebbe un'etichetta di comodo.
        $trans = static::resolveTransFuncValue(static::getKeyTransFunc(__FUNCTION__));
        $value = is_numeric($trans) ? (int) $trans : 0;

        return $value === 0 ? null : $value;
    }

    public static function getNavigationIcon(): \BackedEnum|string|null
    {
        $default = 'heroicon-o-question-mark-circle';

        $icon = static::transFunc(__FUNCTION__);

        if (app(SvgExistsAction::class)->execute($icon)) {
            return $icon;
        }

        return $default;
    }

    /*
     *
     * public function getHeading(): string|Htmlable
     * {
     * return 'AAAAAAAAAA';
     * }
     *
     *
     *
     * public static function getBreadcrumb(): string {
     * return JobsWaitingPlugin::make()->getBreadcrumb();
     * }
     *
     * public static function shouldRegisterNavigation(): bool {
     * return JobsWaitingPlugin::make()->shouldRegisterNavigation();
     * }
     *
     * public static function getNavigationIcon(): string {
     * return JobsWaitingPlugin::make()->getNavigationIcon();
     * }
     *
     */
}

/*
 * public static function transPath(string $key): string
 * {
 * $moduleNameLow = Str::lower(static::getModuleName());
 * // $modelClass = static::$model ?? static::getModel();
 * $modelClass = static::getModel();
 * Assert::notNull($modelClass,'['.__LINE__.']['.class_basename($this).']');
 * $modelNameSlug = Str::kebab(class_basename($modelClass));
 *
 * return $moduleNameLow.'::'.$modelNameSlug.'.'.$key;
 * }
 *
 * public static function trans(string $key): string
 * {
 * $res = __(static::transPath($key));
 * if (\is_array($res)) {
 * throw new \Exception('fix lang ['.$key.']');
 * }
 *
 * return $res;
 * }
 */
