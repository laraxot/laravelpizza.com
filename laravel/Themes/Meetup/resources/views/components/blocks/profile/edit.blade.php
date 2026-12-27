{{--
    Blocco "Modifica il profilo" (pages/profile/edit.json -> /{lingua}/profile/edit, solo utenti autenticati).
    Titolo e descrizione arrivano dal JSON; il form è il componente Livewire del modulo Meetup.
--}}
@php($title ??= null)
@php($description ??= null)

<section class="bg-bg px-5 py-12 sm:py-16">
    <div class="mx-auto max-w-3xl">
        <header class="mb-8">
            <h1 class="font-display text-3xl font-bold tracking-[-0.03em] text-ink sm:text-4xl">{{ $title }}</h1>
            @if($description)
                <p class="mt-2 text-muted">{{ $description }}</p>
            @endif
        </header>

        @livewire(\Modules\Meetup\Http\Livewire\ProfileEditForm::class)
    </div>
</section>
