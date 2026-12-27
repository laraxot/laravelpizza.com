<?php

declare(strict_types=1);
use Illuminate\Support\Facades\Facade;
use Modules\Xot\Actions\Pdf\MakePdfSpatieTestAction;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\HttpFoundation\StreamedResponse;

uses(TestCase::class);

/*
 * spatie/laravel-pdf e' opzionale: Xot non lo richiede e un progetto lo installa solo se usa questo motore.
 * Con il pacchetto si verifica la risposta; senza, che l'Action lo dica chiaramente invece di un errore generico.
 */
it('builds a streamed pdf download response for the generic test view', function (): void {
    if (! class_exists('Spatie\\LaravelPdf\\Facades\\Pdf')) {
        $this->markTestSkipped('spatie/laravel-pdf non e\' installato in questo progetto.');
    }
    Facade::setFacadeApplication(app());

    $response = app(MakePdfSpatieTestAction::class)->execute([
        'document_id' => 'demo-001',
        'report_name' => 'Generic PDF Test',
        'generated_for' => 'unit-test',
    ]);

    Assert::assertInstanceOf(StreamedResponse::class, $response);
    Assert::assertSame('application/pdf', $response->headers->get('Content-Type'));
    Assert::assertStringContainsString('spatie-pdf-test.pdf', (string) $response->headers->get('content-disposition'));
});

it('says the optional package is missing instead of failing later', function (): void {
    if (class_exists('Spatie\\LaravelPdf\\Facades\\Pdf')) {
        $this->markTestSkipped('spatie/laravel-pdf e\' installato: il ramo "pacchetto assente" non si osserva.');
    }

    expect(fn (): StreamedResponse => app(MakePdfSpatieTestAction::class)->execute())
        ->toThrow(RuntimeException::class, 'spatie/laravel-pdf facade is not available.');
});
