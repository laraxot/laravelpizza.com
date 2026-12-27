<?php

declare(strict_types=1);

namespace Modules\Gdpr\Datas;

use Modules\User\Datas\PasswordData;
use Spatie\LaravelData\Data;

/**
 * Cosa chiede il modulo di registrazione del tenant corrente: campi (da `GdprConfigData::registration_*`) e requisiti
 * della password da mostrare sotto il campo (dalla stessa `PasswordData` che valida, tradotti).
 * Lo usano il RegisterWidget (regole) e le sue viste (tema o modulo).
 *
 * @see Modules/Gdpr/docs/registration-short-form.md
 */
class RegisterFormData extends Data
{
    public bool $askName = true;

    public bool $confirmPassword = true;

    public bool $singleConsent = false;

    /** @var array<string, string> chiave = controllo che la vista puo' fare nel browser (`min`, `mixed`, `letters`, `numbers`, `symbols`); `uncompromised` solo all'invio */
    public array $passwordRules = [];

    public int $passwordMin = 8;

    /** @see Modules/Gdpr/docs/registration-short-form.md */
    public static function current(): self
    {
        $settings = GdprConfigData::make();
        $policy = PasswordData::make();

        $rules = ['min' => __('gdpr::register.password_rules.min', ['min' => $policy->min])];
        $flags = [
            'mixed' => $policy->mixedCase,
            // con maiuscola e minuscola obbligatorie "almeno una lettera" e' gia' detto
            'letters' => $policy->letters && ! $policy->mixedCase,
            'numbers' => $policy->numbers,
            'symbols' => $policy->symbols,
            'uncompromised' => $policy->uncompromised,
        ];
        foreach (array_keys(array_filter($flags)) as $key) {
            $rules[$key] = __('gdpr::register.password_rules.'.$key);
        }

        $form = new self;
        $form->askName = $settings->registration_ask_name;
        $form->confirmPassword = $settings->registration_confirm_password;
        $form->singleConsent = $settings->registration_single_consent;
        $form->passwordRules = array_map(static fn (mixed $text): string => is_string($text) ? $text : '', $rules);
        $form->passwordMin = $policy->min;

        return $form;
    }
}
