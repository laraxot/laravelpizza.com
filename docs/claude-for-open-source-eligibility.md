---
title: "Claude for Open Source: requisiti, stato e candidatura"
type: guide
created: 2026-11-24
updated: 2026-12-28
---

# Claude for Open Source: requisiti, stato e candidatura

Il bando a cui puntiamo è [Claude for Open Source](https://claude.com/contact-sales/claude-for-oss) di Anthropic: 6 mesi di Claude Ultra a chi mantiene o contribuisce a progetti open source. Questa pagina dice cosa chiede, dove siamo e cosa manca. Fonte delle regole: [regolamento ufficiale](https://www.anthropic.com/claude-for-oss-terms), letto il 28/12/2026. Lavoro fatto: story [8.1](stories/8-1-candidatura-claude-for-open-source.md).

**In breve.** Nessuna delle soglie numeriche è raggiunta. La strada percorribile oggi è la candidatura discrezionale per impatto sull'ecosistema (*Ecosystem Impact Track*). La soglia più vicina è quella dei contributor esterni: 5 su 20.

## Regole che contano

- La candidatura è **personale**: maggiorenne, account GitHub da almeno 2 anni, attività open source pubblica negli ultimi 90 giorni, residenza in un paese servito da Claude.ai. Una sola per persona; le doppie vengono ignorate.
- **Non c'è una scadenza**: le domande si esaminano man mano, ma Anthropic può chiudere il programma quando vuole. Le decisioni non hanno appello.
- Superare una soglia non garantisce l'ammissione. Si valutano natura, sostanza e qualità dei contributi, e **come** l'attività è stata generata.
- Attività banale, duplicata o automatica può essere scontata. Bot, metriche gonfiate e contributi di riempimento portano a esclusione o revoca.
- Dopo l'approvazione il codice va attivato entro 90 giorni. L'abbonamento è personale e non si condivide; il consumo oltre il piano si paga.

## Dove siamo (28/12/2026)

| Strada | Soglia | Oggi | Esito |
|---|---|---|---|
| Dipendenti | 500 repository o 100 pacchetti | 28 pacchetti dipendenti su Packagist, sommati e quasi tutti Laraxot | lontana |
| Download | 200 000 al mese | circa 18 al mese (6 208 in totale) | lontana |
| Committer di una fondazione | ruolo formale (Apache, CNCF, Rails…) | nessuno noto | non applicabile |
| Contributor attivo | 100 PR unite in 12 mesi in repository non propri | 0 pubbliche | lontana |
| **Community** | **20 contributor esterni unici con PR unita in 12 mesi** | **5** | **la più vicina** |
| Infrastruttura critica | criticità OpenSSF ≥ 0,4 | non misurata; pesa molto i dipendenti | improbabile |
| **Impatto sull'ecosistema** | spiegazione scritta, a discrezione di Anthropic | bozza qui sotto | **percorribile ora** |

Si rimisura con `bash .github/scripts/claude-oss-eligibility-check.sh laraxot/laravelpizza.com <login>`, che scarta da solo bot e membri dell'organizzazione.

### Punti deboli da conoscere prima di candidarsi

- Le 5 PR esterne sono quasi tutte piccole modifiche al README o alla guida: possono essere scontate.
- Negli ultimi 90 giorni circa tre commit su quattro hanno come autore Claude. Non è vietato, ma il regolamento guarda a come nasce l'attività: nella domanda va detto con chiarezza chi decide, verifica e risponde del codice.
- Mancano prove di uso reale: meetup organizzati con la piattaforma, altre installazioni, organizzatori che la usano. È l'argomento che pesa di più per l'impatto e può fornirlo solo chi si candida.

## Cosa è pronto nel repository

- [x] Licenza MIT, codice di condotta, politica di sicurezza, guida per contribuire, modelli per issue e PR
- [x] Installazione da zero funzionante con un comando e senza MySQL (prima si fermava alla migrazione)
- [x] README con introduzione in inglese e stato reale della CI
- [x] Workflow con permessi minimi, action fissate per hash, CodeQL e OpenSSF Scorecard ([dettagli](quality/supply-chain-security.md))
- [x] Nessuna vulnerabilità nota nelle dipendenze npm; una sola in Composer (`tecnickcom/tcpdf`, media)
- [ ] Protezione del ramo `dev` da force push e cancellazione (impostazione GitHub, compatibile con i push diretti)
- [ ] Segnalazione privata delle vulnerabilità attiva su GitHub
- [ ] Descrizione del repository aggiornata: dice ancora Laravel 12

## Come arrivare a 20 contributor esterni

Contano persone diverse, esterne all'organizzazione, con almeno una PR unita e utile.

1. Tenere sempre aperte 8-10 issue `good first issue` piccole e vere, ciascuna con file coinvolti e criterio di accettazione.
2. Una serata di contribuzione durante un meetup: installazione guidata, un'issue a testa, revisione sul posto.
3. Rispondere alle PR esterne entro pochi giorni.
4. Invitare chi ha già fatto un fork o una prima PR a prenderne una seconda più sostanziosa.

I maintainer lavorano direttamente su `dev`; chi è esterno passa sempre da fork e PR, ed è quella PR unita a contare. Da evitare perché portano alla revoca: account di comodo, scambi di PR, bot o agenti AI contati come persone, serie di correzioni di refusi, download generati da script.

## Bozza della candidatura (impatto sull'ecosistema)

Meno di 500 parole. Le parti tra parentesi quadre vanno completate con fatti veri o tolte.

> I maintain `laraxot/laravelpizza.com` (MIT), an open-source platform for running Laravel meetups: events with limited seats and registrations, speakers, venues and sponsors, a multilingual public site, organiser and admin panels, email reminders and calendar files, and an MCP server so AI agents can find events and register people who authorised them.
>
> It is built on Laravel 13, Filament 5, Livewire 4 and Folio + Volt, and split into 16 modules. Most of them (users, CMS, notifications, media, localisation, multi-tenancy, GDPR tools) are published as separate repositories in the Laraxot organisation, so other Laravel projects can use them without the meetup part. The repository is meant as a complete, tested application that small communities can run and learn from, rather than a demo.
>
> [Real use: which meetups run on it, since when, how many events and attendees. Other projects that use the Laraxot modules, with links.]
>
> Quality is public and checked on every push: PHPStan level 10 with no errors, 669 project tests, CodeQL and OpenSSF Scorecard. A newcomer can install it with one command on SQLite, and the contribution guide, user manual and issue labels are written for first-time contributors. Five external contributors had a pull request merged in the last year; I am working to grow that number through contribution nights at meetups.
>
> My role: I [created and maintain] the project and the Laraxot modules, decide the architecture, review and merge contributions, and answer issues. I use Claude Code heavily and openly: many recent commits carry its name. I set the goals, review the results and I am responsible for what is merged.
>
> With Claude Ultra I would review community pull requests faster, bring fixes made here back to the shared modules, extend test coverage of those modules, and turn organisers' feedback into small issues that newcomers can take.
>
> Links: repository, contribution guide, good first issues, CI, user manual [, meetup page].

Prima dell'invio: aggiornare i numeri con lo script, controllare ogni affermazione e far leggere il testo a chi si candida. La domanda la invia solo la persona, dal proprio account.
