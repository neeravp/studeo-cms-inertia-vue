<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Studeo\Cms\Actions\CreateMenuAction;
use Studeo\Cms\Actions\CreatePageAction;
use Studeo\Cms\Data\CreateMenuInput;
use Studeo\Cms\Data\CreatePageInput;
use Studeo\Cms\Models\CmsMenu;
use Studeo\Cms\Models\CmsMenuItem;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('manages menus and menu items including page destinations, bounds, reorder, indent, and outdent', function (): void {
    actingAsCmsActor();

    $home = app(CreatePageAction::class)(CreatePageInput::fromValidated([
        'title' => 'Home',
        'slug' => 'home',
        'is_home' => true,
    ]), 'editor-1');

    post('/admin/cms/menus', [
        'key' => 'main_nav',
        'name' => 'Main Navigation',
        'max_root_items' => '2',
        'max_depth' => '2',
        'is_enabled' => true,
    ])->assertRedirect();

    $menu = CmsMenu::query()->where('key', 'main_nav')->firstOrFail();

    post("/admin/cms/menus/{$menu->id}/items", [
        'label' => 'Home Link',
        'destination_type' => 'page',
        'page_id' => (string) $home->id,
        'target' => '_self',
        'is_visible' => true,
    ])->assertRedirect("/admin/cms/menus?menu={$menu->id}");

    post("/admin/cms/menus/{$menu->id}/items", [
        'label' => 'Docs',
        'destination_type' => 'url',
        'url' => '/docs',
        'target' => '_blank',
        'is_visible' => true,
    ])->assertRedirect("/admin/cms/menus?menu={$menu->id}");

    $homeItem = CmsMenuItem::query()->where('menu_id', $menu->id)->where('label', 'Home Link')->firstOrFail();
    $docsItem = CmsMenuItem::query()->where('menu_id', $menu->id)->where('label', 'Docs')->firstOrFail();

    // Third root item exceeds max_root_items = 2.
    post("/admin/cms/menus/{$menu->id}/items", [
        'label' => 'Overflow Root',
        'destination_type' => 'url',
        'url' => '/overflow',
    ])->assertSessionHas('cms_error');

    expect(CmsMenuItem::query()->where('menu_id', $menu->id)->count())->toBe(2);

    post("/admin/cms/menus/{$menu->id}/items/{$docsItem->id}/move-up")->assertRedirect();
    expect($docsItem->fresh()?->position)->toBe(0);

    post("/admin/cms/menus/{$menu->id}/items/{$docsItem->id}/move-down")->assertRedirect();
    expect($docsItem->fresh()?->position)->toBe(1);

    post("/admin/cms/menus/{$menu->id}/items/{$docsItem->id}/indent")->assertRedirect();
    expect($docsItem->fresh()?->parent_id)->toBe($homeItem->id);

    get("/admin/cms/menus?menu={$menu->id}")
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/Menus')
            ->where('workspace.menu.key', 'main_nav')
            ->where('workspace.items.0.destination', '/')
            ->where('workspace.items.1.indent', 1),
        );

    post("/admin/cms/menus/{$menu->id}/items/{$docsItem->id}/outdent")->assertRedirect();
    expect($docsItem->fresh()?->parent_id)->toBeNull();
});

it('aborts HTTP 404 on every menu route and omits Menus navigation when cms.menus.enabled is false', function (): void {
    actingAsCmsActor();

    $menu = app(CreateMenuAction::class)(CreateMenuInput::fromValidated([
        'key' => 'footer_nav',
        'name' => 'Footer Nav',
    ]), 'editor-1');

    config()->set('cms.menus.enabled', false);

    get('/admin/cms/pages')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/Pages')
            ->where('shell.menusEnabled', false)
            ->missing('shell.routes.menusIndex'),
        );

    get('/admin/cms/menus')->assertNotFound();
    post('/admin/cms/menus', ['key' => 'x', 'name' => 'X'])->assertNotFound();
    post("/admin/cms/menus/{$menu->id}/items", ['label' => 'X', 'destination_type' => 'url', 'url' => '/x'])->assertNotFound();

    // EnsureCmsMenusEnabled runs before EnsureCmsAuthorized: guests also receive 404.
    actingAsCmsActor(null, false);
    get('/admin/cms/menus')->assertNotFound();
});
