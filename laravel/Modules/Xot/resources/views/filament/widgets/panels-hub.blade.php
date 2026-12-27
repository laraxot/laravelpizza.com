{{-- Hub dei pannelli: solo componenti e classi di Filament (nessuna utility Tailwind fuori dal CSS del pannello). @see Modules/Xot/docs/panels-per-tenant.md --}}
<x-filament-widgets::widget>
    @php($panels = $this->getPanels())
    @if ($panels === [])
        <x-filament::section>
            <x-filament::empty-state icon="heroicon-o-squares-2x2" :heading="__('xot::panel.hub.empty')" />
        </x-filament::section>
    @else
        <nav aria-label="{{ __('xot::panel.hub.heading') }}"
            style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(min(100%,17rem),1fr))">
            @foreach ($panels as $item)
                <a href="{{ $item['url'] }}" class="fi-xot-panels-hub-card" style="display:block;text-decoration:none;color:inherit;border-radius:.75rem">
                    <x-filament::section :icon="$item['icon']" icon-color="primary" :heading="$item['title']" :description="$item['description'] !== '' ? $item['description'] : null" compact heading-tag="h3" :has-content-el="false" />
                </a>
            @endforeach
        </nav>
    @endif
</x-filament-widgets::widget>
