<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Facades\Filament;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\Xot\Actions\Panel\GetAccessiblePanelsAction;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Panels\XotPanel;

uses(TestCase::class);

/*
 * Back office di LaravelPizza (story 7-11): pannelli e componenti tolti per il tenant (config/local/laravelpizza/xra.php),
 * hub di /admin per il super-admin, organizzatore dritto nel suo pannello.
 * Regola generica: Modules/Xot/docs/panels-per-tenant.md; scelte del sito: Modules/Meetup/docs/back-office-panels.md
 */
function backOfficeUser(string $role): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::query()->firstOrCreate(['name' => $role, 'guard_name' => 'web']));

    return $user;
}

test('the panels LaravelPizza does not use are not registered', function (string $panel): void {
    expect(XotData::make()->disabled_panels)->toContain($panel)
        ->and(Filament::getPanel($panel, isStrict: true))->toBeNull();
})->with(['ai::admin', 'rating::admin', 'seo::admin', 'tenant::admin', 'ui::admin']);

test('the panels LaravelPizza uses are still registered as XotPanel', function (string $panel): void {
    expect(Filament::getPanel($panel, isStrict: true))->toBeInstanceOf(XotPanel::class);
})->with(['meetup::admin', 'user::admin', 'cms::admin', 'notify::admin', 'geo::admin']);

test('test pages and other projects integrations are hidden from the panels', function (string $panel, string $component): void {
    $classes = array_map(class_basename(...), [
        ...Filament::getPanel($panel)->getPages(),
        ...Filament::getPanel($panel)->getResources(),
    ]);

    expect($classes)->not->toContain($component);
})->with([
    ['geo::admin', 'DotswanMap'],
    ['geo::admin', 'LatLng'],
    ['notify::admin', 'SendAwsEmailPage'],
    ['notify::admin', 'Test'],
    ['user::admin', 'OauthClientResource'],
    ['user::admin', 'TeamResource'],
    ['user::admin', 'Passport'],
]);

test('hidden pages have no route', function (): void {
    $this->actingAs(backOfficeUser('super-admin'))
        ->get('/notify/admin/test')
        ->assertNotFound();
});

test('the super-admin gets the panels hub on /admin, with the organizer area first', function (): void {
    $user = backOfficeUser('super-admin');

    $panels = app(GetAccessiblePanelsAction::class)->execute($user);
    expect($panels[0]['id'])->toBe('meetup::admin')
        ->and($panels[0]['title'])->toBe((string) __('meetup::panel.hub_card.title'))
        ->and(array_column($panels, 'id'))->not->toContain('admin')
        ->and(array_column($panels, 'id'))->not->toContain('rating::admin');

    $this->actingAs($user)
        ->get('/admin')
        ->assertOk()
        ->assertSee((string) __('meetup::panel.hub_card.title'))
        ->assertSee('/user/admin', escape: false);
});

test('the organizer with a single panel is sent straight to it', function (): void {
    $user = backOfficeUser('meetup::admin');

    expect(array_column(app(GetAccessiblePanelsAction::class)->execute($user), 'id'))->toBe(['meetup::admin']);

    $this->actingAs($user)
        ->get('/admin')
        ->assertRedirect(Filament::getPanel('meetup::admin')->getUrl());
});

test('the organizer area has a non technical sidebar title', function (): void {
    $this->actingAs(backOfficeUser('meetup::admin'))
        ->get('/meetup/admin')
        ->assertOk()
        ->assertSee((string) __('meetup::panel.sidebar_title'))
        ->assertDontSee('Meetup · ');
});
