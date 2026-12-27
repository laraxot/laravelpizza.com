<?php

declare(strict_types=1);

use Livewire\Volt\Component;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction;
use Modules\User\Enums\AuthThrottleScope;

use function Laravel\Folio\{middleware, name};

/*
 * Avviso "verifica la tua email" con il pulsante per riceverne un'altra.
 * Rimandare il link NON segna l'email come verificata (prima partiva l'evento Verified a ogni invio).
 * Il throttle della pagina vale solo per il GET: "rimanda" passa da /livewire/update, quindi il freno per utente e IP
 * (ConsumeAuthSubmissionSlotAction, scope VerifyEmail) sta nel metodo.
 */
middleware(['auth', 'throttle:6,1']);
name('verification.notice');

/**
 * @see Themes/Meetup/docs/authentication-ui-ux.md
 */
new class extends Component
{
    public bool $resent = false;

    public function mount(): void
    {
        // Email già verificata: niente da fare qui, si va all'area personale.
        if (auth()->user()?->hasVerifiedEmail() === true) {
            $path = config('xra.post_login_path', '/');
            $this->redirect(LaravelLocalization::localizeUrl(is_string($path) ? $path : '/'));
        }
    }

    /**
     * @see Themes/Meetup/docs/authentication-ui-ux.md
     */
    public function resend(): void
    {
        $user = auth()->user();
        if ($user === null) {
            return;
        }

        if ($user->hasVerifiedEmail()) {
            $path = config('xra.post_login_path', '/');
            $this->redirect(LaravelLocalization::localizeUrl(is_string($path) ? $path : '/'));

            return;
        }

        $this->resent = false;
        $email = $user->getAttribute('email');
        $secondsToWait = app(ConsumeAuthSubmissionSlotAction::class)->execute(AuthThrottleScope::VerifyEmail, is_string($email) ? $email : '', request()->ip());
        if ($secondsToWait > 0) {
            $this->addError('resend', (string) __('user::throttle.auth_form.retry.message', ['seconds' => $secondsToWait]));

            return;
        }

        $user->sendEmailVerificationNotification();
        $this->resent = true;
    }
};

?>

<x-layouts.app :title="__('pub_theme::auth.verify.title')">
    <x-ui.auth-card :title="__('pub_theme::auth.verify.title')" :subtitle="__('pub_theme::auth.verify.subtitle')">
        @volt('meetup.auth.verify')
            <div class="space-y-6">
                @if ($resent)
                    <div class="flex items-start gap-3 rounded-[var(--radius-control)] border border-ok p-4 text-sm text-ok" role="status">
                        <x-heroicon-o-check-circle class="h-5 w-5 shrink-0 text-ok" aria-hidden="true" />
                        <p>{{ __('pub_theme::auth.verify.resent') }}</p>
                    </div>
                @endif
                @error('resend')
                    <p class="rounded-[var(--radius-control)] border border-brand p-4 text-sm text-brand-ink" role="alert">{{ $message }}</p>
                @enderror
                <button type="button" wire:click="resend" wire:loading.attr="disabled" class="btn-primary h-12 w-full text-base">
                    {{ __('pub_theme::auth.verify.resend') }}
                </button>
            </div>
        @endvolt

        <form method="POST" action="{{ route('logout') }}" class="mt-8 border-t border-line pt-6 text-center">
            @csrf
            <button type="submit" class="text-sm font-semibold text-muted underline-offset-4 hover:text-ink hover:underline">{{ __('pub_theme::auth.verify.logout') }}</button>
        </form>
    </x-ui.auth-card>
</x-layouts.app>
