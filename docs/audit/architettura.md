---
title: "Audit di architettura e qualità del codice"
type: audit
area: architettura
issue: 608
created: 2026-12-26
updated: 2026-12-26
---

# Audit di architettura e qualità del codice

Ambito: `laravel/app`, `laravel/Modules/*`, `laravel/Themes/Meetup`. Metro di giudizio: [`CLAUDE.md`](../../CLAUDE.md). Metodo: sola lettura con prove ripetibili (grep, `git ls-files`, lettura del codice). **[P]** = da correggere in questo progetto; **[S]** = nel modulo condiviso (repository del modulo, ricade su tutti i progetti fila5).

## Problemi e stato

| # | Problema | Dest. | Stato |
|---|---|---|---|
| 1 | Header e footer non usano i blocchi delle JSON `sections/header.json` e `footer.json` (navigazione scritta nella Blade, JSON ignorati, `blocks/navigation/v1` morto) | P | aperto (link e voci corretti in `defb11d26`, ma non ancora CMS-driven) |
| 2 | Cinque implementazioni per login, logout, registrazione e reset password (widget, Livewire, Volt di Cms, logica inline nella pagina `password/[token]`) | S+P | aperto |
| 3 | Due chiavi per la pagina dopo il login (`auth.post_login_path` e `xra.post_login_path`, da tenere uguali a mano); default del modulo `/area-personale` di un altro progetto | S+P | aperto |
| 4 | Moduli condivisi con contenuti di altri progetti (slug Fixcity in `ResolveRobotsPolicyAction`, alias di default in `SeoConfigData`, `noreply@fixcity.eu` in 7 file di Notify, pagine PA in User) | S | aperto |
| 5 | Classi che estendono Filament direttamente (Rating `HasRatingResource/` orfana, `Pulse/LoginWidget`, 3 `AdminPanelProvider` morti in AI/Cms/Gdpr) | S | aperto |
| 6 | Pagine Folio dei moduli montate sugli stessi URI del tema: pagine di User irraggiungibili; link `/dashboard` nel menu mobile in 404 | S+P | link `/dashboard` tolto in `defb11d26`; montaggio aperto |
| 7 | Codice morto in Meetup (widget calendario e timeline, `MeetupDashboard`, Propose/Approve/Reject senza UI, `SeedEventsFromJsonAction` doppione) | P | aperto (Propose/Approve/Reject: decisione di prodotto) |
| 8 | Viste del tema morte con SVG inline e link non localizzati | P | corretto: 15 viste eliminate in `defb11d26` |
| 9 | SVG inline nelle Blade del tema (regola 0d): 86 in 26 file | P | in parte (registrazione e viste morte in `defb11d26`); manca il test di architettura |
| 10 | Logica di dominio nelle viste (`[container0]/[slug0]` con caso speciale `events`, query nei blocchi, reset password inline) | P | aperto |
| 11 | Output di test e strumenti tracciati in `laravel/` e `storage/` (4,9 MB, `config_dump.txt` con password) | P | corretto in `289523503` (+ `.gitignore`) |
| 12 | 64 file di backup nei moduli (`.up`, `.old`, `composer copy.json`…) e 136 coppie che differiscono solo per le maiuscole | S | coppie nelle docs corrette in `850af3b6d`; codice aperto |
| 13 | Codice morto in `app/` e nei provider (`FolioServiceProvider`, `VoltServiceProvider`, `boot()` che chiama solo parent) | P+S | provider di `app/` tolti in `23bc37a77`; resto aperto |
| 14 | Config del tenant con file di altri progetti (`quaeris`, `limesurvey`, `exchanges`…), `morph_map.php` verso moduli inesistenti, tenant fantasma `config/local/pizza/` | P | aperto |
| 15 | Componenti duplicati fra tema, UI e User; `footer/deafult.blade.php` | P+S | aperto |
| 16 | Actions di scrittura con `array<string, mixed>` invece di un DTO `EventData` | P | aperto |
| 17-19 | Stringhe fisse residue, `declare(strict_types=1)` mancante in 112 file (63 config), `app()->getLocale()` dove serve `LaravelLocalization::getCurrentLocale()` | P+S | aperto |
| 20 | `@see` verso docs inesistenti | P+S | perimetro Meetup/tema/app: 0 rotti su 29 (`851bb48ad`); Cms 7→2, User 100→28 (`effe6e6fd`); Xot 272 aperti |

## Verificato e a posto

- Nessun `belongsToMany(` diretto fuori da `RelationX.php` (implementazione di `belongsToManyX`).
- Moduli condivisi senza `use Modules\Meetup\…`.
- Front office solo Folio + Volt + JSON: nessun controller di pagina; `routes/web.php` senza rotte attive.
- Tutte le 14 viste di blocco citate nelle JSON esistono; symlink di tema e asset relativi e conformi.
- Resource, Page, Widget e RelationManager di Meetup estendono le basi Xot; `MeetupServiceProvider` minimo con `#[Override]`.
- 0 `@phpstan-ignore` in Meetup e nel tema; logica delle iscrizioni nelle Actions.

## Ordine di intervento suggerito

1. Codice morto in Meetup e config del tenant (punti 7 e 14).
2. Header e footer da CMS, chiave post-login unica (1 e 3).
3. Icone in file `.svg` con test di guardia, resolver per contenitore, `EventData` (9, 10, 16).
4. Nei repository dei moduli: 2, 4, 5, 6, 12, 13, ciascuno con story e issue, dopo un grep sugli altri progetti fila5.

## Conoscenza e confidenza

| Aspetto | Valore | Criterio |
|---|---:|---|
| Conoscenza del codice | 70% | letti CLAUDE.md, risoluzione del tema, montaggio Folio/Volt, catch-all, provider, widget di auth, Actions di Meetup; conteggi su tutti i 31 572 file tracciati; app non eseguita |
| Confidenza sui punti "verificato" | 90% | prova testuale per ogni affermazione; margine per i riferimenti costruiti a runtime |
| Confidenza sui punti "probabile" (oscuramento delle pagine di User) | 65% | dipende dall'ordine di matching di Folio, non provato con richieste HTTP |

## Audit precedente (5/11/2026)

La vista d'insieme dell'architettura ricostruita dal codice il 5/11 (diagramma dei flussi, moduli, provider) è in [`architecture-overview.md`](architecture-overview.md), l'inventario dei moduli in [`module-inventory.md`](module-inventory.md) e [`project-overview.md`](project-overview.md); i rischi trasversali in [`risk-register.md`](risk-register.md).
