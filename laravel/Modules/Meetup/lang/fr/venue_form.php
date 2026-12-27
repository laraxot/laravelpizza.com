<?php

declare(strict_types=1);

// Modulo sede (VenueResource/Schemas/VenueForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Lieu',
        ],
        'address' => [
            'heading' => 'Adresse',
        ],
        'map' => [
            'heading' => 'Carte',
            'description' => 'Coordonnées pour la carte et les moteurs de recherche : les deux ou aucune.',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nom',
            'helper_text' => 'Le nom de l\'établissement ou de la salle.',
        ],
        'capacity' => [
            'label' => 'Capacité',
            'helper_text' => 'Nombre maximal de personnes.',
        ],
        'phone' => [
            'label' => 'Téléphone',
        ],
        'description' => [
            'label' => 'Comment s\'y rendre',
            'helper_text' => 'Étage, interphone, parking, transports en commun…',
        ],
        'address' => [
            'label' => 'Rue et numéro',
            'placeholder' => '1 rue de la Paix',
        ],
        'city' => [
            'label' => 'Ville',
        ],
        'country' => [
            'label' => 'Pays',
        ],
        'latitude' => [
            'label' => 'Latitude',
            'helper_text' => 'Dans Google Maps : clic droit sur le point, puis clic sur les coordonnées.',
        ],
        'longitude' => [
            'label' => 'Longitude',
            'helper_text' => 'Ex. 9.1900',
        ],
    ],
];
