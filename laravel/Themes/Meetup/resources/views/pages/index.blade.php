<?php

use function Laravel\Folio\{middleware, name};

use Livewire\Volt\Component;
use Modules\Cms\Http\Middleware\PageSlugMiddleware;
use Modules\Cms\Models\Page;

name('home');
middleware(PageSlugMiddleware::class);

new class extends Component {
    /**
     * La colonna laterale esiste solo se home.json ha blocchi in `sidebar_blocks`.
     *
     * Sempre presente e vuota lasciava un riquadro bianco e una colonna grigia accanto al hero (issue #606).
     * Themes/Meetup/docs/home-layout.md
     *
     * @return array{hasSidebar: bool}
     */
    public function with(): array
    {
        return ['hasSidebar' => count(Page::getBlocksBySlug('home', 'sidebar')) > 0];
    }
};

?>

<x-layouts.app>
    @volt('home')
    <div>
        @if($hasSidebar)
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="lg:col-span-3">
                    <x-page side="content" slug="home" />
                </div>
                <aside class="lg:col-span-1">
                    <x-page side="sidebar" slug="home" />
                </aside>
            </div>
        @else
            <x-page side="content" slug="home" />
        @endif
    </div>
    @endvolt
</x-layouts.app>
