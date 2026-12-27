<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Sistema',
        'label' => 'Notification Contacts',
        'icon' => 'notify-contacts-animated',
        'sort' => '49',
        'description' => 'Manage contacts for sending notifications',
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
            'help' => 'Organize contacts into groups to make them easier to manage',
            'options' => [
                'admin' => [
                    'label' => 'Amministratori',
                    'tooltip' => 'Staff amministrativo',
                ],
                'users' => [
                    'label' => 'Users',
                    'tooltip' => 'Standard users',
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
            'help' => 'Select the channels through which the contact wants to receive notifications',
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
            'help' => 'Configure notification preferences',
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
                    'help' => 'Notifications will be sent when the quiet period ends',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'is_active' => [
            'label' => 'Active',
            'tooltip' => 'Contact activation status',
            'help' => 'Temporarily stop sending notifications to this contact',
            'helper_text' => '',
            'description' => '',
        ],
        'last_notified_at' => [
            'label' => 'Ultima notifica',
            'tooltip' => 'Date and time of the last notification sent',
            'helper_text' => '',
            'description' => '',
        ],
        'contact_type' => [
            'label' => 'Contact type',
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
        'first_name' => [
            'label' => 'First name',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'last_name' => [
            'label' => 'Last name',
        ],
        'updated_at' => [
            'label' => 'Updated at',
        ],
        'user_id' => [
            'label' => 'User',
        ],
        'value' => [
            'label' => 'Contact',
        ],
        'verified_at' => [
            'label' => 'Verified at',
        ],
    ],
    'actions' => [
        'test_notification' => [
            'label' => 'Send test',
            'tooltip' => 'Send a test notification to the contact',
            'icon' => 'heroicon-o-paper-airplane',
            'color' => 'primary',
            'confirmation' => [
                'title' => 'Conferma invio test',
                'message' => 'Do you want to send a test notification to this contact?',
                'confirm' => 'Yes, send test',
                'cancel' => 'No, annulla',
            ],
        ],
        'import' => [
            'label' => 'Importa contatti',
            'tooltip' => 'Importa contatti da file CSV',
            'icon' => 'heroicon-o-arrow-up-tray',
            'color' => 'success',
        ],
        'export' => [
            'label' => 'Esporta contatti',
            'tooltip' => 'Esporta contatti in CSV',
            'icon' => 'heroicon-o-arrow-down-tray',
            'color' => 'info',
        ],
        'verify_contacts' => [
            'label' => 'Verifica contatti',
            'tooltip' => 'Verify the contacts are valid',
            'icon' => 'heroicon-o-check-circle',
            'color' => 'warning',
        ],
    ],
    'messages' => [
        'test_sent' => [
            'title' => 'Test Sent',
            'message' => 'The test notification was sent to the contact successfully',
        ],
        'test_failed' => [
            'title' => 'Test Error',
            'message' => 'Unable to send the test notification: :error',
        ],
        'import_success' => [
            'title' => 'Importazione Completata',
            'message' => ':count contacts imported successfully',
        ],
        'import_failed' => [
            'title' => 'Import Error',
            'message' => 'Error while importing contacts: :error',
        ],
        'export_success' => [
            'title' => 'Esportazione Completata',
            'message' => 'The contacts were exported successfully',
        ],
        'verification_complete' => [
            'title' => 'Verifica Completata',
            'message' => 'Contact verification completed. :valid valid, :invalid invalid',
        ],
    ],
    'filters' => [
        'group' => [
            'label' => 'Gruppo',
            'tooltip' => 'Filter by group',
        ],
        'channels' => [
            'label' => 'Channels',
            'tooltip' => 'Filter by active channels',
        ],
        'status' => [
            'label' => 'Status',
            'tooltip' => 'Filter by activation status',
        ],
        'last_notified' => [
            'label' => 'Ultima notifica',
            'tooltip' => 'Filter by last notification date',
        ],
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
];
