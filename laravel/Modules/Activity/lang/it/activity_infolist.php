<?php

declare(strict_types=1);

return [
    'fields' => [
        'description' => [
            'label' => 'Descrizione',
        ],
        'event' => [
            'label' => 'Evento',
        ],
        'log_name' => [
            'label' => 'Registro',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'subject_type' => [
            'label' => 'Tipo di record',
        ],
        'subject_id' => [
            'label' => 'ID record',
        ],
        'causer_type' => [
            'label' => 'Tipo di autore',
        ],
        'causer_id' => [
            'label' => 'ID autore',
        ],
        'batch_uuid' => [
            'label' => 'Lotto',
        ],
        'properties' => [
            'label' => 'Valori registrati',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Evento',
        ],
        'subject_section' => [
            'heading' => 'Record e autore',
        ],
    ],
];
