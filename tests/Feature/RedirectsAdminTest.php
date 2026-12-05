<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Studeo\Cms\Models\CmsRedirect;

use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('manages redirects CRUD, active toggle, and rejects self-redirects', function (): void {
    actingAsCmsActor();

    post('/admin/cms/redirects', [
        'source_path' => 'old-about',
        'target_url' => '/about',
        'status_code' => 301,
        'is_active' => true,
    ])->assertRedirect('/admin/cms/redirects');

    $redirect = CmsRedirect::query()->where('source_path', 'old-about')->firstOrFail();

    get('/admin/cms/redirects')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Cms/Redirects')
            ->has('rows', 1)
            ->where('rows.0.status_code', 301),
        );

    post("/admin/cms/redirects/{$redirect->id}/toggle")->assertRedirect('/admin/cms/redirects');
    expect($redirect->fresh()?->is_active)->toBeFalse();

    post('/admin/cms/redirects', [
        'source_path' => 'loop-path',
        'target_url' => '/loop-path',
        'status_code' => 302,
    ])
        ->assertRedirect('/admin/cms/redirects')
        ->assertSessionHas('cms_error');

    expect(CmsRedirect::query()->where('source_path', 'loop-path')->exists())->toBeFalse();

    delete("/admin/cms/redirects/{$redirect->id}")->assertRedirect('/admin/cms/redirects');
    expect(CmsRedirect::query()->find($redirect->id))->toBeNull();
});
