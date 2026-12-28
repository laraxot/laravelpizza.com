<?php

declare(strict_types=1);

return [
    'actions' => [
        'register' => 'Platz reservieren',
        'login_to_register' => 'Zum Anmelden einloggen',
        'unregister' => 'Anmeldung stornieren',
        'loading' => 'Einen Moment…',
    ],
    'state' => [
        'registered' => 'Du bist für dieses Event angemeldet.',
        'full' => 'Ausgebucht: Das Event hat die maximale Teilnehmerzahl erreicht.',
        'spots_left' => '{0} Kein Platz frei|{1} Noch :count Platz frei|[2,*] Noch :count Plätze frei',
    ],
    'messages' => [
        'registered_new_account' => 'Konto erstellt und Anmeldung bestätigt! Wir haben dir die Zusammenfassung und den Link zur Bestätigung deiner E-Mail geschickt.',
        'registered' => 'Anmeldung bestätigt! Wir haben dir eine Zusammenfassung per E-Mail geschickt.',
        'unregistered' => 'Anmeldung storniert.',
        'full' => 'Das Event ist leider ausgebucht.',
        'already_registered' => 'Du bist bereits für dieses Event angemeldet.',
        'not_registered' => 'Du bist nicht für dieses Event angemeldet.',
        'started' => 'Das Event hat bereits begonnen: Die Anmeldung ist geschlossen.',
        'closed' => 'Die Anmeldung für dieses Event ist nicht geöffnet.',
    ],
    'signup' => [
        'intro' => 'E-Mail und Passwort genügen: Wenn du noch kein Konto hast, legen wir es jetzt an.',
        'email' => 'E-Mail',
        'password' => 'Passwort',
        'password_hint' => 'Für ein neues Konto: mindestens :min Zeichen mit Groß- und Kleinbuchstaben, einer Zahl und einem Symbol.',
        'consents' => 'Ich akzeptiere die :privacy und die :terms.',
        'privacy' => 'Datenschutzerklärung',
        'terms' => 'Nutzungsbedingungen',
        'consents_required' => 'Um das Konto anzulegen, musst du die Datenschutzerklärung und die Nutzungsbedingungen akzeptieren.',
        'email_taken' => 'Zu dieser E-Mail gibt es bereits ein Konto und das Passwort stimmt nicht. Versuche es erneut oder logge dich ein.',
        'have_account' => 'Du hast schon ein Konto?',
        'login' => 'Einloggen',
        'throttle' => 'Zu viele Versuche. Versuche es in :seconds Sekunden erneut.',
    ],
    'mail' => [
        'subject' => 'Anmeldung bestätigt: :title',
        'greeting' => 'Hallo!',
        'intro' => 'Deine Anmeldung zu ":title" ist bestätigt.',
        'date' => 'Wann: :date',
        'venue' => 'Wo: :venue',
        'action' => 'Event ansehen',
    ],
    'reminder' => [
        'subject' => 'Morgen: :title',
        'intro' => 'Zur Erinnerung: Morgen findet ":title" statt. Wir freuen uns auf dich!',
        'cant_come' => 'Du kannst doch nicht kommen? Storniere die Anmeldung auf der Event-Seite: Der Platz geht an jemand anderen.',
    ],
    'add_to_calendar' => 'Zum Kalender hinzufügen',
];
