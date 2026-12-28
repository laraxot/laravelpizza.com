{{-- Pagine legali (privacy, termini, cookie). Stile del design system: Themes/Meetup/docs/design-system.md --}}
@php
    $pageTitle = $title ?? '';
    // `text_lang` nel JSON = lingua in cui il testo e' scritto: su /de, /es... ripiega sull'inglese e va dichiarato (WCAG 3.1.2).
    // Non si chiama `lang`: quel nome, nelle view, e' gia' la lingua della pagina.
    $textLang = is_string($text_lang ?? null) && $text_lang !== app()->getLocale() ? $text_lang : null;
    $pageSubtitle = $subtitle ?? '';
    $pageDescription = $description ?? '';
    $pageLastUpdated = $last_updated ?? null;
    $pageSections = isset($sections) && is_array($sections) ? $sections : [];
    $pageContacts = isset($contacts) && is_array($contacts) ? $contacts : [];
@endphp

<section class="border-b border-line bg-bg text-ink" @if($textLang) lang="{{ $textLang }}" @endif>
    <div class="container-site max-w-5xl py-14 md:py-20">
        <div class="max-w-3xl">

            @if($pageTitle !== '')
                <h1 class="font-display text-4xl font-bold tracking-[-0.03em] text-ink sm:text-5xl">
                    {{ $pageTitle }}
                </h1>
            @endif

            @if($pageSubtitle !== '')
                <p class="mt-4 text-lg text-muted">
                    {{ $pageSubtitle }}
                </p>
            @endif

            @if($pageDescription !== '')
                <p class="mt-6 max-w-2xl text-base leading-8 text-muted">
                    {{ $pageDescription }}
                </p>
            @endif

            @if(is_string($pageLastUpdated) && $pageLastUpdated !== '')
                <div class="badge mt-8 border border-line text-muted">
                    {{ $pageLastUpdated }}
                </div>
            @endif
        </div>
    </div>
</section>

<section class="bg-bg py-14 text-ink">
    <div class="container-site max-w-5xl">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_280px]">
            <article class="card p-6 sm:p-8 lg:p-10" @if($textLang) lang="{{ $textLang }}" @endif>
                @foreach($pageSections as $section)
                    @php
                        $sectionTitle = is_array($section) ? (string) ($section['title'] ?? '') : '';
                        $sectionParagraphs = is_array($section) && isset($section['paragraphs']) && is_array($section['paragraphs'])
                            ? $section['paragraphs']
                            : [];
                        $sectionItems = is_array($section) && isset($section['items']) && is_array($section['items'])
                            ? $section['items']
                            : [];
                    @endphp

                    <section class="@if(! $loop->first) mt-10 border-t border-line pt-10 @endif">
                        @if($sectionTitle !== '')
                            <h2 class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">
                                {{ $sectionTitle }}
                            </h2>
                        @endif

                        @foreach($sectionParagraphs as $paragraph)
                            @if(is_string($paragraph) && $paragraph !== '')
                                <p class="mt-4 max-w-[65ch] text-base leading-8 text-ink">
                                    {{ $paragraph }}
                                </p>
                            @endif
                        @endforeach

                        @if($sectionItems !== [])
                            <ul class="mt-5 space-y-3">
                                @foreach($sectionItems as $item)
                                    @if(is_string($item) && $item !== '')
                                        <li class="flex gap-3 text-base leading-7 text-ink">
                                            <span class="mt-1 h-2.5 w-2.5 flex-none rounded-full bg-brand"></span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach
            </article>

            <aside class="space-y-6">
                <div class="card p-6">
                    <h2 class="font-display text-lg font-bold text-ink">{{ __('pub_theme::navigation.contact') }}</h2>
                    <p class="mt-3 text-sm leading-6 text-muted">
                        {{ __('pub_theme::legal.article.contact_intro.message') }}
                    </p>

                    <dl class="mt-5 space-y-4" @if($textLang) lang="{{ $textLang }}" @endif>
                        @foreach($pageContacts as $contact)
                            @php
                                $contactLabel = is_array($contact) ? (string) ($contact['label'] ?? '') : '';
                                $contactValue = is_array($contact) ? (string) ($contact['value'] ?? '') : '';
                                $contactUrl = is_array($contact) ? (string) ($contact['url'] ?? '') : '';
                            @endphp

                            @if($contactLabel !== '' && $contactValue !== '')
                                <div>
                                    <dt class="text-sm font-semibold text-muted">
                                        {{ $contactLabel }}
                                    </dt>
                                    <dd class="mt-1 text-sm font-medium text-ink">
                                        @if($contactUrl !== '')
                                            <a href="{{ $contactUrl }}" class="link">
                                                {{ $contactValue }}
                                            </a>
                                        @else
                                            {{ $contactValue }}
                                        @endif
                                    </dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </div>

                <div class="rounded-[var(--radius-card)] border-l-4 border-brand bg-surface-2 p-6">
                    <h2 class="font-display text-lg font-bold text-ink">{{ __('pub_theme::legal.article.note.title') }}</h2>
                    <p class="mt-3 text-sm leading-6 text-ink">
                        {{ __('pub_theme::legal.article.note.message') }}
                    </p>
                </div>
            </aside>
        </div>
    </div>
</section>
