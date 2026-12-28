<?php

declare(strict_types=1);

namespace Modules\Notify\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Notify\Enums\NotificationStatusEnum;
use Modules\Notify\Models\Notification;
use Modules\User\Models\User;

/**
 * Notifica salvata dal canale `database` di SendNotificationAction: stesse colonne, stessi valori.
 *
 * @extends Factory<Notification>
 *
 * @see Modules/Notify/docs/factories.md
 */
class NotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Notification::class;

    /**
     * `data` passa come array: il modello lo serializza con il cast (una stringa JSON verrebbe codificata due volte).
     *
     * @return array<string, mixed>
     *
     * @see Modules/Notify/docs/factories.md
     */
    public function definition(): array
    {
        $userId = fake()->uuid();

        return [
            'id' => fake()->uuid(),
            'type' => 'generic',
            'notifiable_type' => User::class,
            'notifiable_id' => $userId,
            'user_id' => $userId,
            'message' => $this->faker->sentence(),
            'channels' => ['database'],
            'status' => NotificationStatusEnum::SENT->value,
            'sent_at' => now(),
            'data' => ['subject' => $this->faker->sentence(4), 'body_text' => $this->faker->sentence()],
            'read_at' => null,
        ];
    }
}
