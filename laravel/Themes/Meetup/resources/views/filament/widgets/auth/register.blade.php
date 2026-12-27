{{-- Registrazione (RegisterWidget di Gdpr, vista del tema). Stessi campi e regole del widget (nome, cognome, email,
     password con conferma, privacy e termini obbligatori, marketing facoltativo), ma in un modulo corto: niente titoli
     di sezione, nomi e password affiancati, consensi come caselle semplici con il link al testo.
     Icone da heroicons, niente SVG inline. @see Themes/Meetup/docs/design-system.md --}}
@php
    $fieldClass = fn (string $name): string => 'field'.($errors->has($name) ? ' border-brand' : '');
@endphp
<x-filament-widgets::widget>
    <form wire:submit="submit" class="space-y-5" novalidate>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach(['first_name' => 'given-name', 'last_name' => 'family-name'] as $field => $autocomplete)
                <div>
                    <label for="{{ $field }}" class="field-label">{{ __('gdpr::register.fields.'.$field.'.label') }}</label>
                    <input type="text" id="{{ $field }}" wire:model="{{ $field }}" class="{{ $fieldClass($field) }}" required autocomplete="{{ $autocomplete }}"
                        @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                    @error($field)
                        <p id="{{ $field }}-error" role="alert" class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div>
            <label for="email" class="field-label">{{ __('gdpr::register.fields.email.label') }}</label>
            <input type="email" id="email" wire:model="email" class="{{ $fieldClass('email') }}" required autocomplete="email"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" role="alert" class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="field-label">{{ __('gdpr::register.fields.password.label') }}</label>
                <input type="{{ $show_password ? 'text' : 'password' }}" id="password" wire:model="password" class="{{ $fieldClass('password') }}" required autocomplete="new-password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <p id="password-error" role="alert" class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="field-label">{{ __('gdpr::register.fields.password_confirmation.label') }}</label>
                <input type="{{ $show_password ? 'text' : 'password' }}" id="password_confirmation" wire:model="password_confirmation" class="{{ $fieldClass('password_confirmation') }}" required autocomplete="new-password"
                    @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror>
                @error('password_confirmation')
                    <p id="password_confirmation-error" role="alert" class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
        {{-- Il pulsante cambia davvero il tipo dei due campi password --}}
        <button type="button" wire:click="$toggle('show_password')" class="-mt-2 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-ink"
            aria-controls="password password_confirmation" aria-pressed="{{ $show_password ? 'true' : 'false' }}">
            @if($show_password)
                <x-heroicon-o-eye-slash class="h-5 w-5" aria-hidden="true" />
                {{ __('gdpr::register.form.hide_password') }}
            @else
                <x-heroicon-o-eye class="h-5 w-5" aria-hidden="true" />
                {{ __('gdpr::register.form.show_password') }}
            @endif
        </button>

        <fieldset class="space-y-3 border-t border-line pt-5">
            <legend class="sr-only">{{ __('gdpr::register.consents.title') }}</legend>
            @foreach([
                'privacy_accepted' => ['label' => 'privacy_policy_label', 'url' => '/privacy', 'read' => 'read_privacy_policy', 'required' => true],
                'terms_accepted' => ['label' => 'terms_label', 'url' => '/terms', 'read' => 'read_terms', 'required' => true],
                'marketing_consent' => ['label' => 'marketing_label', 'url' => null, 'read' => null, 'required' => false],
            ] as $field => $consent)
                <div>
                    <label for="{{ $field }}" class="flex cursor-pointer items-start gap-3 text-sm text-ink">
                        <input type="checkbox" id="{{ $field }}" wire:model="{{ $field }}" class="mt-0.5 h-5 w-5 shrink-0 rounded border-line text-brand"
                            @if($consent['required']) required aria-required="true" @endif
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        <span>
                            <span class="font-semibold">{{ __('gdpr::register.consents.'.$consent['label']) }}</span>
                            @if($consent['required'])
                                <span class="text-brand-ink" aria-hidden="true">*</span>
                            @else
                                <span class="block text-muted">{{ __('gdpr::register.consents.marketing_hint') }}</span>
                            @endif
                        </span>
                    </label>
                    @if($consent['url'])
                        <a href="{{ \LaravelLocalization::localizeUrl($consent['url']) }}" target="_blank" rel="noopener noreferrer" class="link ml-8 inline-flex min-h-8 items-center text-sm">
                            {{ __('gdpr::register.actions.'.$consent['read']) }}<span class="sr-only"> ({{ __('pub_theme::navigation.footer.opens_in_new_tab.label') }})</span>
                        </a>
                    @endif
                    @error($field)
                        <p id="{{ $field }}-error" class="field-error ml-8" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </fieldset>

        <button type="submit" wire:loading.attr="disabled" class="btn-primary h-12 w-full text-base">
            <x-filament::loading-indicator wire:loading wire:target="submit" class="h-5 w-5" />
            <span wire:loading.remove wire:target="submit">{{ __('pub_theme::site.register.title') }}</span>
            <span wire:loading wire:target="submit">{{ __('gdpr::register.register.submitting') }}</span>
        </button>
    </form>
</x-filament-widgets::widget>
