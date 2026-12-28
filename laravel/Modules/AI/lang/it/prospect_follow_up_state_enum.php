<?php

declare(strict_types=1);

return [
    'values' => [
        'due' => [
            'label' => 'Sollecito da fare',
            'color' => 'warning',
            'icon' => 'heroicon-o-bell-alert',
            'description' => 'Il sollecito è in scadenza',
        ],
        'your_turn' => [
            'label' => 'Tocca a noi',
            'color' => 'primary',
            'icon' => 'heroicon-o-chat-bubble-left-ellipsis',
            'description' => 'Ha risposto e aspetta noi',
        ],
        'waiting' => [
            'label' => 'In attesa',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'Prossimo sollecito non ancora dovuto',
        ],
        'booked' => [
            'label' => 'Incontro fissato',
            'color' => 'success',
            'icon' => 'heroicon-o-calendar-days',
            'description' => 'I solleciti si fermano',
        ],
        'not_started' => [
            'label' => 'Non contattato',
            'color' => 'gray',
            'icon' => 'heroicon-o-minus-circle',
            'description' => 'Nessun primo messaggio',
        ],
        'stopped' => [
            'label' => 'Fermo',
            'color' => 'danger',
            'icon' => 'heroicon-o-stop-circle',
            'description' => 'Nessun altro sollecito',
        ],
    ],
];
