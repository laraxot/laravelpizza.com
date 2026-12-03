{{--
/**
 * Enhanced Language Switcher Component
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
            class="{{ $isMobile ? 'flex w-full items-center gap-3 px-3 py-3' : 'hidden sm:flex items-center gap-2 px-3 py-2' }} rounded-xl text-sm font-medium text-slate-700 dark:text-slate-300 bg-gray-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 hover:border-red-500/50 dark:hover:border-red-500/50 hover:bg-red-50 dark:hover:bg-red-950/20 focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all duration-200 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
        
        @if($isMobile)
            {{-- Mobile: nel menu a tutta larghezza c'è spazio per il nome della lingua (prima solo il globo, poco chiaro) --}}
            <x-filament::icon icon="heroicon-o-globe-alt" class="h-5 w-5 text-red-500/70" />
            <span>{{ $locales[$currentLocale]['native'] ?? strtoupper($currentLocale) }}</span>
            <x-filament::icon icon="meetup-icon-arrow-down" class="ml-auto w-4 h-4 transition-transform duration-200" ::class="{ 'rotate-180': open }" />
        @else
            {{-- Desktop: Globe + Current Language Name (Autonym) --}}
            <x-filament::icon icon="heroicon-o-globe-alt" class="h-5 w-5 text-red-500/70" />
            <span class="hidden md:block">{{ $locales[$currentLocale]['native'] ?? strtoupper($currentLocale) }}</span>
            <x-filament::icon icon="meetup-icon-arrow-down" class="w-4 h-4 transition-transform duration-200" ::class="{ 'rotate-180': open }" />
        @endif
    </button>
    
    {{-- Dropdown Menu --}}
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-1"
         aria-label="{{ __('pub_theme::navigation.select_language') }}"
         class="{{ $isMobile ? 'left-0' : 'right-0' }} absolute mt-2 w-52 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-xl dark:shadow-black/20 z-50 lang-dropdown">
        {{-- url(getRequestUri()) e non request()->fullUrl(): dietro un proxy https la richiesta arriva in http e i link
             uscivano http://; url() rispetta APP_URL https (forceScheme, issue #606). Query string conservata. --}}
        @php $currentUrl = url(request()->getRequestUri()); @endphp
        @foreach($locales as $code => $locale)
            <a href="{{ LaravelLocalization::getLocalizedURL($code, $currentUrl, [], true) }}" 
               hreflang="{{ $code }}" lang="{{ $code }}"
               @if($code === $currentLocale) aria-current="true" @endif
               class="flex items-center gap-3 px-4 py-2.5 text-sm {{ 
                   $code === $currentLocale 
                       ? 'bg-red-50 dark:bg-red-950/20 text-red-700 dark:text-red-400 font-medium' 
                       : 'text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800' 
               }} transition-colors mx-1 rounded-lg outline-none focus-visible:bg-slate-50 dark:focus-visible:bg-slate-800">
                {{-- Bandiere come <img> lazy, non SVG inline: quella spagnola da sola pesava 50 KB per ogni copia del
                     selettore (Themes/Meetup/docs/seo.md). Si scaricano solo quando il menu si apre. --}}
                @php $flagCode = $code === 'en' ? 'gb' : $code; @endphp
                <img src="{{ asset('themes/'.\Modules\Xot\Datas\MetatagData::make()->getPubTheme().'/images/flags/'.$flagCode.'.svg') }}" alt="" width="20" height="15" loading="lazy" decoding="async" class="h-[15px] w-5 shrink-0 rounded-sm object-cover opacity-80">
                <span class="truncate">{{ $locale['native'] ?? $code }}</span>
                
                @if($code === $currentLocale)
                    <x-filament::icon icon="meetup-icon-check" class="w-4 h-4 ml-auto text-red-600 shrink-0" />
                @endif
            </a>
        @endforeach
    </div>
</div>