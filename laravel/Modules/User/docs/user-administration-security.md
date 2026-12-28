---
title: "Gestione degli utenti dal pannello: ruoli, password, disattivazione, registro"
type: guide
updated: 2026-12-28
issue: laraxot/laravelpizza.com#627
---
# Gestione degli utenti dal pannello

| Operazione | Chi | Regola nel codice |
|---|---|---|
| Assegnare `super-admin` | solo super-admin | `Role::restrictAssignableBy()` sulle opzioni del campo `roles` di `UserForm`: vale anche per una richiesta costruita a mano, perché Filament valida le opzioni |
| Creare o modificare ruoli | solo super-admin | `RolePolicy::before()` |
| Permessi | solo super-admin li vede e li gestisce | `PermissionPolicy::before()` |
| Cambiare la password | super-admin, `user::admin` | `Password::default()` nel modulo utente e in `ChangePasswordAction`; vuota in modifica = resta quella attuale |
| Disattivare / riattivare | come elimina / modifica | `SetUserActiveAction`; mai se stessi, mai un super-admin |
| Eliminare | come da `BaseUserPolicy::delete` | definitivo: `BaseUser` non usa SoftDeletes |

## Disattivare non è eliminare

"Disattiva" chiamava `delete()`, e siccome il modello non ha il cestino **cancellava l'utente per sempre**. Ora mette
`is_active = false`, e si può tornare indietro con "Riattiva".

`is_active` prima non era controllato da nessuna parte. Ora un account disattivato è escluso da
`BuildActiveUserProviderAction`: niente login, niente sessione già aperta, niente "ricordami", niente token API. L'accesso
con un social è rifiutato da `Socialite\LoginUserAction`.

**Prima di pubblicare** controllare chi ha già il campo spento, perché resterà fuori:
`SELECT email FROM users WHERE is_active = 0;`

## Accessi revocati

Una password cambiata da un amministratore e la disattivazione chiudono sessioni e token (`RevokeUserAccessAction`).

## Registro

`LogUserAdministrationAction` scrive nel registro attività (`user-administration`): utente creato, eliminato, disattivato,
riattivato, password cambiata, ruoli cambiati (`added`, `removed`), campi modificati. Solo **nomi** di campi e di ruoli, mai
valori personali, password o hash. L'autore è chi è collegato. Testi in `lang/*/user_admin_log.php`.

## Aperto

- Chi ha `user::admin` può assegnare i ruoli degli altri moduli (per esempio `meetup::admin`), non `super-admin`: scelta di
  prodotto da confermare.
- Password scaduta e password temporanea (`is_otp`): `PasswordExpiryMiddleware` esiste ma non è registrato.
- Verifica in due passaggi: vedi `docs/audit/back-office-sicurezza.md` alla radice del progetto.

Test: `Modules/Meetup/tests/Feature/Admin/BackOfficeSecurityTest.php`.
