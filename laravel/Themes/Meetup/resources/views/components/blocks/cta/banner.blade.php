{{--
    Fascia call-to-action generica (titolo, testo, pulsanti), per tenant che la usano ancora.
    Pomodoro pieno a tutta larghezza, senza gradiente ne' raggio. LaravelPizza usa blocks.cta.next-event (dati veri).
    @var string $title
    @var string|null $description
    @var array{label?: string, url?: string}|null $cta_primary
    @var array{label?: string, url?: string}|null $cta_secondary
    @see Themes/Meetup/docs/design-system.md
--}}
<section class="bg-brand text-on-brand">
    <div class="container-site grid gap-8 py-14 md:py-16 lg:grid-cols-[1fr_auto] lg:items-center">
        <div>
            @if(! empty($title))
                <h2 class="font-display text-3xl font-bold tracking-[-0.025em] md:text-4xl">{{ $title }}</h2>
            @endif
            @if(! empty($description))
                <p class="mt-3 max-w-[60ch] text-lg">{{ $description }}</p>
            @endif
        </div>
        <div class="flex flex-wrap gap-3">
            @guest
                @if(isset($cta_primary) && is_array($cta_primary))
                    <a href="{{ LaravelLocalization::localizeUrl($cta_primary['url'] ?? '/auth/register') }}" class="btn-on-brand h-12 px-6 text-base">
                        {{ $cta_primary['label'] ?? __('pub_theme::navigation.auth.register.label') }}
                    </a>
                @endif
            @else
                <a href="{{ LaravelLocalization::localizeUrl('/events') }}" class="btn-on-brand h-12 px-6 text-base">{{ __('pub_theme::common.actions.discover_events.label') }}</a>
            @endguest
            @if(isset($cta_secondary) && is_array($cta_secondary))
                <a href="{{ LaravelLocalization::localizeUrl($cta_secondary['url'] ?? '/events') }}" class="btn h-12 border border-white/70 px-6 text-base text-white hover:bg-white/10">
                    {{ $cta_secondary['label'] ?? __('pub_theme::common.actions.view_events.label') }}
                </a>
            @endif
        </div>
    </div>
</section>
