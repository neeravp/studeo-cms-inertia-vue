<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Data\CmsPageData;
use Studeo\Cms\Support\Paths;

/**
 * Projects CmsPageData lists into depth-annotated hierarchical rows with sibling reorder capabilities and parent options.
 */
final class PageTreeMapper
{
    /**
     * @param  list<CmsPageData>  $pages
     * @return list<array<string, mixed>>
     */
    public static function buildTreeRows(array $pages): array
    {
        $childrenByParent = self::groupByParent($pages);
        $rows = [];
        $visited = [];
        self::appendBranch($rows, $childrenByParent, 0, 0, $visited);
        self::appendOrphans($rows, $pages, $childrenByParent, $visited);

        return $rows;
    }

    /**
     * @param  list<CmsPageData>  $pages
     * @return list<array{value: string, label: string}>
     */
    public static function parentOptions(array $pages, ?int $editingPageId = null): array
    {
        $excluded = $editingPageId === null ? [] : self::collectExcludedIds($pages, $editingPageId);
        $allowed = array_values(array_filter(
            self::buildTreeRows($pages),
            static fn (array $row): bool => ! in_array($row['id'], $excluded, true),
        ));

        return array_map(
            static fn (array $row): array => [
                'value' => (string) $row['id'],
                'label' => str_repeat('— ', (int) $row['depth']).(string) $row['title'],
            ],
            $allowed,
        );
    }

    /**
     * @param  list<CmsPageData>  $pages
     * @return array<int, list<CmsPageData>>
     */
    private static function groupByParent(array $pages): array
    {
        $grouped = [];

        foreach ($pages as $page) {
            $grouped[$page->parentId ?? 0][] = $page;
        }

        return $grouped;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  array<int, list<CmsPageData>>  $childrenByParent
     * @param  array<int, bool>  $visited
     */
    private static function appendBranch(
        array &$rows,
        array $childrenByParent,
        int $parentId,
        int $depth,
        array &$visited,
    ): void {
        $siblings = array_values($childrenByParent[$parentId] ?? []);
        $count = count($siblings);

        foreach ($siblings as $index => $page) {
            self::visitPageNode($rows, $childrenByParent, $page, $depth, $visited, $index, $count);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  list<CmsPageData>  $pages
     * @param  array<int, list<CmsPageData>>  $childrenByParent
     * @param  array<int, bool>  $visited
     */
    private static function appendOrphans(
        array &$rows,
        array $pages,
        array $childrenByParent,
        array &$visited,
    ): void {
        foreach ($pages as $page) {
            self::visitPageNode($rows, $childrenByParent, $page, 0, $visited, 0, 1);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  array<int, list<CmsPageData>>  $childrenByParent
     * @param  array<int, bool>  $visited
     */
    private static function visitPageNode(
        array &$rows,
        array $childrenByParent,
        CmsPageData $page,
        int $depth,
        array &$visited,
        int $siblingIndex,
        int $siblingCount,
    ): void {
        if (isset($visited[$page->id])) {
            return;
        }

        $visited[$page->id] = true;
        $rows[] = self::toRowArray($page, $depth, isset($childrenByParent[$page->id]), $siblingIndex, $siblingCount);
        self::appendBranch($rows, $childrenByParent, $page->id, $depth + 1, $visited);
    }

    /**
     * @return array<string, mixed>
     */
    private static function toRowArray(
        CmsPageData $page,
        int $depth,
        bool $hasChildren,
        int $siblingIndex,
        int $siblingCount,
    ): array {
        return [
            ...PageFormMapper::fromPageData($page),
            'depth' => $depth,
            'has_children' => $hasChildren,
            'can_move_up' => $siblingIndex > 0,
            'can_move_down' => $siblingIndex < $siblingCount - 1,
            'uri_path' => Paths::toUriPath($page->path),
        ];
    }

    /**
     * @param  list<CmsPageData>  $pages
     * @return list<int>
     */
    private static function collectExcludedIds(array $pages, int $rootId): array
    {
        $childrenByParent = self::groupByParent($pages);
        $excluded = [$rootId];
        self::appendDescendantIds($excluded, $childrenByParent, $rootId);

        return $excluded;
    }

    /**
     * @param  list<int>  $excluded
     * @param  array<int, list<CmsPageData>>  $childrenByParent
     */
    private static function appendDescendantIds(array &$excluded, array $childrenByParent, int $parentId): void
    {
        foreach ($childrenByParent[$parentId] ?? [] as $child) {
            $excluded[] = $child->id;
            self::appendDescendantIds($excluded, $childrenByParent, $child->id);
        }
    }
}
