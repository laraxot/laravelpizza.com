---
title: "Audit UI/UX delle pagine interne dei pannelli tecnici (Filament 5)"
type: audit
updated: 2026-12-27
issue: 620
follow-up: [623, 625]
story: ../stories/7-14-pannelli-tecnici-pagine-interne.md
---
# Pagine interne dei pannelli tecnici

Seguito di [ui-ux-back-office.md](ui-ux-back-office.md) (#617, dashboard): qui elenchi, moduli di creazione e modifica,
schede, relation manager e pagine custom dei pannelli **Cms, Notify, Job, Activity, Gdpr, Lang, Media e Geo** (gli
altri pannelli tecnici, `ai`, `rating`, `seo`, `tenant`, `ui`, sono spenti per LaravelPizza in `xra.disabled_panels`).
Audit del 27/12/2026 come super-admin sul database demo più dati di prova creati dalle factory dei moduli, a 1440 px e
390 px per gli elenchi principali. Criteri: impeccable (modo *Operate*, Nielsen 0-4, gravità P0-P3, carico cognitivo),
taste-skill e ui-ux-pro-max (stati vuoti, colonne, etichette, date, colori con significato).
Correzioni nella story [7-14](../stories/7-14-pannelli-tecnici-pagine-interne.md).

## Metodo

1. Elenco di tutte le pagine dei pannelli attivi (risorse: `index`, `create`, `edit`, `view`, pagine extra; pagine
   custom e cluster), salvo quelle nascoste in `xra.hidden_panel_components`.
2. Giro con Playwright: stato HTTP, errori JS in console, chiavi di traduzione grezze nel testo, intestazioni delle
   colonne, overflow orizzontale; screenshot a pagina intera. 125 pagine prima, 128 dopo (le pagine di modifica e le
   schede si trovano dai link delle liste).
3. Test Pest `Modules/Meetup/tests/Feature/Admin/TechnicalPanelsSmokeTest.php` (suite `Project`, quella della CI):
   stesse pagine, 200 per il super-admin e nessuna chiave grezza (`notify::contact.fields.x.label`, `fields.value.label`).
   Sta in Meetup e non in Xot perché la lista dei pannelli è quella di LaravelPizza e la suite `Project` blocca la CI.

## Voto (Nielsen, 10 euristiche, 0-4)

| Pannello | Prima | Dopo | Cosa ha pesato |
|---|---|---|---|
| Cms `/cms/admin` | 22/40 | **28/40** | Aspetto → Header in 500; titoli «Nuovo Page Content», «Nuovo Pagina»; pulsante «create» doppio |
| Notify `/notify/admin` | 15/40 | **28/40** | etichette grezze in 4 elenchi su 6 (`Contact type`, `Is active`); modulo contatto su colonne inesistenti (modifica vuota, salvataggio a vuoto); filtri «attivi/inattivi» su una colonna inesistente (errore SQL); anteprima template 404 |
| Job `/job/admin` | 12/40 | **27/40** → **31/40** (#625) | attività pianificate in 500 (icona `history`, stato `1` senza icona); 6 elenchi su 9 con solo id e date o colonne `name` vuote; filtro «stato» su colonna inesistente; messaggi in inglese |
| Activity `/activity/admin` | 14/40 | **30/40** | registro attività modificabile (e la modifica in 500), eventi archiviati in 500, classi e UUID come colonne principali; ora registri in sola lettura con scheda leggibile |
| Gdpr `/gdpr/admin` | 18/40 | **28/40** | profili con solo id e date; cluster «Profilo» doppione di Consensi e Profili; consensi senza date di accettazione e revoca |
| Lang `/lang/admin` | 18/40 | **25/40** | elenco dei file con la chiave grezza `xot::yes_no_enum`; ora modulo + file con filtro per modulo |
| Media `/media/admin` | 16/40 | **27/40** | conversioni in 500 (opzione di filtro `null`); 11 colonne a vista con la dimensione in byte |
| Geo `/geo/admin` | 18/40 | **26/40** | località con solo nome e data; «principale» come `1`/`0`; etichette inglesi (`Route`, `Postal code`) |

Comune a tutti (prima): due pulsanti «Nuovo» (uno con l'etichetta grezza «create»), matita e cestino rossi **prima**
delle colonne, filtri sempre aperti con «Applica filtri», date `dic 27, 2026 18:30:00`, titolo dell'elenco al
singolare, «Elimina» come pulsante rosso in cima alla modifica, nessun «Modifica» dalla scheda.

## Problemi e stato

| # | Problema (gravità) | Correzione | Stato |
|---|---|---|---|
| P0-1 | Sei pagine in 500 o 404: Cms Header, Job attività pianificate, Activity eventi archiviati e modifica attività, Media conversioni, Notify anteprima template | `Headernav` senza `InteractsWithForms`; `SchedulesTable` riscritta e stati di `Job\Enums\Status` tradotti; `EnumTrait::getIcon()` `null` se non tradotta; `JsonPreview` al posto della vista `chiave=valore`; filtri delle conversioni senza valori vuoti; `mount()` nell'anteprima | corretto |
| P1-1 | Registri modificabili (attività, eventi archiviati, snapshot) | sola lettura: solo elenco e scheda, `canCreate()`/`canEdit()` falsi; `XotBaseResource::getPages()` registra `Create…`/`Edit…` solo se la classe esiste | corretto |
| P1-2 | Modulo contatto e filtri su colonne che non esistono | `ContactForm` sui campi veri in una sezione; filtri per tipo e verifica | corretto |
| P1-3 | Etichette grezze (`contact_type`, `Is active`, `fields.x.label`) | traduzioni di colonne, filtri, sezioni e nomi delle risorse (`model.label/plural/create`) in tutte le lingue dei file toccati; ripiego generale sull'etichetta leggibile di Filament (`AutoLabelAction`) | corretto nei pannelli rivisti |
| P1-4 | Due «Nuovo», uno con «create»; titoli «Nuovo Pagina» | un solo pulsante (pagina); `XotBaseResource::getCreateLabel()` scarta i valori grezzi e usa `model.create` («Nuova pagina») anche come titolo della creazione | corretto (generale) |
| P2-1 | Azioni prima delle colonne, cestino rosso accanto alla matita | dopo le colonne, «Visualizza» e «Modifica» grigi, il resto nel menu «⋮» (default di `HasXotTable`) | corretto (generale) |
| P2-2 | Filtri sempre aperti | tendina con contatore (default di `HasXotTable`) | corretto (generale) |
| P2-3 | Date americane | `d/m/Y` e `d/m/Y H:i` da `app.date_format` per tabelle e schede | corretto (generale) |
| P2-4 | Elenchi con solo id e date, colonne utili assenti | colonne scelte per compito in Job, Activity, Gdpr, Media, Geo, Notify, Lang; id e dati tecnici nel selettore delle colonne | corretto |
| P2-5 | Scheda senza «Modifica», modifica con «Elimina» rosso in cima | «Indietro» + «Modifica» nella scheda; «Elimina» nel menu «⋮» della modifica | corretto (generale) |
| P2-6 | Cluster Gdpr «Profilo» doppione | nascosto per tenant (`xra.hidden_panel_components`) | corretto |
| P3-1 | Badge del filtro con «0» quando nessun filtro è attivo (stato di sessione dei filtri persistenti) | — | aperto |
| P3-2 | Pagine custom di Job (Job Monitor, Job Status) e LogViewer di Activity: rese ma non riprogettate. Job Monitor avviava un `queue:listen` a ogni visita (`worker:check`), Job Status lanciava `queue:listen` nella richiesta web (widget orologio) e aveva un pulsante su un metodo inesistente | Job Monitor fatto di widget (riepilogo, ultimi falliti con "Riprova", ultime esecuzioni); Job Status con configurazione in sola lettura e comandi descritti in due gruppi; LogViewer con riepilogo per livello, voci a blocchi di 50, date del tenant, titolo tradotto (story [7-16](../stories/7-16-factory-e-pagine-job.md), #625) | corretto |
| P3-3 | Lotti di job, esecuzioni dei job, caricamenti temporanei: colonne non riviste (solo id nascosto e date) | colonne per compito, stati come badge tradotti, filtri per stato, stato vuoto; esecuzioni in sola lettura; dimensione leggibile dei caricamenti (#625) | corretto |
| P3-4 | Factory dei moduli rotte per demo e test: `Notification` (colonna `tenant_id`), `FailedJob`/`JobManager` (`updated_at`), Gdpr `Profile` (id vuoto), Cms `Menu`, `Export` senza factory | colonne mancanti con migrazioni additive, modelli allineati alle tabelle di Laravel (`failed_jobs` senza timestamp, `jobs`/`job_batches` con date Unix), factory realistiche e un test Pest per ognuna; `reset-demo.sh` crea anche i dati del pannello Job (#623). Aperti: seeder Cms che scrivono pagine finte nella cartella del tenant, `Menu.items` fuori da `$schema` | corretto (aperti annotati) |

## Prima / dopo

| Schermata | Prima | Dopo |
|---|---|---|
| Notify, contatti | ![Contatti prima](img/bo-int-notify-contatti-prima-1440.jpg) | ![Contatti dopo](img/bo-int-notify-contatti-dopo-1440.jpg) |
| Notify, modifica contatto | ![Modifica prima](img/bo-int-notify-contatto-modifica-prima-1440.jpg) | ![Modifica dopo](img/bo-int-notify-contatto-modifica-dopo-1440.jpg) |
| Activity, registro | ![Registro prima](img/bo-int-activity-registro-prima-1440.jpg) | ![Registro dopo](img/bo-int-activity-registro-dopo-1440.jpg) |
| Activity, scheda di un'attività | modifica in 500 | ![Scheda](img/bo-int-activity-scheda-dopo-1440.jpg) |
| Job, attività pianificate | ![Errore 500](img/bo-int-job-pianificate-prima-1440.jpg) | ![Pianificate dopo](img/bo-int-job-pianificate-dopo-1440.jpg) |
| Job, job falliti | ![Falliti prima](img/bo-int-job-falliti-prima-1440.jpg) | ![Falliti dopo](img/bo-int-job-falliti-dopo-1440.jpg) |
| Media, elenco | ![Media prima](img/bo-int-media-elenco-prima-1440.jpg) | ![Media dopo](img/bo-int-media-elenco-dopo-1440.jpg) |
| Job Monitor | ![Monitor prima](img/bo-int-job-monitor-prima-1440.jpg) | ![Monitor dopo](img/bo-int-job-monitor-dopo-1440.jpg) |
| Job Status | ![Status prima](img/bo-int-job-status-prima-1440.jpg) | ![Status dopo](img/bo-int-job-status-dopo-1440.jpg) |
| Log di sistema | ![Log prima](img/bo-int-activity-logviewer-prima-1440.jpg) | ![Log dopo](img/bo-int-activity-logviewer-dopo-1440.jpg) |
| Lotti di job | ![Lotti prima](img/bo-int-job-lotti-prima-1440.jpg) | ![Lotti dopo](img/bo-int-job-lotti-dopo-1440.jpg) |
| Esecuzioni dei job | ![Esecuzioni prima](img/bo-int-job-esecuzioni-prima-1440.jpg) | ![Esecuzioni dopo](img/bo-int-job-esecuzioni-dopo-1440.jpg) |
| Caricamenti temporanei | ![Caricamenti prima](img/bo-int-media-caricamenti-prima-1440.jpg) | ![Caricamenti dopo](img/bo-int-media-caricamenti-dopo-1440.jpg) |
| Job Monitor, lotti, log (390 px) | ![Monitor prima](img/bo-int-job-monitor-prima-390.jpg) ![Lotti prima](img/bo-int-job-lotti-prima-390.jpg) | ![Monitor dopo](img/bo-int-job-monitor-dopo-390.jpg) ![Lotti dopo](img/bo-int-job-lotti-dopo-390.jpg) ![Log dopo](img/bo-int-activity-logviewer-dopo-390.jpg) |
| Telefono (390 px) | — | ![Contatti](img/bo-int-notify-contatti-dopo-390.jpg) ![Registro](img/bo-int-activity-registro-dopo-390.jpg) |

A 390 px nessun elenco va in overflow orizzontale: `stackedOnMobile()` di `HasXotTable` trasforma le righe in schede.

## Conoscenza e confidenza

| Area | Conoscenza | Confidenza | Criterio |
|---|---|---|---|
| Elenchi, moduli e schede dei pannelli tecnici | 85% | 85% | ogni pagina aperta dal browser e dal test Pest; colonne e etichette verificate sull'HTML |
| Strato condiviso XotBase (azioni, filtri, date, etichette) | 85% | 80% | suite `Project` verde (667 test) dopo il cambio dei default; gli altri progetti ereditano i default nuovi (vedi `laravel/Modules/Xot/docs/back-office-internal-pages.md`) |
| Pagine custom (Job Monitor, Job Status, LogViewer, impostazioni) | 80% | 80% | Job Monitor, Job Status e LogViewer riprogettati (#625) e aperti a 1440/390 px senza errori; impostazioni dei moduli non riviste |
| Factory dei moduli (Notify, Job, Gdpr, Cms, Media) | 85% | 85% | un test Pest per factory (crea e rilegge), `reset-demo.sh` pulito (#623) |
| Test dei moduli condivisi | 60% | 70% | i test toccati sono allineati; le suite di modulo hanno fallimenti già presenti prima (Activity 20, Lang 9, Job 28, Cms/Gdpr/Notify per login e registrazione) |

Documentazione tecnica: [Xot: default delle pagine interne](../../laravel/Modules/Xot/docs/back-office-internal-pages.md),
pagine `admin-panel-pages.md` di Activity, Cms, Gdpr, Geo, Job, Lang, Media e Notify,
[Lang: etichette automatiche](../../laravel/Modules/Lang/docs/filament-auto-labels.md).

## Port nei moduli condivisi

Un commit per repo su `dev` (`Refs laraxot/laravelpizza.com#620`): Xot `70feb7d`, UI `36ac25e`, Lang `d011c9b`,
Activity `8dc7e79`, Notify `e150c82`, Gdpr `e2e33da`, Media `9d35671`, Geo `9d93b34`, Cms `6cf8592`, Meetup `9a1aeab`.
Dove il modulo condiviso era già più avanti il port si è adattato o non ha portato niente:

| Argomento | Nel progetto | Nel modulo condiviso |
|---|---|---|
| Azioni di riga, posizione, menu "⋮", filtri in tendina, un solo "Nuovo", date | default cambiati in `HasXotTable` / `XotServiceProvider` | già presenti con un sistema suo (`normalizeTableRecordActions()`, `xra.filament.table_filters_layout`, badge del filtro grigio a riposo): non portati |
| Nome del record | `model.label` (allineato al modulo) | `model.label` già letto; aggiunti `model.plural`, `model.create`, scarto di «.model» |
| Ripiego sull'etichetta di Filament | `AutoLabelAction` | già presente: non portato |
| Cms, Header di Aspetto | tolto `InteractsWithForms` | già corretto: non portato |
| Job (tabelle, stati, job falliti) | colonne e "Riprova" | già più avanti (story Job 0030, `Describe*Action`): non portato |
| Gdpr, profili privacy | nome, cognome, email | tabella più ricca: non toccata. Consensi ed eventi senza IP in lista, come la scelta di minimizzazione del modulo (allineato anche il progetto) |

Seguito (#623 factory, #625 pagine Job e log, story [7-16](../stories/7-16-factory-e-pagine-job.md)): Notify `2676e40`,
Gdpr `6832bd3`, Cms `f87ab1e`, Media `b29d807` e `a93dea9`, Activity `fed1416`, Job `89999ba` e `9d22062`. Il modulo
condiviso era più avanti su elenchi di Job (`Describe*Action`, esecuzioni già in sola lettura), modello `Notification`
(schema standard di Laravel, invio tramite Laravel: la migrazione con le colonne di consegna resta solo nel progetto) e
icona del menu Cms (`IconPicker`, allineato anche il progetto): lì si è portato solo ciò che mancava (factory, Job Monitor,
Job Status, `RetryFailedJobsAction`, log, caricamenti temporanei).

