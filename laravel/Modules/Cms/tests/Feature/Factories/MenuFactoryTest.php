<?php

declare(strict_types=1);

use Modules\Cms\Models\Menu;
use Modules\Cms\Tests\TestCase;

/*
 * Menu e' un modello Sushi su file JSON: la factory usa solo le colonne di `Menu::$schema`.
 * `create()` scrive il file nella cartella del tenant, `delete()` lo toglie.
 * Doc: Modules/Cms/docs/factories.md
 */
uses(TestCase::class);

it('crea un menu con la factory, lo rilegge e cancellandolo toglie il file', function (): void {
    $menu = Menu::factory()->create();
    $file = $menu->getJsonFile();

    try {
        expect(is_file($file))->toBeTrue();

        $stored = Menu::query()->find($menu->getKey());

        expect($stored)->toBeInstanceOf(Menu::class)
            ->and($stored?->title)->toBe($menu->title);
    } finally {
        $menu->delete();
    }

    expect(is_file($file))->toBeFalse();
});
