<?php

declare(strict_types=1);

return [
    'logout_in_progress' => 'Déconnexion en cours…',
    'email_verified' => 'Adresse e-mail vérifiée. Merci !',
    'password_reset_page' => [
        'title' => 'Réinitialiser le mot de passe',
        'intro' => 'Saisissez l\'e-mail de votre compte : nous vous enverrons un lien pour choisir un nouveau mot de passe.',
        'return_to_login' => 'Retour à la connexion',
        'email_label' => 'Adresse e-mail',
        'submit' => 'Envoyer le lien de réinitialisation',
    ],
    'fields' => [
        'email' => [
            'label' => 'E-mail',
        ],
        'password' => [
            'label' => 'Mot de passe',
        ],
        'remember' => [
            'label' => 'Se souvenir de moi',
        ],
    ],
    'actions' => [
        'login' => [
            'label' => 'Se connecter',
            'error' => 'Identifiants incorrects',
            'throttle' => 'Trop de tentatives. Réessayez dans :seconds secondes.',
        ],
        'authenticate' => [
            'label' => 'Se connecter',
        ],
        'showPassword' => [
            'label' => 'Afficher le mot de passe',
        ],
        'hidePassword' => [
            'label' => 'Masquer le mot de passe',
        ],
    ],
    'no_account' => 'Pas encore de compte ?',
    'register_now' => 'S\'inscrire',
    'forgot_password_text' => 'Mot de passe oublié ?',
    'reset_it' => 'Réinitialisez-le',
    'messages' => [
        'throttle' => 'Trop de tentatives. Réessayez dans :seconds secondes.',
        'general_error' => 'Une erreur est survenue. Réessayez plus tard.',
    ],
];
