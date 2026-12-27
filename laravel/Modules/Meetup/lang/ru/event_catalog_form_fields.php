<?php

declare(strict_types=1);

// Campi comuni ai moduli di relatori, sponsor e sedi (Filament\Schemas\EventCatalogFormFields).
return [
    'fields' => [
        'website' => [
            'label' => 'Сайт',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'placeholder' => 'https://linkedin.com/in/…',
        ],
        'events_count' => [
            'label' => 'Используется в событиях',
            'helper_text' => 'Связанные события: изменения отразятся и на их страницах.',
        ],
    ],
];
