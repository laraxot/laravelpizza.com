{{--
    Contatti: a sinistra i recapiti come link grandi, a destra il modulo (Livewire ContactForm del modulo Meetup).
    Niente griglia di card: due email e un modulo bastano.
    @var array<int, array{title?: string, value?: string, link?: string, description?: string}> $contact_info
    @var string|null $form_title
    @see Themes/Meetup/docs/design-system.md
--}}
@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

    $plain = static fn (mixed $value): ?string => $value === null ? null : html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5);
    $contacts = [];
    foreach (($contact_info ?? []) as $item) {
        if (! is_array($item) || empty($item['value'])) {
            continue;
        }
        $url = is_string($item['link'] ?? null) ? $item['link'] : null;
        // Percorsi interni nella lingua corrente (/events => /it/events); mailto: e URL esterni restano come sono.
        if ($url !== null && str_starts_with($url, '/')) {
            $url = LaravelLocalization::localizeUrl($url);
        }
        $contacts[] = ['title' => $plain($item['title'] ?? null), 'value' => (string) $item['value'], 'url' => $url, 'description' => $plain($item['description'] ?? null)];
    }
@endphp
<section class="bg-bg py-14 md:py-20">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.2fr] lg:gap-16">
        <ul class="space-y-10" role="list">
            @foreach($contacts as $contact)
                <li>
                    @if($contact['title'])
                        <h2 class="text-sm font-semibold text-muted">{{ $contact['title'] }}</h2>
                    @endif
                    @if($contact['url'])
                        <a href="{{ $contact['url'] }}" class="mt-1 inline-block font-display text-2xl font-semibold break-all text-ink underline decoration-brand decoration-2 underline-offset-[6px] hover:decoration-[3px] md:text-3xl">{{ $contact['value'] }}</a>
                    @else
                        <p class="mt-1 font-display text-2xl font-semibold text-ink">{{ $contact['value'] }}</p>
                    @endif
                    @if($contact['description'])
                        <p class="mt-2 text-muted">{{ $contact['description'] }}</p>
                    @endif
                </li>
            @endforeach
        </ul>

        {{-- Modulo contatti funzionante (Livewire) --}}
        <div class="card p-6 md:p-8">
            @if(! empty($form_title))
                <h2 class="mb-6 font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ $plain($form_title) }}</h2>
            @endif
            @livewire(\Modules\Meetup\Http\Livewire\ContactForm::class)
        </div>
    </div>
</section>
