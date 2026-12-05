<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Inertia\Inertia;
use Inertia\Response;

/**
 * Renders Inertia CMS pages with configurable component prefix, custom editor hook, and root view metadata.
 */
final class CmsInertiaPage
{
    public static function component(string $name, ?string $prefixOverride = null): string
    {
        $rawPrefix = $prefixOverride ?? config('cms-inertia-vue.page_prefix', 'Cms/');
        $prefix = self::isNonEmptyString($rawPrefix) ? rtrim((string) $rawPrefix, '/').'/' : 'Cms/';

        return $prefix.ltrim($name, '/');
    }

    public static function resolveConfiguredComponent(string $configKey, string $defaultName): string
    {
        $configured = config($configKey);

        if (self::isNonBlankString($configured)) {
            return trim((string) $configured);
        }

        return self::component($defaultName);
    }

    /**
     * @param  array<string, mixed>  $props
     */
    public function render(
        string $name,
        array $props = [],
        string $title = 'CMS',
        string $robots = 'noindex, nofollow',
    ): Response {
        return $this->renderComponent(self::component($name), $props, $title, $robots);
    }

    /**
     * @param  array<string, mixed>  $props
     */
    public function renderComponent(
        string $component,
        array $props = [],
        string $title = 'CMS',
        string $robots = 'noindex, nofollow',
    ): Response {
        return Inertia::render($component, [
            ...$props,
            'title' => $title,
            'robots' => $robots,
        ])->withViewData([
            'cmsTitle' => $title,
            'cmsRobots' => $robots,
        ]);
    }

    private static function isNonEmptyString(mixed $value): bool
    {
        return is_string($value) && $value !== '';
    }

    private static function isNonBlankString(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }
}
