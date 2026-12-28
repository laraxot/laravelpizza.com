<?php

declare(strict_types=1);

return [
    'delete' => [
        'heading' => [
            'title' => 'Suppression du compte',
            'help' => 'Droit à l\'effacement (art. 17 RGPD)',
        ],
        'warning' => [
            'title' => 'Attention',
            'message' => 'La suppression n\'est pas immédiate et n\'efface pas physiquement les données : le compte est désactivé et conservé pour la traçabilité (art. 30 RGPD). Tous les consentements sont révoqués. Seules les données strictement nécessaires au respect d\'obligations légales sont conservées.',
        ],
        'reason' => [
            'label' => 'Motif (facultatif)',
        ],
        'confirm' => [
            'label' => 'Pour confirmer, écrivez :word',
            'placeholder' => 'supprimer',
        ],
        'confirm_word' => [
            'label' => 'supprimer',
        ],
        'cancel' => [
            'label' => 'Annuler',
        ],
        'submit' => [
            'label' => 'Supprimer mon compte',
        ],
    ],
];
