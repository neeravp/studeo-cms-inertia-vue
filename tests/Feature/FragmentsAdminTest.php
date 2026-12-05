<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Studeo\Cms\Models\CmsFragment;

use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('manages fragments CRUD, toggle, and visual editor delegation', function (): void {
    actingAsCmsActor();

    post('/admin/cms/fragments', [
        'key' => 'hero_banner',
        'name' => 'Hero Banner',
        'description' => 'Homepage hero copy',
        'is_enabled' => true,
    ])->assertRedirect('/admin/cms/fragments');

    $fragment = CmsFragment::query()->where('key', 'hero_banner')->firstOrFail();

    get('/admin/cms/fragments')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/Fragments')
            ->has('rows', 1)
            ->where('rows.0.key', 'hero_banner'),
        );

    patch("/admin/cms/fragments/{$fragment->id}", ['name' => 'Updated Hero'])
        ->assertRedirect('/admin/cms/fragments');
    expect($fragment->fresh()?->name)->toBe('Updated Hero');

    post("/admin/cms/fragments/{$fragment->id}/toggle")
        ->assertRedirect('/admin/cms/fragments')
        ->assertSessionHas('cms_status', 'Fragment disabled.');
    expect($fragment->fresh()?->is_enabled)->toBeFalse();

    get("/admin/cms/fragments/{$fragment->id}/edit")
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/FragmentEditor')
            ->where('fragmentKey', 'hero_banner')
            ->where('contentAuthorized', true)
            ->where('editor.editable', true),
        );

    config()->set('cms-inertia-vue.fragment_editor_component', 'Custom/HostFragmentEditor');

    get("/admin/cms/fragments/{$fragment->id}/edit")
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Custom/HostFragmentEditor')
            ->where('fragment.key', 'hero_banner'),
        );

    delete("/admin/cms/fragments/{$fragment->id}")->assertRedirect('/admin/cms/fragments');
    expect(CmsFragment::query()->find($fragment->id))->toBeNull();
});
