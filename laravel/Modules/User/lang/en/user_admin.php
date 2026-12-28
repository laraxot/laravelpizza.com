<?php

declare(strict_types=1);

// Gestione utenti nel pannello: modulo utente e azioni Disattiva/Riattiva (docs/user-administration-security.md).
return [
    'person_description' => 'Who this person is. The display name is shown on the site and in the panels.',
    'display_name' => 'Display name',
    'display_name_help' => 'Optional. If left empty on creation, the email address is used.',
    'signin' => 'Sign-in',
    'signin_description' => 'Credentials for the site and the panels.',
    'email_help' => 'Must be unique. Used to sign in.',
    'password_create_help' => 'Temporary password: share it safely and ask the user to change it from the profile. At least 12 characters with upper and lower case, digits and symbols.',
    'password_edit_help' => 'Leave empty to keep the current password. A new password closes the user\'s open sessions.',
    'access' => 'Roles',
    'access_description' => 'Roles decide which panels this user can open. Only a super-admin can assign the super-admin role.',
    'status' => 'Status',
    'is_active_help' => 'Inactive users cannot sign in, and their open sessions are closed.',
    'record' => 'Record',
    'deactivate' => 'Deactivate',
    'deactivate_tooltip' => 'Removes access without deleting data',
    'deactivate_heading' => 'Deactivate this user?',
    'deactivate_description' => 'They will no longer be able to sign in and open sessions are closed. Data and registrations are kept: you can reactivate them at any time.',
    'deactivated' => 'User deactivated',
    'reactivate' => 'Reactivate',
    'reactivate_tooltip' => 'Gives access back to the user',
    'reactivated' => 'User reactivated',
];
