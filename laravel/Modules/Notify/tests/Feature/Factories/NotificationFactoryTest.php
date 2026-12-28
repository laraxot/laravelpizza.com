<?php

declare(strict_types=1);

use Modules\Notify\Models\Notification;
use Modules\Notify\Tests\TestCase;

/*
 * La factory scrive le stesse colonne del canale `database` di SendNotificationAction.
 * Doc: Modules/Notify/docs/factories.md
 */
uses(TestCase::class);

it('crea una notifica con la factory e la rilegge dal database', function (): void {
    $notification = Notification::factory()->create();

    $stored = Notification::query()->find($notification->getKey());

    expect($stored)->toBeInstanceOf(Notification::class)
        ->and($stored?->id)->toBe($notification->id)
        ->and($stored?->notifiable_id)->toBe($notification->notifiable_id)
        ->and($stored?->channels)->toBe(['database'])
        ->and($stored?->status)->toBe('sent')
        ->and($stored?->data)->toHaveKey('subject')
        ->and($stored?->tenant_id)->toBeNull();
});
