<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Actions\CreateMenuAction;
use Studeo\Cms\Actions\DeleteMenuAction;
use Studeo\Cms\Actions\UpdateMenuAction;
use Studeo\Cms\Data\CreateMenuInput;
use Studeo\Cms\Data\UpdateMenuInput;
use Studeo\Cms\Enums\CmsAbility;
use Studeo\Cms\Exceptions\CmsNotFoundException;
use Studeo\Cms\Models\CmsMenu;

/**
 * Coordinates fail-closed CmsMenu container mutations from Inertia controllers.
 */
final class CmsMenuMutationService
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
        private readonly CreateMenuAction $createMenu,
        private readonly UpdateMenuAction $updateMenu,
        private readonly DeleteMenuAction $deleteMenu,
    ) {}

    /**
     * @param  array<string, mixed>  $form
     */
    public function createMenu(array $form): int
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuCreate, 'menu');
        $input = CreateMenuInput::fromValidated(MenuFormMapper::toCreateMenuPayload($form));
        $menu = ($this->createMenu)($input, $actorId);

        return $menu->id;
    }

    /**
     * @param  array<string, mixed>  $form
     */
    public function updateMenu(int $menuId, array $form): void
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $menu = $this->requireMenu($menuId);
        $input = UpdateMenuInput::fromValidated(MenuFormMapper::toUpdateMenuPayload($form));
        ($this->updateMenu)($menu, $input, $actorId);
    }

    public function toggleMenuEnabled(int $menuId): bool
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuUpdate, 'menu', $menuId);
        $menu = $this->requireMenu($menuId);
        $nextState = ! $menu->is_enabled;
        $input = UpdateMenuInput::fromValidated(['is_enabled' => $nextState]);
        ($this->updateMenu)($menu, $input, $actorId);

        return $nextState;
    }

    public function deleteMenu(int $menuId): void
    {
        $actorId = $this->guard->authorize(CmsAbility::MenuDelete, 'menu', $menuId);
        $menu = $this->requireMenu($menuId);
        ($this->deleteMenu)($menu, $actorId);
    }

    private function requireMenu(int $menuId): CmsMenu
    {
        $menu = CmsMenu::query()->find($menuId);

        if ($menu === null) {
            throw CmsNotFoundException::menu($menuId);
        }

        return $menu;
    }
}
