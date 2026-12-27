<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Historique',
    'title' => 'Historique :record',
    'default_datetime_format' => 'd/m/Y, H:i:s',
    'table' => [
        'field' => 'Champ',
        'old' => 'Ancien',
        'new' => 'Nouveau',
        'restore' => 'Restaurer',
    ],
    'events' => [
        'updated' => 'Mis à jour',
        'created' => 'Créé',
        'deleted' => 'Effacé',
        'restored' => 'Restauré',
        'restore_successful' => 'Restauré avec succès',
        'restore_failed' => 'Échec de la restauration',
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
            'label' => 'Lot',
        ],
        'causer' => [
            'label' => 'Auteur',
        ],
        'causer_id' => [
            'label' => 'ID de l’auteur',
        ],
        'causer_type' => [
            'label' => 'Type d’auteur',
        ],
        'description' => [
            'label' => 'Description',
        ],
        'event' => [
            'label' => 'Événement',
        ],
        'log_name' => [
            'label' => 'Journal',
        ],
        'properties' => [
            'label' => 'Valeurs enregistrées',
        ],
        'subject' => [
            'label' => 'Enregistrement',
        ],
        'subject_id' => [
            'label' => 'ID d’enregistrement',
        ],
        'subject_type' => [
            'label' => 'Type d’enregistrement',
        ],
    ],
];
