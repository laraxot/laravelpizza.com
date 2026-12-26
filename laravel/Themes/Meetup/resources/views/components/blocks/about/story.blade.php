{{--
/**
 * About Story Block - Laravel Pizza Theme
 *
 * Sezione storia/testo con immagine per pagina About.
 *
 * @var string $title Titolo della sezione
 * @var string $content Contenuto testuale
 * @var string $image URL immagine (opzionale)
 * @var string $image_alt Testo alternativo immagine
 *
 * @see Themes/Meetup/docs/front-office-audit-fixes.md (palette scura come il resto del sito)
 */
--}}

<section class="py-16 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            {{-- Content --}}
            <div class="order-2 lg:order-1">
                @if(isset($title) && $title)
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                        {{ $title }}
                    </h2>
                @endif

                @if(isset($content) && $content)
                    <div class="prose prose-lg prose-invert max-w-none text-slate-300">
                        @php
                            // Convert newlines to paragraphs
                            $paragraphs = explode("\n\n", $content);
                        @endphp
                        @foreach($paragraphs as $paragraph)
                            @if(trim($paragraph))
                                <p class="mb-4 leading-relaxed">
                                    {{ trim($paragraph) }}
                                </p>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Image --}}
            <div class="order-1 lg:order-2">
                @if(isset($image) && $image)
                    <div class="relative rounded-xl overflow-hidden shadow-2xl">
                        <img 
                            src="{{ $image }}" 
                            alt="{{ $image_alt ?? '' }}"
                            class="w-full h-auto object-cover"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                @else
                    {{-- Placeholder --}}
                    <div class="relative hidden rounded-xl overflow-hidden shadow-2xl bg-gradient-to-br from-red-500 to-red-700 aspect-[4/3] lg:flex items-center justify-center" aria-hidden="true">
                        <x-filament::icon icon="meetup-pizza" class="w-24 h-24 text-white opacity-50" aria-hidden="true" />
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
