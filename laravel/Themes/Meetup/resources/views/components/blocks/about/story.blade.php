{{--
    Storia (pagina Chi siamo): colonna di lettura di 65 caratteri. Con un'immagine vera (foto di un incontro, fornita
    dal proprietario con il consenso delle persone ritratte) la foto sta accanto; senza, niente segnaposto decorativo.
    @var string $title
    @var string $content paragrafi separati da una riga vuota
    @var string|null $image
    @var string|null $image_alt
    @see Themes/Meetup/docs/design-system.md
--}}
@php
    // Testi dal JSON del CMS gia' passati da {{ trans() }}, cioe' con le entita' HTML: si decodificano e {{ }} li riescapa una volta sola
    $plain = static fn (mixed $value): string => html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5);
    $paragraphs = array_values(array_filter(array_map('trim', explode("\n\n", $plain($content ?? '')))));
    $hasImage = ! empty($image);
@endphp
<section class="bg-bg py-16 md:py-20">
    <div @class(['container-site', 'grid gap-12 lg:grid-cols-[1fr_1fr] lg:items-start' => $hasImage])>
        <div>
            @if(! empty($title))
                <h2 class="font-display text-3xl font-bold tracking-[-0.025em] text-ink md:text-4xl">{{ $plain($title) }}</h2>
            @endif
            <div class="mt-6 max-w-[65ch] space-y-5 text-lg leading-relaxed text-ink">
                @foreach($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
        @if($hasImage)
            <img src="{{ $image }}" alt="{{ $image_alt ?? '' }}" class="w-full rounded-[var(--radius-card)] object-cover" loading="lazy">
        @endif
    </div>
</section>
