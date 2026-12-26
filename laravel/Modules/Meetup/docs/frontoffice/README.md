---
title: "Front office (storico del modulo)"
type: index
document_type: index
---

# Front office (storico del modulo)

Pagine ripristinate dal digest `overflow-history.md`: front office, Folio/Volt, dashboard, asset. La documentazione viva del front office è nel tema (`laravel/Themes/Meetup/docs/`).

## Pagine

| Pagina | Di cosa parla |
|---|---|
| [Filosofia Architetturale: Pattern [container0] Generico](container0-pattern-philosophy.md) | Il pattern [container0] rappresenta la filosofia architetturale di LaravelPizza: un sistema generico, scalabile e CMS-driven che evita la… |
| [Pattern [container0]/[slug0] - Agnostic CMS-Driven](container0-slug0-agnostic-pattern.md) | Il file [container0]/[slug0]/index.blade.php deve essere completamente agnostico e CMS-driven. Non deve contenere logica specifica per alcun tipo… |
| [Container0 Slug0: Usare <x-page> NON <x-blocks.content-resolver>](container0-use-x-page-not-content-resolver.md) | 1. Logica specifica: content-resolver contiene logica per decidere quale componente renderizzare |
| [Events Detail Component - Slug0 Model Loading](events-detail-slug0-loading.md) | Il componente events/detail.blade.php può ricevere $slug0 tramite i content blocks JSON e caricare automaticamente il modello Event quando necessario. |
| [Events Detail Component - Plain Blade Pattern](events-detail-volt-class-pattern.md) | CMS block components in components/blocks/ are plain Blade files — not Volt, not Livewire. |
| [Folio Container Routing Priority: index.blade.php vs [slug].blade.php](folio-container-routing-priority.md) | Per la URL /it/events/laravel-beginners-pizza-night, Folio usa [container0]/[container1]/index.blade.php invece di [container0]/[slug].blade.php. |
| [Regola Critica: Pagine Folio = Solo JSON, NO Blade Files](folio-pages-json-only-rule.md) | {{-- File: Themes/Meetup/resources/views/pages/contact.blade.php --}} |
| [Folio Route Naming Convention](folio-route-naming-convention.md) | I nomi delle route Folio devono essere semantici e generici, non legati ai parametri specifici della route. |
| [Analisi Genesis Starter Kit - TALL Stack con Folio + Volt](genesis-starter-kit-analysis.md) | Genesis include le seguenti pagine pre-configurate: |
| [kinetic ux — screenshot & verifica (modulo meetup)](kinetic-ux-screenshot-analysis.md) | Questa nota “modulo-side” collega la business logic Meetup alla verifica visiva del tema pubblico (che è l’interfaccia primaria dell’utente). |
| [Stack Upstream Deep Study: Folio, Volt, Livewire 4, Filament 5](stack-upstream-deep-study-folio-volt-livewire4-filament5.md) | proprietà, azioni, rendering, nested components, eventi, validation. |
| [Best Practices Tailwind CSS - Modulo Meetup](tailwind-best-practices.md) | Questo documento descrive le best practices per l'utilizzo di Tailwind CSS nel tema Meetup e nel modulo. |
| [Implementazione Styling Tema Meetup](theme-styling-implementation.md) | Replicare il design di laravelpizza.com nel tema Meetup utilizzando gli stili e gli script dalla versione statica HTML già implementata in… |
| [Volt Automatic Route Parameter Binding](volt-automatic-route-binding.md) | new class extends Component { |
| [Volt Component: mount() vs Blocco @php - Best Practice](volt-mount-vs-php-block.md) | // ❌ SBAGLIATO: Logica nel blocco @php invece che in mount() |
