<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Historial',
    'title' => 'Historial :record',
    'default_datetime_format' => 'd/m/Y, H:i:s',
    'table' => [
        'field' => 'Campo',
        'old' => 'Anterior',
        'new' => 'Nuevo',
        'restore' => 'Restaurar',
    ],
    'events' => [
        'updated' => 'Actualizado',
        'created' => 'Creado',
        'deleted' => 'Eliminado',
        'restored' => 'Restaurado',
        'restore_successful' => 'Restauración exitosa',
        'restore_failed' => 'Restauración fallida',
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'fields' => [
        'batch_uuid' => [
            'label' => 'Lote',
        ],
        'causer' => [
            'label' => 'Autor',
        ],
        'causer_id' => [
            'label' => 'ID de autor',
        ],
        'causer_type' => [
            'label' => 'Tipo de autor',
        ],
        'description' => [
            'label' => 'Descripción',
        ],
        'event' => [
            'label' => 'Evento',
        ],
        'log_name' => [
            'label' => 'Registro',
        ],
        'properties' => [
            'label' => 'Valores registrados',
        ],
        'subject' => [
            'label' => 'Registro',
        ],
        'subject_id' => [
            'label' => 'ID de registro',
        ],
        'subject_type' => [
            'label' => 'Tipo de registro',
        ],
    ],
];
