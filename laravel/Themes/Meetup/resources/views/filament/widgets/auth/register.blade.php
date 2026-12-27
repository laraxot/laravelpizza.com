{{-- Registrazione (RegisterWidget di Gdpr, vista del tema). I campi li decide il tenant (GdprConfigData::registration_*,
     su LaravelPizza: config/local/laravelpizza/gdpr.php): qui email, password e una casella per privacy e termini, piu'
     il marketing facoltativo e non spuntato. Nome, foto e bio si aggiungono dopo, nel profilo.
     Errori in linea all'uscita dal campo (wire:model.blur + RegisterWidget::updated), requisiti della password visibili
     sotto il campo e spuntati mentre si scrive (Alpine, stesse regole di PasswordData), un solo pulsante primario.
     Icone da heroicons, niente SVG inline.
     @see Themes/Meetup/docs/register-page.md --}}
@php
    $askName ??= true;
    $confirmPassword ??= true;
    $singleConsent ??= false;
    $passwordRules ??= [];
    $passwordMin ??= 8;
    $fieldClass = fn (string $name): string => 'field'.($errors->has($name) ? ' border-brand' : '');
    $describedBy = fn (string $name, string $extra = ''): string => trim($extra.($errors->has($name) ? ' '.$name.'-error' : ''));
    $consents = $singleConsent
        ? ['privacy_accepted' => ['label' => 'single_label', 'links' => ['/privacy' => 'privacy_policy_link', '/terms' => 'terms_link'], 'required' => true]]
        : [
            'privacy_accepted' => ['label' => 'privacy_policy_label', 'links' => ['/privacy' => 'privacy_policy_link'], 'required' => true],
            'terms_accepted' => ['label' => 'terms_label', 'links' => ['/terms' => 'terms_link'], 'required' => true],
        ];
    $consents['marketing_consent'] = ['label' => 'marketing_label', 'links' => [], 'required' => false];
@endphp
<x-filament-widgets::widget>
    <form wire:submit="submit" class="space-y-5" novalidate x-data="{ pw: '', show: false, min: {{ (int) $passwordMin }} }">
        @if($askName)
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach(['first_name' => 'given-name', 'last_name' => 'family-name'] as $field => $autocomplete)
                    <div>
                        <label for="{{ $field }}" class="field-label">{{ __('gdpr::register.fields.'.$field.'.label') }}</label>
                        <input type="text" id="{{ $field }}" wire:model.blur="{{ $field }}" class="{{ $fieldClass($field) }}" required autocomplete="{{ $autocomplete }}"
                            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field)
                            <p id="{{ $field }}-error" role="alert" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        @endif

        <div>
            <label for="email" class="field-label">{{ __('gdpr::register.fields.email.label') }}</label>
            <input type="email" id="email" wire:model.blur="email" class="{{ $fieldClass('email') }}" required autocomplete="email"
                autocapitalize="none" spellcheck="false" maxlength="255"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" role="alert" class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <label for="password" class="field-label">{{ __('gdpr::register.fields.password.label') }}</label>
                {{-- Mostra/nascondi nel browser, senza richiesta al server: vale per entrambi i campi password --}}
                <button type="button" x-on:click="show = ! show" class="-my-2 inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-ink"
                    aria-controls="password{{ $confirmPassword ? ' password_confirmation' : '' }}" x-bind:aria-pressed="show ? 'true' : 'false'" aria-pressed="false">
                    <x-heroicon-o-eye class="h-5 w-5" aria-hidden="true" x-show="! show" />
                    <x-heroicon-o-eye-slash class="h-5 w-5" aria-hidden="true" x-show="show" x-cloak />
                    <span x-show="! show">{{ __('gdpr::register.form.show_password') }}</span>
                    <span x-show="show" x-cloak>{{ __('gdpr::register.form.hide_password') }}</span>
                </button>
            </div>
            <input type="password" x-bind:type="show ? 'text' : 'password'" id="password" wire:model="password" x-on:input="pw = $event.target.value"
                class="{{ $fieldClass('password') }}" required autocomplete="new-password" autocapitalize="none" spellcheck="false"
                aria-describedby="{{ $describedBy('password', 'password-rules') }}" @error('password') aria-invalid="true" @enderror>
            @error('password')
                <p id="password-error" role="alert" class="field-error">{{ $message }}</p>
            @enderror
            @if($passwordRules !== [])
                <div id="password-rules" class="mt-2 text-sm text-muted">
                    <p>{{ __('gdpr::register.password_rules.title') }}</p>
                    <ul class="mt-1 space-y-1" role="list">
                        @foreach($passwordRules as $rule => $text)
                            @php
                                $check = match ($rule) {
                                    'min' => 'pw.length >= min',
                                    'mixed' => '/\p{Lu}/u.test(pw) && /\p{Ll}/u.test(pw)',
                                    'letters' => '/\p{L}/u.test(pw)',
                                    'numbers' => '/\p{N}/u.test(pw)',
                                    'symbols' => '/[\p{Z}\p{S}\p{P}]/u.test(pw)',
                                    default => null,
                                };
                            @endphp
                            <li class="flex items-start gap-2" @if($check) x-data="{ get ok() { return {{ $check }} } }" x-bind:class="ok && 'text-ink'" @endif data-password-rule="{{ $rule }}">
                                @if($check)
                                    <x-heroicon-o-check-circle class="mt-0.5 h-4 w-4 shrink-0 text-brand-ink" aria-hidden="true" x-show="ok" x-cloak />
                                    <x-heroicon-o-minus-circle class="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true" x-show="! ok" />
                                    <span>{{ $text }}<span class="sr-only" x-text="ok ? {{ \Illuminate\Support\Js::from(' ('.__('gdpr::register.password_rules.met').')') }} : {{ \Illuminate\Support\Js::from(' ('.__('gdpr::register.password_rules.not_met').')') }}"></span></span>
                                @else
                                    <x-heroicon-o-shield-check class="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true" />
                                    <span>{{ $text }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @if($confirmPassword)
            <div>
                <label for="password_confirmation" class="field-label">{{ __('gdpr::register.fields.password_confirmation.label') }}</label>
                <input type="password" x-bind:type="show ? 'text' : 'password'" id="password_confirmation" wire:model.blur="password_confirmation" class="{{ $fieldClass('password_confirmation') }}" required autocomplete="new-password"
                    @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror>
                @error('password_confirmation')
                    <p id="password_confirmation-error" role="alert" class="field-error">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <fieldset class="space-y-3 border-t border-line pt-5">
            <legend class="sr-only">{{ __('gdpr::register.consents.title') }}</legend>
            @foreach($consents as $field => $consent)
                <div>
                    <label for="{{ $field }}" class="flex cursor-pointer items-start gap-3 text-sm text-ink">
                        <input type="checkbox" id="{{ $field }}" wire:model.live="{{ $field }}" class="mt-0.5 h-5 w-5 shrink-0 rounded border-line text-brand"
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
                    @if($consent['links'] !== [])
                        <p class="ml-8 flex flex-wrap gap-x-4 text-sm">
                            @foreach($consent['links'] as $url => $linkKey)
                                <a href="{{ \LaravelLocalization::localizeUrl($url) }}" target="_blank" rel="noopener noreferrer" class="link inline-flex min-h-8 items-center">
                                    {{ __('gdpr::register.consents.'.$linkKey) }}<span class="sr-only"> ({{ __('gdpr::register.consents.opens_new_tab') }})</span>
                                </a>
                            @endforeach
                        </p>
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
        @unless($askName)
            <p class="text-center text-sm text-muted">{{ __('gdpr::register.form.profile_later') }}</p>
        @endunless
    </form>
</x-filament-widgets::widget>
