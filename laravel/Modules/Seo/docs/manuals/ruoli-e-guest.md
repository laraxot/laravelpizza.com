# Manuali per tipo di utente — Modulo Seo

Regola Marco 2026-12-26: in `docs/manuals/` il manuale per ogni tipo di utente più
utente non loggato; ogni `docs/` massimo 10 sottocartelle e 100 file `.md` ricorsivi.

## Ruoli reali (evidenza codice, niente inventato)
- `RoleSeeder` (modulo User): `super-admin`, `admin`, `moderator`, `editor`, `user`, `guest` (guard web).
- `PanelRoleSeeder` (modulo Xot): un ruolo per pannello registrato (`trade::admin`, `user::admin`, ...);
  `canAccessPanel()` apre il pannello a chi ha il ruolo omonimo.
- `TradeDemoSeeder`: amministratore demo = `trade::admin` + `user::admin` + `super-admin`;
  operatore demo = solo `trade::admin`. Dati finti, mai produzione.
- `UserType`: `master_admin`, `backoffice_user`, `customer_user`, `system`, `technician` (guard api).
- `CompanyRoleEnum` (condiviso, dominio ditta): `owner`, `foreman`, `worker` — non sono ruoli Trade.

## Copertura manuali in questo repo
Manuali esistenti censiti: README.md, admin.md, manuale-utente.md, superadmin.md, user-manual.md, user.md.
- Utente non loggato (guest): superficie pubblica `/it` (tema Four); nessun dato personale,
  nessun ordine. Screenshot reali guest: da catturare su app vera, piano in manuals esistenti.
- `user`: manuale utente esistente dove presente; funzioni fini da verificare su app.
- `admin` / `super-admin`: manuali esistenti dove presenti; super-admin passa da Gate::before
  e ha tutti i permessi web (RoleSeeder).
- `moderator` / `editor`: ruoli seminati condivisi fra progetti, lettori/permessi in Trade
  **da verificare** (census policy): nessun manuale dedicato finché una superficie reale li usa.
- Operatore Trade (`trade::admin`): manuale operatore esistente in modulo Trade/base.

## Limiti docs — census wave6 (2026-12-26)
Questo repo: **103 file .md, 21 sottocartelle** ricorsive in `docs/`
(limiti 100/10: FUORI LIMITE, consolidamento necessario).
Guard: `tools/docs-limits.sh docs` — exit 1 sopra 10 sottocartelle o 100 .md.
Consolidamento BMAD+second brain: tassonomia canonica `manuals/`, `manuals/screenshots/`,
`wiki/`, `adr/`, `contracts/` (5 sottocartelle); contenuto utile fuori tassonomia consolidato
in wiki/manuals con indice e link corretti, duplicati/frammenti provati eliminati da clone
in batch (push snapshot non cancella). Mai perdere conoscenza per raggiungere il numero.

Screenshot reali nuovi wave6: 0 (app non avviata in questo ambiente), nessun mockup.
Real trading OFF/kill switch; nessuna credenziale in questo manuale.
