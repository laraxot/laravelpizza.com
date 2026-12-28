@php
    $eventInput = $event ?? null;
    $itemInput = $item ?? null;

    $eventModel = $eventInput instanceof \Modules\Meetup\Models\Event
        ? $eventInput
        : ($itemInput instanceof \Modules\Meetup\Models\Event ? $itemInput : null);

    // Fallback estremo: prova a caricare dallo slug0 se siamo in una rotta Folio
    if (! $eventModel && isset($slug0)) {
        $currentUser = auth()->user();
        $eventModel = \Modules\Meetup\Models\Event::query()
            ->visibleTo($currentUser instanceof \Modules\User\Models\User ? $currentUser : null)
            ->where('slug', $slug0)
            ->first();
    }

    $eventsIndexUrl = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/events');

    // Stato temporale a tre valori (in arrivo / in corso / concluso): Modules/Meetup/docs/event-timing-status.md
    $timingStatus = $eventModel?->timingStatus() ?? 'upcoming';
    $isUpcoming = $timingStatus === 'upcoming';
    $statusBadgeClass = match ($timingStatus) {
        'upcoming' => 'bg-green-700',
        'ongoing' => 'bg-amber-700',
        default => 'bg-slate-600',
    };

    // Senza data non si inventa "oggi": si dice che la data e' da definire
    $eventDate = $eventModel?->start_date
        ? \Illuminate\Support\Carbon::parse($eventModel->start_date)->translatedFormat('l, j F Y')
        : __('pub_theme::event.messages.date_tba.label');

    $eventTime = '';
    if ($eventModel?->start_date) {
        $start = \Illuminate\Support\Carbon::parse($eventModel->start_date);
        $end = $eventModel->end_date
            ? \Illuminate\Support\Carbon::parse($eventModel->end_date)
            : $start;
        $eventTime = $start->format('H:i').' - '.$end->format('H:i');
    }

    $attendeesCount = (int) ($eventModel->attendees_count ?? 0);
    $maxAttendees = (int) ($eventModel->max_attendees ?? 100);
    $availableSpots = max(0, $maxAttendees - $attendeesCount);
    $lowSpotsThreshold = max(5, (int) ceil($maxAttendees * 0.15));

    $socialShareData = ($eventModel && method_exists($eventModel, 'getSocialShareData'))
        ? $eventModel->getSocialShareData()
        : [];

    $schemaOrg = ($eventModel && method_exists($eventModel, 'toSchemaOrg'))
        ? $eventModel->toSchemaOrg()
        : null;

    $locationText = trim((string) ($eventModel->location ?? ''));
    $singleLineLocation = preg_replace('/\s+/', ' ', $locationText);
    $mapUrl = is_string($singleLineLocation) && $singleLineLocation !== ''
        ? 'https://www.google.com/maps/search/?api=1&query='.urlencode($singleLineLocation)
        : null;

    $attendanceModeValue = $eventModel?->event_attendance_mode;
    $attendanceModeKey = $attendanceModeValue instanceof \Modules\Meetup\Enums\EventAttendanceMode
        ? $attendanceModeValue->value
        : (is_string($attendanceModeValue) ? $attendanceModeValue : '');
    // Etichetta dall'enum (values.<case>.label, presente in tutte le lingue del modulo)
    $attendanceModeLabel = $attendanceModeKey !== ''
        ? (string) __('meetup::event_attendance_mode.values.'.$attendanceModeKey.'.label')
        : '';

    $registrationOpensAt = $eventModel?->registration_opens_at
        ? \Illuminate\Support\Carbon::parse($eventModel->registration_opens_at)->translatedFormat('j F Y H:i')
        : null;

    $organizer = $eventModel?->organizer;
    $organizerName = $organizer?->name;
    $organizerProfileUrl = null;
    if ($organizer) {
        $possibleProfileRoute = '/profile/'.$organizer->getRouteKey();
        // Check if profile page exists by testing the localized URL
        $organizerProfileUrl = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl($possibleProfileRoute);
    }

    $topicValues = [];
    $metaTopics = $eventModel?->meta_data['topics'] ?? null;
    if (is_array($metaTopics)) {
        foreach ($metaTopics as $metaTopic) {
            if (is_string($metaTopic) && $metaTopic !== '') {
                $topicValues[] = trim($metaTopic);
            }
        }
    }

    $keywordValues = [];
    $rawKeywords = $eventModel?->keywords;
    if (is_string($rawKeywords) && $rawKeywords !== '') {
        $decodedKeywords = json_decode($rawKeywords, true);
        if (is_array($decodedKeywords)) {
            foreach ($decodedKeywords as $decodedKeyword) {
                if (is_string($decodedKeyword) && $decodedKeyword !== '') {
                    $keywordValues[] = trim($decodedKeyword);
                }
            }
        } else {
            foreach (preg_split('/[,;]/', $rawKeywords) ?: [] as $keyword) {
                $keyword = trim((string) $keyword);
                if ($keyword !== '') {
                    $keywordValues[] = $keyword;
                }
            }
        }
    }

    $topics = array_values(array_unique(array_filter(array_merge($topicValues, $keywordValues))));

    // Dati gia' localizzati per copertina, riga della data e posti (Modules/Meetup/docs/event-presentation-data.md)
    $card = $eventModel?->toBlockArray() ?? [];
    $venue = $eventModel?->venue;
    $venueLine = $venue !== null ? trim(implode(', ', array_filter([(string) $venue->name, (string) $venue->address]))) : '';
    if ($venue !== null) {
        $mapQuery = trim(implode(' ', array_filter([(string) $venue->name, (string) $venue->address, (string) ($venue->city ?? $locationText)])));
        $mapUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($mapQuery);
    }
    // Programma: relatori e host collegati all'evento (tabella event_performer), solo dati reali
    $performers = $eventModel?->performers()->orderBy('order')->get() ?? collect();
    $currentUserId = auth()->id();
    $isRegistered = $eventModel !== null && $currentUserId !== null && $eventModel->isUserRegistered((string) $currentUserId);
    $canBook = $isUpcoming && $eventModel !== null && $eventModel->status === 'published' && ! $eventModel->isFull();
    $registrationUrl = $eventModel?->registration_url;
    $hasRegistrationUrl = is_string($registrationUrl) && $registrationUrl !== '';
    $bookingInfoOnly = $isUpcoming && ! $hasRegistrationUrl;
@endphp

{{-- Dettaglio evento: hero basso con copertina generata, quando/dove in una riga, riquadro "Prenota il posto"
     (#iscrizione, subito sotto la meta su mobile) e barra fissa in basso su mobile finche' il riquadro non e' visibile.
     @see Themes/Meetup/docs/design-system.md --}}
<div class="bg-bg">
    @if($eventModel)
        <section class="border-b border-line">
            <div class="container-site grid grid-cols-1 gap-8 py-8 md:py-12 lg:grid-cols-[1fr_26rem] lg:items-end lg:gap-12">
                <div>
                    <a href="{{ $eventsIndexUrl }}" class="mb-6 inline-flex h-11 items-center gap-1.5 text-sm font-semibold text-muted hover:text-ink">
                        <x-heroicon-o-chevron-left class="h-4 w-4" />
                        {{ __('pub_theme::event.actions.back_to_events.label') }}
                    </a>
                    <div class="mb-4 flex flex-wrap gap-2">
                        <span @class([
                            'badge',
                            'bg-surface-2 text-ink' => $timingStatus === 'upcoming',
                            'bg-ok text-on-ok' => $timingStatus === 'ongoing',
                            'bg-ink text-bg' => $timingStatus === 'past',
                        ]) data-timing-status="{{ $timingStatus }}">{{ __('pub_theme::event.status.'.$timingStatus.'.label') }}</span>
                        @if($attendanceModeLabel !== '')
                            <span class="badge border border-line text-ink">{{ $attendanceModeLabel }}</span>
                        @endif
                        @if((bool) $eventModel->is_accessible_for_free)
                            <span class="badge border border-line text-ink">{{ __('pub_theme::event.fields.free_entry.label') }}</span>
                        @endif
                    </div>
                    <h1 class="font-display text-[clamp(2.1rem,1.4rem+2.8vw,3.5rem)] leading-[1.04] font-bold tracking-[-0.03em] text-ink" @if($card['lang'] ?? null) lang="{{ $card['lang'] }}" @endif>
                        {{ $eventModel->title }}
                    </h1>
                    <p class="mt-4 text-lg font-medium text-ink first-letter:uppercase tabular-nums">
                        @if($eventModel->start_date)
                            <time datetime="{{ $eventModel->start_date->toIso8601String() }}">{{ $card['date_label'] ?? $eventDate }}</time>@if($eventTime !== '') · {{ $eventTime }}@endif
                        @else
                            {{ $eventDate }}
                        @endif
                        · {{ $locationText !== '' ? $locationText : __('pub_theme::event.messages.location_tba.label') }}
                    </p>
                </div>
                <x-event-cover :event="$card" size="hero" eager class="hidden aspect-[4/3] rounded-[var(--radius-card)] sm:block lg:aspect-[5/4]" />
            </div>
        </section>

        <div class="container-site grid grid-cols-1 gap-8 py-10 pb-28 lg:grid-cols-[1fr_24rem] lg:gap-12 lg:pb-16">
            {{-- Quando e dove: una riga per cella, data e orario insieme --}}
            <dl class="card grid gap-6 p-6 sm:grid-cols-2 lg:col-start-1">
                <div>
                    <dt class="text-sm font-semibold text-muted">{{ __('pub_theme::site.event.when') }}</dt>
                    <dd class="mt-1 font-semibold text-ink first-letter:uppercase tabular-nums">{{ $card['date_label'] ?? $eventDate }}</dd>
                    @if($eventTime !== '')
                        <dd class="text-ink tabular-nums">{{ $eventTime }}</dd>
                    @endif
                </div>
                <div>
                    <dt class="text-sm font-semibold text-muted">{{ __('pub_theme::site.event.where') }}</dt>
                    @if($venueLine !== '')
                        <dd class="mt-1 font-semibold text-ink">{{ $venueLine }}</dd>
                        <dd class="text-ink">{{ $locationText }}</dd>
                    @else
                        <dd class="mt-1 font-semibold whitespace-pre-line text-ink">{{ $locationText !== '' ? $locationText : __('pub_theme::event.messages.location_tba.label') }}</dd>
                    @endif
                    @if($mapUrl)
                        <dd class="mt-1">
                            <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="link text-sm">
                                {{ __('pub_theme::site.event.map') }}<span class="sr-only"> ({{ __('pub_theme::navigation.footer.opens_in_new_tab.label') }})</span>
                            </a>
                        </dd>
                    @endif
                </div>
            </dl>

            {{-- Riquadro dell'iscrizione: su mobile subito qui, su desktop colonna laterale fissa --}}
            <aside class="lg:col-start-2 lg:row-span-4 lg:row-start-1 lg:self-start">
                <div class="space-y-6 lg:sticky lg:top-24">
                    @if($isUpcoming)
                        <section id="iscrizione" class="card scroll-mt-24 p-6" aria-labelledby="join-title">
                            <h2 id="join-title" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::site.event.join_title') }}</h2>
                            <div class="mt-3" data-spots>
                                @if($availableSpots === 0)
                                    <p class="font-semibold text-ink">{{ __('pub_theme::site.next.full') }}</p>
                                @else
                                    <p class="flex flex-wrap items-center gap-2 text-ink tabular-nums">
                                        <span>{{ trans_choice('pub_theme::site.next.spots_of', $availableSpots, ['left' => $availableSpots, 'max' => $maxAttendees]) }}</span>
                                        @if($eventModel->hasFewSpotsLeft())
                                            <span class="badge bg-accent-fill text-on-accent">{{ trans_choice('pub_theme::site.next.few_left', $availableSpots, ['count' => $availableSpots]) }}</span>
                                        @endif
                                    </p>
                                @endif
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-line" aria-hidden="true">
                                    <div class="h-full rounded-full bg-brand" style="width: {{ $maxAttendees > 0 ? min(100, (int) round($attendeesCount / $maxAttendees * 100)) : 0 }}%"></div>
                                </div>
                            </div>

                            <div class="mt-5">
                                @if($hasRegistrationUrl)
                                    <a href="{{ $registrationUrl }}" target="_blank" rel="noopener noreferrer" class="btn-primary h-12 w-full text-base">
                                        {{ __('pub_theme::site.next.save_seat') }}<span class="sr-only"> ({{ __('pub_theme::navigation.footer.opens_in_new_tab.label') }})</span>
                                    </a>
                                @elseif($eventModel->status === 'published')
                                    {{-- Iscrizione sulla piattaforma (PRD FR-9/FR-10/FR-11) --}}
                                    @livewire(\Modules\Meetup\Http\Livewire\EventRegistration::class, ['event' => $eventModel], key('event-registration-'.$eventModel->getKey()))
                                @elseif($bookingInfoOnly)
                                    <p class="rounded-[var(--radius-control)] bg-surface-2 px-4 py-3 text-sm font-medium text-ink">
                                        {{ $availableSpots > 0 ? __('pub_theme::event.messages.registration_open_soon.label') : __('pub_theme::event.messages.sold_out.label') }}
                                    </p>
                                @endif
                            </div>

                            {{-- I-02: file .ics generato sul momento, nessun servizio esterno coinvolto --}}
                            @if($eventModel->start_date?->isFuture())
                                @php($ics = app(\Modules\Meetup\Actions\Event\BuildEventIcsAction::class))
                                <a href="data:text/calendar;charset=utf-8;base64,{{ base64_encode($ics->execute($eventModel)) }}"
                                   download="{{ $ics->filename($eventModel) }}"
                                   class="btn-secondary mt-3 w-full">
                                    <x-filament::icon icon="meetup-icon-calendar" class="h-4 w-4" aria-hidden="true" />
                                    {{ __('meetup::event_registration.add_to_calendar') }}
                                </a>
                            @endif
                        </section>
                    @endif

                    @if($organizerName)
                        <p class="text-sm text-muted">
                            @if($organizerProfileUrl)
                                {!! __('pub_theme::site.event.organized_by', ['name' => '<a href="'.e($organizerProfileUrl).'" class="font-semibold text-ink underline decoration-line underline-offset-4 hover:decoration-brand">'.e($organizerName).'</a>']) !!}
                            @else
                                {{ __('pub_theme::site.event.organized_by', ['name' => $organizerName]) }}
                            @endif
                        </p>
                    @endif

                    <section aria-labelledby="share-title">
                        <h2 id="share-title" class="mb-3 text-sm font-semibold text-muted">{{ __('pub_theme::event.actions.share_event.label') }}</h2>
                        <div class="flex flex-col gap-3">
                            <x-seo::social-share :data="$socialShareData" />
                        </div>
                    </section>
                </div>
            </aside>

            <div class="space-y-10 lg:col-start-1">
                @if($eventModel->description)
                    <section aria-labelledby="about-title">
                        <h2 id="about-title" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::event.fields.about_this_event.label') }}</h2>
                        <div class="mt-3 max-w-[65ch] text-lg leading-relaxed text-ink" @if($card['lang'] ?? null) lang="{{ $card['lang'] }}" @endif>
                            {!! nl2br(e($eventModel->description)) !!}
                        </div>
                    </section>
                @endif

                @if($performers->isNotEmpty())
                    <section aria-labelledby="program-title">
                        <h2 id="program-title" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::site.event.program') }}</h2>
                        <ol class="mt-4 divide-y divide-line border-y border-line" role="list">
                            {{-- Data e orario stanno gia' in "Quando": qui solo chi parla e chi presenta --}}
                            @foreach($performers as $performer)
                                <li class="grid gap-1 py-4 sm:grid-cols-[8rem_1fr]">
                                    <span class="text-sm font-semibold text-muted">{{ in_array($performer->type, ['speaker', 'host', 'moderator'], true) ? __('pub_theme::site.event.roles.'.$performer->type) : '' }}</span>
                                    <span>
                                        <span class="block font-semibold text-ink">{{ $performer->name }}@if($performer->company)<span class="font-normal text-muted"> · {{ $performer->company }}</span>@endif</span>
                                        @if($performer->bio)
                                            <span class="mt-1 block max-w-[60ch] text-muted">{{ $performer->bio }}</span>
                                        @endif
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif

                @if($registrationOpensAt || $eventModel->audience || $eventModel->typical_age_range || $topics !== [])
                    <section aria-labelledby="details-title">
                        <h2 id="details-title" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::event.fields.event_details.label') }}</h2>
                        <dl class="mt-4 grid gap-5 sm:grid-cols-2">
                            @if($registrationOpensAt)
                                <div>
                                    <dt class="text-sm font-semibold text-muted">{{ __('pub_theme::event.fields.registration_opens_at.label') }}</dt>
                                    <dd class="mt-1 text-ink">{{ $registrationOpensAt }}</dd>
                                </div>
                            @endif
                            @if($eventModel->audience)
                                <div>
                                    <dt class="text-sm font-semibold text-muted">{{ __('pub_theme::event.fields.audience.label') }}</dt>
                                    <dd class="mt-1 text-ink">{{ $eventModel->audience }}</dd>
                                </div>
                            @endif
                            @if($eventModel->typical_age_range)
                                <div>
                                    <dt class="text-sm font-semibold text-muted">{{ __('pub_theme::event.fields.typical_age_range.label') }}</dt>
                                    <dd class="mt-1 text-ink">{{ $eventModel->typical_age_range }}</dd>
                                </div>
                            @endif
                        </dl>
                        @if($topics !== [])
                            <p class="mt-5 mb-2 text-sm font-semibold text-muted">{{ __('pub_theme::event.fields.topics.label') }}</p>
                            <ul class="flex flex-wrap gap-2" role="list">
                                @foreach($topics as $topic)
                                    <li class="badge bg-surface-2 text-ink">{{ $topic }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endif

                <section aria-labelledby="attendees-title">
                    <h2 id="attendees-title" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::event.fields.attendees.label') }}</h2>
                    {{-- Solo il numero reale di iscritti: niente avatar con iniziali inventate --}}
                    @if($attendeesCount > 0)
                        <p class="mt-2 text-ink tabular-nums">{{ trans_choice('pub_theme::event.fields.people_joined.label', $attendeesCount, ['count' => $attendeesCount]) }}</p>
                    @else
                        <p class="mt-2 text-ink">{{ __('pub_theme::event.messages.no_one_joined_yet.label') }} <span class="text-muted">{{ __('pub_theme::event.messages.be_the_first_to_join.label') }}</span></p>
                    @endif
                </section>
            </div>
        </div>

        {{-- Barra fissa su mobile: posti + "Prenota il posto" verso il riquadro; JS la nasconde quando il riquadro e' visibile --}}
        @if($canBook && ! $isRegistered)
            <div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface/95 px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] backdrop-blur lg:hidden" data-sticky-cta role="region" aria-label="{{ __('pub_theme::site.event.sticky_label') }}">
                <div class="mx-auto flex max-w-xl items-center gap-4">
                    <p class="min-w-0 flex-1 text-sm leading-tight text-ink tabular-nums">
                        <span class="block font-semibold">{{ trans_choice('pub_theme::site.next.spots_short', $availableSpots, ['count' => $availableSpots]) }}</span>
                        @if((bool) $eventModel->is_accessible_for_free)
                            <span class="text-muted">{{ __('pub_theme::site.next.free') }}</span>
                        @endif
                    </p>
                    <a href="#iscrizione" class="btn-primary h-12 px-6 text-base">{{ __('pub_theme::site.next.save_seat') }}</a>
                </div>
            </div>
        @endif
    @else
        <div class="container-site flex min-h-[60vh] flex-col items-center justify-center py-16 text-center">
            <h2 class="font-display text-3xl font-bold text-ink">{{ __('pub_theme::event.messages.no_events_found.label') }}</h2>
            <p class="mt-2 mb-8 text-muted">{{ __('pub_theme::event.messages.check_back_later.label') }}</p>
            <a href="{{ $eventsIndexUrl }}" class="btn-primary">{{ __('pub_theme::event.actions.back_to_events.label') }}</a>
        </div>
    @endif
</div>

@push('head')
    @if($schemaOrg)
        <script type="application/ld+json">
{!! json_encode($schemaOrg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endif
@endpush
