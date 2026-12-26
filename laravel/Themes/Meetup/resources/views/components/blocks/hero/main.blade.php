{{--
/**
 * Hero Section Block - Laravel Pizza Theme
 *
 * Blocco hero principale per homepage e landing page.
 * Stile rosso Laravel Pizza con design moderno.
 *
 * @var array $title Titolo principale
 * @var array $subtitle Sottotitolo
 * @var array $description Descrizione
 * @var array $background_image Immagine di sfondo (opzionale)
 * @var array $cta_primary Pulsante CTA primario
 * @var array $cta_secondary Pulsante CTA secondario (opzionale)
 */
--}}

<section class="relative bg-gradient-to-b from-slate-200 via-slate-100 to-slate-200 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 text-slate-900 dark:text-white overflow-hidden transition-colors duration-200">
    {{-- Pattern SVG Background Overlay (decorative) --}}
    <div class="absolute inset-0 opacity-20 dark:opacity-20 text-slate-400 dark:text-white" aria-hidden="true">
        <x-filament::icon icon="meetup-wave-top" class="w-full h-full" aria-hidden="true" />
    </div>
    
    {{-- Background Image Overlay (opzionale) --}}
    @if(isset($background_image) && $background_image)
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $background_image }}');"></div>
    @endif
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
        <div class="text-center">
            {{-- Pizza Icon --}}
            <div class="flex justify-center mb-6">
                <x-filament::icon icon="meetup-pizza" class="h-24 w-24 text-red-500" aria-hidden="true" />
            </div>
            
            {{-- Main Title --}}
            @if(isset($title) && $title)
                <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-6 leading-tight">
                    @php
                        // Due righe solo se il titolo ha davvero due frasi ("Sviluppatori Laravel. Pizza. Comunità.");
                        // un titolo di una frase ("Chi siamo") resta intero: niente "." rosso isolato.
                        // @see Themes/Meetup/docs/front-office-audit-fixes.md
                        $titleParts = preg_split('/(?<=\.)\s+/u', trim((string) $title), 2) ?: [trim((string) $title)];
                        $firstPart = $titleParts[0];
                        $secondPart = $titleParts[1] ?? '';
                    @endphp
                    <span class="text-slate-900 dark:text-white">{{ $firstPart }}</span>
                    @if($secondPart !== '')
                        <br><span class="text-red-500">{{ $secondPart }}</span>
                    @endif
                </h1>
            @endif

            {{-- Subtitle --}}
            @if(isset($subtitle) && $subtitle)
                <p class="text-xl md:text-2xl font-semibold mb-6 text-red-700 dark:text-red-100">
                    {{ $subtitle }}
                </p>
            @endif

            {{-- Description --}}
            @if(isset($description) && $description)
                <p class="text-xl text-slate-600 dark:text-gray-300 mb-8 max-w-2xl mx-auto leading-relaxed">
                    {{ $description }}
                </p>
            @endif

            {{-- CTA Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                @guest
                    @if(isset($cta_primary) && is_array($cta_primary))
                        <a
                            href="{{ LaravelLocalization::localizeUrl($cta_primary['url'] ?? '/auth/register') }}"
                            class="bg-red-600 hover:bg-red-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900"
                        >
                            {{ $cta_primary['label'] ?? __('pub_theme::navigation.auth.register.label') }}
                        </a>
                    @endif
                @else
                    <a
                        href="{{ LaravelLocalization::localizeUrl('/events') }}"
                        class="bg-red-600 hover:bg-red-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900"
                    >
                        {{ __('pub_theme::common.actions.view_events.label') }}
                    </a>
                @endguest

                {{-- Da collegati il primario porta gia' a /events: non si ripete lo stesso pulsante --}}
                @if(isset($cta_secondary) && is_array($cta_secondary) && (auth()->guest() || trim((string) ($cta_secondary['url'] ?? '/events'), '/') !== 'events'))
                    <a
                        href="{{ LaravelLocalization::localizeUrl($cta_secondary['url'] ?? '/events') }}"
                        class="border-2 border-slate-700 dark:border-white text-slate-800 dark:text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-slate-800 dark:hover:bg-white hover:text-white dark:hover:text-red-600 transition-all duration-300 transform hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900"
                    >
                        {{ $cta_secondary['label'] ?? __('pub_theme::common.actions.view_events.label') }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Decorative Elements --}}
    <div class="absolute bottom-0 left-0 right-0" aria-hidden="true">
        <x-filament::icon icon="meetup-wave-bottom" class="w-full h-16 text-slate-200 dark:text-slate-900" aria-hidden="true" />
    </div>
</section>
