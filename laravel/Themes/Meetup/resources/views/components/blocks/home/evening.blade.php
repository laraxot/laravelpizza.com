{{--
    "Com'e' una serata": tre passi in ordine, come una scaletta, al posto della griglia di card icona+titolo+testo.
    Nessun orario inventato: gli orari veri stanno nel dettaglio di ogni evento.
    @see Themes/Meetup/docs/design-system.md
--}}
@php
    $steps = ['arrive', 'talks', 'questions'];
@endphp
<section class="border-b border-line bg-surface-2/60 py-16 md:py-24" aria-labelledby="evening-title">
    <div class="container-site">
        <h2 id="evening-title" class="max-w-[20ch] font-display text-3xl leading-tight font-bold tracking-[-0.025em] text-ink md:text-4xl">
            {{ __('pub_theme::site.evening.title') }}
        </h2>
        <ol class="mt-10 grid gap-8 md:grid-cols-3 md:gap-0" role="list">
            @foreach($steps as $index => $step)
                <li class="relative border-l-2 border-line pl-6 md:border-t-2 md:border-l-0 md:pt-6 md:pr-8 md:pl-0">
                    <span class="absolute top-0 -left-[7px] h-3 w-3 rounded-full bg-brand md:-top-[7px] md:left-0" aria-hidden="true"></span>
                    <span class="font-display text-sm font-bold text-brand-ink tabular-nums">0{{ $index + 1 }}</span>
                    <h3 class="mt-1 font-display text-xl font-semibold tracking-[-0.01em] text-ink">{{ __('pub_theme::site.evening.steps.'.$step.'.title') }}</h3>
                    <p class="mt-2 max-w-[34ch] text-muted">{{ __('pub_theme::site.evening.steps.'.$step.'.text') }}</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-10 max-w-[60ch] text-base text-ink">{{ __('pub_theme::site.evening.note') }}</p>
    </div>
</section>
