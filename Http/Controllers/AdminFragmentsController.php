<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Response as InertiaResponse;
use Studeo\CmsInertiaVue\Support\CmsAdminReader;
use Studeo\CmsInertiaVue\Support\CmsAdminShellProps;
use Studeo\CmsInertiaVue\Support\CmsFragmentMutationService;
use Studeo\CmsInertiaVue\Support\CmsInertiaPage;
use Studeo\CmsInertiaVue\Support\CmsMutationResponder;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles Inertia rendering and fail-closed CRUD/toggle mutations for CMS fragments.
 */
final class AdminFragmentsController
{
    public function index(
        Request $request,
        CmsAdminReader $reader,
        CmsAdminShellProps $shell,
        CmsInertiaPage $pages,
    ): InertiaResponse {
        return $pages->render('Fragments', [
            'rows' => $reader->listFragments(),
            'blueprintOptions' => $reader->blueprintOptions(),
            'shell' => $shell->forSection($request, 'fragments'),
        ], 'Fragments — CMS');
    }

    public function store(Request $request, CmsFragmentMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $mutations): string {
            $mutations->createFragment($request->all());

            return __('cms-inertia-vue::cms.fragments.created');
        }, $this->indexUrl());
    }

    public function update(Request $request, int $fragmentId, CmsFragmentMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $fragmentId, $mutations): string {
            $mutations->updateFragment($fragmentId, $request->all());

            return __('cms-inertia-vue::cms.fragments.updated');
        }, $this->indexUrl());
    }

    public function toggle(Request $request, int $fragmentId, CmsFragmentMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($fragmentId, $mutations): string {
            $enabled = $mutations->toggleEnabled($fragmentId);

            return $enabled
                ? __('cms-inertia-vue::cms.fragments.enabled')
                : __('cms-inertia-vue::cms.fragments.disabled');
        }, $this->indexUrl());
    }

    public function destroy(Request $request, int $fragmentId, CmsFragmentMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($fragmentId, $mutations): string {
            $mutations->deleteFragment($fragmentId);

            return __('cms-inertia-vue::cms.fragments.deleted');
        }, $this->indexUrl());
    }

    private function indexUrl(): string
    {
        $prefix = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');
        $namePrefix = is_string($prefix) && $prefix !== '' ? $prefix : 'cms-inertia-vue.';

        return route($namePrefix.'fragments.index');
    }
}
