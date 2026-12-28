<?php

declare(strict_types=1);

// Chat dell'assistente AI (components/ui/assistant.blade.php e resources/js/assistant.js).
return [
    'open' => 'Assistenten fragen',
    'title' => 'Laravel Pizza Assistent',
    'subtitle' => 'Finde ein Meetup und melde dich im Chat an',
    'close' => 'Assistenten schließen',
    'welcome' => 'Hallo! Ich kann Meetups suchen, dir zeigen, wofür du angemeldet bist, und dich anmelden (ich frage vorher immer nach).',
    'suggestions' => [
        'Welche Meetups kommen als Nächstes?',
        'Für welche Events bin ich angemeldet?',
        'Gibt es Meetups in Mailand?',
    ],
    'input_label' => 'Schreibe dem Assistenten eine Nachricht',
    'placeholder' => 'Stelle eine Frage…',
    'send' => 'Senden',
    'thinking' => 'Ich denke nach…',
    'waiting' => 'Warte auf deine Bestätigung.',
    'confirm_title' => 'Bestätigung erforderlich',
    'confirm' => 'Bestätigen',
    'cancel' => 'Abbrechen',
    'approved' => 'Bestätigt.',
    'refused' => 'Abgebrochen: Ich habe nichts geändert.',
    'error' => 'Etwas ist schiefgelaufen. Versuche es gleich noch einmal.',
    'unavailable' => 'Der Assistent ist gerade nicht verfügbar.',
    'throttled' => 'Zu viele Nachrichten in kurzer Zeit: Versuche es in einer Minute erneut.',
    'spots' => ':count freie Plätze',
    'full' => 'Ausgebucht',
    'registered' => 'Du bist angemeldet',
    'privacy' => 'Die Antworten stammen von einem KI-Modell und können Fehler enthalten. Gib keine persönlichen Daten ein.',
];
