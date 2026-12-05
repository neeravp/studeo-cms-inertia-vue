<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Response as InertiaResponse;
use Studeo\CmsInertiaVue\Support\CmsAdminReader;
use Studeo\CmsInertiaVue\Support\CmsAdminShellProps;
use Studeo\CmsInertiaVue\Support\CmsInertiaPage;
use Studeo\CmsInertiaVue\Support\CmsMutationResponder;
use Studeo\CmsInertiaVue\Support\CmsRedirectMutationService;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles Inertia rendering and fail-closed CRUD/toggle mutations for CMS redirects.
 */
final class AdminRedirectsController
{
    public function index(
        Request $request,
        CmsAdminReader $reader,
        CmsAdminShellProps $shell,
        CmsInertiaPage $pages,
    ): InertiaResponse {
        return $pages->render('Redirects', [
            'rows' => $reader->listRedirects(),
            'shell' => $shell->forSection($request, 'redirects'),
        ], 'Redirects — CMS');
    }

    public function store(Request $request, CmsRedirectMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $mutations): string {
            $mutations->createRedirect($request->all());

            return __('cms-inertia-vue::cms.redirects.created');
        }, $this->indexUrl());
    }

    public function update(Request $request, int $redirectId, CmsRedirectMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $redirectId, $mutations): string {
            $mutations->updateRedirect($redirectId, $request->all());

            return __('cms-inertia-vue::cms.redirects.updated');
        }, $this->indexUrl());
    }

    public function toggle(Request $request, int $redirectId, CmsRedirectMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($redirectId, $mutations): string {
            $active = $mutations->toggleActive($redirectId);

            return $active
                ? __('cms-inertia-vue::cms.redirects.activated')
                : __('cms-inertia-vue::cms.redirects.deactivated');
        }, $this->indexUrl());
    }

    public function destroy(Request $request, int $redirectId, CmsRedirectMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($redirectId, $mutations): string {
            $mutations->deleteRedirect($redirectId);

            return __('cms-inertia-vue::cms.redirects.deleted');
        }, $this->indexUrl());
    }

    private function indexUrl(): string
    {
        $prefix = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');
        $namePrefix = is_string($prefix) && $prefix !== '' ? $prefix : 'cms-inertia-vue.';

        return route($namePrefix.'redirects.index');
    }
}
