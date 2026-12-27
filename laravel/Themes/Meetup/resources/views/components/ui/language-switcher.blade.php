{{--
/**
 * Language Switcher Component (stili del design system: Themes/Meetup/docs/design-system.md)
 * 
 * Professional language dropdown with:
 * - Country flags for visual identification
 * - Smooth animations
 * - Mobile responsive design
 * - Current language highlighting
 * - Clean, modern styling
 * 
 * @param array $locales - Supported locales
 * @param string $currentLocale - Current active locale
 * @param bool $mobile - Mobile version (compact)
 */
--}}
@php
    $locales = $locales ?? LaravelLocalization::getSupportedLocales();
    $isMobile = $mobile ?? false;

    // Detect locale from URL prefix (source of truth in Folio context)
    $segments = request()->segments();
    $urlLocale = $segments[0] ?? null;
    $supportedKeys = array_keys($locales);
    $currentLocale = (is_string($urlLocale) && in_array($urlLocale, $supportedKeys, true))
        ? $urlLocale
        : app()->getLocale();
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
    {{-- Trigger Button --}}
    <button type="button" 
            @click="open = !open" 
            aria-haspopup="true"
            :aria-expanded="open"
            {{-- WCAG 2.5.3: il nome accessibile contiene il testo visibile (la lingua corrente) --}}
            aria-label="{{ ($locales[$currentLocale]['native'] ?? strtoupper($currentLocale)).' – '.__('pub_theme::navigation.select_language') }}"
            class="{{ $isMobile ? 'flex h-12 w-full items-center gap-3 px-3' : 'hidden sm:flex h-11 items-center gap-2 px-3' }} rounded-[var(--radius-control)] border border-line text-sm font-medium text-ink hover:bg-surface-2 transition-colors duration-150">
        
        @if($isMobile)
            {{-- Mobile: nel menu a tutta larghezza c'è spazio per il nome della lingua (prima solo il globo, poco chiaro) --}}
            <x-filament::icon icon="heroicon-o-globe-alt" class="h-5 w-5 text-muted" />
            <span>{{ $locales[$currentLocale]['native'] ?? strtoupper($currentLocale) }}</span>
            <x-filament::icon icon="meetup-icon-arrow-down" class="ml-auto w-4 h-4 transition-transform duration-200" ::class="{ 'rotate-180': open }" />
        @else
            {{-- Desktop: Globe + Current Language Name (Autonym) --}}
            <x-filament::icon icon="heroicon-o-globe-alt" class="h-5 w-5 text-muted" />
            <span class="hidden md:block">{{ $locales[$currentLocale]['native'] ?? strtoupper($currentLocale) }}</span>
            <x-filament::icon icon="meetup-icon-arrow-down" class="w-4 h-4 transition-transform duration-200" ::class="{ 'rotate-180': open }" />
        @endif
    </button>
    
    {{-- Dropdown Menu --}}
    <div x-show="open" 
         x-transition.opacity.duration.150ms
         aria-label="{{ __('pub_theme::navigation.select_language') }}"
         class="{{ $isMobile ? 'left-0' : 'right-0' }} absolute mt-2 w-52 py-1.5 rounded-[var(--radius-card)] bg-surface border border-line shadow-[var(--shadow-float)] z-50">
        {{-- url(getRequestUri()) e non request()->fullUrl(): dietro un proxy https la richiesta arriva in http e i link
             uscivano http://; url() rispetta APP_URL https (forceScheme, issue #606). Query string conservata. --}}
        @php $currentUrl = url(request()->getRequestUri()); @endphp
        @foreach($locales as $code => $locale)
            <a href="{{ LaravelLocalization::getLocalizedURL($code, $currentUrl, [], true) }}" 
               hreflang="{{ $code }}" lang="{{ $code }}"
               @if($code === $currentLocale) aria-current="true" @endif
               class="mx-1.5 flex min-h-11 items-center gap-3 rounded-[var(--radius-control)] px-3 text-sm {{ $code === $currentLocale ? 'bg-surface-2 font-semibold text-ink' : 'text-ink hover:bg-surface-2' }}">
                {{-- Bandiere come <img> lazy, non SVG inline: quella spagnola da sola pesava 50 KB per ogni copia del
                     selettore (Themes/Meetup/docs/seo.md). Si scaricano solo quando il menu si apre. --}}
                @php $flagCode = $code === 'en' ? 'gb' : $code; @endphp
                <img src="{{ asset('themes/'.\Modules\Xot\Datas\MetatagData::make()->getPubTheme().'/images/flags/'.$flagCode.'.svg') }}" alt="" width="20" height="15" loading="lazy" decoding="async" class="h-[15px] w-5 shrink-0 rounded-sm object-cover opacity-80">
                <span class="truncate">{{ $locale['native'] ?? $code }}</span>
                
                @if($code === $currentLocale)
                    <x-filament::icon icon="meetup-icon-check" class="ml-auto h-4 w-4 shrink-0 text-brand-ink" />
                @endif
            </a>
        @endforeach
    </div>
</div>