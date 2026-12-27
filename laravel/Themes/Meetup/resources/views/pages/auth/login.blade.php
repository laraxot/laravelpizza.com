<?php

declare(strict_types=1);

use function Laravel\Folio\{middleware, name};

// La lingua la imposta il middleware SetFolioLocale (modulo Cms). Niente codice con effetti qui: Folio esegue
// questo blocco anche per leggere name()/middleware() quando si genera route('login') (es. nelle email da CLI),
// e un setLocale qui cambiava la lingua dell'intera richiesta/processo in 'it'.

middleware(['guest']);
name('login');

?>

<x-layouts.app :title="__('pub_theme::auth.login.page_title')">
    {{-- Una sola card leggibile (max-w-md), un solo titolo: niente card annidate ne' sfondi decorativi.
         @see Themes/Meetup/docs/design-system.md --}}
    <div class="bg-bg px-5 py-12 md:py-20">
        <div class="mx-auto w-full max-w-md">
            <h1 class="font-display text-4xl font-bold tracking-[-0.03em] text-ink">{{ __('pub_theme::site.login.title') }}</h1>
            <p class="mt-2 text-muted">{{ __('pub_theme::site.login.lead') }}</p>
            <div class="card mt-8 p-6 sm:p-8">
                @livewire(\Modules\User\Filament\Widgets\Auth\LoginWidget::class)
            </div>
        </div>
    </div>
</x-layouts.app>
