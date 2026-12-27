<?php

declare(strict_types=1);

return [
    'actions' => [
        'activeLocale' => [
            'label' => 'Lingua',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
        'translate' => [
            'label' => 'Translate',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
    ],
    'fields' => [
        'title' => [
            'label' => 'Titolo',
            'placeholder' => 'Inserisci il titolo dell\'articolo',
            'help' => 'Il titolo deve essere descrittivo e accattivante',
        ],
        'content' => [
            'label' => 'Contenuto',
            'placeholder' => 'Scrivi il contenuto dell\'articolo',
            'help' => 'Utilizza l\'editor rich text per formattare il contenuto',
        ],
        'status' => [
            'label' => 'Stato',
            'placeholder' => 'Seleziona lo stato dell\'articolo',
            'help' => 'Lo stato determina la visibilità dell\'articolo',
        ],
        'content_blocks' => [
            'label' => 'Blocchi del contenuto',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'sidebar_blocks' => [
            'label' => 'Blocchi della barra laterale',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'footer_blocks' => [
            'label' => 'Blocchi del piè di pagina',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
    ],
];
