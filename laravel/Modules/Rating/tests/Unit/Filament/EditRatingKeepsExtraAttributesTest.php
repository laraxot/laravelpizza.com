<?php

declare(strict_types=1);

use Modules\Rating\Filament\Resources\RatingResource\Pages\BaseEditRating;
use Modules\Rating\Models\Rating;
use Modules\Rating\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Safe\json_encode;

// Ogni file dichiara il suo TestCase (tests/Pest.php): senza, il test girava con l'applicazione lasciata dal file
// precedente e Rating restava a meta' del boot, facendo fallire i test successivi.
uses(TestCase::class);

/*
 * Modificare un criterio (es. il testo) non deve cancellare le chiavi di `extra_attributes` che il form non mostra
 * (peso, kind, source_field, converted_in): prima il JSON veniva sostituito da {anno, type} e compila1 perdeva
 * peso e punteggio (rating 3, 2026-12-09). Test puro: nessuna query.
 *
 * @see Modules/Rating/docs/adr/0007-form-extra-attributes-si-uniscono.md
 */

it('unisce extra_attributes del form a quelli salvati', function (): void {
    $rating = new Rating;
    $rating->setRawAttributes([
        'id' => 3,
        'extra_attributes' => json_encode([
            'anno' => 2025,
            'type' => null,
            'peso' => 60,
            'kind' => 'source',
            'converted_in' => 4,
        ]),
    ]);

    $page = new class extends BaseEditRating
    {
        // ...
    };
    $page->record = $rating;

    $method = new ReflectionMethod($page, 'mutateFormDataBeforeSave');
    $data = $method->invoke($page, [
        'txt' => '<p>nuovo testo</p>',
        'extra_attributes' => [
            'anno' => 2026,
            'type' => null,
        ],
    ]);

    Assert::isArray($data);
    expect($data['txt'])->toBe('<p>nuovo testo</p>')
        ->and($data['extra_attributes'])->toBe([
            'anno' => 2026,
            'type' => null,
            'peso' => 60,
            'kind' => 'source',
            'converted_in' => 4,
        ]);
});
