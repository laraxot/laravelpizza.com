<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Histórico',
    'title' => 'Histórico :record',
    'default_datetime_format' => 'd/m/Y H:i:s',
    'table' => [
        'field' => 'Campo',
        'old' => 'Antes',
        'new' => 'Depois',
        'restore' => 'Restaurado',
    ],
    'events' => [
        'updated' => 'Atualizado',
        'created' => 'Criado',
        'deleted' => 'Excluído',
        'restored' => 'Restaurado',
        'restore_successful' => 'Restaurado com sucesso',
        'restore_failed' => 'Falha na restauração',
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
            'label' => 'ID do autor',
        ],
        'causer_type' => [
            'label' => 'Tipo de autor',
        ],
        'description' => [
            'label' => 'Descrição',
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
            'label' => 'ID do registro',
        ],
        'subject_type' => [
            'label' => 'Tipo de registro',
        ],
    ],
];
