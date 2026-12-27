<?php

declare(strict_types=1);

// Modulo sede (VenueResource/Schemas/VenueForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Sede',
        ],
        'address' => [
            'heading' => 'Indirizzo',
        ],
        'map' => [
            'heading' => 'Mappa',
            'description' => 'Coordinate per la mappa e i motori di ricerca: entrambe o nessuna.',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'helper_text' => 'Il nome del locale o della sala.',
        ],
        'capacity' => [
            'label' => 'Capienza',
            'helper_text' => 'Quante persone ci stanno al massimo.',
        ],
        'phone' => [
            'label' => 'Telefono',
        ],
        'description' => [
            'label' => 'Come arrivare',
            'helper_text' => 'Piano, citofono, parcheggi, mezzi pubblici…',
        ],
        'address' => [
            'label' => 'Via e numero',
            'placeholder' => 'Via Roma 1',
        ],
        'city' => [
            'label' => 'Città',
        ],
        'country' => [
            'label' => 'Paese',
        ],
        'latitude' => [
            'label' => 'Latitudine',
            'helper_text' => 'Da Google Maps: tasto destro sul punto, poi clic sulle coordinate.',
        ],
        'longitude' => [
            'label' => 'Longitudine',
            'helper_text' => 'Es. 9.1900',
        ],
    ],
];
