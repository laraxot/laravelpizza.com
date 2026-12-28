<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait (getLabel/getColor/getIcon): values.<case>.<label|color|icon>
return [
    'values' => [
        'OfflineEventAttendanceMode' => [
            'label' => 'Sur place',
            'color' => 'primary',
            'icon' => 'heroicon-o-map-pin',
        ],
        'OnlineEventAttendanceMode' => [
            'label' => 'En ligne',
            'color' => 'success',
            'icon' => 'heroicon-o-computer-desktop',
        ],
        'MixedEventAttendanceMode' => [
            'label' => 'Mixte',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
    ],
];
