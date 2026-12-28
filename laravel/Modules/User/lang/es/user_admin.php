<?php

declare(strict_types=1);

// Gestione utenti nel pannello: modulo utente e azioni Disattiva/Riattiva (docs/user-administration-security.md).
return [
    'person_description' => 'Quién es esta persona. El nombre visible aparece en el sitio y en los paneles.',
    'display_name' => 'Nombre visible',
    'display_name_help' => 'Opcional. Si se deja vacío al crear, se usa el correo electrónico.',
    'signin' => 'Acceso',
    'signin_description' => 'Credenciales para el sitio y los paneles.',
    'email_help' => 'Debe ser único. Se usa para acceder.',
    'password_create_help' => 'Contraseña provisional: compártela de forma segura y pide que la cambie desde el perfil. Al menos 12 caracteres con mayúsculas, minúsculas, números y símbolos.',
    'password_edit_help' => 'Déjalo vacío para mantener la contraseña actual. Una contraseña nueva cierra las sesiones abiertas.',
    'access' => 'Roles',
    'access_description' => 'Los roles deciden qué paneles puede abrir. Solo un super-admin puede asignar el rol super-admin.',
    'status' => 'Estado',
    'is_active_help' => 'Un usuario inactivo no puede acceder y sus sesiones abiertas se cierran.',
    'record' => 'Ficha',
    'deactivate' => 'Desactivar',
    'deactivate_tooltip' => 'Quita el acceso sin borrar los datos',
    'deactivate_heading' => '¿Desactivar este usuario?',
    'deactivate_description' => 'Ya no podrá acceder y sus sesiones abiertas se cierran. Los datos y las inscripciones se conservan: puedes reactivarlo cuando quieras.',
    'deactivated' => 'Usuario desactivado',
    'reactivate' => 'Reactivar',
    'reactivate_tooltip' => 'Devuelve el acceso al usuario',
    'reactivated' => 'Usuario reactivado',
];
