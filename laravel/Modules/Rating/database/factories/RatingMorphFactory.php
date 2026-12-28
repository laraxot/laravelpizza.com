<?php

declare(strict_types=1);

namespace Modules\Rating\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Rating\Models\RatingMorph;

/** @extends Factory<RatingMorph> */
class RatingMorphFactory extends Factory
{
    protected $model = RatingMorph::class;

    public function definition(): array
    {
        // colonne vere di `rating_morph` (prima `name`, che la tabella non ha: ogni create() falliva)
        return [
            'value' => $this->faker->randomFloat(2, 1, 10),
            'note' => $this->faker->sentence(),
            'is_winner' => false,
            'reward' => 0,
        ];
    }
}
