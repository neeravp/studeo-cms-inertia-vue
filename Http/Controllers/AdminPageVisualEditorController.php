<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Response;
use Studeo\Cms\Data\CmsPageData;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Models\CmsPage;
use Studeo\Cms\Support\Paths;
use Studeo\CmsInertiaVue\Support\CmsAdminReader;
use Studeo\CmsInertiaVue\Support\CmsAdminShellProps;
use Studeo\CmsInertiaVue\Support\CmsInertiaGuard;
use Studeo\CmsInertiaVue\Support\CmsInertiaPage;

/**
 * Mounts ContentInertiaVue's dual-mode visual editor for a CmsPage using the configured host Inertia component hook.
 */
final class AdminPageVisualEditorController
{
    public function __invoke(
        Request $request,
        int $pageId,
        CmsInertiaGuard $guard,
        CmsAdminReader $reader,
        CmsAdminShellProps $shell,
        CmsInertiaPage $pages,
    ): Response {
        $actorId = $guard->authorize(CmsAbility::PageUpdate, 'page', $pageId);
        $page = CmsPage::query()->find($pageId);

        if ($page === null) {
            abort(404);
        }

        $resolved = $reader->resolvePageEditorProps($page, $actorId);
        $component = CmsInertiaPage::resolveConfiguredComponent('cms-inertia-vue.page_editor_component', 'PageEditor');
        $prefix = $this->routeNamePrefix();

        return $pages->renderComponent($component, [
            'page' => CmsPageData::fromModel($page)->toArray(),
            'pageTitle' => $page->title,
            'pageUriPath' => Paths::toUriPath($page->path),
            'pageStatus' => $page->status->value,
            'seoPreview' => $reader->seoPreviewForPage($page->id),
            'contentAuthorized' => $resolved['contentAuthorized'],
            'editor' => $resolved['editor'],
            'backUrl' => route($prefix.'pages.index'),
            'shell' => $shell->forSection($request, 'pages'),
        ], "Edit {$page->title} — CMS");
    }

    private function routeNamePrefix(): string
    {
        $configured = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');

        return is_string($configured) && $configured !== '' ? $configured : 'cms-inertia-vue.';
    }
}
