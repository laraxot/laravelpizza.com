<?php

declare(strict_types=1);

use function Laravel\Folio\{middleware, name};

// La lingua la imposta il middleware SetFolioLocale (modulo Cms). Niente codice con effetti qui: Folio esegue
// questo blocco anche per leggere name()/middleware() quando si genera route('login') (es. nelle email da CLI),
// e un setLocale qui cambiava la lingua dell'intera richiesta/processo in 'it'.

middleware(['guest']);
name('register');

?>

<x-layouts.app :title="__('gdpr::register.title')" :description="__('gdpr::register.subtitle')">
    {{-- Due colonne leggibili: a sinistra perche' serve l'account (vantaggi veri), a destra il modulo (max-w-md).
         Un solo titolo, niente particelle, emoji o sfondi animati. @see Themes/Meetup/docs/design-system.md --}}
    <div class="bg-bg px-5 py-12 md:py-16">
        <div class="mx-auto grid w-full max-w-5xl gap-10 lg:grid-cols-[1fr_28rem] lg:gap-16">
            <div class="lg:pt-2">
                <h1 class="font-display text-4xl font-bold tracking-[-0.03em] text-ink md:text-5xl">{{ __('pub_theme::site.register.title') }}</h1>
                <p class="mt-3 max-w-[40ch] text-lg text-muted">{{ __('pub_theme::site.register.lead') }}</p>
                <ul class="mt-8 space-y-4" role="list">
                    @foreach(['seat', 'email', 'free'] as $benefit)
                        <li class="flex items-start gap-3 text-ink">
                            <x-heroicon-o-check class="mt-0.5 h-5 w-5 shrink-0 text-brand-ink" aria-hidden="true" />
                            <span>{{ __('pub_theme::site.register.benefits.'.$benefit) }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-8 text-sm text-muted">
                    {{ __('pub_theme::site.register.have_account') }}
                    <a href="{{ \LaravelLocalization::localizeUrl('/auth/login') }}" class="link">{{ __('pub_theme::navigation.auth.login.label') }}</a>
                </p>
            </div>
            <section class="card p-6 sm:p-8" aria-label="{{ __('gdpr::register.sections.registration_form') }}">
                @livewire(\Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget::class)
            </section>
        </div>
    </div>
</x-layouts.app>
