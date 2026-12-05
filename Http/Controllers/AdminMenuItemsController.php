<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Http\Controllers;

use Illuminate\Http\Request;
use Studeo\CmsInertiaVue\Support\CmsMenuItemMutationService;
use Studeo\CmsInertiaVue\Support\CmsMutationResponder;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles fail-closed CRUD, reordering, indent/outdent, and visibility toggles for menu items.
 */
final class AdminMenuItemsController
{
    public function store(Request $request, int $menuId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $menuId, $mutations): string {
            $mutations->createItem($menuId, $request->all());

            return __('cms-inertia-vue::cms.menu_items.created');
        }, $this->menuUrl($menuId));
    }

    public function update(Request $request, int $menuId, int $itemId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($request, $menuId, $itemId, $mutations): string {
            $mutations->updateItem($menuId, $itemId, $request->all());

            return __('cms-inertia-vue::cms.menu_items.updated');
        }, $this->menuUrl($menuId));
    }

    public function moveUp(Request $request, int $menuId, int $itemId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $itemId, $mutations): ?string {
            return $mutations->moveItem($menuId, $itemId, -1) ? $this->message('cms-inertia-vue::cms.menu_items.reordered') : null;
        }, $this->menuUrl($menuId));
    }

    public function moveDown(Request $request, int $menuId, int $itemId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $itemId, $mutations): ?string {
            return $mutations->moveItem($menuId, $itemId, 1) ? $this->message('cms-inertia-vue::cms.menu_items.reordered') : null;
        }, $this->menuUrl($menuId));
    }

    public function indent(Request $request, int $menuId, int $itemId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $itemId, $mutations): ?string {
            return $mutations->indentItem($menuId, $itemId) ? $this->message('cms-inertia-vue::cms.menu_items.indented') : null;
        }, $this->menuUrl($menuId));
    }

    public function outdent(Request $request, int $menuId, int $itemId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $itemId, $mutations): ?string {
            return $mutations->outdentItem($menuId, $itemId) ? $this->message('cms-inertia-vue::cms.menu_items.outdented') : null;
        }, $this->menuUrl($menuId));
    }

    public function toggle(Request $request, int $menuId, int $itemId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $itemId, $mutations): string {
            $visible = $mutations->toggleVisibility($menuId, $itemId);

            return $visible
                ? __('cms-inertia-vue::cms.menu_items.shown')
                : __('cms-inertia-vue::cms.menu_items.hidden');
        }, $this->menuUrl($menuId));
    }

    public function destroy(Request $request, int $menuId, int $itemId, CmsMenuItemMutationService $mutations, CmsMutationResponder $responder): Response
    {
        return $responder->run($request, function () use ($menuId, $itemId, $mutations): string {
            $mutations->deleteItem($menuId, $itemId);

            return __('cms-inertia-vue::cms.menu_items.deleted');
        }, $this->menuUrl($menuId));
    }

    private function message(string $key): string
    {
        $translated = __($key);

        return is_string($translated) ? $translated : $key;
    }

    private function menuUrl(int $menuId): string
    {
        $prefix = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');
        $namePrefix = is_string($prefix) && $prefix !== '' ? $prefix : 'cms-inertia-vue.';

        return route($namePrefix.'menus.index', ['menu' => $menuId]);
    }
}
