<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Da confermare',
        'label' => 'Proposte dell\'AI',
        'sort' => 10,
        'icon' => 'heroicon-o-sparkles',
    ],
    'label' => 'Proposta dell\'AI',
    'plural_label' => 'Proposte dell\'AI',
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
        'confirm' => [
            'label' => 'Conferma',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
        'create' => [
            'label' => 'Nuovo',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Scegli colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
        'createAnother' => [
            'label' => 'Crea ancora',
        ],
        'back' => [
            'label' => 'Indietro',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
        'reorderRecords' => [
            'label' => 'Riordina',
        ],
    ],
];
