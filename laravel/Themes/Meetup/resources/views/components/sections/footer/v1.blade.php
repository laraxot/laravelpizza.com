{{--
    Footer Section (renderizzata da <x-section slug="footer"/>).
    Solo link a pagine che esistono (pagine CMS in config/local/laravelpizza/database/content/pages): niente href="#".
    Le pagine legali sono raggiungibili da ogni pagina (GDPR art. 13).
    @see Themes/Meetup/docs/front-office-audit-fixes.md
--}}
@php
    $linkClass = 'hover:text-white transition-colors focus-visible:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 rounded';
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
<footer class="bg-slate-950 border-t border-slate-800" role="contentinfo">
    <div class="container mx-auto px-4 py-12">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <x-filament::icon
                        icon="meetup-logo"
                        class="h-12 w-12 text-red-500 shrink-0"
                        aria-hidden="true"
                    />
                    <span class="text-xl font-bold text-white">{{ __('pub_theme::navigation.site_title') }}</span>
                </div>
                <p class="text-gray-400 text-sm">
                    {{ __('pub_theme::navigation.footer.community.description') }}
                </p>
            </div>

            <nav aria-label="{{ __('pub_theme::navigation.footer.community_links.label') }}">
                <h2 class="font-bold text-white mb-4">{{ __('pub_theme::navigation.footer.community.label') }}</h2>
                <ul class="space-y-2 text-gray-400 text-sm">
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
                <h2 class="font-bold text-white mb-4">{{ __('pub_theme::navigation.footer.resources.label') }}</h2>
                <ul class="space-y-2 text-gray-400 text-sm">
                    @foreach($resourceLinks as $url => $label)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="{{ $linkClass }}">{{ $label }}<span class="sr-only"> ({{ $newTab }})</span></a></li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2 class="font-bold text-white mb-4">{{ __('pub_theme::navigation.footer.follow_us.label') }}</h2>
                <a href="https://github.com/laraxot/laravelpizza.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors focus-visible:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 rounded-lg p-1">
                    <x-filament::icon icon="meetup-github" class="w-6 h-6" aria-hidden="true" />
                    <span>{{ __('pub_theme::navigation.footer.github.label') }}<span class="sr-only"> ({{ $newTab }})</span></span>
                </a>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-slate-800 text-center text-gray-400 text-sm space-y-3">
            <nav aria-label="{{ __('pub_theme::navigation.footer.legal_links.label') }}">
                <ul class="flex flex-wrap justify-center gap-x-6 gap-y-2">
                    @foreach($legalLinks as $path => $label)
                        <li><a href="{{ LaravelLocalization::localizeUrl($path) }}" class="{{ $linkClass }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <p>&copy; {{ date('Y') }} {{ __('pub_theme::navigation.site_title') }}. {{ __('pub_theme::navigation.footer.all_rights_reserved.label') }}</p>
        </div>
    </div>
</footer>
