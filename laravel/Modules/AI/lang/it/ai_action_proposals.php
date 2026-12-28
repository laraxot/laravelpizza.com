<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'N.',
        ],
        'thread' => [
            'label' => 'Conversazione',
            'public_id' => [
                'label' => 'Conversazione',
            ],
        ],
        'type' => [
            'label' => 'Cosa propone',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'preview' => [
            'label' => 'Proposta',
        ],
        'payload' => [
            'label' => 'Dati della proposta',
        ],
        'result' => [
            'label' => 'Esito',
        ],
        'error' => [
            'label' => 'Errore',
        ],
        'confirmed_at' => [
            'label' => 'Confermata il',
        ],
        'executed_at' => [
            'label' => 'Eseguita il',
        ],
        'created_at' => [
            'label' => 'Proposta il',
        ],
        'updated_at' => [
            'label' => 'Aggiornata il',
        ],
    ],
    'actions' => [
        'confirm' => ['label' => 'Conferma'],
        'cancel' => ['label' => 'Annulla'],
        'create' => ['label' => 'Nuovo'],
        'edit' => ['label' => 'Modifica'],
        'delete' => ['label' => 'Elimina'],
        'view' => ['label' => 'Apri'],
        'layout' => ['label' => 'Cambia vista'],
    ],
];
