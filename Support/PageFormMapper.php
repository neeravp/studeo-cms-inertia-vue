<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Carbon\Carbon;
use Studeo\Cms\Data\CmsPageData;
use Studeo\Cms\Enums\CmsPageStatus;
use Studeo\Cms\Enums\CmsVisibility;

/**
 * Converts CmsPageData DTOs and option enums to and from scalar Inertia form payloads.
 */
final class PageFormMapper
{
    /**
     * @return list<array{value: string, label: string}>
     */
    public static function statusOptions(): array
    {
        return array_map(
            static fn (CmsPageStatus $status): array => ['value' => $status->value, 'label' => ucfirst($status->value)],
            CmsPageStatus::cases(),
        );
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function visibilityOptions(): array
    {
        return array_map(
            static fn (CmsVisibility $visibility): array => ['value' => $visibility->value, 'label' => ucfirst($visibility->value)],
            CmsVisibility::cases(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function fromPageData(CmsPageData $page): array
    {
        return [
            'id' => $page->id,
            'title' => $page->title,
            'slug' => $page->slug,
            'parent_id' => $page->parentId === null ? '' : (string) $page->parentId,
            'is_home' => $page->isHome,
            'subtitle' => (string) ($page->subtitle ?? ''),
            'template' => (string) ($page->template ?? ''),
            'blueprint_key' => (string) ($page->blueprintKey ?? ''),
            'status' => $page->status->value,
            'visibility' => $page->visibility->value,
            'access_policy_key' => (string) ($page->accessPolicyKey ?? ''),
            'unauthorized_redirect' => (string) ($page->unauthorizedRedirect ?? ''),
            'position' => $page->position,
            'is_in_sitemap' => $page->isInSitemap,
            'published_at' => self::formatDateTimeLocal($page->publishedAt),
            'unpublished_at' => self::formatDateTimeLocal($page->unpublishedAt),
            'seo_title' => (string) ($page->seoTitle ?? ''),
            'seo_description' => (string) ($page->seoDescription ?? ''),
            'seo_robots' => (string) ($page->seoRobots ?? ''),
            'og_image_url' => (string) ($page->ogImageUrl ?? ''),
            'og_image_alt' => (string) ($page->ogImageAlt ?? ''),
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    public static function toCreatePayload(array $form): array
    {
        return [
            'title' => trim((string) ($form['title'] ?? '')),
            'slug' => strtolower(trim((string) ($form['slug'] ?? ''))),
            'parent_id' => self::nullableInt($form['parent_id'] ?? null),
            'is_home' => (bool) ($form['is_home'] ?? false),
            'subtitle' => self::nullableTrimmed($form['subtitle'] ?? null),
            'template' => self::nullableTrimmed($form['template'] ?? null),
            'blueprint_key' => self::nullableTrimmed($form['blueprint_key'] ?? null),
            'status' => (string) ($form['status'] ?? CmsPageStatus::Draft->value),
            'visibility' => (string) ($form['visibility'] ?? CmsVisibility::Public->value),
            'access_policy_key' => self::nullableTrimmed($form['access_policy_key'] ?? null),
            'unauthorized_redirect' => self::nullableTrimmed($form['unauthorized_redirect'] ?? null),
            'position' => self::nullableInt($form['position'] ?? null),
            'is_in_sitemap' => (bool) ($form['is_in_sitemap'] ?? true),
            'published_at' => self::nullableTrimmed($form['published_at'] ?? null),
            'unpublished_at' => self::nullableTrimmed($form['unpublished_at'] ?? null),
            'seo_title' => self::nullableTrimmed($form['seo_title'] ?? null),
            'seo_description' => self::nullableTrimmed($form['seo_description'] ?? null),
            'seo_robots' => self::nullableTrimmed($form['seo_robots'] ?? null),
            'og_image_url' => self::nullableTrimmed($form['og_image_url'] ?? null),
            'og_image_alt' => self::nullableTrimmed($form['og_image_alt'] ?? null),
        ];
    }

    /**
     * @param  array<string, mixed>  $form
     * @return array<string, mixed>
     */
    public static function toUpdatePayload(array $form): array
    {
        $full = self::toCreatePayload($form);

        return array_intersect_key($full, $form);
    }

    private static function formatDateTimeLocal(?string $iso): string
    {
        if (! self::isNonBlankString($iso)) {
            return '';
        }

        return Carbon::parse($iso)->format('Y-m-d\TH:i');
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

    /**
     * @phpstan-assert-if-true non-empty-string $value
     */
    private static function isNonBlankString(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }
}
