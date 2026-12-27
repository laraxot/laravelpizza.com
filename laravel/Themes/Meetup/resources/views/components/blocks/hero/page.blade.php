{{--
    Testata delle pagine interne (chi siamo, contatti): solo titolo e una riga, allineati a sinistra.
    Niente onde, icona o pulsanti: l'azione sta nel contenuto della pagina.
    @var string $title
    @var string|null $lead
    @see Themes/Meetup/docs/design-system.md
--}}
@php($plain = static fn (mixed $value): string => html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5))
<section class="border-b border-line bg-bg">
    <div class="container-site py-14 md:py-20">
        <h1 class="max-w-[18ch] font-display text-[clamp(2.4rem,1.6rem+3vw,4rem)] leading-[1.02] font-bold tracking-[-0.03em] text-ink">{{ $plain($title ?? '') }}</h1>
        @if(! empty($lead))
            <p class="mt-5 max-w-[52ch] text-lg leading-relaxed text-muted md:text-xl">{{ $plain($lead) }}</p>
        @endif
    </div>
</section>
