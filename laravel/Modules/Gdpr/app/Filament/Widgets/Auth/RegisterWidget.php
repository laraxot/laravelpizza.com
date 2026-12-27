<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Widgets\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Modules\Gdpr\Actions\Consent\CollectGdprConsentsAction;
use Modules\Gdpr\Actions\Registration\HandleSuccessfulRegistrationAction;
use Modules\Gdpr\Actions\SaveGdprConsentsAction;
use Modules\Gdpr\Actions\Validation\ValidateGdprConsentAction;
use Modules\Gdpr\Actions\Validation\ValidateUserDataAction;
use Modules\Gdpr\Datas\RegisterFormData;
use Modules\User\Actions\Activity\LogRegistrationAction;
use Modules\User\Actions\User\CreateUserAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Override;

/**
 * GDPR-Compliant Registration Widget.
 *
 * Flat form design following modern signup UX best practices.
 * GDPR consents are Livewire public properties so the Blade view
 * can render custom HTML with clickable links to privacy/terms pages.
 *
 * Quali campi chiedere lo decide il tenant (`GdprConfigData::registration_*`): di default il modulo completo; un sito
 * puo' ridurlo a email, password e una casella per privacy e termini. Gli errori dei campi compaiono quando si lascia
 * il campo (`updated()`), non solo all'invio.
 *
 * @see Modules/Gdpr/docs/register-widget-copy-ownership.md
 * @see Modules/Gdpr/docs/registration-short-form.md
 *
 * @SuppressWarnings("PHPMD.CouplingBetweenObjects") orchestra la registrazione: ogni passo e' gia' un'Action separata
 */
class RegisterWidget extends XotBaseWidget
{
    /** Tentativi per indirizzo IP in `DECAY_SECONDS`: il login ha 5 in 60 s per email+IP (G-07); qui il modulo e' lungo e un IP condiviso (un ufficio) non deve restare bloccato. */
    private const int MAX_ATTEMPTS = 10;

    private const int DECAY_SECONDS = 600;

    public bool $privacy_accepted = false;

    public bool $terms_accepted = false;

    public bool $marketing_consent = false;

    // Form fields for custom Blade view
    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $show_password = false;

    /** Fuori dallo stato Livewire: si ricalcola a ogni richiesta dalla config del tenant (`formOptions()`). */
    protected ?RegisterFormData $formOptions = null;

    /**
     * Regole in un solo punto. La password segue `Password::defaults()` (lunghezza, maiuscole, numeri, simboli: `PasswordData`);
     * le caselle obbligatorie hanno il messaggio tradotto, non quello generico con il nome del campo.
     * Nome, cognome e conferma password si validano solo se il tenant li chiede (`GdprConfigData`).
     *
     * @see Modules/Gdpr/docs/registration-short-form.md
     *
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        $rules = [
            'email' => ['required', 'email', 'max:255', 'unique:user.users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'privacy_accepted' => ['accepted'],
        ];
        if ($this->formOptions()->askName) {
            $rules['first_name'] = ['required', 'string', 'min:2', 'max:255'];
            $rules['last_name'] = ['required', 'string', 'min:2', 'max:255'];
        }
        if ($this->formOptions()->confirmPassword) {
            $rules['password_confirmation'] = ['required', 'string', 'same:password'];
        }
        if (! $this->formOptions()->singleConsent) {
            $rules['terms_accepted'] = ['accepted'];
        }

        return $rules;
    }

    /**
     * Validazione in linea: quando si lascia un campo (`wire:model.blur`) si controlla solo quel campo.
     * L'email qui si controlla solo nella forma: se un indirizzo ha gia' un account lo dice l'invio, che e' limitato per IP
     * (MAX_ATTEMPTS), non ogni uscita dal campo. La password non si valida qui: la regola `uncompromised` interroga un
     * servizio esterno a ogni chiamata, e la lista dei requisiti sotto il campo si aggiorna gia' mentre si scrive.
     *
     * @see Modules/Gdpr/docs/registration-short-form.md
     */
    public function updated(string $property): void
    {
        $rules = $this->rules();
        if ($property === 'email') {
            $rules['email'] = ['required', 'email', 'max:255'];
        }
        if ($property === 'password' || ! array_key_exists($property, $rules)) {
            return;
        }

        $this->validateOnly($property, [$property => $rules[$property]]);
    }

    /** Campi e requisiti password del tenant, una lettura per richiesta. @see Modules/Gdpr/docs/registration-short-form.md */
    protected function formOptions(): RegisterFormData
    {
        return $this->formOptions ??= RegisterFormData::current();
    }

    /**
     * Dati per la vista (tema o modulo), oltre alle proprieta' pubbliche: quali campi mostrare e i requisiti della
     * password. Una vista che non li legge resta valida (i default sono il modulo completo).
     *
     * @see Modules/Gdpr/docs/registration-short-form.md
     *
     * @return array<string, mixed>
     */
    #[Override]
    protected function getViewData(): array
    {
        $options = $this->formOptions();

        return [
            'askName' => $options->askName,
            'confirmPassword' => $options->confirmPassword,
            'singleConsent' => $options->singleConsent,
            'passwordRules' => $options->passwordRules,
            'passwordMin' => $options->passwordMin,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'privacy_accepted.accepted' => $this->formOptions()->singleConsent
                ? __('gdpr::register.consents.single_required')
                : __('gdpr::register.consents.privacy_policy_required'),
            'terms_accepted.accepted' => __('gdpr::register.consents.terms_required'),
        ];
    }

    /**
     * Nome del campo nei messaggi di errore: la stessa etichetta che si vede sopra il campo, nella lingua della pagina
     * ("Il campo Nome e' obbligatorio"), non l'attributo tecnico ("first name"), DCP-290 (FO-5-11).
     *
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        $attributes = [];
        foreach (['first_name', 'last_name', 'email', 'password', 'password_confirmation'] as $field) {
            $attributes[$field] = __('gdpr::register.fields.'.$field.'.label');
        }

        return $attributes;
    }

    public static function canView(): bool
    {
        return ! Auth::check();
    }

    /**
     * @return array<string, mixed>
     */
    public function getFormSchema(): array
    {
        // Not used - custom Blade view handles form rendering
        return [];
    }

    /** @see Modules/Gdpr/docs/registration-short-form.md */
    public function submit(): void
    {
        // Ogni invio conta, valido o no: serve a frenare chi riempie il modulo in serie
        $throttleKey = 'register|'.request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $this->addError('email', __('gdpr::register.throttle', ['seconds' => RateLimiter::availableIn($throttleKey)]));

            return;
        }
        RateLimiter::increment($throttleKey, self::DECAY_SECONDS);

        // Validate form data using Livewire attributes
        $this->validate();

        // Una sola casella per privacy e termini: la stessa spunta vale per entrambi, e si salvano due prove distinte.
        if ($this->formOptions()->singleConsent) {
            $this->terms_accepted = $this->privacy_accepted;
        }

        // Validate GDPR consents
        app(ValidateGdprConsentAction::class)->execute(
            $this->privacy_accepted,
            $this->terms_accepted
        );

        // Nome e cognome solo se il modulo li chiede (e quindi li ha validati): altrimenti vuoti, e il nome mostrato lo
        // ricava CreateUserAction dall'email; si completa nel profilo.
        $asksName = $this->formOptions()->askName;
        $formData = [
            'first_name' => $asksName ? $this->first_name : '',
            'last_name' => $asksName ? $this->last_name : '',
            'email' => $this->email,
            'password' => $this->password,
        ];

        $validatedData = app(ValidateUserDataAction::class)->execute($formData);
        // `name` e' il nome mostrato in testata, nei commenti e nelle email: senza, la testata mostrava l'indirizzo email.
        $validatedData['name'] = trim($formData['first_name'].' '.$formData['last_name']);
        $this->logRegistrationAttempt($formData);

        $consents = app(CollectGdprConsentsAction::class)->execute($this->privacy_accepted, $this->terms_accepted, $this->marketing_consent);
        $user = DB::connection('user')->transaction(function () use ($validatedData, $consents) {
            $user = app(CreateUserAction::class)->execute($validatedData);
            app(SaveGdprConsentsAction::class)->execute($user, $consents);
            app(LogRegistrationAction::class)->execute($user, ['gdpr_consents' => $consents]);

            return $user;
        });

        app(HandleSuccessfulRegistrationAction::class)->execute($user, $this);
    }

    /**
     * @param  array<string, mixed>  $formData
     */
    protected function logRegistrationAttempt(array $formData): void
    {
        $email = app(SafeStringCastAction::class)->execute($formData['email']);

        Log::debug('Registration attempt', [
            'email_hash' => hash('sha256', $email),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'gdpr_consents' => app(CollectGdprConsentsAction::class)->execute($this->privacy_accepted, $this->terms_accepted, $this->marketing_consent),
        ]);
    }
}
