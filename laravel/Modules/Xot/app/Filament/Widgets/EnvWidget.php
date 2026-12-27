<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Datas\EnvData;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;

class EnvWidget extends XotBaseSchemaWidget
{
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /** @var list<string> */
    public array $only = [];

    /**
     * Raggruppamento visivo dei campi per Section, stile Laravel — un
     * campo non elencato qui compare comunque (fuori da qualunque Section,
     * in coda), non sparisce mai in silenzio se qualcuno lo aggiunge a
     * getFormSchema() senza aggiornare questa mappa.
     *
     * @var array<string, list<string>>
     */
    private const array GROUPS = [
        'General' => ['app_url', 'debugbar_enabled', 'google_maps_api_key', 'telegram_bot_token'],
        'SMS' => ['sms_driver', 'netfun_token'],
        'Mail' => ['mail_mailer', 'mail_host', 'mail_port', 'mail_encryption', 'mail_username', 'mail_password', 'mail_from_address', 'mail_from_name'],
    ];

    /**
     * Campi segreti: il valore salvato non arriva mai al browser (ne' nel modulo ne' nello stato Livewire).
     * Il campo resta vuoto e indica solo se un valore e' impostato; lasciato vuoto non cambia nulla.
     */
    private const array SECRET_FIELDS = ['google_maps_api_key', 'telegram_bot_token', 'netfun_token', 'mail_password'];

    /** @var list<string> segreti gia' impostati, per il segnaposto */
    public array $configuredSecrets = [];

    /**
     * Riempie il modulo senza i valori dei segreti: prima token e password SMTP finivano in chiaro nell'HTML e nello
     * stato Livewire inviato al browser.
     *
     * @see Modules/Xot/docs/env-page-secrets.md
     */
    public function mount(): void
    {
        abort_unless(static::canView(), 403);

        /** @var array<string, mixed> */
        $data = EnvData::make()->toArray();

        foreach (self::SECRET_FIELDS as $field) {
            if (filled($data[$field] ?? null)) {
                $this->configuredSecrets[] = $field;
            }
            $data[$field] = '';
        }

        $this->data = $data;

        $this->form->fill($this->data);
    }

    /** Solo in locale, come EnvPage: in produzione il `.env` non si tocca dal pannello. */
    public static function canView(): bool
    {
        return app()->isLocal() && static::canAccess();
    }

    public function submit(): void
    {
        abort_unless(static::canView(), 403);

        try {
            // getState(), non $this->data: lo stato Livewire è modificabile dal client, il form no.
            $state = $this->form->getState();
            // Segreto lasciato vuoto = invariato: il modulo non riceve mai il valore salvato.
            foreach (self::SECRET_FIELDS as $field) {
                if (! filled($state[$field] ?? null)) {
                    unset($state[$field]);
                }
            }
            EnvData::make()->update($state);
        } catch (\InvalidArgumentException $e) {
            Notification::make()
                ->title($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        // Scrivere nel .env non basta: con la configurazione in cache
        // (`php artisan config:cache`, che è la norma in produzione) Laravel
        // legge i valori dal file compilato in bootstrap/cache/config.php e il
        // .env nuovo viene ignorato. Senza questa riga l'utente cambiava
        // MAIL_HOST dal pannello, non succedeva niente, e concludeva che la
        // pagina non funziona — proprio il motivo per cui questa pagina esiste
        // (module_quaeris_fila5#47: nessun accesso SSH al server).
        //
        // `config:clear` e non `config:cache`: è quello che fa già
        // SocialiteProviderSettingsPage dopo aver scritto la sua
        // configurazione, e soprattutto non può lasciare una cache a metà. Il
        // prezzo è che da qui al prossimo deploy la configurazione si rilegge a
        // ogni richiesta, cioè un po' più lenta: è il verso giusto in cui
        // sbagliare, rispetto a un'impostazione che non si applica in silenzio.
        Artisan::call('config:clear');

        Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();

        /*
         * dddx([
         * 'data' => $this->data,
         * // 'data1' => $this->form->getState(),
         * ]);
         */
    }

    /**
     * Campo per un segreto: tipo password, mai precompilato, segnaposto se un valore e' gia' impostato.
     *
     * @see Modules/Xot/docs/env-page-secrets.md
     */
    private function secretInput(string $name): TextInput
    {
        return TextInput::make($name)
            ->password()
            ->revealable()
            ->autocomplete('new-password')
            ->placeholder(in_array($name, $this->configuredSecrets, true) ? '••••••••' : null);
    }

    /**
     * Driver di invio: quelli noti con un nome leggibile piu' tutti i mailer configurati in config/mail.php
     * (array, failover, roundrobin, mailgun...). Un valore attuale fuori dall'elenco faceva fallire la
     * validazione della Select e nessun campo del widget si poteva piu' salvare.
     *
     * @return array<string, string>
     */
    public static function mailerOptions(): array
    {
        $options = [
            'smtp' => 'SMTP',
            'ses' => 'Amazon SES',
            'postmark' => 'Postmark',
            'resend' => 'Resend',
            'sendmail' => 'Sendmail',
            'log' => 'Log (nessun invio reale)',
        ];

        $configured = config('mail.mailers');
        if (is_array($configured)) {
            foreach (array_keys($configured) as $name) {
                if (is_string($name) && ! isset($options[$name])) {
                    $options[$name] = $name;
                }
            }
        }

        return $options;
    }

    /**
     * @return array<Component>
     */
    public function getFormSchema(): array
    {
        // Nessun ->label()/->placeholder()/->helperText() qui: Modules\Lang
        // (LangServiceProvider::registerFilamentLabel(), Field::configureUsing())
        // li risolve automaticamente da Modules/Xot/lang/{locale}/env.php,
        // chiave fields.<nome-campo>.<label|placeholder|helper_text> — verificato
        // dal vivo (non assunto): il primo caricamento di questa pagina scrive da
        // solo le voci mancanti in quel file. ->options() resta qui perché non è
        // gestito da quel meccanismo (sono valori di dominio, non testo UI).
        $all = [
            'app_url' => TextInput::make('app_url')->required(),
            'debugbar_enabled' => Toggle::make('debugbar_enabled'),
            'google_maps_api_key' => $this->secretInput('google_maps_api_key'),
            'telegram_bot_token' => $this->secretInput('telegram_bot_token'),
            'sms_driver' => Select::make('sms_driver')
                ->options([
                    'smsfactor' => 'SMSFactor',
                    'netfun' => 'Netfun',
                    'twilio' => 'Twilio',
                    'nexmo' => 'Nexmo (Vonage)',
                    'plivo' => 'Plivo',
                    'gammu' => 'Gammu',
                    'agiletelecom' => 'Agile Telecom',
                ]),
            'netfun_token' => $this->secretInput('netfun_token'),
            'mail_mailer' => Select::make('mail_mailer')
                ->options(self::mailerOptions()),
            'mail_host' => TextInput::make('mail_host'),
            'mail_port' => TextInput::make('mail_port'),
            'mail_encryption' => Select::make('mail_encryption')
                ->options([
                    '' => 'Nessuna',
                    'tls' => 'TLS',
                    'ssl' => 'SSL',
                ]),
            'mail_username' => TextInput::make('mail_username'),
            'mail_password' => $this->secretInput('mail_password'),
            'mail_from_address' => TextInput::make('mail_from_address'),
            'mail_from_name' => TextInput::make('mail_from_name'),
        ];
        /** @var array<string, Component> $selected */
        $selected = $this->only === [] ? $all : Arr::only($all, $this->only);

        $grouped = [];
        $components = [];
        foreach (self::GROUPS as $label => $keys) {
            /** @var list<Component> $fields */
            $fields = [];
            foreach ($keys as $key) {
                if (isset($selected[$key])) {
                    $fields[] = $selected[$key];
                    $grouped[$key] = true;
                }
            }
            if ($fields === []) {
                continue;
            }
            $components[] = Section::make($label)->schema($fields);
        }

        // Campi selezionati ma non presenti in nessun gruppo di GROUPS
        // (es. un nuovo campo aggiunto a $all senza aggiornare la mappa):
        // restano visibili, fuori da qualunque Section, invece di sparire.
        foreach ($selected as $key => $field) {
            if (! isset($grouped[$key])) {
                $components[] = $field;
            }
        }

        return $components;
    }
}
