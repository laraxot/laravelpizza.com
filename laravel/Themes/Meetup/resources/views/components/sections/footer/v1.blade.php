{{--
    Footer Section (renderizzata da <x-section slug="footer"/>).
    Solo link a pagine che esistono (pagine CMS in config/local/laravelpizza/database/content/pages): niente href="#".
    Le pagine legali sono raggiungibili da ogni pagina (GDPR art. 13).
    @see Themes/Meetup/docs/front-office-audit-fixes.md
    @see Themes/Meetup/docs/design-system.md (token, link alti 44px su mobile)
--}}
@php
    $linkClass = 'inline-flex min-h-11 items-center text-muted hover:text-ink hover:underline underline-offset-4 md:min-h-8';
    $newTab = __('pub_theme::navigation.footer.opens_in_new_tab.label');
    $communityLinks = [
        '/events' => __('pub_theme::navigation.footer.events.label'),
        '/events/past' => __('pub_theme::navigation.footer.past_events.label'),
        '/about' => __('pub_theme::navigation.about'),
        '/contact' => __('pub_theme::navigation.contact'),
    ];
    $legalLinks = [
        '/privacy' => __('pub_theme::navigation.footer.privacy.label'),
        '/terms' => __('pub_theme::navigation.footer.terms.label'),
        '/cookie-policy' => __('pub_theme::navigation.footer.cookies.label'),
    ];
    $resourceLinks = [
        'https://laravel.com/docs' => 'Laravel Docs',
        'https://filamentphp.com/docs' => 'Filament Docs',
        'https://livewire.laravel.com/docs' => 'Livewire Docs',
    ];
@endphp
<footer class="border-t border-line bg-surface-2" role="contentinfo">
    <div class="container-site py-12">
        <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-4">
            <div>
                <div class="mb-3 flex items-center gap-2">
                    <x-filament::icon
                        icon="meetup-logo"
                        class="h-10 w-10 shrink-0 text-brand"
                        aria-hidden="true"
                    />
                    <span class="font-display text-lg font-bold tracking-[-0.02em] text-ink">{{ __('pub_theme::navigation.site_title') }}</span>
                </div>
                <p class="max-w-[32ch] text-sm text-muted">
                    {{ __('pub_theme::navigation.footer.community.description') }}
                </p>
            </div>

            <nav aria-label="{{ __('pub_theme::navigation.footer.community_links.label') }}">
                <h2 class="mb-2 text-sm font-semibold text-ink">{{ __('pub_theme::navigation.footer.community.label') }}</h2>
                <ul class="text-sm">
                    @foreach($communityLinks as $path => $label)
                        <li><a href="{{ LaravelLocalization::localizeUrl($path) }}" class="{{ $linkClass }}">{{ $label }}</a></li>
                    @endforeach
                    @guest
                        <li><a href="{{ LaravelLocalization::localizeUrl('/auth/register') }}" class="{{ $linkClass }}">{{ __('pub_theme::navigation.auth.register.label') }}</a></li>
                    @else
                        <li><a href="{{ LaravelLocalization::localizeUrl('/profile/edit') }}" class="{{ $linkClass }}">{{ __('pub_theme::navigation.user_menu.my_profile.label') }}</a></li>
                    @endguest
                </ul>
            </nav>

            <nav aria-label="{{ __('pub_theme::navigation.footer.resources_links.label') }}">
                <h2 class="mb-2 text-sm font-semibold text-ink">{{ __('pub_theme::navigation.footer.resources.label') }}</h2>
                <ul class="text-sm">
                    @foreach($resourceLinks as $url => $label)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="{{ $linkClass }}">{{ $label }}<span class="sr-only"> ({{ $newTab }})</span></a></li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2 class="mb-2 text-sm font-semibold text-ink">{{ __('pub_theme::navigation.footer.follow_us.label') }}</h2>
                <a href="https://github.com/laraxot/laravelpizza.com" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-2 text-sm text-muted hover:text-ink">
                    <x-filament::icon icon="meetup-github" class="w-6 h-6" aria-hidden="true" />
                    <span>{{ __('pub_theme::navigation.footer.github.label') }}<span class="sr-only"> ({{ $newTab }})</span></span>
                </a>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-line pt-6 text-sm text-muted md:flex-row md:items-center md:justify-between">
            <nav aria-label="{{ __('pub_theme::navigation.footer.legal_links.label') }}">
                <ul class="flex flex-wrap gap-x-6">
                    @foreach($legalLinks as $path => $label)
                        <li><a href="{{ LaravelLocalization::localizeUrl($path) }}" class="{{ $linkClass }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <p>&copy; {{ date('Y') }} {{ __('pub_theme::navigation.site_title') }}. {{ __('pub_theme::navigation.footer.all_rights_reserved.label') }}</p>
        </div>
    </div>
</footer>
