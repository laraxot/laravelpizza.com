{{--
/**
 * Header del sito: logo, Eventi / Chi siamo / Contatti, lingua, tema chiaro/scuro, Accedi e "Prenota il posto".
 * Segue il tema (token del design system), niente SVG inline (icone da file o heroicons).
 * Il pulsante principale porta al prossimo evento aperto (GetNextPublicEventAction); senza eventi, alla registrazione.
 * Menu mobile, interruttore del tema ed Esc: resources/js/app.js.
 * @see Themes/Meetup/docs/design-system.md
 * @see Themes/Meetup/docs/front-office-audit-fixes.md
 */
--}}
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    use Modules\Meetup\Actions\Event\GetNextPublicEventAction;

    $next = app(GetNextPublicEventAction::class)->execute();
    $openNext = $next !== null && ! $next->isFull() ? $next : null;
    $primaryUrl = $openNext !== null
        ? LaravelLocalization::localizeUrl('/events/'.$openNext->slug).'#iscrizione'
        : LaravelLocalization::localizeUrl('/auth/register');
    $primaryLabel = $openNext !== null ? __('pub_theme::site.next.save_seat') : __('pub_theme::navigation.auth.register.label');
    $links = [
        '/events' => __('pub_theme::navigation.sections.events.label'),
        '/about' => __('pub_theme::navigation.about'),
        '/contact' => __('pub_theme::navigation.contact'),
    ];
    $currentPath = '/'.implode('/', array_slice(request()->segments(), 1));
    $navLink = 'inline-flex h-11 items-center whitespace-nowrap rounded-[var(--radius-control)] px-3 text-[0.9375rem] font-medium text-ink hover:bg-surface-2';
@endphp
<header class="sticky top-0 z-50 border-b border-line bg-bg/95 backdrop-blur supports-[backdrop-filter]:bg-bg/85" id="main-navigation">
    <nav class="container-site" aria-label="{{ __('pub_theme::navigation.main') }}">
        <div class="flex h-16 items-center justify-between gap-4">
            <a href="{{ LaravelLocalization::localizeUrl('/') }}" class="flex min-w-0 items-center gap-2.5 rounded-[var(--radius-control)] sm:shrink-0">
                <x-filament::icon icon="meetup-logo" class="h-10 w-10 shrink-0 text-brand" aria-hidden="true" />
                <span class="font-display text-lg leading-tight font-bold tracking-[-0.02em] text-ink sm:whitespace-nowrap">{{ __('pub_theme::navigation.site_title') }}</span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                @foreach($links as $path => $label)
                    <a href="{{ LaravelLocalization::localizeUrl($path) }}" class="{{ $navLink }}" @if(str_starts_with($currentPath, $path)) aria-current="page" @endif data-nav-link>{{ $label }}</a>
                @endforeach
            </div>

            <div class="hidden items-center gap-2 lg:flex">
                <x-ui.language-switcher />
                <button type="button" class="inline-grid h-11 w-11 place-items-center rounded-[var(--radius-control)] text-ink hover:bg-surface-2" data-theme-toggle aria-pressed="false" aria-label="{{ __('pub_theme::site.theme.toggle') }}" title="{{ __('pub_theme::site.theme.toggle') }}">
                    <x-filament::icon icon="heroicon-o-moon" class="h-5 w-5 dark:hidden" />
                    <x-filament::icon icon="heroicon-o-sun" class="hidden h-5 w-5 dark:block" />
                </button>
                @guest
                    <a href="{{ LaravelLocalization::localizeUrl('/auth/login') }}" class="btn-ghost">{{ __('pub_theme::navigation.auth.login.label') }}</a>
                    <a href="{{ $primaryUrl }}" class="btn-primary" data-header-cta>{{ $primaryLabel }}</a>
                @else
                    @if($openNext !== null)
                        <a href="{{ $primaryUrl }}" class="btn-primary" data-header-cta>{{ $primaryLabel }}</a>
                    @endif
                    {{-- Menu utente del modulo User (vista con colori per fondo scuro): .lp-user-menu in custom.css lo porta sui token --}}
                    <div class="lp-user-menu">@livewire(\Modules\User\Filament\Widgets\UserDropdown::class)</div>
                @endguest
            </div>

            {{-- Apertura, icona e aria-expanded gestiti da resources/js/app.js (Esc chiude e riporta il focus qui) --}}
            <button id="mobile-menu-button" type="button"
                    class="inline-grid h-11 w-11 shrink-0 place-items-center rounded-[var(--radius-control)] text-ink hover:bg-surface-2 lg:hidden"
                    aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('pub_theme::navigation.sections.toggle_mobile_menu.label') }}">
                <x-filament::icon icon="meetup-icon-menu" class="h-6 w-6" aria-hidden="true" data-menu-icon="open" />
                <x-filament::icon icon="meetup-icon-close" class="hidden h-6 w-6" aria-hidden="true" data-menu-icon="close" />
            </button>
        </div>

        {{-- Header fisso: su schermi bassi (telefono in orizzontale, zoom) il menu scorre al suo interno --}}
        <div id="mobile-menu" class="hidden max-h-[calc(100dvh-4rem)] overflow-y-auto overscroll-contain border-t border-line pt-3 pb-6 lg:hidden">
            <div class="flex flex-col gap-1">
                @foreach($links as $path => $label)
                    <a href="{{ LaravelLocalization::localizeUrl($path) }}" class="flex h-12 items-center rounded-[var(--radius-control)] px-3 text-base font-medium text-ink hover:bg-surface-2" @if(str_starts_with($currentPath, $path)) aria-current="page" @endif data-nav-link>{{ $label }}</a>
                @endforeach
            </div>

            <div class="mt-3 flex items-center gap-2 border-t border-line pt-3">
                <div class="flex-1"><x-ui.language-switcher mobile /></div>
                <button type="button" class="inline-flex h-12 items-center gap-2 rounded-[var(--radius-control)] border border-line px-3 text-sm font-medium text-ink hover:bg-surface-2" data-theme-toggle aria-pressed="false">
                    <x-filament::icon icon="heroicon-o-moon" class="h-5 w-5 dark:hidden" />
                    <x-filament::icon icon="heroicon-o-sun" class="hidden h-5 w-5 dark:block" />
                    <span>{{ __('pub_theme::site.theme.toggle') }}</span>
                </button>
            </div>

            @guest
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a href="{{ LaravelLocalization::localizeUrl('/auth/login') }}" class="btn-secondary">{{ __('pub_theme::navigation.auth.login.label') }}</a>
                    <a href="{{ $primaryUrl }}" class="btn-primary">{{ $primaryLabel }}</a>
                </div>
            @else
                @php
                    // Foto del profilo oppure iniziali locali: nessuna richiesta a Gravatar
                    $mobileUser = Auth::user();
                    $mobileAvatarUrl = (string) ($mobileUser->profile?->getAvatarUrl() ?? '');
                    $mobileInitials = collect(preg_split('/\s+/u', trim((string) $mobileUser->name)) ?: [])
                        ->filter()->take(2)->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
                    $userLink = 'flex h-12 items-center gap-3 rounded-[var(--radius-control)] px-3 text-base font-medium text-ink hover:bg-surface-2';
                @endphp
                <div class="mt-4 border-t border-line pt-4">
                    <div class="mb-2 flex items-center gap-3 px-3">
                        @if($mobileAvatarUrl !== '')
                            <img src="{{ $mobileAvatarUrl }}" class="h-11 w-11 rounded-full object-cover" alt="">
                        @else
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand text-sm font-bold text-on-brand" aria-hidden="true">{{ $mobileInitials !== '' ? $mobileInitials : '?' }}</span>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-ink">{{ $mobileUser->name }}</p>
                            <p class="truncate text-sm text-muted">{{ $mobileUser->email }}</p>
                        </div>
                    </div>
                    {{-- Stesse voci del menu desktop (Modules/User .../user-dropdown.blade.php): niente pagine inesistenti --}}
                    <a href="{{ LaravelLocalization::localizeUrl('/events/my') }}" class="{{ $userLink }}">
                        <x-heroicon-o-calendar class="h-5 w-5 text-muted" />
                        <span>{{ __('user::common.nav.my_events.label') }}</span>
                    </a>
                    <a href="{{ LaravelLocalization::localizeUrl('/profile/'.$mobileUser->getAuthIdentifier()) }}" class="{{ $userLink }}">
                        <x-heroicon-o-user class="h-5 w-5 text-muted" />
                        <span>{{ __('user::common.nav.profile.label') }}</span>
                    </a>
                    <a href="{{ LaravelLocalization::localizeUrl('/profile/edit') }}" class="{{ $userLink }}">
                        <x-heroicon-o-pencil-square class="h-5 w-5 text-muted" />
                        <span>{{ __('user::common.nav.edit_profile.label') }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-line pt-2">
                        @csrf
                        <button type="submit" class="{{ $userLink }} w-full text-brand-ink">
                            <x-heroicon-o-arrow-right-start-on-rectangle class="h-5 w-5" />
                            <span>{{ __('pub_theme::navigation.user_menu.logout.label') }}</span>
                        </button>
                    </form>
                </div>
            @endguest
        </div>
    </nav>
</header>
