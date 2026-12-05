<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Response as InertiaResponse;
use Studeo\CmsInertiaVue\Support\CmsAdminShellProps;
use Studeo\CmsInertiaVue\Support\CmsInertiaPage;
use Studeo\CmsInertiaVue\Support\CmsMenuMutationService;
use Studeo\CmsInertiaVue\Support\CmsMenuReader;
use Studeo\CmsInertiaVue\Support\CmsMutationResponder;
use Studeo\CmsInertiaVue\Support\MenuFormMapper;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles Inertia rendering and fail-closed container CRUD for opt-out CMS menus.
 */
final class AdminMenusController
{
    public function index(
        Request $request,
        CmsMenuReader $reader,
        CmsAdminShellProps $shell,
        CmsInertiaPage $pages,
    ): InertiaResponse {
        $menus = $reader->listMenus();
        $selectedId = $this->resolveSelectedMenuId($request, $menus);
        $workspace = $selectedId !== null ? $reader->findMenuWorkspace($selectedId) : null;

        return $pages->render('Menus', [
            'menus' => $menus,
            'selectedMenuId' => $selectedId,
            'workspace' => $workspace,
            'targetOptions' => MenuFormMapper::targetOptions(),
            'destinationTypeOptions' => MenuFormMapper::destinationTypeOptions(),
            'shell' => $shell->forSection($request, 'menus'),
        ], 'Menus — CMS');
    }

    public function store(Request $request, CmsMenuMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->runReturningRedirect($request, function () use ($request, $mutations): array {
            $createdId = $mutations->createMenu($request->all());

            return [
                'status' => __('cms-inertia-vue::cms.menus.created'),
                'redirect' => $this->indexUrl($createdId),
            ];
        }, $this->indexUrl());
    }

    public function update(Request $request, int $menuId, CmsMenuMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $menuId, $mutations): string {
            $mutations->updateMenu($menuId, $request->all());

            return __('cms-inertia-vue::cms.menus.updated');
        }, $this->indexUrl($menuId));
    }

    public function toggle(Request $request, int $menuId, CmsMenuMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $mutations): string {
            $enabled = $mutations->toggleMenuEnabled($menuId);

            return $enabled
                ? __('cms-inertia-vue::cms.menus.enabled')
                : __('cms-inertia-vue::cms.menus.disabled');
        }, $this->indexUrl($menuId));
    }

    public function destroy(Request $request, int $menuId, CmsMenuMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $mutations): string {
            $mutations->deleteMenu($menuId);

            return __('cms-inertia-vue::cms.menus.deleted');
        }, $this->indexUrl());
    }

    /**
     * @param  list<array<string, mixed>>  $menus
     */
    private function resolveSelectedMenuId(Request $request, array $menus): ?int
    {
        $requested = $request->query('menu');

        if (is_numeric($requested)) {
            return (int) $requested;
        }

        $first = $menus[0]['id'] ?? null;

        return is_int($first) ? $first : null;
    }

    private function indexUrl(?int $menuId = null): string
    {
        $prefix = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');
        $namePrefix = is_string($prefix) && $prefix !== '' ? $prefix : 'cms-inertia-vue.';
        $params = $menuId !== null ? ['menu' => $menuId] : [];

        return route($namePrefix.'menus.index', $params);
    }
}
