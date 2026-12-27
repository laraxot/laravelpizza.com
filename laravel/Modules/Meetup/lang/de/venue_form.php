<?php

declare(strict_types=1);

// Modulo sede (VenueResource/Schemas/VenueForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Ort',
        ],
        'address' => [
            'heading' => 'Adresse',
        ],
        'map' => [
            'heading' => 'Karte',
            'description' => 'Koordinaten für Karte und Suchmaschinen: beide oder keine.',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
            'helper_text' => 'Der Name des Lokals oder Raums.',
        ],
        'capacity' => [
            'label' => 'Kapazität',
            'helper_text' => 'Maximale Personenzahl.',
        ],
        'phone' => [
            'label' => 'Telefon',
        ],
        'description' => [
            'label' => 'Anfahrt',
            'helper_text' => 'Stockwerk, Klingel, Parken, öffentliche Verkehrsmittel…',
        ],
        'address' => [
            'label' => 'Straße und Hausnummer',
            'placeholder' => 'Hauptstraße 1',
        ],
        'city' => [
            'label' => 'Stadt',
        ],
        'country' => [
            'label' => 'Land',
        ],
        'latitude' => [
            'label' => 'Breitengrad',
            'helper_text' => 'In Google Maps: Rechtsklick auf den Punkt, dann auf die Koordinaten klicken.',
        ],
        'longitude' => [
            'label' => 'Längengrad',
            'helper_text' => 'z. B. 9.1900',
        ],
    ],
];
