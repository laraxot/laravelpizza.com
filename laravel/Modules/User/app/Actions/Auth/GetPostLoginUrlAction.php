<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Support\Facades\Config;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\QueueableAction\QueueableAction;

/**
 * Where login and registration land when no page asked for the login: the localized personal area.
 *
 * Not `route('dashboard')`: in the front office `/{lang}/dashboard` answers 404, because the theme Folio page
 * `[container0]` is mounted before the User module. `/{lang}/area-personale` is resolved by the theme
 * (tema Folio container0 index): it sends a signed-in user to the case list.
 *
 * Each tenant can choose its own landing page with `xra.post_login_path` (e.g. LaravelPizza uses `/events/my`,
 * because it has no `area-personale` page); without it the default stays `/area-personale`.
 *
 * After a registration (`forRegistration()`) a tenant can pick another page with
 * `auth.post_register_path` (LaravelPizza: `/profile/edit`, because its short sign-up form asks only email and password
 * and the name is completed in the profile); without it registration lands where login does.
 *
 * @see docs/contracts/get-post-login-url-action.md
 * @see Modules/User/docs/contracts/get-post-login-url-action.md
 *
 * @contract docs/contracts/get-post-login-url-action.md
 */
final class GetPostLoginUrlAction
{
    use QueueableAction;

    /** @see Modules/User/docs/contracts/get-post-login-url-action.md */
    public function execute(): string
    {
        // Pagina d'arrivo configurabile per sito (`auth.post_login_path` nella config del tenant):
        // `/area-personale` esiste solo nel tema Sixteen; su Predict dava 404 dopo ogni accesso.
        return $this->localized(Config::string('auth.post_login_path', '/area-personale'));
    }

    /**
     * Dopo una registrazione: `auth.post_register_path` se il tenant la imposta, altrimenti la pagina del login.
     *
     * @see Modules/User/docs/contracts/get-post-login-url-action.md
     */
    public function forRegistration(): string
    {
        $path = Config::get('auth.post_register_path');

        return is_string($path) && trim($path, '/ ') !== '' ? $this->localized($path) : $this->execute();
    }

    private function localized(string $path): string
    {
        // Livewire submits to `/livewire-*`, where the locale middleware may not run: keep the locale explicit.
        $locale = trim(app()->getLocale(), '/');
        if (! in_array($locale, LaravelLocalization::getSupportedLanguagesKeys(), true)) {
            $locale = Config::string('app.locale', 'it');
        }

        return LaravelLocalization::localizeURL('/'.ltrim($path, '/'), $locale);
    }
}
