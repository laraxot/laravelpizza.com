---
title: "Autorizzazioni dei pannelli: negare ciò che la policy non dichiara"
type: guide
updated: 2026-12-28
issue: laraxot/laravelpizza.com#627
---
# Autorizzazioni dei pannelli

Chi entra in un pannello `{modulo}::admin`: super-admin, ruolo `{modulo}::admin`, ruolo `{modulo}::operator`
(`BaseUser::canAccessPanel`). I primi due passano da `XotBasePolicy::before()`; **l'operatore dipende dai metodi della
policy**.

## La trappola di Filament

Se la policy non esiste, o non ha il metodo richiesto, Filament considera l'azione **consentita**
([documentazione](https://filamentphp.com/docs/5.x/advanced/security)). Una policy vuota quindi apre tutto. Le azioni
multiple chiedono solo `deleteAny`, `forceDeleteAny`, `restoreAny`: `delete()` sul singolo record non basta.

## Regole

1. Ogni modello con una risorsa ha una policy che estende la base del modulo.
2. La base del modulo usa `DeniesUndeclaredFilamentAbilities` (nega `deleteAny`, `forceDeleteAny`, `restoreAny`,
   `reorder`...).
3. Una policy senza metodi propri usa `DeniesUndeclaredCrudAbilities` (nega `viewAny`, `view`, `create`, `update`,
   `delete`, `restore`, `forceDelete`). Sta nella singola policy e non nella base perché le policy concrete tipizzano il
   record (`Page $page`) e non potrebbero ridefinire metodi ereditati con `Model $record`.
4. Per dare qualcosa a un operatore si dichiara il metodo nella policy, di solito con `hasPermissionTo()`.
5. Un permesso mai creato vale **negato**: `HasSpatiePermission::hasPermissionTo()` intercetta `PermissionDoesNotExist`,
   che prima dava errore 500 in tutte le policy basate sui permessi. Non crea il permesso: per quello c'è
   `hasPermissionToOrCreate()`.
6. Nessuna scorciatoia fuori dal ruolo: tolto da `GdprBasePolicy` il confronto dell'email con
   `XotData::super_admin` (chi prendeva quell'indirizzo diventava amministratore del modulo).
7. Pagine e widget che scrivono la configurazione o lanciano comandi usano `SuperAdminOnlyTrait`. Un metodo pubblico
   Livewire si chiama dal browser anche se il pulsante non si vede: `canView()` **e** `abort_unless()` nel metodo.
   Vale per `MetatagPage`, `Themes` (Cms) e i widget di Job che eseguono comandi.

Test: `Modules/Meetup/tests/Feature/Admin/BackOfficeSecurityTest.php` percorre tutte le risorse dei pannelli attivi e
fallisce se manca una policy o un metodo; una risorsa nuova senza policy blocca la CI.
