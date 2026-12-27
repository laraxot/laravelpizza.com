{{--
    Copertina tipografica di un evento senza immagine: l'informazione stessa (citta', giorno, mese, ora), tutta dai dati
    reali di Event::toBlockArray(). Fondo pomodoro per i futuri, superficie neutra per i passati; il taglio a fetta in
    basso e' l'unico segno grafico del marchio. Con un'immagine caricata dal pannello mostra la foto.
    Props: event (array di toBlockArray), size = card | hero | mini (miniatura senza citta'), eager = immagine senza lazy loading.
    @see Themes/Meetup/docs/design-system.md
--}}
@props(['event' => [], 'size' => 'card', 'eager' => false])
@php
    $isPast = ($event['timing_status'] ?? 'upcoming') === 'past';
    $hasDate = (bool) ($event['has_date'] ?? true);
    $isHero = $size === 'hero';
    $isMini = $size === 'mini';
@endphp
<div {{ $attributes->class([
    'slice-cut relative overflow-hidden',
    'aspect-[16/9]' => ! $isHero,
    'bg-brand text-on-brand' => ! $isPast,
    'bg-surface-2 text-ink' => $isPast,
]) }}>
    @if(! empty($event['image']))
        <img src="{{ $event['image'] }}" alt="" class="absolute inset-0 h-full w-full object-cover" width="1280" height="720" @unless($eager) loading="lazy" @endunless decoding="async">
    @else
        <div @class([
            'absolute inset-0 flex flex-col justify-between',
            'p-5 pb-[12%]' => ! $isHero && ! $isMini,
            'p-2.5 pb-[14%]' => $isMini,
            'p-6 pb-[10%] sm:p-10 sm:pb-[8%]' => $isHero,
        ]) aria-hidden="true">
            <div @class(['flex items-start justify-between gap-4 text-sm font-semibold tracking-wide uppercase', 'invisible' => $isMini])>
                <span class="truncate">{{ $event['location'] ?? '' }}</span>
                @if($hasDate && ! empty($event['start_time']))
                    <span class="tabular-nums">{{ $event['start_time'] }}</span>
                @endif
            </div>
            @if($hasDate)
                <div class="flex items-end gap-3 leading-none">
                    <span @class([
                        'font-display font-bold tracking-[-0.04em] tabular-nums',
                        'text-7xl' => ! $isHero && ! $isMini,
                        'text-3xl' => $isMini,
                        'text-8xl sm:text-9xl' => $isHero,
                    ])>{{ $event['day'] ?? '' }}</span>
                    <span @class(['font-display', 'pb-2' => ! $isMini, 'pb-0.5' => $isMini])>
                        <span @class(['block font-semibold', 'text-xl' => ! $isHero && ! $isMini, 'text-xs' => $isMini, 'text-2xl sm:text-3xl' => $isHero])>{{ $isMini ? ($event['month_short'] ?? '') : ($event['month'] ?? '') }}</span>
                        @unless($isMini)
                            <span @class(['block font-medium', 'text-sm' => ! $isHero, 'text-base sm:text-lg' => $isHero])>{{ $event['weekday_short'] ?? '' }}</span>
                        @endunless
                    </span>
                </div>
            @endif
        </div>
    @endif
</div>
