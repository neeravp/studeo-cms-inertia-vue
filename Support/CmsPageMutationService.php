<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Actions\CreatePageAction;
use Studeo\Cms\Actions\DeletePageAction;
use Studeo\Cms\Actions\PublishPageAction;
use Studeo\Cms\Actions\ReorderPagesAction;
use Studeo\Cms\Actions\UnpublishPageAction;
use Studeo\Cms\Actions\UpdatePageAction;
use Studeo\Cms\Data\CreatePageInput;
use Studeo\Cms\Data\ReorderPagesInput;
use Studeo\Cms\Data\UpdatePageInput;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Exceptions\CmsNotFoundException;
use Studeo\Cms\Models\CmsPage;

/**
 * Coordinates fail-closed CmsPage mutations and sibling page reordering from Inertia controllers.
 */
final class CmsPageMutationService
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
        private readonly CreatePageAction $createPage,
        private readonly UpdatePageAction $updatePage,
        private readonly PublishPageAction $publishPage,
        private readonly UnpublishPageAction $unpublishPage,
        private readonly DeletePageAction $deletePage,
        private readonly ReorderPagesAction $reorderPages,
    ) {}

    /**
     * @param  array<string, mixed>  $form
     */
    public function createPage(array $form): int
    {
        $actorId = $this->guard->authorize(CmsAbility::PageCreate, 'page');
        $input = CreatePageInput::fromValidated(PageFormMapper::toCreatePayload($form));
        $page = ($this->createPage)($input, $actorId);

        return $page->id;
    }

    /**
     * @param  array<string, mixed>  $form
     */
    public function updatePage(int $pageId, array $form): void
    {
        $actorId = $this->guard->authorize(CmsAbility::PageUpdate, 'page', $pageId);
        $page = $this->requirePage($pageId);
        $input = UpdatePageInput::fromValidated(PageFormMapper::toUpdatePayload($form));
        ($this->updatePage)($page, $input, $actorId);
    }

    public function movePage(int $pageId, int $direction): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::PageUpdate, 'page', $pageId);
        $page = $this->requirePage($pageId);
        $reordered = $this->swapWithNeighbor($this->siblingIds($page->parent_id), $pageId, $direction < 0 ? -1 : 1);

        if ($reordered === null) {
            return false;
        }

        $input = ReorderPagesInput::fromValidated(['parent_id' => $page->parent_id, 'page_ids' => $reordered]);

        return ($this->reorderPages)($input, $actorId);
    }

    public function publishPage(int $pageId): void
    {
        $actorId = $this->guard->authorize(CmsAbility::PagePublish, 'page', $pageId);
        $page = $this->requirePage($pageId);
        ($this->publishPage)($page, $actorId);
    }

    public function unpublishPage(int $pageId): void
    {
        $actorId = $this->guard->authorize(CmsAbility::PagePublish, 'page', $pageId);
        $page = $this->requirePage($pageId);
        ($this->unpublishPage)($page, $actorId);
    }

    public function deletePage(int $pageId): void
    {
        $actorId = $this->guard->authorize(CmsAbility::PageDelete, 'page', $pageId);
        $page = $this->requirePage($pageId);
        ($this->deletePage)($page, $actorId);
    }

    private function requirePage(int $pageId): CmsPage
    {
        $page = CmsPage::query()->find($pageId);

        if ($page === null) {
            throw CmsNotFoundException::page($pageId);
        }

        return $page;
    }

    /**
     * @return list<int>
     */
    private function siblingIds(?int $parentId): array
    {
        $query = CmsPage::query()->orderBy('position')->orderBy('id');

        if ($parentId === null) {
            $query->whereNull('parent_id');
        } else {
            $query->where('parent_id', $parentId);
        }

        return array_values($query->pluck('id')->map(static fn (mixed $id): int => is_numeric($id) ? (int) $id : 0)->all());
    }

    /**
     * @param  list<int>  $siblingIds
     * @return list<int>|null
     */
    private function swapWithNeighbor(array $siblingIds, int $pageId, int $step): ?array
    {
        $index = array_search($pageId, $siblingIds, true);
        $target = is_int($index) ? $index + $step : -1;

        if ($this->isMissingIndex($siblingIds, $index, $target)) {
            return null;
        }

        /** @var int $index */
        $siblingIds[$index] = $siblingIds[$target];
        $siblingIds[$target] = $pageId;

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
