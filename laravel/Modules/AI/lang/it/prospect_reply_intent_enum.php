<?php

declare(strict_types=1);

return [
    'values' => [
        'unsubscribe' => [
            'label' => 'Non contattare più',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
            'description' => 'Chiede di non essere più contattato',
        ],
        'escalate' => [
            'label' => 'Serve una persona',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Tono legale o reclamo: risponde una persona',
        ],
        'not_interested' => [
            'label' => 'Non interessato',
            'color' => 'gray',
            'icon' => 'heroicon-o-hand-thumb-down',
            'description' => 'Un no chiaro',
        ],
        'out_of_office' => [
            'label' => 'Fuori ufficio',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'Risposta automatica di assenza',
        ],
        'interested' => [
            'label' => 'Interessato',
            'color' => 'success',
            'icon' => 'heroicon-o-hand-thumb-up',
            'description' => 'Vuole parlarne',
        ],
        'question' => [
            'label' => 'Domanda',
            'color' => 'info',
            'icon' => 'heroicon-o-question-mark-circle',
            'description' => 'Fa una domanda',
        ],
        'unknown' => [
            'label' => 'Da leggere',
            'color' => 'warning',
            'icon' => 'heroicon-o-eye',
            'description' => 'Nessuna regola certa: la legge una persona',
        ],
    ],
];
