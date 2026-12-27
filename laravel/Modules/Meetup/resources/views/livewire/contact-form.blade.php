<div>
    @if ($sent)
        <div role="status" class="lp-stamp rounded-[var(--radius-card)] border border-ok bg-surface px-6 py-5 text-ok">
            <p class="font-semibold">{{ __('meetup::contact_form.sent.title') }}</p>
            <p class="mt-1 text-sm">{{ __('meetup::contact_form.sent.body') }}</p>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5" novalidate>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="contact-name" class="field-label">{{ __('meetup::contact_form.fields.name') }} <span class="text-brand-ink" aria-hidden="true">*</span></label>
                    <input id="contact-name" type="text" wire:model="name" autocomplete="name" required
                           class="field">
                    @error('name') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contact-email" class="field-label">{{ __('meetup::contact_form.fields.email') }} <span class="text-brand-ink" aria-hidden="true">*</span></label>
                    <input id="contact-email" type="email" wire:model="email" autocomplete="email" required
                           class="field">
                    @error('email') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="contact-message" class="field-label">{{ __('meetup::contact_form.fields.message') }} <span class="text-brand-ink" aria-hidden="true">*</span></label>
                <textarea id="contact-message" wire:model="message" rows="6" required
                          class="field"></textarea>
                @error('message') <p class="field-error" role="alert">{{ $message }}</p> @enderror
            </div>
            {{-- Campo esca per i bot: nascosto alle persone e ai lettori di schermo --}}
            <div class="hidden" aria-hidden="true">
                <label for="contact-website">Website</label>
                <input id="contact-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>
            <div>
                <label class="flex items-start gap-3 text-sm text-ink">
                    <input type="checkbox" wire:model="privacy_accepted" class="mt-0.5 h-5 w-5 shrink-0 rounded border-line text-brand">
                    <span>{!! __('meetup::contact_form.privacy_html', ['url' => e($privacyUrl)]) !!}</span>
                </label>
                @error('privacy_accepted') <p class="field-error" role="alert">{{ $message }}</p> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled"
                    class="btn-primary h-12 w-full px-6 text-base sm:w-auto">
                <span wire:loading.remove wire:target="submit">{{ __('meetup::contact_form.submit') }}</span>
                <span wire:loading wire:target="submit">{{ __('meetup::event_registration.actions.loading') }}</span>
            </button>
        </form>
    @endif
</div>
