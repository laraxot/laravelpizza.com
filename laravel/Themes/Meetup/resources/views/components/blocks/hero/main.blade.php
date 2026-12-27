{{--
    Hero generico (titolo, sottotitolo, descrizione, due pulsanti), per pagine CMS e tenant che non usano
    hero.next-event / hero.page. Stile del design system: allineato a sinistra, niente onde, icona o gradiente.
    @var string $title
    @var string|null $subtitle
    @var string|null $description
    @var array{label?: string, url?: string}|null $cta_primary
    @var array{label?: string, url?: string}|null $cta_secondary
    @see Themes/Meetup/docs/design-system.md
--}}
<section class="border-b border-line bg-bg">
    <div class="container-site py-16 md:py-24">
        @if(! empty($title))
            <h1 class="max-w-[18ch] font-display text-[clamp(2.4rem,1.4rem+4vw,4.5rem)] leading-[1] font-bold tracking-[-0.035em] text-ink">{{ $title }}</h1>
        @endif
        @if(! empty($subtitle))
            <p class="mt-5 max-w-[52ch] text-xl font-semibold text-ink">{{ $subtitle }}</p>
        @endif
        @if(! empty($description))
            <p class="mt-3 max-w-[60ch] text-lg leading-relaxed text-muted">{{ $description }}</p>
        @endif
        <div class="mt-8 flex flex-wrap gap-3">
            @guest
                @if(isset($cta_primary) && is_array($cta_primary))
                    <a href="{{ LaravelLocalization::localizeUrl($cta_primary['url'] ?? '/auth/register') }}" class="btn-primary h-12 px-6 text-base">
                        {{ $cta_primary['label'] ?? __('pub_theme::navigation.auth.register.label') }}
                    </a>
                @endif
            @else
                <a href="{{ LaravelLocalization::localizeUrl('/events') }}" class="btn-primary h-12 px-6 text-base">{{ __('pub_theme::common.actions.view_events.label') }}</a>
            @endguest
            {{-- Da collegati il primario porta gia' a /events: non si ripete lo stesso pulsante --}}
            @if(isset($cta_secondary) && is_array($cta_secondary) && (auth()->guest() || trim((string) ($cta_secondary['url'] ?? '/events'), '/') !== 'events'))
                <a href="{{ LaravelLocalization::localizeUrl($cta_secondary['url'] ?? '/events') }}" class="btn-secondary h-12 px-6 text-base">
                    {{ $cta_secondary['label'] ?? __('pub_theme::common.actions.view_events.label') }}
                </a>
            @endif
        </div>
    </div>
</section>
