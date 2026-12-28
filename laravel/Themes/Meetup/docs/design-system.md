---
title: "Design system del tema Meetup: Forno e pomodoro"
type: reference
status: active
theme: Meetup
updated: 2026-12-28
story: docs/stories/7-10-ui-ux-front-office.md
qmd: "design system token colori palette tipografia bricolage inter tema chiaro scuro pulsanti card copertina evento motion reduce-motion cookie banner"
---

# Design system del tema Meetup: "Forno e pomodoro"

## Perché esiste

Il front office sembrava un template scuro qualsiasi con il rosso Laravel sopra: particelle, emoji, blob, onde, griglie di card tutte uguali, tema chiaro mezzo rotto (audit: [`docs/audit/ui-ux-front-office.md`](../../../../docs/audit/ui-ux-front-office.md)). Questa pagina fissa il sistema che lo sostituisce: una community italiana che si trova la sera a mangiare la pizza parlando di codice. Il colore viene dal materiale: pomodoro per l'azione, mozzarella per le superfici chiare, carbone caldo del forno per il tema scuro, basilico per gli stati positivi, crosta dorata come accento raro. Niente gradienti, niente viola, niente slate bluastro.

Tutto il codice sta in `resources/css/custom.css` (importato sia da `site.css`, pagine senza Filament, sia da `app.css`, pagine con Filament).

## Token

I valori chiari sono in `@theme` e diventano utility Tailwind (`bg-bg`, `text-ink`, `border-line`, `bg-brand`, `text-brand-ink`…). La classe `.dark` sull'elemento `html` ridefinisce le stesse variabili: **un'utility vale per entrambi i temi**, senza varianti `dark:` sparse.

| Token | Chiaro | Scuro | Uso |
|---|---|---|---|
| `bg` | `#fbf8f3` | `#16120f` | fondo pagina |
| `surface` | `#ffffff` | `#211b17` | card, form |
| `surface-2` | `#f3ede4` | `#2b241f` | fasce alternate, footer, copertine dei passati |
| `line` | `#e6ded2` | `#3a312a` | bordi da 1px |
| `control` | `#877c71` | `#857a6f` | bordo di campi e caselle (almeno 3,5:1 su tutti i fondi, WCAG 1.4.11); `line` resta solo per le divisioni |
| `ink` | `#1c1714` | `#f4efe8` | testo principale |
| `muted` | `#6b6158` | `#a89d92` | testo secondario |
| `brand` | `#c8281c` | `#c8281c` | fondi pieni: pulsante primario, fascia CTA, copertine |
| `brand-strong` | `#a82118` | `#a82118` | hover del primario |
| `brand-ink` | `#a82118` | `#ff6b5b` | testo e link nel colore del marchio |
| `on-brand` | `#ffffff` | `#ffffff` | testo su `brand` |
| `ok` / `on-ok` | `#2e7d4f` / bianco | `#6fd39a` / `#16120f` | "In corso", conferme |
| `accent` / `accent-fill` / `on-accent` | `#8a5a12` / `#f2b04a` / `#1c1714` | `#f2b04a` | "Ultimi posti" (meno del 5% della superficie) |
| `focus` | `#a82118` | `#ff6b5b` | anello di focus |

La palette di base (`tomato-*`, `basil-*`, `crust-*`) è l'unica fonte degli hex; i token semantici puntano lì.

**Viste dei moduli.** Profilo, menu utente, pagine Gdpr e Filament usano ancora `slate-*`, `gray-*`, `red-*`. In `@theme` queste scale puntano a `stone-*` (grigio caldo di Tailwind) e al pomodoro: il sito resta un solo prodotto anche dove la vista non è del tema. Le viste nuove usano solo i token semantici.

### Contrasti misurati (WCAG 2.x)

| Coppia | Colori | Rapporto |
|---|---|---|
| ink su bg chiaro | `#1c1714` / `#fbf8f3` | 16,77:1 |
| muted su bg chiaro | `#6b6158` / `#fbf8f3` | 5,70:1 |
| muted su surface-2 chiaro | `#6b6158` / `#f3ede4` | 5,19:1 |
| brand-ink su bg chiaro | `#a82118` / `#fbf8f3` | 6,85:1 |
| bianco su brand | `#ffffff` / `#c8281c` | 5,56:1 |
| ink su bg scuro | `#f4efe8` / `#16120f` | 16,28:1 |
| muted su surface scuro | `#a89d92` / `#211b17` | 6,41:1 |
| muted su surface-2 scuro | `#a89d92` / `#2b241f` | 5,75:1 |
| brand-ink su bg scuro | `#ff6b5b` / `#16120f` | 6,66:1 |
| brand-ink su surface scuro | `#ff6b5b` / `#211b17` | 6,08:1 |
| on-accent su crosta | `#1c1714` / `#f2b04a` | 9,38:1 |
| bianco su basilico | `#ffffff` / `#2e7d4f` | 5,05:1 |
| tomato-700 su bianco (pulsante su fascia pomodoro) | `#a82118` / `#ffffff` | 7,25:1 |

Tutti sopra 4,5:1 anche per il testo piccolo. La misura nel DOM delle pagine renderizzate è nell'audit (sezione "Prima/dopo").

## Tema chiaro e scuro

- Lo script in `<head>` di `components/layouts/main.blade.php` decide prima del primo disegno: scelta salvata (`localStorage.theme_dark`) oppure `prefers-color-scheme` del sistema.
- L'interruttore è nell'header (icona luna/sole da heroicons, accanto alla lingua; nel menu mobile con l'etichetta "Tema scuro"). `aria-pressed` = tema scuro attivo. Logica in `resources/js/app.js` (`initThemeToggle`).
- Nessuna sezione ha colori fissi: tutte usano i token. Il vecchio `@media (prefers-color-scheme: dark)` in `custom.css`, in conflitto con la classe `.dark`, non c'è più.

## Tipografia

- **Titoli: Bricolage Grotesque Variable** (OFL), servita dal sito con `@fontsource-variable/bricolage-grotesque` (nessun CDN). Utility `font-display`; `h1`, `h2`, `h3` la usano già dalla base, con `text-wrap: balance`. Il file latino è precaricato nel layout. Bricolage non ha il cirillico: per il russo i titoli ripiegano su Inter (`--font-display`).
- **Testo e interfaccia: Inter Variable**, già servita dal sito. Il subset cirillico si scarica solo se la pagina contiene caratteri cirillici (`unicode-range`): serve alle pagine `/ru` e al nome "Русский" nel selettore.
- **Cifre tabellari** (`tabular-nums`, anche su `time`) per date, orari e posti.

| Ruolo | Dimensione / interlinea | Peso | Tracking |
|---|---|---|---|
| display (H1 della home) | `clamp(2.6rem, 1.4rem + 4.6vw, 5rem)` / 0.98 | 700 | -0.035em |
| h1 pagine | `clamp(2.25rem, 1.6rem + 2.6vw, 3.5rem)` / 1.05 | 700 | -0.03em |
| h2 | 1.875–2.25rem | 700 | -0.025em |
| h3 | 1.125–1.25rem | 600 | -0.01em |
| testo | 1rem–1.125rem / 1.6, colonna di 65 caratteri | 400 | 0 |
| meta, label | 0.875rem | 500–600 | 0 |

Niente testo a 12px nel contenuto.

## Componenti

Definiti con `@utility` in `custom.css` (Tailwind 4 permette `@apply` solo di utility; così escono nel CSS solo se usati).

| Classe | Cosa | Regole |
|---|---|---|
| `container-site` | contenitore `max-w-6xl`, `px-5 sm:px-8` | un solo contenitore per tutte le sezioni |
| `btn` | base dei pulsanti | 44px di altezza, raggio `--radius-control` (6px), solo transizione di colore 150ms |
| `btn-primary` | pomodoro pieno | **uno per schermata**; etichetta = azione + oggetto ("Prenota il posto") |
| `btn-secondary` | bordo `line`, fondo `surface` | azioni alternative ("Tutti gli eventi") |
| `btn-ghost` | solo testo | azioni leggere nell'header ("Accedi") |
| `btn-on-brand` | bianco su fascia pomodoro | solo dentro `bg-brand` |
| `link` | testo `brand-ink`, sottolineato 2px | link nel testo |
| `card` | raggio `--radius-card` (10px), bordo `line`, fondo `surface`, ombra solo in chiaro | niente card dentro card |
| `badge` | pillola 13px | solo stati che cambiano la decisione: In corso, Esaurito, Ultimi posti, Iscritto |
| `field`, `field-label`, `field-error` | campi dei form del tema e dei Livewire del modulo Meetup | label sempre visibile sopra, 44px, errore sotto in `brand-ink` |
| `slice-cut` | taglio diagonale "a fetta" | unico segno grafico del marchio: copertine evento |

Niente pillole sui pulsanti, gradienti, ombre colorate, spostamenti in hover, icone dentro quadrati colorati, emoji come icone, eyebrow sopra i titoli.

### Copertina evento (`x-event-cover`)

`resources/views/components/event-cover.blade.php`. Quando un evento non ha immagine la copertina è l'informazione stessa, tutta da `Event::toBlockArray()`: città e orario in alto, giorno grande e mese in basso, fondo pomodoro per i futuri e `surface-2` per i passati, taglio a fetta. Con un'immagine caricata dal pannello mostra la foto. Taglie: `card` (16:9), `hero` (dettaglio evento), `mini` (miniatura dello stato vuoto della home). Dati: [`Modules/Meetup/docs/event-presentation-data.md`](../../../Modules/Meetup/docs/event-presentation-data.md).

### Blocchi delle pagine

| Blocco | Pagina | Cosa fa |
|---|---|---|
| `blocks.hero.next-event` | home | H1 + prossimo meetup reale (data, sede, posti, "Prenota il posto" verso `#iscrizione`); senza eventi: stato vuoto con l'ultimo incontro e "Proponi un talk" |
| `blocks.events.list` | home, eventi, i miei eventi | card con copertina, data con giorno della settimana, città e orario, posti liberi e "Gratis"; in home `skip: 1` (il primo è già nel hero) e `hide_when_empty` |
| `blocks.home.evening` | home | "Com'è una serata": tre passi in ordine, come una scaletta, senza orari inventati |
| `blocks.home.community` | home | numeri contati dal database (voci a zero nascoste) e "Proponi un talk" |
| `blocks.cta.next-event` | home, chi siamo | fascia pomodoro piena con il prossimo evento vero |
| `blocks.hero.page` | chi siamo, contatti | titolo e una riga, allineati a sinistra |
| `blocks.about.story` / `about.values` | chi siamo | colonna di lettura; valori in una lista divisa da linee |
| `blocks.contact.main` | contatti | email come link grandi a sinistra, modulo a destra |
| `blocks.events.detail` | dettaglio evento | hero basso con copertina, "Quando/Dove" (sede e indirizzo dal modello `Venue`), riquadro `#iscrizione` subito dopo su mobile, programma con relatori e host reali, organizzatore una sola volta, barra fissa in basso su mobile |

`hero.main`, `features.grid` e `cta.banner` restano per gli altri tenant, ridisegnati con gli stessi token.

## Motion

- Un solo momento: la conferma dell'iscrizione "si stampa" da sinistra (`lp-stamp`, 400ms, `cubic-bezier(0.16, 1, 0.3, 1)`), anche nella conferma del modulo contatti.
- Il resto: transizioni di colore da 150ms. Nessun `translate` in hover, nessun campo che si sposta al focus.
- `prefers-reduced-motion`: niente animazione né movimento, ma i cambi di stato (colori, comparse) restano. Non c'è più il kill globale `animation-duration: 0.01ms !important`, che cancellava anche il feedback.
- Particelle, emoji fluttuanti, blob e onde sono stati tolti (`components/ui/particles.blade.php` non esiste più).

## Barra di iscrizione su mobile

Nel dettaglio di un evento futuro, con posti liberi e utente non iscritto: barra fissa in basso (`data-sticky-cta`, solo sotto `lg`) con i posti e "Prenota il posto" verso `#iscrizione`. `initStickyEventCta` in `app.js` la nasconde quando il riquadro è sullo schermo (IntersectionObserver con `rootMargin` -25% in basso). Rispetta `env(safe-area-inset-bottom)`.

## Banner dei cookie

Il banner è del modulo Gdpr (solo cookie tecnici, nessuna scelta da fare). Il tema lo ridisegna in `custom.css` con `html .gdpr-cookiebar` (vince sullo `<style>` iniettato dal modulo): fondo `ink`, testo `bg`, pulsante pomodoro, titolo solo per i lettori di schermo, 13px su mobile. Il testo resta quello del modulo.

**Spento dal 28/12/2026** (`info_banner => false` in `config/local/laravelpizza/gdpr.php`, #626): con soli cookie tecnici il Garante non chiede il banner, basta la cookie policy, e la barra spostava la pagina al caricamento (CLS 0,132 su telefono, ora 0). Se il sito dichiara un cookie che chiede il consenso, la barra del consenso torna da sola.

## Prestazioni

- `site.css` (anonimi) circa 140 KB, 21 KB con gzip; la compressione in produzione la fa `public_html/.htaccess` (`mod_deflate`/`mod_brotli`).
- Livewire è caricato su tutte le pagine perché ogni pagina Folio è un componente Volt (regola Folio + Volt del progetto); in produzione (`APP_DEBUG=false`) il file è quello minificato e compresso.

## File

- `resources/css/custom.css`: token, base, componenti, banner cookie, motion.
- `resources/css/site.css`, `resources/css/app.css`: import di Tailwind, font, Filament (solo `app.css`), `custom.css`.
- `resources/js/app.js`: menu mobile (icona, focus, chiusura), tema, barra di iscrizione.
- `lang/{it,en,de,es,fr,ru}/site.php`: testi dei blocchi nuovi.
