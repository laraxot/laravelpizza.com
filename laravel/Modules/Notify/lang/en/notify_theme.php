<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Sistema',
        'label' => 'Notification Theme',
        'icon' => 'notify-theme-animated',
        'sort' => '50',
        'description' => 'Manage the notification theme',
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
            'tooltip' => 'Theme name',
            'placeholder' => 'e.g. Corporate Theme',
            'help' => 'Enter a descriptive name for the theme',
            'helper_text' => '',
            'description' => '',
        ],
        'description' => [
            'label' => 'Descrizione',
            'tooltip' => 'Theme description',
            'placeholder' => 'e.g. Standard theme for business communications',
            'help' => 'Short description of the theme\'s purpose',
            'helper_text' => '',
            'description' => '',
        ],
        'colors' => [
            'label' => 'Colori',
            'tooltip' => 'Theme color scheme',
            'help' => 'Define the main theme colors',
            'options' => [
                'primary' => [
                    'label' => 'Primario',
                    'tooltip' => 'Theme primary color',
                    'placeholder' => 'es: #4A90E2',
                ],
                'secondary' => [
                    'label' => 'Secondario',
                    'tooltip' => 'Theme secondary color',
                    'placeholder' => 'es: #5C6AC4',
                ],
                'accent' => [
                    'label' => 'Accento',
                    'tooltip' => 'Accent color for highlighted elements',
                    'placeholder' => 'es: #F5A623',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'typography' => [
            'label' => 'Tipografia',
            'tooltip' => 'Typography settings',
            'help' => 'Configure fonts and text sizes',
            'options' => [
                'font_family' => [
                    'label' => 'Font principale',
                    'tooltip' => 'Font used for the main text',
                    'placeholder' => 'es: Arial, sans-serif',
                ],
                'heading_font' => [
                    'label' => 'Font titoli',
                    'tooltip' => 'Font used for headings',
                    'placeholder' => 'es: Helvetica, Arial, sans-serif',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'layout' => [
            'label' => 'Layout',
            'tooltip' => 'Layout settings',
            'help' => 'Configure the template structure',
            'options' => [
                'header' => [
                    'label' => 'Intestazione',
                    'tooltip' => 'Stile dell\'intestazione',
                ],
                'footer' => [
                    'label' => 'Footer',
                    'tooltip' => 'Footer style',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'assets' => [
            'label' => 'Risorse',
            'tooltip' => 'Theme resources',
            'help' => 'Manage the resources associated with the theme',
            'options' => [
                'logo' => [
                    'label' => 'Logo',
                    'tooltip' => 'Logo da utilizzare nelle notifiche',
                ],
                'background' => [
                    'label' => 'Sfondo',
                    'tooltip' => 'Background image',
                ],
            ],
            'helper_text' => '',
            'description' => '',
        ],
        'is_default' => [
            'label' => 'Predefinito',
            'tooltip' => 'Imposta come tema predefinito',
            'help' => 'The default theme is used for all notifications without a specific theme',
            'helper_text' => '',
            'description' => '',
        ],
        'is_active' => [
            'label' => 'Active',
            'tooltip' => 'Theme activation status',
            'help' => 'Solo i temi attivi possono essere utilizzati',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'preview' => [
            'label' => 'Anteprima',
            'tooltip' => 'Preview the theme',
            'icon' => 'heroicon-o-eye',
            'color' => 'primary',
        ],
        'duplicate' => [
            'label' => 'Duplica',
            'tooltip' => 'Create a copy of the theme',
            'icon' => 'heroicon-o-document-duplicate',
            'color' => 'info',
            'confirmation' => [
                'title' => 'Conferma duplicazione',
                'message' => 'Do you want to create a copy of this theme?',
                'confirm' => 'Yes, duplicate',
                'cancel' => 'No, annulla',
            ],
        ],
        'set_default' => [
            'label' => 'Imposta predefinito',
            'tooltip' => 'Imposta questo tema come predefinito',
            'icon' => 'heroicon-o-star',
            'color' => 'primary',
            'confirmation' => [
                'title' => 'Conferma impostazione predefinito',
                'message' => 'Do you want to set this theme as the default?',
                'confirm' => 'Yes, set',
                'cancel' => 'No, annulla',
            ],
        ],
    ],
    'messages' => [
        'created' => [
            'title' => 'Theme Created',
            'message' => 'The theme was created successfully',
        ],
        'updated' => [
            'title' => 'Theme Updated',
            'message' => 'The theme was updated successfully',
        ],
        'deleted' => [
            'title' => 'Theme Deleted',
            'message' => 'The theme was deleted successfully',
        ],
        'duplicated' => [
            'title' => 'Theme Duplicated',
            'message' => 'The theme was duplicated successfully',
        ],
        'preview' => [
            'title' => 'Theme Preview',
            'message' => 'This is a preview of how the theme will look',
        ],
        'set_default' => [
            'title' => 'Default Theme',
            'message' => 'The theme was set as the default',
        ],
    ],
    'model' => [
        'label' => 'Notification Theme',
        'singular' => 'notification theme',
        'plural' => 'Notification themes',
        'create' => 'New theme',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
];
