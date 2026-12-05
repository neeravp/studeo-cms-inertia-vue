<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Response as InertiaResponse;
use Studeo\CmsInertiaVue\Support\CmsAdminReader;
use Studeo\CmsInertiaVue\Support\CmsAdminShellProps;
use Studeo\CmsInertiaVue\Support\CmsInertiaPage;
use Studeo\CmsInertiaVue\Support\CmsMutationResponder;
use Studeo\CmsInertiaVue\Support\CmsPageMutationService;
use Studeo\CmsInertiaVue\Support\PageFormMapper;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles Inertia rendering and fail-closed CRUD, publishing, SEO preview, and sibling reordering for CMS pages.
 */
final class AdminPagesController
{
    public function index(
        Request $request,
        CmsAdminReader $reader,
        CmsAdminShellProps $shell,
        CmsInertiaPage $pages,
    ): InertiaResponse {
        $statusFilter = $this->queryString($request, 'status');
        $tree = $reader->listPageTree($statusFilter);
        $seoPageId = $this->queryInt($request, 'seo_page');

        return $pages->render('Pages', [
            'rows' => $tree['rows'],
            'parentOptions' => $tree['parentOptions'],
            'blueprintOptions' => $reader->blueprintOptions(),
            'statusOptions' => PageFormMapper::statusOptions(),
            'visibilityOptions' => PageFormMapper::visibilityOptions(),
            'statusFilter' => $statusFilter ?? '',
            'selectedSeoPreview' => $seoPageId !== null ? $reader->seoPreviewForPage($seoPageId) : null,
            'shell' => $shell->forSection($request, 'pages'),
        ], 'Pages — CMS');
    }

    public function seoPreview(int $pageId, CmsAdminReader $reader): JsonResponse
    {
        $preview = $reader->seoPreviewForPage($pageId);

        if ($preview === null) {
            abort(404);
        }

        return response()->json(['seoPreview' => $preview]);
    }

    public function store(Request $request, CmsPageMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $mutations): string {
            $mutations->createPage($request->all());

            return __('cms-inertia-vue::cms.pages.created');
        }, $this->indexUrl());
    }

    public function update(Request $request, int $pageId, CmsPageMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $pageId, $mutations): string {
            $mutations->updatePage($pageId, $request->all());

            return __('cms-inertia-vue::cms.pages.updated');
        }, $this->indexUrl());
    }

    public function moveUp(Request $request, int $pageId, CmsPageMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($pageId, $mutations): ?string {
            return $mutations->movePage($pageId, -1) ? $this->message('cms-inertia-vue::cms.pages.reordered') : null;
        }, $this->indexUrl());
    }

    public function moveDown(Request $request, int $pageId, CmsPageMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($pageId, $mutations): ?string {
            return $mutations->movePage($pageId, 1) ? $this->message('cms-inertia-vue::cms.pages.reordered') : null;
        }, $this->indexUrl());
    }

    public function publish(Request $request, int $pageId, CmsPageMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($pageId, $mutations): string {
            $mutations->publishPage($pageId);

            return __('cms-inertia-vue::cms.pages.published');
        }, $this->indexUrl());
    }

    public function unpublish(Request $request, int $pageId, CmsPageMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($pageId, $mutations): string {
            $mutations->unpublishPage($pageId);

            return __('cms-inertia-vue::cms.pages.unpublished');
        }, $this->indexUrl());
    }

    public function destroy(Request $request, int $pageId, CmsPageMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($pageId, $mutations): string {
            $mutations->deletePage($pageId);

            return __('cms-inertia-vue::cms.pages.deleted');
        }, $this->indexUrl());
    }

    private function indexUrl(): string
    {
        $prefix = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');
        $namePrefix = is_string($prefix) && $prefix !== '' ? $prefix : 'cms-inertia-vue.';

        return route($namePrefix.'pages.index');
    }

    private function message(string $key): string
    {
        $translated = __($key);

        return is_string($translated) ? $translated : $key;
    }

    private function queryString(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function queryInt(Request $request, string $key): ?int
    {
        $value = $request->query($key);

        return is_numeric($value) ? (int) $value : null;
    }
}
