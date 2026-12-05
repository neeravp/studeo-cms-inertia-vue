<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Actions\CreateMenuItemAction;
use Studeo\Cms\Actions\DeleteMenuItemAction;
use Studeo\Cms\Actions\ReorderMenuItemsAction;
use Studeo\Cms\Actions\UpdateMenuItemAction;
use Studeo\Cms\Data\CreateMenuItemInput;
use Studeo\Cms\Data\ReorderMenuItemsInput;
use Studeo\Cms\Data\UpdateMenuItemInput;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Exceptions\CmsNotFoundException;
use Studeo\Cms\Models\CmsMenuItem;

/**
 * Coordinates fail-closed CmsMenuItem mutations, sibling reordering, and indent/outdent moves.
 */
final class CmsMenuItemMutationService
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
        private readonly CreateMenuItemAction $createItem,
        private readonly UpdateMenuItemAction $updateItem,
        private readonly ReorderMenuItemsAction $reorderItems,
        private readonly DeleteMenuItemAction $deleteItem,
    ) {}

    /**
     * @param  array<string, mixed>  $form
     */
    public function createItem(int $menuId, array $form): int
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $input = CreateMenuItemInput::fromValidated(MenuFormMapper::toCreateItemPayload($menuId, $form));
        $item = ($this->createItem)($input, $actorId);

        return $item->id;
    }

    /**
     * @param  array<string, mixed>  $form
     */
    public function updateItem(int $menuId, int $itemId, array $form): void
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $item = $this->requireItemInMenu($menuId, $itemId);
        $input = UpdateMenuItemInput::fromValidated(MenuFormMapper::toUpdateItemPayload($form));
        ($this->updateItem)($item, $input, $actorId);
    }

    public function toggleVisibility(int $menuId, int $itemId): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $item = $this->requireItemInMenu($menuId, $itemId);
        $nextState = ! $item->is_visible;
        $input = UpdateMenuItemInput::fromValidated(['is_visible' => $nextState]);
        ($this->updateItem)($item, $input, $actorId);

        return $nextState;
    }

    public function moveItem(int $menuId, int $itemId, int $direction): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $item = $this->requireItemInMenu($menuId, $itemId);
        $reordered = $this->swapWithNeighbor($this->siblingIds($menuId, $item->parent_id), $itemId, $direction < 0 ? -1 : 1);

        if ($reordered === null) {
            return false;
        }

        $input = ReorderMenuItemsInput::fromValidated(['menu_id' => $menuId, 'parent_id' => $item->parent_id, 'item_ids' => $reordered]);

        return ($this->reorderItems)($input, $actorId);
    }

    public function indentItem(int $menuId, int $itemId): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $item = $this->requireItemInMenu($menuId, $itemId);
        $previousSiblingId = $this->previousSiblingId($this->siblingIds($menuId, $item->parent_id), $itemId);

        if ($previousSiblingId === null) {
            return false;
        }

        $input = UpdateMenuItemInput::fromValidated(['parent_id' => $previousSiblingId]);
        ($this->updateItem)($item, $input, $actorId);

        return true;
    }

    public function outdentItem(int $menuId, int $itemId): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $item = $this->requireItemInMenu($menuId, $itemId);

        if ($item->parent_id === null) {
            return false;
        }

        $parent = $this->requireItemInMenu($menuId, $item->parent_id);
        $input = UpdateMenuItemInput::fromValidated(['parent_id' => $parent->parent_id]);
        ($this->updateItem)($item, $input, $actorId);

        return true;
    }

    public function deleteItem(int $menuId, int $itemId): void
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $item = $this->requireItemInMenu($menuId, $itemId);
        ($this->deleteItem)($item, $actorId);
    }

    private function requireItemInMenu(int $menuId, int $itemId): CmsMenuItem
    {
        $item = CmsMenuItem::query()->where('menu_id', $menuId)->whereKey($itemId)->first();

        if ($item === null) {
            throw CmsNotFoundException::menuItem($itemId);
        }

        return $item;
    }

    /**
     * @return list<int>
     */
    private function siblingIds(int $menuId, ?int $parentId): array
    {
        $query = CmsMenuItem::query()->where('menu_id', $menuId)->orderBy('position')->orderBy('id');

        if ($parentId === null) {
            $query->whereNull('parent_id');
        } else {
            $query->where('parent_id', $parentId);
        }

        return array_values($query->pluck('id')->map(static fn (mixed $id): int => is_numeric($id) ? (int) $id : 0)->all());
    }

    /**
     * @param  list<int>  $siblingIds
     */
    private function previousSiblingId(array $siblingIds, int $itemId): ?int
    {
        $index = array_search($itemId, $siblingIds, true);

        if (! is_int($index) || $index <= 0) {
            return null;
        }

        return $siblingIds[$index - 1] ?? null;
    }

    /**
     * @param  list<int>  $siblingIds
     * @return list<int>|null
     */
    private function swapWithNeighbor(array $siblingIds, int $itemId, int $step): ?array
    {
        $index = array_search($itemId, $siblingIds, true);
        $target = is_int($index) ? $index + $step : -1;

        if ($this->isMissingIndex($siblingIds, $index, $target)) {
            return null;
        }

        /** @var int $index */
        $siblingIds[$index] = $siblingIds[$target];
        $siblingIds[$target] = $itemId;

        return array_values($siblingIds);
    }

    /**
     * @param  list<int>  $siblingIds
     */
    private function isMissingIndex(array $siblingIds, int|false $index, int $target): bool
    {
        return ! is_int($index) || ! isset($siblingIds[$target]);
    }
}
