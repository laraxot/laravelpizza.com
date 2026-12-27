<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Iscritti',
        'group' => '', // niente gruppo: il pannello ha quattro voci (story 7-11)
        'icon' => 'heroicon-o-users',
        'sort' => 15,
    ],
    'label' => 'Iscrizione',
    'plural_label' => 'Iscritti',
    'fields' => [
        'user' => [
            'name' => [
                'label' => 'Nome',
                'placeholder' => '',
                'helper_text' => '',
                'description' => '',
                'tooltip' => '',
            ],
            'email' => [
                'label' => 'Email',
                'placeholder' => '',
                'helper_text' => '',
                'description' => '',
                'tooltip' => '',
            ],
        ],
        'status' => [
            'label' => 'Stato',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
            'tooltip' => '',
            'options' => [
                'attending' => 'Iscritto',
                'cancelled' => 'Annullata',
            ],
        ],
        'created_at' => [
            'label' => 'Iscritto il',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
            'tooltip' => '',
        ],
    ],
    'actions' => [
        'export_csv' => [
            'label' => 'Scarica CSV',
            'tooltip' => 'Elenco degli iscritti per Excel',
        ],
        'cancel_registration' => [
            'label' => 'Annulla iscrizione',
            'tooltip' => 'Annulla iscrizione',
            'modal_heading' => 'Annullare questa iscrizione?',
            'modal_description' => 'Il posto torna disponibile. La persona non riceve un avviso automatico.',
            'notification' => 'Iscrizione annullata',
        ],
        'reorderRecords' => [
            'tooltip' => 'reorderRecords',
            'icon' => 'reorderRecords',
            'label' => 'reorderRecords',
        ],
        'resetColumnManager' => [
            'tooltip' => 'resetColumnManager',
            'icon' => 'resetColumnManager',
            'label' => 'resetColumnManager',
        ],
    ],
    // Avvisi all'organizzatore nella campanella del pannello (NotifyOrganizerOfRegistrationAction).
    'organizer_notifications' => [
        'first' => ['title' => 'Prima iscrizione', 'body' => '«:title» ha il suo primo iscritto.'],
        'almost_full' => ['title' => 'Evento quasi pieno', 'body' => '«:title»: :count iscritti su :max posti.'],
        'full' => ['title' => 'Evento pieno', 'body' => '«:title» ha esaurito i :max posti.'],
        'view' => 'Apri l\'evento',
    ],
];
