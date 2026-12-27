<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Eventi',
        'plural_label' => 'Eventi',
        'group' => '', // niente gruppo: il pannello ha quattro voci (story 7-11)
        'icon' => 'heroicon-o-calendar',
        'sort' => 11,
    ],
    'label' => 'Eventi',
    'plural_label' => 'Eventi',
    'fields' => [
        'title' => [
            'label' => 'Titolo',
        ],
        'start_date' => [
            'label' => 'Inizio',
        ],
        'end_date' => [
            'label' => 'Fine',
        ],
        'location' => [
            'label' => 'Città o luogo',
        ],
        'venue' => [
            'name' => [
                'label' => 'Sede',
            ],
        ],
        'status' => [
            'label' => 'Pubblicazione',
        ],
        'event_status' => [
            'label' => 'Stato',
        ],
        'event_attendance_mode' => [
            'label' => 'Modalità',
        ],
        'attendees_count' => [
            'label' => 'Iscritti',
        ],
        'max_attendees' => [
            'label' => 'Posti',
        ],
        'in_language' => [
            'label' => 'Lingua',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'has_capacity' => [
            'label' => 'has_capacity',
        ],
        'timing' => [
            'label' => 'timing',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuovo evento',
            'tooltip' => 'Nuovo evento',
        ],
        'edit' => [
            'label' => 'Modifica',
            'tooltip' => 'Modifica',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina',
            'tooltip' => 'Elimina',
            'icon' => 'delete',
        ],
        'view' => [
            'label' => 'Apri',
            'tooltip' => 'Apri',
        ],
        'layout' => [
            'label' => 'Cambia vista',
            'tooltip' => 'Cambia vista (tabella o schede)',
            'icon' => 'layout',
        ],
    ],
    'no_events_found' => [
        'label' => 'Nessun evento trovato',
        'description' => 'Non ci sono eventi che corrispondono ai criteri di ricerca',
    ],
    'check_back_later' => [
        'label' => 'Torna a trovarci presto',
        'description' => 'Nuovi eventi saranno presto disponibili',
    ],
];
