<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Événement',
        'plural_label' => 'Événements',
        'group' => 'Meetup',
        'icon' => 'heroicon-o-calendar',
        'sort' => 11,
    ],
    'label' => 'Événement',
    'plural_label' => 'Événements',
    'fields' => [
        'event_details' => [
            'label' => 'Détails de l\'événement',
        ],
        'registration_opens_at' => [
            'label' => 'Inscriptions ouvertes à partir du',
        ],
        'audience' => [
            'label' => 'Public',
        ],
        'typical_age_range' => [
            'label' => 'Tranche d\'âge',
        ],
        'date' => [
            'label' => 'Date',
            'placeholder' => 'Sélectionner la date',
            'tooltip' => 'Date de l\'événement',
            'helper_text' => '',
            'description' => 'La date à laquelle l\'événement aura lieu',
            'icon' => 'heroicon-o-calendar',
            'color' => 'primary',
        ],
        'time' => [
            'label' => 'Heure',
            'placeholder' => 'Saisir l\'heure',
            'tooltip' => 'Heure de début et de fin de l\'événement',
            'helper_text' => '',
            'description' => 'L\'horaire prévu pour l\'événement',
            'icon' => 'heroicon-o-clock',
            'color' => 'primary',
        ],
        'location' => [
            'label' => 'Lieu',
            'placeholder' => 'Rechercher un lieu',
            'tooltip' => 'Adresse ou lieu de l\'événement',
            'helper_text' => '',
            'description' => 'Le lieu physique ou virtuel de l\'événement',
            'icon' => 'heroicon-o-map-pin',
            'color' => 'primary',
        ],
        'about_this_event' => [
            'label' => 'À propos de cet événement',
            'placeholder' => '',
            'tooltip' => 'Détails et description de l\'événement',
            'helper_text' => '',
            'description' => 'Section descriptive complète pour les détails de l\'événement',
            'icon' => 'heroicon-o-information-circle',
            'color' => 'info',
        ],
        'attendees' => [
            'label' => 'Participants',
            'placeholder' => '',
            'tooltip' => 'Liste des inscrits à l\'événement',
            'helper_text' => '',
            'description' => 'Visualisation du nombre et des profils des participants',
            'icon' => 'heroicon-o-user-group',
            'color' => 'primary',
        ],
        'people_joined' => [
            'label' => ':count personne inscrite|:count personnes inscrites',
            'placeholder' => '',
            'tooltip' => 'Nombre total de personnes ayant confirmé leur participation',
            'helper_text' => '',
            'description' => 'Compteur des utilisateurs inscrits à l\'événement',
            'icon' => 'heroicon-o-check-circle',
            'color' => 'success',
        ],
        'topics' => [
            'label' => 'Sujets abordés',
            'placeholder' => '',
            'tooltip' => 'Thèmes principaux de l\'événement',
            'helper_text' => '',
            'description' => 'Liste des sujets ou conférences prévus',
            'icon' => 'heroicon-o-hashtag',
            'color' => 'primary',
        ],
        'spots_available' => [
            'label' => 'Places encore disponibles',
            'placeholder' => '',
            'tooltip' => 'Nombre de places libres pour l\'inscription',
            'helper_text' => '',
            'description' => 'Capacité restante de l\'événement',
            'icon' => 'heroicon-o-user-plus',
            'color' => 'warning',
        ],
        'free_entry' => [
            'label' => 'Entrée gratuite',
            'placeholder' => '',
            'tooltip' => 'Indique si l\'événement est gratuit',
            'helper_text' => '',
            'description' => 'Informations sur la gratuité de l\'événement',
            'icon' => 'heroicon-o-ticket',
            'color' => 'success',
        ],
        'name' => [
            'label' => 'Nom',
            'placeholder' => 'Votre nom complet',
            'tooltip' => 'Saisissez votre nom complet',
            'helper_text' => '',
            'description' => 'Nom du participant à l\'événement',
            'icon' => 'heroicon-o-user',
            'color' => 'primary',
        ],
        'email' => [
            'label' => 'Email',
            'placeholder' => 'votre@email.fr',
            'tooltip' => 'Saisissez votre adresse email',
            'helper_text' => '',
            'description' => 'Email de contact pour la confirmation de réservation',
            'icon' => 'heroicon-o-envelope',
            'color' => 'primary',
        ],
    ],
    'actions' => [
        'browse_events' => [
            'label' => 'Découvrir les prochains meetups',
        ],
        'share_event' => [
            'label' => 'Partager l\'événement',
            'placeholder' => 'Cliquez pour partager',
            'tooltip' => 'Partagez cet événement sur les réseaux sociaux ou via un lien',
            'helper_text' => '',
            'description' => 'Lance le processus de partage de l\'événement',
            'icon' => 'heroicon-o-share',
            'color' => 'primary',
        ],
        'view_map' => [
            'label' => 'Voir sur la carte',
            'placeholder' => '',
            'tooltip' => 'Ouvrir le lieu sur Google Maps',
            'helper_text' => '',
            'description' => 'Affiche les coordonnées de l\'événement sur la carte interactive',
            'icon' => 'heroicon-o-map',
            'color' => 'primary',
        ],
        'rsvp_now' => [
            'label' => 'Participer maintenant',
            'placeholder' => '',
            'tooltip' => 'Réservez votre place per l\'événement',
            'helper_text' => '',
            'description' => 'Exécute l\'inscription formelle à l\'événement',
            'icon' => 'heroicon-o-hand-raised',
            'color' => 'success',
        ],
        'sign_in_to_rsvp' => [
            'label' => 'Connectez-vous pour participer',
            'placeholder' => '',
            'tooltip' => 'Connectez-vous pour pouvoir réserver',
            'helper_text' => '',
            'description' => 'Redirige vers la page de connexion pour l\'inscription RSVP',
            'icon' => 'heroicon-o-arrow-right-on-rectangle',
            'color' => 'primary',
        ],
        'back_to_events' => [
            'label' => 'Retour aux événements',
            'placeholder' => '',
            'tooltip' => 'Retourner à la liste complète des événements',
            'helper_text' => '',
            'description' => 'Navigue vers la page principale des meetups',
            'icon' => 'heroicon-o-arrow-left',
            'color' => 'secondary',
        ],
        'confirm_booking' => [
            'label' => 'Confirmer la réservation',
            'placeholder' => '',
            'tooltip' => 'Confirmez votre place à l\'événement',
            'helper_text' => '',
            'description' => 'Finalise la réservation à l\'événement',
            'icon' => 'heroicon-o-check',
            'color' => 'success',
        ],
        'cancel' => [
            'label' => 'Annuler',
            'placeholder' => '',
            'tooltip' => 'Annuler et fermer cette boîte de dialogue',
            'helper_text' => '',
            'description' => 'Annule l\'opération en cours',
            'icon' => 'heroicon-o-x-mark',
            'color' => 'secondary',
        ],
    ],
    'status' => [
        'upcoming' => [
            'label' => 'À venir',
        ],
        'ongoing' => [
            'label' => 'En cours',
        ],
        'past' => [
            'label' => 'Événement passé',
        ],
    ],
    'not_found' => [
        'label' => 'Événement non trouvé',
    ],
    'not_found_description' => [
        'label' => 'Désolé, l\'événement que vous recherchez n\'existe pas ou a été supprimé.',
    ],
    'messages' => [
        'registration_open_soon' => [
            'label' => 'Inscription en ligne bientôt disponible',
        ],
        'sold_out' => [
            'label' => 'Complet pour cet événement.',
        ],
        'no_one_joined_yet' => [
            'label' => 'Aucun participant confirmé pour le moment',
        ],
        'be_the_first_to_join' => [
            'label' => 'Soyez le premier à réserver votre place.',
        ],
        'no_registrations' => [
            'label' => 'Vous n\'êtes encore inscrit à aucun événement',
        ],
        'date_tba' => [
            'label' => 'Date à confirmer',
        ],
        'spots_filling_fast' => [
            'label' => 'Places se remplissent vite !',
            'description' => 'Avertissement quand la capacité de l\'événement est presque atteinte',
        ],
        'no_events_found' => [
            'label' => 'Aucun événement trouvé',
            'description' => 'Affiché quand aucun événement n\'est disponible',
        ],
        'check_back_later' => [
            'label' => 'Revenez plus tard pour les prochains événements.',
            'description' => 'Invitation à revenir quand de nouveaux événements seront disponibles',
        ],
        'location_tba' => [
            'label' => 'Lieu à confirmer',
            'description' => 'Affiché quand le lieu de l\'événement n\'a pas encore été annoncé',
        ],
    ],
];
