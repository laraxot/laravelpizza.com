# Pagina Ambiente: segreti mai inviati al browser

`Filament/Widgets/EnvWidget.php` (pagina `EnvPage`, solo super-admin) modifica alcune variabili del `.env` dal pannello, per chi non ha accesso SSH al server.

## Regola sui segreti

`google_maps_api_key`, `telegram_bot_token`, `netfun_token` e `mail_password` (costante `SECRET_FIELDS`):

- **non vengono mai precompilati**: in `mount()` il valore letto da `EnvData` viene sostituito con una stringa vuota prima di riempire il modulo, quindi non compare né nell'HTML né nello stato Livewire (`$data`) che il browser riceve e può leggere;
- il campo è di tipo password; se un valore è già impostato mostra il segnaposto `••••••••` (`$configuredSecrets` contiene solo i nomi, mai i valori);
- **vuoto = invariato**: in `submit()` i segreti vuoti vengono tolti dallo stato prima di `EnvData::update()`, che aggiorna solo le chiavi ricevute. Per cambiare un segreto si scrive il valore nuovo.

Prima di questa correzione la pagina mostrava in chiaro token e password SMTP: chiunque avesse una sessione da super-admin aperta, o un'estensione del browser, poteva leggerli dal sorgente della pagina (laraxot/laravelpizza.com#617).

Test: `Modules/Xot/tests/Feature/EnvWidgetSecretsTest.php`.
