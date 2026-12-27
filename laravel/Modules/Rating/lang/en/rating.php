<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => [
            'label' => 'Rating',
        ],
    ],
    'navigation' => [
        'name' => [
            'label' => 'Rating',
        ],
        'plural' => [
            'label' => 'Rating',
        ],
        'group' => 'Voting options',
        'sort' => 33,
        'label' => 'Rating',
        'icon' => 'heroicon-o-star',
    ],
    'fields' => [
        'txt' => [
            'label' => 'Text',
        ],
        'brand' => [
            'label' => 'Brand',
        ],
        'model' => [
            'label' => 'Model',
        ],
        'description' => [
            'label' => 'Description',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'serial_number' => [
            'label' => 'Serial number',
        ],
        'inventory_number' => [
            'label' => 'Inventory code',
        ],
        'code' => [
            'label' => 'Identifier',
        ],
        'manufacturing_year' => [
            'label' => 'Year of manufacture',
        ],
        'purchase_year' => [
            'label' => 'Year of purchase',
        ],
        'is_enabled' => [
            'label' => 'Is it active?',
        ],
        'asset_type' => [
            'label' => 'Type',
        ],
        'area' => [
            'label' => 'Area',
        ],
        'parent' => [
            'label' => 'Parent asset',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'is_disabled' => [
            'label' => 'Disabled',
        ],
        'is_readonly' => [
            'label' => 'Read only',
        ],
        '_tpl' => [
            'label' => ' tpl',
        ],
        'ratings' => [
            'label' => 'Options',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'id' => [
            'label' => 'ID',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'title' => [
            'label' => 'Title',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'color' => [
            'label' => 'Colour',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'rating' => [
            'label' => 'Option',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'view' => [
            'label' => 'View',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'anno' => [
            'label' => 'Year',
        ],
        'type' => [
            'label' => 'Type',
        ],
        'rule' => [
            'label' => 'Rule',
        ],
        'disabled' => [
            'label' => 'Disabled',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'slug' => [
            'label' => 'Address (slug)',
        ],
        'order_column' => [
            'label' => 'Order',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'updated_at' => [
            'label' => 'Updated on',
        ],
        'pivot' => [
            'user' => [
                'name' => [
                    'label' => 'Name',
                ],
            ],
        ],
        'value' => [
            'label' => 'Value',
        ],
        'is_winner' => [
            'label' => 'Is winner',
        ],
        'reward' => [
            'label' => 'Reward',
        ],
    ],
    'actions' => [
        'enable' => [
            'cta' => [
                'label' => 'Activate',
            ],
            'label' => [
                'label' => 'Activate',
            ],
        ],
        'disable' => [
            'cta' => [
                'label' => 'Decommission',
            ],
            'label' => [
                'label' => 'Decommission',
            ],
        ],
        'import' => [
            'row_number' => [
                'label' => 'Row :row',
            ],
            'label' => [
                'label' => 'Import',
            ],
            'fields' => [
                'import_file' => [
                    'label' => 'Select an XLS or CSV file to upload',
                ],
            ],
        ],
        'export' => [
            'filename_prefix' => [
                'label' => 'Asset list as of',
            ],
            'label' => [
                'label' => 'Export',
            ],
            'columns' => [
                'brand' => [
                    'label' => 'Brand',
                ],
                'model' => [
                    'label' => 'Model',
                ],
                'description' => [
                    'label' => 'Description',
                ],
                'serial_number' => [
                    'label' => 'Serial number',
                ],
                'inventory_number' => [
                    'label' => 'Inventory code',
                ],
                'code' => [
                    'label' => 'Identifier',
                ],
                'manufacturing_year' => [
                    'label' => 'Year of manufacture',
                ],
                'purchase_year' => [
                    'label' => 'Year of purchase',
                ],
                'is_enabled' => [
                    'label' => 'Is it active?',
                ],
                'asset_type' => [
                    'label' => 'Type',
                ],
                'parent_inventory_number' => [
                    'label' => 'Parent inventory code',
                ],
            ],
        ],
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
            'label' => 'Delete',
        ],
        'edit' => [
            'tooltip' => '',
            'icon' => 'edit',
            'label' => 'Edit',
        ],
        'create' => [
            'label' => 'New',
            'icon' => 'create',
            'tooltip' => '',
        ],
        'layout' => [
            'label' => 'View',
            'icon' => 'layout',
            'tooltip' => '',
        ],
        'view' => [
            'label' => 'View',
            'icon' => 'view',
            'tooltip' => '',
        ],
        'logout' => [
            'tooltip' => '',
            'icon' => 'logout',
            'label' => 'Log out',
        ],
        'cancel' => [
            'tooltip' => '',
            'icon' => 'cancel',
            'label' => 'Cancel',
        ],
        'createAnother' => [
            'tooltip' => '',
            'icon' => 'createAnother',
            'label' => 'Save and create another',
        ],
        'profile' => [
            'tooltip' => '',
            'icon' => 'profile',
            'label' => 'Profile',
        ],
        'save' => [
            'label' => 'Save',
            'icon' => 'save',
            'tooltip' => '',
        ],
        'applyFilters' => [
            'label' => 'Apply filters',
            'icon' => 'applyFilters',
            'tooltip' => '',
        ],
        'openFilters' => [
            'label' => 'Filters',
            'icon' => 'openFilters',
            'tooltip' => '',
        ],
        'resetFilters' => [
            'label' => 'Reset filters',
            'icon' => 'resetFilters',
            'tooltip' => '',
        ],
        'applyTableColumnManager' => [
            'label' => 'Apply columns',
            'icon' => 'applyTableColumnManager',
            'tooltip' => '',
        ],
        'openColumnManager' => [
            'label' => 'Choose columns',
            'icon' => 'openColumnManager',
            'tooltip' => '',
        ],
        'resetColumnManager' => [
            'label' => 'Reset columns',
            'icon' => 'resetColumnManager',
            'tooltip' => '',
        ],
        'reorderRecords' => [
            'label' => 'Reorder',
            'icon' => 'reorderRecords',
            'tooltip' => '',
        ],
    ],
    'widgets' => [
        'child_assets' => [
            'label' => 'Child assets',
        ],
    ],
    'exceptions' => [
        'mandatory_data' => [
            'label' => '{1} Required field missing|{2} 2 required fields missing|{3} 3 required fields missing|[4,*] Several required fields missing',
        ],
    ],
    'label' => 'Rating',
];
