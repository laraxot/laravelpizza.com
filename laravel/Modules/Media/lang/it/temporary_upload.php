<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Caricamento temporaneo',
        'group' => 'Caricamento temporaneo',
        'icon' => 'media-temp-upload-animated',
        'sort' => 96,
    ],
    'label' => 'Caricamento temporaneo',
    'plural_label' => 'Caricamenti temporanei',
    'fields' => [
        'id' => [
            'label' => 'Id',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Caricato il',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'value' => [
            'label' => 'value',
        ],
        'file_name' => [
            'label' => 'File',
        ],
        'file_size' => [
            'label' => 'Dimensione',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'mime_type' => [
            'label' => 'Tipo',
        ],
        'session_id' => [
            'label' => 'Sessione',
        ],
        'user_id' => [
            'label' => 'Utente',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea caricamento temporaneo',
        ],
        'edit' => [
            'label' => 'Modifica caricamento temporaneo',
        ],
        'delete' => [
            'label' => 'Elimina caricamento temporaneo',
        ],
        'logout' => [
            'label' => 'logout',
        ],
        'createAnother' => [
            'label' => 'createAnother',
        ],
        'cancel' => [
            'label' => 'cancel',
        ],
        'profile' => [
            'label' => 'profile',
        ],
        'applyFilters' => [
            'label' => 'applyFilters',
        ],
        'resetFilters' => [
            'label' => 'resetFilters',
        ],
        'applyTableColumnManager' => [
            'label' => 'applyTableColumnManager',
        ],
        'openColumnManager' => [
            'label' => 'openColumnManager',
        ],
        'resetColumnManager' => [
            'label' => 'resetColumnManager',
        ],
    ],
    'model' => [
        'label' => 'caricamento temporaneo',
        'plural' => 'Caricamenti temporanei',
        'create' => 'Nuovo caricamento',
    ],
    'status_values' => [
        'uploading' => 'In caricamento',
        'completed' => 'Completato',
        'failed' => 'Fallito',
    ],
    'empty_state' => [
        'heading' => 'Nessun caricamento temporaneo',
        'description' => 'Compaiono quando qualcuno carica un file da un modulo e spariscono quando il file viene salvato o scade.',
    ],
];
