{{--
    Elenco di caratteristiche (titolo + testo), per tenant che lo usano ancora. Lista divisa da linee e numerata,
    non una griglia di card icona+titolo+testo; le icone del JSON non si mostrano piu' (decorazione).
    La home di LaravelPizza usa blocks.home.evening.
    @var string $title
    @var string|null $description
    @var array<int, array{title?: string, description?: string}> $features
    @see Themes/Meetup/docs/design-system.md
--}}
<section class="border-b border-line bg-surface-2/60 py-16 md:py-20" id="features" aria-labelledby="features-heading">
    <div class="container-site grid gap-8 lg:grid-cols-[1fr_1.6fr]">
        <div>
            @if(! empty($title))
                <h2 id="features-heading" class="max-w-[18ch] font-display text-3xl font-bold tracking-[-0.025em] text-ink md:text-4xl">{{ $title }}</h2>
            @endif
            @if(! empty($description))
                <p class="mt-3 max-w-[40ch] text-muted">{{ $description }}</p>
            @endif
        </div>
        @if(isset($features) && is_array($features))
            <ul class="divide-y divide-line border-y border-line" role="list">
                @foreach($features as $feature)
                    <li class="grid gap-1 py-5 sm:grid-cols-[14rem_1fr] sm:gap-6">
                        <h3 class="font-display text-lg font-semibold text-ink">{{ $feature['title'] ?? '' }}</h3>
                        <p class="text-muted">{{ $feature['description'] ?? '' }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
