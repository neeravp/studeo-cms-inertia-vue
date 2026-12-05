<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Studeo\Cms\Data\CmsMenuData;
use Studeo\Cms\Data\CmsMenuItemData;
use Studeo\Cms\Enums\MenuTarget;

/**
 * Converts CmsMenuData and CmsMenuItemData DTOs to and from scalar Inertia form payloads.
 */
final class MenuFormMapper
{
    /**
     * @return list<array{value: string, label: string}>
     */
    public static function targetOptions(): array
    {
        return [
            ['value' => MenuTarget::Self->value, 'label' => 'Same tab (_self)'],
            ['value' => MenuTarget::Blank->value, 'label' => 'New tab (_blank)'],
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function destinationTypeOptions(): array
    {
        return [
            ['value' => 'page', 'label' => 'CMS Page'],
            ['value' => 'url', 'label' => 'Custom URL'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function fromMenuData(CmsMenuData $menu): array
    {
        return [
            'id' => $menu->id,
            'key' => $menu->key,
            'name' => $menu->name,
            'description' => (string) ($menu->description ?? ''),
            'max_root_items' => $menu->maxRootItems === null ? '' : (string) $menu->maxRootItems,
            'max_depth' => (string) $menu->maxDepth,
            'is_enabled' => $menu->isEnabled,
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    public static function toCreateMenuPayload(array $form): array
    {
        return [
            'key' => strtolower(trim((string) ($form['key'] ?? ''))),
            'name' => trim((string) ($form['name'] ?? '')),
            'description' => self::nullableTrimmed($form['description'] ?? null),
            'max_root_items' => self::nullableInt($form['max_root_items'] ?? null),
            'max_depth' => is_numeric($form['max_depth'] ?? null) ? (int) $form['max_depth'] : 2,
            'is_enabled' => (bool) ($form['is_enabled'] ?? true),
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    public static function toUpdateMenuPayload(array $form): array
    {
        $full = self::toCreateMenuPayload($form);

        return array_intersect_key($full, $form);
    }

    /**
     * @return array<string, mixed>
     */
    public static function fromItemData(CmsMenuItemData $item): array
    {
        return [
            'id' => $item->id,
            'label' => $item->label,
            'parent_id' => $item->parentId === null ? '' : (string) $item->parentId,
            'destination_type' => $item->pageId !== null ? 'page' : 'url',
            'page_id' => $item->pageId === null ? '' : (string) $item->pageId,
            'url' => (string) ($item->url ?? ''),
            'target' => $item->target->value,
            'icon' => (string) ($item->icon ?? ''),
            'is_visible' => $item->isVisible,
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    public static function toCreateItemPayload(int $menuId, array $form): array
    {
        return [
            'menu_id' => $menuId,
            ...self::toUpdateItemPayload($form),
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    public static function toUpdateItemPayload(array $form): array
    {
        $isPage = (string) ($form['destination_type'] ?? 'page') === 'page';

        return [
            'label' => trim((string) ($form['label'] ?? '')),
            'parent_id' => self::nullableInt($form['parent_id'] ?? null),
            'page_id' => $isPage ? self::nullableInt($form['page_id'] ?? null) : null,
            'url' => $isPage ? null : self::nullableTrimmed($form['url'] ?? null),
            'target' => (string) ($form['target'] ?? MenuTarget::Self->value),
            'icon' => self::nullableTrimmed($form['icon'] ?? null),
            'is_visible' => (bool) ($form['is_visible'] ?? true),
        ];
    }

    private static function nullableInt(mixed $value): ?int
    {
        if (! is_numeric($value)) {
            return null;
        }

        return (int) $value;
    }

    private static function nullableTrimmed(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
