<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature;

use Modules\Meetup\Tests\TestCase;

uses(TestCase::class);

test('can access terms page', function (): void {
    $response = $this->get('/it/terms');
    $response->assertStatus(200)
        ->assertSee('Termini e condizioni')
        ->assertDontSee('Contenuto dei termini e condizioni');
});

test('can access privacy page', function (): void {
    $response = $this->get('/it/privacy');
    $response->assertStatus(200)
        ->assertSee('Informativa sulla privacy')
        ->assertSee('Garante per la protezione dei dati personali')
        ->assertDontSee("Contenuto dell'informativa");
});

test('the cookie policy linked by the cookie notice exists in both languages', function (string $locale): void {
    $this->get('/'.$locale.'/cookie-policy')->assertOk()->assertSee('XSRF-TOKEN');
})->with(['it', 'en']);

test('a container path with no model and no CMS page is a 404, not an empty page', function (string $path): void {
    // Prima ResolvePageAction ripiegava su uno slug inesistente e la pagina usciva vuota con 200 (soft 404).
    $this->get('/it/'.$path)->assertNotFound();
})->with(['genesis/about', 'area-personale/pratiche', 'pages/does-not-exist']);

test('the home page is full width when it has no sidebar blocks', function (): void {
    // home.json non ha sidebar_blocks: niente colonna laterale vuota accanto al hero (Themes/Meetup/docs/home-layout.md)
    $html = (string) $this->get('/it')->assertOk()->getContent();

    expect($html)->not->toContain('lg:col-span-3')
        ->and($html)->not->toContain('min-h-screen bg-gray-100');
});
