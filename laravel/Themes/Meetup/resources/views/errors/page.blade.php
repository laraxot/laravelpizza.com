{{--
    Pagina di errore del tema (403, 404, 419, 429) dentro il layout pubblico: menu, lingua e footer
    restano disponibili, così chi arriva da un link rotto trova subito la strada.
    Inclusa da laravel/resources/views/errors/{codice}.blade.php con ['code' => ...].
    500 e 503 usano invece errors/fallback.blade.php, che non tocca database né sessione.
    Stile del design system: Themes/Meetup/docs/design-system.md
--}}
@php
    $code = (string) ($code ?? 404);
    $title = __('pub_theme::errors.'.$code.'.title');
    $message = __('pub_theme::errors.'.$code.'.message');
    $localize = static fn (string $path): string => \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl($path);
@endphp

<x-layouts.app :title="$title" :description="$message">
    <section class="bg-bg px-5 py-20 md:py-28">
        <div class="container-site max-w-3xl">
            <p class="font-display text-8xl leading-none font-bold tracking-[-0.04em] text-brand-ink tabular-nums sm:text-9xl" aria-hidden="true">{{ $code }}</p>
            <h1 class="mt-6 font-display text-3xl font-bold tracking-[-0.025em] text-ink sm:text-4xl">
                <span class="sr-only">{{ __('pub_theme::errors.label') }} {{ $code }}: </span>{{ $title }}
            </h1>
            <p class="mt-3 max-w-[55ch] text-lg text-muted">{{ $message }}</p>

            <div class="mt-8 flex flex-wrap gap-3">
                @if($code === '419')
                    <a href="{{ url()->current() }}" class="btn-primary h-12 px-6 text-base">{{ __('pub_theme::errors.actions.reload') }}</a>
                @else
                    <a href="{{ $localize('/events') }}" class="btn-primary h-12 px-6 text-base">{{ __('pub_theme::errors.actions.events') }}</a>
                @endif
                <a href="{{ $localize('/') }}" class="btn-secondary h-12 px-6 text-base">{{ __('pub_theme::errors.actions.home') }}</a>
                @if($code === '403' && ! auth()->check())
                    <a href="{{ $localize('/auth/login') }}" class="btn-secondary h-12 px-6 text-base">{{ __('pub_theme::errors.actions.login') }}</a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
