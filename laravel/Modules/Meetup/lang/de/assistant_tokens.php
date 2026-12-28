<?php

declare(strict_types=1);

// Pagina "Collega un assistente AI" (Http/Livewire/AssistantTokens, livewire/assistant-tokens.blade.php).
return [
    'intro' => 'Mit einem persönlichen Token können Claude, Cursor und andere MCP-fähige Assistenten Meetups suchen und dich in deinem Namen anmelden, nach denselben Regeln wie die Website.',
    'server' => [
        'title' => 'Serveradresse',
        'help' => 'Füge in deinem Assistenten einen MCP-Server vom Typ HTTP mit dieser Adresse und dem Token als Header Authorization: Bearer hinzu.',
    ],
    'create' => [
        'title' => 'Neuer Token',
        'description' => 'Benenne den Token nach dem Assistenten oder Computer, auf dem du ihn nutzt: So weißt du, was du widerrufst.',
        'submit' => 'Token erstellen',
        'unverified' => 'Um einen Token zu erstellen, musst du zuerst deine E-Mail bestätigen.',
        'verify_link' => 'Bestätigungslink erneut senden',
    ],
    'fields' => [
        'name' => 'Name des Tokens',
    ],
    'placeholders' => [
        'name' => 'Z. B. Claude auf dem Laptop',
    ],
    'created' => [
        'title' => 'Token erstellt: Kopiere ihn jetzt',
        'warning' => 'Aus Sicherheitsgründen zeigen wir ihn nicht noch einmal. Wenn du ihn verlierst, widerrufe ihn und erstelle einen neuen.',
        'label' => 'Token für :name',
        'copy' => 'Token kopieren',
        'copied' => 'Kopiert',
        'config' => 'Beispielkonfiguration',
        'done' => 'Fertig, ich habe ihn kopiert',
    ],
    'list' => [
        'title' => 'Aktive Token',
        'empty' => 'Du hast noch keinen Token: Kein Assistent kann die Website in deinem Namen nutzen.',
        'created_at' => 'Erstellt am :date',
        'expires_at' => 'läuft am :date ab',
        'revoke' => 'Widerrufen',
        'revoke_confirm' => 'Diesen Token widerrufen? Der Assistent, der ihn nutzt, funktioniert sofort nicht mehr.',
        'revoked' => 'Token widerrufen.',
    ],
    'safety' => 'Behandle den Token wie ein Passwort: Wer ihn hat, kann dich anmelden und deine Anmeldungen stornieren. Der Assistent fragt vorher immer nach.',
    'back' => 'Zurück zu Profil bearbeiten',
    'link' => [
        'title' => 'KI-Assistenten',
        'description' => 'Verbinde Claude, Cursor oder einen anderen Assistenten mit deinem Konto, um Meetups zu suchen und dich anzumelden.',
        'action' => 'KI-Assistenten verbinden',
    ],
];
