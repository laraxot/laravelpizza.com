<?php

declare(strict_types=1);

use Modules\Gdpr\Models\Profile;
use Modules\Gdpr\Tests\TestCase;

/*
 * La factory del profilo Gdpr dà la chiave quando `profiles.id` è una stringa: mai righe con id vuoto.
 * Doc: Modules/Gdpr/docs/factories.md
 */
uses(TestCase::class);

beforeEach(function (): void {
    (new Profile)->getConnection()->beginTransaction();
});

afterEach(function (): void {
    (new Profile)->getConnection()->rollBack();
});

it('crea un profilo con la factory e lo rilegge dal database', function (): void {
    $profile = Profile::factory()->create();

    expect((string) $profile->getKey())->not->toBe('');

    $stored = Profile::query()->find($profile->getKey());

    expect($stored)->toBeInstanceOf(Profile::class)
        ->and($stored?->email)->toBe($profile->email);
});

it('crea due profili con chiavi diverse', function (): void {
    [$first, $second] = Profile::factory()->count(2)->create()->all();

    expect($first->getKey())->not->toBe($second->getKey());
});
