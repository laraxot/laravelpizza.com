---
title: "Rating · Strumenti"
type: reference
qmd: "Rating Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Rating · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [QMD Setup: Module Rating](#qmd-setup-b64aa36846) · `QMD-SETUP.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-48e1c9807b) · `agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-90e3946804) · `agent-confidence-protocol.md`
- [agent edit discipline](#agent-edit-discipline-b255247561) · `agent-edit-discipline.md`
- [Rating Module Configuration](#configuration-ab78ec9b49) · `configuration.md`
- [Handoff multi-org sync (STORY-003)](#git-multi-org-sync-handoff-caa8b356a5) · `git-multi-org-sync-handoff.md`
- [Rating Module LLM Wiki Agent Instructions](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [Agent instructions](#agents-06e19313a1) · `llm-wiki/agents.md`
- [No AI/tool scaffold directories in module tree](#no-ai-tool-scaffold-dirs-00691c6c10) · `no-ai-tool-scaffold-dirs.md`
- [Git LFS vietato: linea guida e prototipo .gitattributes](#no-git-lfs-d89610fbd1) · `no-git-lfs.md`
- [01](#01-02b0eb4941) · `prompts/01.md`
- [02](#02-d7a6c3b25b) · `prompts/02.md`
- [QMD Setup: Module Rating](#qmd-setup-aae4857211) · `qmd-setup.md`
- [Rating {{TYPE^}} LLM Wiki Agent Instructions](#agents-254792b8f5) · `wiki/AGENTS.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-59dabd9b50) · `wiki/agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-022cefdbef) · `wiki/agent-confidence-protocol.md`
- [agent edit discipline](#agent-edit-discipline-2c50971781) · `wiki/agent-edit-discipline.md`
- [Agent instructions (pointer)](#agents-34947056f5) · `wiki/agents.md`
- [Rating Module LLM Wiki Agent Instructions](#agents-e5bcc431f5) · `wiki/llm-wiki/agents.md`
- [01](#01-38cda55940) · `wiki/prompts/01.md`
- [02](#02-6698656257) · `wiki/prompts/02.md`
- [Topic agent-confidence](#agent-confidence-8825a408fe) · `wiki/topics/agent-confidence.md`

<a id="qmd-setup-b64aa36846"></a>

## QMD Setup: Module Rating

Fonte `QMD-SETUP.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "QMD SETUP"
issues: []
discussions: []
title: "QMD Setup: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# QMD Setup per Module **Rating**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c rating
# Cerca solo in ./laravel/Modules/Rating/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
\`\`\`

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK: non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
\`\`\`bash
qmd index rebuild --force
\`\`\`

2. **Usa -c per limitare scope**:
\`\`\`bash
qmd search "form" -c rating  # Solo questo modulo
\`\`\`

3. **Evita query troppo generiche**: più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c rating` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](raccolta-architettura.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agent-confidence-discipline-48e1c9807b"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "agent confidence discipline"
issues: []
discussions: []
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-90e3946804"></a>

## Massima confidenza agente

Fonte `agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "agent confidence protocol"
issues: []
discussions: []
title: "Massima confidenza agente"
type: reference
status: approved
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../docs/wiki/rules/agent-confidence-protocol.md"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-b255247561"></a>

## agent edit discipline

Fonte `agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "agent edit discipline"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "agent edit discipline"
issues: []
discussions: []
module: theme
topic: agent-edit-discipline
canonical: ../../../Themes/docs/shared-components/agent-edit-discipline-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/agent-edit-discipline-Modules.md


<a id="configuration-ab78ec9b49"></a>

## Rating Module Configuration

Fonte `configuration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module Configuration"
type: guide
tags: [configuration, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "configuration"
related:
  - "./conflict-resolution.md"
status: draft
~~~

</details>

# Rating Module Configuration

## `composer.json` Dependencies

The `composer.json` file for the Rating module (`laravel/Modules/Rating/composer.json`) defines its core dependencies and development tools.

### `require` Section

This section lists the essential packages required for the module to function correctly. Adherence to semantic versioning is crucial, typically using caret (`^`) or tilde (`~`) operators to allow for patch and minor updates while preventing breaking changes.

```json
"require": {
    "spatie/laravel-schemaless-attributes": "^3.0",
    "laravel/framework": "^12.0",
    "filament/filament": "^5.0"
}
```

*   `spatie/laravel-schemaless-attributes`: Essential for handling flexible, schemaless data structures within the module's Eloquent models.
*   `laravel/framework`: Specifies compatibility with Laravel 13.x.
*   `filament/filament`: Indicates integration with Filament Admin Panel version 5.x.

### `require-dev` Section

This section includes packages necessary for development, testing, and code quality analysis. These dependencies are not required for the module's runtime operation.

```json
"require-dev": {
    "pestphp/pest": "^2.0",
    "pestphp/pest-plugin-laravel": "^2.0"
}
```

*   `pestphp/pest`: The testing framework used for unit and feature tests.
*   `pestphp/pest-plugin-laravel`: Provides Laravel-specific testing utilities for Pest.

### `repositories` Section

This section is vital for local development within a monorepo structure. It instructs Composer to look for specific packages (other local modules) at a given file path instead of fetching them from Packagist. This facilitates seamless development and testing of interconnected modules.

```json
"repositories": [
    {
        "type": "path",
        "url": "../Xot"
    },
    {
        "type": "path",
        "url": "../Tenant"
    },
    {
        "type": "path",
        "url": "../UI"
    }
]
```

*   `../Xot`: References the core `Xot` module, which provides foundational classes and utilities for Laraxot.
*   `../Tenant`: References the `Tenant` module, likely for multi-tenancy features.
*   `../UI`: References the `UI` module, containing shared UI components.

### Scripts and Configuration

The `scripts` section defines Composer scripts for common development tasks, including:
*   `post-autoload-dump1`: Publishes cookie consent vendor assets.
*   `analyse`: Runs PHPStan for static analysis.
*   `test`: Executes Pest tests without coverage.
*   `test-coverage`: Executes Pest tests with HTML coverage reporting.
*   `format`: Formats code using PHP-CS-Fixer.

The `config` section ensures consistent package sorting and allows necessary Composer plugins. `minimum-stability` is set to `dev` and `prefer-stable` to `true` to allow for development dependencies while preferring stable releases.


<a id="git-multi-org-sync-handoff-caa8b356a5"></a>

## Handoff multi-org sync (STORY-003)

Fonte `git-multi-org-sync-handoff.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "git multi org sync handoff"
title: "Handoff multi-org sync (STORY-003)"
type: handoff
tags: [git, multi-org, bmad, story-003]
created: 2026-07-21
updated: 2026-07-21
module: "Rating"
issues:
  - "https://github.com/provtv/module_rating_fila5/issues/14"
discussions:
  - "https://github.com/provtv/<nome repository>/discussions/204"
status: draft
~~~

</details>

# Handoff: multi-org sync (STORY-003)

## Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

## Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

## Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_rating_fila5/issues/14 |
| Discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Hub base issue | https://github.com/provtv/<nome repository>/issues/203 |
| Hub base discussion | https://github.com/provtv/<nome repository>/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

## Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore`: forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

## Note owner

Seguire sync multi-org e mantenere docs allineate alla story.

### Sync 2026-07-23 (batch 5-item)

- `laraxot` e `provtv` entrambi raggiungibili, stesso tip `5fc001e`, entrambi **0 0** contro HEAD.
- Working tree pulito, nessun commit da fare.
- Nessuna modifica necessaria in questo giro.


<a id="agents-5697e42d78"></a>

## Rating Module LLM Wiki Agent Instructions

Fonte `llm-wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Rating Module LLM Wiki Agent Instructions"
type: guide
tags: [agents, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "AGENTS"
status: draft
~~~

</details>

# Rating Module LLM Wiki Agent Instructions

> **Module/Theme:** Rating
> **Scope:** Rating-specific knowledge only
> **Created:** 2026-04-28
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Rating Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: 2026-04-28
updated: 2026-04-28
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links

---

<!-- Merged from agents.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
---

# Rating Module LLM Wiki Agent Instructions

> **Module/Theme:** Rating
> **Scope:** Rating-specific knowledge only
> **Created:** 2026-04-28
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Rating Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: 2026-04-28
updated: 2026-04-28
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links


<a id="agents-06e19313a1"></a>

## Agent instructions

Fonte `llm-wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./index.md
  - ./log.md
status: draft
~~~

</details>

# Rating Module LLM Wiki Agent Instructions

> **Module/Theme:** Rating
> **Scope:** Rating-specific knowledge only
> **Created:** 2026-04-28
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Rating Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: 2026-04-28
updated: 2026-04-28
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links


<a id="no-ai-tool-scaffold-dirs-00691c6c10"></a>

## No AI/tool scaffold directories in module tree

Fonte `no-ai-tool-scaffold-dirs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "no ai tool scaffold dirs"
issues: []
discussions: []
title: No AI/tool scaffold directories in module tree
status: draft
~~~

</details>

# Perché queste cartelle non devono esistere qui

Regola canonica: [module-theme-root-cleanup.md: Rule 5](../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà un sotto-albero del monorepo con le proprie convenzioni: `docs/` unica per la conoscenza riusabile, `bashscripts/` unica alla root del monorepo, `build/` unico per gli artefatti generati. Un secondo posto per la stessa categoria di contenuto è entropia, non struttura: se il tool lo rigenera, il `.gitignore` aggiornato lo tiene fuori dal tracking invece di doverlo ripulire ogni sessione.


<a id="no-git-lfs-d89610fbd1"></a>

## Git LFS vietato: linea guida e prototipo .gitattributes

Fonte `no-git-lfs.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Git LFS vietato: linea guida e prototipo .gitattributes"
type: guideline
module: Rating
updated: 2026-09-01
qmd: "git lfs vietato gitattributes prototipo binari blob normali rating puntatori immagini"
status: draft
~~~

</details>

# Git LFS non si usa in questo progetto

Vale per il repo root, per `bashscripts/` e per ogni modulo e tema. Questo modulo non fa
eccezione.

## La regola

I binari: immagini, font, PDF, archivi: si versionano come **blob git normali**.

Vietato:

- aggiungere `filter=lfs diff=lfs merge=lfs` in un qualunque `.gitattributes`;
- eseguire `git lfs install` o `git lfs track` dentro questo repo;
- committare come contenuto di un file il testo `version https://git-lfs.github.com/spec/v1`.

## Perche'

Non e' una preferenza di stile, e' il risultato di incidenti ripetuti.

- **Gli asset sono piccoli.** Circa 10 MB in tutto il progetto: LFS non porta nessun
  beneficio e aggiunge un punto di rottura.
- **I puntatori orfani.** LFS ha prodotto piu' volte file il cui contenuto committato era
  il testo del puntatore invece del binario. Il push viene respinto con
  `GH008: unknown Git LFS objects`, e a runtime immagini e SVG sono rotti.
- **Il workflow multi-org lo rende irrecuperabile.** Questo progetto pubblica su due
  organizzazioni (`laraxot` e `provtv`). Gli oggetti LFS non erano presenti su entrambe:
  un puntatore che punta a un oggetto che nessun remote ha e' un file perduto.

## Il prototipo

Fonte unica: `bashscripts/templates/gitattributes.module`. Il `.gitattributes` di questo
modulo ne e' una copia identica e **non va modificato a mano**: si modifica il prototipo e
si rilancia il sync, altrimenti alla propagazione successiva la modifica sparisce.

```bash
bash bashscripts/templates/sync-gitattributes-modules.sh
```

```gitattributes
# Prototipo .gitattributes per laravel/Modules/* e laravel/Themes/*
# Canon: bashscripts/ai/wiki/rules/no-git-lfs.md
# Sync:  bash bashscripts/templates/sync-gitattributes-modules.sh
#
# Git LFS VIETATO. I binari sono blob git normali.
# Mai: filter=lfs / diff=lfs / merge=lfs

* text=auto

*.css linguist-vendored
*.scss linguist-vendored
*.js linguist-vendored
CHANGELOG.md export-ignore

# Binari come blob git normali: NIENTE git-lfs.
# `binary` disattiva diff e normalizzazione di fine riga.
# `!filter` annulla un eventuale filter.lfs ereditato dalla configurazione di sistema:
# e' questa la protezione vera, perche' filter.lfs.* puo' restare installato sulla
# macchina per altri progetti e senza `!filter` verrebbe applicato anche qui.
*.png binary !filter
*.jpg binary !filter
*.jpeg binary !filter
*.gif binary !filter
*.webp binary !filter
*.ico binary !filter
*.svg binary !filter
*.pdf binary !filter
*.zip binary !filter
*.woff binary !filter
*.woff2 binary !filter
*.ttf binary !filter
*.eot binary !filter
*.otf binary !filter
*.mp4 binary !filter
*.psd binary !filter
*.phar binary !filter
*.db binary !filter
*.sqlite binary !filter
```

### Perche' `binary !filter` e non solo `binary`

`binary` disattiva diff e normalizzazione di fine riga, ma **non** impedisce a un filtro
LFS di intervenire. `!filter` annulla per path qualunque `filter.lfs` ereditato.

Serve davvero: su questa macchina `filter.lfs.*` e' installato a livello **system**
(`git config --system`) e serve ad altri progetti: `<repo progetto>` ha 38 file
(`git config --system`) e serve ad altri progetti: `base_predict_fila5` ha 38 file
legittimamente in LFS. Non si disinstalla il pacchetto. Cio' che tiene questo monorepo
fuori da LFS non e' l'assenza del filtro, e' il `!filter` del prototipo.

### Una sola `.gitattributes` per modulo

Solo la root del modulo puo' averne una. Una `.gitattributes` in una sottocartella
sovrascrive la policy per i path che copre, ed e' il modo in cui LFS e' rientrato dalla
finestra le altre volte. Lo script di sync le cancella.

## Verifica

```bash
bash bashscripts/tools/check-no-git-lfs.sh
```

Esce 0 se pulito, 1 con l'elenco. Controlla sei cose: righe `filter=lfs` attive nei
`.gitattributes` (le righe di commento del prototipo citano la stringa e sono escluse),
marker di conflitto negli stessi file, puntatori nei file committati, file tracciati da
LFS, hook LFS in `.git/hooks/`, e testo di puntatore annegato dentro artefatti di build.

Due trappole che quel controllo evita e che a mano si sbagliano:

1. **`grep filter=lfs` da 12 risultati anche quando tutto e' pulito**, perche' il
   prototipo cita la stringa nella propria intestazione. Va cercata la riga *attiva*:
   `grep "^[^#]*filter=lfs"`.
2. **Invocare `git lfs` ricrea cio' che si sta verificando.** Un `git lfs ls-files` di
   controllo riscrive `lfs.repositoryformatversion` nel config locale. Se la sezione
   `[lfs]` ricompare dopo un check, l'ha creata il check.

## Se LFS e' rientrato

Ripulire i `.gitattributes` non basta: `git lfs install` lascia hook e configurazione
dentro `.git/`, che nessuna ricerca sui file versionati trova. Il monorepo ha un repo per
la root, uno per `laravel/`, uno per `bashscripts/` e uno per ogni modulo e tema: la
bonifica va ripetuta su ognuno.

```bash
for d in . laravel bashscripts laravel/Modules/*/ laravel/Themes/*/; do
  [ -e "$d/.git" ] || continue
  (cd "$d" && git lfs uninstall --local)
  (cd "$d" && git config --local --remove-section lfs 2>/dev/null)
done
```

`--local` e' la parola chiave: agisce sul singolo repository e non tocca l'installazione
di sistema.

## Se un file e' diventato un puntatore

In un conflitto fra un lato puntatore e un lato con contenuto reale, si tiene **sempre il
contenuto reale**. Se entrambi i lati sono puntatori, si recupera dalla cache locale:

```bash
oid=$(sed -n 's|^oid sha256:||p' path/al/file.svg | head -1)
cp ".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid" path/al/file.svg
```

Il caso peggiore non e' il puntatore ma il **blob ibrido**: le tre righe del puntatore e,
subito sotto, il payload reale, nato da un merge risolto concatenando invece di scegliere.
`git lfs ls-files` non lo elenca perche' non e' un puntatore valido, il file si apre e
sembra pieno, ma nessun parser lo accetta. Si riconosce dalla dimensione: pesa esattamente
il payload piu' l'intestazione.

## Non tutto cio' che sembra rotto viene da LFS

Verificato su questo progetto il 1 settembre 2026: **1355 fra immagini e PDF esaminati per
magic number, zero puntatori**. Le 43 immagini con header non valido avevano due cause
diverse, nessuna delle due LFS:

- **39** erano placeholder da 3 byte con dentro la stringa `png`, artefatti di un test
  finiti committati;
- **4** erano stub markdown a cui era rimasta l'estensione `.png` / `.jpg`, prodotti da una
  de-duplicazione che aveva sostituito il binario con un rimando a un percorso canonico
  mai esistito. Recuperate dalla storia del modulo.

Prima di dare la colpa a LFS conviene guardare i primi byte del file: un puntatore comincia
con `version https://git-lfs.github.com/spec/v1`, e qualunque altra cosa e' un altro
problema.

## Canone

`bashscripts/ai/wiki/rules/no-git-lfs.md`: regola completa, storico degli incidenti e
procedura per gli oggetti mancanti in push.


<a id="01-02b0eb4941"></a>

## 01

Fonte `prompts/01.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "01"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "01"
issues: []
discussions: []
status: draft
~~~

</details>

in laravel/Modules/Rating/app/Models/BaseRating.php ci deve essere use \Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
e non andiamo a replicare metodi come parent o children analizza a fondo il tuo errore e fa tutto il possibile a fin che non capiti mai piu' , come sempre devi fare tutto con bmad + second brain

studia a fondo laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php come vedi abbiamo il select , dobbiamo aggiungere "altro" e se selezionato la texarea "note" del rating morph deve essere obbligatoria , non devi fare codice , devi solo documentare e fare tutti i documenti bmad

percio' quando rating ha figli mostra 2 campi il select e una textarea , il valore del select viene salvato nel ratingmorph campo value e il valore della textarea nel ratingmorph campo note , la textare diventa obbligatoria quando nel select viene selezionato "altro" che potrebbe avere come chiave "" o null , "altro" non e' un figlio, glielo aggiungiamo proprio per fare questo comportamento, non devi fare codice, devi solo documentare e fare i vari documenti per bmad , e come sempre fa tutto in parallelo utilizzando swarm + subagents + bmad + second brain


documenta a fondo il codice che vorresti fare e ti ricordo che nelle bmad stories ci deveno essere i links verso le github issue e le github discussion attinenti all'argomento, se non esistono le crei utilizzando gh + mcp e installandoti e configurandoti quello che ti serve, la repo la trovi andando nella path del file .md che vorresti scrivere o aggiornare e facendo git remote -v , devi anche interagire con tutte le altre github issue e le altre github discussion della repo dove andrai a alavorare , quello che facevi con docs/chat ora lo fai con le bmad stories, e lo stesso task viene dato sempre a piu' agenti ai percio' devi collaborare e coordinarti con gli altri agenti ai, se un altro agente ai ha bloccato il file dove volevi lavorare , lavora su altro.. c'e' tanto da fare


<a id="02-d7a6c3b25b"></a>

## 02

Fonte `prompts/02.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "02"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "02"
issues: []
discussions: []
status: draft
~~~

</details>

in 'export_xls' => ExportXlsAction::make('export_xls'), se un rating ha children non devi mostrare il valore , ma mostrare il campo txt del rating con quell'id per capire meglio potresti studiare laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php  ma dato che dobbiamo sempre pensare a componenti riutilizzabili penso che dovrei lavorare dentro il metodo getXlsFields di IndennitaResponsabilitaResource , anche perche' se il rating ha figli bisogna aggiungere anche il campo note sempre di quel pivot , come sempre analizza a fondo, ragiona a fondo, capisci lo scopo e prima crea tutti i documenti di bmad, poi li ristudi, poi implementi poi controlli


<a id="qmd-setup-aae4857211"></a>

## QMD Setup: Module Rating

Fonte `qmd-setup.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "qmd setup"
issues: []
discussions: []
title: "QMD Setup: Module Rating"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# QMD Setup per Module **Rating**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c rating
# Cerca solo in ./laravel/Modules/Rating/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
\`\`\`

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK: non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
\`\`\`bash
qmd index rebuild --force
\`\`\`

2. **Usa -c per limitare scope**:
\`\`\`bash
qmd search "form" -c rating  # Solo questo modulo
\`\`\`

3. **Evita query troppo generiche**: più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c rating` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](raccolta-architettura.md#on-demand-pattern-1df90351a0)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agents-254792b8f5"></a>

## Rating {{TYPE^}} LLM Wiki Agent Instructions

Fonte `wiki/AGENTS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating {{TYPE^}} LLM Wiki Agent Instructions"
type: guide
tags: [agents, rating]
created: 2026-07-14
updated: 2026-09-23
qmd: "AGENTS"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
  - ./rules/index.md
status: draft
~~~

</details>

# Rating {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Rating
> **Scope:** Rating-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Rating Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

## When to Use Module Wiki vs Project Wiki

### Create Module Page If:
- Concept is unique to Rating
- Pattern is Rating-specific
- Decision only affects Rating

### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

## Workflows

### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

## Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

## Quality Checklist

### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

## Related Documentation

- [Project Wiki Integration](../README.md)
- [Project Wiki Agent Instructions](raccolta-strumenti.md#agents-254792b8f5)
- [Module Rules Index](raccolta-conoscenza.md#index-fb08723a83)
- [Module Documentation](../../README.md)


<a id="agent-confidence-discipline-59dabd9b50"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `wiki/agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: alias
status: superseded
canonical: "bmad/agent-confidence-discipline.md"
qmd: "agent-confidence-discipline alias superseded"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Documento identico al canonico: [agent-confidence-discipline.md](raccolta-storie-e-requisiti.md#agent-confidence-discipline-376e6c84d5).

Canonico: `laravel/Modules/Rating/docs/bmad/agent-confidence-discipline.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="agent-confidence-protocol-022cefdbef"></a>

## Massima confidenza agente

Fonte `wiki/agent-confidence-protocol.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Massima confidenza agente"
type: reference
status: approved
tags: [agents, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../../../../docs/wiki/rules/agent-confidence-protocol.md"
qmd: "massima confidenza agente rating"
~~~

</details>

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-2c50971781"></a>

## agent edit discipline

Fonte `wiki/agent-edit-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: agent-edit-discipline
canonical: ../../../Themes/docs/shared-components/agent-edit-discipline-Modules.md
title: "agent edit discipline"
type: note
updated: 2026-10-07
tags: [docs, rating, wiki]
qmd: "agent edit discipline rating"
status: superseded
superseded_by: ../agent-edit-discipline.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/agent-edit-discipline-Modules.md


<a id="agents-34947056f5"></a>

## Agent instructions (pointer)

Fonte `wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Agent instructions (pointer)"
type: reference
tags: [agents, pointer]
created: 2026-07-01
updated: 2026-09-23
qmd: "rating wiki agents pointer AGENTS canonical"
related:
  - ./AGENTS.md
status: stub
~~~

</details>

# Pointer: canonical agent instructions

Il documento canonico è **[AGENTS.md](raccolta-strumenti.md#agents-254792b8f5)** (bootstrap LLM wiki del modulo Rating).

Non duplicare qui il corpo: aggiornare solo `AGENTS.md`.


<a id="agents-e5bcc431f5"></a>

## Rating Module LLM Wiki Agent Instructions

Fonte `wiki/llm-wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rating Module LLM Wiki Agent Instructions"
type: guide
tags: [agents, rating]
created: 2026-07-14
updated: 2026-07-14
qmd: "AGENTS"
status: superseded
superseded_by: ../../llm-wiki/AGENTS.md
~~~

</details>

# Rating Module LLM Wiki Agent Instructions

> **Module/Theme:** Rating
> **Scope:** Rating-specific knowledge only
> **Created:** 2026-04-28
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Rating Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: 2026-04-28
updated: 2026-04-28
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links

---

<!-- Merged from agents.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
---

# Rating Module LLM Wiki Agent Instructions

> **Module/Theme:** Rating
> **Scope:** Rating-specific knowledge only
> **Created:** 2026-04-28
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Rating Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

## Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: 2026-04-28
updated: 2026-04-28
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

## Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

## Strict Rules

### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links


<a id="01-38cda55940"></a>

## 01

Fonte `wiki/prompts/01.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "01"
type: note
updated: 2026-10-07
tags: [docs, rating, wiki]
qmd: "01 rating"
status: superseded
superseded_by: ../../prompts/01.md
~~~

</details>

in laravel/Modules/Rating/app/Models/BaseRating.php ci deve essere use \Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
e non andiamo a replicare metodi come parent o children analizza a fondo il tuo errore e fa tutto il possibile a fin che non capiti mai piu' , come sempre devi fare tutto con bmad + second brain

studia a fondo laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php come vedi abbiamo il select , dobbiamo aggiungere "altro" e se selezionato la texarea "note" del rating morph deve essere obbligatoria , non devi fare codice , devi solo documentare e fare tutti i documenti bmad

percio' quando rating ha figli mostra 2 campi il select e una textarea , il valore del select viene salvato nel ratingmorph campo value e il valore della textarea nel ratingmorph campo note , la textare diventa obbligatoria quando nel select viene selezionato "altro" che potrebbe avere come chiave "" o null , "altro" non e' un figlio, glielo aggiungiamo proprio per fare questo comportamento, non devi fare codice, devi solo documentare e fare i vari documenti per bmad , e come sempre fa tutto in parallelo utilizzando swarm + subagents + bmad + second brain


documenta a fondo il codice che vorresti fare e ti ricordo che nelle bmad stories ci deveno essere i links verso le github issue e le github discussion attinenti all'argomento, se non esistono le crei utilizzando gh + mcp e installandoti e configurandoti quello che ti serve, la repo la trovi andando nella path del file .md che vorresti scrivere o aggiornare e facendo git remote -v , devi anche interagire con tutte le altre github issue e le altre github discussion della repo dove andrai a alavorare , quello che facevi con docs/chat ora lo fai con le bmad stories, e lo stesso task viene dato sempre a piu' agenti ai percio' devi collaborare e coordinarti con gli altri agenti ai, se un altro agente ai ha bloccato il file dove volevi lavorare , lavora su altro.. c'e' tanto da fare


<a id="02-6698656257"></a>

## 02

Fonte `wiki/prompts/02.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "02"
type: note
updated: 2026-10-07
tags: [docs, rating, wiki]
qmd: "02 rating"
status: superseded
superseded_by: ../../prompts/02.md
~~~

</details>

in 'export_xls' => ExportXlsAction::make('export_xls'), se un rating ha children non devi mostrare il valore , ma mostrare il campo txt del rating con quell'id per capire meglio potresti studiare laravel/Modules/Rating/app/Models/Traits/HasRatingsTrait.php  ma dato che dobbiamo sempre pensare a componenti riutilizzabili penso che dovrei lavorare dentro il metodo getXlsFields di IndennitaResponsabilitaResource , anche perche' se il rating ha figli bisogna aggiungere anche il campo note sempre di quel pivot , come sempre analizza a fondo, ragiona a fondo, capisci lo scopo e prima crea tutti i documenti di bmad, poi li ristudi, poi implementi poi controlli


<a id="agent-confidence-8825a408fe"></a>

## Topic agent-confidence

Fonte `wiki/topics/agent-confidence.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic agent-confidence"
type: digest
status: active
qmd: "digest ceiling 100 agent-confidence"
~~~

</details>

# Topic agent-confidence

Sintesi automatica di 3 documenti (chiave `agent-confidence`).

## Disciplina agenti per massimizzare la confidenza

_Fonte: `agent-confidence-discipline.md`_

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.

## Massima confidenza agente

_Fonte: `agent-confidence-protocol.md`_

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.

## Massima confidenza agente

_Fonte: `wiki/agent-confidence-protocol.md`_

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.
