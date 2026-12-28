<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'To confirm',
        'label' => 'AI proposals',
        'sort' => 10,
        'icon' => 'heroicon-o-sparkles',
    ],
    'label' => 'AI proposal',
    'plural_label' => 'AI proposals',
    'fields' => [
        'id' => ['label' => 'No.'],
        'thread' => ['label' => 'Conversation', 'public_id' => ['label' => 'Conversation']],
        'type' => ['label' => 'Proposes'],
        'status' => ['label' => 'Status'],
        'preview' => ['label' => 'Proposal'],
        'payload' => ['label' => 'Proposal data'],
        'result' => ['label' => 'Result'],
        'error' => ['label' => 'Error'],
        'confirmed_at' => ['label' => 'Confirmed at'],
        'executed_at' => ['label' => 'Executed at'],
        'created_at' => ['label' => 'Proposed at'],
        'updated_at' => ['label' => 'Updated at'],
    ],
    'actions' => [
        'back' => ['label' => 'Back'],
        'profile' => ['label' => 'Profile'],
        'logout' => ['label' => 'Log out'],
        'reorderRecords' => ['label' => 'Reorder'],
    ],
];
