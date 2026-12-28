{{--
    Prima schermata della home: il prossimo meetup reale (data, citta', posti liberi) con "Prenota il posto" verso
    l'iscrizione nel dettaglio. Senza eventi futuri: stato vuoto con l'ultimo incontro concluso e "Proponi un talk".
    Dati: GetNextPublicEventAction (modulo Meetup) e Event::toBlockArray(); nessun testo o numero scritto a mano.
    @see Themes/Meetup/docs/design-system.md
    @see Modules/Meetup/docs/event-presentation-data.md
--}}
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    use Modules\Meetup\Actions\Event\GetNextPublicEventAction;

    $nextAction = app(GetNextPublicEventAction::class);
    $nextModel = $nextAction->execute();
    $next = $nextModel?->toBlockArray();
    $last = $next === null ? $nextAction->lastPast()?->toBlockArray() : null;
    $eventsUrl = LaravelLocalization::localizeUrl('/events');
@endphp

<section class="border-b border-line bg-bg" aria-labelledby="home-hero-title" data-block="hero-next-event">
    <div class="container-site grid items-center gap-10 py-12 md:py-16 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14 lg:py-20">
        <div>
            <h1 id="home-hero-title" class="font-display text-[clamp(2.6rem,1.4rem+4.6vw,5rem)] leading-[0.98] font-bold tracking-[-0.035em] text-ink">
                {{ __('pub_theme::site.hero.title') }}
            </h1>
            <p class="mt-5 max-w-[46ch] text-lg leading-relaxed text-muted md:text-xl">
                {{ __('pub_theme::site.hero.lead') }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @if($next !== null)
                    <a href="{{ $next['url'] }}#iscrizione" class="btn-primary h-12 px-6 text-base" data-cta="save-seat">
                        {{ $next['is_full'] ? __('pub_theme::site.next.details') : __('pub_theme::site.next.save_seat') }}
                    </a>
                @endif
                <a href="{{ $eventsUrl }}" class="btn-secondary h-12 px-6 text-base">{{ __('pub_theme::site.next.all_events') }}</a>
            </div>
        </div>

        @if($next !== null)
            {{-- Card del prossimo incontro: tutta cliccabile, la data e' l'elemento piu' grande --}}
            <article class="card group relative overflow-hidden" data-next-event="{{ $next['slug'] }}">
                <x-event-cover :event="$next" eager />
                <div class="p-6 lg:p-7">
                    <p class="text-sm font-semibold text-brand-ink">{{ __('pub_theme::site.next.label') }}</p>
                    <h2 class="mt-1.5 font-display text-2xl leading-tight font-bold tracking-[-0.02em] text-ink md:text-[1.75rem]">
                        <a href="{{ $next['url'] }}" @if($next['lang'] ?? null) lang="{{ $next['lang'] }}" @endif class="after:absolute after:inset-0 group-hover:underline decoration-2 underline-offset-4">{{ $next['title'] }}</a>
                    </h2>
                    <p class="mt-3 text-base font-medium text-ink first-letter:uppercase tabular-nums">
                        <time datetime="{{ $nextModel?->start_date?->toIso8601String() }}">{{ $next['date_label'] }} · {{ $next['start_time'] }}</time>
                        · {{ $next['venue_name'] ? $next['venue_name'].', ' : '' }}{{ $next['location'] }}
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-2 text-sm text-muted tabular-nums">
                        @if($next['is_full'])
                            <span class="badge bg-surface-2 text-ink">{{ __('pub_theme::site.next.full') }}</span>
                        @else
                            <span>{{ trans_choice('pub_theme::site.next.spots_of', $next['spots_left'], ['left' => $next['spots_left'], 'max' => $next['attendees_max']]) }}</span>
                            @if($next['few_spots_left'])
                                <span class="badge bg-accent-fill text-on-accent">{{ trans_choice('pub_theme::site.next.few_left', $next['spots_left'], ['count' => $next['spots_left']]) }}</span>
                            @endif
                        @endif
                        @if($next['is_free'])
                            <span class="badge border border-line text-ink">{{ __('pub_theme::site.next.free') }}</span>
                        @endif
                    </div>
                </div>
            </article>
        @else
            {{-- Stato vuoto: niente evento inventato. L'ultimo incontro, se c'e', e le due strade utili. --}}
            <div class="card p-6 lg:p-8" data-next-event="none">
                <h2 class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::site.empty.title') }}</h2>
                <p class="mt-2 text-muted">{{ __('pub_theme::site.empty.text') }}</p>
                @if($last !== null)
                    <a href="{{ $last['url'] }}" class="mt-6 flex items-center gap-4 rounded-[var(--radius-card)] border border-line p-3 hover:border-brand">
                        <x-event-cover :event="$last" size="mini" class="w-28 shrink-0 rounded-md" />
                        <span>
                            <span class="block text-sm font-semibold text-brand-ink">{{ __('pub_theme::site.empty.last_label') }}</span>
                            <span class="mt-0.5 block font-semibold text-ink">{{ $last['title'] }}</span>
                            <span class="block text-sm text-muted">{{ $last['date_label'] }} · {{ $last['location'] }}</span>
                        </span>
                    </a>
                @endif
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ LaravelLocalization::localizeUrl('/events/past') }}" class="btn-secondary">{{ __('pub_theme::site.empty.past_events') }}</a>
                    <a href="{{ LaravelLocalization::localizeUrl('/contact') }}" class="btn-ghost">{{ __('pub_theme::site.empty.propose') }}</a>
                </div>
            </div>
        @endif
    </div>
</section>
