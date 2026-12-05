<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Data\CmsMenuItemData;

/**
 * Projects menu items into indented rows with sibling move, indent, and outdent capabilities.
 */
final class MenuTreeMapper
{
    /**
     * @param  list<CmsMenuItemData>  $items
     * @return list<array<string, mixed>>
     */
    public static function buildTreeRows(array $items, int $maxDepth): array
    {
        $byParent = self::groupByParent($items);
        $rows = [];
        $visited = [];
        self::appendBranch($rows, $byParent, 0, 1, $maxDepth, $visited);

        return $rows;
    }

    /**
     * @param  list<CmsMenuItemData>  $items
     * @return list<array{value: string, label: string}>
     */
    public static function selectableParentOptions(array $items, ?int $editingItemId = null, int $maxDepth = 2): array
    {
        $excluded = $editingItemId === null ? [] : self::collectExcludedIds($items, $editingItemId);
        $options = [];

        foreach (self::buildTreeRows($items, $maxDepth) as $row) {
            if (self::canActAsParent($row, $excluded, $maxDepth)) {
                $options[] = self::toSelectOption($row);
            }
        }

        return $options;
    }

    /**
     * @param  list<CmsMenuItemData>  $items
     * @return array<int, list<CmsMenuItemData>>
     */
    private static function groupByParent(array $items): array
    {
        $grouped = [];

        foreach ($items as $item) {
            $grouped[$item->parentId ?? 0][] = $item;
        }

        return $grouped;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  array<int, list<CmsMenuItemData>>  $byParent
     * @param  array<int, bool>  $visited
     */
    private static function appendBranch(
        array &$rows,
        array $byParent,
        int $parentId,
        int $depth,
        int $maxDepth,
        array &$visited,
    ): void {
        $siblings = array_values($byParent[$parentId] ?? []);
        $count = count($siblings);

        foreach ($siblings as $index => $item) {
            self::visitNode($rows, $byParent, $item, [
                'depth' => $depth,
                'max_depth' => $maxDepth,
                'index' => $index,
                'count' => $count,
            ], $visited);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  array<int, list<CmsMenuItemData>>  $byParent
     * @param  array{depth: int, max_depth: int, index: int, count: int}  $context
     * @param  array<int, bool>  $visited
     */
    private static function visitNode(
        array &$rows,
        array $byParent,
        CmsMenuItemData $item,
        array $context,
        array &$visited,
    ): void {
        if (isset($visited[$item->id])) {
            return;
        }

        $visited[$item->id] = true;
        $rows[] = self::toRowArray($item, $byParent, $context);
        self::appendBranch($rows, $byParent, $item->id, $context['depth'] + 1, $context['max_depth'], $visited);
    }

    /**
     * @param  array<int, list<CmsMenuItemData>>  $byParent
     * @param  array{depth: int, max_depth: int, index: int, count: int}  $context
     * @return array<string, mixed>
     */
    private static function toRowArray(CmsMenuItemData $item, array $byParent, array $context): array
    {
        $depth = $context['depth'];
        $subtreeHeight = self::subtreeHeight($byParent, $item->id);
        $canIndent = self::isIndentAllowed($context['index'], $depth, $subtreeHeight, $context['max_depth']);

        return [
            'id' => $item->id,
            'parent_id' => $item->parentId,
            'position' => $item->position,
            'depth' => $depth,
            'indent' => max(0, $depth - 1),
            'has_children' => isset($byParent[$item->id]),
            'can_move_up' => $context['index'] > 0,
            'can_move_down' => $context['index'] < $context['count'] - 1,
            'can_indent' => $canIndent,
            'can_outdent' => $item->parentId !== null,
            'label' => $item->label,
            'destination_type' => $item->pageId !== null ? 'page' : 'url',
            'page_id' => $item->pageId,
            'url' => (string) ($item->url ?? ''),
            'target' => $item->target->value,
            'icon' => (string) ($item->icon ?? ''),
            'is_visible' => $item->isVisible,
        ];
    }

    /**
     * @param  array<int, list<CmsMenuItemData>>  $byParent
     */
    private static function subtreeHeight(array $byParent, int $itemId): int
    {
        $height = 0;

        foreach ($byParent[$itemId] ?? [] as $child) {
            $height = max($height, 1 + self::subtreeHeight($byParent, $child->id));
        }

        return $height;
    }

    /**
     * @param  list<CmsMenuItemData>  $items
     * @return list<int>
     */
    private static function collectExcludedIds(array $items, int $rootId): array
    {
        $byParent = self::groupByParent($items);
        $excluded = [$rootId];
        self::appendDescendantIds($excluded, $byParent, $rootId);

        return $excluded;
    }

    /**
     * @param  list<int>  $excluded
     * @param  array<int, list<CmsMenuItemData>>  $byParent
     */
    private static function appendDescendantIds(array &$excluded, array $byParent, int $parentId): void
    {
        foreach ($byParent[$parentId] ?? [] as $child) {
            $excluded[] = $child->id;
            self::appendDescendantIds($excluded, $byParent, $child->id);
        }
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  list<int>  $excluded
     */
    private static function canActAsParent(array $row, array $excluded, int $maxDepth): bool
    {
        return ! in_array($row['id'], $excluded, true) && (int) $row['depth'] < $maxDepth;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{value: string, label: string}
     */
    private static function toSelectOption(array $row): array
    {
        return [
            'value' => (string) $row['id'],
            'label' => str_repeat('— ', (int) $row['indent']).(string) $row['label'],
        ];
    }

    private static function isIndentAllowed(int $index, int $depth, int $subtreeHeight, int $maxDepth): bool
    {
        return $index > 0 && ($depth + 1 + $subtreeHeight) <= $maxDepth;
    }
}
