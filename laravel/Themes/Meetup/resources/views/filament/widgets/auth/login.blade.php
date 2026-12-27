{{-- Accesso (LoginWidget del modulo User, vista del tema): il titolo sta nella pagina (pages/auth/login), qui solo
     il modulo Filament, il pulsante e i due link. Niente sezione Filament: sarebbe una card dentro la card.
     @see Themes/Meetup/docs/design-system.md --}}
<x-filament-widgets::widget>
    <div class="space-y-6">
        <form wire:submit="login" class="space-y-6">
            {{ $this->form }}

            <button type="submit" wire:loading.attr="disabled" class="btn-primary h-12 w-full text-base">
                <x-filament::loading-indicator wire:loading class="h-5 w-5" />
                <span>{{ __('user::auth.login.submit.text') }}</span>
            </button>
        </form>

        <div class="space-y-2 border-t border-line pt-5 text-sm text-muted">
            <p>
                {{ __('user::login.forgot_password_text') }}
                <a href="{{ \LaravelLocalization::localizeUrl('/auth/password/reset') }}" class="link">{{ __('user::login.reset_it') }}</a>
            </p>
            <p>
                {{ __('user::login.no_account') }}
                <a href="{{ \LaravelLocalization::localizeUrl('/auth/register') }}" class="link">{{ __('user::login.register_now') }}</a>
            </p>
        </div>
    </div>
</x-filament-widgets::widget>
