{{--
    Valori (pagina Chi siamo): lista semplice divisa da linee, niente card icona+titolo+testo.
    @var string $title
    @var array<int, array{title: string, description: string}> $values
    @see Themes/Meetup/docs/design-system.md
--}}
@php($plain = static fn (mixed $value): string => html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5))
<section class="border-t border-line bg-surface-2/60 py-16 md:py-20">
    <div class="container-site grid gap-8 lg:grid-cols-[1fr_1.6fr]">
        @if(! empty($title))
            <h2 class="max-w-[16ch] font-display text-3xl font-bold tracking-[-0.025em] text-ink md:text-4xl">{{ $plain($title) }}</h2>
        @endif
        @if(! empty($values) && is_array($values))
            <ul class="divide-y divide-line border-y border-line" role="list">
                @foreach($values as $value)
                    <li class="grid gap-1 py-5 sm:grid-cols-[14rem_1fr] sm:gap-6">
                        <h3 class="font-display text-lg font-semibold text-ink">{{ $plain($value['title'] ?? '') }}</h3>
                        <p class="text-muted">{{ $plain($value['description'] ?? '') }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
