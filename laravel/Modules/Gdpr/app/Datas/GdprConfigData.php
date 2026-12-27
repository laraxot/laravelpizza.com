<?php

declare(strict_types=1);

namespace Modules\Gdpr\Datas;

use Modules\Gdpr\Filament\Pages\SettingPage;
use Modules\Xot\Datas\Concerns\MakesFromTenantConfig;
use Spatie\LaravelData\Data;

/**
 * Impostazioni di Gdpr del tenant corrente: `config/{tenant}/gdpr.php`.
 *
 * Si modificano dalla SettingPage del modulo (solo super-admin). I default sono i valori che
 * prima stavano in `config/config.php`: nulla cambia finche' nessuno salva. Si legge con
 * `GdprConfigData::make()` e non con `config('gdpr.config.…')`, perche' il config del modulo
 * sostituisce quel ramo e un valore del tenant non arriverebbe.
 *
 * Fuori dalla pagina, di proposito: `cookie.extra` (dichiarare un cookie non tecnico fa passare
 * il banner dall'informazione alla richiesta di consenso, lo fa il modulo che lo imposta) e i
 * testi dei consensi (contenuto legale, non preferenza).
 *
 * Le tre impostazioni `registration_*` accorciano il modulo di registrazione (RegisterWidget): i default tengono il
 * modulo completo di sempre, un sito che vuole solo email e password le spegne nel proprio `config/{tenant}/gdpr.php`.
 * Privacy e termini restano obbligatori in ogni caso; il marketing resta facoltativo e non spuntato.
 *
 * @see SettingPage
 * @see Modules/Gdpr/docs/registration-short-form.md
 */
class GdprConfigData extends Data
{
    use MakesFromTenantConfig;

    /**
     * Giorni di validita' della scelta sui cookie. Il Garante (provv. 10.6.2021 n. 231) non ammette di riproporre il
     * banner prima di 6 mesi: la pagina non accetta meno di 180.
     */
    public int $consent_lifetime = 180;

    /**
     * Barra informativa quando il sito usa solo cookie tecnici. Il Garante (provv. 10.6.2021 n. 231) chiede per questi la sola
     * informativa, "anche inserita nell'informativa generale": la barra non e' obbligatoria. false = niente barra (meno ingombro
     * e nessuno spostamento della pagina su telefono). Se un modulo dichiara un cookie non tecnico la barra del consenso compare
     * comunque.
     */
    public bool $info_banner = true;

    /** Pagina della cookie policy linkata dal banner: path senza prefisso lingua (lo aggiunge LaravelLocalization::localizeURL). */
    public string $policy_path = '/cookie-policy';

    /**
     * Nome e cognome nel modulo di registrazione. false: si chiedono dopo, nel profilo; intanto il nome mostrato e' la
     * parte dell'email prima della @ (CreateUserAction), come per l'iscrizione dalla pagina di un evento.
     */
    public bool $registration_ask_name = true;

    /**
     * Seconda casella "Conferma password". false: una sola casella con il pulsante "Mostra password" (chi sbaglia a
     * digitare la vede prima di inviare, e la mail di verifica e il recupero password coprono il resto).
     */
    public bool $registration_confirm_password = true;

    /**
     * Privacy e termini in una sola casella obbligatoria che nomina e linka entrambi i documenti. Si salvano comunque
     * due prove distinte (`privacy_policy` e `terms_conditions`, SaveGdprConsentsAction).
     */
    public bool $registration_single_consent = false;
}
