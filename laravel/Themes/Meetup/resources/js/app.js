// Laravel Pizza - JavaScript del tema Meetup.
// Solo ciò che le viste usano davvero (Themes/Meetup/docs/front-office-audit-fixes.md):
// - menu mobile dell'header;
// - chat dell'assistente AI, caricata solo dove c'è.
// La validazione dei form la fanno Livewire/Filament (messaggi tradotti), lo scorrimento morbido
// verso le ancore lo fa il CSS (`scroll-smooth` sul tag html).

// Chat dell'assistente AI: caricata solo se la pagina la contiene (utente collegato e fornitore AI configurato),
// così @ag-ui/client non pesa sulle pagine dei visitatori.
if (document.getElementById('meetup-assistant')) {
    import('./assistant.js');
}

function initMobileMenu() {
    const button = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');

    if (!button || !menu) {
        return;
    }

    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        button.setAttribute('aria-expanded', String(open));
    };

    button.addEventListener('click', () => {
        setOpen(menu.classList.contains('hidden'));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.classList.contains('hidden')) {
            setOpen(false);
            button.focus();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileMenu);
} else {
    initMobileMenu();
}

// Il vecchio service worker (/themes/Meetup/sw.js) metteva in cache file inesistenti: lo si toglie dai browser
// che lo avevano registrato.
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.getRegistrations()
        .then((registrations) => registrations
            .filter((registration) => registration.scope.includes('/themes/Meetup/'))
            .forEach((registration) => registration.unregister()))
        .catch(() => {});
}
