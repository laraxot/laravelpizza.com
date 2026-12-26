<?php

declare(strict_types=1);

return [
    'layout' => [
        'privacy' => [
            'label' => 'Datenschutz',
        ],
        'legal_notes' => [
            'label' => 'Rechtliche Hinweise',
        ],
        'accessibility' => [
            'label' => 'Barrierefreiheitserklärung',
        ],
        'support' => [
            'title' => 'Support',
        ],
        'guide' => [
            'label' => 'Anleitung',
        ],
        'agid_compliance' => [
            'message' => 'Konform mit den AGID-Richtlinien für digitale Dienste der öffentlichen Verwaltung',
        ],
    ],
    'register' => [
        // Vantaggi accanto al modulo di registrazione (prima in gdpr::register, tolti dal modulo condiviso)
        'benefits' => [
            'heading' => 'Warum registrieren',
            'community' => ['title' => 'Werde Teil der Community', 'cta' => 'Kostenlose Anmeldung zu allen Meetups'],
            'tutorials' => ['title' => 'Talks und Workshops', 'cta' => 'Lerne von Leuten, die täglich mit Laravel arbeiten'],
            'networking' => ['title' => 'Networking', 'cta' => 'Triff andere Entwickler bei einer Pizza'],
        ],
        'toggle_password' => [
            'label' => 'Passwortsichtbarkeit umschalten',
        ],
        'required' => [
            'label' => 'Pflichtfeld',
        ],
    ],
    'logout' => [
        'in_progress' => 'Abmeldung läuft…',
        'goodbye' => [
            'message' => 'Auf Wiedersehen',
        ],
    ],
    'password' => [
        'reset' => [
            'title' => 'Neues Passwort wählen',
            'label' => 'Passwort zurücksetzen',
            'subtitle' => 'Mindestens :min Zeichen, mit Groß- und Kleinbuchstaben, einer Zahl und einem Sonderzeichen. Nach dem Speichern bist du direkt angemeldet.',
            'email' => 'E-Mail',
            'password' => 'Neues Passwort',
            'password_confirmation' => 'Neues Passwort wiederholen',
            'submit' => 'Passwort speichern',
        ],
        'email' => [
            'label' => 'E-Mail-Adresse',
        ],
        'confirm_field' => [
            'label' => 'Passwort bestätigen',
        ],
        'confirm' => [
            'title' => 'Passwort bestätigen',
            'message' => 'Bitte bestätigen Sie Ihr Passwort, bevor Sie fortfahren',
            'label' => 'Passwort bestätigen',
            'subtitle' => 'Geschützter Bereich: Gib dein Passwort erneut ein, um fortzufahren.',
            'password' => 'Passwort',
            'forgot' => 'Passwort vergessen?',
            'submit' => 'Bestätigen',
        ],
        'forgot' => [
            'label' => 'Passwort vergessen?',
        ],
        'send_link' => [
            'label' => 'Link zum Zurücksetzen des Passworts senden',
        ],
        'or' => [
            'label' => 'Oder',
        ],
        'back_to_login' => [
            'label' => 'zurück zur Anmeldung',
        ],
        'request' => [
            'title' => 'Passwort vergessen?',
            'subtitle' => 'Gib die E-Mail-Adresse deines Kontos ein. Wir senden dir einen Link für ein neues Passwort.',
            'email' => 'E-Mail',
            'submit' => 'Link senden',
            'back_to_login' => 'Zurück zur Anmeldung',
        ],
    ],
    'sections' => [
        'verify' => [
            'title' => 'Bestätigen Sie Ihre E-Mail-Adresse',
        ],
    ],
    'verify' => [
        'or' => [
            'label' => 'Oder',
        ],
        'sign_out' => [
            'label' => 'abmelden',
        ],
        'resent' => 'Wir haben dir einen neuen Bestätigungslink gesendet.',
        'instructions' => [
            'message' => 'Bevor Sie fortfahren, prüfen Sie bitte Ihre E-Mails auf den Bestätigungslink. Wenn Sie die E-Mail nicht erhalten haben,',
        ],
        'request_another' => [
            'label' => 'klicken Sie hier, um einen neuen anzufordern',
        ],
        'title' => 'Prüfe deine E-Mails',
        'subtitle' => 'Wir haben dir einen Link zur Bestätigung deiner E-Mail-Adresse gesendet.',
        'resend' => 'Nichts angekommen? Neuen Link senden',
        'logout' => 'Abmelden',
    ],
    'login' => [
        'page_title' => 'Anmelden',
        'title' => 'Willkommen zurück bei Laravel Pizza Meetups!',
        'subtitle' => 'Melde dich an, um an Meetups teilzunehmen und deine Anmeldungen zu verwalten.',
    ],
];
