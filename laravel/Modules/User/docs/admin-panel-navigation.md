---
title: "Pannello Utenti: gruppi del menu, azioni per riga, colonne"
type: reference
module: User
updated: 2026-12-26
qmd: "UserNavigationGroup navigation_group People Access Settings getNavigationGroup UsersTable groupSecondaryRecordActions deactivate no-symbol first_name last_name toggleable"
related:
  - ../../Xot/docs/panels-per-tenant.md
---
# Pannello Utenti: menu e tabella utenti

## Gruppi del menu

Prima ogni risorsa prendeva il gruppo dal proprio file di lingua (`navigation.group`), scritto a mano: il menu aveva 13
gruppi, metà in inglese, con doppioni ("Authentication" e "Autenticazione", "Gestione Utenti" e "Gestione accessi").

Ora le risorse di uso quotidiano restituiscono un caso di `Modules\User\Enums\UserNavigationGroup` da
`getNavigationGroup()`. Filament ordina i gruppi enum nell'ordine dei casi e usa l'etichetta tradotta
(`lang/<locale>/navigation_group.php`):

| Gruppo | Voci |
|---|---|
| Persone (`People`) | Utenti, Ruoli, Permessi, Profili |
| Accessi e sicurezza (`Access`) | Password (politica), Registro accessi, Dispositivi |
| Configurazione (`Settings`) | Aspetto, Impostazioni |

Le altre risorse (OAuth, Passport, Socialite, SSO, Team, Tenant...) tengono il gruppo di prima: un progetto che le usa non
vede cambiare niente. Un sito che non le usa le toglie con `xra.hidden_panel_components` (vedi
[Xot: pannelli per tenant](../../Xot/docs/panels-per-tenant.md)).

Etichette corrette nello stesso giro: "Registro accessi" (era "Authentication Logs"), "Profili" (era "Profilo"); "Utenti"
prima di "Ruoli" (`navigation.sort` 25).

## Tabella utenti

- Azioni per riga: resta la matita; vedi, verifica email, cambio password, disattiva ed elimina vanno nel menu "⋮"
  (`HasXotTable::groupSecondaryRecordActions()`). Prima erano cinque icone per riga.
- "Disattiva" (soft delete, vietato su se stessi e sui super-admin dalla policy) ha l'icona `heroicon-o-no-symbol`: il
  cestino era l'icona sbagliata per un'azione reversibile, ed era un pulsante rosso pieno.
- Colonne: "Nome e cognome" ed email; `first_name` e `last_name` sono attivabili, nascoste di default. La tabella non esce
  più a destra a 1440 px.
- Esporta (intestazione): grigia, il colore primario resta a "Nuovo".
- Badge del menu: solo con almeno un record, grigio (`XotBaseResource::getNavigationBadge()`).

## Test

`Modules/User/tests/Feature/Filament/AdminPanelNavigationTest.php`.
