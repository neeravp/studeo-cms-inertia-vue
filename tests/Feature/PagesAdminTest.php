<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia;
use Studeo\Cms\Actions\CreatePageAction;
use Studeo\Cms\Data\CreatePageInput;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Enums\CmsPageStatus;
use Studeo\Cms\Models\CmsPage;

use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\getJson;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

it('fails closed on admin pages routes for guests and unauthorized actors', function (): void {
    Route::get('/login', static fn (): string => 'login')->name('login');
    app('router')->getRoutes()->refreshNameLookups();

    get('/admin/cms/pages')->assertRedirect('/login');

    actingAsCmsActor('viewer-only', [CmsAbility::FragmentView->value]);
    get('/admin/cms/pages')->assertForbidden();
    post('/admin/cms/pages', ['title' => 'Nope', 'slug' => 'nope'])->assertForbidden();
});

it('creates, updates, filters, previews SEO, publishes, unpublishes, reorders siblings, and deletes pages', function (): void {
    actingAsCmsActor();

    post('/admin/cms/pages', [
        'title' => 'First Page',
        'slug' => 'first-page',
        'seo_title' => 'First SEO',
    ])->assertRedirect('/admin/cms/pages');

    post('/admin/cms/pages', [
        'title' => 'Second Page',
        'slug' => 'second-page',
        'seo_title' => 'Second SEO',
    ])->assertRedirect('/admin/cms/pages');

    $first = CmsPage::query()->where('slug', 'first-page')->firstOrFail();
    $second = CmsPage::query()->where('slug', 'second-page')->firstOrFail();

    expect($first->position)->toBe(0)
        ->and($second->position)->toBe(1);

    post("/admin/cms/pages/{$second->id}/move-up")
        ->assertRedirect('/admin/cms/pages')
        ->assertSessionHas('cms_status', 'Page order updated.');

    expect($second->fresh()?->position)->toBe(0)
        ->and($first->fresh()?->position)->toBe(1);

    post("/admin/cms/pages/{$second->id}/publish")->assertRedirect('/admin/cms/pages');
    expect($second->fresh()?->status)->toBe(CmsPageStatus::Published);

    get("/admin/cms/pages?status=published&seo_page={$second->id}")
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/Pages')
            ->has('rows', 1)
            ->where('rows.0.slug', 'second-page')
            ->where('selectedSeoPreview.title', 'Second SEO')
            ->where('shell.activeSection', 'pages'),
        );

    getJson("/admin/cms/pages/{$second->id}/seo-preview")
        ->assertOk()
        ->assertJsonPath('seoPreview.title', 'Second SEO');

    patch("/admin/cms/pages/{$first->id}", ['title' => 'First Updated'])
        ->assertRedirect('/admin/cms/pages');
    expect($first->fresh()?->title)->toBe('First Updated');

    post("/admin/cms/pages/{$second->id}/unpublish")->assertRedirect('/admin/cms/pages');
    expect($second->fresh()?->status)->toBe(CmsPageStatus::Draft);

    delete("/admin/cms/pages/{$first->id}")->assertRedirect('/admin/cms/pages');
    expect(CmsPage::query()->find($first->id))->toBeNull();
});

it('mounts the visual page editor, delegates custom page_editor_component, and fails closed when content is denied', function (): void {
    actingAsCmsActor();

    $cmsPage = app(CreatePageAction::class)(CreatePageInput::fromValidated([
        'title' => 'Delivery Roadmap',
        'slug' => 'delivery-roadmap',
    ]), 'editor-1');

    get("/admin/cms/pages/{$cmsPage->id}/edit")
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/PageEditor')
            ->where('pageTitle', 'Delivery Roadmap')
            ->where('contentAuthorized', true)
            ->where('editor.editable', true)
            ->where('seoPreview.canonical_url', 'https://example.test/delivery-roadmap'),
        );

    config()->set('cms-inertia-vue.page_editor_component', 'Custom/HostPageEditor');

    get("/admin/cms/pages/{$cmsPage->id}/edit")
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Custom/HostPageEditor')
            ->where('page.id', $cmsPage->id)
            ->where('editor.editable', true),
        );

    actingAsCmsActor('editor-1', true, false);

    get("/admin/cms/pages/{$cmsPage->id}/edit")
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Custom/HostPageEditor')
            ->where('contentAuthorized', false)
            ->where('editor', null),
        );
});
