{{--
    Blocco "Collega un assistente AI" (pages/profile/assistants.json -> /{lingua}/profile/assistants, solo utenti
    autenticati). Titolo e descrizione arrivano dal JSON; il contenuto è il componente Livewire del modulo Meetup.
--}}
@php($title ??= null)
@php($description ??= null)

<section class="bg-bg px-5 py-12 sm:py-16">
    <div class="mx-auto max-w-3xl">
        <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/profile/edit') }}" class="mb-6 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-muted hover:text-ink">
            ← {{ __('meetup::assistant_tokens.back') }}
        </a>
        <header class="mb-8">
            <h1 class="font-display text-3xl font-bold tracking-[-0.03em] text-ink sm:text-4xl">{{ $title }}</h1>
            @if($description)
                <p class="mt-2 text-muted">{{ $description }}</p>
            @endif
        </header>

        @livewire(\Modules\Meetup\Http\Livewire\AssistantTokens::class)
    </div>
</section>
