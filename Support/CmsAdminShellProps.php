<?php

declare(strict_types=1);

namespace Studeo\CmsInertiaVue\Support;

use Illuminate\Http\Request;
use Studeo\Cms\Enums\CmsAbility;

/**
 * Builds shared navigation, capability, freeze, menu-opt-out, and flash props for Inertia CMS screens.
 */
final class CmsAdminShellProps
{
    public function __construct(
        private readonly CmsInertiaGuard $guard,
    ) {}

    /**
     * @return array{
     *     activeSection: string,
     *     menusEnabled: bool,
     *     structureFrozen: bool,
     *     timelineEnabled: bool,
     *     capabilities: array<string, bool>,
     *     routes: array<string, string>,
     *     flash: array{status: ?string, error: ?string}
     * }
     */
    public function forSection(Request $request, string $activeSection): array
    {
        $prefix = $this->routeNamePrefix();

        return [
            'activeSection' => $activeSection,
            'menusEnabled' => $this->guard->areMenusEnabled(),
            'structureFrozen' => $this->guard->isStructureFrozen(),
            'timelineEnabled' => $this->isTimelineEnabled(),
            'capabilities' => $this->capabilities(),
            'routes' => $this->routes($prefix),
            'flash' => $this->flash($request),
        ];
    }

    /**
     * @return array<string, bool>
     */
    private function capabilities(): array
    {
        return [
            'canCreatePage' => $this->guard->canCreatePage(),
            'canUpdatePage' => $this->guard->can(CmsAbility::PageUpdate, 'page'),
            'canPublishPage' => $this->guard->can(CmsAbility::PagePublish, 'page'),
            'canDeletePage' => $this->guard->canDeletePage(),
            'canCreateFragment' => $this->guard->canCreateFragment(),
            'canUpdateFragment' => $this->guard->can(CmsAbility::FragmentUpdate, 'fragment'),
            'canDeleteFragment' => $this->guard->canDeleteFragment(),
            'canManageRedirects' => $this->guard->can(CmsAbility::RedirectManage, 'redirect'),
            'canCreateMenu' => $this->guard->canCreateMenu(),
            'canUpdateMenu' => $this->guard->canUpdateMenu(),
            'canDeleteMenu' => $this->guard->canDeleteMenu(),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function routes(string $prefix): array
    {
        $routes = [
            'pagesIndex' => route($prefix.'pages.index'),
            'pagesStore' => route($prefix.'pages.store'),
            'fragmentsIndex' => route($prefix.'fragments.index'),
            'fragmentsStore' => route($prefix.'fragments.store'),
            'redirectsIndex' => route($prefix.'redirects.index'),
            'redirectsStore' => route($prefix.'redirects.store'),
        ];

        if ($this->guard->areMenusEnabled()) {
            $routes['menusIndex'] = route($prefix.'menus.index');
            $routes['menusStore'] = route($prefix.'menus.store');
        }

        return $routes;
    }

    /**
     * @return array{status: ?string, error: ?string}
     */
    private function flash(Request $request): array
    {
        if (! $request->hasSession()) {
            return ['status' => null, 'error' => null];
        }

        $status = $request->session()->get('cms_status');
        $error = $request->session()->get('cms_error');

        return [
            'status' => is_string($status) ? $status : null,
            'error' => is_string($error) ? $error : null,
        ];
    }

    private function routeNamePrefix(): string
    {
        $configured = config('cms-inertia-vue.routes.name_prefix', 'cms-inertia-vue.');

        return is_string($configured) && $configured !== '' ? $configured : 'cms-inertia-vue.';
    }

    private function isTimelineEnabled(): bool
    {
        return (bool) config('cms.widgets.timeline.enabled', true)
            && (bool) config('cms-inertia-vue.widgets.timeline.enabled', true);
    }
}
