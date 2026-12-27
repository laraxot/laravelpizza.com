---
title: "Audit UI/UX del back office (Filament 5): problemi, correzioni, prima/dopo"
type: audit
updated: 2026-12-27
issue: 617
issues: [617, 618]
story: ../stories/7-11-filament-back-office.md
stories:
  - ../stories/7-11-filament-back-office.md
  - ../stories/7-12-back-office-relatori-sponsor-sedi.md
---
# Audit UI/UX del back office (Filament 5)

Audit del 26/12/2026 sui pannelli Filament 5.12.7 (l'ultima versione) con gli account demo `organizzatrice@` e
`superadmin@laravelpizza.test`, a 1440 e 390 px, tema chiaro e scuro. Criteri: ui-ux-pro-max (priorità 1-10),
taste-skill (dashboard "dentro il compito"), impeccable (modo *Operate*, Nielsen 0-4, gravità P0-P3).
Correzioni nella story [7-11](../stories/7-11-filament-back-office.md); dettagli tecnici nelle docs dei moduli:
[Xot: pannelli per tenant](../../laravel/Modules/Xot/docs/panels-per-tenant.md),
[Xot: scritture di lingua](../../laravel/Modules/Xot/docs/auto-label-write.md),
[User: menu](../../laravel/Modules/User/docs/admin-panel-navigation.md),
[Meetup: back office](../../laravel/Modules/Meetup/docs/back-office-panels.md).

## Voto (Nielsen, 10 euristiche, 0-4)

| Pannello | Prima | Dopo | Cosa ha pesato |
|---|---|---|---|
| `/meetup/admin` (organizzatori) | 27/40 | **34/40** | stato visibile (tab con conteggi, campanella, trend), date italiane, avviso di modifiche non salvate, "Duplica", azioni distruttive lontane dalla matita |
| Pannelli tecnici e `/user/admin` | 14/40 | **23/40** | hub `/admin`, pagine di prova e pannelli vuoti tolti, menu Utenti in tre gruppi tradotti, badge solo se servono; restano etichette e pagine grezze in Cms, Notify, Job, Xot |

## Problemi e stato

| # | Problema (gravità) | Correzione | Stato |
|---|---|---|---|
| P1-1 | Navigare i pannelli scriveva file di lingua (21 in un giro) con etichette grezze e un ordine di menu casuale (`rand`) | `ShouldWriteMissingTranslationsAction` (mai in produzione e sotto test, poi `xot.auto_label.write`); `getNavigationSort()` senza scritture; tenant a `false`. Verificato: nessun file di lingua cambiato dopo aver navigato tutti i pannelli | corretto |
| P1-2 | `/admin` mandava il super-admin alla home pubblica; "Profilo" puntava a `#` | Hub dei pannelli (`PanelsHubWidget`), redirect diretto per chi ha un solo pannello, profilo collegato | corretto |
| P1-3 | Pannelli e pagine di altri progetti (farmshops, mappe di prova, test di Notify e Media, OAuth/Passport/Team/Tenant, `restaurant::admin` in `BaseUser`) | `xra.disabled_panels` e `xra.hidden_panel_components` (meccanismo generico in Xot); `BaseUser` usa il modulo principale del tenant | corretto |
| P1-4 | `/user/admin`: 13 gruppi, inglese e doppioni, 5 azioni per riga, "Disattiva" col cestino, badge "0" | Enum `UserNavigationGroup` (Persone, Accessi e sicurezza, Configurazione), menu "⋮", `no-symbol`, badge grigi solo se > 0, colonne ridondanti nascoste | corretto |
| P1-5 | Ogni azione senza record era un pulsante pieno ("Disconnetti" rosso) | `LangServiceProvider` non forza più `button()`: Filament sceglie la vista per il contesto | corretto |
| P1-6 | Sette filtri sempre aperti; su mobile il primo evento a ~1.700 px | Tab In arrivo / Bozze / Passati / Tutti, filtri a tendina, niente statistiche sopra la lista, colonne essenziali su mobile, stato vuoto con azione | corretto |
| P1-7 | Modulo evento lungo, campi schema.org non impostabili, iscritti fuori vista | Due colonne con sezioni, modalità con campi condizionali, URL online, lingua, stato; tab "Iscritti (N)"; "Vedi sul sito", "Duplica"; "Salva" fisso | corretto |
| P1-8 | Nessun avviso di modifiche non salvate | `unsavedChangesAlerts()` in `XotBasePanelProvider`, SPA dal tenant, notifiche database nel pannello Meetup (prima iscrizione, quasi pieno, pieno) | corretto |
| P2-1 | Dashboard che conta e basta; widget morti | Iscrizioni 30 giorni con trend, posti liberi, prossimo evento, bozze; tabella con "tra N giorni" e capienza colorata; tolti 5 widget e la pagina doppia | corretto |
| P2-2 | Cestino rosso accanto alla matita, azioni prima del titolo | Azioni dopo le colonne, matita grigia, resto nel menu "⋮" (`HasXotTable::groupSecondaryRecordActions`) | corretto (Meetup, Utenti) |
| P2-3 | Date native `mm/dd/yyyy, 07:00 PM` | Picker non nativi `d/m/Y H:i`, settimana dal lunedì | corretto nel modulo evento |
| P2-4 | Favicon 404 sulle pagine interne, logo invisibile nel tema scuro | `getFavicon()` assoluta; `panel_logo` e `panel_logo_dark` (fetta con il nome) | corretto |
| P2-5 | Sidebar "Meetup · Amministrazione" | `<modulo>::panel.sidebar_title` → "Area organizzatori"; titoli leggibili per tutti i pannelli | corretto |
| P2-6 | Badge rossi | Grigi di default, bozze in arancio | corretto |
| P2-8 | Stato "Iscritto" rosso, nessun filtro | Verde/grigio con icona, filtro per stato | corretto |
| P2-7 | Moduli relatori/sponsor/sedi piatti (colonna unica, logo da incollare come URL, nessun aiuto), liste senza filtri né stato vuoto, cestino accanto alla matita | Story [7-12](../stories/7-12-back-office-relatori-sponsor-sedi.md): tre colonne con sezioni, foto e logo caricati (2 MB, solo JPEG/PNG/WebP), validazione e testi d'aiuto, liste con segnaposto, filtri a tendina, "Usato in eventi", stato vuoto, "⋮"; sei lingue ([Meetup: catalogo](../../laravel/Modules/Meetup/docs/back-office-catalog.md)) | corretto |
| P1-9 | Ogni organizzatore vedeva, modificava ed eliminava gli eventi di tutti (nessuna policy; `meetup::admin` saltava i controlli di Xot); badge e dashboard contavano tutto il sito | Story 7-12: `EventPolicy` + `Event::scopeManagedBy()` in `EventResource::getEloquentQuery()`; badge, tab, dashboard, iscritti e azioni multiple filtrati; super-admin su tutto e sceglie l'organizzatore; catalogo condiviso con eliminazione protetta ([Meetup: autorizzazione](../../laravel/Modules/Meetup/docs/back-office-authorization.md)) | corretto |
| P2-9, P2-10, P3 | Stati vuoti generici negli altri pannelli; pagina Ambiente con segreti in chiaro; rifiniture | vedi "Cosa resta" nella story 7-11 | aperto |

## Prima / dopo

| Schermata | Prima (audit) | Dopo |
|---|---|---|
| `/admin`, super-admin | redirect a `/it` (home pubblica) | ![Hub dei pannelli](img/bo-admin-hub-1440-chiaro.jpg) |
| Dashboard organizzatori, scuro | tre conteggi, "Da sempre" in rosso, logo nero su nero | ![Dashboard scura](img/bo-org-dashboard-1440-scuro.jpg) |
| Lista eventi | sette filtri aperti, matita e cestino rossi prima del titolo | ![Lista eventi con tab e menu ⋮](img/bo-org-eventi-lista-1440-chiaro.jpg) |
| Modifica evento | colonna singola, `cover_image`, date americane, iscritti in fondo | ![Modifica evento a due colonne](img/bo-org-evento-modifica-1440-chiaro.jpg) |
| Lista eventi a 390 px | primo evento a ~1.700 px | ![Lista eventi su telefono](img/bo-org-eventi-lista-390-chiaro.jpg) |
| Utenti | 13 gruppi, 5 icone per riga, tabella tagliata | ![Utenti](img/bo-user-utenti-1440-chiaro.jpg) |
| Modifica relatore (7-12) | colonna unica, `photo` senza upload, social come testo libero | ![Modifica relatore](img/bo-org-relatore-modifica-1440-chiaro.jpg) |
| Nuovo sponsor (7-12) | logo come URL da incollare, livello e ordine senza spiegazione | ![Nuovo sponsor](img/bo-org-sponsor-nuovo-1440-chiaro.jpg) |
| Modifica sede, scuro (7-12) | coordinate senza aiuto né controllo di coppia | ![Modifica sede scura](img/bo-org-sede-modifica-1440-scuro.jpg) |
| Relatori, scuro (7-12) | nome, ruolo rosso, cestino accanto alla matita | ![Lista relatori](img/bo-org-relatori-lista-1440-scuro.jpg) |
| Sponsor a 390 px (7-12) | nessun logo, nessun filtro | ![Sponsor su telefono](img/bo-org-sponsor-lista-390-chiaro.jpg) |

## Conoscenza e confidenza

| Area | Conoscenza | Confidenza | Criterio |
|---|---|---|---|
| `/meetup/admin` | 95% | 92% | tutte le pagine riviste a 1440/390, chiaro/scuro (relatori, sponsor e sedi con 7-12); test Pest su tab, filtri, azioni, campi condizionali, duplica, notifiche, dashboard, moduli e liste del catalogo, upload |
| Autorizzazione back office (eventi, catalogo) | 95% | 92% | `BackOfficeAuthorizationTest` (lista, badge, URL 404, policy, azioni multiple, iscritti, dashboard, super-admin) e regola del catalogo in `CatalogBackOfficeTest`; verificata a mano con due organizzatori e il super-admin |
| Hub e pannelli per tenant | 90% | 90% | test su pannelli disattivati, componenti nascosti (anche 404), hub, redirect |
| Pannelli tecnici (Cms, Notify, Job, Xot, Activity, Gdpr, Lang, Media) | 85% | 85% | dashboard viste in SPA senza errori JS; pagine interne riviste in [ui-ux-back-office-pagine-interne.md](ui-ux-back-office-pagine-interne.md) (#620) |

## Port nei moduli condivisi e differenze aperte

Le modifiche di #617 sono nei repo `module_*_fila5` e `theme_meetup_fila5` (un commit per repo, `Refs laraxot/laravelpizza.com#617`). In tre punti il modulo aveva già un meccanismo suo e il port si è adattato al modulo:

| Argomento | Nel progetto (oggi) | Nel modulo condiviso |
|---|---|---|
| Scrittura delle traduzioni mancanti | `xot.auto_label.write` + `ShouldWriteMissingTranslationsAction` | `lang.save_missing_translations` (ADR 0010 di Lang), spento di default |
| Hub `/admin` | `PanelsHubWidget` + `GetAccessiblePanelsAction`, ordine in `xra.admin_hub` | hub di `MainDashboard` con `GetAccessibleModulePanelsAction`, ordine da `navigation_sort` dei moduli |
| Nomi dei pannelli nell'hub | `lang/*/panel.php` (`hub_card`, `sidebar_title`) | `lang/*/module.php` (`name`, `description`) |
| SPA e avvisi di modifiche non salvate | `xra.panels_spa` | `xra.filament.spa`, `xra.filament.unsaved_changes_alerts` |

Le copie dei moduli dentro il progetto restano com'erano: allinearle è la sincronizzazione completa delle copie, che va decisa insieme al default di Xot `multi_factor_authentication` (nel modulo è obbligatorio; per gli organizzatori serve `optional` o `disabled` in `xra.php`). Già allineata: la pagina Ambiente (`EnvWidget`, `EnvData`), vedi `laravel/Modules/Xot/docs/env-page-secrets.md`.

Residui dei test di Xot: la suite di modulo (`vendor/bin/pest Modules/Xot/tests`) ha 112 fallimenti già presenti prima di #617, riscrive `config/local/laravelpizza/metatag.php` e lascia una cartella vuota `laravel/Xot`. Non bloccano la CI (che usa la suite `Project`), ma vanno sistemati.
