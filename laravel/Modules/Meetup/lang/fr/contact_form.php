<?php

declare(strict_types=1);

// Modulo Contatti (Http/Livewire/ContactForm) e mail agli organizzatori.
return [
    'fields' => [
        'name' => 'Nom',
        'email' => 'E-mail',
        'message' => 'Message',
        'privacy' => 'consentement à la confidentialité',
    ],
    'privacy_html' => 'J\'ai lu la <a href=":url" class="underline text-red-700 dark:text-red-400" target="_blank" rel="noopener">politique de confidentialité</a> et j\'accepte que mes données servent uniquement à me répondre.',
    'submit' => 'Envoyer le message',
    'throttle' => 'Trop d\'envois rapprochés : réessayez dans :minutes minutes.',
    'sent' => [
        'title' => 'Message envoyé, merci !',
        'body' => 'Nous vous répondrons à l\'adresse e-mail indiquée.',
    ],
    'mail' => [
        'subject' => 'Nouveau message depuis le site : :name',
        'from' => 'De : :name <:email>',
        'language' => 'Langue du site : :locale',
    ],
];
