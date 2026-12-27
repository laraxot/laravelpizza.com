<?php

declare(strict_types=1);

// Modulo sede (VenueResource/Schemas/VenueForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Venue',
        ],
        'address' => [
            'heading' => 'Address',
        ],
        'map' => [
            'heading' => 'Map',
            'description' => 'Coordinates for the map and search engines: both or neither.',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
            'helper_text' => 'The name of the place or room.',
        ],
        'capacity' => [
            'label' => 'Capacity',
            'helper_text' => 'The maximum number of people.',
        ],
        'phone' => [
            'label' => 'Phone',
        ],
        'description' => [
            'label' => 'How to get there',
            'helper_text' => 'Floor, buzzer, parking, public transport…',
        ],
        'address' => [
            'label' => 'Street and number',
            'placeholder' => '1 Main Street',
        ],
        'city' => [
            'label' => 'City',
        ],
        'country' => [
            'label' => 'Country',
        ],
        'latitude' => [
            'label' => 'Latitude',
            'helper_text' => 'From Google Maps: right-click the spot, then click the coordinates.',
        ],
        'longitude' => [
            'label' => 'Longitude',
            'helper_text' => 'E.g. 9.1900',
        ],
    ],
];
