<?php

declare(strict_types=1);

namespace Modules\Gdpr\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Gdpr\Models\Profile;

/**
 * Profilo dell'interessato (tabella `profiles` condivisa con il profilo del progetto).
 *
 * @extends Factory<Profile>
 *
 * @see Modules/Gdpr/docs/factories.md
 */
class ProfileFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Profile::class;

    /**
     * Con `profiles.id` stringa (UUID) la chiave va data qui: il modello Gdpr non la genera e la definizione vuota
     * inseriva righe con id '' (la prima rompeva l'elenco profili, la seconda falliva sulla chiave duplicata).
     * Con `id` auto-incrementale (altri progetti) resta al database.
     *
     * @return array<string, mixed>
     *
     * @see Modules/Gdpr/docs/factories.md
     */
    public function definition(): array
    {
        $key = $this->newModel()->getIncrementing() ? [] : ['id' => fake()->uuid()];

        return [
            ...$key,
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
        ];
    }
}
