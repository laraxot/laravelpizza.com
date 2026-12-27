<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction;
use Modules\User\Enums\AuthThrottleScope;

use function Laravel\Folio\{middleware, name};

/*
 * "Password dimenticata": chiede l'email e manda il link per sceglierne una nuova.
 * Il messaggio è lo stesso che l'email esista o no (nessuna enumerazione degli account).
 * Il throttle della pagina vale solo per il GET: l'invio passa da /livewire/update, quindi il freno per IP ed email
 * (ConsumeAuthSubmissionSlotAction, lo stesso del widget Filament) sta nel metodo.
 */
middleware(['guest', 'throttle:6,1']);
name('password.request');

/**
 * @see Themes/Meetup/docs/authentication-ui-ux.md
 */
new class extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    public ?string $emailSentMessage = null;

    /**
     * @see Themes/Meetup/docs/authentication-ui-ux.md
     */
    public function sendResetPasswordLink(): void
    {
        $secondsToWait = app(ConsumeAuthSubmissionSlotAction::class)->execute(AuthThrottleScope::ForgotPassword, $this->email, request()->ip());
        if ($secondsToWait > 0) {
            $this->addError('email', (string) __('user::throttle.auth_form.retry.message', ['seconds' => $secondsToWait]));

            return;
        }

        $this->validate();

        $response = Password::broker()->sendResetLink(['email' => $this->email]);

        if ($response === Password::INVALID_USER || $response === Password::RESET_LINK_SENT) {
            $this->emailSentMessage = (string) trans(Password::RESET_LINK_SENT);

            return;
        }

        $this->addError('email', (string) trans($response));
    }
};

?>

<x-layouts.app :title="__('pub_theme::auth.password.request.title')">
    <x-ui.auth-card :title="__('pub_theme::auth.password.request.title')" :subtitle="__('pub_theme::auth.password.request.subtitle')">
        @volt('auth.password.reset')
            <div>
                @if ($emailSentMessage)
                    <div class="flex items-start gap-3 rounded-[var(--radius-control)] border border-ok p-4 text-sm text-ok" role="status">
                        <x-heroicon-o-check-circle class="h-5 w-5 shrink-0 text-ok" aria-hidden="true" />
                        <p>{{ $emailSentMessage }}</p>
                    </div>
                @else
                    <form wire:submit="sendResetPasswordLink" class="space-y-6" novalidate>
                        <x-ui.auth-field :label="__('pub_theme::auth.password.request.email')" id="email" type="email" autocomplete="email" autofocus wire:model="email" />
                        <button type="submit" wire:loading.attr="disabled" class="btn-primary h-12 w-full text-base">
                            {{ __('pub_theme::auth.password.request.submit') }}
                        </button>
                    </form>
                @endif
            </div>
        @endvolt

        <p class="mt-8 border-t border-line pt-6 text-center text-sm">
            <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/auth/login') }}" class="link">
                &larr; {{ __('pub_theme::auth.password.request.back_to_login') }}
            </a>
        </p>
    </x-ui.auth-card>
</x-layouts.app>
