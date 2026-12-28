<?php

declare(strict_types=1);

return [
    'actions' => [
        'register' => 'Réserver ma place',
        'login_to_register' => 'Connectez-vous pour vous inscrire',
        'unregister' => 'Annuler l\'inscription',
        'loading' => 'Un instant…',
    ],
    'state' => [
        'registered' => 'Vous êtes inscrit à cet événement.',
        'full' => 'Complet : l\'événement a atteint sa capacité maximale.',
        'spots_left' => '{0} Aucune place disponible|{1} Il reste :count place|[2,*] Il reste :count places',
    ],
    'messages' => [
        'registered_new_account' => 'Compte créé et inscription confirmée ! Nous vous avons envoyé le récapitulatif et le lien pour vérifier votre e-mail.',
        'registered' => 'Inscription confirmée ! Nous vous avons envoyé un e-mail récapitulatif.',
        'unregistered' => 'Inscription annulée.',
        'full' => 'Désolé, l\'événement est complet.',
        'already_registered' => 'Vous êtes déjà inscrit à cet événement.',
        'not_registered' => 'Vous n\'êtes pas inscrit à cet événement.',
        'started' => 'L\'événement a déjà commencé : les inscriptions sont closes.',
        'closed' => 'Les inscriptions à cet événement ne sont pas ouvertes.',
    ],
    'signup' => [
        'intro' => 'Un e-mail et un mot de passe suffisent : si vous n\'avez pas de compte, nous le créons maintenant.',
        'email' => 'E-mail',
        'password' => 'Mot de passe',
        'password_hint' => 'Pour un nouveau compte : au moins :min caractères, avec majuscules, minuscules, un chiffre et un symbole.',
        'consents' => 'J\'accepte la :privacy et les :terms.',
        'privacy' => 'politique de confidentialité',
        'terms' => 'conditions d\'utilisation',
        'consents_required' => 'Pour créer le compte, vous devez accepter la politique de confidentialité et les conditions.',
        'email_taken' => 'Cet e-mail a déjà un compte et le mot de passe ne correspond pas. Réessayez ou connectez-vous.',
        'have_account' => 'Vous avez déjà un compte ?',
        'login' => 'Se connecter',
        'throttle' => 'Trop de tentatives. Réessayez dans :seconds secondes.',
    ],
    'mail' => [
        'subject' => 'Inscription confirmée : :title',
        'greeting' => 'Bonjour !',
        'intro' => 'Votre inscription à ":title" est confirmée.',
        'date' => 'Quand : :date',
        'venue' => 'Où : :venue',
        'action' => 'Voir l\'événement',
    ],
    'reminder' => [
        'subject' => 'Demain : :title',
        'intro' => 'Petit rappel : ":title" a lieu demain. Nous vous attendons !',
        'cant_come' => 'Vous ne pouvez plus venir ? Annulez l\'inscription depuis la page de l\'événement : la place ira à quelqu\'un d\'autre.',
    ],
    'add_to_calendar' => 'Ajouter au calendrier',
];
