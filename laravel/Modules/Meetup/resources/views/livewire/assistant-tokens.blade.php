{{--
    "Collega un assistente AI" (Modules\Meetup\Http\Livewire\AssistantTokens).
    Indirizzo del server MCP, creazione di un token (mostrato una volta sola), elenco dei token attivi con revoca.
--}}
@php
    // Classi del design system del tema (Themes/Meetup/docs/design-system.md): leggibili nel tema chiaro e in quello scuro
    $input = 'field';
    $label = 'field-label';
    $card = 'card p-6 sm:p-8';
    $heading = 'font-display text-xl font-bold text-ink';
    $code = 'block w-full overflow-x-auto rounded-[var(--radius-control)] border border-line bg-surface-2 px-4 py-3 font-mono text-sm text-ink';
@endphp

<div class="space-y-8">
    <p class="text-ink">{{ __('meetup::assistant_tokens.intro') }}</p>

    {{-- Indirizzo del server MCP --}}
    <section class="{{ $card }}" aria-labelledby="assistant-server-heading">
        <h2 id="assistant-server-heading" class="{{ $heading }}">{{ __('meetup::assistant_tokens.server.title') }}</h2>
        <code class="{{ $code }} mt-4" tabindex="0" data-mcp-url>{{ $mcpUrl }}</code>
        <p class="mt-3 text-sm text-muted">{{ __('meetup::assistant_tokens.server.help') }}</p>
    </section>

    {{-- Token appena creato: una volta sola --}}
    @if($plainToken !== '')
        @php($config = json_encode(['mcpServers' => ['laravelpizza' => ['type' => 'http', 'url' => $mcpUrl, 'headers' => ['Authorization' => 'Bearer '.$plainToken]]]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
        <section class="card border-accent p-6 sm:p-8" aria-labelledby="assistant-created-heading" role="status"
                 x-data="{ copied: false, copy() { navigator.clipboard?.writeText(this.$refs.token.value).then(() => { this.copied = true; setTimeout(() => this.copied = false, 2000); }); } }">
            <h2 id="assistant-created-heading" class="{{ $heading }}">{{ __('meetup::assistant_tokens.created.title') }}</h2>
            <p class="mt-1 text-sm text-ink">{{ __('meetup::assistant_tokens.created.warning') }}</p>

            <label for="assistant-new-token" class="{{ $label }} mt-5">{{ __('meetup::assistant_tokens.created.label', ['name' => $createdName]) }}</label>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input id="assistant-new-token" x-ref="token" type="text" readonly value="{{ $plainToken }}" class="{{ $input }} font-mono text-sm" x-on:focus="$el.select()">
                <button type="button" x-on:click="copy()" class="btn-primary shrink-0">
                    <span x-show="!copied">{{ __('meetup::assistant_tokens.created.copy') }}</span>
                    <span x-show="copied" x-cloak>{{ __('meetup::assistant_tokens.created.copied') }}</span>
                </button>
            </div>

            <p class="{{ $label }} mt-5">{{ __('meetup::assistant_tokens.created.config') }}</p>
            <pre class="{{ $code }} max-h-56 whitespace-pre" tabindex="0" aria-label="{{ __('meetup::assistant_tokens.created.config') }}">{{ $config }}</pre>

            <button type="button" wire:click="dismiss" class="btn-secondary mt-5">{{ __('meetup::assistant_tokens.created.done') }}</button>
        </section>
    @endif

    {{-- Nuovo token --}}
    <section class="{{ $card }}" aria-labelledby="assistant-create-heading">
        <h2 id="assistant-create-heading" class="{{ $heading }}">{{ __('meetup::assistant_tokens.create.title') }}</h2>
        <p class="mt-1 text-sm text-muted">{{ __('meetup::assistant_tokens.create.description') }}</p>

        @unless($isVerified)
            <p class="mt-4 rounded-[var(--radius-control)] border border-accent bg-surface-2 p-4 text-sm text-ink" role="status" data-unverified-notice>
                {{ __('meetup::assistant_tokens.create.unverified') }}
                <a href="{{ $verifyUrl }}" class="link">{{ __('meetup::assistant_tokens.create.verify_link') }}</a>
            </p>
        @endunless

        <form wire:submit="create" class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end" novalidate>
            <div class="flex-1">
                <label for="assistant-token-name" class="{{ $label }}">{{ __('meetup::assistant_tokens.fields.name') }}</label>
                <input id="assistant-token-name" type="text" wire:model="name" maxlength="60" required class="{{ $input }}"
                       placeholder="{{ __('meetup::assistant_tokens.placeholders.name') }}"
                       @error('name') aria-invalid="true" aria-describedby="assistant-token-name-error" @enderror>
                @error('name') <p id="assistant-token-name-error" class="field-error">{{ $message }}</p> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="create" class="btn-primary">{{ __('meetup::assistant_tokens.create.submit') }}</button>
        </form>
    </section>

    {{-- Token attivi --}}
    <section class="{{ $card }}" aria-labelledby="assistant-list-heading">
        <h2 id="assistant-list-heading" class="{{ $heading }}">{{ __('meetup::assistant_tokens.list.title') }}</h2>

        @if($revoked !== '')
            <p class="mt-3 text-sm font-medium text-ok" role="status">{{ __('meetup::assistant_tokens.list.revoked') }}</p>
        @endif

        @if($tokens === [])
            <p class="mt-4 text-sm text-muted">{{ __('meetup::assistant_tokens.list.empty') }}</p>
        @else
            <ul class="mt-4 divide-y divide-line" role="list">
                @foreach($tokens as $token)
                    <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between" wire:key="token-{{ $token['id'] }}">
                        <div>
                            <p class="font-semibold text-ink">{{ $token['name'] }}</p>
                            <p class="text-sm text-muted">
                                {{ __('meetup::assistant_tokens.list.created_at', ['date' => $token['created_at']?->translatedFormat('j F Y') ?? '—']) }}@if($token['expires_at']), {{ __('meetup::assistant_tokens.list.expires_at', ['date' => $token['expires_at']->translatedFormat('j F Y')]) }}@endif
                            </p>
                        </div>
                        <button type="button" wire:click="revoke('{{ $token['id'] }}')" wire:confirm="{{ __('meetup::assistant_tokens.list.revoke_confirm') }}"
                                class="btn-secondary text-brand-ink"
                                aria-label="{{ __('meetup::assistant_tokens.list.revoke') }}: {{ $token['name'] }}">
                            {{ __('meetup::assistant_tokens.list.revoke') }}
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <p class="text-sm text-muted">{{ __('meetup::assistant_tokens.safety') }}</p>
</div>
