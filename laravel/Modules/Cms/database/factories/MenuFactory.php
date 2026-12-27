<?php

declare(strict_types=1);

namespace Modules\Cms\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Cms\Models\Menu;

/**
 * Menu CMS: modello Sushi letto da `database/content/menus/*.json`, colonne = `Menu::$schema`.
 *
 * Attenzione: `create()` scrive davvero il file JSON nella cartella del tenant (SushiToJsons);
 * chi la usa in un test cancella il record alla fine (`delete()` toglie il file).
 *
 * @extends Factory<Menu>
 *
 * @see Modules/Cms/docs/factories.md
 */
class MenuFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Menu>
     */
    protected $model = Menu::class;

    /**
     * Solo colonne di `Menu::$schema`: `name` e `items` (della vecchia tabella `menus`) non ci sono e l'insert
     * nella tabella Sushi falliva con "table menus has no column named name".
     *
     * @return array<string, mixed>
     *
     * @see Modules/Cms/docs/factories.md
     */
    public function definition(): array
    {
        return [
            'title' => 'menu-'.fake()->unique()->slug(2),
            'parent_id' => null,
        ];
    }
}
