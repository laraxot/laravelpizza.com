<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Événements',
        'group' => '', // niente gruppo: il pannello ha quattro voci (story 7-11)
        'icon' => 'heroicon-o-calendar',
        'sort' => 11,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'fields' => [
    ],
    'actions' => [
    ],
    // Back office (story 7-11): tab della lista, azioni della modifica, stato vuoto.
    'tabs' => [
        'upcoming' => 'À venir',
        'drafts' => 'Brouillons',
        'past' => 'Passés',
        'all' => 'Tous',
        'details' => 'Détails',
    ],
    'admin_actions' => [
        'view_public' => ['label' => 'Voir sur le site'],
        'replicate' => [
            'label' => 'Dupliquer',
            'modal_heading' => 'Dupliquer l\'événement ?',
            'modal_description' => 'La copie commence en brouillon, sans inscrits, avec les mêmes intervenants et sponsors.',
            'title_prefix' => 'Copie de',
        ],
    ],
    'empty_state' => [
        'heading' => 'Aucun événement',
        'description' => 'Créez le prochain meetup.',
    ],
    // Registro attività (DeleteEventAction)
    'activity' => [
        'deleted' => 'Événement supprimé',
    ],
];
