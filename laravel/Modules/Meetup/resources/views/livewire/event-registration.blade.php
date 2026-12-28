<div class="space-y-3">
    @if ($message)
        <div
            role="{{ $messageType === 'error' ? 'alert' : 'status' }}"
            @class([
                'rounded-[var(--radius-control)] border px-4 py-3 text-sm font-medium',
                'border-ok bg-surface text-ok' => $messageType === 'success',
                'border-brand bg-surface text-brand-ink' => $messageType === 'error',
            ])
        >
            {{ $message }}
        </div>
    @endif

    @if ($isRegistered)
        {{-- Unico momento animato del sito: la conferma "si stampa" (lp-stamp, ferma con reduce-motion). Themes/Meetup/docs/design-system.md --}}
        <p class="lp-stamp flex items-center gap-2 font-display text-lg font-bold text-ok">
            <x-heroicon-o-check-circle class="h-6 w-6 shrink-0" />
            {{ __('meetup::event_registration.state.registered') }}
        </p>
        <button
            type="button"
            wire:click="unregister"
            wire:loading.attr="disabled"
            class="btn-secondary w-full"
        >
            <span wire:loading.remove wire:target="unregister">{{ __('meetup::event_registration.actions.unregister') }}</span>
            <span wire:loading wire:target="unregister">{{ __('meetup::event_registration.actions.loading') }}</span>
        </button>
    @elseif ($isFull)
        <p class="rounded-[var(--radius-control)] bg-surface-2 px-4 py-3 text-sm font-medium text-ink">
            {{ __('meetup::event_registration.state.full') }}
        </p>
    @elseif ($isGuest)
        {{-- FR-9: il visitatore si iscrive qui con email e password, senza passare da una pagina di registrazione. --}}
        <form wire:submit="signUp" class="space-y-3" novalidate>
            <p class="text-sm text-muted">{{ __('meetup::event_registration.signup.intro') }}</p>

            @foreach (['email' => ['email', 'email'], 'password' => ['password', 'current-password']] as $field => [$type, $autocomplete])
                <div>
                    <label for="event-signup-{{ $field }}" class="field-label">
                        {{ __('meetup::event_registration.signup.'.$field) }}
                    </label>
                    <input
                        wire:model="{{ $field }}"
                        id="event-signup-{{ $field }}"
                        type="{{ $type }}"
                        autocomplete="{{ $autocomplete }}"
                        required
                        @php($describedBy = trim(($field === 'password' ? 'event-signup-password-hint ' : '').($errors->has($field) ? 'event-signup-'.$field.'-error' : '')))
                        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
                        @error($field) aria-invalid="true" @enderror
                        @class([
                            'field',
                            'border-brand' => $errors->has($field),
                        ])
                    />
                    @if ($field === 'password')
                        <p id="event-signup-password-hint" class="mt-1.5 text-sm text-muted">
                            {{ __('meetup::event_registration.signup.password_hint', ['min' => $passwordMin]) }}
                        </p>
                    @endif
                    @error($field)
                        <p id="event-signup-{{ $field }}-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div>
                <label class="flex items-start gap-3 text-sm text-ink">
                    <input
                        wire:model="consentsAccepted"
                        type="checkbox"
                        class="mt-0.5 h-5 w-5 shrink-0 rounded border-line text-brand"
                        @error('consentsAccepted') aria-invalid="true" aria-describedby="event-signup-consents-error" @enderror
                    />
                    @php($newTab = '<span class="sr-only"> ('.e(__('pub_theme::navigation.footer.opens_in_new_tab.label')).')</span>')
                    <span>
                        {!! __('meetup::event_registration.signup.consents', [
                            'privacy' => '<a href="'.e($privacyUrl).'" class="link" target="_blank" rel="noopener">'.e(__('meetup::event_registration.signup.privacy')).$newTab.'</a>',
                            'terms' => '<a href="'.e($termsUrl).'" class="link" target="_blank" rel="noopener">'.e(__('meetup::event_registration.signup.terms')).$newTab.'</a>',
                        ]) !!}
                    </span>
                </label>
                @error('consentsAccepted')
                    <p id="event-signup-consents-error" class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="btn-primary h-12 w-full text-base"
            >
                <span wire:loading.remove wire:target="signUp">{{ __('meetup::event_registration.actions.register') }}</span>
                <span wire:loading wire:target="signUp">{{ __('meetup::event_registration.actions.loading') }}</span>
            </button>
            <p class="text-center text-sm text-muted">
                {{ __('meetup::event_registration.signup.have_account') }}
                <a href="{{ $loginUrl }}" wire:click.prevent="register" class="link">{{ __('meetup::event_registration.signup.login') }}</a>
            </p>
        </form>
    @else
        <button
            type="button"
            wire:click="register"
            wire:loading.attr="disabled"
            class="btn-primary h-12 w-full text-base"
        >
            <span wire:loading.remove wire:target="register">{{ __('meetup::event_registration.actions.register') }}</span>
            <span wire:loading wire:target="register">{{ __('meetup::event_registration.actions.loading') }}</span>
        </button>
    @endif
</div>
