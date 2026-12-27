@props(['title' => null, 'description' => null])
@php
    // Titolo e descrizione espliciti (slot o attributo) per <title> e meta description; senza, li decide il CMS.
    $metaTitle = filled($title) ? trim(strip_tags((string) $title)) : null;
    $metaDescription = filled($description) ? trim(strip_tags((string) $description)) : null;
    // Componenti Filament solo dove servono: moduli di accesso e registrazione (/{lingua}/auth/...) e menu utente da
    // loggati. Il visitatore anonimo (e Googlebot) scarica CSS e JS più leggeri (issue #584).
    $needsFilament = auth()->check() || request()->is('*/auth', '*/auth/*');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    {{-- Tema chiaro/scuro prima del primo disegno, dentro <head> (uno script fuori da head rende l'HTML non valido).
         Senza una scelta salvata dall'interruttore dell'header segue il sistema (prefers-color-scheme).
         @see Themes/Meetup/docs/design-system.md --}}
    @prepend('head')
        <script>
            (function(){var d=document.documentElement,v=null;try{v=localStorage.getItem('theme_dark');}catch(e){}var dark=v===null?window.matchMedia('(prefers-color-scheme: dark)').matches:v!=='false';d.classList.toggle('dark',dark);})();
        </script>
        {{-- Il font dei titoli della prima schermata (solo il file latino): niente salto di carattere sull'H1 --}}
        <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource-variable/bricolage-grotesque/files/bricolage-grotesque-latin-wght-normal.woff2', 'themes/'.\Modules\Xot\Datas\MetatagData::make()->getPubTheme()) }}" as="font" type="font/woff2" crossorigin>
    @endprepend
    {{-- <head> del CMS (Modules/Cms/View/Components/Head): titolo, descrizione, canonical, hreflang delle sole lingue scritte,
         robots, Open Graph, dati strutturati (Organization/WebSite in home, pagina + briciole altrove). Le pagine aggiungono
         i loro tag con @push('head') (es. JSON-LD Event nel dettaglio evento). --}}
    @push('head')
        @vite(['resources/js/app.js'], 'themes/'.\Modules\Xot\Datas\MetatagData::make()->getPubTheme())
    @endpush
    <x-cms::head :title="$metaTitle" :description="$metaDescription" :stylesheet="$needsFilament ? 'resources/css/app.css' : 'resources/css/site.css'" theme-color="#16120f" />
    <body class="bg-bg font-sans text-ink antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[60] focus:rounded-md focus:bg-surface focus:px-4 focus:py-3 focus:text-ink">
            {{ __('pub_theme::layout.skip_links.main_content.label') }}
        </a>
        {{ $slot }}

        @livewireScripts
        {{-- JS dei componenti Filament (schemi, form, azioni) usati dai widget pubblici di login e registrazione --}}
        @if($needsFilament)
            @filamentScripts
        @endif
    </body>
</html>
