<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Contact',
    ],
    'navigation' => [
        'name' => 'contatto',
        'plural' => 'contatti',
        'group' => 'Sistema',
        'label' => 'Contact',
        'sort' => '49',
        'icon' => 'notify-contact-animated',
        'description' => 'Manage a single contact for notifications',
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
            'tooltip' => 'Contact name',
            'placeholder' => 'es: Mario Rossi',
            'help' => 'Enter the contact\'s full name',
            'helper_text' => '',
            'description' => '',
        ],
        'email' => [
            'label' => 'Email',
            'tooltip' => 'Contact email address',
            'placeholder' => 'es: mario.rossi@example.com',
            'help' => 'Enter a valid email address',
            'helper_text' => '',
            'description' => '',
        ],
        'phone' => [
            'label' => 'Telefono',
            'tooltip' => 'Contact phone number',
            'placeholder' => 'es: +39 123 456 7890',
            'help' => 'Enter the number with international prefix',
            'helper_text' => '',
            'description' => '',
        ],
        'telegram_chat_id' => [
            'label' => 'Chat ID Telegram',
            'tooltip' => 'Contact\'s Telegram chat ID',
            'placeholder' => 'es: 123456789',
            'help' => 'ID numerico fornito dal bot Telegram',
            'helper_text' => '',
            'description' => '',
        ],
        'group' => [
            'label' => 'Gruppo',
            'tooltip' => 'Group the contact belongs to',
            'placeholder' => 'es: Amministrazione',
            'help' => 'Select the group',
            'options' => [
                'admin' => [
                    'label' => 'Amministratore',
                    'tooltip' => 'Staff amministrativo',
                ],
                'user' => [
                    'label' => 'Utente',
                    'tooltip' => 'Utente standard',
                ],
                'support' => [
                    'label' => 'Supporto',
                    'tooltip' => 'Support team',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'channels' => [
            'label' => 'Channels',
            'tooltip' => 'Preferred notification channels',
            'help' => 'Select the channels used to send notifications',
            'options' => [
                'email' => [
                    'label' => 'Email',
                    'tooltip' => 'Email notifications',
                ],
                'sms' => [
                    'label' => 'SMS',
                    'tooltip' => 'SMS notifications',
                ],
                'telegram' => [
                    'label' => 'Telegram',
                    'tooltip' => 'Telegram notifications',
                ],
                'push' => [
                    'label' => 'Push',
                    'tooltip' => 'Browser push notifications',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'preferences' => [
            'label' => 'Preferenze',
            'tooltip' => 'Notification preferences',
            'help' => 'Configure personal preferences',
            'options' => [
                'frequency' => [
                    'label' => 'Frequenza',
                    'tooltip' => 'Notification frequency',
                    'options' => [
                        'immediate' => [
                            'label' => 'Immediata',
                            'tooltip' => 'Send notifications immediately',
                        ],
                        'daily' => [
                            'label' => 'Giornaliera',
                            'tooltip' => 'Group notifications into a daily digest',
                        ],
                        'weekly' => [
                            'label' => 'Settimanale',
                            'tooltip' => 'Group notifications into a weekly digest',
                        ],
                    ],
                ],
                'quiet_hours' => [
                    'label' => 'Quiet hours',
                    'tooltip' => 'Period during which no notifications are sent',
                    'help' => 'Notifications will be sent when the period ends',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'is_active' => [
            'label' => 'Active',
            'tooltip' => 'Contact activation status',
            'help' => 'Temporarily disable notifications',
            'helper_text' => '',
            'description' => '',
        ],
        'last_notified_at' => [
            'label' => 'Ultima notifica',
            'tooltip' => 'Date and time of the last notification sent',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'import' => [
            'name' => 'Importa da file',
            'fields' => [
                'import_file' => 'Seleziona un file XLS o CSV da caricare',
            ],
        ],
        'export' => [
            'name' => 'Esporta dati',
            'filename_prefix' => 'Aree al',
            'columns' => [
                'name' => 'Area name',
                'parent_name' => 'Top-level area name',
            ],
        ],
        'test_notification' => [
            'label' => 'Send test',
            'tooltip' => 'Send a test notification',
            'icon' => 'heroicon-o-paper-airplane',
            'color' => 'primary',
            'confirmation' => [
                'title' => 'Conferma invio test',
                'message' => 'Do you want to send a test notification?',
                'confirm' => 'Yes, send',
                'cancel' => 'No, annulla',
            ],
        ],
        'verify' => [
            'label' => 'Verifica contatto',
            'tooltip' => 'Verify the contact is valid',
            'icon' => 'heroicon-o-check-circle',
            'color' => 'warning',
        ],
    ],
    'messages' => [
        'created' => [
            'title' => 'Contact Created',
            'message' => 'The contact was created successfully',
        ],
        'updated' => [
            'title' => 'Contact Updated',
            'message' => 'The contact was updated successfully',
        ],
        'deleted' => [
            'title' => 'Contact Deleted',
            'message' => 'The contact was deleted successfully',
        ],
        'test_sent' => [
            'title' => 'Test Sent',
            'message' => 'The test notification was sent successfully',
        ],
        'test_failed' => [
            'title' => 'Test Error',
            'message' => 'Unable to send the test notification: :error',
        ],
        'verified' => [
            'title' => 'Verifica Completata',
            'message' => 'The contact was verified successfully',
        ],
        'verification_failed' => [
            'title' => 'Verification Error',
            'message' => 'Unable to verify the contact: :error',
        ],
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'model' => [
        'singular' => 'contact',
        'plural' => 'Contacts',
        'create' => 'New contact',
    ],
];
