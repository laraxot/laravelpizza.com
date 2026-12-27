<?php

declare(strict_types=1);

return [
    'field' => [
        'help' => [
            'title' => 'Gestión de direcciones',
            'description' => 'Puedes añadir varias direcciones. Con varias direcciones podrás especificar un nombre identificativo y designar una como principal.',
            'primary_note' => 'Solo una dirección puede establecerse como principal a la vez.',
        ],
    ],
    'fields' => [
        'administrative_area_level_2' => [
            'label' => 'Provincia',
        ],
        'administrative_area_level_3' => [
            'label' => 'Municipio',
        ],
        'locality' => [
            'label' => 'Localidad',
        ],
        'postal_code' => [
            'label' => 'Código postal',
        ],
        'route' => [
            'label' => 'Calle',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
    ],
];
