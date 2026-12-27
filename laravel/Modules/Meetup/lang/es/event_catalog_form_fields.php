<?php

declare(strict_types=1);

// Campi comuni ai moduli di relatori, sponsor e sedi (Filament\Schemas\EventCatalogFormFields).
return [
    'fields' => [
        'website' => [
            'label' => 'Sitio web',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'placeholder' => 'https://linkedin.com/in/…',
        ],
        'events_count' => [
            'label' => 'Usado en eventos',
            'helper_text' => 'Eventos vinculados: si cambias estos datos, cambian también sus páginas.',
        ],
    ],
];
