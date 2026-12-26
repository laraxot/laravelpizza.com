---
title: "Documentazione di progetto LaravelPizza"
type: index
document_type: index
---

# Documentazione di progetto LaravelPizza

Questa cartella contiene solo ciò che riguarda **il progetto** LaravelPizza nel suo insieme. La documentazione di ogni modulo vive nel modulo (`laravel/Modules/<Modulo>/docs/`), quella del front office nel tema (`laravel/Themes/Meetup/docs/`). Le regole vincolanti per chi sviluppa (persone e agenti AI) sono in [`../CLAUDE.md`](../CLAUDE.md) e [`../AGENTS.md`](../AGENTS.md).

## Da dove partire

| Se devi… | Leggi |
|---|---|
| capire lo stato del progetto, i rischi e cosa resta da fare | [`audit/README.md`](audit/README.md) (second brain: livelli di conoscenza e stato delle correzioni) |
| lavorare su una story BMAD | [`stories/README.md`](stories/README.md) e [`stories/sprint-status.yaml`](stories/sprint-status.yaml) |
| mettere in produzione | [`deploy/runbook.md`](deploy/runbook.md) |
| usare il sito (manuale utente con screenshot, IT/EN, PDF) | [`../laravel/Themes/Meetup/docs/manuale-utente/README.md`](../laravel/Themes/Meetup/docs/manuale-utente/README.md) |
| usare il pannello admin Meetup | [`../laravel/Modules/Meetup/docs/manuals/manuale-utente.md`](../laravel/Modules/Meetup/docs/manuals/manuale-utente.md) |
| contribuire | [`contributing.md`](contributing.md) |
| verificare l'idoneità a Claude for Open Source | [`claude-for-open-source-eligibility.md`](claude-for-open-source-eligibility.md) |

## Cartelle

| Cartella | Contenuto |
|---|---|
| [`audit/`](audit/README.md) | audit completo (issue #608), report per area, mappa dei file tolti da `docs/` |
| [`stories/`](stories/README.md) | registro ufficiale delle story BMAD e `sprint-status.yaml` |
| [`deploy/`](deploy/README.md) | runbook di produzione |
| [`project/`](project/README.md) | scopo, PRD storico, piani, roadmap, task |
| [`architecture/`](architecture/README.md) | Laraxot, moduli, provider, tenant, CMS JSON |
| [`frontoffice/`](frontoffice/README.md) | storico del front office (pagine, tema, design, i18n, confronto visivo) |
| [`seo-marketing/`](seo-marketing/README.md) | SEO, Schema.org, marketing |
| [`quality/`](quality/README.md) | test, PHPStan, CI, playbook di recupero, strumenti standalone |
| [`operations/`](operations/README.md) | avvio, build degli asset, MCP, Composer |
| [`agents/`](agents/README.md) | memorie, regole storiche e resoconti di sessione degli agenti AI |
| `wiki/` | link simbolici verso la wiki condivisa in `bashscripts/ai/wiki` (presente solo con il clone di `bashscripts` affiancato) |

## Regole di questa cartella

- Al massimo **100 file `.md` per cartella**; oltre si divide per argomento, ogni sottocartella con il suo `README.md`. Mai concatenare file in "digest".
- Nomi minuscolo-con-trattini, senza date (le date vanno nel frontmatter); indice di cartella `README.md`, mai un `readme.md` accanto.
- Le regole sono controllate dalla GitHub Action [`docs-conventions.yml`](../.github/workflows/docs-conventions.yml) (niente hook git).
- Contenuti di altri progetti e copie esatte non entrano in `docs/`. I file tolti nella pulizia dell'issue #608 sono elencati in [`audit/docs-removal-map.csv`](audit/docs-removal-map.csv) e si recuperano dalla storia git (`git show 043a2ba97:<percorso>`).
- Gran parte delle pagine di `project/`, `architecture/`, `frontoffice/`, `agents/` è **storica** (scritta prima di Laravel 13 / Filament 5): se contraddice il codice, vale il codice.
