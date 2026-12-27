<?php

declare(strict_types=1);

return [
    'sections' => [
        'empty' => [
            'label' => '',
            'heading' => '',
        ],
    ],
    'label' => 'Meetup Stats Overview',
    'plural_label' => 'Meetup Stats Overview (Plurale)',
    'navigation' => [
        'name' => 'Meetup Stats Overview',
        'plural' => 'Meetup Stats Overview',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Meetup Stats Overview',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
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
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Meetup Stats Overview',
        ],
        'edit' => [
            'label' => 'Modifica Meetup Stats Overview',
        ],
        'delete' => [
            'label' => 'Elimina Meetup Stats Overview',
        ],
    ],
    'stats' => [
        'registrations' => [
            'label' => 'Iscrizioni negli ultimi 30 giorni',
            'more' => ':count in più dei 30 giorni prima',
            'less' => ':count in meno dei 30 giorni prima',
        ],
        'free_seats' => [
            'label' => 'Posti liberi nei prossimi eventi',
            'description' => '{0} Nessun evento pubblicato in arrivo|{1} In :count evento pubblicato|[2,*] In :count eventi pubblicati',
        ],
        'next_event' => [
            'label' => 'Prossimo evento',
            'none' => 'Nessuno',
            'create' => 'Crea il prossimo meetup',
        ],
        'drafts' => [
            'label' => 'Bozze',
            'pending' => 'Da completare e pubblicare',
            'none' => 'Tutto pubblicato',
        ],
    ],
];
