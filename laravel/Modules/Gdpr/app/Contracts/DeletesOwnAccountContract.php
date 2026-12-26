<?php

declare(strict_types=1);

namespace Modules\Gdpr\Contracts;

use Modules\User\Models\BaseUser;

/**
 * Cancellazione dell'account chiesta dal titolare (GDPR art. 17), come la esegue il progetto.
 *
 * Gdpr ne fornisce la parte comune (`DeleteAccountAction::execute()`: consensi revocati, richiesta registrata, `deleted_at`,
 * token revocati, logout). Un modulo che ha dati propri legati all'utente (iscrizioni, profili, promemoria) implementa
 * questo contratto, chiama `DeleteAccountAction::execute()` al suo interno e lo lega nel proprio service provider:
 * `$this->app->bind(DeletesOwnAccountContract::class, MiaAction::class)`. La rotta `account.delete` usa il contratto se è
 * legato, altrimenti la sola parte comune: così ogni via di cancellazione ha lo stesso esito e Gdpr non conosce i moduli.
 *
 * @see Modules/Gdpr/docs/contracts/delete-account-action.md
 */
interface DeletesOwnAccountContract
{
    public function execute(BaseUser $user, string $reason = ''): void;
}
