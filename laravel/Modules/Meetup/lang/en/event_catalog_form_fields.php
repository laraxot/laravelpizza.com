<?php

declare(strict_types=1);

// Campi comuni ai moduli di relatori, sponsor e sedi (Filament\Schemas\EventCatalogFormFields).
return [
    'fields' => [
        'website' => [
            'label' => 'Website',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'placeholder' => 'https://linkedin.com/in/…',
        ],
        'events_count' => [
            'label' => 'Used in events',
            'helper_text' => 'Linked events: changing these details changes their pages too.',
        ],
    ],
];
