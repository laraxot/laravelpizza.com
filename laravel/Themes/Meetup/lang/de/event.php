<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Veranstaltung',
        'plural_label' => 'Veranstaltungen',
        'group' => 'Meetup',
        'icon' => 'heroicon-o-calendar',
        'sort' => 11,
    ],
    'label' => 'Veranstaltung',
    'plural_label' => 'Veranstaltungen',
    'fields' => [
        'date' => [
            'label' => 'Datum',
            'placeholder' => 'Datum auswählen',
            'tooltip' => 'Datum der Veranstaltung',
            'helper_text' => '',
            'description' => 'Das Datum, an dem die Veranstaltung stattfindet',
            'icon' => 'heroicon-o-calendar',
            'color' => 'primary',
        ],
        'time' => [
            'label' => 'Uhrzeit',
            'placeholder' => 'Uhrzeit eingeben',
            'tooltip' => 'Start- und Endzeit der Veranstaltung',
            'helper_text' => '',
            'description' => 'Das geplante Zeitfenster für die Veranstaltung',
            'icon' => 'heroicon-o-clock',
            'color' => 'primary',
        ],
        'location' => [
            'label' => 'Ort',
            'placeholder' => 'Ort suchen',
            'tooltip' => 'Adresse oder Veranstaltungsort',
            'helper_text' => '',
            'description' => 'Der physische oder virtuelle Ort der Veranstaltung',
            'icon' => 'heroicon-o-map-pin',
            'color' => 'primary',
        ],
        'about_this_event' => [
            'label' => 'Über diese Veranstaltung',
            'placeholder' => '',
            'tooltip' => 'Details und Beschreibung der Veranstaltung',
            'helper_text' => '',
            'description' => 'Vollständiger beschreibender Abschnitt für Veranstaltungsdetails',
            'icon' => 'heroicon-o-information-circle',
            'color' => 'info',
        ],
        'attendees' => [
            'label' => 'Teilnehmer',
            'placeholder' => '',
            'tooltip' => 'Liste der registrierten Teilnehmer',
            'helper_text' => '',
            'description' => 'Visualisierung der Anzahl und Profile der Teilnehmer',
            'icon' => 'heroicon-o-user-group',
            'color' => 'primary',
        ],
        'people_joined' => [
            'label' => ':count Person hat sich angemeldet|:count Personen haben sich angemeldet',
            'placeholder' => '',
            'tooltip' => 'Gesamtzahl der Personen, die ihre Teilnahme bestätigt haben',
            'helper_text' => '',
            'description' => 'Zähler der registrierten Benutzer für die Veranstaltung',
            'icon' => 'heroicon-o-check-circle',
            'color' => 'success',
        ],
        'topics' => [
            'label' => 'Behandelte Themen',
            'placeholder' => '',
            'tooltip' => 'Hauptthemen der Veranstaltung',
            'helper_text' => '',
            'description' => 'Liste der geplanten Themen oder Vorträge',
            'icon' => 'heroicon-o-hashtag',
            'color' => 'primary',
        ],
        'spots_available' => [
            'label' => 'Noch verfügbare Plätze',
            'placeholder' => '',
            'tooltip' => 'Anzahl der freien Plätze für die Registrierung',
            'helper_text' => '',
            'description' => 'Verbleibende Kapazität der Veranstaltung',
            'icon' => 'heroicon-o-user-plus',
            'color' => 'warning',
        ],
        'free_entry' => [
            'label' => 'Freier Eintritt',
            'placeholder' => '',
            'tooltip' => 'Gibt an, ob für die Veranstaltung kein Eintrittsgeld erhoben wird',
            'helper_text' => '',
            'description' => 'Informationen über die Kostenlosigkeit der Veranstaltung',
            'icon' => 'heroicon-o-ticket',
            'color' => 'success',
        ],
        'name' => [
            'label' => 'Name',
            'placeholder' => 'Ihr vollständiger Name',
            'tooltip' => 'Geben Sie Ihren vollständigen Namen ein',
            'helper_text' => '',
            'description' => 'Name des Teilnehmers der Veranstaltung',
            'icon' => 'heroicon-o-user',
            'color' => 'primary',
        ],
        'email' => [
            'label' => 'E-Mail',
            'placeholder' => 'ihre@email.de',
            'tooltip' => 'Geben Sie Ihre E-Mail-Adresse ein',
            'helper_text' => '',
            'description' => 'Kontakt-E-Mail für die Buchungsbestätigung',
            'icon' => 'heroicon-o-envelope',
            'color' => 'primary',
        ],
        'attendance_mode' => [
            'label' => 'Veranstaltungsart',
        ],
        'event_details' => [
            'label' => 'Veranstaltungsdetails',
        ],
        'organizer' => [
            'label' => 'Veranstaltet von',
        ],
        'registration_opens_at' => [
            'label' => 'Anmeldung geöffnet ab',
        ],
        'audience' => [
            'label' => 'Zielgruppe',
        ],
        'typical_age_range' => [
            'label' => 'Altersgruppe',
        ],
    ],
    'actions' => [
        'browse_events' => [
            'label' => 'Kommende Meetups entdecken',
        ],
        'share_event' => [
            'label' => 'Veranstaltung teilen',
            'placeholder' => 'Zum Teilen klicken',
            'tooltip' => 'Teilen Sie diese Veranstaltung in sozialen Medien oder über einen Link',
            'helper_text' => '',
            'description' => 'Startet den Prozess zum Teilen der Veranstaltung',
            'icon' => 'heroicon-o-share',
            'color' => 'primary',
        ],
        'view_map' => [
            'label' => 'Auf der Karte ansehen',
            'placeholder' => '',
            'tooltip' => 'Den Standort in Google Maps öffnen',
            'helper_text' => '',
            'description' => 'Zeigt die Koordinaten der Veranstaltung auf der interaktiven Karte an',
            'icon' => 'heroicon-o-map',
            'color' => 'primary',
        ],
        'rsvp_now' => [
            'label' => 'Jetzt beitreten',
            'placeholder' => '',
            'tooltip' => 'Buchen Sie Ihren Platz für die Veranstaltung',
            'helper_text' => '',
            'description' => 'Führt die formelle Registrierung für die Veranstaltung aus',
            'icon' => 'heroicon-o-hand-raised',
            'color' => 'success',
        ],
        'sign_in_to_rsvp' => [
            'label' => 'Anmelden, um beizutreten',
            'placeholder' => '',
            'tooltip' => 'Anmelden, um buchen zu können',
            'helper_text' => '',
            'description' => 'Leitet zur Login-Seite für die RSVP-Registrierung weiter',
            'icon' => 'heroicon-o-arrow-right-on-rectangle',
            'color' => 'primary',
        ],
        'back_to_events' => [
            'label' => 'Zurück zu den Veranstaltungen',
            'placeholder' => '',
            'tooltip' => 'Zurück zur vollständigen Liste der Veranstaltungen',
            'helper_text' => '',
            'description' => 'Navigiert zurück zur Haupt-Meetup-Seite',
            'icon' => 'heroicon-o-arrow-left',
            'color' => 'secondary',
        ],
        'confirm_booking' => [
            'label' => 'Buchung bestätigen',
            'placeholder' => '',
            'tooltip' => 'Bestätigen Sie Ihren Platz bei der Veranstaltung',
            'helper_text' => '',
            'description' => 'Schließt die Buchung der Veranstaltung ab',
            'icon' => 'heroicon-o-check',
            'color' => 'success',
        ],
        'cancel' => [
            'label' => 'Abbrechen',
            'placeholder' => '',
            'tooltip' => 'Abbrechen und diesen Dialog schließen',
            'helper_text' => '',
            'description' => 'Bricht den aktuellen Vorgang ab',
            'icon' => 'heroicon-o-x-mark',
            'color' => 'secondary',
        ],
    ],
    'status' => [
        'upcoming' => [
            'label' => 'Bevorstehend',
        ],
        'ongoing' => [
            'label' => 'Läuft gerade',
        ],
        'past' => [
            'label' => 'Vergangene Veranstaltung',
        ],
    ],
    'not_found' => [
        'label' => 'Veranstaltung nicht gefunden',
    ],
    'not_found_description' => [
        'label' => 'Entschuldigung, die gesuchte Veranstaltung existiert nicht oder wurde entfernt.',
    ],
    'messages' => [
        'no_registrations' => [
            'label' => 'Du hast dich noch für keine Veranstaltung angemeldet',
        ],
        'date_tba' => [
            'label' => 'Datum folgt',
        ],
        'spots_filling_fast' => [
            'label' => 'Plätze werden schnell belegt!',
            'description' => 'Warnung wenn die Kapazität der Veranstaltung fast erreicht ist',
        ],
        'no_events_found' => [
            'label' => 'Keine Veranstaltungen gefunden',
            'description' => 'Wird angezeigt wenn keine Veranstaltungen verfügbar sind',
        ],
        'check_back_later' => [
            'label' => 'Schauen Sie später für kommende Veranstaltungen vorbei.',
            'description' => 'Einladung zurückzukehren wenn mehr Veranstaltungen verfügbar sind',
        ],
        'location_tba' => [
            'label' => 'Ort noch nicht bekannt',
            'description' => 'Wird angezeigt wenn der Ort der Veranstaltung noch nicht bekannt ist',
        ],
        'no_one_joined_yet' => [
            'label' => 'Bisher keine bestätigten Teilnehmer',
        ],
        'be_the_first_to_join' => [
            'label' => 'Sie können als Erste oder Erster Ihren Platz reservieren.',
        ],
        'registration_open_soon' => [
            'label' => 'Online-Anmeldung demnächst verfügbar',
        ],
        'sold_out' => [
            'label' => 'Diese Veranstaltung ist ausgebucht.',
        ],
        'spots_available_regular' => [
            'label' => 'Es sind noch viele Plätze frei',
        ],
    ],
];
