# Story 7.18: Audit del back office, permessi e gestione utenti

Status: review

## Story

As a super-admin di LaravelPizza,
I want che ogni pannello permetta solo ciò che il ruolo prevede e che le operazioni sugli utenti siano sicure, reversibili e registrate,
so that posso affidare parti del back office ad altre persone senza rischiare che ne prendano il controllo.

Issue: laraxot/laravelpizza.com#627. Report: [`docs/audit/back-office-sicurezza.md`](../audit/back-office-sicurezza.md).
Seguito delle story [7-11](7-11-filament-back-office.md) e [7-14](7-14-pannelli-tecnici-pagine-interne.md).

## Acceptance Criteria

1. Gli audit sono scelti da fonti autorevoli, citate nel report.
2. Solo un super-admin assegna `super-admin` e gestisce ruoli e permessi.
3. Un utente non attivo non entra, e la sua sessione aperta si chiude; disattivare è reversibile.
4. Nessun amministratore può impostare una password fuori dalle regole.
5. Ogni risorsa dei pannelli attivi ha una policy completa; un ruolo senza permessi non può fare nulla e non riceve errori 500.
6. Pagine e widget che scrivono configurazione o lanciano comandi sono del solo super-admin.
7. Nessun HTML inserito da utenti è mostrato senza filtro nei pannelli; tipi di file limitati.
8. Operazioni su utenti ed eliminazione di eventi nel registro attività, senza dati personali superflui.
9. Una copia nuova installa le versioni del lockfile.
10. Test di regressione nella suite `Project`; Pint e PHPStan livello 10 puliti; nessun fallimento nuovo nei moduli toccati.

## Tasks / Subtasks

- [x] AC1: OWASP Top 10:2025, ASVS 5, guida Filament 5, WCAG 2.2
- [x] AC2: `RolePolicy`, `PermissionPolicy`, campo `roles` di `UserForm`
- [x] AC3: `BuildActiveUserProviderAction`, `Socialite\LoginUserAction`, `SetUserActiveAction`, `UsersTable`
- [x] AC4: `PasswordData`, `UserForm`, `ChangePasswordAction`
- [x] AC5: `DeniesUndeclaredCrudAbilities`, policy dei moduli, `HasSpatiePermission::hasPermissionTo()`
- [x] AC6: `MetatagPage`, `Themes`, quattro widget di Job
- [x] AC7: colonna indirizzo di Geo, anteprime di Notify, allegati di Cms e Notify
- [x] AC8: `LogUserAdministrationAction`, `DeleteEventAction`
- [x] AC9: `ci.yml`, `composer setup`, runbook
- [x] AC10: `BackOfficeSecurityTest` (32 prove)
- [ ] Verifica in due passaggi (decisione di prodotto)
- [ ] Password scaduta o temporanea: registrare `PasswordExpiryMiddleware`
- [ ] Registro attività non eliminabile a mano; pagine "Aspetto"; accessibilità residua (report, punti 16-18)
- [ ] Riportare le correzioni nei repository dei moduli (#622)

## Dev Agent Record

- Filament considera consentito ciò che la policy non dichiara: da qui il trait che nega e la prova che percorre tutte le risorse.
- Il trait CRUD sta nelle singole policy e non nella base: le policy concrete tipizzano il record e PHP non accetterebbe la ridefinizione.
- Contratto cambiato: `hasPermissionTo()` su un permesso inesistente risponde `false` invece di lanciare `PermissionDoesNotExist`; aggiornato `HasSpatiePermissionAutoCreateTest`.
- Suite dei moduli User, Notify, Job, Activity, Cms, Media, Geo, Gdpr, Lang, Xot confrontate prima e dopo: due test da adeguare al comportamento nuovo, nessun altro fallimento nuovo. I fallimenti già presenti restano.
- Trovato di passaggio: tre test di Job (`JobPolicyTest`, `JobPolicyBehaviorTest`, `ScheduleActionsTest`) hanno perso gli a capo e non sono PHP valido; i test di Lang riscrivono file versionati in `Modules/Lang/lang/en`.
