---
title: "Seo · Conoscenza"
type: reference
qmd: "Seo Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Seo · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [test 2025 03 24](#root-import-test-note-69e0d7075b) · `raw/root-import/root-import-test-note.md`
- [test 2025 03 24 bb](#test-bb-storico-f3035748b4) · `raw/root-import/test-bb-storico.md`
- [Entity Name](#entity-922e32c903) · `wiki/_templates/entity.md`
- [Fix ricerca 404 — Folio page placement](#search-route-fix-2b1f429710) · `wiki/concepts/search-route-fix.md`
- [git merge conflict inventory 2026 04 28](#git-merge-conflict-inventory-537ef5e8b0) · `wiki/troubleshooting/git-merge-conflict-inventory.md`

<a id="root-import-test-note-69e0d7075b"></a>

## test 2025 03 24

Fonte `raw/root-import/root-import-test-note.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test 2025 03 24"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test 2025 03 24"
issues: []
discussions: []
~~~

</details>

# Test 2025 03 24

_File vuoto, nessun contenuto._


<a id="test-bb-storico-f3035748b4"></a>

## test 2025 03 24 bb

Fonte `raw/root-import/test-bb-storico.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test 2025 03 24 bb"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test 2025 03 24 bb"
issues: []
discussions: []
~~~

</details>

# Test 2025 03 24 Bb

_File vuoto, nessun contenuto._


<a id="entity-922e32c903"></a>

## Entity Name

Fonte `wiki/_templates/entity.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Entity Name"
type: entity
sources: ["raw/articles/source-filename.md"]
confidence: high
created: {{date}}
updated: {{date}}
tags: [person, organization, module]
related: []
status: superseded
superseded_by: ../../llm-wiki/_templates/entity.md
~~~

</details>

# {{title}}

## Summary

_One-sentence description of this entity (person, organization, module, etc.)._

## Type

_Person | Organization | Module | Technology_

## Description

_Detailed description of the entity._

## Role in Project

_How this entity relates to the project, what role it plays._

## Key Contributions

- Contribution 1
- Contribution 2

## Related Pages

- [[concept-related-1]]
- [[decision-related-2]]


<a id="search-route-fix-2b1f429710"></a>

## Fix ricerca 404 — Folio page placement

Fonte `wiki/concepts/search-route-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fix ricerca 404 — Folio page placement"
type: concept
status: active
tags: [search, folio, fix, error-doc]
created: 2026-10-26
updated: 2026-10-26
~~~

</details>

# Errore trovato con Playwright (200 OK, 2026-10-26)

`/it/ricerca?q=test` → **404 Not Found**.

Causa: il file Folio crea `pages/[container0]/ricerca/index.blade.php` ma il form invia `/it/ricerca` (route diretta senza container0/slug0). Folio non matcha.

Fix: spostato a `pages/ricerca.blade.php` (route diretta, locale `it`).

Prevenzione: quando si crea una pagina Folio per una rotta fissa, verificare che il percorso del form sia coerente con il path del file Folio.


<a id="git-merge-conflict-inventory-537ef5e8b0"></a>

## git merge conflict inventory 2026 04 28

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "git merge conflict inventory 2026 04 28"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git merge conflict inventory 2026 04 28"
issues: []
discussions: []
status: historical
~~~

</details>

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Seo
- Files with conflict markers: 5

## Files

- docs/README.md
- docs/getting-started.md
- docs/navigation.md
- docs/structure.md
- docs/wiki/README.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.
