---
title: "Le linee guida Karpathy non si installano: si adattano, con un digest sempre acceso e un canone on-demand"
status: review
date: 2026-12-10
module: AI
decision-makers: [utente]
qmd: "karpathy guidelines condotta agente adottare adattare andrej-karpathy-skills CLAUDE.md AGENTS.md CURSOR.md skill plugin regola always-on on-demand canone stub trigger map pint dirty"
scope:
  - AGENTS.md (blocco «Condotta dell'agente»)
  - bashscripts/ai/wiki/rules/karpathy-guidelines.md
  - bashscripts/ai/.agents/rules/karpathy-guidelines.md
  - bashscripts/ai/wiki/rules/00-TRIGGER_MAP.md (una riga)
must_not_change:
  - bashscripts/ai/wiki/rules/agent-conduct.md (condiviso con altri progetti, 2.300 righe)
  - CURSOR.md (file upstream non versionato, di proprieta' dell'utente)
  - .claude-plugin/ (e' il marketplace BMAD, non Karpathy)
related:
  - ../../../Cms/docs/bmad/stories/0001-host-diverso-da-app-url-400-in-sviluppo.story.md
---

# Adottare le linee guida Karpathy adattandole: digest in `AGENTS.md`, dettaglio nel canone on-demand

## Context and Problem Statement

L'utente ha chiesto di studiare `multica-ai/andrej-karpathy-skills`, «adottarlo e adattarlo al meglio» al progetto, con BMAD e second brain.

Il repository upstream e' un testo solo, quattro principi contro i difetti tipici di un LLM che scrive codice (ipotesi prese in silenzio, codice gonfio,
modifiche collaterali), distribuito in quattro forme equivalenti: `CLAUDE.md`, una skill, una regola Cursor `alwaysApply: true`, un plugin.
Una copia upstream era gia' stata incollata nella radice: 65 righe in inglese dentro `AGENTS.md`, sempre caricate, piu' un `CURSOR.md` non versionato
che rimanda a `.cursor/rules/karpathy-guidelines.mdc` e a `skills/karpathy-guidelines/SKILL.md`, file che qui non esistono.

Tre principi upstream, presi alla lettera, contraddicono ordini permanenti del progetto. La domanda: **come si adotta il contenuto senza importarne le contraddizioni e senza gonfiare il contesto sempre acceso?**

## Decision Drivers

- `AGENTS.md` e `CLAUDE.md` della radice sono stub on-demand per policy; le regole sempre accese sono solo tre.
- `.claude` e `.cursor` sono symlink a `bashscripts/ai/.agents`, condiviso con altri progetti Laraxot: li' va procedura, non misure del singolo progetto.
- Ordine permanente dell'utente: niente conferme, non fermarsi; ci si ferma solo per l'irreversibile (`[ATTESA-UMANO]`).
- Piu' agenti lavorano sullo stesso working copy: «modifiche chirurgiche» deve coprire anche i file degli altri.
- Il progetto ha gia' un proprietario per la semplicita' (ponytail) e per l'esito verificabile (Confirmation delle story, gate): non si duplicano.
- Una decisione e' reale solo se sta in una story e nel second brain, non in una conversazione.

## Considered Options

1. **Lasciare il blocco incollato** (65 righe inglesi, sempre acceso).
2. **Installare upstream** come plugin / skill / regola Cursor `alwaysApply: true`.
3. **Solo un blocco breve in `AGENTS.md`**, senza dettaglio altrove.
4. **Riscrivere `agent-conduct.md`** (canone esistente, 2.300 righe, condiviso).
5. **Digest di 4 righe in `AGENTS.md` + canone on-demand** che per ogni principio dice cosa cambia qui, chi lo fa gia' rispettare e dove cede il passo; stub e riga nella trigger map.

## Decision Outcome

Chosen option: "5. Digest di 4 righe in `AGENTS.md` + canone on-demand", because mantiene sempre acceso solo cio' che costa quattro righe, porta il ragionamento (e le correzioni) dove si legge solo quando serve, e non tocca i file condivisi o altrui.

Le tre correzioni, il cuore dell'«adattare»:

| Upstream | Ordine del progetto | Adattamento |
| --- | --- | --- |
| «Se non e' chiaro, fermati e chiedi» | niente conferme, non fermarsi | ipotesi dichiarata, default reversibile, stop solo per dati, produzione, segreti, cancellazioni, git verso l'esterno |
| «Non toccare il codice vicino» | pulizie (DRY, ridondanza, docs) richieste a blocchi | le pulizie esistono ma come blocco dichiarato con la sua story; il resto si segnala |
| «Niente astrazioni per un solo uso» | logica solo in Actions, XotBase, Folio/Volt, Data | le astrazioni imposte dall'architettura non sono speculative |

In piu', un conflitto che upstream non poteva prevedere: la regola Boost di `laravel/CLAUDE.md` chiede `pint --dirty`, che su un working copy condiviso riformatta i file degli altri agenti; vale `pint <file propri>`.

Il lavoro e' stato diviso fra due sessioni: una ha ridotto `AGENTS.md`, l'altra ha scritto canone, stub e riga della trigger map. Una prima versione della decisione era finita anche nella story Xot sull'harness (che non parla di Karpathy); e' stata ridotta a un puntatore al canone: **fonte unica = il canone**.

### Consequences

- Good, because il contesto sempre acceso scende da 96 a 41 righe in `AGENTS.md`, in italiano, con le tre correzioni dentro.
- Good, because il dettaglio e' versionato, cercabile (QMD, trigger map) e letto solo quando si scrive o rivede codice.
- Good, because «modifiche chirurgiche» e `scope:`/`must_not_change:` delle story diventano lo stesso confine, verificabile.
- Bad, because il canone sta in `bashscripts` (condiviso): un progetto fratello se lo ritrova. Mitigato: solo procedura, nessuna misura di questo progetto.
- Bad, because `AI` arriva a 100 `.md` (tetto `DocsCeilingTest`): nessun margine per altre story fino a una potatura.
- Bad, because la regola Harness di `AGENTS.md` cita `Modules/Xot/docs/concepts/agent-harness-guide.md`, cancellato nel commit `fd2cb95736`: link morto (anche in Xot `docs/README.md` e `docs/rules/action-behavioral-contract.md`). Ripristinarlo aggiungerebbe un `.md` a Xot, gia' a 100: decisione dell'utente.
- Neutral, because `CURSOR.md` resta com'e': i suoi riferimenti (`.mdc`, `skills/...`) sono morti, ma e' un file dell'utente; lo stub `.cursor/rules/karpathy-guidelines.md` (via symlink) copre lo stesso scopo.

### Confirmation

Verificato il 2026-12-10:

- `wc -l AGENTS.md` = 41; il blocco «Condotta dell'agente» ha 4 punti in italiano con le tre correzioni.
- `bashscripts/ai/wiki/rules/karpathy-guidelines.md` esiste (101 righe); i sei link relativi (`agent-conduct`, `multi-agent-coordination`, `bmad-workflow`, `quality-gates`, `git-discipline#git-forward-only-study-old-version`, `agents-context-tooling#ponytail-trade-fila5-operating-model`) risolvono.
- Lo stub e' visibile da `.claude/rules/` e `.cursor/rules/` (stesso contenuto: il puntatore al canone).
- La trigger map ha una riga «Condotta» che rimanda al canone (`grep -c "karpathy-guidelines.md"` = 1).
- Nessun test Pest legge `AGENTS.md` o il canone: la verifica e' documentale; il gate `BmadStoriesAreMadrFormatTest` e `DocsCeilingTest` coprono questa story.

Come si capira' che funziona: diff piu' piccoli, ipotesi dichiarate prima dell'implementazione, domande solo sull'irreversibile; se un agente chiede conferma su un default reversibile, o riformatta file altrui con `--dirty`, il digest non viene letto: va reso piu' visibile, non piu' lungo.
