<?php

declare(strict_types=1);

// Modulo sponsor (SponsorResource/Schemas/SponsorForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Sponsor',
        ],
        'contact' => [
            'heading' => 'Referente',
        ],
        'logo' => [
            'heading' => 'Logo',
        ],
        'visibility' => [
            'heading' => 'Visibilità',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'description' => [
            'label' => 'Descrizione',
            'helper_text' => 'Una o due frasi: chi sono e perché sostengono i meetup.',
        ],
        'contact_name' => [
            'label' => 'Nome del referente',
        ],
        'contact_email' => [
            'label' => 'Email del referente',
            'helper_text' => 'Visibile solo agli organizzatori.',
        ],
        'logo' => [
            'label' => 'Logo',
            'helper_text' => 'PNG o WebP con sfondo trasparente, orizzontale, massimo 2 MB.',
        ],
        'level' => [
            'label' => 'Livello',
            'helper_text' => 'Decide grandezza e ordine nella pagina dell\'evento.',
            'options' => [
                'platinum' => 'Platinum',
                'gold' => 'Oro',
                'silver' => 'Argento',
                'bronze' => 'Bronzo',
                'community' => 'Community',
            ],
        ],
        'order' => [
            'label' => 'Ordine',
            'helper_text' => 'Numero più basso = mostrato prima, a parità di livello.',
        ],
    ],
];
