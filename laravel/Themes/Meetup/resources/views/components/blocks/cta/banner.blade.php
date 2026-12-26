{{--
/**
 * CTA Banner Block - Laravel Pizza Theme
 *
 * Banner call-to-action per conversioni.
 *
 * @var string $title Titolo del CTA
 * @var string $description Descrizione
 * @var string $background_color Colore di sfondo
 * @var string $text_color Colore del testo
 * @var array $cta_primary Pulsante CTA primario
 * @var array $cta_secondary Pulsante CTA secondario (opzionale)
 */
--}}

<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl p-8 md:p-12 text-center {{ $text_color ?? 'text-white' }}">
            {{-- Title --}}
            @if(isset($title) && $title)
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    {{ $title }}
                </h2>
            @endif

            {{-- Description --}}
            @if(isset($description) && $description)
                <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto text-white">
                    {{ $description }}
                </p>
            @endif

            {{-- CTA Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                @guest
                    @if(isset($cta_primary) && is_array($cta_primary))
                        @php
                            $primaryClasses = match($cta_primary['style'] ?? 'primary') {
                                'white' => 'bg-white text-red-600 hover:bg-gray-100',
                                'outline-white' => 'border-2 border-white text-white hover:bg-white hover:text-red-600',
                                default => 'bg-white text-red-600 hover:bg-gray-100'
                            };
                        @endphp
                        <a
                            href="{{ LaravelLocalization::localizeUrl($cta_primary['url'] ?? '/auth/register') }}"
                            class="{{ $primaryClasses }} px-8 py-4 rounded-lg font-semibold text-lg transition-colors duration-300 shadow-lg inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-red-600"
                        >
                            {{ $cta_primary['label'] ?? __('pub_theme::navigation.auth.register.label') }}
                            @if(isset($cta_primary['style']) && $cta_primary['style'] === 'white')
                                <x-heroicon-o-arrow-right class="w-5 h-5 ml-2" aria-hidden="true" />
                            @endif
                        </a>
                    @endif
                @else
                    <a
                        href="{{ LaravelLocalization::localizeUrl('/events') }}"
                        class="bg-white text-red-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition-colors duration-300 shadow-lg inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-red-600"
                    >
                        {{ __('pub_theme::common.actions.discover_events.label') }}
                        <x-heroicon-o-arrow-right class="w-5 h-5 ml-2" aria-hidden="true" />
                    </a>
                @endguest

                @if(isset($cta_secondary) && is_array($cta_secondary))
                    @php
                        $secondaryClasses = match($cta_secondary['style'] ?? 'secondary') {
                            'outline-white' => 'border-2 border-white text-white hover:bg-white hover:text-red-600',
                            'white' => 'bg-white text-red-600 hover:bg-gray-100',
                            default => 'border-2 border-white text-white hover:bg-white hover:text-red-600'
                        };
                    @endphp
                    <a
                        href="{{ LaravelLocalization::localizeUrl($cta_secondary['url'] ?? '/events') }}"
                        class="{{ $secondaryClasses }} px-8 py-4 rounded-lg font-semibold text-lg transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-red-600"
                    >
                        {{ $cta_secondary['label'] ?? __('pub_theme::common.actions.view_events.label') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
