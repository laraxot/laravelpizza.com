<?php

declare(strict_types=1);

namespace Coolsam\FilamentModules;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Modules\Xot\Actions\Panel\GetAccessiblePanelsAction;
use Nwidart\Modules\LaravelModulesServiceProvider;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class CoolModulesServiceProvider extends PackageServiceProvider
{
    /**
     * Traccia i panel che hanno già gli hook registrati.
     *
     * @var array<string, bool>
     */
    private static array $processedPanels = [];

    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */

        $package->name('cool-modules');
    }

    public function register(): void
    {
        $this->app->register(LaravelModulesServiceProvider::class);

        $this->app->afterResolving('filament', function (): void {
            $panels = Filament::getPanels();

            foreach ($panels as $panel) {
                $id = Str::of($panel->getId());
                $panelId = $panel->getId();

                // Controlla se questo panel è già stato processato. Chiave = istanza, non id: con un'applicazione
                // ricreata (test, worker Octane) i pannelli sono oggetti nuovi e con l'id restavano senza hook.
                $panelKey = $panelId.'#'.spl_object_id($panel);
                if (isset(self::$processedPanels[$panelKey])) {
                    continue;
                }

                if ($id->contains('::')) {
                    $panel->renderHook(
                        'panels::sidebar.nav.start',
                        static fn (): HtmlString => new HtmlString('<p class="fi-xot-sidebar-title" style="margin:0 0 .75rem;padding:0 .5rem;font-size:.75rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase;opacity:.7">'.e(self::sidebarTitle($panelId)).'</p>'),
                    )->renderHook(
                        'panels::sidebar.nav.end',
                        static fn (): HtmlString => self::mainPanelLink(),
                    );

                    // Marca questo panel come processato
                    self::$processedPanels[$panelKey] = true;
                }
            }
        });

        parent::register();
    }

    /**
     * Titolo della sidebar: `<modulo>::panel.sidebar_title` se il modulo lo traduce (es. "Area organizzatori"),
     * altrimenti il nome del modulo piu' il tipo di pannello tradotto (`roosko::customer` -> "Roosko · Area clienti").
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    private static function sidebarTitle(string $panelId): string
    {
        return GetAccessiblePanelsAction::panelTitle($panelId);
    }

    /**
     * Link di ritorno all'hub `/admin`, solo per chi vede **piu' di un** pannello: per l'organizzatore con un solo
     * pannello `/admin` lo rimandava subito indietro, un link che non portava da nessuna parte. Reso come una voce
     * della sidebar di Filament (stesso corpo e rientro delle altre), icona dal set Heroicons.
     *
     * @see Modules/Xot/docs/panels-per-tenant.md
     */
    private static function mainPanelLink(): HtmlString
    {
        $user = Filament::auth()->user();
        $main = Filament::getPanel('admin', isStrict: false);
        if (! $main instanceof Panel || ! $user instanceof FilamentUser || ! $user->canAccessPanel($main)) {
            return new HtmlString('');
        }

        if (\count(app(GetAccessiblePanelsAction::class)->execute($user)) < 2) {
            return new HtmlString('');
        }

        return new HtmlString(Blade::render(
            '<ul class="fi-sidebar-group-items" style="margin-top:.5rem"><li class="fi-sidebar-item"><a href="{{ $url }}" class="fi-sidebar-item-btn">'
            .'<x-filament::icon icon="heroicon-o-squares-2x2" class="fi-sidebar-item-icon fi-size-lg" />'
            .'<span class="fi-sidebar-item-label">{{ $label }}</span></a></li></ul>',
            ['url' => $main->getUrl(), 'label' => __('xot::panel.back_to_main_panel')],
        ));
    }
}
