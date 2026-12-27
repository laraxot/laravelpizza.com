{{--
    Prova sociale calcolata (GetCommunityStatsAction: incontri fatti, iscrizioni, citta'), voci a zero nascoste,
    e l'invito a proporre un talk o una sede verso la pagina contatti.
    @see Themes/Meetup/docs/design-system.md
    @see Modules/Meetup/docs/event-presentation-data.md
--}}
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    use Modules\Meetup\Actions\Event\GetCommunityStatsAction;

    $stats = array_filter(app(GetCommunityStatsAction::class)->execute(), static fn (int $value): bool => $value > 0);
@endphp
<section class="border-b border-line bg-bg py-16 md:py-20" aria-labelledby="community-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1.2fr_1fr] lg:items-end">
        <div>
            <h2 id="community-title" class="font-display text-sm font-bold tracking-wide text-muted uppercase">{{ __('pub_theme::site.stats.title') }}</h2>
            @if($stats !== [])
                <dl class="mt-4 grid grid-cols-3 gap-6" data-community-stats>
                    @foreach($stats as $key => $value)
                        <div>
                            <dt class="sr-only">{{ trans_choice('pub_theme::site.stats.'.$key, $value) }}</dt>
                            <dd>
                                <span class="block font-display text-5xl leading-none font-bold tracking-[-0.04em] text-ink tabular-nums md:text-6xl">{{ $value }}</span>
                                <span class="mt-2 block text-sm font-medium text-muted" aria-hidden="true">{{ trans_choice('pub_theme::site.stats.'.$key, $value) }}</span>
                            </dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>
        <div class="border-l-4 border-brand pl-6">
            <h3 class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::site.propose.title') }}</h3>
            <p class="mt-2 text-muted">{{ __('pub_theme::site.propose.text') }}</p>
            <a href="{{ LaravelLocalization::localizeUrl('/contact') }}" class="link mt-4 inline-block">{{ __('pub_theme::site.propose.cta') }}</a>
        </div>
    </div>
</section>
