<?php

declare(strict_types=1);

return [
    'label' => 'Proposta di azione AI',
    'plural_label' => 'Proposte di azione AI',
    'navigation_group' => 'Assistente AI',
    'fields' => [
        'section' => [
            'label' => 'Dettagli proposta',
        ],
        'thread' => [
            'label' => 'Conversazione',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'preview' => [
            'label' => 'Anteprima',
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
    ],
    'statuses' => [
        'pending' => 'In attesa',
        'cancelled' => 'Rifiutata',
        'confirmed' => 'Confermata',
        'executed' => 'Eseguita',
        'failed' => 'Fallita',
    ],
    'actions' => [
        'confirm' => 'Conferma',
        'cancel' => 'Rifiuta',
        'confirm_heading' => 'Confermare la proposta?',
        'confirm_description' => 'L\'azione proposta dall\'AI verrà eseguita subito e non si può annullare. Controlla anteprima e fonti prima di confermare.',
        'cancel_heading' => 'Rifiutare la proposta?',
        'cancel_description' => 'Non verrà eseguito nulla. Potrai decidere tu a mano.',
        'confirmed' => 'Proposta eseguita',
        'failed' => 'La proposta non è stata eseguita',
        'rejected' => 'Proposta rifiutata',
    ],
    'details' => [
        'sources' => 'Fonti consultate',
        'explanation' => 'Spiegazione',
    ],
];
