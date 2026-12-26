{{-- Registrazione (RegisterWidget di Gdpr, vista del tema). Icone da file (heroicons), niente SVG inline.
    @see Themes/Meetup/docs/front-office-audit-fixes.md --}}
<x-filament-widgets::widget>
    <x-filament::section>
        <form wire:submit="submit" class="space-y-6">

            <!-- Personal Information Section -->
            <div class="space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-heroicon-o-user class="w-5 h-5 text-red-600 dark:text-red-500" aria-hidden="true" />
                        {{ __('gdpr::register.sections.user_info') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ __('gdpr::register.sections.user_info_description') }}
                    </p>
                </div>

                <!-- Name Fields Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('gdpr::register.fields.first_name.label') }}
                        </label>
                        <input
                            type="text"
                            id="first_name"
                            wire:model="first_name"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors"
                            placeholder="{{ __('gdpr::register.fields.first_name.placeholder') }}"
                            required
                            autocomplete="given-name"
                        @error('first_name') aria-invalid="true" aria-describedby="first_name-error" @enderror
                        >
                        @error('first_name')
                            <p id="first_name-error" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('gdpr::register.fields.last_name.label') }}
                        </label>
                        <input
                            type="text"
                            id="last_name"
                            wire:model="last_name"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors"
                            placeholder="{{ __('gdpr::register.fields.last_name.placeholder') }}"
                            required
                            autocomplete="family-name"
                        @error('last_name') aria-invalid="true" aria-describedby="last_name-error" @enderror
                        >
                        @error('last_name')
                            <p id="last_name-error" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email Field -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('gdpr::register.fields.email.label') }}
                    </label>
                    <input
                        type="email"
                        id="email"
                        wire:model="email"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors"
                        placeholder="{{ __('gdpr::register.fields.email.placeholder') }}"
                        required
                        autocomplete="email"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    >
                    @error('email')
                        <p id="email-error" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('gdpr::register.fields.password.label') }}
                    </label>
                    <div class="relative">
                        <input
                            type="{{ $show_password ? 'text' : 'password' }}"
                            id="password"
                            wire:model="password"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors pr-12"
                            placeholder="{{ __('gdpr::register.fields.password.placeholder') }}"
                            required
                            autocomplete="new-password"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        >
                        {{-- Il pulsante cambia davvero il tipo dei due campi password; una sola icona per stato --}}
                        <button
                            type="button"
                            wire:click="$toggle('show_password')"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 rounded"
                            aria-controls="password password_confirmation"
                            aria-pressed="{{ $show_password ? 'true' : 'false' }}"
                            aria-label="{{ $show_password ? __('gdpr::register.form.hide_password') : __('gdpr::register.form.show_password') }}"
                        >
                            @if($show_password)
                                <x-heroicon-o-eye-slash class="w-5 h-5" aria-hidden="true" />
                            @else
                                <x-heroicon-o-eye class="w-5 h-5" aria-hidden="true" />
                            @endif
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation Field -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('gdpr::register.fields.password_confirmation.label') }}
                    </label>
                    <input
                        type="{{ $show_password ? 'text' : 'password' }}"
                        id="password_confirmation"
                        wire:model="password_confirmation"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors"
                        placeholder="{{ __('gdpr::register.fields.password_confirmation.placeholder') }}"
                        required
                        autocomplete="new-password"
                        @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror
                    >
                    @error('password_confirmation')
                        <p id="password_confirmation-error" role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- GDPR Consent Section -->
            <div class="space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-heroicon-o-shield-check class="w-5 h-5 text-red-600 dark:text-red-500" aria-hidden="true" />
                        {{ __('gdpr::register.sections.required_consents') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ __('gdpr::register.sections.required_consents_description') }}
                    </p>
                </div>

                <fieldset class="space-y-3" aria-label="{{ __('gdpr::register.consents.title') }}">
                    <legend class="sr-only">{{ __('gdpr::register.consents.title') }}</legend>

                    <!-- Privacy Policy Consent -->
                    <label
                        class="flex items-start gap-3 p-4 rounded-xl border-2 border-gray-200 dark:border-gray-700 hover:border-red-300 dark:hover:border-red-600 transition-all cursor-pointer group bg-gray-50 dark:bg-gray-900/50"
                        for="privacy_accepted"
                    >
                        <div class="relative flex-shrink-0 mt-0.5">
                            <input
                                type="checkbox"
                                id="privacy_accepted"
                                wire:model="privacy_accepted"
                                class="peer h-5 w-5 rounded border-gray-300 text-red-600 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-700"
                                required
                                aria-required="true"
                                @error('privacy_accepted') aria-invalid="true" aria-describedby="privacy_accepted-error" @enderror
                            >
                        </div>
                        <div class="flex-1 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ __('gdpr::register.consents.privacy_policy_label') }}
                                </span>
                                <span class="text-red-500" aria-hidden="true">*</span>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                                {{ __('gdpr::register.consents.privacy_policy_hint') }}
                            </p>
                            <a href="{{ \LaravelLocalization::localizeUrl('/privacy') }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-xs text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 rounded">
                                <x-heroicon-o-arrow-top-right-on-square class="w-3 h-3" aria-hidden="true" />
                                {{ __('gdpr::register.actions.read_privacy_policy') }}<span class="sr-only"> ({{ __('pub_theme::navigation.footer.opens_in_new_tab.label') }})</span>
                            </a>
                        </div>
                    </label>

                    @error('privacy_accepted')
                        <p id="privacy_accepted-error" class="ml-8 text-sm text-red-600 dark:text-red-400 flex items-center gap-1" role="alert">
                            <x-heroicon-m-exclamation-circle class="w-4 h-4 flex-shrink-0" aria-hidden="true" />
                            {{ $message }}
                        </p>
                    @enderror

                    <!-- Terms & Conditions Consent -->
                    <label
                        class="flex items-start gap-3 p-4 rounded-xl border-2 border-gray-200 dark:border-gray-700 hover:border-red-300 dark:hover:border-red-600 transition-all cursor-pointer group bg-gray-50 dark:bg-gray-900/50"
                        for="terms_accepted"
                    >
                        <div class="relative flex-shrink-0 mt-0.5">
                            <input
                                type="checkbox"
                                id="terms_accepted"
                                wire:model="terms_accepted"
                                class="peer h-5 w-5 rounded border-gray-300 text-red-600 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-700"
                                required
                                aria-required="true"
                                @error('terms_accepted') aria-invalid="true" aria-describedby="terms_accepted-error" @enderror
                            >
                        </div>
                        <div class="flex-1 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ __('gdpr::register.consents.terms_label') }}
                                </span>
                                <span class="text-red-500" aria-hidden="true">*</span>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                                {{ __('gdpr::register.consents.terms_hint') }}
                            </p>
                            <a href="{{ \LaravelLocalization::localizeUrl('/terms') }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-xs text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 rounded">
                                <x-heroicon-o-arrow-top-right-on-square class="w-3 h-3" aria-hidden="true" />
                                {{ __('gdpr::register.actions.read_terms') }}<span class="sr-only"> ({{ __('pub_theme::navigation.footer.opens_in_new_tab.label') }})</span>
                            </a>
                        </div>
                    </label>

                    @error('terms_accepted')
                        <p id="terms_accepted-error" class="ml-8 text-sm text-red-600 dark:text-red-400 flex items-center gap-1" role="alert">
                            <x-heroicon-m-exclamation-circle class="w-4 h-4 flex-shrink-0" aria-hidden="true" />
                            {{ $message }}
                        </p>
                    @enderror
                </fieldset>
            </div>

            <!-- Optional Consent Section -->
            <div class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-heroicon-o-star class="w-5 h-5 text-orange-500" aria-hidden="true" />
                        {{ __('gdpr::register.sections.optional_consents') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ __('gdpr::register.sections.optional_consents_description') }}
                    </p>
                </div>

                <label
                    class="flex items-start gap-3 p-4 rounded-xl border-2 border-gray-200 dark:border-gray-700 hover:border-orange-300 dark:hover:border-orange-600 transition-all cursor-pointer group bg-gray-50 dark:bg-gray-900/50 opacity-80"
                    for="marketing_consent"
                >
                    <div class="relative flex-shrink-0 mt-0.5">
                        <input
                            type="checkbox"
                            id="marketing_consent"
                            wire:model="marketing_consent"
                            class="peer h-5 w-5 rounded border-gray-300 text-orange-500 focus:ring-orange-500 dark:border-gray-600 dark:bg-gray-700"
                        >
                    </div>
                    <div class="flex-1 space-y-1">
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ __('gdpr::register.consents.marketing_label') }}
                        </span>
                        <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                            {{ __('gdpr::register.consents.marketing_hint') }}
                        </p>
                    </div>
                </label>
            </div>

            <!-- Submit Section -->
            <div class="pt-4 space-y-4">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full flex justify-center items-center gap-2 py-4 px-6 rounded-xl text-base font-bold text-white bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 focus:outline-none focus:ring-4 focus:ring-red-500/50 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 min-h-[52px] shadow-lg hover:shadow-xl"
                >
                    <x-filament::loading-indicator wire:loading wire:target="submit" class="h-5 w-5" />
                    <span wire:loading.remove wire:target="submit" class="flex items-center gap-2">
                        {{ __('gdpr::register.register.submit') }}
                        <x-heroicon-o-arrow-right class="w-4 h-4" aria-hidden="true" />
                    </span>
                    <span wire:loading wire:target="submit">{{ __('gdpr::register.register.submitting') }}</span>
                </button>
            </div>

        </form>
    </x-filament::section>
</x-filament-widgets::widget>
