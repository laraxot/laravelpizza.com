# Layout della home

`resources/views/pages/index.blade.php` mostra i blocchi di `config/local/laravelpizza/database/content/pages/home.json`.

- **Senza blocchi laterali** (`sidebar_blocks` vuoto, il caso attuale): il contenuto occupa tutta la larghezza, come le altre pagine CMS. Hero, eventi e sezioni hanno già il loro sfondo scuro.
- **Con blocchi laterali**: griglia 3/4 + 1/4 dalla larghezza `lg`, la colonna è un `<aside>`.

Perché: con la colonna sempre presente e vuota la home mostrava un riquadro bianco vuoto in alto a destra e una colonna grigia per tutta l'altezza (`bg-gray-100`, card bianche di un modello generico). Corretto una prima volta l'11/11/2026, tornato con un sync del tema il 21/11, ritrovato dalla prova di rilascio da zero (issue #606). La regola sta nel componente Volt (`with()` → `hasSidebar`), che usa lo stesso `Page::getBlocksBySlug()` di `<x-page>`.

Test: `Modules/Meetup/tests/Feature/PagesTest.php` ("the home page is full width when it has no sidebar blocks").
