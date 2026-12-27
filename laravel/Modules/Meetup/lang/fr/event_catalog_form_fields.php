<?php

declare(strict_types=1);

// Campi comuni ai moduli di relatori, sponsor e sedi (Filament\Schemas\EventCatalogFormFields).
return [
    'fields' => [
        'website' => [
            'label' => 'Site web',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'placeholder' => 'https://linkedin.com/in/…',
        ],
        'events_count' => [
            'label' => 'Utilisé dans des événements',
            'helper_text' => 'Événements liés : modifier ces informations modifie aussi leurs pages.',
        ],
    ],
];
