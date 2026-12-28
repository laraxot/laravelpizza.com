// Laravel Pizza - JavaScript del tema Meetup.
// Solo ciò che le viste usano davvero (Themes/Meetup/docs/front-office-audit-fixes.md):
// - menu mobile dell'header;
// - interruttore del tema chiaro/scuro (Themes/Meetup/docs/design-system.md);
// - barra di iscrizione fissa su mobile nel dettaglio evento, nascosta quando il riquadro dell'iscrizione è visibile;
// - focus sul primo campo sbagliato dopo un invio non valido;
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
        button.querySelector('[data-menu-icon="open"]')?.classList.toggle('hidden', open);
        button.querySelector('[data-menu-icon="close"]')?.classList.toggle('hidden', !open);
        if (open) {
            menu.querySelector('a, button')?.focus();
        }
    };

    button.addEventListener('click', () => {
        setOpen(menu.classList.contains('hidden'));
    });

    // Un link del menu porta via o a un'ancora della stessa pagina: il menu si chiude
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a[href]')) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.classList.contains('hidden')) {
            setOpen(false);
            button.focus();
        }
    });
}

// Tema: lo script in <head> (layouts/main) applica la scelta salvata o quella di sistema prima del primo disegno;
// qui gli interruttori la cambiano e la ricordano. aria-pressed = tema scuro attivo.
function initThemeToggle() {
    const root = document.documentElement;
    const toggles = document.querySelectorAll('[data-theme-toggle]');
    const sync = () => toggles.forEach((toggle) => toggle.setAttribute('aria-pressed', String(root.classList.contains('dark'))));

    toggles.forEach((toggle) => toggle.addEventListener('click', () => {
        const dark = !root.classList.contains('dark');
        root.classList.toggle('dark', dark);
        try {
            localStorage.setItem('theme_dark', String(dark));
        } catch (e) {
            // navigazione privata senza storage: il tema cambia solo per questa pagina
        }
        sync();
    }));
    sync();
}

// Barra "Prenota il posto" in fondo allo schermo (solo mobile, dettaglio evento): sparisce quando il riquadro
// dell'iscrizione (#iscrizione) è sullo schermo, così non copre il modulo né lo ripete.
function initStickyEventCta() {
    const bar = document.querySelector('[data-sticky-cta]');
    const target = document.getElementById('iscrizione');

    if (!bar || !target || !('IntersectionObserver' in window)) {
        return;
    }

    // -25% in basso: il riquadro conta come "visibile" solo quando ne entra un pezzo vero, non il bordo superiore
    new IntersectionObserver(([entry]) => {
        bar.toggleAttribute('hidden', entry.isIntersecting);
    }, { rootMargin: '0px 0px -25% 0px' }).observe(target);
}

// Invio con errori (Livewire/Filament): il pulsante si disabilita durante la richiesta e il focus cade sul body, quindi chi
// usa la tastiera o un lettore di schermo non sa cosa correggere. Quando arrivano gli errori il focus va al primo campo
// sbagliato (WCAG 3.3.1). Themes/Meetup/docs/accessibility.md
function initInvalidFieldFocus() {
    const invalid = '[aria-invalid="true"], .fi-invalid input, .fi-invalid textarea, .fi-invalid select';

    document.addEventListener('submit', ({ target: form }) => {
        const root = form.closest('[wire\\:id]');

        if (!root) {
            return;
        }

        const stop = () => {
            observer.disconnect();
            clearTimeout(timeout);
        };
        const observer = new MutationObserver(() => {
            // Finché la richiesta è in corso gli errori sullo schermo sono quelli del tentativo precedente
            if (form.querySelector('button[type="submit"]:disabled')) {
                return;
            }
            // Se nel frattempo la persona si è spostata su un altro campo non le si toglie il focus
            if (document.activeElement === document.body || document.activeElement?.matches('button[type="submit"]')) {
                form.querySelector(invalid)?.focus();
            }
            stop();
        });
        const timeout = setTimeout(stop, 15000);

        observer.observe(root, { subtree: true, childList: true, attributes: true, attributeFilter: ['disabled', 'aria-invalid', 'class'] });
    }, true);
}

function init() {
    initMobileMenu();
    initThemeToggle();
    initStickyEventCta();
    initInvalidFieldFocus();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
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
