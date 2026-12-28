<?php

declare(strict_types=1);

/*
 * Textes du design system « Four et tomate » (story 7-10). Uniquement des faits : chiffres et dates viennent de la base de données.
 * @see Themes/Meetup/docs/design-system.md
 */
return [
    'theme' => [
        'toggle' => 'Thème sombre',
    ],
    'next' => [
        'registered' => 'Vous êtes inscrit',
        'label' => 'Prochaine rencontre',
        'save_seat' => 'Réserver ma place',
        'all_events' => 'Tous les événements',
        'details' => 'Voir les détails',
        'spots_of' => '{1} :left place libre sur :max|[0,*] :left places libres sur :max',
        'spots_short' => '{1} :count place libre|[0,*] :count places libres',
        'free' => 'Gratuit',
        'full' => 'Complet',
        'few_left' => '{1} Dernière place|[2,*] Dernières :count places',
    ],
    'hero' => [
        'title' => 'Des meetups Laravel gratuits, avec de la pizza.',
        'lead' => 'Des talks techniques sur Laravel, Filament et Livewire, des questions et une soirée ensemble.',
    ],
    'empty' => [
        'title' => 'Aucune rencontre prévue pour l\'instant',
        'text' => 'Nous annoncerons la prochaine ici. En attendant, découvrez comment s\'est passée la dernière, ou proposez un talk.',
        'last_label' => 'Comment s\'est passée la dernière',
        'past_events' => 'Événements passés',
        'propose' => 'Proposer un talk',
    ],
    'upcoming' => [
        'title' => 'À venir',
    ],
    'evening' => [
        'title' => 'Une soirée Laravel Pizza, comment ça se passe',
        'steps' => [
            'arrive' => [
                'title' => 'Arrivée et pizza',
                'text' => 'On se présente, on prend une part et on trouve une place.',
            ],
            'talks' => [
                'title' => 'Les talks',
                'text' => 'Un ou plusieurs talks techniques sur Laravel, Filament et Livewire, avec du vrai code.',
            ],
            'questions' => [
                'title' => 'Questions et discussions',
                'text' => 'Du temps pour les questions et pour faire connaissance.',
            ],
        ],
        'note' => 'Vous vous inscrivez gratuitement sur le site, recevez la confirmation par e-mail et pouvez libérer votre place à tout moment.',
    ],
    'stats' => [
        'title' => 'Jusqu\'ici',
        'meetups' => '{1} rencontre organisée|[0,*] rencontres organisées',
        'registrations' => '{1} inscription|[0,*] inscriptions',
        'cities' => '{1} ville|[0,*] villes',
    ],
    'propose' => [
        'title' => 'Proposez un talk ou accueillez un meetup',
        'text' => 'Nous cherchons des speakers et des lieux. Écrivez-nous et parlons-en.',
        'cta' => 'Nous écrire',
    ],
    'cta' => [
        'title' => 'Réservez votre place au prochain meetup',
        'text' => 'C\'est gratuit. Nous vous envoyons une confirmation par e-mail et vous pouvez libérer votre place à tout moment.',
        'no_event_title' => 'À bientôt au prochain meetup',
        'no_event_text' => 'Créez votre compte : dès l\'ouverture des inscriptions, vous réservez votre place en un clic.',
        'create_account' => 'Créer un compte',
    ],
    'card' => [
        'details' => 'Détails',
    ],
    'event' => [
        'where' => 'Où',
        'when' => 'Quand',
        'program' => 'Programme',
        'join_title' => 'Réserver ma place',
        'sticky_label' => 'Inscription à l\'événement',
        'organized_by' => 'Organisé par :name',
        'map' => 'Ouvrir dans la carte',
        'roles' => [
            'speaker' => 'Speaker',
            'host' => 'Animation',
            'moderator' => 'Modération',
        ],
    ],
    'about' => [
        'hero_title' => 'Qui sommes-nous',
        'hero_lead' => 'Une communauté de développeurs Laravel qui se retrouvent en personne, autour d\'une pizza.',
        'story_title' => 'Notre idée',
        'story' => "Laravel Pizza Meetups part d'une idée simple : on apprend mieux en parlant avec d'autres personnes qui utilisent les mêmes outils.\n\nChaque rencontre propose un ou plusieurs talks techniques, du temps pour les questions et du temps pour faire connaissance. L'inscription sur le site est gratuite, la confirmation arrive par e-mail et vous pouvez libérer votre place quand vous voulez.\n\nQue vous débutiez avec Laravel ou que vous l'utilisiez depuis des années, vous êtes le bienvenu.",
        'values_title' => 'Ce qui guide chaque rencontre',
        'values' => [
            'community' => [
                'title' => 'La communauté d\'abord',
                'text' => 'Un lieu accueillant pour tous : débutants et experts à la même table.',
            ],
            'learning' => [
                'title' => 'Apprendre ensemble',
                'text' => 'Des talks pratiques, du vrai code et des questions sans gêne.',
            ],
            'open_source' => [
                'title' => 'Open source',
                'text' => 'Nous utilisons et soutenons l\'écosystème open source de Laravel, Filament et Livewire.',
            ],
        ],
    ],
    'contact' => [
        'hero_title' => 'Contact',
        'hero_lead' => 'Une question, un talk à proposer ou un lieu pour un meetup : écrivez-nous.',
        'general_label' => 'Questions sur les événements',
        'partners_label' => 'Sponsors et lieux',
        'form_title' => 'Envoyez-nous un message',
    ],
    'register' => [
        'title' => 'Créer un compte',
        'lead' => 'Il sert à réserver des places aux meetups et à retrouver vos événements.',
        'benefits' => [
            'seat' => 'Vous réservez votre place aux rencontres en un clic.',
            'email' => 'Vous recevez la confirmation et le rappel par e-mail.',
            'free' => 'C\'est gratuit et vous pouvez supprimer votre compte à tout moment.',
        ],
        'have_account' => 'Vous avez déjà un compte ?',
    ],
    'login' => [
        'title' => 'Se connecter',
        'lead' => 'Pour réserver des places et voir vos événements.',
        'no_account' => 'Pas encore de compte ?',
    ],
];
