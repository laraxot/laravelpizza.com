<?php

declare(strict_types=1);

// Modulo Contatti (Http/Livewire/ContactForm) e mail agli organizzatori.
return [
    'fields' => [
        'name' => 'Name',
        'email' => 'E-Mail',
        'message' => 'Nachricht',
        'privacy' => 'Datenschutz-Einwilligung',
    ],
    'privacy_html' => 'Ich habe die <a href=":url" class="underline text-red-700 dark:text-red-400" target="_blank" rel="noopener">Datenschutzerklärung</a> gelesen und bin einverstanden, dass meine Daten nur zur Beantwortung meiner Nachricht verwendet werden.',
    'submit' => 'Nachricht senden',
    'throttle' => 'Zu viele Nachrichten in kurzer Zeit: Versuche es in :minutes Minuten erneut.',
    'sent' => [
        'title' => 'Nachricht gesendet, danke!',
        'body' => 'Wir antworten an die angegebene E-Mail-Adresse.',
    ],
    'mail' => [
        'subject' => 'Neue Nachricht von der Website: :name',
        'from' => 'Von: :name <:email>',
        'language' => 'Sprache der Website: :locale',
    ],
];
