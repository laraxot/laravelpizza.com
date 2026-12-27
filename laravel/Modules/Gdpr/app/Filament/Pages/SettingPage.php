<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Modules\Gdpr\Datas\GdprConfigData;
use Modules\Xot\Filament\Pages\BaseSettingPage;

/**
 * Impostazioni di Gdpr: validità della scelta cookie, pagina policy e campi del modulo di registrazione.
 *
 * Il Garante (provv. 10.6.2021 n. 231) non ammette di riproporre il banner prima di 6 mesi:
 * il campo `consent_lifetime` non accetta meno di 180 giorni.
 *
 * @see GdprConfigData
 * @see Modules/Gdpr/docs/registration-short-form.md
 */
class SettingPage extends BaseSettingPage
{
    /**
     * @see Modules/Gdpr/docs/registration-short-form.md
     *
     * @return array<string, TextInput|Toggle>
     */
    protected function getFormSchema(): array
    {
        return [
            'consent_lifetime' => TextInput::make('consent_lifetime')
                ->numeric()
                ->integer()
                ->minValue(180)
                ->required(),

            'info_banner' => Toggle::make('info_banner'),

            'policy_path' => TextInput::make('policy_path')
                ->required()
                ->prefix('/')
                ->maxLength(255),

            'registration_ask_name' => Toggle::make('registration_ask_name'),

            'registration_confirm_password' => Toggle::make('registration_confirm_password'),

            'registration_single_consent' => Toggle::make('registration_single_consent'),
        ];
    }
}
