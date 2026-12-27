<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Sistema',
        'label' => 'Notification Themes',
        'icon' => 'notify-theme-animated',
        'sort' => '50',
        'description' => 'Manage notification themes',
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
                'success' => [
                    'label' => 'Successo',
                    'tooltip' => 'Color for success messages',
                    'placeholder' => 'es: #7CBD5C',
                ],
                'warning' => [
                    'label' => 'Attenzione',
                    'tooltip' => 'Color for warning messages',
                    'placeholder' => 'es: #F5A623',
                ],
                'error' => [
                    'label' => 'Error',
                    'tooltip' => 'Color for error messages',
                    'placeholder' => 'es: #D0021B',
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
                'font_sizes' => [
                    'label' => 'Dimensioni font',
                    'tooltip' => 'Font sizes',
                    'options' => [
                        'small' => [
                            'label' => 'Piccolo',
                            'tooltip' => 'Small text (e.g. notes)',
                        ],
                        'normal' => [
                            'label' => 'Normale',
                            'tooltip' => 'Normal text',
                        ],
                        'large' => [
                            'label' => 'Grande',
                            'tooltip' => 'Large text (e.g. headings)',
                        ],
                    ],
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
                'spacing' => [
                    'label' => 'Spaziatura',
                    'tooltip' => 'Spaziatura tra gli elementi',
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
                'icons' => [
                    'label' => 'Icone',
                    'tooltip' => 'Theme icon set',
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
        'created_at' => [
            'label' => 'Created at',
        ],
        'from_email' => [
            'label' => 'Sender',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'lang' => [
            'label' => 'Language',
        ],
        'logo_src' => [
            'label' => 'Logo',
        ],
        'post_id' => [
            'label' => 'Content ID',
        ],
        'post_type' => [
            'label' => 'Content type',
        ],
        'subject' => [
            'label' => 'Subject',
        ],
        'theme' => [
            'label' => 'Theme',
        ],
        'type' => [
            'label' => 'Type',
        ],
        'updated_at' => [
            'label' => 'Updated at',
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
        'export' => [
            'label' => 'Esporta',
            'tooltip' => 'Export theme configuration',
            'icon' => 'heroicon-o-arrow-down-tray',
            'color' => 'success',
        ],
        'import' => [
            'label' => 'Importa',
            'tooltip' => 'Import theme configuration',
            'icon' => 'heroicon-o-arrow-up-tray',
            'color' => 'warning',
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
        'preview_title' => [
            'title' => 'Theme Preview',
            'message' => 'This is a preview of how the theme will look',
        ],
        'duplicated' => [
            'title' => 'Theme Duplicated',
            'message' => 'The theme was duplicated successfully',
        ],
        'export_success' => [
            'title' => 'Esportazione Completata',
            'message' => 'The theme configuration was exported successfully',
        ],
        'import_success' => [
            'title' => 'Importazione Completata',
            'message' => 'The theme configuration was imported successfully',
        ],
        'set_default_success' => [
            'title' => 'Default Theme',
            'message' => 'The theme was set as the default',
        ],
    ],
    'filters' => [
        'status' => [
            'label' => 'Status',
            'tooltip' => 'Filter by activation status',
        ],
        'type' => [
            'label' => 'Tipo',
            'tooltip' => 'Filter by theme type',
        ],
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
];
