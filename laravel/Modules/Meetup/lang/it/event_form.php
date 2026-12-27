<?php

declare(strict_types=1);

// Etichette del form evento (EventResource/Schemas/EventForm): stessi testi di event.php.
return [
    'sections' => [
        'details' => [
            'heading' => 'Contenuto',
        ],
        'people' => [
            'heading' => 'Relatori e sponsor',
        ],
        'when' => [
            'heading' => 'Quando',
        ],
        'where' => [
            'heading' => 'Dove',
        ],
        'publish' => [
            'heading' => 'Stato e posti',
        ],
        'Event Details' => [
            'label' => 'Dettagli dell\'evento',
            'heading' => 'Dettagli dell\'evento',
        ],
        'Speakers and sponsors' => [
            'label' => 'Relatori e sponsor',
            'heading' => 'Relatori e sponsor',
        ],
    ],
    'fields' => [
        'organizer_id' => [
            'label' => 'Organizzatore',
            'helper_text' => 'Chi gestisce l\'evento nel pannello: solo questa persona (e il super-admin) può vederlo e modificarlo. Se lo lasci vuoto, l\'evento è tuo.',
        ],
        'event_attendance_mode' => [
            'label' => 'Modalità',
            'placeholder' => '',
            'helper_text' => 'In presenza, online o mista: decide quali campi servono.',
            'description' => '',
            'tooltip' => '',
        ],
        'url' => [
            'label' => 'Link per partecipare online',
            'placeholder' => '',
            'helper_text' => 'Indirizzo della diretta o della stanza virtuale. Obbligatorio per un evento online.',
            'description' => '',
            'tooltip' => '',
        ],
        'event_status' => [
            'label' => 'Stato dell\'evento',
            'placeholder' => '',
            'helper_text' => 'Per i motori di ricerca: programmato, rinviato, spostato online, annullato.',
            'description' => '',
            'tooltip' => '',
        ],
        'in_language' => [
            'label' => 'Lingua',
            'placeholder' => '',
            'helper_text' => 'Lingua in cui si svolge l\'evento.',
            'description' => '',
            'tooltip' => '',
        ],
        'location_id' => [
            'label' => 'Sede',
            'placeholder' => '',
            'helper_text' => 'Facoltativa: scegli una sede salvata o creane una nuova.',
            'description' => '',
            'tooltip' => '',
        ],
        'performers' => [
            'label' => 'Relatori',
            'placeholder' => '',
            'helper_text' => 'Chi parla all\'evento.',
            'description' => '',
            'tooltip' => '',
        ],
        'sponsors' => [
            'label' => 'Sponsor',
            'placeholder' => '',
            'helper_text' => 'Chi sostiene l\'evento.',
            'description' => '',
            'tooltip' => '',
        ],
        'title' => [
            'label' => 'Titolo',
            'placeholder' => 'Es. Laravel 13 e Filament 5: cosa cambia',
            'helper_text' => 'Il nome dell\'evento, come lo vedranno i partecipanti.',
            'description' => '',
            'tooltip' => '',
        ],
        'description' => [
            'label' => 'Descrizione',
            'placeholder' => 'Di cosa si parla, a chi è rivolto, cosa portare…',
            'helper_text' => 'Testo libero mostrato nella pagina dell\'evento.',
            'description' => '',
            'tooltip' => '',
        ],
        'start_date' => [
            'label' => 'Inizio',
            'placeholder' => '',
            'helper_text' => 'Data e ora di inizio.',
            'description' => '',
            'tooltip' => '',
        ],
        'end_date' => [
            'label' => 'Fine',
            'placeholder' => '',
            'helper_text' => 'Data e ora di fine.',
            'description' => '',
            'tooltip' => '',
        ],
        'location' => [
            'label' => 'Città o luogo',
            'placeholder' => 'Es. Milano',
            'helper_text' => 'Mostrato nella scheda dell\'evento; obbligatorio se non scegli una sede salvata.',
            'description' => '',
            'tooltip' => '',
        ],
        'status' => [
            'label' => 'Pubblicazione',
            'placeholder' => '',
            'helper_text' => 'Solo gli eventi "Pubblicato" sono visibili sul sito.',
            'description' => '',
            'tooltip' => '',
            'options' => [
                'draft' => 'Bozza',
                'published' => 'Pubblicato',
                'cancelled' => 'Annullato',
                'pending' => 'In attesa di approvazione',
            ],
        ],
        'attendees_count' => [
            'label' => 'Iscritti',
            'placeholder' => '',
            'helper_text' => 'Calcolato automaticamente: non si modifica a mano.',
            'description' => '',
            'tooltip' => '',
        ],
        'max_attendees' => [
            'label' => 'Posti disponibili',
            'placeholder' => 'Es. 60',
            'helper_text' => 'Numero massimo di iscritti. Obbligatorio, almeno 1.',
            'description' => '',
            'tooltip' => '',
        ],
        'cover_image' => [
            'label' => 'Immagine di copertina',
            'placeholder' => '',
            'helper_text' => 'Facoltativa: appare in cima alla pagina dell\'evento.',
            'description' => '',
            'tooltip' => '',
        ],
    ],
];
