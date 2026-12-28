<?php

declare(strict_types=1);

// Pagina "Collega un assistente AI" (Http/Livewire/AssistantTokens, livewire/assistant-tokens.blade.php).
return [
    'intro' => 'Avec un jeton personnel, Claude, Cursor et les autres assistants compatibles MCP peuvent chercher des meetups et vous inscrire en votre nom, avec les mêmes règles que le site.',
    'server' => [
        'title' => 'Adresse du serveur',
        'help' => 'Dans votre assistant, ajoutez un serveur MCP de type HTTP avec cette adresse et le jeton dans l\'en-tête Authorization: Bearer.',
    ],
    'create' => [
        'title' => 'Nouveau jeton',
        'description' => 'Donnez au jeton le nom de l\'assistant ou de l\'ordinateur où vous l\'utilisez : vous saurez ainsi lequel révoquer.',
        'submit' => 'Créer le jeton',
        'unverified' => 'Pour créer un jeton, vous devez d\'abord confirmer votre e-mail.',
        'verify_link' => 'Renvoyer le lien de confirmation',
    ],
    'fields' => [
        'name' => 'Nom du jeton',
    ],
    'placeholders' => [
        'name' => 'Ex. Claude sur le portable',
    ],
    'created' => [
        'title' => 'Jeton créé : copiez-le maintenant',
        'warning' => 'Par sécurité, nous ne l\'afficherons plus. Si vous le perdez, révoquez-le et créez-en un autre.',
        'label' => 'Jeton pour :name',
        'copy' => 'Copier le jeton',
        'copied' => 'Copié',
        'config' => 'Exemple de configuration',
        'done' => 'C\'est fait, je l\'ai copié',
    ],
    'list' => [
        'title' => 'Jetons actifs',
        'empty' => 'Vous n\'avez pas encore de jeton : aucun assistant ne peut utiliser le site en votre nom.',
        'created_at' => 'Créé le :date',
        'expires_at' => 'expire le :date',
        'revoke' => 'Révoquer',
        'revoke_confirm' => 'Révoquer ce jeton ? L\'assistant qui l\'utilise cessera aussitôt de fonctionner.',
        'revoked' => 'Jeton révoqué.',
    ],
    'safety' => 'Traitez le jeton comme un mot de passe : qui le possède peut vous inscrire et annuler vos inscriptions. L\'assistant demande toujours confirmation avant.',
    'back' => 'Retour à Modifier le profil',
    'link' => [
        'title' => 'Assistants IA',
        'description' => 'Reliez Claude, Cursor ou un autre assistant à votre compte pour chercher des meetups et vous inscrire.',
        'action' => 'Relier un assistant IA',
    ],
];
