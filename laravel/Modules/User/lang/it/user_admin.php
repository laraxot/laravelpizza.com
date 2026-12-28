<?php

declare(strict_types=1);

// Gestione utenti nel pannello: modulo utente e azioni Disattiva/Riattiva (docs/user-administration-security.md).
return [
    'person_description' => 'Chi è questa persona. Il nome visualizzato compare nel sito e nei pannelli.',
    'display_name' => 'Nome visualizzato',
    'display_name_help' => 'Facoltativo. Se resta vuoto alla creazione si usa l\'indirizzo email.',
    'signin' => 'Accesso',
    'signin_description' => 'Credenziali per entrare nel sito e nei pannelli.',
    'email_help' => 'Deve essere unico. Serve per accedere.',
    'password_create_help' => 'Password provvisoria: comunicala in modo sicuro e chiedi di cambiarla dal profilo. Almeno 12 caratteri con maiuscole, minuscole, numeri e simboli.',
    'password_edit_help' => 'Lascia vuoto per tenere la password attuale. Una password nuova chiude gli accessi aperti dell\'utente.',
    'access' => 'Ruoli',
    'access_description' => 'I ruoli decidono quali pannelli può aprire. Il ruolo super-admin lo assegna solo un super-admin.',
    'status' => 'Stato',
    'is_active_help' => 'Un utente non attivo non può accedere, e gli accessi già aperti si chiudono.',
    'record' => 'Scheda',
    'deactivate' => 'Disattiva',
    'deactivate_tooltip' => 'Toglie l\'accesso senza cancellare i dati',
    'deactivate_heading' => 'Disattivare questo utente?',
    'deactivate_description' => 'Non potrà più accedere e gli accessi aperti si chiudono. I dati e le iscrizioni restano: puoi riattivarlo quando vuoi.',
    'deactivated' => 'Utente disattivato',
    'reactivate' => 'Riattiva',
    'reactivate_tooltip' => 'Ridà l\'accesso all\'utente',
    'reactivated' => 'Utente riattivato',
];
