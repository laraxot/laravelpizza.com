---
title: "Tenant::users(): molti-a-molti su tenant_user"
type: decision
module: Tenant
issue: "laraxot/laravelpizza.com#621"
---

# `Tenant::users()`: molti-a-molti su `tenant_user`

Gli utenti di un tenant stanno nella pivot `tenant_user` (`tenant_id`, `user_id`), creata dal modulo User; la relazione
inversa e' `HasTenants::tenants()` (User), un `belongsToManyX` sulla classe tenant di `XotData`.

`Tenant::users()` era un `hasMany(Modules\User\Models\User::class)` su `users.tenant_id`, colonna che non esiste: ogni
lettura falliva. In piu' l'import di `Modules\User\Models\User` creava il ciclo di dipendenze Tenant<->User segnalato da
`Modules/Xot/tests/Architecture/ModulesArchitectureTest.php`.

Ora (#621, allineato a `module_tenant_fila5`): `belongsToManyX(XotData::make()->getUserClass())`. Tenant non conosce il
modulo User, usa la classe utente configurata dal progetto; la pivot la indovina RelationX (`tenant_user`).
