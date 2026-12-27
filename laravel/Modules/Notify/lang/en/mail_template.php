<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => [
            'name' => 'Notifiche',
            'description' => 'Gestione delle notifiche email e dei relativi template',
        ],
        'label' => 'Email Templates',
        'plural' => 'Email Templates',
        'singular' => 'Email Template',
        'icon' => 'heroicon-o-envelope',
        'sort' => '1',
        'name' => 'Template Email',
    ],
    'fields' => [
        'id' => [
            'label' => 'ID',
            'helper_text' => 'Unique template identifier',
            'tooltip' => '',
            'description' => '',
        ],
        'mailable' => [
            'label' => 'Mailable Class',
            'placeholder' => 'Enter the Mailable class name',
            'help' => 'The PHP class that handles email sending',
            'helper_text' => 'Classe PHP che gestisce l\'invio dell\'email',
            'tooltip' => '',
            'description' => 'mailable',
        ],
        'subject' => [
            'label' => 'Subject',
            'placeholder' => 'Enter the email subject',
            'help' => 'The subject that will appear in the email',
            'helper_text' => 'Oggetto dell\'email',
            'tooltip' => '',
            'description' => 'subject',
        ],
        'html_template' => [
            'label' => 'HTML Content',
            'placeholder' => 'Enter the email HTML content',
            'help' => 'The email content in HTML format',
            'helper_text' => 'Contenuto HTML del template email',
            'tooltip' => '',
            'description' => 'html_template',
        ],
        'text_template' => [
            'label' => 'Text Content',
            'placeholder' => 'Enter the email text content',
            'help' => 'Text version of the email for clients that don\'t support HTML',
            'helper_text' => 'Versione testuale del template email',
            'tooltip' => '',
            'description' => 'text_template',
        ],
        'version' => [
            'label' => 'Version',
            'help' => 'Template version number',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Created At',
            'helper_text' => 'Template creation date',
            'tooltip' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Last Modified',
            'helper_text' => 'Template last modified date',
            'tooltip' => '',
            'description' => '',
        ],
        'from_email' => [
            'label' => 'Email mittente',
            'helper_text' => 'Sender email address',
            'placeholder' => 'noreply@example.com',
            'tooltip' => '',
            'description' => '',
        ],
        'from_name' => [
            'label' => 'Sender name',
            'helper_text' => 'Sender display name',
            'placeholder' => 'Company Name',
            'tooltip' => '',
            'description' => '',
        ],
        'variables' => [
            'label' => 'Variabili disponibili',
            'helper_text' => 'List of variables that can be used in the template',
            'placeholder' => 'es: {{name}}, {{email}}',
            'tooltip' => '',
            'description' => '',
        ],
        'is_markdown' => [
            'label' => 'Usa Markdown',
            'helper_text' => 'Whether the template uses Markdown syntax',
            'tooltip' => '',
            'description' => '',
        ],
        'status' => [
            'label' => 'Status',
            'helper_text' => 'Current template status',
            'tooltip' => '',
            'description' => '',
        ],
        'toggleColumns' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'reorderRecords' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'resetFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'applyFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'openFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'layout' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'slug' => [
            'tooltip' => '',
        ],
        'name' => [
            'description' => 'Template name',
            'helper_text' => 'Descriptive name to identify the template',
            'placeholder' => 'Es: Benvenuto, Conferma ordine, Reset password',
            'label' => 'Nome Template',
            'tooltip' => '',
        ],
        'params' => [
            'label' => 'Parametri',
            'helper_text' => 'Enter comma-separated parameters that can be used in the template',
            'placeholder' => 'name, email, date, company',
            'description' => 'Parametri disponibili per il template email',
            'tooltip' => '',
        ],
    ],
    'filters' => [
        'search_placeholder' => 'Search templates...',
        'version' => [
            'label' => 'Version',
            'placeholder' => 'Select version',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'New Template',
            'modal' => [
                'heading' => 'Create Email Template',
                'description' => 'Enter the details for the new email template',
                'submit' => 'Create',
            ],
        ],
        'edit' => [
            'label' => 'Edit',
            'modal' => [
                'heading' => 'Edit Email Template',
                'description' => 'Modify the email template details',
                'submit' => 'Save',
            ],
        ],
        'delete' => [
            'label' => 'Delete',
            'modal' => [
                'heading' => 'Delete Email Template',
                'description' => 'Are you sure you want to delete this template? This action cannot be undone.',
                'submit' => 'Delete',
            ],
        ],
        'restore' => [
            'label' => 'Restore',
        ],
        'force_delete' => [
            'label' => 'Force Delete',
            'modal' => [
                'heading' => 'Force Delete Email Template',
                'description' => 'Are you sure you want to permanently delete this template? This action cannot be undone.',
                'submit' => 'Force Delete',
            ],
        ],
        'new_version' => [
            'label' => 'New Version',
            'modal' => [
                'heading' => 'Create New Version',
                'description' => 'Create a new version of the email template',
                'submit' => 'Create Version',
            ],
        ],
        'preview' => [
            'label' => 'Anteprima',
            'tooltip' => 'Visualizza anteprima dell\'email',
            'success_message' => 'Anteprima generata con successo',
            'error_message' => 'Errore nella generazione dell\'anteprima',
        ],
        'test' => [
            'label' => 'Invia test',
            'tooltip' => 'Invia un\'email di test',
            'success_message' => 'Email di test inviata con successo',
            'error_message' => 'Errore nell\'invio dell\'email di test',
        ],
        'duplicate' => [
            'label' => 'Duplica',
            'tooltip' => 'Crea una copia del template',
            'success_message' => 'Template duplicato con successo',
            'error_message' => 'Errore nella duplicazione del template',
        ],
        'export' => [
            'label' => 'Esporta',
            'tooltip' => 'Esporta il template in formato JSON',
            'success_message' => 'Template esportato con successo',
            'error_message' => 'Errore nell\'esportazione del template',
        ],
        'import' => [
            'label' => 'Importa',
            'tooltip' => 'Importa un template da un file JSON',
            'success_message' => 'Template importato con successo',
            'error_message' => 'Errore nell\'importazione del template',
        ],
    ],
    'messages' => [
        'created' => 'Email template created successfully.',
        'updated' => 'Email template updated successfully.',
        'deleted' => 'Email template deleted successfully.',
        'restored' => 'Email template restored successfully.',
        'force_deleted' => 'Email template permanently deleted.',
        'version_created' => 'New template version created successfully.',
        'success' => 'Operazione completata con successo',
        'error' => 'Si è verificato un errore durante l\'operazione',
        'confirmation' => 'Sei sicuro di voler procedere con questa operazione?',
        'template_created' => 'Il template email è stato creato con successo',
        'template_updated' => 'Il template email è stato aggiornato con successo',
        'template_deleted' => 'Il template email è stato eliminato con successo',
    ],
    'sections' => [
        'template' => [
            'label' => 'Template',
            'description' => 'Main template information',
        ],
        'versions' => [
            'label' => 'Versions',
            'description' => 'Template version history',
        ],
        'logs' => [
            'label' => 'Logs',
            'description' => 'Template sending history',
        ],
        'main' => 'Informazioni Principali',
        'content' => 'Contenuto',
        'styling' => 'Stile',
        'settings' => 'Impostazioni',
        'variables' => 'Variabili',
    ],
    'resource' => [
        'name' => 'Template Email',
        'plural' => 'Template Email',
    ],
    'status' => [
        'sent' => 'Sent',
        'delivered' => 'Consegnata',
        'failed' => 'Fallita',
        'opened' => 'Aperta',
        'clicked' => 'Cliccata',
        'bounced' => 'Respinta',
        'spam' => 'Segnalata come spam',
    ],
    'model' => [
        'label' => 'mail template.model',
        'singular' => 'email template',
        'plural' => 'Email templates',
        'create' => 'New email template',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
];
