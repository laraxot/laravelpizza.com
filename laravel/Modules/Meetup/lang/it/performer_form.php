<?php

declare(strict_types=1);

// Modulo relatore (PerformerResource/Schemas/PerformerForm), usato anche dal form evento.
return [
    'sections' => [
        'profile' => [
            'heading' => 'Profilo',
        ],
        'links' => [
            'heading' => 'Link',
        ],
        'photo' => [
            'heading' => 'Foto',
        ],
        'contact' => [
            'heading' => 'Contatto riservato',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome e cognome',
        ],
        'type' => [
            'label' => 'Ruolo',
            'helper_text' => 'Come compare nel programma dell\'evento.',
            'options' => [
                'speaker' => 'Relatore',
                'host' => 'Presentatore',
                'moderator' => 'Moderatore',
            ],
        ],
        'company' => [
            'label' => 'Azienda',
            'placeholder' => 'Dove lavora',
        ],
        'bio' => [
            'label' => 'Biografia',
            'helper_text' => 'Due o tre righe su chi è e di cosa parla (max 2.000 caratteri).',
        ],
        'github' => [
            'label' => 'GitHub',
            'helper_text' => 'Solo il nome utente.',
        ],
        'twitter' => [
            'label' => 'X / Twitter',
            'helper_text' => 'Solo il nome utente, senza @.',
        ],
        'photo' => [
            'label' => 'Foto',
            'helper_text' => 'JPG, PNG o WebP, massimo 2 MB. Meglio quadrata: viene ritagliata in un cerchio.',
        ],
        'email' => [
            'label' => 'Email',
            'helper_text' => 'Visibile solo agli organizzatori.',
        ],
    ],
];
