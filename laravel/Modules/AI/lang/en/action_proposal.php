<?php

declare(strict_types=1);

return [
    'label' => 'AI Action Proposal',
    'plural_label' => 'AI Action Proposals',
    'navigation_group' => 'AI Assistant',
    'fields' => [
        'section' => [
            'label' => 'Proposal details',
        ],
        'thread' => [
            'label' => 'Thread',
        ],
        'type' => [
            'label' => 'Type',
        ],
        'status' => [
            'label' => 'Status',
        ],
        'preview' => [
            'label' => 'Preview',
        ],
        'error' => [
            'label' => 'Error',
        ],
        'confirmed_at' => [
            'label' => 'Confirmed at',
        ],
        'executed_at' => [
            'label' => 'Executed at',
        ],
    ],
    'statuses' => [
        'pending' => 'Pending',
        'cancelled' => 'Rejected',
        'confirmed' => 'Confirmed',
        'executed' => 'Executed',
        'failed' => 'Failed',
    ],
    'actions' => [
        'confirm' => 'Confirm',
        'cancel' => 'Reject',
        'confirm_heading' => 'Confirm the proposal?',
        'confirm_description' => 'The action proposed by the AI will run immediately and cannot be undone. Check the preview and sources before confirming.',
        'cancel_heading' => 'Reject the proposal?',
        'cancel_description' => 'Nothing will be executed. You can decide manually.',
        'confirmed' => 'Proposal executed',
        'failed' => 'The proposal was not executed',
        'rejected' => 'Proposal rejected',
    ],
    'details' => [
        'sources' => 'Sources consulted',
        'explanation' => 'Explanation',
    ],
];
