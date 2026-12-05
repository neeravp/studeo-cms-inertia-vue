<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Studeo\Cms\Actions\CreateFragmentAction;
use Studeo\Cms\Actions\CreateMenuAction;
use Studeo\Cms\Actions\CreatePageAction;
use Studeo\Cms\Data\CreateFragmentInput;
use Studeo\Cms\Data\CreateMenuInput;
use Studeo\Cms\Data\CreatePageInput;
use Studeo\Cms\Models\CmsFragment;
use Studeo\Cms\Models\CmsMenu;
use Studeo\Cms\Models\CmsMenuItem;

use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('blocks page create/delete and structural mutations while allowing copy updates and sibling reordering under structure freeze', function (): void {
    actingAsCmsActor();

    $first = app(CreatePageAction::class)(CreatePageInput::fromValidated(['title' => 'One', 'slug' => 'one']), 'editor-1');
    $second = app(CreatePageAction::class)(CreatePageInput::fromValidated(['title' => 'Two', 'slug' => 'two']), 'editor-1');

    config()->set('cms.structure.frozen', true);

    get('/admin/cms/pages')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/Pages')
            ->where('shell.structureFrozen', true)
            ->where('shell.capabilities.canCreatePage', false)
            ->where('shell.capabilities.canDeletePage', false)
            ->where('shell.capabilities.canUpdatePage', true),
        );

    post('/admin/cms/pages', ['title' => 'Three', 'slug' => 'three'])->assertSessionHas('cms_error');
    delete("/admin/cms/pages/{$first->id}")->assertSessionHas('cms_error');
    patch("/admin/cms/pages/{$first->id}", ['slug' => 'tampered'])->assertSessionHas('cms_error');
    expect($first->fresh()?->slug)->toBe('one');

    // Copy update & sibling reorder succeed under freeze.
    patch("/admin/cms/pages/{$first->id}", ['title' => 'One Revised'])->assertSessionHas('cms_status', 'Page updated.');
    expect($first->fresh()?->title)->toBe('One Revised');

    post("/admin/cms/pages/{$second->id}/move-up")->assertSessionHas('cms_status', 'Page order updated.');
    expect($second->fresh()?->position)->toBe(0)
        ->and($first->fresh()?->position)->toBe(1);
});

it('freezes fragment and menu container structure while keeping menu items and non-structural edits enabled', function (): void {
    actingAsCmsActor();

    $fragment = app(CreateFragmentAction::class)(CreateFragmentInput::fromValidated([
        'key' => 'site_footer',
        'name' => 'Site Footer',
    ]), 'editor-1');

    $menu = app(CreateMenuAction::class)(CreateMenuInput::fromValidated([
        'key' => 'main_nav',
        'name' => 'Main Nav',
        'max_root_items' => 4,
        'max_depth' => 2,
    ]), 'editor-1');

    config()->set('cms.structure.frozen', true);

    patch("/admin/cms/fragments/{$fragment->id}", ['key' => 'tampered'])->assertSessionHas('cms_error');
    patch("/admin/cms/fragments/{$fragment->id}", ['name' => 'Footer Copy'])->assertSessionHas('cms_status');
    expect($fragment->fresh()?->key)->toBe('site_footer')
        ->and($fragment->fresh()?->name)->toBe('Footer Copy');

    patch("/admin/cms/menus/{$menu->id}", ['key' => 'tampered'])->assertSessionHas('cms_error');
    delete("/admin/cms/menus/{$menu->id}")->assertSessionHas('cms_error');
    patch("/admin/cms/menus/{$menu->id}", ['name' => 'Primary Nav'])->assertSessionHas('cms_status');
    expect(CmsMenu::query()->findOrFail($menu->id)->name)->toBe('Primary Nav');

    post("/admin/cms/menus/{$menu->id}/items", [
        'label' => 'Contact',
        'destination_type' => 'url',
        'url' => '/contact',
    ])->assertSessionHas('cms_status', 'Menu item added.');

    $item = CmsMenuItem::query()->where('menu_id', $menu->id)->firstOrFail();
    delete("/admin/cms/menus/{$menu->id}/items/{$item->id}")->assertSessionHas('cms_status', 'Menu item deleted.');
    expect(CmsMenuItem::query()->where('menu_id', $menu->id)->count())->toBe(0);
    expect(CmsFragment::query()->whereKey($fragment->id)->exists())->toBeTrue();
});
