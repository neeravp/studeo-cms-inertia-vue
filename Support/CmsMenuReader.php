<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Data\CmsMenuData;
use Studeo\Cms\Data\CmsMenuItemData;
use Studeo\Cms\Data\CmsPageData;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Queries\GetMenuByIdQuery;
use Studeo\Cms\Queries\ListMenusQuery;
use Studeo\Cms\Queries\ListPagesQuery;
use Studeo\Cms\Support\Paths;

/**
 * Read-only query projection service returning scalar menu arrays and workspace state for Inertia screens.
 */
final class CmsMenuReader
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
        private readonly ListMenusQuery $listMenus,
        private readonly GetMenuByIdQuery $getMenu,
        private readonly ListPagesQuery $listPages,
    ) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function listMenus(): array
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuView, 'menu');

        return array_map(
            fn (CmsMenuData $menu): array => $this->serializeMenuSummary($menu),
            ($this->listMenus)($actorId),
        );
    }

    /**
     * @return array{
     *     menu: array<string, mixed>,
     *     items: list<array<string, mixed>>,
     *     parentItemOptions: list<array{value: string, label: string}>,
     *     pageOptions: list<array{value: string, label: string}>
     * }|null
     */
    public function findMenuWorkspace(int $menuId): ?array
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuView, 'menu', $menuId);
        $menu = ($this->getMenu)($menuId, $actorId);

        if ($menu === null) {
            return null;
        }

        return [
            'menu' => $this->serializeMenuSummary($menu),
            'items' => $this->annotatePagePaths(
                MenuTreeMapper::buildTreeRows($menu->items, $menu->maxDepth),
                $this->pagePathMap($actorId),
            ),
            'parentItemOptions' => MenuTreeMapper::selectableParentOptions($menu->items, null, $menu->maxDepth),
            'pageOptions' => $this->pageOptions($actorId),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeMenuSummary(CmsMenuData $menu): array
    {
        $rootCount = count(array_filter(
            $menu->items,
            static fn (CmsMenuItemData $item): bool => $item->parentId === null,
        ));

        return [
            'id' => $menu->id,
            'key' => $menu->key,
            'name' => $menu->name,
            'description' => (string) ($menu->description ?? ''),
            'max_root_items' => $menu->maxRootItems,
            'max_depth' => $menu->maxDepth,
            'is_enabled' => $menu->isEnabled,
            'item_count' => count($menu->items),
            'root_item_count' => $rootCount,
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function pageOptions(string $actorId): array
    {
        if (! $this->guard->can(CmsAbility::PageView, 'page')) {
            return [];
        }

        return array_map(
            static fn (CmsPageData $page): array => [
                'value' => (string) $page->id,
                'label' => $page->title.' ('.Paths::toUriPath($page->path).')',
            ],
            ($this->listPages)($actorId),
        );
    }

    /**
     * @return array<int, string>
     */
    private function pagePathMap(string $actorId): array
    {
        if (! $this->guard->can(CmsAbility::PageView, 'page')) {
            return [];
        }

        $map = [];

        foreach (($this->listPages)($actorId) as $page) {
            $map[$page->id] = Paths::toUriPath($page->path);
        }

        return $map;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  array<int, string>  $pagePaths
     * @return list<array<string, mixed>>
     */
    private function annotatePagePaths(array $rows, array $pagePaths): array
    {
        return array_map(
            static function (array $row) use ($pagePaths): array {
                $pageId = $row['page_id'];
                $row['destination'] = is_int($pageId) ? ($pagePaths[$pageId] ?? "page #{$pageId}") : (string) $row['url'];

                return $row;
            },
            $rows,
        );
    }
}
