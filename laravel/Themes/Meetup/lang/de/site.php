<?php

declare(strict_types=1);

/*
 * Texte des Designsystems „Ofen und Tomate“ (Story 7-10). Nur Fakten: Zahlen und Daten kommen aus der Datenbank.
 * @see Themes/Meetup/docs/design-system.md
 */
return [
    'theme' => [
        'toggle' => 'Dunkles Design',
    ],
    'next' => [
        'registered' => 'Du bist angemeldet',
        'label' => 'Nächstes Treffen',
        'save_seat' => 'Platz reservieren',
        'all_events' => 'Alle Events',
        'details' => 'Details ansehen',
        'spots_of' => '{1} :left freier Platz von :max|[0,*] :left freie Plätze von :max',
        'spots_short' => '{1} :count freier Platz|[0,*] :count freie Plätze',
        'free' => 'Kostenlos',
        'full' => 'Ausgebucht',
        'few_left' => '{1} Letzter Platz|[2,*] Letzte :count Plätze',
    ],
    'hero' => [
        'title' => 'Kostenlose Laravel-Meetups, mit Pizza.',
        'lead' => 'Technische Vorträge zu Laravel, Filament und Livewire, Fragen und ein gemeinsamer Abend.',
    ],
    'empty' => [
        'title' => 'Im Moment ist kein Treffen geplant',
        'text' => 'Das nächste kündigen wir hier an. Sieh dir inzwischen an, wie das letzte war, oder schlag einen Vortrag vor.',
        'last_label' => 'So war das letzte',
        'past_events' => 'Vergangene Events',
        'propose' => 'Vortrag vorschlagen',
    ],
    'upcoming' => [
        'title' => 'Demnächst',
    ],
    'evening' => [
        'title' => 'So läuft ein Laravel-Pizza-Abend',
        'steps' => [
            'arrive' => [
                'title' => 'Ankommen und Pizza',
                'text' => 'Hallo sagen, ein Stück nehmen und einen Platz finden.',
            ],
            'talks' => [
                'title' => 'Die Vorträge',
                'text' => 'Ein oder mehrere technische Vorträge zu Laravel, Filament und Livewire, mit echtem Code.',
            ],
            'questions' => [
                'title' => 'Fragen und Gespräche',
                'text' => 'Zeit für Fragen und zum Kennenlernen.',
            ],
        ],
        'note' => 'Du meldest dich kostenlos auf der Website an, bekommst die Bestätigung per E-Mail und kannst deinen Platz jederzeit freigeben.',
    ],
    'stats' => [
        'title' => 'Bisher',
        'meetups' => '{1} Treffen|[0,*] Treffen',
        'registrations' => '{1} Anmeldung|[0,*] Anmeldungen',
        'cities' => '{1} Stadt|[0,*] Städte',
    ],
    'propose' => [
        'title' => 'Schlag einen Vortrag vor oder richte ein Meetup aus',
        'text' => 'Wir suchen Vortragende und Räume. Schreib uns.',
        'cta' => 'Schreib uns',
    ],
    'cta' => [
        'title' => 'Reserviere deinen Platz beim nächsten Meetup',
        'text' => 'Es ist kostenlos. Du bekommst eine Bestätigung per E-Mail und kannst deinen Platz jederzeit freigeben.',
        'no_event_title' => 'Wir sehen uns beim nächsten Meetup',
        'no_event_text' => 'Leg ein Konto an: Sobald die Anmeldung öffnet, reservierst du deinen Platz mit einem Klick.',
        'create_account' => 'Konto anlegen',
    ],
    'card' => [
        'details' => 'Details',
    ],
    'event' => [
        'where' => 'Wo',
        'when' => 'Wann',
        'program' => 'Programm',
        'join_title' => 'Platz reservieren',
        'sticky_label' => 'Anmeldung zum Event',
        'organized_by' => 'Organisiert von :name',
        'map' => 'In Karten öffnen',
        'roles' => [
            'speaker' => 'Vortrag',
            'host' => 'Moderation',
            'moderator' => 'Diskussionsleitung',
        ],
    ],
    'about' => [
        'hero_title' => 'Über uns',
        'hero_lead' => 'Eine Community von Laravel-Entwicklerinnen und -Entwicklern, die sich persönlich trifft, mit Pizza im Mittelpunkt.',
        'story_title' => 'Unsere Idee',
        'story' => "Laravel Pizza Meetups beruht auf einer einfachen Idee: Man lernt besser, wenn man mit anderen spricht, die dieselben Werkzeuge nutzen.\n\nJedes Treffen hat einen oder mehrere technische Vorträge, Zeit für Fragen und Zeit zum Kennenlernen. Die Anmeldung auf der Website ist kostenlos, die Bestätigung kommt per E-Mail und den Platz kann man jederzeit freigeben.\n\nOb du gerade mit Laravel anfängst oder es seit Jahren nutzt: Du bist willkommen.",
        'values_title' => 'Was jedes Treffen leitet',
        'values' => [
            'community' => [
                'title' => 'Die Community zuerst',
                'text' => 'Ein offener Ort für alle: Einsteiger und Erfahrene am selben Tisch.',
            ],
            'learning' => [
                'title' => 'Gemeinsam lernen',
                'text' => 'Praktische Vorträge, echter Code und Fragen ohne Scheu.',
            ],
            'open_source' => [
                'title' => 'Open Source',
                'text' => 'Wir nutzen und unterstützen das Open-Source-Ökosystem von Laravel, Filament und Livewire.',
            ],
        ],
    ],
    'contact' => [
        'hero_title' => 'Kontakt',
        'hero_lead' => 'Eine Frage, ein Vortragsvorschlag oder ein Raum für ein Meetup: Schreib uns.',
        'general_label' => 'Fragen zu den Events',
        'partners_label' => 'Sponsoren und Räume',
        'form_title' => 'Schreib uns eine Nachricht',
    ],
    'register' => [
        'title' => 'Konto anlegen',
        'lead' => 'Damit reservierst du Plätze bei Meetups und findest deine Events wieder.',
        'benefits' => [
            'seat' => 'Plätze bei Treffen mit einem Klick reservieren.',
            'email' => 'Bestätigung und Erinnerung per E-Mail.',
            'free' => 'Kostenlos, und du kannst dein Konto jederzeit löschen.',
        ],
        'have_account' => 'Du hast schon ein Konto?',
    ],
    'login' => [
        'title' => 'Anmelden',
        'lead' => 'Um Plätze zu reservieren und deine Events zu sehen.',
        'no_account' => 'Noch kein Konto?',
    ],
];
