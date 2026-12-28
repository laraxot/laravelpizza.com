<?php

declare(strict_types=1);

// Chat dell'assistente AI (components/ui/assistant.blade.php e resources/js/assistant.js).
return [
    'open' => 'Demander à l\'assistant',
    'title' => 'Assistant Laravel Pizza',
    'subtitle' => 'Trouvez un meetup et inscrivez-vous en discutant',
    'close' => 'Fermer l\'assistant',
    'welcome' => 'Bonjour ! Je peux chercher des meetups, vous dire auxquels vous êtes inscrit et vous inscrire (je demande toujours confirmation avant).',
    'suggestions' => [
        'Quels sont les prochains meetups ?',
        'À quels événements suis-je inscrit ?',
        'Y a-t-il des meetups à Milan ?',
    ],
    'input_label' => 'Écrivez un message à l\'assistant',
    'placeholder' => 'Posez une question…',
    'send' => 'Envoyer',
    'thinking' => 'Je réfléchis…',
    'waiting' => 'En attente de votre confirmation.',
    'confirm_title' => 'Confirmation requise',
    'confirm' => 'Confirmer',
    'cancel' => 'Annuler',
    'approved' => 'Confirmé.',
    'refused' => 'Annulé : je n\'ai rien fait.',
    'error' => 'Une erreur s\'est produite. Réessayez dans un instant.',
    'unavailable' => 'L\'assistant n\'est pas disponible pour le moment.',
    'throttled' => 'Trop de messages en peu de temps : réessayez dans une minute.',
    'spots' => ':count places libres',
    'full' => 'Complet',
    'registered' => 'Vous êtes inscrit',
    'privacy' => 'Les réponses sont générées par un modèle d\'IA et peuvent contenir des erreurs. N\'écrivez pas de données personnelles.',
];
