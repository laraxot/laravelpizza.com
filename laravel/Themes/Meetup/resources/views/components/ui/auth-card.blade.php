{{--
    Scheda delle pagine di autenticazione secondarie (password dimenticata, nuova password, conferma password,
    verifica email): stesso aspetto della pagina di accesso, dentro il layout pubblico con menu e footer.
    Uso: <x-ui.auth-card :title="..." :subtitle="..."> ...form... </x-ui.auth-card>
    Stile del design system (una card leggibile su fondo pagina): Themes/Meetup/docs/design-system.md
--}}
@props(['title', 'subtitle' => null])

<section class="bg-bg px-5 py-12 md:py-20">
    <div class="mx-auto w-full max-w-md">
        <h1 class="font-display text-3xl font-bold tracking-[-0.03em] text-ink sm:text-4xl">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-2 text-muted">{{ $subtitle }}</p>
        @endif
        <div class="card mt-8 p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>
</section>
