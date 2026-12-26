<?php

declare(strict_types=1);

return [
    'layout' => [
        'privacy' => [
            'label' => 'Privacy',
        ],
        'legal_notes' => [
            'label' => 'Note legali',
        ],
        'accessibility' => [
            'label' => 'Dichiarazione di accessibilità',
        ],
        'support' => [
            'title' => 'Assistenza',
        ],
        'guide' => [
            'label' => 'Guida',
        ],
        'agid_compliance' => [
            'message' => 'Conforme alle linee guida AGID per i servizi digitali della Pubblica Amministrazione',
        ],
    ],
    'register' => [
        // Vantaggi accanto al modulo di registrazione (prima in gdpr::register, tolti dal modulo condiviso)
        'benefits' => [
            'heading' => 'Perché registrarsi',
            'community' => ['title' => 'Entra nella community', 'cta' => 'Iscrizione gratuita a tutti i meetup'],
            'tutorials' => ['title' => 'Talk e workshop', 'cta' => 'Impara da chi usa Laravel ogni giorno'],
            'networking' => ['title' => 'Networking', 'cta' => 'Conosci altri sviluppatori davanti a una pizza'],
        ],
        'toggle_password' => [
            'label' => 'Mostra o nascondi la password',
        ],
        'required' => [
            'label' => 'Obbligatorio',
        ],
    ],
    'logout' => [
        'in_progress' => 'Disconnessione in corso…',
        'goodbye' => [
            'message' => 'Arrivederci',
        ],
    ],
    'password' => [
        'reset' => [
            'title' => 'Scegli una nuova password',
            'label' => 'Reimposta la password',
            'subtitle' => 'Almeno :min caratteri, con maiuscole, minuscole, un numero e un simbolo. Dopo il salvataggio entri subito nel sito.',
            'email' => 'Email',
            'password' => 'Nuova password',
            'password_confirmation' => 'Ripeti la nuova password',
            'submit' => 'Salva la password',
        ],
        'email' => [
            'label' => 'Indirizzo email',
        ],
        'confirm_field' => [
            'label' => 'Conferma password',
        ],
        'confirm' => [
            'title' => 'Conferma la password',
            'message' => 'Conferma la tua password prima di continuare',
            'label' => 'Conferma password',
            'subtitle' => 'È una zona protetta: per continuare scrivi di nuovo la tua password.',
            'password' => 'Password',
            'forgot' => 'Password dimenticata?',
            'submit' => 'Conferma',
        ],
        'forgot' => [
            'label' => 'Hai dimenticato la password?',
        ],
        'send_link' => [
            'label' => 'Invia il link per reimpostare la password',
        ],
        'or' => [
            'label' => 'Oppure',
        ],
        'back_to_login' => [
            'label' => 'torna al login',
        ],
        'request' => [
            'title' => 'Password dimenticata?',
            'subtitle' => 'Scrivi l\'email del tuo account: ti mandiamo un link per sceglierne una nuova.',
            'email' => 'Email',
            'submit' => 'Inviami il link',
            'back_to_login' => 'Torna all\'accesso',
        ],
    ],
    'sections' => [
        'verify' => [
            'title' => 'Verifica il tuo indirizzo email',
        ],
    ],
    'verify' => [
        'or' => [
            'label' => 'Oppure',
        ],
        'sign_out' => [
            'label' => 'esci',
        ],
        'resent' => 'Ti abbiamo mandato un nuovo link di conferma.',
        'instructions' => [
            'message' => 'Prima di procedere, controlla la tua email per trovare il link di verifica. Se non hai ricevuto l\'email,',
        ],
        'request_another' => [
            'label' => 'clicca qui per richiederne un altro',
        ],
        'title' => 'Controlla la tua email',
        'subtitle' => 'Ti abbiamo mandato un link per confermare l\'indirizzo email. Aprilo per completare la registrazione.',
        'resend' => 'Non è arrivata? Mandamene un\'altra',
        'logout' => 'Esci',
    ],
    'login' => [
        'page_title' => 'Accedi',
        'title' => 'Bentornato su Laravel Pizza Meetups!',
        'subtitle' => 'Accedi per iscriverti ai meetup e gestire le tue prenotazioni.',
    ],
];
