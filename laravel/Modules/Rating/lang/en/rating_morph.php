<?php

declare(strict_types=1);

return [
    'pages' => 'Pages',
    'widgets' => 'Widget',
    'navigation' => [
        'name' => 'Rating pivot',
        'plural' => 'Rating pivot',
        'group' => [
            'name' => 'Rating management',
        ],
        'label' => 'Rating morph',
        'sort' => 6,
        'icon' => 'heroicon-o-star',
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
            'placeholder' => 'Enter the name',
            'help_text' => 'Unique name of the item',
        ],
        'guard_name' => [
            'label' => 'Guard',
            'placeholder' => 'Select the guard',
            'help_text' => 'Defines the security context',
        ],
        'permissions' => [
            'label' => 'Permissions',
            'placeholder' => 'Select the permissions',
            'help_text' => 'Permissions linked to the item',
        ],
        'updated_at' => [
            'label' => 'Updated on',
            'help_text' => 'Date and time of the last update',
        ],
        'first_name' => [
            'label' => 'Name',
            'placeholder' => 'Enter the name',
        ],
        'last_name' => [
            'label' => 'Last name',
            'placeholder' => 'Enter the last name',
        ],
        'select_all' => [
            'label' => 'Select all',
            'message' => 'Select all available items',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'rating_id' => [
            'label' => 'Rating id',
        ],
        'model_type' => [
            'label' => 'Model type',
        ],
        'model_id' => [
            'label' => 'Model ID',
        ],
        'user_id' => [
            'label' => 'User',
        ],
        'value' => [
            'label' => 'Value',
        ],
        'note' => [
            'label' => 'Note',
        ],
        'is_winner' => [
            'label' => 'Winner',
        ],
        'reward' => [
            'label' => 'Reward',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'rating' => [
            'label' => 'Rating',
        ],
        'ratingable_type' => [
            'label' => 'Ratingable type',
        ],
        'ratingable_id' => [
            'label' => 'Ratingable id',
        ],
    ],
    'actions' => [
        'import' => [
            'label' => 'Import',
            'description' => 'Upload a file to import data',
            'fields' => [
                'import_file' => [
                    'label' => 'File to import',
                    'placeholder' => 'Select an XLS or CSV file',
                    'help_text' => 'Must be a valid CSV or Excel file',
                ],
            ],
            'messages' => [
                'success' => 'Import completed successfully',
                'error' => 'Error during import',
            ],
        ],
        'export' => [
            'label' => 'Export',
            'description' => 'Export the data to a file',
            'filename_prefix' => 'Areas as of',
            'columns' => [
                'name' => [
                    'label' => 'Area name',
                ],
                'parent_name' => [
                    'label' => 'Parent area name',
                ],
            ],
            'messages' => [
                'success' => 'Export completed successfully',
                'error' => 'Error during export',
            ],
        ],
        'delete' => [
            'label' => 'Delete',
            'confirmation' => 'Are you sure you want to delete this item?',
            'messages' => [
                'success' => 'Item deleted successfully',
                'error' => 'Error while deleting',
            ],
            'icon' => 'delete',
            'tooltip' => 'Delete',
        ],
        'edit' => [
            'label' => 'Edit',
            'description' => 'Edit the item details',
            'messages' => [
                'success' => 'Changes saved successfully',
                'error' => 'Error while saving',
            ],
            'icon' => 'edit',
            'tooltip' => 'Edit',
        ],
        'create' => [
            'label' => 'Create',
            'description' => 'Add a new item',
            'messages' => [
                'success' => 'Item created successfully',
                'error' => 'Error while creating',
            ],
            'icon' => 'create',
            'tooltip' => 'Create',
        ],
        'logout' => [
            'tooltip' => 'Log out',
            'icon' => 'logout',
            'label' => 'Log out',
        ],
        'view' => [
            'label' => 'View',
            'icon' => 'view',
            'tooltip' => 'View',
        ],
        'layout' => [
            'icon' => 'layout',
            'label' => 'Layout',
            'tooltip' => '',
        ],
        'applyFilters' => [
            'label' => 'Apply filters',
            'icon' => 'applyFilters',
            'tooltip' => 'Apply filters',
        ],
        'openFilters' => [
            'label' => 'Filters',
            'icon' => 'openFilters',
            'tooltip' => 'Filters',
        ],
        'resetFilters' => [
            'label' => 'Reset filters',
            'icon' => 'resetFilters',
            'tooltip' => 'Reset filters',
        ],
        'applyTableColumnManager' => [
            'label' => 'Apply columns',
            'icon' => 'applyTableColumnManager',
            'tooltip' => 'Apply columns',
        ],
        'openColumnManager' => [
            'label' => 'Choose columns',
            'icon' => 'openColumnManager',
            'tooltip' => 'Choose columns',
        ],
        'resetColumnManager' => [
            'label' => 'Reset columns',
            'icon' => 'resetColumnManager',
            'tooltip' => 'Reset columns',
        ],
        'reorderRecords' => [
            'label' => 'Reorder',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'createAnother' => [
            'label' => 'Create & create another',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
    ],
];
