<?php

declare(strict_types=1);

return [
    'navigation' => ['label' => 'Social posts', 'plural_label' => 'Social posts', 'group' => 'Promotion', 'icon' => 'heroicon-o-megaphone', 'sort' => 10],
    'label' => 'Social post',
    'plural_label' => 'Social posts',
    'published' => 'Post published',
    'status' => ['draft' => 'Draft', 'published' => 'Published', 'failed' => 'Failed'],
    'fields' => [
        'channel' => ['label' => 'Channel'],
        'text' => ['label' => 'Text', 'helper_text' => 'The link is added at the end if missing.'],
        'url' => ['label' => 'Link'],
        'status' => ['label' => 'Status'],
        'created_at' => ['label' => 'Created on'],
        'value' => ['label' => 'Value'],
    ],
    'actions' => [
        'edit' => ['label' => 'Edit'],
        'publish' => ['label' => 'Publish on Telegram', 'modal_heading' => 'Publish this post?'],
        'share' => ['label' => 'Open in the social network'],
        'mark_published' => ['label' => 'Mark as published'],
        'delete' => ['label' => 'Discard'],
        'more' => ['label' => 'More'],
        'applyFilters' => ['label' => 'Apply filters'],
        'resetFilters' => ['label' => 'Reset'],
        'openFilters' => ['label' => 'Filters'],
        'applyTableColumnManager' => ['label' => 'Apply'],
        'openColumnManager' => ['label' => 'Columns'],
        'resetColumnManager' => ['label' => 'Reset columns'],
        'reorderRecords' => ['label' => 'Reorder'],
        'profile' => ['label' => 'Profile'],
        'logout' => ['label' => 'Log out'],
        'layout' => ['label' => 'Change view'],
    ],
    'filters' => ['status' => ['label' => 'Status']],
];
