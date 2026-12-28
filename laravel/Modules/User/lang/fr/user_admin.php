<?php

declare(strict_types=1);

// Gestione utenti nel pannello: modulo utente e azioni Disattiva/Riattiva (docs/user-administration-security.md).
return [
    'person_description' => 'Qui est cette personne. Le nom affiché apparaît sur le site et dans les panneaux.',
    'display_name' => 'Nom affiché',
    'display_name_help' => 'Facultatif. S\'il est vide à la création, l\'adresse e-mail est utilisée.',
    'signin' => 'Connexion',
    'signin_description' => 'Identifiants pour le site et les panneaux.',
    'email_help' => 'Doit être unique. Sert à se connecter.',
    'password_create_help' => 'Mot de passe provisoire : transmettez-le de façon sûre et demandez de le changer depuis le profil. Au moins 12 caractères avec majuscules, minuscules, chiffres et symboles.',
    'password_edit_help' => 'Laisser vide pour garder le mot de passe actuel. Un nouveau mot de passe ferme les sessions ouvertes.',
    'access' => 'Rôles',
    'access_description' => 'Les rôles décident quels panneaux cette personne peut ouvrir. Seul un super-admin peut attribuer le rôle super-admin.',
    'status' => 'Statut',
    'is_active_help' => 'Un utilisateur inactif ne peut pas se connecter et ses sessions ouvertes sont fermées.',
    'record' => 'Fiche',
    'deactivate' => 'Désactiver',
    'deactivate_tooltip' => 'Retire l\'accès sans supprimer les données',
    'deactivate_heading' => 'Désactiver cet utilisateur ?',
    'deactivate_description' => 'Il ne pourra plus se connecter et ses sessions ouvertes sont fermées. Les données et les inscriptions sont conservées : vous pouvez le réactiver à tout moment.',
    'deactivated' => 'Utilisateur désactivé',
    'reactivate' => 'Réactiver',
    'reactivate_tooltip' => 'Rend l\'accès à l\'utilisateur',
    'reactivated' => 'Utilisateur réactivé',
];
