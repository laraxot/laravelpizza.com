<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Panels;

use Filament\Panel;
use Filament\Widgets\WidgetConfiguration;
use Illuminate\Support\Str;

/**
 * Pannello Filament dei moduli Laraxot: un `Panel` che puo' togliere, per tenant, pagine, resource e widget scoperti
 * automaticamente (pagine di prova, integrazioni di altri progetti) senza cancellare codice dal modulo condiviso.
 *
 * Il filtro si applica in `register()`, cioe' dopo la discovery e dopo l'eventuale cache dei componenti, e prima che
 * Filament registri rotte e navigazione: una pagina nascosta non ha rotta, voce di menu ne' URL raggiungibile.
 *
 * @see Modules/Xot/docs/panels-per-tenant.md
 */
class XotPanel extends Panel
{
    /** @var list<string> */
    protected array $hiddenComponentPatterns = [];

    /**
     * Pattern `Str::is()` confrontati con il nome corto e con quello completo di ogni classe.
     *
     * @param  array<int, string>  $patterns
     */
    public function hiddenComponents(array $patterns): static
    {
        $this->hiddenComponentPatterns = array_values(array_filter($patterns, static fn (string $pattern): bool => $pattern !== ''));

        return $this;
    }

    /** @return list<string> */
    public function getHiddenComponentPatterns(): array
    {
        return $this->hiddenComponentPatterns;
    }

    public function isHiddenComponent(string $class): bool
    {
        if ($this->hiddenComponentPatterns === []) {
            return false;
        }

        return Str::is($this->hiddenComponentPatterns, class_basename($class)) || Str::is($this->hiddenComponentPatterns, $class);
    }

    #[\Override]
    public function register(): void
    {
        if ($this->hiddenComponentPatterns !== []) {
            $this->pages = array_values(array_filter($this->pages, fn (string $page): bool => ! $this->isHiddenComponent($page)));
            $this->resources = array_values(array_filter($this->resources, fn (string $resource): bool => ! $this->isHiddenComponent($resource)));
            $this->widgets = array_values(array_filter(
                $this->widgets,
                fn (string|WidgetConfiguration $widget): bool => ! $this->isHiddenComponent($widget instanceof WidgetConfiguration ? $widget->widget : $widget),
            ));
            $this->modelResources = [];
        }

        parent::register();
    }
}
