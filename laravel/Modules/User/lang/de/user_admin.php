<?php

declare(strict_types=1);

// Gestione utenti nel pannello: modulo utente e azioni Disattiva/Riattiva (docs/user-administration-security.md).
return [
    'person_description' => 'Wer diese Person ist. Der Anzeigename erscheint auf der Website und in den Panels.',
    'display_name' => 'Anzeigename',
    'display_name_help' => 'Optional. Bleibt das Feld beim Anlegen leer, wird die E-Mail-Adresse verwendet.',
    'signin' => 'Anmeldung',
    'signin_description' => 'Zugangsdaten für die Website und die Panels.',
    'email_help' => 'Muss eindeutig sein. Wird für die Anmeldung verwendet.',
    'password_create_help' => 'Vorläufiges Passwort: sicher übermitteln und um Änderung im Profil bitten. Mindestens 12 Zeichen mit Groß- und Kleinbuchstaben, Ziffern und Symbolen.',
    'password_edit_help' => 'Leer lassen, um das aktuelle Passwort zu behalten. Ein neues Passwort beendet offene Sitzungen.',
    'access' => 'Rollen',
    'access_description' => 'Rollen bestimmen, welche Panels geöffnet werden können. Nur ein Super-Admin kann die Rolle Super-Admin vergeben.',
    'status' => 'Status',
    'is_active_help' => 'Inaktive Benutzer können sich nicht anmelden, offene Sitzungen werden beendet.',
    'record' => 'Datensatz',
    'deactivate' => 'Deaktivieren',
    'deactivate_tooltip' => 'Entzieht den Zugang, ohne Daten zu löschen',
    'deactivate_heading' => 'Diesen Benutzer deaktivieren?',
    'deactivate_description' => 'Die Anmeldung ist nicht mehr möglich und offene Sitzungen werden beendet. Daten und Anmeldungen bleiben erhalten; eine Reaktivierung ist jederzeit möglich.',
    'deactivated' => 'Benutzer deaktiviert',
    'reactivate' => 'Reaktivieren',
    'reactivate_tooltip' => 'Gibt dem Benutzer den Zugang zurück',
    'reactivated' => 'Benutzer reaktiviert',
];
