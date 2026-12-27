<?php

declare(strict_types=1);

// Modulo relatore (PerformerResource/Schemas/PerformerForm), usato anche dal form evento.
return [
    'sections' => [
        'profile' => [
            'heading' => 'Profil',
        ],
        'links' => [
            'heading' => 'Liens',
        ],
        'photo' => [
            'heading' => 'Photo',
        ],
        'contact' => [
            'heading' => 'Contact privé',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Prénom et nom',
        ],
        'type' => [
            'label' => 'Rôle',
            'helper_text' => 'Comment la personne apparaît dans le programme.',
            'options' => [
                'speaker' => 'Intervenant',
                'host' => 'Animateur',
                'moderator' => 'Modérateur',
            ],
        ],
        'company' => [
            'label' => 'Entreprise',
            'placeholder' => 'Où travaille-t-il ?',
        ],
        'bio' => [
            'label' => 'Biographie',
            'helper_text' => 'Deux ou trois lignes sur qui elle est et de quoi elle parle (2 000 caractères max).',
        ],
        'github' => [
            'label' => 'GitHub',
            'helper_text' => 'Nom d\'utilisateur uniquement.',
        ],
        'twitter' => [
            'label' => 'X / Twitter',
            'helper_text' => 'Nom d\'utilisateur uniquement, sans @.',
        ],
        'photo' => [
            'label' => 'Photo',
            'helper_text' => 'JPG, PNG ou WebP, 2 Mo maximum. Idéalement carrée : elle est recadrée en cercle.',
        ],
        'email' => [
            'label' => 'E-mail',
            'helper_text' => 'Visible uniquement par les organisateurs.',
        ],
    ],
];
