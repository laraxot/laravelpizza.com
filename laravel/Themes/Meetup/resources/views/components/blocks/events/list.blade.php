@props([
    'data' => [],
    'title' => null,
    'description' => null,
    'events' => [],
])

@php
    use Illuminate\Support\Js;
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    use Modules\Meetup\Actions\Event\GetUserRegisteredEventsAction;
    use Modules\Meetup\Actions\Event\SearchPublicEventsAction;

    /*
     * Sorgenti dei dati (chiave `events_source` del blocco nel JSON della pagina CMS):
     * - public          elenco pubblico, `timing` upcoming|past, filtri citta'/date dalla query string (FR-5, FR-6, FR-8)
     * - user_subscribed eventi a cui e' iscritto l'utente autenticato ("I miei eventi")
     * - (nessuna)       eventi passati dal CMS o `query` generica, come prima
     * La logica sta nelle Action del modulo Meetup: qui si sceglie solo quale chiamare.
     */
    $source = $data['events_source'] ?? null;
    $timing = ($data['timing'] ?? SearchPublicEventsAction::UPCOMING) === SearchPublicEventsAction::PAST
        ? SearchPublicEventsAction::PAST
        : SearchPublicEventsAction::UPCOMING;
    $showSearch = $source === 'public' && (bool) ($data['show_search'] ?? true);
    $filters = [
        'city' => is_string(request()->query('city')) ? request()->query('city') : '',
        'from' => is_string(request()->query('from')) ? request()->query('from') : '',
        'until' => is_string(request()->query('until')) ? request()->query('until') : '',
    ];
    $hasActiveFilters = implode('', $filters) !== '';
    $cities = [];

    $eventsData = $events ?: ($data['events'] ?? []);

    if ($source === 'public') {
        $search = app(SearchPublicEventsAction::class);
        // `skip`: in home il primo evento e' gia' nella prima schermata (hero.next-event), qui gli altri
        $skip = max(0, (int) ($data['skip'] ?? 0));
        $eventsData = $search->execute($timing, $filters, (int) ($data['limit'] ?? 50) + $skip)
            ->skip($skip)
            ->map(fn ($item) => $item->toBlockArray())
            ->values()
            ->all();
        $cities = $showSearch ? $search->cities($timing) : [];
    } elseif ($source === 'user_subscribed') {
        $currentUser = auth()->user();
        $eventsData = $currentUser === null
            ? []
            : app(GetUserRegisteredEventsAction::class)
                ->execute((string) $currentUser->getAuthIdentifier())
                ->map(fn ($item) => $item->toBlockArray())
                ->all();
    } elseif (empty($eventsData) && isset($data['query']['model'])) {
        // Di norma la query l'ha gia' risolta il CMS (BlockData); qui solo se il blocco arriva senza dati.
        $wrapIn = is_string($data['query']['wrap_in'] ?? null) ? $data['query']['wrap_in'] : 'items';
        $eventsData = app(\Modules\Cms\Actions\ResolveBlockQueryAction::class)->execute($data['query'])[$wrapIn] ?? [];
    }

    $title = $title ?? ($data['title'] ?? null);
    $description = $description ?? ($data['description'] ?? null);
    // Ogni card con le stesse chiavi: i dati possono venire anche dal JSON del CMS, con chiavi mancanti
    $events = array_map(static fn (array $event): array => array_merge($event, [
        'url' => (string) ($event['url'] ?? '#'),
        // upcoming | ongoing | past: Modules/Meetup/docs/event-timing-status.md
        'timing_status' => in_array($event['timing_status'] ?? null, ['upcoming', 'ongoing'], true) ? $event['timing_status'] : 'past',
        'image' => is_string($event['image'] ?? null) && $event['image'] !== '' ? $event['image'] : null,
        'title' => (string) ($event['title'] ?? ''),
        'description' => (string) ($event['description'] ?? ''),
        'date' => (string) ($event['date'] ?? ''),
        'time' => (string) ($event['time'] ?? ''),
        'location' => (string) ($event['location'] ?? ''),
        // Card con dati per decidere (Event::toBlockArray): assenti se i dati arrivano dal JSON del CMS
        'date_label' => (string) ($event['date_label'] ?? ($event['date'] ?? '')),
        'spots_left' => is_int($event['spots_left'] ?? null) ? $event['spots_left'] : null,
        'few_spots_left' => (bool) ($event['few_spots_left'] ?? false),
        'is_full' => (bool) ($event['is_full'] ?? false),
        'is_free' => (bool) ($event['is_free'] ?? false),
        // Lingua del testo se diversa da quella della pagina (attributo lang, WCAG 3.1.2)
        'lang' => is_string($event['lang'] ?? null) ? $event['lang'] : null,
    ]), array_values(array_filter($eventsData, 'is_array')));
    $counts = [
        'all' => count($events),
        'upcoming' => count(array_filter($events, static fn (array $event): bool => $event['timing_status'] === 'upcoming')),
        'past' => count(array_filter($events, static fn (array $event): bool => $event['timing_status'] === 'past')),
    ];
    $baseUrl = LaravelLocalization::localizeUrl('/'.($timing === SearchPublicEventsAction::PAST ? 'events/past' : 'events'));
    $otherUrl = LaravelLocalization::localizeUrl('/'.($timing === SearchPublicEventsAction::PAST ? 'events' : 'events/past'));
    $showTimingFilter = $source === null && (bool) ($data['show_filters'] ?? true);
    // Titoli delle card un livello sotto quello del blocco (h1 -> h2, h2 -> h3): ordine dei titoli valido
    $cardHeading = $title && ($data['heading_level'] ?? 'h1') === 'h2' ? 'h3' : 'h2';
    // In home la sezione sparisce se non ci sono altri eventi oltre a quello della prima schermata
    $hideWhenEmpty = (bool) ($data['hide_when_empty'] ?? false);
@endphp

@if(! ($hideWhenEmpty && $counts['all'] === 0))
{{-- Stili: design system del tema (Themes/Meetup/docs/design-system.md). Card con copertina generata dai dati reali. --}}
<section class="bg-bg py-14 md:py-20" x-data="{ filter: 'all', counts: {{ Js::from($counts) }} }">
    <div class="container-site">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                @if($title)
                    {{-- In home il titolo della pagina e' gia' nel hero: qui un h2 (un solo h1 per pagina) --}}
                    @if(($data['heading_level'] ?? 'h1') === 'h2')
                        <h2 class="font-display text-3xl leading-tight font-bold tracking-[-0.025em] text-ink md:text-4xl">{{ $title }}</h2>
                    @else
                        <h1 class="font-display text-[clamp(2.25rem,1.6rem+2.6vw,3.5rem)] leading-[1.05] font-bold tracking-[-0.03em] text-ink">{{ $title }}</h1>
                    @endif
                @endif
                @if($description)
                    <p class="mt-3 max-w-[60ch] text-lg text-muted">{{ $description }}</p>
                @endif
            </div>
            @if($source === 'public' && ! $showSearch)
                <a href="{{ LaravelLocalization::localizeUrl('/events') }}" class="btn-secondary self-start md:self-end">
                    {{ __('pub_theme::events.search.see_all') }}
                </a>
            @elseif($source === 'public')
                <a href="{{ $otherUrl }}" class="btn-secondary self-start md:self-end">
                    {{ __('pub_theme::events.search.'.($timing === SearchPublicEventsAction::PAST ? 'show_upcoming' : 'show_past')) }}
                </a>
            @endif
        </div>

        {{-- Filtri lato server (FR-8): GET, URL condivisibile, funziona anche senza JavaScript --}}
        @if($showSearch)
            <form method="GET" action="{{ $baseUrl }}" class="card mb-10 grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-4" role="search" aria-label="{{ __('pub_theme::events.search.label') }}">
                <label class="block">
                    <span class="field-label">{{ __('pub_theme::events.search.city') }}</span>
                    <select name="city" class="field">
                        <option value="">{{ __('pub_theme::events.search.all_cities') }}</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" @selected($filters['city'] === $city)>{{ $city }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="field-label">{{ __('pub_theme::events.search.from') }}</span>
                    <input type="date" name="from" value="{{ $filters['from'] }}" class="field">
                </label>
                <label class="block">
                    <span class="field-label">{{ __('pub_theme::events.search.until') }}</span>
                    <input type="date" name="until" value="{{ $filters['until'] }}" class="field">
                </label>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary flex-1">
                        {{ __('pub_theme::events.search.apply') }}
                    </button>
                    @if($hasActiveFilters)
                        <a href="{{ $baseUrl }}" class="btn-secondary">
                            {{ __('pub_theme::events.search.reset') }}
                        </a>
                    @endif
                </div>
            </form>
        @endif

        {{-- Filtro in pagina (solo per elenchi che mescolano futuri e passati) --}}
        @if($showTimingFilter)
            <div class="flex flex-wrap gap-3 pb-8">
                @foreach(['all', 'upcoming', 'past'] as $option)
                    <button type="button"
                        @click="filter = '{{ $option }}'"
                        :aria-pressed="(filter === '{{ $option }}').toString()"
                        :class="filter === '{{ $option }}' ? 'btn-primary' : 'btn-secondary'"
                        class="btn-secondary">
                        {{ __('pub_theme::events.status.'.$option.'.label') }}
                    </button>
                @endforeach
            </div>
        @endif

        {{-- Card generate dal server: link e titoli sono nell'HTML che Google legge subito, senza eseguire JavaScript
             (Themes/Meetup/docs/seo.md). Alpine filtra solo con x-show. --}}
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3" role="list">
            @foreach($events as $index => $event)
                <li @if($showTimingFilter) x-show="filter === 'all' || filter === '{{ $event['timing_status'] }}'" @endif>
                    <article class="card group relative flex h-full flex-col overflow-hidden transition-colors duration-150 hover:border-brand" data-event-card>
                        <div class="relative">
                            <x-event-cover :event="$event" :eager="$index < 3" />
                            @if($event['timing_status'] === 'ongoing')
                                <span class="badge absolute top-3 right-3 bg-ok text-on-ok">{{ __('pub_theme::event.status.ongoing.label') }}</span>
                            @elseif($event['timing_status'] === 'upcoming' && $source === 'user_subscribed')
                                {{-- "I miei eventi": chi ha il posto non deve leggere "Posti esauriti" --}}
                                <span class="badge absolute top-3 right-3 bg-ok text-on-ok">{{ __('pub_theme::site.next.registered') }}</span>
                            @elseif($event['timing_status'] === 'upcoming' && $event['is_full'])
                                <span class="badge absolute top-3 right-3 bg-ink text-bg">{{ __('pub_theme::site.next.full') }}</span>
                            @elseif($event['timing_status'] === 'past' && $source !== 'public')
                                <span class="badge absolute top-3 right-3 bg-surface text-ink">{{ __('pub_theme::event.status.past.label') }}</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-sm font-semibold text-brand-ink first-letter:uppercase tabular-nums">{{ $event['date_label'] }}</p>
                            <{{ $cardHeading }} class="mt-1 font-display text-xl leading-snug font-semibold tracking-[-0.01em] text-ink">
                                <a href="{{ $event['url'] }}" @if($event['lang']) lang="{{ $event['lang'] }}" @endif class="decoration-2 underline-offset-4 after:absolute after:inset-0 group-hover:underline">{{ $event['title'] }}</a>
                            </{{ $cardHeading }}>
                            <p class="mt-2 text-sm text-muted tabular-nums">
                                {{ collect([$event['location'], $event['time']])->filter()->implode(' · ') }}
                            </p>
                            @if($event['description'])
                                <p class="mt-3 line-clamp-2 text-[0.9375rem] text-muted" @if($event['lang']) lang="{{ $event['lang'] }}" @endif>{{ $event['description'] }}</p>
                            @endif
                            <div class="mt-auto flex items-center justify-between gap-3 pt-5 text-sm">
                                <span class="flex flex-wrap items-center gap-2 text-ink tabular-nums">
                                    @if($event['timing_status'] !== 'past' && $event['spots_left'] !== null && ! $event['is_full'] && $source !== 'user_subscribed')
                                        @if($event['few_spots_left'])
                                            <span class="badge bg-accent-fill text-on-accent">{{ trans_choice('pub_theme::site.next.few_left', $event['spots_left'], ['count' => $event['spots_left']]) }}</span>
                                        @else
                                            <span>{{ trans_choice('pub_theme::site.next.spots_short', $event['spots_left'], ['count' => $event['spots_left']]) }}</span>
                                        @endif
                                    @endif
                                    @if($event['is_free'] && $event['timing_status'] !== 'past')
                                        <span class="text-muted">· {{ __('pub_theme::site.next.free') }}</span>
                                    @endif
                                </span>
                                <span class="inline-flex items-center gap-1 font-semibold text-brand-ink" aria-hidden="true">
                                    {{ __('pub_theme::site.card.details') }}
                                    <x-heroicon-m-arrow-right class="h-4 w-4" />
                                </span>
                            </div>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>

        <div x-show="counts[filter] === 0" @if($counts['all'] > 0) style="display: none" @endif class="card mx-auto max-w-xl px-6 py-12 text-center">
            @if($hasActiveFilters)
                <{{ $cardHeading }} class="font-display text-xl font-semibold text-ink">{{ __('pub_theme::events.search.no_results') }}</{{ $cardHeading }}>
                <a href="{{ $baseUrl }}" class="link mt-3 inline-block">{{ __('pub_theme::events.search.reset') }}</a>
            @elseif($source === 'user_subscribed')
                {{-- "I miei eventi" vuoto: messaggio specifico e via verso gli eventi --}}
                <{{ $cardHeading }} class="font-display text-xl font-semibold text-ink">{{ __('pub_theme::event.messages.no_registrations.label') }}</{{ $cardHeading }}>
                <a href="{{ LaravelLocalization::localizeUrl('/events') }}" class="btn-primary mt-5">{{ __('pub_theme::event.actions.browse_events.label') }}</a>
            @else
                <{{ $cardHeading }} class="font-display text-xl font-semibold text-ink">{{ __('pub_theme::event.messages.no_events_found.label') }}</{{ $cardHeading }}>
                <p class="mt-2 text-muted">{{ __('pub_theme::event.messages.check_back_later.label') }}</p>
                @if($timing === SearchPublicEventsAction::UPCOMING && $source === 'public')
                    <a href="{{ LaravelLocalization::localizeUrl('/events/past') }}" class="btn-secondary mt-5">{{ __('pub_theme::site.empty.past_events') }}</a>
                @endif
            @endif
        </div>
    </div>
</section>
@endif
