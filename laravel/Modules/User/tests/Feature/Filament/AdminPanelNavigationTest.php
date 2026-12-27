<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Modules\User\Enums\UserNavigationGroup;
use Modules\User\Filament\Resources\AuthenticationLogResource;
use Modules\User\Filament\Resources\RoleResource;
use Modules\User\Filament\Resources\UserResource;
use Modules\User\Filament\Resources\UserResource\Tables\UsersTable;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * Pannello Utenti (Modules/User/docs/admin-panel-navigation.md): gruppi del menu da un solo enum tradotto, azioni per
 * riga raggruppate, "Disattiva" senza l'icona del cestino.
 */
it('puts the people and access resources in the translated enum groups', function (): void {
    expect(UserResource::getNavigationGroup())->toBe(UserNavigationGroup::People)
        ->and(RoleResource::getNavigationGroup())->toBe(UserNavigationGroup::People)
        ->and(AuthenticationLogResource::getNavigationGroup())->toBe(UserNavigationGroup::Access)
        ->and(UserNavigationGroup::People->getLabel())->not->toContain('navigation_group');
});

it('keeps only the edit action on the user row and groups the others', function (): void {
    $actions = app(UsersTable::class)->getTableActions();

    expect(array_keys($actions))->toBe(['edit', 'more'])
        ->and($actions['more'])->toBeInstanceOf(ActionGroup::class);

    $deactivate = collect($actions['more']->getActions())
        ->first(static fn (mixed $action): bool => $action instanceof Action && $action->getName() === 'deactivate');

    expect($deactivate)->toBeInstanceOf(Action::class)
        ->and($deactivate->getIcon())->toBe('heroicon-o-no-symbol');
});
