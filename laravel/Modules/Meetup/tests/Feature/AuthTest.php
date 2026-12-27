<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature;

use Modules\Meetup\Tests\TestCase;

uses(TestCase::class);

test('login route is accessible and has correct UI', function () {
    $response = $this->get('/it/auth/login');
    $response->assertStatus(200)
        ->assertSee('Accedi')
        ->assertSee('Indirizzo email')
        ->assertSee('Password');
});

test('register route is accessible and has correct UI', function () {
    $response = $this->get('/it/auth/register');
    $response->assertStatus(200);
    $response->assertSee('Registrati');
    $response->assertDontSee('Sign up');
    // Registrazione corta (#619): niente nome, cognome e conferma password; si aggiungono dopo nel profilo.
    $response->assertDontSee('Cognome');
    $response->assertDontSee('Conferma password');
    $response->assertSee('Nome, foto e biografia li aggiungi dopo, dal tuo profilo.');
    // Etichetta del widget Gdpr ("Indirizzo email"): story 7-10, un solo titolo "Crea l'account"
    $response->assertSee('Indirizzo email');
    $response->assertSee('Password');
    $response->assertSee('Crea l&#039;account', false);
});
