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
            'label' => 'In Events verwendet',
            'helper_text' => 'Verknüpfte Events: Änderungen erscheinen auch auf ihren Seiten.',
        ],
    ],
];
