<?php

declare(strict_types=1);

use Modules\User\Actions\Auth\GetPostLoginUrlAction;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Pagina d'arrivo dopo la registrazione: `auth.post_register_path` del tenant, altrimenti quella del login.
 *
 * @see Modules/User/docs/contracts/get-post-login-url-action.md
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

test('registration lands where login does when the tenant sets nothing', function (): void {
    config(['auth.post_login_path' => '/events/my', 'auth.post_register_path' => null]);

    expect(app(GetPostLoginUrlAction::class)->forRegistration())
        ->toBe(app(GetPostLoginUrlAction::class)->execute())
        ->toEndWith('/it/events/my');
});

test('a tenant can send new accounts to another page', function (): void {
    config(['auth.post_login_path' => '/events/my', 'auth.post_register_path' => '/profile/edit']);

    expect(app(GetPostLoginUrlAction::class)->forRegistration())->toEndWith('/it/profile/edit')
        ->and(app(GetPostLoginUrlAction::class)->execute())->toEndWith('/it/events/my');
});
