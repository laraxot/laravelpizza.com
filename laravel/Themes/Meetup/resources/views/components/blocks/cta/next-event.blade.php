{{--
    Fascia finale a tutta larghezza, pomodoro pieno, senza gradiente ne' raggio: il prossimo evento vero con
    "Prenota il posto"; senza eventi in programma invita a creare l'account (o, da collegati, agli eventi).
    @see Themes/Meetup/docs/design-system.md
--}}
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    use Modules\Meetup\Actions\Event\GetNextPublicEventAction;

    $next = app(GetNextPublicEventAction::class)->execute()?->toBlockArray();
@endphp
<section class="bg-brand text-on-brand" aria-labelledby="cta-next-title" data-block="cta-next-event">
    <div class="container-site grid gap-8 py-14 md:py-16 lg:grid-cols-[1fr_auto] lg:items-center">
        <div>
            <h2 id="cta-next-title" class="font-display text-3xl leading-tight font-bold tracking-[-0.025em] md:text-4xl">
                {{ $next !== null ? __('pub_theme::site.cta.title') : __('pub_theme::site.cta.no_event_title') }}
            </h2>
            @if($next !== null)
                <p class="mt-3 text-lg font-medium tabular-nums">
                    {{ $next['title'] }} · {{ $next['date_label'] }} · {{ $next['location'] }}
                    @unless($next['is_full'])
                        · {{ trans_choice('pub_theme::site.next.spots_short', $next['spots_left'], ['count' => $next['spots_left']]) }}
                    @endunless
                </p>
                <p class="mt-2 max-w-[60ch]">{{ __('pub_theme::site.cta.text') }}</p>
            @else
                <p class="mt-3 max-w-[60ch] text-lg">{{ __('pub_theme::site.cta.no_event_text') }}</p>
            @endif
        </div>
        @if($next !== null)
            <a href="{{ $next['url'] }}#iscrizione" class="btn-on-brand h-12 px-6 text-base">{{ $next['is_full'] ? __('pub_theme::site.next.details') : __('pub_theme::site.next.save_seat') }}</a>
        @elseif(auth()->guest())
            <a href="{{ LaravelLocalization::localizeUrl('/auth/register') }}" class="btn-on-brand h-12 px-6 text-base">{{ __('pub_theme::site.cta.create_account') }}</a>
        @else
            <a href="{{ LaravelLocalization::localizeUrl('/events/past') }}" class="btn-on-brand h-12 px-6 text-base">{{ __('pub_theme::site.empty.past_events') }}</a>
        @endif
    </div>
</section>
